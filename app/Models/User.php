<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Osiset\ShopifyApp\Contracts\ShopModel as IShopModel;
use Osiset\ShopifyApp\Contracts\ApiHelper as IApiHelper;
use Osiset\BasicShopifyAPI\BasicShopifyAPI;
use Osiset\ShopifyApp\Traits\ShopModel;
use App\Services\ShopifyTokenService;

class User extends Authenticatable implements IShopModel
{
	use HasApiTokens, HasFactory, Notifiable;
	use ShopModel {
		api as protected shopModelApi;
		apiHelper as protected shopModelApiHelper;
	}
	
	/**
	* The attributes that are mass assignable.
	*
	* @var array<int, string>
	*/
	protected $fillable = [
		'name',
		'email',
		'password',
		'store_is_inactive',
		'shopify_refresh_token',
		'shopify_access_token_expires_at',
		'shopify_refresh_token_expires_at',
		'password_updated_at',
	];
	
	/**
	* The attributes that should be hidden for serialization.
	*
	* @var array<int, string>
	*/
	protected $hidden = [
		'password',
		'remember_token',
	];
	
	/**
	* The attributes that should be cast.
	*
	* @var array<string, string>
	*/
	protected $casts = [
		'email_verified_at' => 'datetime',
		'shopify_access_token_expires_at' => 'datetime',
		'shopify_refresh_token_expires_at' => 'datetime',
	];

	/**
	* Refresh the (expiring) access token if needed before handing out the API helper.
	*/
	public function apiHelper(): IApiHelper
	{
		if (app(ShopifyTokenService::class)->ensureFresh($this)) {
			// token changed: rebuild the cached api helper with the new one
			$this->apiHelper = null;
		}

		return $this->shopModelApiHelper();
	}

	/**
	* Refresh the (expiring) access token if needed before handing out the API client.
	*/
	public function api(): BasicShopifyAPI
	{
		if (app(ShopifyTokenService::class)->ensureFresh($this)) {
			// token changed: rebuild the cached api helper with the new one
			$this->apiHelper = null;
		}

		return $this->shopModelApi();
	}
}

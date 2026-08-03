<?php

namespace App\Observers;

use App\Models\AdminInfo;

class AdminInfoObserver
{
	/**
	* Handle the AdminInfo "created" event.
	*
	* @param  \App\Models\AdminInfo  $adminInfo
	* @return void
	*/
	public function created(AdminInfo $adminInfo)
	{
		// $mailRow = [
		// 	'store-id'=>$adminInfo->store_id,
		// 	'store-name'=>$adminInfo->store_name,
		// 	'store-domain'=>$adminInfo->store_domain,
		// 	'contact-mail'=>$adminInfo->email
		// ];
		// \Mail::raw("Congratulations,One User have just Installed our Elsner Events Management App.".json_encode($mailRow) , function ($message) {
		// 	$message->from("support@myappgurus.com", env('MAIL_FROM_NAME'));
		// 	$message->to("jenil@elsner.com");
		// 	$message->subject('Elsner Events Management Installed !');
		// });
	}
	
	/**
	* Handle the AdminInfo "updated" event.
	*
	* @param  \App\Models\AdminInfo  $adminInfo
	* @return void
	*/
	public function updated(AdminInfo $adminInfo)
	{
		//
	}
	/**
	* Handle the post "deleting" event.
	*
	* @param  \App\AdminInfo  $post
	* @return void
	*/
	public function deleting(AdminInfo $adminInfo)
	{
		//
	}
	
	/**
	* Handle the AdminInfo "deleted" event.
	*
	* @param  \App\Models\AdminInfo  $adminInfo    
	* @return void
	*/
	public function deleted(AdminInfo $adminInfo)
	{
		// $mailRow = [
		// 	'store-id'=>$adminInfo->store_id,
		// 	'store-name'=>$adminInfo->store_name,
		// 	'store-domain'=>$adminInfo->store_domain,
		// 	'contact-mail'=>$adminInfo->email
		// ];
		// \Mail::raw("Sorry For Inconvenience.".json_encode($mailRow) , function ($message) {
		// 	$message->from("support@myappgurus.com", env('MAIL_FROM_NAME'));
		// 	$message->to("jenil@elsner.com");
		// 	$message->subject('Elsner Events Management UnInstalled !');
		// });
		/* file_put_contents("/home/shopifyelsner/public_html/shopifyapp/shopify_app_dev/AdvanceWishlist/storage/logs/afterdeleting.txt",json_encode($adminInfo)); */
	}
	
	/**
	* Handle the AdminInfo "restored" event.
	*
	* @param  \App\Models\AdminInfo  $adminInfo
	* @return void
	*/
	public function restored(AdminInfo $adminInfo)
	{
		//
	}
	
	/**
	* Handle the AdminInfo "force deleted" event.
	*
	* @param  \App\Models\AdminInfo  $adminInfo
	* @return void
	*/
	public function forceDeleted(AdminInfo $adminInfo)
	{
		//
	}
}

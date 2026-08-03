<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\EventData;
use App\Models\EventTicketProduct;
use App\Models\RequiredFieldsData;
use App\Models\AdminInfo;
use App\Models\UserAdditionalDatas;
use App\Models\Category;
use App\Models\MailConfigurations;
use App\Models\klaviyo_api_keys;
use Osiset\BasicShopifyAPI;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use DateTime;
use DB;

class EventManagementController extends Controller
{

	public function apiSetup(Request $request){
		$shop = Auth::user();
		$store_name = $shop->name;
		$params = $request->all();
		// dd($shop->api()->rest('GET', '/admin/api/2023-04/webhooks.json'));
		$api_version = config('shopify-app')['api_version'];
		$host = session('shopifyHost');  //Just in case the host was already set
		if(isset($params["host"])){
			session(['shopifyHost' => $params['host']]); 
			//Setting the host if it is present in the params
		}else{
			if($host == null){
				$url = "https://".$shop->name.'/admin/apps/'.env("SHOPIFY_API_KEY");
				logger("redirect because there was no host..."); // force a redirect for getting the new host param on start
				return redirect()->away($url);
			}
		}
		$additionalData = UserAdditionalDatas::where('store_name', $store_name)->first();
		$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
		$storeData = $shopData['body']['container']['shop'];
		$shopId = $shopData['body']['container']['shop']['id'];
		$customer_email = $shopData['body']->shop->customer_email;

		$request = $shop->api()->rest('GET', '/admin/api/'.$api_version.'/shop.json')['body']->container['shop'];
		$shopID = $request['id'];
		AdminInfo::updateOrCreate([
			'user_id' =>  $shop->id,
			'store_id' => $shopID,
		], [
			'store_name' => $request['name'],
			'email' => $request['email'],
			'store_domain' => $request['domain']
		]);

		// if(!isset($shop->admininfo)){
		// 	AdminInfo::Create([
		// 		'user_id' =>  $shop->id,
		// 		'store_id' => $shopID,
		// 		'store_name' => $request['name'],
		// 		'email' => $request['email'],
		// 		'store_domain' => $request['domain']
		// 	]);
		// }	

		$getValue = DB::table('required_fields_data')
							->where('store_id', '=', $shopID)
							->first();

		$adminInfo = DB::table('admin_infos')
										->where('store_id', '=', $shopId)
										->first();
		if(!$getValue){
			$RequiredFieldsData = new RequiredFieldsData;
			$RequiredFieldsData->store_id = $shopID;
			$RequiredFieldsData->email = '1';
			$RequiredFieldsData->event_cat = '1';
			$RequiredFieldsData->location = '1';
			$RequiredFieldsData->state = '1';
			$RequiredFieldsData->website_url = '1';
			$RequiredFieldsData->image = '1';
			$RequiredFieldsData->event_desc = '1';
			$success = $RequiredFieldsData->save();
		}

		$getDefaultCat = DB::table('categories')
											 ->where('store_id', '=', $shopID)
											 ->where('cat_name', '=', 'Default')
											 ->first();

		if (!$getDefaultCat) {
			$category = new Category([
				'store_id' => $shopID,
				'cat_name' => 'Default',
			]);
			$submitData = $category->save();
		}
		
		$allEventsData = DB::table('event_data')
											 ->select('id','event_title','event_start_date','event_end_date','event_time')
											 ->where('store_id', '=', $shopID)
											 ->where('event_approve', '=', 1)
											 ->get();

		if (!$additionalData) {
		$query = '{
			shop {
				name
				email
				myshopifyDomain
				plan{
					displayName
					__typename
				}
				billingAddress{
					country
				}
			}
		}';
		$shopData = $shop->api()->graph($query)['body']['container']['data']['shop'];
		$shop_name = $shopData['name'];
		$shop_email = $shopData['email'];
		$store_domain = $shopData['myshopifyDomain'];
		$store_plan = $shopData['plan']['displayName'];
		$store_country = $shopData['billingAddress']['country'];
		UserAdditionalDatas::create([
			'store_name' => $store_name,
			'store_url' => $store_domain,
			'store_country' => $store_country,
			'store_email' => $shop_email,
			'store_plan' => $store_plan
		]);
	}
	if(!$adminInfo){
		AdminInfo::Create([
			'user_id' =>  $shop->id,
			'store_id' => $storeData['id'],
			'store_name' => $storeData['name'],
			'email' => $storeData['email'],
			'store_domain' => $storeData['domain']
		]);
	}
		$pageTitle = "Event Management page";
		if (count($shop->api()->rest('get', '/admin/api/'.$api_version.'/pages.json', ['title' => $pageTitle])['body']->container['pages']) == 0) {
			$shop->api()->rest('post', '/admin/api/'.$api_version.'/pages.json', [
				'page' => [
					'title' => $pageTitle,
					'body_html' => ""
				]
			]);
		}

		return view('dashboard',  compact('allEventsData'));
	}

	public function dashboard(){
		$shop = Auth::user();
		$api_version = config('shopify-app')['api_version'];
		$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
		$shopId = $shopData['body']->container['shop']['id'];
		$allEventsData = DB::table('event_data')
											 ->select('id','event_title','event_start_date','event_end_date','event_time')
											 ->where('store_id', '=', $shopId)
											 ->where('event_approve', '=', 1)
											 ->get();
		return view('dashboard',  compact('allEventsData'));
	}

	public function customizeEmail(Request $request) {
		$shop = Auth::User();
		$api_version = config('shopify-app')['api_version'];
		$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
		$shopId = $shopData['body']->container['shop']['id'];
		$emailData = MailConfigurations::where('store_id', $shopId)->first();
		return view('customizeEmail', compact('emailData'));
	}

	public function saveEmailCustomizations(Request $request) {
		$shop = Auth::user();
		$api_version = config('shopify-app')['api_version'];
		$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
		$shopId = $shopData['body']->container['shop']['id'];
		$emailData = MailConfigurations::updateOrCreate([
			'store_id' => $shopId,
		], [
			'emailSubject' => $request->input('emailSubject'),
			'emailBody' => $request->input('emailBody'),
		]);
		return response()->json($emailData);
	}

	public function guideUpdate(Request $request){
		$shop = Auth::user();
		Auth::user()->update(['installation_complete'=>true]);
	}

	public function addEventData(Request $request){
		$request->validate([
			'eventName'=>'required',
			'eventStartDate'=>'required|date',
			'eventEndDate'=>'required|date|after_or_equal:eventStartDate',
			'eventTime'=>'required',
		]);
		if (request()->eventImage) {
			$imageName = time().'.'.request()->eventImage->getClientOriginalExtension();
			$uploadImage = request()->eventImage->move(public_path('images'), $imageName);
		} else {
			$imageName = "";
		}
		if (request()->eventVideo) {
		$event_video = $request->file('eventVideo');
		$video_name = rand().'.'.$event_video->getClientOriginalExtension();
		$video_path = public_path('/videos/');
		$event_video->move($video_path , $video_name);
		$video_url = '/uploads/' . $video_name;
		} else {	
			$video_url = '';
		}
		$klaviyoListId = $request->input('klaviyoListId');
		$shop = Auth::user();
		$store_name = $shop->name;
		$api_version = config('shopify-app')['api_version'];
		$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
		$shopId = $shopData['body']->container['shop']['id'];
		$event = new EventData([
			'store_id' => $shopId,
			'store_name' => $store_name,
			'event_title' => $request->input('eventName'),
			'customer_email' => $request->input('eventEmail'),
			'phone_number' => $request->input('eventPhone'),
			'hosted_by' => $request->input('eventHost'),
			'event_image'=> $imageName,
			'event_video'=>$video_url,
			'event_category'=> $request->input('eventCat'),
			'event_start_date'=> $request->input('eventStartDate'),
			'event_end_date'=> $request->input('eventEndDate'),
			'event_time'=> $request->input('eventTime'),
			'event_state'=> $request->input('eventState'),
			'event_location'=> $request->input('eventLocation'),
			'event_website_url'=> $request->input('eventUrl'),
			'event_description'=> $request->input('eventDesc'),
			'qr_code' => $request->input('event_qrCode'),
			'map' => $request->input('map_checkbox'),
			'event_vanue'=> $request->input('event_vanue'),
		]);
		$submitData = $event->save();
		$id = 1;
		$klaviyoApiKey = DB::table('klaviyo_add_apis')
                ->where('id', $id)
                ->pluck('klaviyo_api_key')
                ->first();

		if ($submitData && $klaviyoListId) {
			$klaviyoData = [
				'api_key' => $klaviyoApiKey,
				'profiles' => [
					[
						'email' => $request->input('eventEmail'),
						'phone_number' => $request->input('eventPhone'),
					],
				],
        	'event_properties' => [
					'Location' => $request->input('eventLocation'), 
        ],
    	];
			$endpoint = "https://a.klaviyo.com/api/v2/list/{$klaviyoListId}/members";
			$ch = curl_init($endpoint);
			curl_setopt($ch, CURLOPT_POST, 1);
			curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($klaviyoData));
			curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
			$response = curl_exec($ch);
			curl_close($ch);
			$responseData = json_decode($response, true);
			if (isset($responseData['success']) && $responseData['success'] === true) {
				echo "Data Successfully in klaviyo Acount!";
			} else {
				\Log::error('Klaviyo API Error:', $responseData);
			}
		}
		if ($submitData) {
			$klaviyoLists = ["status"=>"1" , "data"=>$submitData];
			return $klaviyoLists;
		} else {
			$klaviyoLists = ["status"=>"0"];
			return $klaviyoLists;
		}
	}

	public function editEvent($id){
		$event = EventData::find($id);
		return view('editEvent', compact('event'));
	}

	public function allEvents(){
		$shop = Auth::user();
		$store_name = $shop->name;
		$api_version = config('shopify-app')['api_version'];
		$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
		$shopId = $shopData['body']->container['shop']['id'];
		$allEventsData = DB::table('event_data')
											 ->where('store_id', '=', $shopId)
											 ->where('event_approve', '!=', 2)
											 ->orderBy('created_at', 'desc')
											 ->get();
		return view('allEvents',  compact('allEventsData'));
	}

	public function allEventsForFrontend(Request $request, $shopId){
		$allEventsData = DB::table('event_data')
											 ->where('store_id', '=', $shopId)
											 ->where('event_approve', '=', 1)
											 ->get();

		$html = "";
		if(count($allEventsData) > 0){
			foreach ($allEventsData as $event) {
				$qrContent = "Event Title: " . $event->event_title . "\n";
				$qrContent .= "Event Description: " . $event->event_description . "\n";
				$qrContent .= "Event Hosted By: " . $event->hosted_by . "\n";
				$qrContent .= "Phone Number: " . $event->phone_number . "\n";
				$qrContent .= "Event Location: " . $event->event_location . "\n";
				$qrContent .= "Event State: " . $event->event_state . "\n";
				$qrContent .= "Customer Email: " . $event->customer_email . "\n";

				$qrCodeImageURL = $this->generateQRCodeImageURL($qrContent);	

				$showQrCode = $request->input('event_qrCode') === '1';

				$qr_code = "";
        if ($showQrCode && $event->qr_code) {
					$qr_code = "<div class='qr-code-container'><img src='{$qrCodeImageURL}' class='qr-code-image' /></div>";
        }

				$catData = \App\Models\Category::where(['id' =>  $event->event_category ])->get();
				$eventProductData = DB::table('event_ticket_products')
															->where('store_id', '=', $event->store_id)
															->where('event_id', '=', $event->id)
															->where('status', '=', '1')
															->get();
				if (count($catData) > 0) {
					foreach ($catData as $cat) {
						$catName = "<span class='event-cat'><strong>Category : </strong><span class='end-date'>".$cat->cat_name."</span> </span>";
					}
				} else {
					$catName = "";
				}

				// $shareLink = "<a class='event-share'>Share</a>";
				// <a href='#' _target='blank' class='social-icon'>
				// 	<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-instagram' viewBox='0 0 16 16'><path d='M8 0C5.829 0 5.556.01 4.703.048 3.85.088 3.269.222 2.76.42a3.917 3.917 0 0 0-1.417.923A3.927 3.927 0 0 0 .42 2.76C.222 3.268.087 3.85.048 4.7.01 5.555 0 5.827 0 8.001c0 2.172.01 2.444.048 3.297.04.852.174 1.433.372 1.942.205.526.478.972.923 1.417.444.445.89.719 1.416.923.51.198 1.09.333 1.942.372C5.555 15.99 5.827 16 8 16s2.444-.01 3.298-.048c.851-.04 1.434-.174 1.943-.372a3.916 3.916 0 0 0 1.416-.923c.445-.445.718-.891.923-1.417.197-.509.332-1.09.372-1.942C15.99 10.445 16 10.173 16 8s-.01-2.445-.048-3.299c-.04-.851-.175-1.433-.372-1.941a3.926 3.926 0 0 0-.923-1.417A3.911 3.911 0 0 0 13.24.42c-.51-.198-1.092-.333-1.943-.372C10.443.01 10.172 0 7.998 0h.003zm-.717 1.442h.718c2.136 0 2.389.007 3.232.046.78.035 1.204.166 1.486.275.373.145.64.319.92.599.28.28.453.546.598.92.11.281.24.705.275 1.485.039.843.047 1.096.047 3.231s-.008 2.389-.047 3.232c-.035.78-.166 1.203-.275 1.485a2.47 2.47 0 0 1-.599.919c-.28.28-.546.453-.92.598-.28.11-.704.24-1.485.276-.843.038-1.096.047-3.232.047s-2.39-.009-3.233-.047c-.78-.036-1.203-.166-1.485-.276a2.478 2.478 0 0 1-.92-.598 2.48 2.48 0 0 1-.6-.92c-.109-.281-.24-.705-.275-1.485-.038-.843-.046-1.096-.046-3.233 0-2.136.008-2.388.046-3.231.036-.78.166-1.204.276-1.486.145-.373.319-.64.599-.92.28-.28.546-.453.92-.598.282-.11.705-.24 1.485-.276.738-.034 1.024-.044 2.515-.045v.002zm4.988 1.328a.96.96 0 1 0 0 1.92.96.96 0 0 0 0-1.92zm-4.27 1.122a4.109 4.109 0 1 0 0 8.217 4.109 4.109 0 0 0 0-8.217zm0 1.441a2.667 2.667 0 1 1 0 5.334 2.667 2.667 0 0 1 0-5.334z'></path></svg>
				// </a>
				$shareLink = "<div class='share-btn-wrapper'>
					<a class='event-share'>
						<span>Share</span>
					</a>
					<div class='social-icon-wrapper'>
						<a href='https://www.facebook.com/sharer/sharer.php?u=https://".$request->shop."/pages/event-management-page;display=popup' target='_blank' class='social-icon'>
							<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-facebook' viewBox='0 0 16 16'><path d='M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z'></path></svg>
						</a>
						<a href='https://www.linkedin.com/shareArticle?mini=true&url=https://".$request->shop."/pages/event-management-page' target='_blank' class='social-icon'>
							<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-linkedin' viewBox='0 0 16 16'><path d='M0 1.146C0 .513.526 0 1.175 0h13.65C15.474 0 16 .513 16 1.146v13.708c0 .633-.526 1.146-1.175 1.146H1.175C.526 16 0 15.487 0 14.854V1.146zm4.943 12.248V6.169H2.542v7.225h2.401zm-1.2-8.212c.837 0 1.358-.554 1.358-1.248-.015-.709-.52-1.248-1.342-1.248-.822 0-1.359.54-1.359 1.248 0 .694.521 1.248 1.327 1.248h.016zm4.908 8.212V9.359c0-.216.016-.432.08-.586.173-.431.568-.878 1.232-.878.869 0 1.216.662 1.216 1.634v3.865h2.401V9.25c0-2.22-1.184-3.252-2.764-3.252-1.274 0-1.845.7-2.165 1.193v.025h-.016a5.54 5.54 0 0 1 .016-.025V6.169h-2.4c.03.678 0 7.225 0 7.225h2.4z'></path></svg>
						</a>
					</div>
				</div>";
							
				$productURL = "";
				if($eventProductData){
					foreach ($eventProductData as $eventTicket) {
						$productURL = "<a href='/products/".$eventTicket->product_url."' class='event-ticket-url'>Book Ticket Here</a>";
					}
				} else {
				$productURL = "<span class='event-ticket-not-avia'>Event tickets are not available for now.</span>";
				}
				if($event->event_website_url){
					$eventURL = "<a href='". $event->event_website_url ."' class='event-website'>Visit Our Website</a>";
				} else {
					$eventURL = "";
				}

				if ($event->event_image) {
					$event_image = "<img class='img-fluied' src='". url('/')."/public/images/".$event->event_image ."'  loading='lazy'/>";
				} else {
					$event_image = "<img class='img-fluied' src='". url('/')."/public/logos/no-img.jpg'   loading='lazy'/>";
				}

				if ($event->event_description) {
					$event_description = "<span class='event-desc'><strong>Description : </strong><span class='end-date'>". substr($event->event_description,0,300) ."...</span></span>";
				} else {
					$event_description = "";
				}

				if ($event->hosted_by) {
					$event_hosted_by = "<span class='event-hoste'><strong>Hosted By : </strong><span class='end-date'>". $event->hosted_by ."</span></span>";
				} else {
					$event_hosted_by = "";
				}

				if ($event->phone_number) {
					$phone_number = "<span class='event-phone'><strong>Phone Number : </strong><span class='end-date'>". $event->phone_number ."</span></span>";
				} else {
					$phone_number = "";
				}

				if ($event->event_location) {
					$event_location = "<span class='event-location'><strong>Location : </strong><span class='end-date'>". $event->event_location ."</span></span>";
				} else {
					$event_location = "";
				}

				if ($event->event_state) {
					$event_state = "<span class='event-location'><strong>". ($event->store_id == '96125944147' ? "Details : " : " State: ") ."</strong><span class='end-date'>". $event->event_state ."</span></span>";
				} else {
					$event_state = "";
				}

				if ($event->qr_code) {
					$qr_code = "<div class='qr-code-container'><img src='{$qrCodeImageURL}' class='qr-code-image'/></div>";
				} else {
					$qr_code = "";
				}

				if ($event->customer_email) {
					$customer_email = "<span class='event-email'><strong>Mail us on : </strong><span class='end-date'>". $event->customer_email ."</span></span>";
				} else {
					$customer_email = "";
				}
				$html = $html . "<div class='event-wrapp'>
						<div class='event-index'>
							<a href='#' class='view-event' id='viewEventForFrontend' e_id='".$event->id."'>
								<div class='event-image'>
									".$event_image ."
								</div>
							</a>
							<div class='event-info'>
								<a href='#' class='view-event' id='viewEventForFrontend' e_id='".$event->id."'><h3 class='event-title'>". $event->event_title ."</h3></a>
								<div class='event-dates'>
									<fieldset class='event-start-date' ><legend>Event Starting on </legend><span class='start-date'>". (($event->store_id == '53771370693' ? date("d M, Y", strtotime($event->event_start_date)) : $event->store_id == '55991533645') ? date("d M, Y", strtotime($event->event_start_date)) : date("d M, Y", strtotime($event->event_start_date))) ."</span></fieldset>
									<fieldset class='event-start-date' ><legend>Event Ending on</legend><span class='end-date'>". (($event->store_id == '53771370693' ? date("d M, Y", strtotime($event->event_end_date)) : $event->store_id == '55991533645') ? date("d M, Y", strtotime($event->event_end_date)) : date("d M, Y", strtotime($event->event_end_date))) ."</span></fieldset>
									<fieldset class='event-start-date' ><legend>Event Time</legend><span class='end-date'>". $event->event_time ."</span></fieldset>
								</div>
							<div class='event-main-wrapper'>	
								<div class='content_wrapper'>
									". $event_hosted_by ."
									". $phone_number ."
									". $catName ."
									". $event_description."
									". $event_location ."
									". $event_state ."
									". $customer_email ."
								</div>
								<div class='qr-content'>
									{$qr_code}
								</div>
							</div>
							<div class='action-wrapper'>
								". $eventURL ."
								". $shareLink ."
								". $productURL ."
							</div>
						</div>
					</div>
				</div>";
			}
		} else {
			$html = "<div class='empty-event-wrapper'><img src='https://eventmanagement.myappgurus.com/public/logos/no events.png'><h2 class='event-wrapp'>We have no events scheduled at this time.</h2></div>";
		}
		return $html;
	}
	
	public function generateQRCodeImageURL($qrContent) {
    $encodedQrContent = urlencode($qrContent);
    $qrCodeImageURL = 'https://api.qrserver.com/v1/create-qr-code/?data=' . $encodedQrContent . '&size=100x100';
    return $qrCodeImageURL;
	}

	public function pastEventsForFrontend($shopId){
		// $currentDate = Carbon::now()->setTimezone('Asia/Kolkata');
		$count = 0;
		$allEventsData = DB::table('event_data')
											 ->where('store_id', '=', $shopId)
											 ->where('event_approve', '=', 1)
											 ->get();

		$html = "";
		if(count($allEventsData) > 0){
			foreach ($allEventsData as $event) {
				if(Carbon::today() > Carbon::parse($event->event_end_date)){
					$count++;
					$catData = \App\Models\Category::where(['id' =>  $event->event_category ])->get();
					$eventProductData = DB::table('event_ticket_products')
																->where('store_id', '=', $event->store_id)
																->where('event_id', '=', $event->id)
																->where('status', '=', '1')
																->get();
					if (count($catData) > 0) {
						foreach ($catData as $cat) {
							$catName = "<span class='event-cat'><strong>Category : </strong><span class='end-date'>".$cat->cat_name."</span> </span>";
						}
					} else {
						$catName = "";
					}
									
					$productURL = "";
					if($eventProductData){
						foreach ($eventProductData as $eventTicket) {
							$productURL = "<a href='/products/".$eventTicket->product_url."' class='event-ticket-url'>Book Ticket Here</a>";
						}
					} else {
						$productURL = "<span class='event-ticket-not-avia'>Event tickets are not available for now.</span>";
					}
					if($event->event_website_url){
						$eventURL = "<a href='". $event->event_website_url ."' class='event-website'>Visit Our Website</a>";
					} else {
						$eventURL = "";
					}

					if ($event->event_image) {
						$event_image = "<img class='img-fluied' src='". url('/')."/public/images/".$event->event_image ."' id='viewEventForFrontend' e_id='".$event->id."' loading='lazy'/>";
					} else {
						$event_image = "<img class='img-fluied' src='". url('/')."/public/logos/no-img.jpg' id='viewEventForFrontend' e_id='".$event->id."' loading='lazy'/>";
					}

					if ($event->event_description) {
						$event_description = "<span class='event-desc'><strong>Description : </strong><span class='end-date'>". substr($event->event_description,0,300) ."...</span></span>";
					} else {
						$event_description = "";
					}

					if ($event->hosted_by) {
						$event_hosted_by = "<span class='event-hoste'><strong>Hosted By : </strong><span class='end-date'>". $event->hosted_by ."</span></span>";
					} else {
						$event_hosted_by = "";
					}

					if ($event->phone_number) {
						$phone_number = "<span class='event-phone'><strong>Phone Number : </strong><span class='end-date'>". $event->phone_number ."</span></span>";
					} else {
						$phone_number = "";
					}

					if ($event->event_location) {
						$event_location = "<span class='event-location'><strong>Location : </strong><span class='end-date'>". $event->event_location ."</span></span>";
					} else {
						$event_location = "";
					}

					if ($event->event_state) {
						$event_state = "<span class='event-location'><strong>". ($event->store_id == '96125944147' ? "Details : " : " State: ") ."</strong><span class='end-date'>". $event->event_state ."</span></span>";
					} else {
						$event_state = "";
					}

					if ($event->customer_email) {
						$customer_email = "<span class='event-email'><strong>Mail us on : </strong><span class='end-date'>". $event->customer_email ."</span></span>";
					} else {
						$customer_email = "";
					}
					$html = $html . "<div class='event-wrapp'>
						<div class='event-index'>
							<div class='event-image'>
								".$event_image ."
							</div>
							<div class='event-info'>
								<a href='#' class='view-event' id='viewEventForFrontend' e_id='".$event->id."'><h3 class='event-title'>". $event->event_title ."</h3></a>
								<div class='event-dates'>
									<fieldset class='event-start-date' ><legend>Event Starting on </legend><span class='start-date'>". (($event->store_id == '53771370693' ? date("d M, Y", strtotime($event->event_start_date)) : $event->store_id == '55991533645') ? date("d M, Y", strtotime($event->event_start_date)) : date("d M, Y", strtotime($event->event_start_date))) ."</span></fieldset>
									<fieldset class='event-start-date' ><legend>Event Ending on</legend><span class='end-date'>". (($event->store_id == '53771370693' ? date("d M, Y", strtotime($event->event_end_date)) : $event->store_id == '55991533645') ? date("d M, Y", strtotime($event->event_end_date)) : date("d M, Y", strtotime($event->event_end_date))) ."</span></fieldset>
									<fieldset class='event-start-date' ><legend>Event Time</legend><span class='end-date'>". $event->event_time ."</span></fieldset>
								</div>
								". $event_hosted_by ."
								". $phone_number ."
								". $catName ."
								". $event_description."
								". $event_location ."
								". $event_state ."
								". $customer_email ."
								<div class='action-wrapper'>
									". $eventURL ."
									". $productURL ."
								</div>
							</div>
						</div>
					</div>";
				}
			}
		} else {
			$html = "<div class='empty-event-wrapper'><img src='https://eventmanagement.myappgurus.com/public/logos/no events.png'><h2 class='event-wrapp'>We have no events scheduled at this time.</h2></div>";
		}
		if($count == 0){
			$html = "<div class='empty-event-wrapper'><img src='https://eventmanagement.myappgurus.com/public/logos/no events.png'><h2 class='event-wrapp'>We have no events scheduled at this time.</h2></div>";
		}
		return $html;
	}

	public function eventIn30DaysForFrontend(Request $request , $shopId){
		$allEventsData = DB::table('event_data')
											 ->where('store_id', '=', $shopId)
											 ->where('event_approve', '=', 1)
											 ->whereBetween('event_start_date', [today(), today()->addDays(30)])
											 ->get();

		$html = "";
		if(count($allEventsData) > 0){
			foreach ($allEventsData as $event) {
				$qrContent = "Event Title: " . $event->event_title . "\n";
				$qrContent .= "Event Description: " . $event->event_description . "\n";
				$qrContent .= "Event Hosted By: " . $event->hosted_by . "\n";
				$qrContent .= "Phone Number: " . $event->phone_number . "\n";
				$qrContent .= "Event Location: " . $event->event_location . "\n";
				$qrContent .= "Event State: " . $event->event_state . "\n";
				$qrContent .= "Customer Email: " . $event->customer_email . "\n";

				$qrCodeImageURL = $this->generateQRCodeImageURL($qrContent);	

				$showQrCode = $request->input('event_qrCode') === '1';

				$qr_code = "";
        if ($showQrCode && $event->qr_code) {
					$qr_code = "<div class='qr-code-container'><img src='{$qrCodeImageURL}' class='qr-code-image' /></div>";
        }

				$catData = \App\Models\Category::where(['id' =>  $event->event_category ])->get();
				$eventProductData = DB::table('event_ticket_products')
															->where('store_id', '=', $event->store_id)
															->where('event_id', '=', $event->id)
															->where('status', '=', '1')
															->get();
				if (count($catData) > 0) {
					foreach ($catData as $cat) {
						$catName = "<span class='event-cat'><strong>Category : </strong><span class='end-date'>".$cat->cat_name."</span></span>";
					}
				} else {
					$catName = "";
				}
				
				$productURL = "";
				if($eventProductData){
					foreach ($eventProductData as $eventTicket) {
						$productURL = "<a href='/products/".$eventTicket->product_url."' class='event-ticket-url'>Book Ticket Here</a>";
					}
				} else {
					$productURL = "<span class='event-ticket-not-avia'>Event tickets are not available for now.</span>";
				}
				if($event->event_website_url){
					$eventURL = "<a href='". $event->event_website_url ."' class='event-website'>Visit Our Website</a>";
				} else {
					$eventURL = "";
				}

				if ($event->event_image) {
					$event_image = "<img class='img-fluied' src='". url('/')."/public/images/".$event->event_image ."' id='viewEventForFrontend' e_id='".$event->id."' loading='lazy'/>";
				} else {
					$event_image = "<img class='img-fluied' src='". url('/')."/public/logos/no-img.jpg' id='viewEventForFrontend' e_id='".$event->id."' loading='lazy'/>";
				}

				if ($event->event_description) {
					$event_description = "<span class='event-desc'><strong>Description : </strong><span class='end-date'>". substr($event->event_description,0,300) ."...</span></span>";
				} else {
					$event_description = "";
				}

				if ($event->hosted_by) {
					$event_hosted_by = "<span class='event-hoste'><strong>Hosted By : </strong><span class='end-date'>". $event->hosted_by ."</span></span>";
				} else {
					$event_hosted_by = "";
				}

				if ($event->phone_number) {
					$phone_number = "<span class='event-phone'><strong>Phone Number : </strong><span class='end-date'>". $event->phone_number ."</span></span>";
				} else {
					$phone_number = "";
				}

				if ($event->event_location) {
					$event_location = "<span class='event-location'><strong>Location : </strong><span class='end-date'>". $event->event_location ."</span></span>";
				} else {
					$event_location = "";
				}

				if ($event->event_state) {
					$event_state = "<span class='event-location'><strong>". ($event->store_id == '96125944147' ? "Details : " : " State: ") ."</strong><span class='end-date'>". $event->event_state ."</span></span>";
				} else {
					$event_state = "";
				}

				if ($event->qr_code) {
					$qr_code = "<div class='qr-code-container'><img src='{$qrCodeImageURL}' class='qr-code-image'/></div>";
				} else {
					$qr_code = "";
				}

				if ($event->customer_email) {
					$customer_email = "<span class='event-email'><strong>Mail us on : </strong><span class='end-date'>". $event->customer_email ."</span></span>";
				} else {
					$customer_email = "";
				}
				$html = $html . "<div class='event-wrapp'>
					<div class='event-index'>
						<div class='event-image'>
								".$event_image ."
						</div>
						<div class='event-info'>
							<a href='#' class='view-event' id='viewEventForFrontend' e_id='".$event->id."'><h3 class='event-title'>". $event->event_title ."</h3></a>
							<div class='event-dates'>
								<fieldset class='event-start-date' ><legend>Event Starting on </legend><span class='start-date'>". (($event->store_id == '53771370693' ? date("d M, Y", strtotime($event->event_start_date)) : $event->store_id == '55991533645') ? date("d M, Y", strtotime($event->event_start_date)) : date("d M, Y", strtotime($event->event_start_date))) ."</span></fieldset>
								<fieldset class='event-start-date' ><legend>Event Ending on</legend><span class='end-date'>". (($event->store_id == '53771370693' ? date("d M, Y", strtotime($event->event_end_date)) : $event->store_id == '55991533645') ? date("d M, Y", strtotime($event->event_end_date)) : date("d M, Y", strtotime($event->event_end_date))) ."</span></fieldset>
								<fieldset class='event-start-date' ><legend>Event Time</legend><span class='end-date'>". $event->event_time ."</span></fieldset>
							</div>
							<div class='event-main-wrapper'>	
								<div class='content_wrapper'>
									". $event_hosted_by ."
									". $phone_number ."
									". $catName ."
									". $event_description."
									". $event_location ."
									". $event_state ."
									". $customer_email ."
								</div>
								<div class='qr-content'>
									{$qr_code}
								</div>
							</div>
							<div class='action-wrapper'>
							". $eventURL ."
							". $productURL ."
							</div>
						</div>
					</div>
				</div>";
			}
		}else {
			$html = "<div class='empty-event-wrapper'><img src='https://eventmanagement.myappgurus.com/public/logos/no events.png'><h2 class='event-wrapp'>We have no events scheduled at this time.</h2></div>";
		}
		return $html;
	}

	public function upcommingEventsForFrontend(Request $request , $shopId){
		$allEventsData = DB::table('event_data')
						->where('store_id', '=', $shopId)
						->where('event_approve', '=', 1)
						->whereBetween('event_start_date', [today(), today()->addDays(7)])
						->get();

		$html = "";
		if(count($allEventsData) > 0){
			foreach ($allEventsData as $event) {
				$qrContent = "Event Title: " . $event->event_title . "\n";
				$qrContent .= "Event Description: " . $event->event_description . "\n";
				$qrContent .= "Event Hosted By: " . $event->hosted_by . "\n";
				$qrContent .= "Phone Number: " . $event->phone_number . "\n";
				$qrContent .= "Event Location: " . $event->event_location . "\n";
				$qrContent .= "Event State: " . $event->event_state . "\n";
				$qrContent .= "Customer Email: " . $event->customer_email . "\n";

				$qrCodeImageURL = $this->generateQRCodeImageURL($qrContent);	

				$showQrCode = $request->input('event_qrCode') === '1';

				$qr_code = "";
        if ($showQrCode && $event->qr_code) {
					$qr_code = "<div class='qr-code-container'><img src='{$qrCodeImageURL}' class='qr-code-image' /></div>";
        }

				$catData = \App\Models\Category::where(['id' =>  $event->event_category ])->get();
				$eventProductData = DB::table('event_ticket_products')
									->where('store_id', '=', $event->store_id)
									->where('event_id', '=', $event->id)
									->where('status', '=', '1')
									->get();
				if (count($catData) > 0) {
					foreach ($catData as $cat) {
						$catName = "<span class='event-cat'><strong>Category : </strong><span class='end-date'>".$cat->cat_name."</span></span>";
					}
				} else {
					$catName = "";
				}
				
				$productURL = "";
				if($eventProductData){
					foreach ($eventProductData as $eventTicket) {
						$productURL = "<a href='/products/".$eventTicket->product_url."' class='event-ticket-url'>Book Ticket Here</a>";
					}
				} else {
					$productURL = "<span class='event-ticket-not-avia'>Event tickets are not available for now.</span>";
				}
				if($event->event_website_url){
					$eventURL = "<a href='". $event->event_website_url ."' class='event-website'>Visit Our Website</a>";
				} else {
					$eventURL = "";
				}

				if ($event->event_image) {
					$event_image = "<img class='img-fluied' src='". url('/')."/public/images/".$event->event_image ."' id='viewEventForFrontend' e_id='".$event->id."' loading='lazy'/>";
				} else {
					$event_image = "<img class='img-fluied' src='". url('/')."/public/logos/no-img.jpg' id='viewEventForFrontend' e_id='".$event->id."' loading='lazy'/>";
				}

				if ($event->event_description) {
					$event_description = "<span class='event-desc'><strong>Description : </strong><span class='end-date'>". substr($event->event_description,0,300) ."...</span></span>";
				} else {
					$event_description = "";
				}

				if ($event->hosted_by) {
					$event_hosted_by = "<span class='event-hoste'><strong>Hosted By : </strong><span class='end-date'>". $event->hosted_by ."</span></span>";
				} else {
					$event_hosted_by = "";
				}

				if ($event->phone_number) {
					$phone_number = "<span class='event-phone'><strong>Phone Number : </strong><span class='end-date'>". $event->phone_number ."</span></span>";
				} else {
					$phone_number = "";
				}

				if ($event->event_location) {
					$event_location = "<span class='event-location'><strong>Location : </strong><span class='end-date'>". $event->event_location ."</span></span>";
				} else {
					$event_location = "";
				}

				if ($event->event_state) {
					$event_state = "<span class='event-location'><strong>". ($event->store_id == '96125944147' ? "Details : " : " State: ") ."</strong><span class='end-date'>". $event->event_state ."</span></span>";
				} else {
					$event_state = "";
				}

				if ($event->qr_code) {
					$qr_code = "<div class='qr-code-container'><img src='{$qrCodeImageURL}' class='qr-code-image'/></div>";
				} else {
					$qr_code = "";
				}

				if ($event->customer_email) {
					$customer_email = "<span class='event-email'><strong>Mail us on : </strong><span class='end-date'>". $event->customer_email ."</span></span>";
				} else {
					$customer_email = "";
				}
				$html = $html . "<div class='event-wrapp'>
									<div class='event-index'>
									<div class='event-image'>
											".$event_image ."
									</div>
									<div class='event-info'>
											<a href='#' class='view-event' id='viewEventForFrontend' e_id='".$event->id."'><h3 class='event-title'>". $event->event_title ."</h3></a>
											<div class='event-dates'>
													<fieldset class='event-start-date' ><legend>Event Starting on </legend><span class='start-date'>". (($event->store_id == '53771370693' ? date("d M, Y", strtotime($event->event_start_date)) : $event->store_id == '55991533645') ? date("d M, Y", strtotime($event->event_start_date)) : date("d M, Y", strtotime($event->event_start_date))) ."</span></fieldset>
													<fieldset class='event-start-date' ><legend>Event Ending on</legend><span class='end-date'>". (($event->store_id == '53771370693' ? date("d M, Y", strtotime($event->event_end_date)) : $event->store_id == '55991533645') ? date("d M, Y", strtotime($event->event_end_date)) : date("d M, Y", strtotime($event->event_end_date))) ."</span></fieldset>
													<fieldset class='event-start-date' ><legend>Event Time</legend><span class='end-date'>". $event->event_time ."</span></fieldset>
											</div>
											<div class='event-main-wrapper'>	
												<div class='content_wrapper'>
													". $event_hosted_by ."
													". $phone_number ."
													". $catName ."
													". $event_description."
													". $event_location ."
													". $event_state ."
													". $customer_email ."
												</div>
												<div class='qr-content'>
													{$qr_code}
												</div>
											</div>
											<div class='action-wrapper'>
											". $eventURL ."
											". $productURL ."
											</div>
									</div>
									</div>
							</div>";
			}
		}else {
			$html = "<div class='empty-event-wrapper'><img src='https://eventmanagement.myappgurus.com/public/logos/no events.png'><h2 class='event-wrapp'>We have no events scheduled at this time.</h2></div>";
		}
		return $html;
	}

	public function addEventToSubmit(Request $request){
		// dd(request()->eventImage);
		$request->validate([
			'eventName'=>'required',
			'eventStartDate'=>'required|date',
			'eventEndDate'=>'required|date|after_or_equal:eventStartDate',
			'eventTime'=>'required',
		]);

		if (request()->eventImage) {
		$imageName = time().'.'.request()->eventImage->getClientOriginalExtension();
		$uploadImage = request()->eventImage->move(public_path('images'), $imageName);
		} else {
			$imageName = "";
		}



		$event = new EventData([
			'store_id' => $request->input('store_id'),
			'event_title' => $request->input('eventName'),
			'customer_email' => $request->input('eventEmail'),
			'phone_number' => $request->input('eventPhone'),
			'hosted_by' => $request->input('eventHost'),
			'event_image'=> $imageName,
			'event_category'=> $request->input('eventCat'),
			'event_start_date'=> $request->input('eventStartDate'),
			'event_end_date'=> $request->input('eventEndDate'),
			'event_time'=> $request->input('eventTime'),
			'event_state'=> $request->input('eventState'),
			'event_location'=> $request->input('eventLocation'),
			'event_website_url'=> $request->input('eventUrl'),
			'event_description'=> $request->input('eventDesc'),
			'event_vanue'=> $request->input('event_vanue'),
			'qr_code'=> $request->input('event_qrCode'),
			'map' => $request->input('map_checkbox'),
		]);
		$submitData = $event->save();
	
		if ($submitData) {

			if ($request->input('eventEmail')) {
				$email_data = array(
					'email' => $request->input('eventEmail')
				);
				/* Mail::send('mailSubmitEvent', ["eventData"=>$request->input('eventName'), $email_data] , function($message) use ($email_data) {
					$message->from('myappsgurus@gmail.com','Event Management');
					$message->subject("Event Submitted.");
					$message->to($email_data['email']);
					// $message->to('manishbanda26798@gmail.com');
				}); */
				return 1;
			} else {
				return 1;
			}

		} else {
			return 0;
		}
	}

	public function createCategory(){
		$shop = Auth::user();
		$api_version = config('shopify-app')['api_version'];
		$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
		$shopId = $shopData['body']->container['shop']['id'];

		$allCategoryData = DB::table('categories')
								->where('store_id', '=', $shopId)
								->get();
		$successMsg = '';
		return view('create-category',  compact('allCategoryData', 'successMsg'));
		// return view('create-category');
	}

	public function addCategoryData(Request $request){
		$request->validate([
			'categoryName'=>'required',
		]);
		$shop = Auth::user();
		$api_version = config('shopify-app')['api_version'];
		$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
		$shopId = $shopData['body']->container['shop']['id'];
		$category = new Category([
			'store_id' => $shopId,
			'cat_name' => $request->input('categoryName'),
		]);
		$submitData = $category->save();
		// return 1;
		
		if ($submitData) {
			return 1;
		} else {
			return 0;
		}
  }

	public function allCategory(){
		$shop = Auth::user();
		$api_version = config('shopify-app')['api_version'];
		$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
		$shopId = $shopData['body']->container['shop']['id'];

		$allCategoryData = DB::table('categories')
								->where('store_id', '=', $shopId)
								->get();

		return view('allCategoryListing',  compact('allCategoryData'));
	}

	public function removeCat(Request $request){
		// dd($request->all());
		$cat_id = $request->cat_id;
		$deleteData = DB::table('categories')
									->where('id', '=', $cat_id)
									->delete();
		if ($deleteData) {
			$shop = Auth::user();
			$api_version = config('shopify-app')['api_version'];
			$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
			$shopId = $shopData['body']->container['shop']['id'];

			$allCategoryData = DB::table('categories')
									->where('store_id', '=', $shopId)
									->get();

			$successMsg = "You have deleted category successfully..!";

			return 1;
		}
	}

	public function editCategoryValue(Request $request){
		$updateValue = DB::table('categories')
											->where('id', '=', $request->c_id)
											->update(['cat_name' => $request->cat_val]);

		return $updateValue;
	}

	public function getAllCategory($shopID){

		$allCategoryData = DB::table('categories')
								->where('store_id', '=', $shopID)
								->get();



		$html = "";
		if(count($allCategoryData)> 0){
			foreach ($allCategoryData as $cat) {
				$html = $html . "<option value='".$cat->id."'>".$cat->cat_name."</option>";
			}
		}
		return $html;
	}

    public function approvedEvent(){
    	$shop = Auth::user();
			$api_version = config('shopify-app')['api_version'];
			$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
			$shopId = $shopData['body']->container['shop']['id'];

    	$allApprovedEventsData = DB::table('event_data')
    				 ->where('store_id', '=', $shopId)
    				 ->where('event_approve', '=', 1)
						 ->orderBy('created_at', 'desc')
    				 ->get();

    	return view('approvedEvent', compact('allApprovedEventsData'));
    }

    public function pendingEvent(){
    	$shop = Auth::user();
			$api_version = config('shopify-app')['api_version'];
			$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
			$shopId = $shopData['body']->container['shop']['id'];

    	$allPendingEventsData = DB::table('event_data')
    				 ->where('store_id', '=', $shopId)
    				 ->where('event_approve', '=', 0)
						 ->orderBy('created_at', 'desc')
    				 ->get();

    	return view('pendingEvent', compact('allPendingEventsData'));
    }

    public function approveEventForListing(Request $request){
    	$updateValue = DB::table('event_data')
	                      ->where('id', '=', $request->e_id)
	                      ->update(['event_approve' => 1]);

	    if ($updateValue) {
		    $getDataOfEvent = DB::table('event_data')
		                      ->where('id', '=', $request->e_id)
		                      ->first();

		    $event_email = $getDataOfEvent->customer_email;
		    $event_title = $getDataOfEvent->event_title;
		    
		    if ($event_email) {
			    $email_data = array(
						'name' => $request->get('name'),
						'email' => $event_email,
						'user_message' => $request->get('message')
					);

					/*  Mail::send('mailApproveEvent', ["eventData"=>$event_title, $email_data] , function($message) use ($email_data) {
						$message->from('myappsgurus@gmail.com','Event Management');
						$message->subject("Event Approved");
						$message->to($email_data['email']);
						// $message->to('manishbanda26798@gmail.com');
					}); */

					return 1;
		    } else {
		    	return 1;
		    }
		} else {
	    	return 0;
	    }

    }

    public function rejectEventForListing(Request $request){
    	$updateValue = DB::table('event_data')
	                      ->where('id', '=', $request->e_id)
	                      ->update(['event_approve' => 2]);

	    $getEventTicketData = DB::table('event_ticket_products')
		                      ->where('event_id', '=', $request->e_id)
		                      ->first();

		if($getEventTicketData){
			$shop = Auth::user();
			$api_version = config('shopify-app')['api_version'];
			$query = '{
				mutation {
					productDelete(input: {id: "gid://shopify/Product/'.$getEventTicketData->product_id.'"}) {
						deletedProductId
						userErrors {
							field
							message
						}
					}
				}
			}';
			$deleteProduct = $shop->api()->graph($query);
			$deleteTicket =  DB::table('event_ticket_products')
												 ->where('event_id', '=', $request->e_id)
												 ->delete();

			$deleteEvent =  DB::table('event_data')
												->where('id', '=', $request->e_id)
												->delete();
			return 1;
		} else {
			if ($updateValue) {
				$getDataOfEvent = DB::table('event_data')
														->where('id', '=', $request->e_id)
														->first();

				$event_email = $getDataOfEvent->customer_email;
				$event_title = $getDataOfEvent->event_title;

				if ($event_email) {
					$email_data = array(
						'name' => $request->get('name'),
						'email' => $event_email,
						'user_message' => $request->get('message')
					);
					return 1;
				} else {
					return 1;
				}
			} else {
				return 0;
			}
		}
	}

	public function viewEvent(Request $request){
		$eventsData = DB::table('event_data')
						->where('id', '=', $request->e_id)
						->get();

		$html = "";
		if(count($eventsData) > 0){
			foreach ($eventsData as $event) {
							$catData = \App\Models\Category::where(['id' =>  $event->event_category ])->get();
							if (count($catData) > 0) {
								foreach ($catData as $cat) {
									$catName = "<span class='event-cat'><strong>Category : </strong>".$cat->cat_name."</span>";
								}
							} else {
								$catName = "";
							}
							if($event->event_website_url){
								$eventUrl = "<a href='". $event->event_website_url ."' class='event-website'>Visit Our Website</a>";
							} else {
								$eventUrl = "";
							}


							if ($event->event_image) {
								$event_image = "<img class='img-fluied' src='". url('/')."/public/images/".$event->event_image ."'loading='lazy' id='viewEventForFrontend' e_id='".$event->id."' />";
							} else {
								$event_image = "<img class='img-fluied' src='". url('/')."/public/logos/no-img.jpg' id='viewEventForFrontend' e_id='".$event->id."' loading='lazy' />";
							}

							if ($event->event_description) {
								$event_description = "<span class='event-desc'><strong>Description : </strong><span class='end-date'>". substr($event->event_description,0,300) ."...</span></span>";
							} else {
								$event_description = "";
							}

							if ($event->hosted_by) {
								$event_hosted_by = "<span class='event-hoste'><strong>Hosted By : </strong><span class='end-date'>". $event->hosted_by ."</span></span>";
							} else {
								$event_hosted_by = "";
							}

							if ($event->phone_number) {
								$phone_number = "<span class='event-phone'><strong>Phone Number : </strong><span class='end-date'>". $event->phone_number ."</span></span>";
							} else {
								$phone_number = "";
							}

							if ($event->event_location) {
								$event_location = "<span class='event-location'><strong>Location : </strong><span class='end-date'>". $event->event_location ."</span></span>";
							} else {
								$event_location = "";
							}

							if ($event->event_state) {
								$event_state = "<span class='event-location'><strong>". ($event->store_id == '96125944147' ? "Details : " : " State: ") ."</strong><span class='end-date'>". $event->event_state ."</span></span>";
							} else {
								$event_state = "";
							}

							if ($event->customer_email) {
								$customer_email = "<span class='event-email'><strong>Mail us on : </strong><span class='end-date'>". $event->customer_email ."</span></span>";
							} else {
								$customer_email = "";
							}
							if ($event->event_approve == 1) {
								$formData = "<a href='#' id='manageEventTicket' e_id='". $event->id ."'>Manage Ticket</a> 
											<span class='event-approve'>Approved</span>
											<form action='". url('/rejectEventForListing') ."' method='POST'>
													<input type='hidden' name='e_id' id='e_id' value='". $event->id ."' />
													<button type='submit' class='btn btn-sm btn-danger'>Reject Event</button>
											</form>";
							} else {
								$formData = "<span class='event-pending'>Pending</span>
												<form action='". url('/approveEventForListing') ."' method='POST'>
														<input type='hidden' name='e_id' id='e_id' value='". $event->id ."' />
														<button type='submit' class='btn btn-sm btn-primary'>Approve Event</button>
												</form>
												<form action='". url('/rejectEventForListing') ."' method='POST'>
														<input type='hidden' name='e_id' id='e_id' value='". $event->id ."' />
														<button type='submit' class='btn btn-sm btn-danger'>Reject Event</button>
												</form>";	
							}
							$html = $html . "<div class='event-wrapp'>
													<div class='event-index'>
												<div class='event-image'>
														".$event_image ."
												</div>
												<div class='event-info'>
														<h3 class='event-title'>". $event->event_title ."</h3>
														<div class='event-dates'>
																<fieldset class='event-start-date' ><legend>Event Starting on</legend><span class='start-date'>". (($event->store_id == '53771370693' ? date("d M, Y", strtotime($event->event_start_date)) : $event->store_id == '55991533645') ? date("d M, Y", strtotime($event->event_start_date)) : date("d M, Y", strtotime($event->event_start_date))) ."</span></fieldset>
																<fieldset class='event-start-date'><legend>Event Ending on</legend><span class='end-date'>". (($event->store_id == '53771370693' ? date("d M, Y", strtotime($event->event_end_date)) : $event->store_id == '55991533645') ? date("d M, Y", strtotime($event->event_end_date)) : date("d M, Y", strtotime($event->event_end_date))) ."</span></fieldset>
																<fieldset class='event-start-date'><legend>Event Time</legend><span class='end-date'>". $event->event_time ."</span></fieldset>
														</div>
														". $event_hosted_by ."
														". $phone_number ."
														" .$catName. "
														". $event_description ."
														". $event_location ."
														". $event_state ."
														". $customer_email ."
														". $eventUrl ."
														".$formData."
												</div>
												</div>
										</div>";
			}
		} else {
			$html = "<div class='empty-event-wrapper'><img src='https://eventmanagement.myappgurus.com/public/logos/no events.png'><h2 class='event-wrapp'>We have no events scheduled at this time.</h2></div>";
		}

		return $html;
	}

	public function manageEventTicket(Request $request){
		$eventsData = DB::table('event_data')
										->where('id', '=', $request->e_id)
										->get();

		$html = "";
		if (count($eventsData) > 0) {
			foreach ($eventsData as $event) {

				$eventTicketData = DB::table('event_ticket_products')
														 ->where('event_id', '=', $event->id)
														 ->first();


			$shop = Auth::user();
			$api_version = config('shopify-app')['api_version'];
			$shopAllData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
			// dd($shopAllData);
			$shopCurrencySign = $shopAllData['body']->container['shop']['currency'];
		
			if ($eventTicketData) {
				$productDataHandle = $eventTicketData->product_id;
				$query = '{
					product(id:"gid://shopify/Product/'.$productDataHandle.'") {
						id
						title
						variants(first: 50) {
							nodes {
								id
								price
								inventoryQuantity
							}
						}
					}
				}';
				$productsData = $shop->api()->graph($query)['body']->container['data']['product'];
				if ($productsData != null) {
					$productsData = $productsData['variants']['nodes'];
					foreach ($productsData as $prd_variants) {
						$var_price = $prd_variants['price'];
						$var_qty = $prd_variants['inventoryQuantity'];
					}
				} else {
					$var_price = "";
					$var_qty = "";
				}
			} else {
				$var_price = "";
				$var_qty = "";
			}

			if ($event->event_image) {
				$event_image = "<img class='img-fluied' src='". url('/')."/public/images/".$event->event_image ."' id='viewEventForFrontend' e_id='".$event->id."' loading='lazy'/>";
			} else {
				$event_image = "<img class='img-fluied' src='". url('/')."/public/logos/no-img.jpg' id='viewEventForFrontend' e_id='".$event->id."' loading='lazy'/>";
			}

			if ($event->event_description) {
				$event_description = "<span class='ticket_des'>".$event->event_description."</span>";
			} else {
				$event_description = "";
			}

			if ($event->event_location) {
				$event_location = "<span class='ticket_start_date'> <b>Event Location</b> : ".$event->event_location."</span>";
			} else {
				$event_location = "";
			}

			if ($event->event_state) {
				$event_state = "<span class='ticket_start_date'> <b>Event State</b> : ".$event->event_state."</span>";
			} else {
				$event_state = "";
			}

			if ($event->customer_email) {
				$customer_email = "<span class='event-mail'><b>".$event->customer_email."</b></span>";
			} else {
				$customer_email = "";
			}

			if ($event->event_website_url) {
				$event_website_url = "<a href='".$event->event_website_url."' class='event-link'><b> Visit Our Website</b> </a>";
			} else {
				$event_website_url = "";
			}
			

			$ticketDescription = "<div class='ticket-description'>".$event_description."<span class='ticket_start_date'> <b>Event Start Date</b> : ".($event->store_id == '53771370693' ? date("d M, Y", strtotime($event->event_start_date)) : date("d M, Y", strtotime($event->event_start_date)))."</span><span class='ticket_start_date'> <b>Event End Date</b> : ".($event->store_id == '53771370693' ? date("d M, Y", strtotime($event->event_end_date)) : date("d M, Y", strtotime($event->event_end_date)))."</span><span class='ticket_start_date'> <b>Event Time</b> : ".$event->event_time."</span>".$event_location." ".$event_state."".$event_website_url."".$customer_email."</div>";
			$ticketDescription = strip_tags($ticketDescription);
			$html = $html . "<div class='event-ticket-wrapper'>
												<a class='all-events' href='javascript:void(0)' onclick='location.reload()'> < All Events</a>
												<div class='event-ticket-success'></div>
											<div class='event-form'>
												<div class='event-img'>
													".$event_image ."
												</div>
												<form id='createEventTicket' autocomplete='false' onsubmit='return false'>
													<input type='hidden' name='e_id' id='e_id' value='".$event->id."' />
													<div class='form-group'>
																		<label for='exampleInputEmail1'>Event Name:</label>
																		<input type='text' class='form-control' id='eventName' name='eventName' aria-describedby='emailHelp' value='".$event->event_title."'  disabled='disabled' />
																</div>
																<div class='form-group full-width'>
																		<label for='exampleInputEmail1'>Event Description:</label>
																		<textarea class='form-control' id='eventDesc' name='eventDesc' aria-describedby='emailHelp' disabled='disabled' >".$ticketDescription."</textarea>
																</div>
																<div class='form-group'>
																		<label class='required' for='exampleInputEmail1'>Ticket Price (".$shopCurrencySign."):</label>
																		<div class='input-group mb-2'>
																		<input type='number' class='form-control' id='eventPrice'  name='eventPrice'  value='".$var_price."' />
																	</div>
																</div>
																<div class='form-group'>
																		<label class='required' for='exampleInputEmail1'>Ticket Quantity:</label>
																		<input type='number' class='form-control' id='eventQty' name='eventQty' aria-describedby='emailHelp' value='".$var_qty."'/>
																		<span id='qty-error'></span>
																</div>
																<button type='submit' id='submit-btn-text' class='btn btn-primary'>Submit</button>
												</form>
											</div>
										</div><script> $('textarea').each(function () {
						this.setAttribute('style', 'height:' + (this.scrollHeight) + 'px;overflow-y:hidden;');
				}).on('input', function () {
						this.style.height = 'auto';
						this.style.height = (this.scrollHeight) + 'px';
				});</script>";
			}
		} else {
			$html = "<div class='empty-event-wrapper'><img src='https://eventmanagement.myappgurus.com/public/logos/no events.png'><h2 class='event-wrapp'>We have no events scheduled at this time.</h2></div>";
		}

		return $html;
	}

    public function createEventTicket(Request $request){
    	$request->validate([
				'eventQty'=>'required',
				'eventPrice' => 'required',
			]);

			$eventsData = DB::table('event_data')
											->where('id', '=', $request->e_id)
											->get();

    	if (count($eventsData) > 0) {
    		foreach ($eventsData as $event) {
				if ($event->event_image) {
					$event_image = "<img class='img-fluied' src='". url('/')."/public/images/".$event->event_image ."' loading='lazy'/>";
				} else {
					$event_image = "<img class='img-fluied' src='". url('/')."/public/logos/no-img.jpg' loading='lazy'/>";
				}

				if ($event->event_description) {
					$event_description = "<span class='ticket_des'>".$event->event_description."</span>";
				} else {
					$event_description = "";
				}

				if ($event->event_location) {
					$event_location = "<span class='ticket_start_date'> <b>Event Location</b> : ".$event->event_location."</span>";
				} else {
					$event_location = "";
				}

				if ($event->event_state) {
					$event_state = "<span class='ticket_start_date'> <b>Event State</b> : ".$event->event_state."</span>";
				} else {
					$event_state = "";
				}

				if ($event->customer_email) {
					$customer_email = "<span class='event-mail'><b>".$event->customer_email."</b></span>";
				} else {
					$customer_email = "";
				}

				if ($event->event_website_url) {
					$event_website_url = "<a href='".$event->event_website_url."' class='event-link'><b> Visit Our Website</b> </a>";
				} else {
					$event_website_url = "";
				}

				$productDescription = "<style>.ticket-description span{display:block;}</style><div class='ticket-description'>".$event_description."<span class='ticket_start_date'> <b>Event Start Date</b> : ".($event->store_id == '53771370693' ? date("d M, Y", strtotime($event->event_start_date)) : date("d M, Y", strtotime($event->event_start_date)))."</span><span class='ticket_start_date'> <b>Event End Date</b> : ".($event->store_id == '53771370693' ? date("d M, Y", strtotime($event->event_end_date)) : date("d M, Y", strtotime($event->event_end_date)))."</span><span class='ticket_start_date'> <b>Event Time</b> : ".$event->event_time."</span>".$event_location."".$event_state."".$event_website_url."".$customer_email."</div>";
				$productTitle = $event->event_title;
				$productQty = intval($request->input('eventQty'));
				$productPrice = $request->input('eventPrice');
				$productImage = url('/')."/public/images/".$event->event_image;
				if (!$productImage) {
					$productImage = url('/')."/public/logos/no-img.jpg";
				}
				$productSKU = str_replace(' ', '_', $productTitle);
				$productCategory = DB::table('categories')
										->where('id', '=', $event->event_category)
										->first();
				if($productCategory){
					$cat_name = $productCategory->cat_name;
				} else {
					$cat_name = $productTitle;
				}
    		}
    	}

    	$getEventTicketData = DB::table('event_ticket_products')
															->where('event_id', '=', $request->e_id)
															->first();

    	$shop = Auth::user();
			$api_version = config('shopify-app')['api_version'];
			if ($getEventTicketData) {
				$productsVariantsLocationData = $shop->api()->rest('GET', '/admin/api/'.$api_version.'/locations.json')['body']->container['locations'];
				foreach ($productsVariantsLocationData as $item) {
					$productsVariantsLocationId = $item['id'];
				}

			$productTicketId = $getEventTicketData->product_id;
			$query = '{
				product(id:"gid://shopify/Product/'.$productTicketId.'") {
					id
					title
					variants(first: 50) {
						nodes {
							id
							price
							inventoryQuantity
						}
					}
				}
			}';
			$productsVariantsData = $shop->api()->graph($query)['body']->container['data']['product'];
			if ($productsVariantsData != null) {
				$productsVariantsData = $productsVariantsData['variants']['nodes'];
				foreach ($productsVariantsData as $prd_variants) {
					$variant_id = $prd_variants['id'];
					$var_id = $prd_variants['inventory_item_id'];
				}
			} else {
				$variant_id = "";
				$var_id = "";
			}
			if ($variant_id != "" && $var_id != "") {
				$updateProductPrice = $shop->api()->rest('put', '/admin/api/'.$api_version.'/variants/'.$variant_id.'.json', [
														"variant" => [
																"id" => $variant_id,
																"price" => $productPrice
															]
														]);
				
				$productUpdate = $shop->api()->rest('post', '/admin/api/'.$api_version.'/inventory_levels/set.json', [
														"location_id" => $productsVariantsLocationId,
														"inventory_item_id" => $var_id,
															"available" => $productQty
														]);
				
				if ($productUpdate) {
					return 1;
				} else  {
					return 0;
				}
			} else {
				return 0;
			}
		} else {
			$query = 'mutation productCreate($input: ProductInput!) {
				productCreate(input: $input) {
					product {
						id
						handle
						title
						variants(first: 1) {
							edges {
								node {
									id
									price
									sku
									inventoryQuantity
								}
							}
						}
					}
					userErrors {
						field
						message
					}
				}
			}';
		
			$variables = [
				"input" => [
					"title" => $productTitle,
					"descriptionHtml" => $productDescription,
					"variants" => [
						[
							"price" => $productPrice,
							"sku" => $productSKU,
							"inventoryManagement" => "SHOPIFY",
							"inventoryQuantities" => [
								"availableQuantity" => $productQty,
								"locationId" => "gid://shopify/Location/first" // You might need to get the actual location ID
							],
							"options" => [$cat_name]
						]
					],
					"options" => [
						[
							"name" => "Category",
							"values" => [$cat_name]
						]
					],
					"images" => [
						[
							"src" => $productImage
						]
					]
				]
			];
			$productCreate = $shop->api()->graph($query, $variables);
			$productHandle = $productCreate['body']->container['product']['handle'];
			$productId = $productCreate['body']->container['product']['id'];
			$productURL = $productHandle;
			if($productCreate){
				$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
				$shopId = $shopData['body']->container['shop']['id'];

				$addEventTicketProduct = new EventTicketProduct([
					'store_id' => $shopId,
					'event_id' => $request->e_id,
					'product_url' => $productURL,
					'product_id' => explode('/', $productId)[3],
				]);
				$submitData = $addEventTicketProduct->save();

				if ($submitData) {
					return 1;
				} else  {
					return 0;
				}
			} else {
				return 0;
			}
		}
	}

	public function deleteProduct(Request $request){

		$e_id = $request->input('event_id');

		$eventsData = DB::table('event_ticket_products')
						->where('event_id', '=', $e_id)
						->first();

		$shop = Auth::user();
		$api_version = config('shopify-app')['api_version'];
		$query = '{
			mutation {
				productDelete(input: {id: "gid://shopify/Product/'.$eventsData->product_id.'"}) {
					deletedProductId
				}
			}
		}';
		$deleteProduct = $shop->api()->graph($query);
		$deleteTicket =  DB::table('event_ticket_products')
									->where('event_id', '=', $e_id)
									->delete();

		$deleteEvent =  DB::table('event_data')
									->where('id', '=', $e_id)
									->delete();

		return back()->with('success','You have successfully deleted data.');
	}

	public function disableProduct(Request $request){
		$e_id = $request->input('event_id');
		$eventsData = DB::table('event_ticket_products')
			->where('event_id', '=', $e_id)
			->first();

		$shop = Auth::user();
		$api_version = config('shopify-app')['api_version'];
		if ($eventsData->status === '1') {
			$disableProduct = $shop->api()->rest('put', '/admin/api/'.$api_version.'/products/'.$eventsData->product_id.'.json', [
														"product" => [
																			"id" => $eventsData->product_id,
																			"published_at" => ""
																]
																	]);

			if ($disableProduct) {
				$updateValue = DB::table('event_ticket_products')
												->where('event_id', '=', $e_id)
												->update(['status' => '0']);

				return 1;
			}
		} else {
			$published_at = (new DateTime())->format('c');
			$enableProduct = $shop->api()->rest('put', '/admin/api/'.$api_version.'/products/'.$eventsData->product_id.'.json', [
														"product" => [
																			"id" => $eventsData->product_id,
																			"published_at" => $published_at
																]
																	]);

			if ($enableProduct) {
				$updateValue = DB::table('event_ticket_products')
												->where('event_id', '=', $e_id)
												->update(['status' => '1']);

					return 2;
			}
		}
	}

	public function viewEventForFrontend(Request $request,$e_id) {
		$eventsData = DB::table('event_data')
						->where('id', '=', $e_id)
						->get();

		$html = "";
		if(count($eventsData) > 0){
			foreach ($eventsData as $event) {
				$qrContent = "Event Title: " . $event->event_title . "\n";
				$qrContent .= "Event Description: " . $event->event_description . "\n";
				$qrContent .= "Event Hosted By: " . $event->hosted_by . "\n";
				$qrContent .= "Phone Number: " . $event->phone_number . "\n";
				$qrContent .= "Event Location: " . $event->event_location . "\n";
				$qrContent .= "Event State: " . $event->event_state . "\n";	
				$qrContent .= "Customer Email: " . $event->customer_email . "\n";

				$qrCodeImageURL = $this->generateQRCodeImageURL($qrContent);	

				$showQrCode = $request->input('event_qrCode') === '1';
				

				$qr_code = "";
				if ($showQrCode && $event->qr_code) {
					$qr_code = "<div class='qr-code-container'><img src='{$qrCodeImageURL}' class='qr-code-image' /></div>";
				}

				// $showMap = $request->input('map_checkbox') === '1';
				$showMap = $event->map === '1';

					$eventLocation = $event->event_location;
					$eventState = $event->event_state;

					$latitude = 0.0; 
					$longitude = 0.0;
					
					$geocodeResponse = file_get_contents("https://maps.googleapis.com/maps/api/geocode/json?address=" . urlencode($eventLocation . ', ' . $eventState) . "&key=AIzaSyD12YDnJaHjHGRDB4RyblhmukO8iecwrr4");
					$geocodeData = json_decode($geocodeResponse);

					if ($geocodeData && $geocodeData->status === "OK") {	
						$latitude = $geocodeData->results[0]->geometry->location->lat;
						$longitude = $geocodeData->results[0]->geometry->location->lng;
					}

					$mapDiv = '';
					if ($showMap) {
						$mapDiv = "<div class='event-map' style='width:100%;'>
												<div id='map-{$event->id}' style='height: 250px; width: 100%;'></div>	
												<div class='direction-btn' style='display:none'>
													<span>Check location direction</span>
													<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-box-arrow-up-right' viewBox='0 0 16 16'>
														<path fill-rule='evenodd' d='M8.636 3.5a.5.5 0 0 0-.5-.5H1.5A1.5 1.5 0 0 0 0 4.5v10A1.5 1.5 0 0 0 1.5 16h10a1.5 1.5 0 0 0 1.5-1.5V7.864a.5.5 0 0 0-1 0V14.5a.5.5 0 0 1-.5.5h-10a.5.5 0 0 1-.5-.5v-10a.5.5 0 0 1 .5-.5h6.636a.5.5 0 0 0 .5-.5z'/>
														<path fill-rule='evenodd' d='M16 .5a.5.5 0 0 0-.5-.5h-5a.5.5 0 0 0 0 1h3.793L6.146 9.146a.5.5 0 1 0 .708.708L15 1.707V5.5a.5.5 0 0 0 1 0v-5z'/>
													</svg>	
												</div>									
											</div>";
					}

					$javascript = "
							
					<script>
						function showMap() {
							const geocoder = new google.maps.Geocoder();
							const address = '{$eventLocation}';
							const mapDirectionButton = document.querySelector('.direction-btn');

							mapDirectionButton.style.display = 'inline-block';

	
							geocoder.geocode({ address: address }, function (results, status) {
								if (status === google.maps.GeocoderStatus.OK) {
									const mapOptions = {
										center: results[0].geometry.location,
										zoom: 15
									};

									const map = new google.maps.Map(document.querySelector('#map-{$event->id}'), mapOptions);
									const marker = new google.maps.Marker({
										position: results[0].geometry.location,
										map: map,
										title: '{$eventLocation}'
									});

									mapDirectionButton.addEventListener('click', function () {
										const mapsUrl = 'https://www.google.com/maps?q=' + {$latitude} + ',' + {$longitude};
										window.open(mapsUrl, '_blank');
									});

									marker.addListener('click', function () {
										const mapsUrl = 'https://www.google.com/maps?q=' + {$latitude} + ',' + {$longitude};
										window.open(mapsUrl, '_blank');
									});
								} else {
									alert('Geocode was not successful for the following reason: ' + status);
								}
							});
						}	
						showMap();
					</script>";
				$html .= $javascript;
			
				$catData = \App\Models\Category::where(['id' =>  $event->event_category ])->get();
				$eventProductData = DB::table('event_ticket_products')
									->where('store_id', '=', $event->store_id)
									->where('event_id', '=', $event->id)
									->where('status', '=', '1')
									->get();
				if (count($catData) > 0) {
					foreach ($catData as $cat) {
						$catName = "<span class='event-cat'><strong>Category : </strong><span class='end-date'>".$cat->cat_name."</span></span>";
					}
				} else {
					$catName = "";
				}
				$productURL = "";
				if($eventProductData){
					foreach ($eventProductData as $eventTicket) {
						$productURL = "<a href='/products/".$eventTicket->product_url."' class='event-ticket-url'>Book Ticket Here</a>";
					}
				} else {
					$productURL = "<span class='event-ticket-not-avia'>Event tickets are not available for now.</span>";
				}
				if($event->event_website_url){
					$eventURL = "<a href='". $event->event_website_url ."' class='event-website'>Visit Our Website</a>";
				} else {
					$eventURL = "";
				}

				if ($event->event_image) {
					$event_image = "<img class='img-fluied' src='". url('/')."/public/images/".$event->event_image ."' id='viewEventForFrontend' e_id='".$event->id."' loading='lazy' />";
				} else {
					$event_image = "<img class='img-fluied' src='". url('/')."/public/logos/no-img.jpg' id='viewEventForFrontend' e_id='".$event->id."' loading='lazy'/>";
				}

				if ($event->event_description) {
					$event_description = "<span class='event-desc'><strong>Description : </strong><span class='end-date'>". substr($event->event_description,0,300) ."...</span></span>";
				} else {
					$event_description = "";
				}

				if ($event->hosted_by) {
					$event_hosted_by = "<span class='event-hoste'><strong>Hosted By : </strong><span class='end-date'>". $event->hosted_by ."</span></span>";
				} else {
					$event_hosted_by = "";
				}

				if ($event->phone_number) {
					$phone_number = "<span class='event-phone'><strong>Phone Number : </strong><span class='end-date'>". $event->phone_number ."</span></span>";
				} else {
					$phone_number = "";
				}

				if ($event->event_location) {
					$event_location = "<span class='event-location'><strong>Location : </strong><span class='end-date'>". $event->event_location ."</span></span>";
				} else {
					$event_location = "";
				}

				if ($event->event_state) {
					$event_state = "<span class='event-location'><strong>". ($event->store_id == '96125944147' ? "Details : " : " State: ") ."</strong><span class='end-date'>". $event->event_state ."</span></span>";
				} else {
					$event_state = "";
				}

				if ($event->qr_code) {
					$qr_code = "<div class='qr-code-container'><img src='{$qrCodeImageURL}' class='qr-code-image'/></div>";
				} else {
					$qr_code = "";
				}

				if ($event->customer_email) {
					$customer_email = "<span class='event-email'><strong>Mail us on : </strong><span class='end-date'>". $event->customer_email ."</span></span>";
				} else {
					$customer_email = "";
				}
				$html = $html . "<div class='event-wrapp'>
										<div class='event-index'>
											<div class='event-image'>
												".$event_image ."
											</div>
											<div class='event-info'>
												<h3 class='event-title'>". $event->event_title ."</h3>
												<div class='event-dates'>
													<fieldset class='event-start-date' ><legend>Event Starting on </legend> <span class='start-date'>". (($event->store_id == '53771370693' ? date("d M, Y", strtotime($event->event_start_date)) : $event->store_id == '55991533645') ? date("d M, Y", strtotime($event->event_start_date)) : date("d M, Y", strtotime($event->event_start_date))) ."</span></fieldset>
													<fieldset class='event-start-date' ><legend>Event Ending on </legend> <span class='end-date'>". (($event->store_id == '53771370693' ? date("d M, Y", strtotime($event->event_end_date)) : $event->store_id == '55991533645') ? date("d M, Y", strtotime($event->event_end_date)) : date("d M, Y", strtotime($event->event_end_date))) ."</span></fieldset>
													<fieldset class='event-start-date' ><legend>Event Time </legend> <span class='end-date'>". $event->event_time ."</span></fieldset>
												</div>
												<div class='event-main-wrapper'>	
													<div class='content_wrapper'>
														". $event_hosted_by ."
														". $phone_number ."
														". $catName ."
														". $event_description."
														". $event_location ."
														". $event_state ."
														". $customer_email ."
													</div>
													<div class='qr-content'>
														{$qr_code}
													</div>
												</div>
												<div class='action-wrapper'>
													". $eventURL ."
													".$productURL."
												</div>
												{$mapDiv}
											</div>
											</div>
										</div>";
							// dd($html);
			}
		} else {
			$html = "<div class='empty-event-wrapper'><img src='https://eventmanagement.myappgurus.com/public/logos/no events.png'><h2 class='event-wrapp'>We have no events scheduled at this time.</h2></div>";
		}

		return $html;
	}

	public function authuntication(Request $request){
		$shopName = $request->shopName;
		$billing_enable = config('shopify-app')['billing_enabled'];
		if ($billing_enable == true) {
			$getValue = DB::table('users')
										->where('name', '=', $shopName)
										->first();
			if($getValue->shopify_freemium == 1) {
				return 1;
			} else {
				$shop_id = $getValue->id;
				$auth = DB::table('charges')
									->where('user_id', '=', $shop_id)
									->where('status', '=', 'active')
									->first();
				if($auth){
					return 1;
				} else {
					return 0;
				}
			}
		} else {
			return 1;
		}
	}

	public function getAllEventsDataCalender($shopId){
		$allEventsData = DB::table('event_data')
							->select('id','event_title','event_start_date','event_end_date','event_time')
							->where('store_id', '=', $shopId)
							->where('event_approve', '=', 1)
							->get();

		return $allEventsData;
	}

	public function manageAllTickets(){
		// dd((new DateTime())->format('c'));
		$shop = Auth::user();
		$api_version = config('shopify-app')['api_version'];
		$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
		$shopId = $shopData['body']->container['shop']['id'];

		$allEventsTicketsData = DB::table('event_ticket_products')
								->where('store_id', '=', $shopId)
								->get();

		// dd($allEventsTicketsData);
		return view('eventTicketsData', compact('allEventsTicketsData'));

	}

	public function setValueForCol($shopId, $col_name, $col_value){
		$updateValue = DB::table('required_fields_data')
											->where('store_id', '=', $shopId)
											->update([$col_name => $col_value]);

		return $updateValue;
	}

	public function emailRequired(Request $request){
		$shop = Auth::user();
		$api_version = config('shopify-app')['api_version'];
		$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
		$shopId = $shopData['body']->container['shop']['id'];

		$updateValue = $this->setValueForCol($shopId, 'email', $request->emailRequired);    	
		return 1;
	}

	public function phoneRequired(Request $request){
		$shop = Auth::user();
		$api_version = config('shopify-app')['api_version'];
		$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
		$shopId = $shopData['body']->container['shop']['id'];
		$updateValue = $this->setValueForCol($shopId, 'phone_number', $request->phoneRequired);    	
		return $updateValue;
	}

	public function hostRequired(Request $request){
		$shop = Auth::user();
		$api_version = config('shopify-app')['api_version'];
		$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
		$shopId = $shopData['body']->container['shop']['id'];
		$updateValue = $this->setValueForCol($shopId, 'hosted_by', $request->hostRequired);    	
		return $updateValue;
	}

	public function categoryRequired(Request $request){
		$shop = Auth::user();
		$api_version = config('shopify-app')['api_version'];
		$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
		$shopId = $shopData['body']->container['shop']['id'];
		$updateValue = $this->setValueForCol($shopId, 'event_cat', $request->categoryRequired);    	
		return $updateValue;
	}

	public function locationRequired(Request $request){
		$shop = Auth::user();
		$api_version = config('shopify-app')['api_version'];
		$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
		$shopId = $shopData['body']->container['shop']['id'];
		$updateValue = $this->setValueForCol($shopId, 'location', $request->locationRequired);    	
		return $updateValue;
	}

	public function stateRequired(Request $request){
		$shop = Auth::user();
		$api_version = config('shopify-app')['api_version'];
		$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
		$shopId = $shopData['body']->container['shop']['id'];
		$updateValue = $this->setValueForCol($shopId, 'state', $request->stateRequired);    	
		return $updateValue;
	}

	public function websiteRequired(Request $request){
		$shop = Auth::user();
		$api_version = config('shopify-app')['api_version'];
		$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
		$shopId = $shopData['body']->container['shop']['id'];
		$updateValue = $this->setValueForCol($shopId, 'website_url', $request->websiteRequired);    	
		return $updateValue;
	}

	public function imageRequired(Request $request){
		$shop = Auth::user();
		$api_version = config('shopify-app')['api_version'];
		$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
		$shopId = $shopData['body']->container['shop']['id'];
		$updateValue = $this->setValueForCol($shopId, 'image', $request->imageRequired);    	
		return $updateValue;
	}

	public function videoRequired(Request $request){
		$shop = Auth::user();
		$api_version = config('shopify-app')['api_version'];
		$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
		$shopId = $shopData['body']->container['shop']['id'];
		$updateValue = $this->setValueForCol($shopId, 'video', $request->videoRequired);    	
		return $updateValue;
	}

	public function descRequired(Request $request){
		$shop = Auth::user();
		$api_version = config('shopify-app')['api_version'];
		$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
		$shopId = $shopData['body']->container['shop']['id'];
		$updateValue = $this->setValueForCol($shopId, 'event_desc', $request->descRequired);    	
		return $updateValue;
	}

	public function getRequiredData($shopId){
		$allRequiredData = DB::table('required_fields_data')
													->where('store_id', '=', $shopId)
													->get();

		return $allRequiredData;
	}

	public function search($shopID,Request $request){
		$searchData = EventData::where('store_id', '=', $shopID)
														->where('event_approve', '=', 1)
														->where('event_title','LIKE',  $request['query']."%")
														->get();
		$productData = '';
		foreach($searchData as $search){
			$searchId = $search->id;
			$product = EventTicketProduct::where('store_id','=',$shopID)->where('event_id',$searchId)->first();
			$productData = $productData."<li class='product'><img src='".url('/')."/public/images/".$search->event_image."' alt='product-img'/><a href='/products/".$product->product_url."'>".$search->event_title."</a></li>";
		}
		return $productData;
	}
	// Klaviyo Integration...

	public function integration_klaviyo() {
		$klaviyoLists = []; 
		return view('klaviyo-Integrate',compact('klaviyoLists'));
	}

	public function saveSettings(Request $request) {
		$request->validate([
			'klaviyoApiKey' => 'required|string',
		]);
		$klaviyoApiKey = $request->input('klaviyoApiKey');
		// $this->addEventData($request, $klyoApiKey);
		$user = Auth::user();
		if (!$user) {
			return response()->json(['error' => 'User not authenticated'], 401);
		}
		$storeName = $user->name;
		$klaviyo_Api = klaviyo_api_keys::updateOrCreate(
			['store_name' => $storeName],
			['klaviyo_api_key' => $klaviyoApiKey]
		);
		$endpoint = "https://a.klaviyo.com/api/v2/lists?api_key={$klaviyoApiKey}";
		$response = Http::get($endpoint);
		if ($response->successful()) {
			$klaviyoLists = $response->json();
		} else {
			$klaviyoLists = [];
		}
		return response()->json(['klaviyo_lists' => $klaviyoLists]);
	}
}


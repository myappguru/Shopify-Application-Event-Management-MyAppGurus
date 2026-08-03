@extends('shopify-app::layouts.default')
@section('content')
	<div class="event-wrapper" id="eventWrapper">
		@if(count($allApprovedEventsData)>0)
			<!-- @if(session()->get('success'))
				<div class="alert alert-success">
					{{ session()->get('success') }}  
				</div>
			@endif
			@if ($errors->any())
				<div class="alert alert-danger">
					<ul>
						@foreach ($errors->all() as $error)
							<li>{{ $error }}</li>
						@endforeach
					</ul>
				</div>
			@endif -->
			@foreach($allApprovedEventsData as $event)
				<div class="event-wrapp">
					<div class="event-image">
						@if($event->event_image)
							<img class="img-fluied" src="{{ url('/') }}/public/images/{{ $event->event_image }}" />
						@else
							<img class="img-fluied" src="{{ url('/') }}/public/logos/no-img.jpg" />
						@endif
					</div>
					<div class="event-info">
						<a href="#" id="viewEventData" e_id="{{ $event->id }}"><h3 class="event-title">{{ $event->event_title }}</h3></a>
						<span class="event-approve">Approved</span>
						<div class="event-dates">
							@if($event->hosted_by != '')
								<span class="event-start-date" >Event Hosted By :- <span class="start-date">{{ $event->hosted_by }}</span></span>
							@endif
							@if($event->phone_number != '')
								<span class="event-start-date" >Phone Number :- <span class="start-date">{{ $event->phone_number }}</span></span>
							@endif
							<span class="event-start-date" >Event Starting on :- <span class="start-date">{{ date("d M, Y", strtotime($event->event_start_date)) }}</span></span>
							<span class="event-start-date" >Event Ending on :- <span class="end-date">{{ date("d M, Y", strtotime($event->event_end_date)) }}</span></span>
							<span class="event-start-date" >Event Time :- <span class="end-date">{{ $event->event_time }}</span></span>
						</div>
						<?php $shop = Auth::user();
									$api_version = config('shopify-app')['api_version'];
									$request = $shop->api()->rest('GET', '/admin/api/'.$api_version.'/shop.json');
									$shopID = $request['body']->container['shop']['id'];
									$catData = \App\Models\Category::where(['store_id' => $shopID ])->where(['id' =>  $event->event_category ])->get();
						?>
						@foreach($catData as $cat)
							<span class="event-cat">Category : </span><span class="end-date">{{ $cat->cat_name }}</span>                            
						@endforeach
						@if($event->event_description)
							<span class="event-desc">Description : <span class="end-date">{{ substr($event->event_description, 0, 300) }}...</span></span>
						@endif
						@if($event->event_location)
							<span class="event-location">Location : <span class="end-date">{{ $event->event_location }}</span></span>
						@endif
						@if($event->event_state)
							<span class="event-location">State : <span class="end-date">{{ $event->event_state }}</span></span>
						@endif
						@if($event->customer_email)
							<span class="event-email">Mail us on : <span class="end-date">{{ $event->customer_email }}</span></span>
						@endif
						@if($event->event_website_url)
							<a href="{{ $event->event_website_url }}" class="event-website" target="_blank">Visit Our Website</a><br/>
						@endif
						<div class="form-inline">
							<form id="rejectEventForListing">
								@csrf
								<input type="hidden" name="e_id" id="e_id" value="{{ $event->id }}" />
								<button class="btn btn-sm btn-danger" id="rejectEventForListingBtn">Reject Event</button>
							</form>
						</div>
					</div>
				</div>
			@endforeach        
		@else
			<div class="empty-event-wrapper"><img src="{{ asset('/public/logos/no events.png') }}"><h2 class="event-wrapp">Sorry..! No Events are there...!</h2></div>
		@endif
	</div>
@endsection

@section('scripts')
	@parent
 
	<script type="text/javascript">
		var AppBridge = window['app-bridge'],
				actions = AppBridge.actions,
				TitleBar = actions.TitleBar,
				Toast = actions.Toast,
      	rejectEventToastMessage = Toast.create(app, {message: 'Event Rejected', duration: 3000}),
      	rejectEventErrorToastMessage = Toast.create(app, {message: 'Something want wrong', duration: 3000, isError: true});
		var	titleBarOptions = {
					title: 'Approved Events',
				},
				myTitleBar = TitleBar.create(app, titleBarOptions);
		$(document).on('click', '#rejectEventForListingBtn', function(e){
			e.preventDefault();
			var form = $('#rejectEventForListing')[0],
					fd = new FormData(form);
			$.ajax({
				url: `/rejectEventForListing`,
				type: 'POST',
				data: fd,
				processData: false,
				contentType: false,
				dataType: "json",
				success:function(response){
					if (response == 1) {
						rejectEventToastMessage.dispatch(Toast.Action.SHOW);
						location.reload();
					} else {
						rejectEventErrorToastMessage.dispatch(Toast.Action.SHOW);
					}
				}
			});
		})
	</script>
@endsection
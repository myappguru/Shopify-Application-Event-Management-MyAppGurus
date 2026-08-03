@extends('shopify-app::layouts.default')
@section('content')
	<div class="category-wrapper" id="eventWrapper">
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
		@if(count($allEventsTicketsData)>0)
			<?php $i = 1; ?>
			<?php   
					$shop = Auth::user();
					$api_version = config('shopify-app')['api_version'];
					$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
					$shopCurrencySign = $shopData['body']->container['shop']['currency'];
			?>
			<table class="table table-striped text-center">
				<tr>
					<th class="ticket-head-number">No.</th>
					<th class="ticket-head-title-text">Event Title</th>
					<th class="ticket-head-title-text">Ticket Price ({{ $shopCurrencySign }})</th>
					<th class="ticket-head-title-text">Ticket Quantity</th>
					<th class="ticket-head-title-text" colspan="3">Manage Tickets</th>
				</tr>
				@foreach($allEventsTicketsData as $eventTicket)
					<?php $shop = Auth::user();
						$shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
						$shopId = $shopData['body']->container['shop']['id'];
						$eventTitle = \App\Models\EventData::where(['store_id' => $shopId ])
																		->where(['id' => $eventTicket->event_id ])
																		->first();
						$query = '{
							product(id:"gid://shopify/Product/'.$eventTicket->product_id.'") {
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
						$eventTicketPrice = null;
						$eventTicketQty = null;
						if ($productsVariantsData != null) {
							$productsVariantsData = $productsVariantsData['variants']['nodes'];
							foreach ($productsVariantsData as $prd_variants) {
								$eventTicketPrice = $prd_variants['price'];
								$eventTicketQty = $prd_variants['inventoryQuantity'];
							}
						}
					?>
					@if($eventTicketPrice != null && $eventTicketQty != null)
						<tr>
							<td class="event-number">{{ $i }}</td>
							<td class="category-title-text">{{ $eventTitle->event_title }}</td>
						<td class="category-title-text">{{ $eventTicketPrice }}</td>
						<td class="category-title-text">{{ $eventTicketQty }}</td>
						<td class="category-title">
							<a href='#' class="btn btn-link btn-primary" id='manageEventTicket' e_id='{{ $eventTicket->event_id }}'>Manage Ticket</a>
						</td>
						<td class="category-title">
							<?php 
								if ($eventTicket->status === '1') {
									$status = 'Disable';
								} else {
									$status = 'Enable';
								}
							?>
							<form id="disableProduct">
								<input type="hidden" name="event_id" value="{{ $eventTicket->event_id }}" />
								<button class="btn btn-sm btn-warning" id="disableProductBtn">{{ $status }}</button>
							</form>
						</td>
						<td class="category-title">
							<form action="{{ url('/deleteProduct') }}" method="POST">
								@csrf
								<input type="hidden" name="event_id" value="{{ $eventTicket->event_id }}" />
								<button type="submit" class="btn btn-danger btn-sm">Delete</button>
							</form>
							</td>
						</tr>
					@endif
					<?php $i++; ?>
				@endforeach   
			</table>   
		@else
			<div class='empty-event-wrapper'><img src="{{ asset('/public/logos/no events.png') }}"><h2 class='event-wrapp'>Sorry..! No Tickets are there...!</h2></div>
		@endif
	</div>
@endsection

@section('scripts')
	@parent
 
	<script type="text/javascript">
		var AppBridge = window['app-bridge'],
				actions = AppBridge.actions,
				TitleBar = actions.TitleBar,
				Button = actions.Button,
				Redirect = actions.Redirect,
				Toast = actions.Toast,
      	enabledEventMessage = Toast.create(app, {message: 'Event Enabled', duration: 3000}),
      	disabledEventMessage = Toast.create(app, {message: 'Event Disabled', duration: 3000});
		var	titleBarOptions = {
					title: 'Manage Tickets',
				},
				myTitleBar = TitleBar.create(app, titleBarOptions);
		$(document).on('click', '#disableProductBtn', function(e){
			e.preventDefault();
			var form = $('#disableProduct')[0],
					fd = new FormData(form);
			$.ajax({
				url: `/disableProduct`,
				type: 'POST',
				data: fd,
				processData: false,
				contentType: false,
				dataType: "json",
				success:function(response){
					if (response == 1) {
						disabledEventMessage.dispatch(Toast.Action.SHOW);
						location.reload();
					} else {
						enabledEventMessage.dispatch(Toast.Action.SHOW);
						location.reload();
					}
				}
			});
		});
	</script>
@endsection
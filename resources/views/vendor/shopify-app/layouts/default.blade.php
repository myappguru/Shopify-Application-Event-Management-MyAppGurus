<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="csrf-token" content="{{ csrf_token() }}">

		<title>{{ \Osiset\ShopifyApp\Util::getShopifyConfig('app_name') }}</title>
		@yield('styles')
		<script src="{{ asset('/public/js/app.js') }}" defer></script>
		<link rel="dns-prefetch" href="https://fonts.gstatic.com">
		<link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet" type="text/css">
		<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
		<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css" integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
		<link href="{{ asset('/public/css/app.css') }}" rel="stylesheet">
		<link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet" integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN" crossorigin="anonymous">
		<link href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/3.8.0/fullcalendar.css" rel="stylesheet" /> <!-- fullcalendar css -->
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/2.2.7/fullcalendar.min.css"/>
		<link rel="stylesheet" type="text/css" href="{{ asset('/public/css/core.min.css') }}"></link>
		<link rel="stylesheet" href="https://www.jonthornton.com/jquery-timepicker/jquery.timepicker.css">
		<link rel="stylesheet" type="text/css" href="{{ asset('/public/css/daygrid.min.css') }}"></link>
		<link rel="stylesheet" type="text/css" href="{{ asset('/public/css/timegrid.min.css') }}"></link>
		<link href="{{ asset('/public/css/main.css?v=' . strtotime('now')) }}" rel="stylesheet">
		<script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/1.7/jquery.min.js"></script>
		<script src="https://cdn.shopify.com/s/assets/themes_support/api.jquery-c602350dadbc8cd60f9559f7c451f118.js" type="text/javascript"></script>
		<script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
		<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
		<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>
		<script type="text/javascript" src="{{ asset('/public/js/core.js') }}"></script>
		<script type="text/javascript" src="{{ asset('/public/js/daygrid.js') }}"></script>
		<script type="text/javascript" src="{{ asset('/public/js/timegrid.js') }}"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.9.0/moment.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/fullcalendar/2.2.7/fullcalendar.min.js"></script>
		<script src="https://jonthornton.github.io/jquery-timepicker/jquery.timepicker.js"></script>
		<script src="https://apis.google.com/js/api.js"></script>
		@php
			$script = env('APP_URL')."public/js/main.js?v=".\Carbon\Carbon::now()->timestamp;
		@endphp
		<script src="{{ $script }}"></script>
	</head>

	<body>
		<div class="app-wrapper">
			<div class="app-content">
				<main role="main">
					@yield('content')
				</main>
			</div>
		</div>

		@if(\Osiset\ShopifyApp\Util::getShopifyConfig('appbridge_enabled') && \Osiset\ShopifyApp\Util::useNativeAppBridge())
			<script src="https://unpkg.com/@shopify/app-bridge{{ \Osiset\ShopifyApp\Util::getShopifyConfig('appbridge_version') ? '@'.config('shopify-app.appbridge_version') : '' }}"></script>
			<script src="https://unpkg.com/@shopify/app-bridge-utils{{ \Osiset\ShopifyApp\Util::getShopifyConfig('appbridge_version') ? '@'.config('shopify-app.appbridge_version') : '' }}"></script>
			<script
				@if(\Osiset\ShopifyApp\Util::getShopifyConfig('turbo_enabled'))
					data-turbolinks-eval="false"
				@endif
			>
				var AppBridge = window['app-bridge'];
				var actions = AppBridge.actions;
				var utils = window['app-bridge-utils'];
				var createApp = AppBridge.default;
				var app = createApp({
						apiKey: "{{ \Osiset\ShopifyApp\Util::getShopifyConfig('api_key', $shopDomain ?? Auth::user()->name ) }}",
						host: "{{ \Request::get('host') }}",
						forceRedirect: true,
				});

				window.APP_URL = '{{ env('APP_URL') }}';

				const dashboardLink = actions.AppLink.create(app, {
					label: 'Dashboard',
					destination: '/dashboard',
				});

				const allEventsLink = actions.AppLink.create(app, {
					label: 'All Events',
					destination: '/allEvents',
				});
				const addEventsLink = actions.AppLink.create(app, {
					label: 'Add Events',
					destination: '/addEvent',
				});
				const approvedEventsLink = actions.AppLink.create(app, {
					label: 'Approved Events',
					destination: '/approvedEvent',
				});
				const pendingEventsLink = actions.AppLink.create(app, {
					label: 'Pending Events',
					destination: '/pendingEvent',
				});
				const createCategoryLink = actions.AppLink.create(app, {
					label: 'Create Category',
					destination: '/createCategory',
				});
				const allCategoryLink = actions.AppLink.create(app, {
					label: 'All Category',
					destination: '/allCategory',
				});
				const manageTicketsLink = actions.AppLink.create(app, {
					label: 'Manage Tickets',
					destination: '/manageTickets',
				});
				const integrationLink = actions.AppLink.create(app, {
					label: 'Integration',
					destination: '/Integration',
				});
				const guideLink = actions.AppLink.create(app, {
					label: 'Guide',
					destination: '/guide',
				});

				// create NavigationMenu with no active links
				const navigationMenu = actions.NavigationMenu.create(app, {
					items: [addEventsLink, allEventsLink, approvedEventsLink, pendingEventsLink, createCategoryLink, manageTicketsLink, integrationLink, guideLink]
				});
			</script>

			@include('shopify-app::partials.token_handler')
			@include('shopify-app::partials.flash_messages')
		@endif

		@yield('scripts')
		<!--Start of Tawk.to Script-->
			<script type="text/javascript">
				var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
				(function(){
				var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
				s1.async=true;
				s1.src='https://embed.tawk.to/6481686fcc26a871b0214bad/1h2cnvt1u';
				s1.charset='UTF-8';
				s1.setAttribute('crossorigin','*');
				s0.parentNode.insertBefore(s1,s0);
				})();
			</script>
		<!--End of Tawk.to Script-->
	</body>
</html>

<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="csrf-token" content="{{ csrf_token() }}">

		<title>{{ \Osiset\ShopifyApp\Util::getShopifyConfig('app_name') }}</title>
		@yield('styles')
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
				console.log(AppBridge);
				console.log(actions);
				var utils = window['app-bridge-utils'];
				var createApp = AppBridge.default;

				console.log("Shop Domain:", "{{ $shopDomain ?? 'Not Available' }}");
    		console.log("Session Shop:", "{{ session('shopify_domain') ?? 'Not Available' }}");

				console.log("{{Auth::User()}}");
				
				// Add error handling and logging
				try {
					var app = createApp({
						apiKey: "{{ \Osiset\ShopifyApp\Util::getShopifyConfig('api_key') }}",
						shopOrigin: "{{ $shopDomain ?? Auth::user()->name }}",
						host: "{{ \Request::get('host') }}",
						forceRedirect: false,
					});
					
					// Log the configuration for debugging
					console.log('App Bridge Config:', {
						apiKey: "{{ \Osiset\ShopifyApp\Util::getShopifyConfig('api_key', $shopDomain ?? Auth::user()->name ) }}",
						shopOrigin: "{{ $shopDomain ?? Auth::user()->name }}",
						host: "{{ \Request::get('host') }}"
					});
				} catch (error) {
					console.error('App Bridge initialization error:', error);
				}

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
					items: [dashboardLink,allEventsLink,addEventsLink,approvedEventsLink,pendingEventsLink,createCategoryLink,allCategoryLink,manageTicketsLink,integrationLink,guideLink]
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

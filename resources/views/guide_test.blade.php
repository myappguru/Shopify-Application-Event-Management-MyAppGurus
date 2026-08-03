<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="csrf-token" content="{{ csrf_token() }}">

		<title>Event Management-MyAppGurus</title>
		@yield('styles')
    <link href="{{ asset('/public/css/guide-page.css') }}" rel="stylesheet" />
      @php
      $guidePageCss = env('APP_URL')."public/css/guide-page.css?v=".\Carbon\Carbon::now()->timestamp;
    @endphp
    <link href="{{ $guidePageCss }}" rel="stylesheet" />
	</head>
  <body>
		<div class="app-wrapper">
			<div class="app-content">
				<main role="main">
          <section class="guide-section">
            <div class="container">
              <!-- <div class="page-header">
                <h2>User Guide</h2>
              </div> -->
              <div class="row">
                <div class="col-12 tab-header">
                  <ul>
                    <li><a href="#step1">Enable/Disable App</a></li>
                    <li><a href="#step2">Manage Category</a></li>
                    <li><a href="#step3">Field Settings</a></li>
                    <li><a href="#step4">Manage Events</a></li>
                    <li><a href="#step5">View Event Management Page</a></li>
                  </ul>
                </div>
                <div class="col-12 tab-content-wrapper visible" data-tab="tabNew">
                  <div class="steps" id="step1">
                    <h2 class="content-heading">Enable/Disable App</h2>
                    <div class="content-wrapper">
                      <div class="step step-1">
                        <p>After installing the app. Go to <strong>Online Store,</strong> check below screenshot and steps for detail.</p>
                        <p><strong>Step 1 - </strong>Navigate to <strong>Themes</strong></p>
                        <p><strong>Step 2 - </strong>Click on <strong>Customize</strong> Button</p>
                      </div>
                      <div class="step step-2">
                        <p>In theme customization, navigate to <strong>Theme Settings</strong></p>
                        <img src="{{ asset('/public/guide_imgs/1.png?v=1234567') }}" alt="event management" />
                        <p><strong>Step 3 - </strong>Click on <strong>Theme Settings</strong> button</p>
                        <p><strong>Step 4 - </strong>Click on <strong>App embeds</strong></p>
                      </div>
                      <div class="step step-3">
                        <p>In App embeds Look for <strong>EventManagement</strong> Switch</p>
                        <img src="{{ asset('/public/guide_imgs/2.png?v=1234567') }}" alt="event management" />
                        <p><strong>Step 5 - </strong>Toggle Switch to enable the <strong>EventManagement</strong></p>
                      </div>
                    </div>
                  </div>

                  <div class="steps" id="step2">
                    <h2 class="content-heading">Manage Categories</h2>
                    <div class="content-wrapper">
                      <div class="step step-1">
                        <p><strong>Add Categories: </strong>First Of all Add The categories for your events.like <strong>[Festivals,Concerts,Games...etc]</strong></p>
                        <img src="{{ asset('/public/guide_imgs/3.png?v=1234567') }}" alt="event management" />
                        <p><strong>Step 1 - </strong>Navigate to <strong>Create Category</strong></p>
                        <p><strong>Step 2 - </strong>Add New Category title in Input field  and then click on <strong>Submit</strong> Button and you will get a list below of your categories.</p>
                        <br>
                      </div>
                      <div class="step step-2">
                        <p><strong>All Categories: </strong>This option will allow Merchants to manage their categories list.</p>
                        <p>Merchant can easily Update , And Delete their existing categories </p>
                        <p>Navigate to <strong>All Categories</strong></p>
                        <img src="{{ asset('/public/guide_imgs/4.png?v=1234567') }}" alt="event management" />
                      </div>
                    </div>
                  </div>

                  <div class="steps" id="step3">
                    <h2 class="content-heading">Field Settings</h2>
                    <div class="content-wrapper">
                      <div class="step step-1">
                        <p>This Functionality provide merchant to choose a fields of their choices for generate an events.</p>
                        <p><strong>Step 1 - </strong>Navigate to <strong>Dashboard</strong> Click on the Required Field and the you will get a slide down portion where you can enable/disable your field for your event generation.</p>
                        <img src="{{ asset('/public/guide_imgs/5.png?v=1234567') }}" alt="event management" />
                        <p>you can also find there <strong>How to configure button</strong>which will show that this app has create a Event Management page and how merchant can use this page to navigate.</p>
                      </div>
                      <div class="step step-2">
                        <img src="{{ asset('/public/guide_imgs/6.png?v=1234567') }}" alt="event management" />
                        <p><strong>Step 2 - </strong>you can also find below a calendar which show your events time durations.</p>
                      </div>
                    </div>
                  </div>

                  <div class="steps" id="step4">
                    <h2 class="content-heading">Manage Events</h2>
                    <div class="content-wrapper">
                      <div class="step step-1">
                      <h3 class="content-heading">Add Event</h3>
                        <p><strong>Step 1 - </strong>Navigate to the <strong>Add Events</strong> where you can find out an event resgistration form.</p>
                        <p><strong>Step 2 - </strong>Field Out that form according to your event requirements.</p>
                        <img src="{{ asset('/public/guide_imgs/7.png?v=1234567') }}" alt="event management" />
                        <p><strong>Step 3 - </strong>Click On <strong>Submit</strong> button.</p>
                      </div>

                      <div class="step step-2">
                        <h3 class="content-heading">All Events</h3>
                        <p>In this section you can find all your events of your stores.</p>
                        <p><strong>Step 1 - </strong>Navigate to <strong>Add Event</strong> tab. Here you show all your stores events with its status.</p>
                        <img src="{{ asset('/public/guide_imgs/8.png?v=1234567') }}" alt="event management" />
                        <p>You can also approved or reject event from here. <p>
                        <p><strong>Step 2 -</strong>Click On <strong>Manage Events</strong> which events are not rejected, the merchant can manage event tickets price and quantities from here.</p>
                        <img src="{{ asset('/public/guide_imgs/9.png?v=1234567') }}" alt="event management" />
                      </div>

                      <div class="step step-3">
                        <h3 class="content-heading">Approved Events</h3>
                        <p>In this section you can find all your <strong> approved events </strong> here.</p>
                        <p><strong>Step 1 - </strong>Navigate to <strong>Approved Events</strong> tab. Here you show all your stores Approved events.</p>
                        <img src="{{ asset('/public/guide_imgs/10.png?v=1234567') }}" alt="event management" />
                        <p>You can also reject event from here. <p>
                      </div>

                      <div class="step step-4">
                        <h3 class="content-heading">Pending Events</h3>
                        <p>In this section you can find all your <strong>pending  events </strong> here.</p>
                        <p><strong>Step 1 - </strong>Navigate to <strong>Pending Events</strong> tab. Here you show all your stores Pending events.</p>
                        <img src="{{ asset('/public/guide_imgs/11.png?v=1234567') }}" alt="event management" />
                        <p>You can also approved or reject event from here. <p>
                      </div>
                    </div>
                  </div>

                  <div class="steps" id="step5">
                    <h2 class="content-heading">Event Management Page</h2>
                    <div class="content-wrapper">
                      <div class="step step-1">
                        <p>Move to the event manage ment page on store front side from event management page.</p>
                        <p><strong>Step 1 - </strong>Navigate to <strong>Online Stores</strong></p>
                        <p><strong>Step 2 - </strong>Navigate to <strong>Page</strong></p>
                        <img src="{{ asset('/public/guide_imgs/12.png?v=1234567') }}" alt="event management" />
                      </div>
                      <div class="step step-2">
                      </div>
                    </div>
                    
                  </div>
                </div>
                <div class="support-wrapper">
                  <p>For additional support, contct us on <strong>support@myappgurus.com</strong></p>
                </div>
              </div> 
            </div>
          </section>
				</main>
			</div>
		</div>
  </body>
</html>
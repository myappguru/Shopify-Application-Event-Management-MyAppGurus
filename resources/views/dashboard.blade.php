@extends('shopify-app::layouts.default')

@section('content')
  <?php 
    $shop = Auth::user();
    $api_version = config('shopify-app')['api_version'];
    $shopData = $shop->api()->rest('get', '/admin/api/'.$api_version.'/shop.json');
    $shopId = $shopData['body']->container['shop']['id'];
  ?>

    <button class="btn btn-sm btn-primary" id="showCustomisation">Required Fields</button>
    <button class="btn btn-sm btn-primary" id="showHowToConfigure">How To Configure</button>
    <div id="customisationContainer" style="display: none;">
        <span class="required-fields">Manage Required Fields </span>
        <div class="customization-wrapper">
          <div class="cust-wrapper">
              <span class="input-name">Email</span>
              <div class="button-switch">
                <input type="checkbox" name="emailRequired" id="switch-orange" class="switch" 
                <?php $emailChecked = \App\Models\RequiredFieldsData::where(['store_id' => $shopId ])
                                              ->where(['email' => '1' ])
                                              ->first() ?>
                @if($emailChecked) 
                  checked="checked" 
                @endif
                />
                <label for="switch-orange" class="lbl-off">Off</label>
                <label for="switch-orange" class="lbl-on">On</label>
              </div>
          </div>
          <div class="cust-wrapper">
              <span class="input-name">Category</span>
              <div class="button-switch">
                <input type="checkbox" name="categoryRequired" id="switch-orange" class="switch" 
                <?php $catChecked = \App\Models\RequiredFieldsData::where(['store_id' => $shopId ])
                                              ->where(['event_cat' => '1' ])
                                              ->first() ?>
                @if($catChecked) 
                  checked="checked" 
                @endif
                />
                <label for="switch-orange" class="lbl-off">Off</label>
                <label for="switch-orange" class="lbl-on">On</label>
              </div>
          </div>
          <div class="cust-wrapper">
              <span class="input-name">Phone Number</span>
              <div class="button-switch">
                <input type="checkbox" name="phoneRequired" id="switch-orange" class="switch" 
                <?php $phoneChecked = \App\Models\RequiredFieldsData::where(['store_id' => $shopId ])
                                              ->where(['phone_number' => '1' ])
                                              ->first() ?>
                @if($phoneChecked) 
                  checked="checked" 
                @endif
                />
                <label for="switch-orange" class="lbl-off">Off</label>
                <label for="switch-orange" class="lbl-on">On</label>
              </div>
          </div>
          <div class="cust-wrapper">
              <span class="input-name">Hosted By</span>
              <div class="button-switch">
                <input type="checkbox" name="hostRequired" id="switch-orange" class="switch" 
                <?php $hostChecked = \App\Models\RequiredFieldsData::where(['store_id' => $shopId ])
                                              ->where(['hosted_by' => '1' ])
                                              ->first() ?>
                @if($hostChecked) 
                  checked="checked" 
                @endif
                />
                <label for="switch-orange" class="lbl-off">Off</label>
                <label for="switch-orange" class="lbl-on">On</label>
              </div>
          </div>
          <div class="cust-wrapper">
              <span class="input-name">Location</span>
              <div class="button-switch">
                <input type="checkbox" name="locationRequired" id="switch-orange" class="switch" 
                <?php $loacationChecked = \App\Models\RequiredFieldsData::where(['store_id' => $shopId ])
                                              ->where(['location' => '1' ])
                                              ->first() ?>
                @if($loacationChecked) 
                  checked="checked" 
                @endif
                />
                <label for="switch-orange" class="lbl-off">Off</label>
                <label for="switch-orange" class="lbl-on">On</label>
              </div>
          </div>
          <div class="cust-wrapper">
              <span class="input-name">State</span>
              <div class="button-switch">
                <input type="checkbox" name="stateRequired" id="switch-orange" class="switch" 
                <?php $stateChecked = \App\Models\RequiredFieldsData::where(['store_id' => $shopId ])
                                              ->where(['state' => '1' ])
                                              ->first() ?>
                @if($stateChecked) 
                  checked="checked" 
                @endif
                />
                <label for="switch-orange" class="lbl-off">Off</label>
                <label for="switch-orange" class="lbl-on">On</label>
              </div>
          </div>
          <div class="cust-wrapper">
              <span class="input-name">Website Url</span>
              <div class="button-switch">
                <input type="checkbox" name="websiteRequired" id="switch-orange" class="switch" 
                <?php $webChecked = \App\Models\RequiredFieldsData::where(['store_id' => $shopId ])
                                              ->where(['website_url' => '1' ])
                                              ->first() ?>
                @if($webChecked) 
                  checked="checked" 
                @endif
                />
                <label for="switch-orange" class="lbl-off">Off</label>
                <label for="switch-orange" class="lbl-on">On</label>
              </div>
          </div>
          <div class="cust-wrapper">
              <span class="input-name">Image</span>
              <div class="button-switch">
                <input type="checkbox" name="imageRequired" id="switch-orange" class="switch" 
                <?php $imageChecked = \App\Models\RequiredFieldsData::where(['store_id' => $shopId ])
                                              ->where(['image' => '1' ])
                                              ->first() ?>
                @if($imageChecked) 
                  checked="checked" 
                @endif
                />
                <label for="switch-orange" class="lbl-off">Off</label>
                <label for="switch-orange" class="lbl-on">On</label>
              </div>
          </div>
          <div class="cust-wrapper">
            <span class="input-name">Video</span>
            <div class="button-switch">
              <input type="checkbox" name="videoRequired" id="switch-orange" class="switch" 
              <?php $videoChecked = \App\Models\RequiredFieldsData::where(['store_id' => $shopId ])
                                            ->where(['video' => '1' ])
                                            ->first() ?>
              @if($videoChecked) 
                checked="checked" 
              @endif
              />
              <label for="switch-orange" class="lbl-off">Off</label>
              <label for="switch-orange" class="lbl-on">On</label>
            </div>
          </div>
          <div class="cust-wrapper">
              <span class="input-name">Description</span>
              <div class="button-switch">
                <input type="checkbox" name="descRequired" id="switch-orange" class="switch" 
                <?php $descChecked = \App\Models\RequiredFieldsData::where(['store_id' => $shopId ])
                                              ->where(['event_desc' => '1' ])
                                              ->first() ?>
                @if($descChecked) 
                  checked="checked" 
                @endif
                />
                <label for="switch-orange" class="lbl-off">Off</label>
                <label for="switch-orange" class="lbl-on">On</label>
              </div>
          </div>
        </div>
        <span class="alert-text-category text-muted">If category field is required so atleast one category is necessary for your category list</span>
    </div>
    <div id="howToConfigureContainer" style="display: none;">
            <span class="required-fields">Weclome To Customisation Of Event Management App.</span>
            <span class="content-text">When you installed the app, so at the time of the installation we have created a page in your store named "Event Management Page", so all the content regarding the app, like Event Listing, Event Registration and Event Lising in  Calendar. So for preview these things in your store frontend.</span>
            <span class="content-steps">In Navigation : <span class="content-step-text">If you want to show the page in your header navigation menu, so from admin in your navigation menu create a new link and give it page url of "Event Management App".</span></span>
            <span class="content-steps">Any Other Place : <span class="content-step-text">If you want to show any other place of your site, like somewhere in link or somewhere in else so put this code <xmp><a href="/pages/event-management-page">Event Management</a></xmp> into your site.</span></span>
    </div>


    <div id="calendar"></div>
    <?php $eventData = ''; ?>
    @foreach($allEventsData as $event)
        <?php
        $classForEvent = "";
        $d1 = date("Y-m-d");
        $d2 = date($event->event_start_date);

            if ($d1 > $d2) {
                $classForEvent = "event-expire";
            } else if ($d1 < $d2) {
                $classForEvent = "event-future";
            } else {
                $classForEvent = "event-running";
            }
         $eventData = $eventData . '{"title": "'.$event->event_title.'", "start": "'.$event->event_start_date.'", "end": "'.$event->event_end_date.'", "time": "'.$event->event_time.'", "url": "https://'.Auth::User()->name.'/pages/event-management-page/'.$event->id.'", "className": "'.$classForEvent.'"},' ?>
    @endforeach
    <script type="text/javascript">
        var calendarEl = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarEl, {
            plugins: [ 'interaction', 'dayGrid', 'timeGrid' ],
            defaultView: 'dayGridMonth',
            defaultDate: '<?php echo date("Y-m-d"); ?>',
            header: {
              left: 'prev,next today',
              center: 'title',
              right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            events: [<?php echo $eventData; ?>]                                                    
        });
        console.log(calendar);
      calendar.render();
    </script>
    <script type="text/javascript">
        $('body').delegate( '.fc-event', 'click', function(e){
            e.preventDefault();
            window.open( $(this).attr('href'), '_blank' );
        });
    </script>
@endsection

@section('scripts')
	@parent
 
	<script type="text/javascript">
		var AppBridge = window['app-bridge'],
				actions = AppBridge.actions,
				TitleBar = actions.TitleBar;
		var	titleBarOptions = {
					title: 'Dashboard',
				},
				myTitleBar = TitleBar.create(app, titleBarOptions);
	</script>
@endsection
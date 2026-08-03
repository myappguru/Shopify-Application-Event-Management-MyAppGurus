@extends('shopify-app::layouts.default')
@section('content')
	<div class="addEventForm">
		<!-- <div class="eventTitle">
			<h1 class="eventManinTitle">Add New Event</h1>
		</div>
		<div class="eventForm">
			@if(session()->get('success'))
				<div class="alert alert-success">
					{{ session()->get('success') }}  
				</div><br />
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
			<?php
				$dateFormate = date("Y-m-d");
			?>

			<?php $shop = Auth::user();
						$api_version = config('shopify-app')['api_version'];
						$request = $shop->api()->rest('GET', '/admin/api/'.$api_version.'/shop.json');
						$shopID = $request['body']->container['shop']['id'];
			?>
			<form id="addEventData" enctype="multipart/form-data">
				<input type="hidden" class="form-control" id="customer_id" name="customer_id" value="111" aria-describedby="emailHelp">
				<div class="form-group">
					<label class="required" for="exampleInputEmail1">Event Name:</label>
					<input type="text" class="form-control" id="eventName" name="eventName" aria-describedby="emailHelp" value="{{ $event->event_title }}">
				</div>
				<div class="form-group">
					<?php $emailChecked = \App\Models\RequiredFieldsData::where(['store_id' => $shopID ])->where(['email' => '1' ])->first() ?>
					<label 
						@if($emailChecked) 
							class="required" 
						@endif
						for="exampleInputEmail1">Email:
					</label>
					<input type="email" class="form-control" id="eventEmail" name="eventEmail" value="{{ $event->customer_email }}"
						@if($emailChecked) 
							required="required" 
						@endif
					/>
				</div>
				<div class="form-group">
					<?php $emailChecked = \App\Models\RequiredFieldsData::where(['store_id' => $shopID ])->where(['phone_number' => '1' ])->first() ?>
					<label 
						@if($emailChecked) 
								class="required" 
						@endif
						for="exampleInputPhone">Phone Number:
					</label>
					<input type="text" class="form-control" id="eventPhone" name="eventPhone" value="{{ $event->phone_number }}"
						@if($emailChecked) 
							required="required"
						@endif
					/>
				</div>
				<div class="form-group">
					<?php $emailChecked = \App\Models\RequiredFieldsData::where(['store_id' => $shopID ])->where(['hosted_by' => '1' ])->first() ?>
					<label 
						@if($emailChecked) 
							class="required" 
						@endif
						for="exampleInputHoste">Hosted By:
					</label>
					<input type="text" class="form-control" id="eventHost" name="eventHost" value="{{ $event->hosted_by }}"
						@if($emailChecked) 
							required="required"
						@endif
					/>
				</div>
				<div class="form-group">
					<?php $emailChecked = \App\Models\RequiredFieldsData::where(['store_id' => $shopID ])->where(['event_cat' => '1' ])->first() ?>
					<label 
						@if($emailChecked) 
							class="required" 
						@endif
						for="exampleFormControlSelect1">Category
					</label>
					<select class="form-control" id="eventCat" name="eventCat" 
						@if($emailChecked) 
							required="required"
						@endif
						/	>
						<?php $catData = \App\Models\Category::where(['store_id' => $shopID ])->get(); 
							foreach($catData as $cat){
								echo "<option value='".$cat->id ."' ". ($cat->id == $event->event_category ? 'selected' : '') .">".$cat->cat_name ."</option>";
							}
						?>
					</select>
				</div>
				<div class="form-group">
					<label class="required" for="exampleInputEmail1">Start Date:</label>
					<input type="date" class="form-control" id="eventStartDate" min="{{ $dateFormate }}" name="eventStartDate" aria-describedby="emailHelp" value="{{ $event->event_start_date }}">
				</div>
				<div class="form-group">
					<label class="required" for="exampleInputEmail1">End Date:</label>
					<input type="date" class="form-control" id="eventEndDate" min="{{ $dateFormate }}" name="eventEndDate" aria-describedby="emailHelp" value="{{ $event->event_end_date }}">
				</div>
				<div class="form-group">
					<label class="required" for="exampleInputEmail1">Time:</label>
					<input type="text" class="form-control timepicker" id="eventTime" name="eventTime" value="{{ $event->event_time }}">
				</div>
				<div class="form-group">
					<?php $emailChecked = \App\Models\RequiredFieldsData::where(['store_id' => $shopID ])->where(['location' => '1' ])->first() ?>
					<label 
						@if($emailChecked) 
							class="required" 
						@endif
						for="exampleInputEmail1">Location:
					</label>
					<input type="text" class="form-control" id="eventLocation" name="eventLocation" value="{{ $event->event_location }}"
						@if($emailChecked) 
							required="required"
						@endif
					/>
				</div>
				<div class="form-group">
					<?php $emailChecked = \App\Models\RequiredFieldsData::where(['store_id' => $shopID ])->where(['state' => '1' ])->first() ?>
					<label  
						@if($emailChecked) 
							class="required" 
						@endif
						for="exampleInputEmail1">State:
					</label>
					<input type="text" class="form-control" id="eventState" name="eventState" value="{{ $event->event_state }}"
						@if($emailChecked) 
							required="required"
						@endif
					/>
				</div>
				<div class="form-group">
				<?php $emailChecked = \App\Models\RequiredFieldsData::where(['store_id' => $shopID ])->where(['video' => '1' ])->first() ?>
					<label  
						@if($emailChecked) 
							class="required" 
						@endif
						for="exampleFormControlFile1">Video
					</label>
					<input type="file" class="form-control-file" id="eventVideo" name="eventVideo" value="{{ $event->event_video }}"
						@if($emailChecked) 
							required="required"
						@endif 
					/>
					<div id='showEventSelectedVideo' style="display: block;">
						<video id="video-preview" src="{{ url('/') }}/public/videos{{ $event->event_video }}" width="170px" height="150px" style="display: block;" autoplay controls></video>
					</div>
				</div>
				<div class="form-group">
					<?php $emailChecked = \App\Models\RequiredFieldsData::where(['store_id' => $shopID ])->where(['image' => '1' ])->first() ?>
					<label  
						@if($emailChecked) 
							class="required" 
						@endif
						for="exampleFormControlFile1">Image
					</label>
					<input type="file" class="form-control-file" id="eventImage" name="eventImage" value="{{ $event->event_image }}"
						@if($emailChecked) 
							required="required"
						@endif
					/>
					<div id='showEventSelectedImg' style="display: block;"><img src="{{ url('/') }}/public/images/{{ $event->event_image }}" id='profile-img-tag' width='200px' /></div>
				</div>
				<div class="form-group website">
					<?php $emailChecked = \App\Models\RequiredFieldsData::where(['store_id' => $shopID ])->where(['website_url' => '1' ])->first() ?>
					<label  
						@if($emailChecked) 
							class="required" 
						@endif
						for="exampleInputEmail1">Website URL:
					</label>
					<input type="url" class="form-control" id="eventUrl" name="eventUrl" placeholder='https://www.example.com/' value="{{ $event->event_website_url }}"
						@if($emailChecked) 
							required="required"
						@endif
					/>
				</div>
				<!-- For Klaviyo Integration -->

				<div class="klaviyo-list form-group">
					<label for="klaviyoLists">Klaviyo Lists:</label>
					<select class="form-select" id="klaviyoLists" name="klaviyoLists">
						@if (!empty($klaviyoLists))
							@foreach($klaviyoLists as $list)
								<option value="{{ $list['list_id'] }}">{{ $list['list_name'] }}</option>
							@endforeach
						@else
							<option value="">No Klaviyo Lists available</option>
						@endif
					</select>
					<input type="hidden" id="klaviyoListId" name="klaviyoListId" value="">
				</div>
				<div class="form-group full-width">
					<?php $emailChecked = \App\Models\RequiredFieldsData::where(['store_id' => $shopID ])->where(['event_desc' => '1' ])->first() ?>
					<label  
						@if($emailChecked) 
							class="required" 
						@endif
						for="exampleInputEmail1">Description:
					</label>
					<textarea class="form-control" id="eventDesc" name="eventDesc" value="{{ $event->event_description }}"
						@if($emailChecked) 
							required="required"
						@endif
					>{{ $event->event_description }}</textarea>
				</div>
				<div id="calendarLinkContainer"></div>
				<!-- <div class="submit-event-btn">
					<button type="submit" class="btn btn-primary">Submit</button>
					<a class="btn btn-primary">Submit</a>
				</div> -->

				
				<div class='map-show-btn'>
					<label for="MapLocation">Do you want to show map on event?</label>
    			<input type='checkbox' name='map_checkbox' id='map-show-button' onchange='toggleMapVisibility()' {{ $event->map == '1' ? 'checked' : '' }} />
				</div>
				<div class='map-wrapper' style='display:none;'>
					<div id='map' style='height: 300px; width: 100%;'></div>
					<div class="direction-btn" style="display:none">
						<span>Check location direction</span>
						<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-arrow-up-right" viewBox="0 0 16 16">
							<path fill-rule="evenodd" d="M8.636 3.5a.5.5 0 0 0-.5-.5H1.5A1.5 1.5 0 0 0 0 4.5v10A1.5 1.5 0 0 0 1.5 16h10a1.5 1.5 0 0 0 1.5-1.5V7.864a.5.5 0 0 0-1 0V14.5a.5.5 0 0 1-.5.5h-10a.5.5 0 0 1-.5-.5v-10a.5.5 0 0 1 .5-.5h6.636a.5.5 0 0 0 .5-.5z"/>
							<path fill-rule="evenodd" d="M16 .5a.5.5 0 0 0-.5-.5h-5a.5.5 0 0 0 0 1h3.793L6.146 9.146a.5.5 0 1 0 .708.708L15 1.707V5.5a.5.5 0 0 0 1 0v-5z"/>
						</svg>	
					</div>
				</div>
				<div class="g-calender-wrapper" style="display: none;">
					<label for="googleCalendar">Do you want to save this event into google calendar</label>
    			<input type='checkbox' class="google_Calendar" id='google_Calendar' />
				</div>
				<div class="qr-code-wrapper">	
					<div class="qr_input_wrapper">
						<label for="qrCode-wrapper">Do you want generate QR code for this Event ?</label>
    				<input type='checkbox'name="event_qrCode" class="QRcode_checkbox" id="QRcode_checkbox" {{ $event->qr_code == '1' ? 'checked' : '' }} />	
					</div>
					<div class="qr-code-container" id="qrCodeContainer" style="display: none;"></div>
				</div>
			</form>
			<!-- Div for the loader -->
			<div id="popup" style="display: none;">
				<div class="loader_overley"></div>
				<div id="loader">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" width="50" height="50" preserveAspectRatio="xMidYMid">
						<circle cx="50" cy="50" r="30" fill="none" stroke="currentColor" stroke-width="10">
							<animate attributeName="stroke-dashoffset" dur="2s" repeatCount="indefinite" from="0" to="502"></animate>
							<animate attributeName="stroke-dasharray" dur="2s" repeatCount="indefinite" values="150.6 100.4;1 250;150.6 100.4"></animate>
						</circle>
					</svg>
				</div>
			</div>
		</div>                                      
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
        Breadcrumb = Button.create(app, { label: 'All Events' }),
      	showToastSuccessMessag = Toast.create(app, {message: 'Saved', duration: 3000}),
      	showToastErrorMessag = Toast.create(app, {message: 'Something want wrong', duration: 3000, isError: true}),
				submitFormButton = Button.create(app, { label: 'Update' });
		submitFormButton.subscribe('click', () => {
			$('#popup').show();
			var qr_checkbox = document.querySelector('#QRcode_checkbox');
			var qr_code = qr_checkbox.checked ? "1" : "0";
			var map_checkbox = document.querySelector('#map-show-button');
			var map_show = map_checkbox.checked ? "1" : "0";
			var form = $('#addEventData')[0],
					fd = new FormData(form),
					checkboxChecked = $('#google_Calendar').prop('checked');
					fd.append('event_qrCode', qr_code);
					fd.append('map_checkbox',map_show);
					$('#popup').show();
			$.ajax({
				url: `/addEventData`,
				type: 'POST',
				data: fd,
				processData: false,
				contentType: false,
				dataType: "json",
				success:function(response){
					$('#popup').hide();
					if (checkboxChecked && response.status == 1) {
						var qrCodeImageURL = response.qrCodeImageURL;
						var mapShowFrontside = response.mapShowFrontside;
					}
					if (checkboxChecked) {
						createGoogleCalendarLink(response);
					}
					if (response.status == 1) {
						showToastSuccessMessag.dispatch(Toast.Action.SHOW);
						form.reset();
						$('#showEventSelectedImg img').attr('src', '');
						$('#showEventSelectedVideo video').attr('src', '');
						$('#showEventSelectedVideo').remove();
						$('#qrCodeContainer').remove();
						$('#map').remove();
					} else {
						showToastErrorMessag.dispatch(Toast.Action.SHOW);
					}
				},
				error: function (xhr, status, error) {
					$('#popup').hide();
					showToastErrorMessag.dispatch(Toast.Action.SHOW);
        }
			});
		});
    document.querySelector('#google_Calendar').checked = false;
		function formatDateToGoogleCalendar(date) {
			const year = date.getUTCFullYear().toString().padStart(4, '0');
			const month = (date.getUTCMonth() + 1).toString().padStart(2, '0');
			const day = date.getUTCDate().toString().padStart(2, '0');
			const hours = date.getUTCHours().toString().padStart(2, '0');
			const minutes = date.getUTCMinutes().toString().padStart(2, '0');
			const seconds = date.getUTCSeconds().toString().padStart(2, '0');
			return `${year}${month}${day}T${hours}${minutes}${seconds}Z`;
		}

		function createGoogleCalendarLink() {	
			
			const eventName = document.querySelector('#eventName').value;
			const eventStart = new Date(document.querySelector('#eventStartDate').value);
			const eventEnd = new Date(document.querySelector('#eventEndDate').value);
			const startDate = formatDateToGoogleCalendar(eventStart);
			const endDate = formatDateToGoogleCalendar(eventEnd);
			const eventLocation = document.querySelector('#eventLocation').value;
			const eventDescription = document.querySelector('#eventDesc').value;


			const baseUrl = 'https://www.google.com/calendar/render?action=TEMPLATE';
		  const params = [
				`text=${encodeURIComponent(eventName)}`,
				`dates=${startDate}/${endDate}`,
				`details=${encodeURIComponent(eventDescription)}`,
				`location=${encodeURIComponent(eventLocation)}`,
			];

			const calendarLink = `${baseUrl}&${params.join('&')}`;
			window.open(calendarLink, '_blank');
		}	

		//Google Map integrate on form...

		let map;
		let marker;

		function toggleMapVisibility() {
			const mapWrapper = document.querySelector('.map-wrapper');
			const mapDirectionButton = document.querySelector('.direction-btn');
			const mapShowButton = document.getElementById('map-show-button');

			if (mapShowButton.checked) {
				const locationField = document.querySelector('#eventLocation');
				const stateField = document.querySelector('#eventState');
				const locationFilled = locationField.value.trim() !== '';
				const stateFilled = stateField.value.trim() !== '';

				if (locationFilled && stateFilled) {
					showMap(mapWrapper, mapDirectionButton);
				} else {
					alert('First fill the field of Location and State!');
					mapShowButton.checked = false;
				}
			} else {
				mapWrapper.style.display = 'none';
				mapDirectionButton.style.display = 'none';
			}
		}

		function checkFormFieldsForMap() {
			const locationField = document.querySelector('#eventLocation');
			const stateField = document.querySelector('#eventState');
			const qrCheckbox = document.querySelector('#map-show-button');

			const locationFilled = locationField.value.trim() !== '';
			const stateFilled = stateField.value.trim() !== '';

			qrCheckbox.disabled = !(locationFilled && stateFilled);
		}

		document.addEventListener('input', checkFormFieldsForMap);

		function showMap(mapWrapper, mapDirectionButton) {
			const venueLocation = document.querySelector('#eventLocation').value;
			const venueState = document.querySelector('#eventState').value;
			const locationAndState = `${venueLocation}, ${venueState}`;
			const geocoder = new google.maps.Geocoder();
		
			mapDirectionButton.style.display = 'inline-block';
			mapWrapper.style.display = 'block';
		
			geocoder.geocode({ address: locationAndState }, function (results, status) {
				if (status === google.maps.GeocoderStatus.OK) {
					const mapOptions = {
						center: results[0].geometry.location,
						zoom: 15
					};
		
					map = new google.maps.Map(document.querySelector('#map'), mapOptions);
					marker = new google.maps.Marker({
						position: results[0].geometry.location,
						map: map,
						title: 'Event Venue'
					});
		
					mapDirectionButton.addEventListener('click', () => {
						const lat = results[0].geometry.location.lat();
						const lng = results[0].geometry.location.lng();
						const mapsUrl = `https://www.google.com/maps?q=${lat},${lng}`;
						window.open(mapsUrl, '_blank');
					});
		
					marker.addListener('click', function () {
						const lat = results[0].geometry.location.lat();
						const lng = results[0].geometry.location.lng();
						const mapsUrl = `https://www.google.com/maps?q=${lat},${lng}`;
						window.open(mapsUrl, '_blank');
					});
				} else {
					// alert('Geocode was not successful for the following reason: ' + status);
					alert('First fill the field of Location and State!');
				}
			});
		}

		// document.querySelector('#map-show-button').addEventListener('click' => {
		// 	var map = document.querySelector('#map');
		// 	map.style.display = 'block';
		// });

		//End Google Map Integrate...

    Breadcrumb.subscribe(Button.Action.CLICK, () => {
      app.dispatch(Redirect.toApp({ path: '/allEvents' }));
    });

		var	titleBarOptions = {
			title: 'Edit Event',
      breadcrumbs: Breadcrumb,
			buttons: {
				primary: submitFormButton,
			},
		},
		myTitleBar = TitleBar.create(app, titleBarOptions);
	</script>

	<script type="text/javascript">
		function readURL(input) {
			if (input.files && input.files[0]) {
				var reader = new FileReader();
				reader.onload = function (e) {
					$("#profile-img-tag").attr("src", e.target.result);
					$('#showEventSelectedImg').css('display', 'block');
				}
				reader.readAsDataURL(input.files[0]);
			} else {
				$('#profile-img-tag').removeAttr('src'); 
				$('#showEventSelectedImg').css('display', 'none'); 
			}
		}
		$("body").delegate("#eventImage", "change", function () {
			readURL(this);
		});
		function readVideoURL(input) {
			if (input.files && input.files[0]) {
				var reader = new FileReader();
				reader.onload = function (e) {
					$('#video-preview').attr('src', e.target.result);
					$('#video-preview').css('display', 'block');
				}
				reader.readAsDataURL(input.files[0]);
			} else {
				$('#video-preview').removeAttr('src'); 
				$('#video-preview').css('display', 'none'); 
			}
		}
		$('body').delegate('#eventVideo', 'change', function(){
			readVideoURL(this);
		});

		// klaviyo lists functionality JS...

		document.addEventListener('DOMContentLoaded', function () {
			var storedLists = JSON.parse(localStorage.getItem('klaviyoLists'));
			var klaviyoListsSelect = document.querySelector('#klaviyoLists');
			var klaviyoListIdInput = document.querySelector('#klaviyoListId');

			// Clear the select element and populate it with the Klaviyo lists
			klaviyoListsSelect.innerHTML = "";

			// Add a default option for "Select a category"
			var defaultOption = document.createElement('option');
			defaultOption.textContent = "Select a category";
			klaviyoListsSelect.appendChild(defaultOption);

			if (storedLists && storedLists.length > 0) {
				storedLists.forEach(list => {
					var option = document.createElement('option');
					option.value = list.list_id;
					option.textContent = list.list_name;
					klaviyoListsSelect.appendChild(option);
				});
			} else {
				var option = document.createElement('option');
				option.textContent = "No Klaviyo Lists available";
				klaviyoListsSelect.appendChild(option);
			}

			// Event listener to update the selected Klaviyo list ID
			klaviyoListsSelect.addEventListener('change', function (event) {
				var selectedListId = event.target.value;
				klaviyoListIdInput.value = selectedListId;
			});
		});

		// QR code functionality...

		function checkFormFields() {
			const formFields = document.querySelectorAll('input[type="text"], textarea');
			const qrCheckbox = document.querySelector('#QRcode_checkbox');
			let allFieldsFilled = true;

			for (const field of formFields) {
				if (!field.value) {
					allFieldsFilled = false;
					break;
				}
			}

			qrCheckbox.disabled = !allFieldsFilled;
		}

		document.addEventListener('input', checkFormFields);


		function generateQRCode() {
			const eventDetails = {
				eventName: document.querySelector('#eventName').value,
				eventEmail: document.querySelector('#eventEmail').value,
				eventPhone: document.querySelector('#eventPhone').value,
				eventHost: document.querySelector('#eventHost').value,
				eventStartDate: document.querySelector('#eventStartDate').value,
				eventEndDate: document.querySelector('#eventEndDate').value,
				eventTime: document.querySelector('#eventTime').value,
				eventLocation: document.querySelector('#eventLocation').value,
				eventState: document.querySelector('#eventState').value,
				eventURL: document.querySelector('#eventUrl').value,
			};

			const qrText = JSON.stringify(eventDetails);
			const qrCodeContainer = document.querySelector('#qrCodeContainer');
			qrCodeContainer.innerHTML = ''; 

			try {
				const qrCodeImg = document.createElement('img');
				const qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=' + encodeURIComponent(qrText);
				qrCodeImg.setAttribute('src', qrCodeUrl);
				qrCodeContainer.appendChild(qrCodeImg);
				qrCodeContainer.style.display = 'block'; 
			} catch (error) {
				console.error('Error generating QR code:', error.message);
				qrCodeContainer.style.display = 'none';
			}
		}

    if (document.querySelector('#QRcode_checkbox')) {
      if (document.querySelector('#QRcode_checkbox').checked) {
        generateQRCode();
      }
    }

		document.querySelector('#QRcode_checkbox').addEventListener('change', function () {
			if (this.checked) {
				generateQRCode();
			} else {
				document.querySelector('#qrCodeContainer').style.display = 'none';
			}
		});
	</script>
@endsection
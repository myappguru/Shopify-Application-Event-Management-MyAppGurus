if (typeof jQuery == 'undefined') {
	var script = document.createElement('script');
	script.src = 'https://code.jquery.com/jquery-3.6.0.min.js';
	script.type = 'text/javascript';
	document.getElementsByTagName('head')[0].appendChild(script);
	setTimeout(eventManagement, 2000);
} else {
	$ = jQuery = $;
	eventManagement();
}

function eventManagement(){

	const toastMessage = (error, message) => {
		var AppBridge = window['app-bridge'],
				actions = AppBridge.actions,
				Toast = actions.Toast,
				showToastMessage = Toast.create(app, {message: message, duration: 3000, isError: error});
		showToastMessage.dispatch(Toast.Action.SHOW);
	}

	$('body').delegate('submit', '#addEventData', function(e){
		e.preventDefault();
		var form = $('#addEventData')[0],
				fd = new FormData(form);
		$.ajax({
			url: `/addEventData`,
			type: 'POST',
			data: fd,
			processData: false,
			contentType: false,
			dataType: "json",
			success:function(response){
				console.log(response);
			}
		});
	});

	//Google calendar url functionality...

	function createGoogleCalendarLink(eventData) {
		
		const eventName = document.querySelector('#eventName').value;
		const eventEmail = document.querySelector('#eventEmail').value;
		const eventPhone = document.querySelector('#eventPhone').value;
		const eventHost = document.querySelector('#eventHost').value;
		const eventCat = document.querySelector('#eventCat').value;
		const eventStart = new Date(document.querySelector('#eventStartDate').value);
		const eventEnd = new Date(document.querySelector('#eventEndDate').value);
		const eventTime = document.querySelector('#eventTime').value;
		const eventLocation = document.querySelector('#eventLocation').value;
		const eventState = document.querySelector('#eventState').value; 
		const eventUrl = document.querySelector('#eventUrl').value;
		const eventImage = document.querySelector('#eventImage').value;
		const eventDescription = document.querySelector('#eventDesc').value;


		const baseUrl = 'https://www.google.com/calendar/render?action=TEMPLATE';
		const params = [
			`name=${encodeURIComponent(eventName)}`,
			`email=${encodeURIComponent(eventEmail)}`,
			`phone=${encodeURIComponent(eventPhone)}`,
			`host=${encodeURIComponent(eventHost)}`,
			`cat=${encodeURIComponent(eventCat)}`,
			`dates=${encodeURIComponent(eventStart.toISOString().replace(/-|:|\.\d+/g, ''))}/${encodeURIComponent(eventEnd.toISOString().replace(/-|:|\.\d+/g, ''))}`,
			`time=${encodeURIComponent(eventTime)}`,
			`location=${encodeURIComponent(eventLocation)}`,
			`state=${encodeURIComponent(eventState)}`,
			`url=${encodeURIComponent(eventUrl)}`,
			`image=${encodeURIComponent(eventImage)}`
			`details=${encodeURIComponent(eventDescription)}`,
		];

		const calendarLink = `${baseUrl}&${params.join('&')}`;

		document.querySelector('#calendarLinkContainer').innerHTML = `<a href="${calendarLink}" target="_blank">Add to Google Calendar</a>`;
	}

	// document.querySelector('#addEventData').addEventListener('submit', createGoogleCalendarLink);

	// $(".alert").delay(4000).slideUp(200, function() {
	// 	$(this).alert('close');
	// });

	// $('.event-ticket-success-msg').delay(4000).slideUp(200, function() {
	// 	$(this).hide('slow');
	// });

	// $('body').delegate("#categoryEditBtn", 'click', function () {
	// 	var c_id = $(this).attr('c_id');
	// 	$(this).next('#categoryUpdateBtn').css('display', 'block');
	// 	$(this).css('display', 'none');
	// 	$('#categoryName' + c_id).attr('disabled', false);
	// 	$('#category-success-msg-'+ c_id).html("<span class='event-ticket-msg-success'>Your category is updated successfully ...!</span>");
	// 	// $('#category-success-msg-'+ c_id).delay(4000).slideUp(200, function() {
	// 	// 		$(this).hide('slow');
	// 	// });
	// })

	// $('body').delegate("#categoryUpdateBtn", 'click', function (e) {
	// 	var c_id = $(this).attr('c_id');
	// 	console.log(c_id);
	// 	var cat_val = $('#categoryName' + c_id).val();
	// 	e.preventDefault();
	// 	$.ajax({
	// 		headers: {
	// 			'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
	// 		},
	// 		url: "editCategoryValue",
	// 		method: "POST",
	// 		data: {
	// 			'cat_val': cat_val,
	// 			'c_id': c_id
	// 		},
	// 		success: function (data) {
	// 			$('#categoryName' + c_id).attr('disabled', true);
	// 			$('#categoryName' + c_id).parent().next('.category-action').find('#categoryEditBtn').css('display', 'block');
	// 			$('#categoryName' + c_id).parent().next('.category-action').find('#categoryUpdateBtn').css('display', 'none');
	// 			$('#category-success-msg-'+ c_id).css('display', 'block');
	// 			$('#category-success-msg-'+ c_id).html("<span class='event-ticket-msg-success'>Your category is updated successfully ...!</span>");
	// 			// $('#category-success-msg-'+ c_id).delay(4000).slideUp(200, function() {
	// 			// 	$(this).hide('slow');
	// 			// });
	// 		}
	// 	});
	// })

		$(document).on("click", "#viewEventData", function (e) {
			e.preventDefault();
			var e_id = $(this).attr('e_id');
			$.ajax({
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					url: "viewEvent",
					method: "POST",
					data: {
						'e_id': e_id
					},
					success: function (data) {
						$('#eventWrapper').html(data);
					}
			});
	})

	$(document).on("click", "#manageEventTicket", function (e) {
		e.preventDefault();
		var e_id = $(this).attr('e_id');
		$.ajax({
			headers: {
				'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
			},
			url: "manageEventTicket",
			method: "POST",
			data: {
				'e_id': e_id
			},
			success: function (data) {
				$('#eventWrapper').html(data);
			}
		});
	})

	$('body').delegate("#deleteEvent", 'click', function (e) {
			e.preventDefault();
			var e_id = $(this).attr('e_id');
			$.ajax({
					headers: {
							'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					url: "deleteProduct",
					method: "POST",
					data: {
							'e_id': e_id
					},
					success: function (data) {
							console.log(data);
							// $('#eventWrapper').html(data);
					}
			});
	})

	$(document).on("submit", "#createEventTicket", function () {
		var form = $('#createEventTicket')[0];
		var formData = new FormData(form);
		var qty_error = $('#qty-error');
		$('#submit-btn-text').text('Submitting...');
			$.ajax({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				url: "createEventTicket",
				method: 'post',
				dataType: 'json',
				contentType: false,
				processData: false,
				data: formData,
				success: function (data) {
					if (data == 1) {
						$('#submit-btn-text').text('Submit');
						// $('.event-ticket-success').html("<span class='event-ticket-msg-success'>Your tickets are created successfully ...!</span>");
						toastMessage(false, 'Tickit Created');
						location.reload();
						// $('.event-ticket-success').delay(4000).slideUp(200, function() {
						// 		$(this).hide('slow');
						// });
					} else {
						$('#submit-btn-text').text('Submit');
						// $('.event-ticket-success').html("<span class='event-ticket-msg-error'>Something went wrong, tickets are not created ...!</span>");
						toastMessage(true, 'Something Went Wrong');
					// $('.event-ticket-success').delay(4000).slideUp(200, function() {
					// 		$(this).hide('slow');
					// });
				}
			},
			error: function (data) {
				if (data.status === 422) {
					$('#submit-btn-text').text('Submit');
					console.log(data.responseJSON.errors.eventQty)
					qty_error.html(data.responseJSON.errors.eventQty);
				}
			}
		})
	})


	$(document).on('click','#showCustomisation', function(e){
		e.preventDefault();
		$(this).toggleClass('arrowSign');
		// $('#howToConfigureContainer').slideUp(500);
		$('#showHowToConfigure').removeClass('arrowSign');
		$('#customisationContainer').slideToggle(500);
	})

	$(document).on('click', '#showHowToConfigure', function(e){
		e.preventDefault();
		$(this).toggleClass('arrowSign');
		// $('#customisationContainer').slideUp(500);
		$('#showCustomisation').removeClass('arrowSign');
		$('#howToConfigureContainer').slideToggle(500);
	})

	$(document).on('click', "input:checkbox[name='emailRequired']", function(){
		if($(this).is(":checked")){
			$.ajax({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				url: "emailRequired",
				data: {'emailRequired': '1'},
				method: "POST",
				success: function(data){
					toastMessage(false, 'Updated');
				}
			})
		}
		else {
			$.ajax({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				url: "emailRequired",
				data: {'emailRequired': '0'},
				method: "POST",
				success: function(data){
					toastMessage(false, 'Updated');
				}
			})
		}
	});

	$(document).on("click", "input:checkbox[name='categoryRequired']", function(){
		if($(this).is(":checked")){
			$.ajax({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				url: "categoryRequired",
				data: {'categoryRequired': '1'},
				method: "POST",
				success: function(data){
					toastMessage(false, 'Updated');
				}
			})
		}
		else {
			$.ajax({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				url: "categoryRequired",
				data: {'categoryRequired': '0'},
				method: "POST",
				success: function(data){
					toastMessage(false, 'Updated');
				}
			})
		}
	});

	$(document).on("click", "input:checkbox[name='phoneRequired']", function(){
		if($(this).is(":checked")){
			$.ajax({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				url: "phoneRequired",
				data: {'phoneRequired': '1'},
				method: "POST",
				success: function(data){
					toastMessage(false, 'Updated');
				}
			})
		}
		else {
			$.ajax({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				url: "phoneRequired",
				data: {'phoneRequired': '0'},
				method: "POST",
				success: function(data){
					toastMessage(false, 'Updated');
				}
			})
		}
	});

	$(document).on("click", "input:checkbox[name='hostRequired']", function(){
		if($(this).is(":checked")){
			$.ajax({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				url: "hostRequired",
				data: {'hostRequired': '1'},
				method: "POST",
				success: function(data){
					toastMessage(false, 'Updated');
				}
			})
		}
		else {
			$.ajax({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				url: "hostRequired",
				data: {'hostRequired': '0'},
				method: "POST",
				success: function(data){
					toastMessage(false, 'Updated');
				}
			})
		}
	});

	$(document).on("click", "input:checkbox[name='locationRequired']", function(){
		if($(this).is(":checked")){
			$.ajax({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				url: "locationRequired",
				data: {'locationRequired': '1'},
				method: "POST",
				success: function(data){
					toastMessage(false, 'Updated');
				}
			})
		}
		else {
			$.ajax({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				url: "locationRequired",
				data: {'locationRequired': '0'},
				method: "POST",
				success: function(data){
					toastMessage(false, 'Updated');
				}
			})
		}
	});

	$(document).on("click", "input:checkbox[name='stateRequired']", function(){
			if($(this).is(":checked")){
				$.ajax({
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					url: "stateRequired",
					data: {'stateRequired': '1'},
					method: "POST",
					success: function(data){
						toastMessage(false, 'Updated');
					}
				})
			}
			else {
				$.ajax({
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					url: "stateRequired",
					data: {'stateRequired': '0'},
					method: "POST",
					success: function(data){
						toastMessage(false, 'Updated');
					}
				})
			}
	});

	$(document).on("click", "input:checkbox[name='websiteRequired']", function(){
		if($(this).is(":checked")){
				$.ajax({
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					url: "websiteRequired",
					data: {'websiteRequired': '1'},
					method: "POST",
					success: function(data){
						toastMessage(false, 'Updated');
					}
				})
			}
			else {
				$.ajax({
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					url: "websiteRequired",
					data: {'websiteRequired': '0'},
					method: "POST",
					success: function(data){
						toastMessage(false, 'Updated');
					}
				})
			}
	});


	$(document).on("click", "input:checkbox[name='imageRequired']", function(){
		if($(this).is(":checked")){
			$.ajax({
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					url: "imageRequired",
					data: {'imageRequired': '1'},
					method: "POST",
					success: function(data){
						toastMessage(false, 'Updated');
					}
				})
			}
			else {
				$.ajax({
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					url: "imageRequired",
					data: {'imageRequired': '0'},
					method: "POST",
					success: function(data){
						toastMessage(false, 'Updated');
					}
				})
			}
	});

	$(document).on("click", "input:checkbox[name='videoRequired']", function(){
		if($(this).is(":checked")){
			$.ajax({
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					url: "videoRequired",
					data: {'videoRequired': '1'},
					method: "POST",
					success: function(data){
						toastMessage(false, 'Updated');
					}
				})
			}
			else {
				$.ajax({
					headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
					},
					url: "videoRequired",
					data: {'videoRequired': '0'},
					method: "POST",
					success: function(data){
						toastMessage(false, 'Updated');
					}
				})
			}
	});

	$(document).on("click", "input:checkbox[name='descRequired']", function(){
		if($(this).is(":checked")){
			$.ajax({
				headers: {
						'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				url: "descRequired",
				data: {'descRequired': '1'},
				method: "POST",
				success: function(data){
					toastMessage(false, 'Updated');
				}
			})
		}
		else {
			$.ajax({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				url: "descRequired",
				data: {'descRequired': '0'},
				method: "POST",
				success: function(data){
					toastMessage(false, 'Updated');
				}
			})
		}
	});

	$('.addEventForm .timepicker').timepicker({
			timeFormat: 'HH:mm',
			interval: 15,
			minTime: '1',
			maxTime: '11:55pm',
			defaultTime: '12',
			startTime: '12:00',
			dynamic: false,
			dropdown: true,
			scrollbar: true
	});
	

	function setTimeForTime(time){
			var timeIs = time.toString();
			var startTimeIs = timeIs+':00';
			$('.addEventForm .timepicker').timepicker('destroy');
			$('.addEventForm .timepicker').timepicker({
					timeFormat: 'HH:mm',
					interval: 15,
					maxTime: '11:55pm',
					startTime: "'"+startTimeIs+"'",
					dynamic: false,
					dropdown: true,
					scrollbar: true,
					minTime: "'"+timeIs+"'",
					defaultTime: "'"+timeIs+"'"
			});
	}

		$('body').delegate('#eventStartDate', 'change', function(){
			var startDate = $('#eventStartDate').val();
			console.log(startDate);

			Date.prototype.yyyymmdd = function() {
				var yyyy = this.getFullYear().toString();
				var mm = (this.getMonth()+1).toString();
				var dd  = this.getDate().toString();
				return yyyy + "-" + (mm[1]?mm:"0"+mm[0]) + "-" + (dd[1]?dd:"0"+dd[0]);
			};

			var date = new Date();
			var strDate = date.yyyymmdd();

			if (startDate === strDate) {
					console.log('match');
					var time = date.getHours() + 1;
					
					setTimeForTime(time);
			} else {
					$('.addEventForm .timepicker').timepicker('destroy');
					$('.addEventForm .timepicker').timepicker({
							timeFormat: 'HH:mm',
							interval: 15,
							minTime: '0',
							maxTime: '11:55pm',
							defaultTime: '12',
							startTime: '12:00',
							dynamic: false,
							dropdown: true,
							scrollbar: true
					});
			}

	});
}

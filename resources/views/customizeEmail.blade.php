@extends('shopify-app::layouts.default')
@section('content')
  <div class="container">
    <div class="card">
      <div class="card-body">
				<form id="emailCustomizationForm" enctype="multipart/form-data">
					<div class="mb-3">
						<label for="emailSubject" class="form-label">Email subject</label>
						<input type="text" class="form-control" name="emailSubject" id="emailSubject" placeholder="Email subject" value="{{ $emailData->emailSubject }}">
					</div>
					<div class="mb-3">	
						<label for="emailBody" class="form-label">Email body</label>
						<textarea id="emailBody" class="form-control" placeholder="Email body">{{ $emailData->emailBody }}</textarea>
					</div>
				</form>
      </div>
    </div>
  </div>
@endsection

@section('scripts')
	@parent
 
	<script type="text/javascript">
    tinymce.init({
      selector: '#emailBody',
      plugins: [
        'a11ychecker','advlist','advcode','advtable','autolink','checklist','export',
        'lists','link','image','charmap','preview','anchor','searchreplace','visualblocks',
        'powerpaste','fullscreen','formatpainter','insertdatetime','media','table','help','wordcount'
      ],
      toolbar: 'undo redo | formatpainter casechange blocks | bold italic backcolor | ' +
        'alignleft aligncenter alignright alignjustify | ' +
        'bullist numlist checklist outdent indent | removeformat | a11ycheck code table help'
    });

		var AppBridge = window['app-bridge'],
				actions = AppBridge.actions,
				TitleBar = actions.TitleBar,
				Button = actions.Button,
				Redirect = actions.Redirect,
				Toast = actions.Toast,
      	saveMessage = Toast.create(app, {message: 'Form saved!', duration: 3000}),
        submitFormButton = Button.create(app, { label: 'Save' });
		var	titleBarOptions = {
      title: 'Customize Email',
      buttons: {
        primary: submitFormButton,
      },
    },
    myTitleBar = TitleBar.create(app, titleBarOptions);

		submitFormButton.subscribe(Button.Action.CLICK, data => {
			var emailCustomizationForm = document.querySelector('#emailCustomizationForm'),
					emailSubject = document.querySelector('#emailSubject').value,
					emailBody = tinymce.activeEditor.getContent(),
					fd = new FormData(emailCustomizationForm);
			// fd.append('emailSubject', emailSubject);
			fd.append('emailBody', emailBody);
			console.log('save email template clicked');
			fetch('/saveEmailCustomizations', {
				method: 'POST',
				headers: {
					'Accept':'application/json',
					'Authorization': `Bearer ${window.sessionToken}`
				},
				body: fd,
			})
			.then(res => res.json())
			.then(response => {
				saveMessage.dispatch(Toast.Action.SHOW);
			});
		});

		// $(document).on('click', '#rejectEventForListingBtn', function(e){
		// 	e.preventDefault();
		// 	var form = $('#rejectEventForListing')[0],
		// 			fd = new FormData(form);
		// 	$.ajax({
		// 		url: `/rejectEventForListing`,
		// 		type: 'POST',
		// 		data: fd,
		// 		processData: false,
		// 		contentType: false,
		// 		dataType: "json",
		// 		success:function(response){
		// 			if (response == 1) {
		// 				rejectEventToastMessage.dispatch(Toast.Action.SHOW);
		// 				location.reload();
		// 			} else {
		// 				rejectEventErrorToastMessage.dispatch(Toast.Action.SHOW);
		// 			}
		// 		}
		// 	});
		// })
		// $(document).on('click', '#approveEventForListingBtn', function(e){
		// 	e.preventDefault();
		// 	var form = $('#approveEventForListing')[0],
		// 			fd = new FormData(form);
		// 	$.ajax({
		// 		url: `/approveEventForListing`,
		// 		type: 'POST',
		// 		data: fd,
		// 		processData: false,
		// 		contentType: false,
		// 		dataType: "json",
		// 		success:function(response){
		// 			if (response == 1) {
		// 				approveEventToastMessage.dispatch(Toast.Action.SHOW);
		// 				location.reload();
		// 			} else {
		// 				rejectEventErrorToastMessage.dispatch(Toast.Action.SHOW);
		// 			}
		// 		}
		// 	});
		// });
	</script>
@endsection
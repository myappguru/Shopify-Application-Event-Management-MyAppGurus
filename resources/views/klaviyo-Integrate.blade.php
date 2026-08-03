@extends('shopify-app::layouts.default')
@section('content')
  <div class="main-wrapper">
    <div class="content-for-klaviyo">
      <h2>Klaviyo</h2>
      <p>The Klaviyo integration allows you to link your Klaviyo account to all of your events. When tickets are created and ticket data will be sent to Klaviyo so that you can segment, automate, and analyze using the Klavyo marketing and analytics tools.</p>
    </div>
    <div class="kalviyo-content">
      <div class="klaviyo-Api-wrapper">
        <form id="form" enctype="multipart/form-data">  
          <h6><strong>LINK KLAVIYO ACCOUNT</strong></h6>
          <label for="klaviyoApiKey">Klaviyo Private API Key:</label>
          <input type="text" id="klaviyoApiKey" name="klaviyoApiKey" value="{{ $klaviyoApiKey ?? '' }}">
          <span class="font-light">Get your public API key from your Klaviyo <a target="_blank" class="Polaris-Link" href="https://www.klaviyo.com/account#api-keys-tab" rel="noopener noreferrer" data-polaris-unstyled="true">account settings<span class="Polaris-Link__IconLockup"><span class="Polaris-Link__IconLayout"><span class="Polaris-Icon" aria-label="(opens a new window)"><svg viewBox="0 0 20 20" class="Polaris-Icon__Svg" focusable="false" aria-hidden="true"><path d="M14 13v1a1 1 0 0 1-1 1H6c-.575 0-1-.484-1-1V7a1 1 0 0 1 1-1h1c1.037 0 1.04 1.5 0 1.5-.178.005-.353 0-.5 0v6h6V13c0-1 1.5-1 1.5 0zm-3.75-7.25A.75.75 0 0 1 11 5h4v4a.75.75 0 0 1-1.5 0V7.56l-3.22 3.22a.75.75 0 1 1-1.06-1.06l3.22-3.22H11a.75.75 0 0 1-.75-.75z"></path></svg></span></span></span></a>.</span>
          <div class="switch-wrapper">
            <button type="submit" class="switch-btn" id="submit_api"></button>
          </div>
        </form>
      </div>
      <div class="klaviyo-list">
        <label for="klaviyoLists">Klaviyo Lists:</label>
        <select class="form-select custom_select" id="klaviyoLists" name="klaviyoLists">
          @if (!empty($klaviyoLists))
            @foreach($klaviyoLists as $list)
              <option value="{{ $list['list_id'] }}">{{ $list['list_name'] }}</option>
            @endforeach
          @else
            <option value="">No Klaviyo Lists available</option>
          @endif
        </select>
      </div>
    </div>
  </div>  
@endsection
@section('scripts')
	@parent
    
    </script>
    <script type="text/javascript">
		  var AppBridge = window['app-bridge'],
				  actions = AppBridge.actions;
      // document.querySelector('#form').addEventListener("submit" , (e) => {
      //   e.preventDefault();
      //   var Toast = actions.Toast;
      //   var saveMessage = Toast.create(app, {message: 'Klaviyo API key saved.', duration: 3000});
      //   var form = document.querySelector('#form');
      //   var fd = new FormData(form);
      //   fetch('/klaviyo_add_api',{  
      //     method: "POST",
      //     headers: {  
      //       "Accept" : "application/json",
      //       "Authorization" : `Bearer ${window.sessionToken}`
      //     },
      //     body : fd
      //   })
      //   .then(response => {
      //     saveMessage.dispatch(Toast.Action.SHOW);
      //   });
      // });

      document.addEventListener('DOMContentLoaded', function () {
        var storedApiKey = localStorage.getItem('klaviyoApiKey');
        var storedLists = JSON.parse(localStorage.getItem('klaviyoLists'));
        var isActive = localStorage.getItem('isActive') === 'true';
        var klaviyoListsSelect = document.querySelector('#klaviyoLists');
        if (storedApiKey) {
          document.querySelector('#klaviyoApiKey').value = storedApiKey;
          if (storedLists) {
            klaviyoListsSelect.innerHTML = "";
            storedLists.forEach(list => {
              var option = document.createElement('option');
              option.value = list.list_id;
              option.textContent = list.list_name;
              klaviyoListsSelect.appendChild(option);
            });
          }
        }
        function toggleActiveClass() {
          var submitApiButton = document.querySelector('#submit_api');
          if (submitApiButton.classList.contains('active')) {
            submitApiButton.classList.remove('active');
            document.querySelector('#klaviyoApiKey').value = "";
            klaviyoListsSelect.innerHTML = "";
            var option = document.createElement('option');
            option.textContent = "Select a category";
            klaviyoListsSelect.appendChild(option);
            localStorage.removeItem('klaviyoApiKey');
            localStorage.removeItem('klaviyoLists');
            localStorage.setItem('isActive', 'false');
          } else {
            submitApiButton.classList.add('active');
            localStorage.setItem('isActive', 'true');
          }
        }
        var submitApiButton = document.querySelector('#submit_api');
        submitApiButton.addEventListener("click", toggleActiveClass);

        if (isActive) {
          submitApiButton.classList.add('active');
        }
        document.querySelector('#form').addEventListener("submit", function (e) {
          e.preventDefault();
          var form = document.querySelector('#form');
          var fd = new FormData(form);
          fetch('/klaviyo_add_api', {
            method: "POST",
            headers: {
              "Accept": "application/json",
              "Authorization": `Bearer ${window.sessionToken}`
            },
            body: fd
          })
          .then(response => {
            if (response.ok) {
              return response.json();
            } else {
              throw new Error('Invalid Klaviyo API key');
            }
          })
          .then(data => {
            klaviyoListsSelect.innerHTML = "";
            if (data.klaviyo_lists.length > 0) {
              data.klaviyo_lists.forEach(list => {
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
            var saveMessage = actions.Toast.create(app, { message: 'Klaviyo API key saved.', duration: 3000 });
            saveMessage.dispatch(actions.Toast.Action.SHOW);
            localStorage.setItem('klaviyoApiKey', fd.get('klaviyoApiKey'));
            localStorage.setItem('klaviyoLists', JSON.stringify(data.klaviyo_lists));
          })
          .catch(error => {
            var errorMessage = actions.Toast.create(app, { message: error.message, duration: 3000 });
            errorMessage.dispatch(actions.Toast.Action.SHOW);
          });
        });
      });
    </script>
@endsection

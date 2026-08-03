@extends('shopify-app::layouts.default')
@section('content')
	<div class="category-wrapper">
		<div class="addCategoryForm">
			<!-- <div class="categoryTitle">
				<h1 class="categoryManinTitle">Add New Category</h1>
			</div> -->
			<div class="categoryForm">
				<!-- @if(session()->get('success'))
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
				<form id="addCategoryData">
					<div class="form-group">
						<label for="exampleInputEmail1">Category Name:</label>
						<input type="text" class="form-control" id="categoryName" name="categoryName" aria-describedby="emailHelp">
						<button class="btn btn-primary" id="addCategoryDataBtn">Submit</button>
						<!-- <a class="btn btn-primary" id="addCategoryDataBtn">Submit</a> -->
					</div>
				</form>
			</div>                                      
		</div>

		<div class="all-category-listing">
			<h2 class="category-title">All Categories</h2>
			@if($successMsg != '')
				<div class="event-ticket-success-msg">
					<span class='event-ticket-msg-success'>Your category is deleted successfully ...!</span>
				</div>
			@endif
			@if(count($allCategoryData)>0)
				<?php $i = 1; ?>
				@foreach($allCategoryData as $category)
					<div class="event-ticket-success-msg" id="category-success-msg-{{ $category->id }}"></div>
					<div class="category-wrapp" data-id="{{ $i }}">
						<span class="event-number">{{ $i }}</span>
						<span class="category-title">
							<input type="text" name='categoryName' id="categoryName{{ $category->id }}" value="{{ $category->cat_name }}" disabled/>
						</span>
						<div class="category-action">
							<form id="removeCat">
								<input type="hidden" name="cat_id" value="{{ $category->id }}" />
								<button class="btn btn-danger btn-sm" c_id="{{ $category->id }}" id="categoryDeleteBtn" data-id="{{ $i }}">Delete</button>
							</form>
							<button class="btn btn-success btn-sm" c_id="{{ $category->id }}" id="categoryEditBtn">Edit</button>
							<button class="btn btn-success btn-sm" c_id="{{ $category->id }}" id="categoryUpdateBtn" style="display: none;">Update</button>
						</div>
					</div>
					<?php $i++; ?>
				@endforeach        
			@else
				<div class='empty-event-wrapper'><img src="{{ asset('/public/logos/no events.png') }}"><h2 class='event-wrapp'>Sorry..! No Categories are there...!</h2></div>
			@endif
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
      	showToastSuccessMessag = Toast.create(app, {message: 'Saved', duration: 3000}),
      	showToastErrorMessag = Toast.create(app, {message: 'Something want wrong', duration: 3000, isError: true}),
				removeCategoryMessag = Toast.create(app, {message: 'Category Removed', duration: 3000});
				updateCategoryMessag = Toast.create(app, {message: 'Category Updated', duration: 3000});
		var	titleBarOptions = {
					title: 'Add New Category',
				},
				myTitleBar = TitleBar.create(app, titleBarOptions);


		$('#addCategoryDataBtn').click(function(e){
			e.preventDefault();
			var form = $('#addCategoryData')[0],
					fd = new FormData(form);
			$.ajax({
				url: `/addCategoryData`,
				type: 'POST',
				data: fd,
				processData: false,
				contentType: false,
				dataType: "json",
				success:function(response){
					if (response == 1) {
						showToastSuccessMessag.dispatch(Toast.Action.SHOW);
						form.reset();
						location.reload();
					} else {
						showToastErrorMessag.dispatch(Toast.Action.SHOW);
					}
				}
			});
		});
		$(document).on('click', '#categoryDeleteBtn', function(e){
			e.preventDefault();
			var id = $(this).data('id'),
			    form = $('#removeCat')[0],
					fd = new FormData(form);
			$.ajax({
				url: `/removeCat`,
				type: 'POST',
				data: fd,
				processData: false,
				contentType: false,
				dataType: "json",
				success:function(response){
					$(`.category-wrapp[data-id="${id}"]`).remove();
					removeCategoryMessag.dispatch(Toast.Action.SHOW);
					location.reload();
				}
			});
		});
		$(document).on("click", "#categoryEditBtn", function () {
			var c_id = $(this).attr('c_id');
			$(this).next('#categoryUpdateBtn').css('display', 'block');
			$(this).css('display', 'none');
			$('#categoryName' + c_id).attr('disabled', false);
		})
		$('body').delegate("#categoryUpdateBtn", 'click', function (e) {
			var c_id = $(this).attr('c_id');
			var cat_val = $('#categoryName' + c_id).val();
			e.preventDefault();
			$.ajax({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				url: "editCategoryValue",
				method: "POST",
				data: {
					'cat_val': cat_val,
					'c_id': c_id
				},
				success: function (data) {
					$('#categoryName' + c_id).attr('disabled', true);
					$('#categoryName' + c_id).parent().next('.category-action').find('#categoryEditBtn').css('display', 'block');
					$('#categoryName' + c_id).parent().next('.category-action').find('#categoryUpdateBtn').css('display', 'none');
					$('#category-success-msg-'+ c_id).css('display', 'block');
					updateCategoryMessag.dispatch(Toast.Action.SHOW);
				}
			});
		})
	</script>
@endsection
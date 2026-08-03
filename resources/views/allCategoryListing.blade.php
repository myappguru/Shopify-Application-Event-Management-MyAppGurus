@extends('shopify-app::layouts.default')
@section('content')
	<div class="category-wrapper">
		@if(count($allCategoryData)>0)
			<?php $i = 1; ?>
			@foreach($allCategoryData as $category)
				<div class="category-wrapp">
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
			<h2 class="category-wrapp">Soory..! No Category are there...!</h2>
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
      	showToastErrorMessag = Toast.create(app, {message: 'Something want wrong', duration: 3000, isError: true}),
				removeCategoryMessag = Toast.create(app, {message: 'Category Removed', duration: 3000});
				updateCategoryMessag = Toast.create(app, {message: 'Category Updated', duration: 3000});
        submitFormButton = Button.create(app, { label: 'Submit' });
		var	titleBarOptions = {
					title: 'All Categories',
				},
				myTitleBar = TitleBar.create(app, titleBarOptions);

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
<style type="text/css">
	.stretch-card>.card {
		width: 100%;
		min-width: 100%
	}

	.flex {
		-webkit-box-flex: 1;
		-ms-flex: 1 1 auto;
		flex: 1 1 auto
	}

	.fcdarkblue {
		color: #323d90;
	}

	.card {
		box-shadow: none;
		border-left: 7px solid #323d90;
		border-top: 1px solid #ccc;
		border-right: 1px solid #ccc;
		border-bottom: 1px solid #ccc;
		border-radius: 0.5rem;
		padding: 1rem;
		padding-top: 0;
		padding-bottom: 0;
	}

	.btn.btn-flat {
		border-radius: 8px;
	}

	.question-content {
		border-radius: 10px;
		text-align: left;
	}

	.question-group {
		display: none;
		background: white;
		color: #323d90;
		border: none;
		border-bottom: 1px solid #ccc;
		border-radius: 0px;
		font-weight: 800;
		padding-left: 0;
		padding-right: 0;
	}

	.question-title {
		background: #f8f9fa;
		border: none;
		border-bottom: 1px solid #ccc;
		border-radius: 0px;
		padding-left: 0;
		padding-right: 0;
	}

	.question-desc {
		display: none;
		color: #bfbfbf;
		border: none;
		border-bottom: 1px solid #ccc;
		border-radius: 0px;
		padding-left: 0;
		padding-right: 0;
	}

	.question-text {
		border: none;
		border-bottom: 1px solid #ccc;
		border-radius: 0px;
	}

	.question-group:focus {
		background: white;
		color: #323d90;
		border-bottom: 2px solid #323d90;
	}

	.question-title:focus {
		background: #f8f9fa;
		border-bottom: 2px solid #323d90;
	}

	.question-group::placeholder {
		font-weight: 200;
	}

	.question-title::placeholder {
		font-weight: 200;
	}

	.question-desc:focus {
		color: #bfbfbf;
		border-bottom: 2px solid #323d90;
	}

	.question-text:disabled {
		background: white;
	}

	.content-wrapper {
		background: #f0ebf8;
	}

	.input-group-text {
		border: none;
		background: white;
		font-size: 20px;
		color: #ccc;
	}

	.question-type-input {
		border: none;
		border-bottom: 1px solid #ccc;
		border-radius: 0px;
	}

	.question-type-input:focus {
		border-bottom: 2px solid #323d90;
	}

	.question-tools {
		float: right;
		font-size: 20px;
		color: #7a7a7a;
		place-items: center;
	}

	.question-duplicate, .question-remove {
		cursor: pointer;
		padding: 0.5rem!important;
	}

	.question-sparator {
		border-left: 1px solid #dadce0;
		height: 32px;
		margin: 0 16px;
		width: 0;
	}

	.question-desc-checkbox {
		display: contents;
		font-size: 14px;
		font-weight: 800;
	}

	.question-group-checkbox {
		display: contents;
		font-size: 14px;
		font-weight: 800;
	}

	.question-required {
		display: contents;
		font-size: 14px;
		font-weight: 800;
	}

	.sugestion-remove {
		cursor: pointer;
	}

	.center {
		text-align: -webkit-center;
	}

	.handle-question {
		cursor: move;
		margin-bottom: 5px;
		color: #ccc;
		line-height: 0.3;
	}

	.handle-sugestion {
		cursor: move;
	}

	.curson-pointer {
		cursor: pointer;
	}

	.w85 {
		width: 85px;
	}
</style>
<script src="https://cdnjs.cloudflare.com/ajax/libs/autosize.js/3.0.20/autosize.min.js" integrity="sha512-EAEoidLzhKrfVg7qX8xZFEAebhmBMsXrIcI0h7VPx2CyAyFHuDvOAUs9CEATB2Ou2/kuWEDtluEVrQcjXBy9yw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<div id="floatmenu" class="label label-inverse">  
	<button type="button" class="btn btn-block btn-sm btn-default question-add" id="0" title="Add Question"><i class="fa fa-plus"></i></button>
</div>
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="col-sm-12">
			<div class="row" id="question"></div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		addFirstQuestion();

		$('body').on('change', '.checkbox-desc', function() {
			var mystr = $(this).attr("id");
			var id    = mystr.split("-")[2];
			if (this.checked) {
				$("#question-desc-"+id).show();
				$("#question-desc-"+id).focus();
			} else {
				$("#question-desc-"+id).hide();
				$("#question-desc-"+id).val('');
			}
		});

		$('body').on('change', '.checkbox-group', function() {
			var mystr = $(this).attr("id");
			var id    = mystr.split("-")[2];
			if (this.checked) {
				$("#question-group-"+id).show();
				$("#question-group-"+id).focus();
			} else {
				$("#question-group-"+id).hide();
				$("#question-group-"+id).val('');
			}
		});

		$('body').on('change', '.checkbox-required', function() {
			var mystr = $(this).attr("id");
			var id    = mystr.split("-")[1];
			if (this.checked) {
				$("#question-required-"+id).val(1);
			} else {
				$("#question-required-"+id).val(0);
			}
		});

		$('body').on('click', '.question-add', function() {
			var id           = Math.floor(Math.random() * 1000000) + 1;
			addQuestion(id, 3, 0, false);
		});

		$('body').on('click', '.sugestion-add', function() {
			var mystr        = $(this).attr("id");
			var id           = mystr.split("-")[2];
			var id_sugestion = Math.floor(Math.random() * 1000000) + 1;
			addSugestion(id, id_sugestion);
			$("#question-type-option-"+id_sugestion).focus();
		});
	});

	function addFirstQuestion() 
	{
		var id           = Math.floor(Math.random() * 1000000) + 1;
		addQuestion(id, 3, 0, false);
	}

	function formatText (icon) {
		return $('<span><i class="mr-2 fcgrey fa ' + $(icon.element).data('icon') + '"></i> ' + icon.text + '</span>');
	};

	function nomorOption(id) 
	{
		$('#question-type-content-'+id+' .question-type-option-'+id).each(function(index) {
			var rowIndex = $(this).parent().index('.sugestion-content-'+id) + 1;
			$(this).attr("placeholder", "Option "+rowIndex);
		});
	}

	function orderQuestion() 
	{
		$('#question #question-sort').each(function(index) {
			var rowIndex = $(this).parent().index('.question-content') + 1;
			$(this).val(rowIndex);
		});
	}

	function orderOption(id) 
	{
		$('#question-type-content-'+id+' .question-sort-option-'+id).each(function(index) {
			var rowIndex = $(this).parent().index('.sugestion-content-'+id) + 1;
			$(this).val(rowIndex);
		});
	}

	function addQuestion(id, type, old_id, duplicate) 
	{
		var contentQuestionType = getTypeQuestion(type, id, old_id, duplicate);
		var contentQuestionAll = ''+
		'<div class="col-sm-12 question-content" draggable="true" id="question-content-'+id+'">'+
		'<div class="card">'+
		'<div class="row">'+
		'<div class="col-sm-12 py-1 center">'+
		'<span class="handle-question" id="handle-question">'+
		'<p class="m-0">&bull;&bull;&bull;</p>'+
		'<p class="m-0">&bull;&bull;&bull;</p>'+
		'</span>'+
		'</div>'+
		'<div class="col-sm-12">'+
		'<textarea name="group[]" spellcheck="false" rows="1" value="" placeholder="Group Name" class="form-control question-group" id="question-group-'+id+'"></textarea>'+
		'</div>'+
		'<div class="col-sm-8">'+
		'<textarea name="question[]" spellcheck="false" rows="1" value="" placeholder="Question" class="mb-2 form-control question-title" id="question-title-'+id+'"></textarea>'+
		'</div>'+
		'<div class="col-sm-4">'+
		'<div class="form-group mb-0">'+
		'<select class="form-control select2 question-select" id="question-select-'+id+'" style="width: 100%;">'+
		'<option value="1" data-icon="fa-align-left">Short Answer</option>'+
		'<option value="2" data-icon="fa-paragraph">Paragraph</option>'+
		'<option selected="selected" value="3" data-icon="fa-dot-circle-o">Multiple Choice</option>'+
		'</select>'+
		'</div>'+
		'</div>'+
		'<div class="col-sm-12">'+
		'<textarea name="question_desc[]" spellcheck="false" rows="1" value="" placeholder="Description (optional)" class="mb-2 form-control form-control-sm question-desc" id="question-desc-'+id+'"></textarea>'+
		'</div>'+
		'<div class="col-sm-12 pl-0" id="question-type-space-'+id+'">'+
		contentQuestionType+
		'</div>'+
		'<div class="col-sm-12">'+
		'<hr class="hr-dash mb-0">'+
		'</div>'+
		'<div class="col-sm-12">'+
		'<div class="row question-tools">'+
		'<div class="question-duplicate" id="question-duplicate-'+id+'" title="Duplicate Question">'+
		'<i class="fa fa-clone"></i>'+
		'</div>'+
		'<div class="question-remove" id="question-remove-'+id+'" title="Delete Question">'+
		'<i class="fa fa-trash-o"></i>'+
		'</div>'+
		'<div class="question-sparator"></div>'+
		'<div class="question-group-checkbox">'+
		'<div class="custom-control custom-checkbox">'+
		'<input class="custom-control-input custom-control-input-primary custom-control-input-outline checkbox-group" type="checkbox" id="checkbox-group-'+id+'">'+
		'<label for="checkbox-group-'+id+'" class="custom-control-label curson-pointer mr-3">Group</label>'+
		'</div>'+
		'</div>'+
		'<div class="question-desc-checkbox">'+
		'<div class="custom-control custom-checkbox">'+
		'<input class="custom-control-input custom-control-input-primary custom-control-input-outline checkbox-desc" type="checkbox" id="checkbox-desc-'+id+'">'+
		'<label for="checkbox-desc-'+id+'" class="custom-control-label curson-pointer">Description</label>'+
		'</div>'+
		'</div>'+
		'<div class="question-sparator"></div>'+
		'<div class="question-required">'+
		'<span class="mr-2">Required</span>'+
		'<div class="form-group mb-0">'+
		'<div class="custom-control custom-switch">'+
		'<input type="checkbox" class="custom-control-input checkbox-required" id="required-'+id+'">'+
		'<input type="hidden" name="question_required[]" value="0" id="question-required-'+id+'">'+
		'<label class="custom-control-label curson-pointer" for="required-'+id+'"></label>'+
		'</div>'+
		'</div>'+
		'</div>'+
		'</div>'+
		'</div>'+
		'</div>'+
		'</div>'+
		'<input type="hidden" name="question_sort_order[]" value="" id="question-sort"/>'+
		'</div>'+
		'';

		if (duplicate === true) 
		{
			$(contentQuestionAll).insertAfter("#question-content-"+old_id);
			$("#question-select-"+id).val(type).change();
		}
		else
		{
			$('#question').append(contentQuestionAll);
		}

		orderQuestion();
		nomorOption(id);
		orderOption(id);

		autosize($(".question-group"));
		autosize($(".question-title"));
		autosize($(".question-desc"));
		autosize($(".question-text"));

		$("#question-title-"+id).focus();
		$("#question-title-"+id).select();

		$('.select2').select2({
			templateSelection: formatText,
			templateResult: formatText
		});

		$("#question").sortable({
			handle: "#handle-question",
			update: function(event, ui) { 
				orderQuestion();
			}
		}).disableSelection();

		$("#question-type-content-"+id).sortable({
			containerSelector: "#question-type-content-"+id,
			itemSelector: "#sugestion-content-"+id,
			handle: "#handle-sugestion-"+id,
			update: function(event, ui) { 
				nomorOption(id);
				orderOption(id);
			}
		});

		$('#question-select-'+id).on('change', function() {
			var id_sugestion = Math.floor(Math.random() * 1000000) + 1;
			changeQuestionType(this.value, id);
		});

		$('body').delegate('#question #question-remove-'+id, 'click', function() {
			var index = $(this).closest("#question-content-"+id);
			index.closest("#question-content-"+id).remove();
		});

		$('body').delegate('#question-type-content-'+id+' #sugestion-remove-'+id , 'click', function() {
			var index = $(this).closest("#sugestion-content-"+id);
			index.closest("#sugestion-content-"+id).remove();
			nomorOption(id);
			orderOption(id);
		});

		$('body').on('click', '#question-duplicate-'+id, function() {
			var type = $('#question-select-'+id).val();
			duplicateQuestion(type, id);
		});

		$('html, body').animate({ scrollTop: $(document).height() }, 1200);

		return true;
	}

	function addSugestion(id, id_sugestion) 
	{
		var sugestionContent = getSugestionOption(id, id_sugestion, null);

		$('#question-type-content-'+id).append(
			sugestionContent+
			'');

		nomorOption(id);
		orderOption(id);
	}

	function changeQuestionType(type, id) 
	{
		var html = getTypeQuestion(type, id, 0, false);
		$("#question-type-space-"+id).html(html);

		$("#question-type-content-"+id).sortable({
			containerSelector: "#question-type-content-"+id,
			itemSelector: "#sugestion-content-"+id,
			handle: "#handle-sugestion-"+id,
			update: function(event, ui) { 
				nomorOption(id);
				orderOption(id);
			}
		});

		nomorOption(id);
		orderOption(id);
	}

	function getTypeQuestion(type, id, old_id, duplicate) 
	{
		if (type == 1) 
		{
			html = '<input type="text" name="question_text_type[]" value="Short Answer Text" placeholder="Short Answer Text" class="form-control form-control-sm question-text" disabled>';
		} 
		else if (type == 2) 
		{
			html = '<input type="text" name="question_text_type[]" value="Long Answer Text" placeholder="Long Answer Text" class="form-control form-control-sm question-text" disabled>';
		}
		else
		{
			var sugestionContent = '';
			if (duplicate === true) 
			{	
				$('#question-type-content-'+old_id+' .question-type-option-'+old_id).each(function(index) {
					var old_id_sugestion = this.id.split("-")[3];

					var id_sugestion = Math.floor(Math.random() * 1000000) + 1;
					sugestionContent += getSugestionOption(id, id_sugestion, old_id_sugestion);					
				});
			}
			else
			{
				var id_sugestion = Math.floor(Math.random() * 1000000) + 1;
				sugestionContent += getSugestionOption(id, id_sugestion, null);
			}

			html = ''+
			'<div id="question-type-content-'+id+'" class="mb-2">'+
			sugestionContent+
			'</div>'+
			'<div class="input-group">'+
			'<div class="input-group-append">'+
			'<div class="input-group-text sugestion-type-icon"><i class="fa fa-circle-thin"></i></div>'+
			'</div>'+
			'<button type="button" class="btn btn-default btn-sm btn-flat fw800 fcdarkblue sugestion-add" id="sugestion-add-'+id+'">Add Option</button>'+
			'</div>'+
			'';
		}

		return html;
	}

	function getSugestionOption(id, id_sugestion, old_id_sugestion) 
	{
		if (old_id_sugestion != null) 
		{
			var value = $("#question-value-option-"+old_id_sugestion).val();
			var label = $("#question-type-option-"+old_id_sugestion).val();
			var sort  = $("#question-sort-option-"+old_id_sugestion).val();
		}
		else
		{
			var value = '';
			var label = '';
			var sort  = '';
		}

		html = ''+
		'<div class="input-group sugestion-content-'+id+'" id="sugestion-content-'+id+'">'+
		'<div class="input-group-append handle-sugestion" id="handle-sugestion-'+id+'">'+
		'<div class="input-group-text sugestion-type-icon"><i class="fa fa-circle-thin"></i></div>'+
		'</div>'+
		'<div class="input-group-append">'+
		'<input type="number" name="sugestion_value[]"  spellcheck="false" value="'+value+'" class="form-control question-type-input w85" placeholder="Value" id="question-value-option-'+id_sugestion+'"/>'+
		'</div>'+
		'<input type="text" name="sugestion_label[]" spellcheck="false" value="'+label+'" class="form-control question-type-input question-type-option-'+id+'" id="question-type-option-'+id_sugestion+'" placeholder="Option" required/>'+
		'<input type="hidden" name="sugestion_sort_order[]" value="'+sort+'" class="question-sort-option-'+id+'" id="question-sort-option-'+id_sugestion+'"/>'+
		'<div class="input-group-append">'+
		'<div class="input-group-text sugestion-remove" id="sugestion-remove-'+id+'" title="Delete Option">&#x2715;</div>'+
		'</div>'+
		'</div>'+
		'';

		return html;
	}


	function duplicateQuestion(type, id) 
	{
		var old_id           = id;
		var new_id           = Math.floor(Math.random() * 1000000) + 1;
		addQuestion(new_id, type, old_id, true);

		var group    = $("#question-group-"+old_id).val();
		var title    = $("#question-title-"+old_id).val();
		var desc     = $("#question-desc-"+old_id).val();

		var required = $("#question-required-"+old_id).val();

		$("#question-title-"+new_id).val(title);
		if (group.trim() != '') 
		{
			$("#question-group-"+new_id).val(group);
			$("#question-group-"+new_id).show();
			$("#checkbox-group-"+new_id).prop('checked', true);
		}

		if (desc.trim() != '') 
		{
			$("#question-desc-"+new_id).val(desc);
			$("#question-desc-"+new_id).show();
			$("#checkbox-desc-"+new_id).prop('checked', true);
		}

		if (required.trim() == 1) 
		{
			$("#question-required-"+new_id).val(required);
			$("#required-"+new_id).prop('checked', true);;
		}
		else
		{
			$("#question-required-"+new_id).val(required);
			$("#required-"+new_id).prop('checked', false);;
		}
	}
</script>
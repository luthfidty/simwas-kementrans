<style type="text/css">
.input-board-title {
	border: none !important;
	background: transparent;
	box-shadow: none;
	box-sizing: border-box;
	color: white !important;
	font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", "Roboto", "Noto Sans", "Ubuntu", "Droid Sans", "Helvetica Neue", sans-serif;
	font-size: 16px;
	font-weight: 700;
	left: -8px;
	line-height: 24px;
	margin-bottom: 4px;
	padding: 2px 8px;
	position: relative;
}
.input-board-title::placeholder {
	color: #ffffffa3;
	opacity: 1;
}
input:focus {
	background: #ffffff4d !important;
}
.input-board-title:hover {
	background: #ffffff4d;
}
.dropdown-menu.show {
	width: 400px;
	padding: .3rem;
}

.text-note-1 {
    color: #f5eca9 !important;
}
.text-note-2 {
    color: #f0f0f0 !important;
}
.text-note-3 {
    color: #d9f5a9 !important;
}
.text-note-4 {
    color: #b0f5aa !important;
}
.text-note-5 {
    color: #f5c0ee !important;
}
.text-note-6 {
    color: #aae5f5 !important;
}
.text-note-7 {
    color: #c1d0f5 !important;
}
.text-note-8 {
    color: #a8f5db !important;
}
.text-note-9 {
    color: #faa6bc !important;
}
</style>
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-note" '); ?>
<div class="modal fade" id="form_modal_note">
	<div class="modal-dialog modal-lg">
		<div class="modal-content modal-background" style="background: <?php if ($detail) { echo $detail->background; } else { echo '#f5eca9'; } ?>;">
			<div class="modal-header pb-1" style="border-bottom: none;">
                <div class="btn-group" style="width: 100%; margin-bottom: 10px;background: white;border-radius: .25rem;padding: 3px;">
                    <ul class="fc-color-picker" id="color-chooser">
                        <li><a class="text-note-1" href="#"><i class="fas fa-square"></i></a></li>
                        <li><a class="text-note-2" href="#"><i class="fas fa-square"></i></a></li>
                        <li><a class="text-note-3" href="#"><i class="fas fa-square"></i></a></li>
                        <li><a class="text-note-4" href="#"><i class="fas fa-square"></i></a></li>
                        <li><a class="text-note-5" href="#"><i class="fas fa-square"></i></a></li>
                        <li><a class="text-note-6" href="#"><i class="fas fa-square"></i></a></li>
                        <li><a class="text-note-7" href="#"><i class="fas fa-square"></i></a></li>
                        <li><a class="text-note-8" href="#"><i class="fas fa-square"></i></a></li>
                    </ul>
                </div>
				<!-- <button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button> -->
			</div>
			<div class="modal-body pt-1">
                <div class="row">
                    <div class="col-sm-12">
                        <textarea class="form-control textarea" name="description" placeholder="Note"><?=$detail->description?></textarea>
                    </div>
                    <div class="col-sm-6 mt-3">
                        <button type="button" class="btn btn-default btn-block border-0 fs14 ffSystemUi fw800" data-dismiss="modal">Cancel</button>
                    </div>
                    <div class="col-sm-6 mt-3">
                        <input type="hidden" value="<?=$detail->id?>" name="id">
                        <input type="hidden" value="<?=$pegawai_id?>" name="pegawai_id">
                        <input type="hidden" id="input-background" value="<?php if ($detail) { echo $detail->background; } else { echo '#f5eca9'; } ?>" name="background">
                        <button type="submit" class="btn btn-success btn-block border-0 fs14 ffSystemUi fw800 form-note-save" name="submit" value="submit">Simpan Catatan <img class="form-note-loading" src="<?php echo base_url(); ?>loading.gif" style="display: none;"></button>
                    </div>
                </div>
			</div>
		</div>
	</div>
</div>
<?php echo form_close() ?>

<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal_note").modal({
			show:true,
			backdrop:'static'
		});

		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

        tinymce.init({
			selector: '.textarea',
			plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
			menubar: 'file edit view insert format tools table help',
			toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
			height: 300,
			toolbar_mode: 'sliding',
			setup: function (editor) {
				editor.on('change', function () {
					editor.save();
				});
			}
		});

        $("#form-note").on("submit", function(e) {
			var form     = $('#form-note')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>profil/dashboard/sticky_note_save';
			$.ajax({
				type: "POST",
				dataType: 'json',
				enctype: 'multipart/form-data',
				url: send_url,
				data: data,
				processData: false,
				contentType: false,
				cache: false,
				beforeSend: function() {
					$('.form-note-loading').show(); 
					$('.form-note-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') {
						setTimeout(function() {
							$('.form-note-loading').hide(); 
							$('.form-note-save').prop('disabled', false);
                            $('#form_modal_note').modal('hide');
                            loadContentStickyNote();
						}, 200);
					} else {
						setTimeout(function(){ 
							$('.form-note-loading').hide(); 
							$('.form-note-save').prop('disabled', false);
						}, 200);
					}
				}
			});
			e.preventDefault();
		});

		// $('#save-board').bind('click', function(e) {
		// 	e.preventDefault();
		// 	$.ajax({
		// 		type: 'post',
		// 		url: '<?php echo site_url('/board/manajemen/board_save/') ?>',
		// 		data: $('#form-note').serialize(),
		// 		dataType: 'json',
		// 		beforeSend: function() {
		// 			$("#loading").show();
		// 			document.getElementById("save-board").disabled = true;
		// 		},
		// 		success: function(dt) {
		// 			Toast.fire({
		// 				icon: dt.status,
		// 				title: dt.msg
		// 			});
		// 			if (dt.status == 'success') {
		// 				window.location.replace("<?php echo site_url(); ?>board/manajemen/board_detail/"+btoa(dt.board_id));
		// 			}
		// 		},
		// 		complete: function() {
		// 			$("#loading").hide();
		// 			document.getElementById("save-board").disabled = false;
		// 		}
		// 	});
		// });

		var currColor = '#f5eca9';
		$('#color-chooser > li > a').click(function (e) {
			e.preventDefault()
			currColor = $(this).css('color')
			$('.modal-background').css({
				'background-color': currColor,
				'border-color'    : currColor
			})
			$("#input-background").val(currColor);
		});

		$('.action-private').bind('click', function(e) {
			e.preventDefault();
			$("#privacy").html('<i class="fa fa-lock mr-2"></i> Private');
			$(".check-privacy").show();
			$(".check-public").hide();
			$("#input-privacy").val(1);
		});

		$('.action-public').bind('click', function(e) {
			e.preventDefault();
			$("#privacy").html('<i class="fa fa-globe mr-2"></i> Public');
			$(".check-privacy").hide();
			$(".check-public").show();
			$("#input-privacy").val(0);
		});

		$(".input-board-title").keyup(function(){
			var value = $(".input-board-title").val();
			if (value == '') 
			{
				document.getElementById("save-board").disabled = true;
			}
			else
			{
				document.getElementById("save-board").disabled = false;
			}
		});
	});
</script>
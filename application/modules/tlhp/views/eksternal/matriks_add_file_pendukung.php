<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-tindaklanjut-upload" '); ?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-info">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="col-lg-12">
					<div class="form-group row">
						<label class="col-sm-12 col-form-label">Lampiran</label>
						<div class="col-sm-12">
							<div class="file-loading">
								<input name="files[]" id="files" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
							</div>
						</div>
					</div>
					<input type="hidden" class="form-control" id="tindaklanjut_id" name="tindaklanjut_id" value="<?=$tindaklanjut_id?>">
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<div class="col-lg-12">
					<div class="form-group row">
						<div class="col-lg-6">
							<button type="button" class="btn btn-default" data-dismiss="modal" style="width: 100%;">Close</button>
						</div>
						<div class="col-lg-6">
							<button type="button" id="simpan" class="btn btn-info" name="submit" value="submit" style="width: 100%;">Upload Bukti Pendukung <i class="fa fa-upload"></i></button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php echo form_close()?>

<script type="text/javascript">
	$(document).ready(function(){
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$("#form_modal").modal({
			show:true,
			backdrop:'static'
		});

		$('#simpan').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin data sudah benar?');
			if(setuju==true)
			{
				var form = $('#form-tindaklanjut-upload')[0];
				var data = new FormData(form);
				$.ajax({
					type: "POST",
					dataType: 'json',
					enctype: 'multipart/form-data',
					url: "<?php echo site_url('/tlhp/eksternal/matriks_save_file_pendukung/') ?>",
					data: data,
					processData: false,
					contentType: false,
					cache: false,
					beforeSend: function() {
						document.getElementById("simpan").disabled = true;
					},
					success: function (dt) {
						document.getElementById("simpan").disabled = false;
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
						$('#form_modal').modal('hide');

						var i;
						for (i = 0; i < dt.data.length; ++i) 
						{
							var tl_id = dt.data[i]['tl_id'];
							var lampiran_id = dt.data[i]['lampiran_id'];
							var file_pendukung_sort = dt.data[i]['file_pendukung_sort'];
							var file_pendukung_long = dt.data[i]['file_pendukung_long'];
							var file_tipe = dt.data[i]['file_tipe'];
							var base_url = window.location.origin;

							if (file_tipe.toLowerCase() == 'png' || file_tipe.toLowerCase() == 'jpg' || file_tipe.toLowerCase() == 'jpeg' || file_tipe.toLowerCase() == 'pdf') 
							{
								var open_file = 'class="open_file" style="color:#007bff"';
							}
							else 
							{
								var open_file = 'href="'+base_url+'/uploads/lampiran/tlhp/'+file_pendukung_long+'" target="_blank" ';
							}

							$("#result-lampiran-"+tl_id).append('<span id="space-lampiran-'+lampiran_id+'"> <i class="fa fa-paperclip"></i> <a '+open_file+' id="'+lampiran_id+'" title="'+file_pendukung_long+'">'+file_pendukung_sort+'</a> <i class="fa fa-trash-alt bounce delete-file hapus_lampiran_'+tl_id+'" id="'+lampiran_id+'" title="Hapus Lampiran" style="color: #dc3a4a;float: right;margin-top: 5px;"></i> <br> </span>');
						}

						manageFileTindakLanjut(tl_id);
					}
				});
			}
		});
	});
</script>
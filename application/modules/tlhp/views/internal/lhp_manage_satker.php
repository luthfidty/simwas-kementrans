<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>

<div class="modal fade" id="form_modal">
	<div class="modal-dialog ffRoboto fs14">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h6>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-manage-satker"'); ?>
			<div class="modal-body">
				<div class="form-group row mb-0">
					<label class="col-sm-12 col-form-label"><b style="color: red;">*</b> Satuan Kerja Penanggung Jawab</label>
					<div class="col-sm-12">
            <?=str_replace(array("\r", "\n"),'',form_dropdown('satker_id',$list_satker,$detail->satker_id,'', "class='form-control form-control-sm select2' style='width:100%;' required"))?>
					</div>
				</div>
				<div class="form-group row mb-0">
					<label class="col-sm-12 col-form-label">Pimpinan</label>
					<div class="col-sm-12">
            <input type="text" class="form-control form-control-sm" name="pimpinan" value="<?=$detail->pimpinan?>" placeholder="Masukan nama pimpinan">
					</div>
				</div>
        <div class="form-group row mb-0">
					<label class="col-sm-12 col-form-label">KPA</label>
					<div class="col-sm-12">
            <input type="text" class="form-control form-control-sm" name="kpa" value="<?=$detail->kpa?>" placeholder="Masukan nama KPA">
					</div>
				</div>
        <div class="form-group row mb-0">
					<label class="col-sm-12 col-form-label">PPK</label>
					<div class="col-sm-12">
            <input type="text" class="form-control form-control-sm" name="ppk" value="<?=$detail->ppk?>" placeholder="Masukan nama PPK">
					</div>
				</div>
        <div class="form-group row mb-0">
					<label class="col-sm-12 col-form-label">Panitia Pengadaan</label>
					<div class="col-sm-12">
            <input type="text" class="form-control form-control-sm" name="panitia_pengadaan" value="<?=$detail->panitia_pengadaan?>" placeholder="Masukan nama Panitia Pengadaan">
					</div>
				</div>
        <div class="form-group row mb-0">
					<label class="col-sm-12 col-form-label">Pejabat Pengadaan</label>
					<div class="col-sm-12">
            <input type="text" class="form-control form-control-sm" name="pejabat_pengadaan" value="<?=$detail->pejabat_pengadaan?>" placeholder="Masukan nama Pejabat Pengadaan">
					</div>
				</div>
        <div class="form-group row mb-0">
					<label class="col-sm-12 col-form-label">Tim Penerima Pekerjaan</label>
					<div class="col-sm-12">
            <input type="text" class="form-control form-control-sm" name="tim_penerima_pekerjaan" value="<?=$detail->tim_penerima_pekerjaan?>" placeholder="Masukan nama Tim Penerima Pekerjaan">
					</div>
				</div>
        <div class="form-group row mb-0">
					<label class="col-sm-12 col-form-label">Pengelolaan BMN</label>
					<div class="col-sm-12">
            <input type="text" class="form-control form-control-sm" name="pengelolaan_bmn" value="<?=$detail->pengelolaan_bmn?>" placeholder="Masukan nama Pengelolaan BMN">
					</div>
				</div>
        <div class="form-group row mb-0">
					<label class="col-sm-12 col-form-label">Lampiran</label>
					<div class="col-sm-12">
            <input id="file-0a" name="files[]" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
        <input type="hidden" name="id" value="<?=$id?>">
				<input type="hidden" name="internal_tlhp_id" value="<?=$internal_tlhp_id?>">
				<input type="hidden" name="internal_id" value="<?=$header->internal_id?>">
				<div class="col-lg-12">
					<div class="form-group row mb-0">
						<div class="col-sm-6">
							<button type="button" class="btn btn-default btn-sm btn-block" data-dismiss="modal">Close</button>
						</div>
						<div class="col-lg-6">
              <button type="button" class="btn btn-success btn-sm btn-block" id="submit" name="submit" value="submit"><img id="loading-satker-form" class="dnone" src="<?php echo base_url(); ?>loading.gif"> Simpan <i class="fa fa-check"></i></button>
						</div>
					</div>
				</div>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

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

		$('.select2').select2({
			dropdownParent: $('#form_modal') 
		});

    $('#submit').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin data sudah benar?');
			if(setuju==true)
			{
				var form = $('#form-manage-satker')[0];
				var data = new FormData(form);
				$.ajax({
					type: "POST",
					dataType: 'json',
					enctype: 'multipart/form-data',
					url: "<?php echo site_url('/tlhp/internal/save_lhp_satker/') ?>",
					data: data,
					processData: false,
					contentType: false,
					cache: false,
					beforeSend: function() {
						document.getElementById("submit").disabled = true;
            $("#loading-satker-form").show();
					},
					success: function (dt) {
						document.getElementById("submit").disabled = false;
            $("#loading-satker-form").hide();
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
						$('#form_modal').modal('hide');
            loadSatker();
					}
				});
			}
		});
	});
</script>

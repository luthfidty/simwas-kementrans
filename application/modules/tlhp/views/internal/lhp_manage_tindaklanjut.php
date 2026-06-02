<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>

<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl ffRoboto fs14">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h6>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-manage-tindaklanjut"'); ?>
			<div class="modal-body">
				<div class="form-group row">
					<label class="col-sm-12 col-form-label"><b class="fcred">*</b> Uraian Tindak Lanjut</label>
					<div class="col-sm-12">
						<textarea type="text" class="form-control textarea" name="deskripsi" placeholder="Masukan uraian tindak lanjut">
						<?=$detail->deskripsi?>
						</textarea>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-12 col-form-label">Uraian Rencana Aksi</label>
					<div class="col-sm-12">
						<textarea type="text" class="form-control textarea" name="rencana_aksi" placeholder="Masukan uraian rencana aksi">
							<?=$detail->rencana_aksi?>
						</textarea>
					</div>
				</div>
				<div class="form-group row mb-1">
					<div class="col-sm-3">
						<div class="row">
							<label class="col-sm-12 col-form-label">Nilai Tindak Lanjut</label>
							<div class="col-sm-12">
								<input type="text" alt="integer" class="form-control form-control-sm" name="nilai" id="nilai" value="<?=$detail->nilai * 1?>" placeholder="Nilai Tindak Lanjut">
							</div>
						</div>
					</div>
					<div class="col-sm-3">
						<div class="row">
							<label class="col-sm-12 col-form-label">Tanggal Tindak Lanjut</label>
							<div class="col-sm-12">
								<div class="input-group date" id="tanggal_tindaklanjut" data-target-input="nearest">
									<input type="text" value="<?=$tanggal?>" name="tanggal" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal_tindaklanjut" />
									<div class="input-group-append" data-target="#tanggal_tindaklanjut" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="col-sm-3">
						<div class="row">
							<label class="col-sm-12 col-form-label">Tanggal Rencana Aksi</label>
							<div class="col-sm-12">
								<div class="input-group date" id="rencana_aksi_tanggal" data-target-input="nearest">
									<input type="text" value="<?=$rencana_aksi_tanggal?>" name="rencana_aksi_tanggal" class="form-control form-control-sm datetimepicker-input" data-target="#rencana_aksi_tanggal" />
									<div class="input-group-append" data-target="#rencana_aksi_tanggal" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				<?php
				if ($header->kode_kelompok == 1) {
					?>
					<div class="form-group row mb-1">
						<div class="col-sm-12">
							<div id="form-penyetoran">
								<table class="table table-sm table-bordered fs14 mb-0 mt-3" width="100%">
									<tr style="background-color: beige;">
										<td colspan="5" class="ffSystemUi fw600"><i class="fa fa-angle-double-right mr-2"></i><?=$header->kelompok_nama?></td>
									</tr>
									<tr>
										<td align="center" class="tvalign" width="1%">No</td>
										<td align="center" class="tvalign" width="20%">No Bukti (Kode Billing/NTPN)</td>
										<td align="center" class="tvalign" width="15%">Tanggal Bukti Setor</td>
										<td align="center" class="tvalign" width="15%">Nilai Bukti Setor</td>
										<td width="1%" align="center" class="tvalign"><button type="button" class="btn btn-sm btn-default action-add-penyetoran" title="Tambah Penyetoran"><i class="fa fa-plus"></i></button></td>
									</tr>
									<?php
									$no = 1;
									foreach ($detail_penyetoran as $row) {
										?>
										<tr>
											<td align="center" width="1%" class="countrow-penyetoran"><?=$no++?></td>
											<td><input type="hidden" name="penyetoran_id[]" value="<?=$row->id?>"/><input name="bukti_nomor[]" value="<?=$row->bukti_nomor?>" class="form-control form-control-sm" placeholder="Nomor bukti..." required/></td>
											<td>
												<div class="input-group date" id="penyetoran-tanggal-<?=$row->id?>" data-target-input="nearest">
													<input type="text" name="bukti_tanggal[]" value="<?=$row->bukti_tanggal?>" class="form-control form-control-sm datetimepicker-input" placeholder="Tanggal bukti..." data-target="#penyetoran-tanggal-<?=$row->id?>" required/>
													<div class="input-group-append" data-target="#penyetoran-tanggal-<?=$row->id?>" data-toggle="datetimepicker">
														<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
													</div>
												</div>
											</td>
											<td><input type="text" name="nilai_setoran[]" value="<?=$row->nilai_setoran * 1?>" alt="integer" class="form-control form-control-sm" placeholder="Nilai setoran..." required/></td>
											<td align="center"><a class="btn btn-sm btn-danger action-delete-penyetoran" href="#"><i class="fa fa-times"></i></a></td>
										</tr>
										<script type="text/javascript">
											$(document).ready(function(){
												$('#penyetoran-tanggal-<?=$row->id?>').datetimepicker({
													format: 'Y-MM-DD'
												});
											});
										</script>
										<?php
									}
									?>
								</table>
							</div>
						</div>
					</div>
					<?php
				}
				?>
				<div class="form-group row mb-0">
					<div class="col-sm-12">
						<div class="row">
							<label class="col-sm-12 col-form-label">Lampiran Bukti</label>
							<div class="col-sm-12">
								<div class="file-loading">
									<input name="lampiran_bukti[]" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
								</div>
							</div>
						</div>
					</div>
					<div class="col-sm-12">
						<div class="row">
							<label class="col-sm-12 col-form-label">Keterangan Lampiran</label>
							<div class="col-sm-12">
								<textarea type="text" class="form-control form-control-sm" name="keterangan_lampiran" id="keterangan_lampiran" placeholder="Keterangan Lampiran"></textarea>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
        		<input type="hidden" name="id" value="<?=$internal_tlhp_tindaklanjut_id?>">
				<input type="hidden" name="internal_id" value="<?=$header->internal_id?>">
				<input type="hidden" name="internal_tlhp_id" value="<?=$header->internal_tlhp_id?>">
				<input type="hidden" name="internal_tlhp_temuan_id" value="<?=$header->internal_tlhp_temuan_id?>">
				<input type="hidden" name="internal_tlhp_rekomendasi_id" value="<?=$header->id?>">
				<div class="col-lg-12">
					<div class="form-group row mb-0">
						<div class="col-sm-6">
							<button type="button" class="btn btn-default btn-sm btn-block" data-dismiss="modal">Close</button>
						</div>
						<div class="col-lg-6">
              				<button type="button" class="btn btn-success btn-sm btn-block" id="submit" name="submit" value="submit"><img id="loading-tindaklanjut-form" class="dnone" src="<?php echo base_url(); ?>loading.gif"> Simpan <i class="fa fa-check"></i></button>
						</div>
					</div>
				</div>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(".file").fileinput({
		showPreview: false,
		previewFileType: "image",
		browseClass: "btn btn-default",
		browseLabel: "Browse...",
	});

	function nomorPenyetoran(){
		$('#form-penyetoran table tr td.countrow-penyetoran').each(function(index) {
			var rowIndex = $(this).parent().index('#form-penyetoran table tr');
			$(this).html(rowIndex - 1);
		});
	}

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

		$('.select2').select2({
			dropdownParent: $('#form_modal') 
		});
		
    	$('#tanggal_tindaklanjut').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#rencana_aksi_tanggal').datetimepicker({
			format: 'Y-MM-DD'
		});

    	$('input[type="text"]').setMask();

    	$('#submit').bind('click', function(e) {
			e.preventDefault();
			var setuju = confirm('Apakah anda yakin data sudah benar?');
			if(setuju==true) {
				var form = $('#form-manage-tindaklanjut')[0];
				var data = new FormData(form);
				$.ajax({
					type: "POST",
					dataType: 'json',
					enctype: 'multipart/form-data',
					url: "<?php echo site_url('/tlhp/internal/save_lhp_tindaklanjut/') ?>",
					data: data,
					processData: false,
					contentType: false,
					cache: false,
					beforeSend: function() {
						document.getElementById("submit").disabled = true;
            			$("#loading-tindaklanjut-form").show();
					},
					success: function (dt) {
						document.getElementById("submit").disabled = false;
            			$("#loading-tindaklanjut-form").hide();
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
						$('#form_modal').modal('hide');
            			if(loadTindaklanjutList('<?=$internal_tlhp_rekomendasi_id?>')) {
							if (dt.id != null) {
								setTimeout(function(){
									$("#tr-tl-"+dt.id).attr("aria-expanded","true");
									$("#tr-tl-target-"+dt.id).addClass("collapse show");
									$('html, body').animate({
										scrollTop: $("#datatable-tindaklanjut").offset().top
									}, 500);
								}, 1500);
							}
						}
					}
				});
			}
		});

		$('.action-add-penyetoran').bind('click', function(e) {
			e.preventDefault();
			var bcountP = Math.floor(Math.random()*500)+1;
			var today   = '<?=date('Y-m-d')?>';
			$('#form-penyetoran table').append("<tr><td align='center' width='1%' class='countrow-penyetoran'>#</td><td><input type='hidden' name='penyetoran_id[]' value=''/><input type='text' name='bukti_nomor[]' value='' placeholder='Nomor bukti...' class='form-control form-control-sm' required/></td><td><div class='input-group date' id='penyetoran-tanggal-"+bcountP+"' data-target-input='nearest'><input type='text' name='bukti_tanggal[]' value='"+today+"' class='form-control form-control-sm datetimepicker-input' placeholder='Tanggal bukti...' data-target='#penyetoran-tanggal-"+bcountP+"'/><div class='input-group-append' data-target='#penyetoran-tanggal-"+bcountP+"' data-toggle='datetimepicker'><div class='input-group-text'><i class='far fa-calendar-alt'></i></div></div></div></td><td><input type='text' name='nilai_setoran[]' value='0' alt='integer' class='form-control form-control-sm' placeholder='Nilai setoran...' required/></td><td align='center'><a class='btn btn-sm btn-danger action-delete-penyetoran' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#penyetoran-tanggal-'+bcountP).datetimepicker({
				format: 'Y-MM-DD'
			});
			$('input[type="text"]').setMask();
			nomorPenyetoran();
		});	

		$("#form-penyetoran").delegate("a.action-delete-penyetoran", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-penyetoran table tr').length>1){
				trdel.closest("tr").remove();
				nomorPenyetoran();
			}
		});	
	});
</script>

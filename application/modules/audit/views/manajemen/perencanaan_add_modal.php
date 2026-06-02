<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<?php 
$list_tahun_modal = array(
	'' => 'Pilih Tahun',
	date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
);
?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-navy">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
			<div class="modal-body">
				<div class="form-group row">
					<div class="col-lg-12 col-sm-12">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Tahun</label>
							<div class="col-sm-2">
								<?=form_dropdown('tahun',$list_tahun_modal,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : date('Y', strtotime($start_date))),'', " class='form-control select3' style='width: 100%;' required")?>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Unit Kerja</label>
							<div class="col-sm-3">
								<?=form_dropdown('pelaksana_id',$list_unit_kerja,set_value('pelaksana_id',isset($default['pelaksana_id']) ? $default['pelaksana_id'] : $detail->pelaksana_id),'', "id='pelaksana_id' class='form-control select3' style='width: 100%;' required")?>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Jenis Pengawasan</label>
							<div class="col-sm-4">
								<?=form_dropdown('tipe_id',$list_tipe,set_value('tipe_id',isset($default['tipe_id']) ? $default['tipe_id'] : $detail->tipe_id),'', "id='jenis' class='form-control select3' style='width: 100%;' required")?>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Sub Tipe Pengawasan</label>
							<div class="col-sm-6">
								<?=form_dropdown('sub_tipe_id',$list_sub_tipe,set_value('sub_tipe_id',isset($default['sub_tipe_id']) ? $default['sub_tipe_id'] : $detail->sub_tipe_id),'', "id='sub_tipe_id' class='form-control select3' style='width: 100%;' required")?>
							</div>
							<div class="col-sm-1" style="align-self: center;">
								<img id="sub_tipe_id_loading" src="<?php echo base_url(); ?>loading.gif" style="display: none;">
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Satuan Kerja</label>
							<div class="col-sm-4">
								<?=form_dropdown('auditee_provinsi_id',$list_auditee_provinsi,set_value('auditee_provinsi_id',isset($default['auditee_provinsi_id']) ? $default['auditee_provinsi_id'] : $detail->auditee_provinsi_id),'', "id='auditee_provinsi_id' class='form-control select3' style='width: 100%;' required")?>
							</div>
							<div class="col-sm-4">
								<?=form_dropdown('auditee_id',$list_auditee,set_value('auditee_id',isset($default['auditee_id']) ? $default['auditee_id'] : $detail->auditee_id),'', "id='auditee_id' class='form-control select3' style='width: 100%;' required")?>
							</div>
							<div class="col-sm-1" style="align-self: center;">
								<img id="auditee_id_loading" src="<?php echo base_url(); ?>loading.gif" style="display: none;">
							</div>
							<span class="col-sm-3"></span>
							<span class="col-sm-8" id="ket_satker" style="color: red;font-style: italic;font-weight: 700;"></span>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Tujuan / Lokasi</label>
							<div class="col-sm-4">
								<?=form_dropdown('tujuan_provinsi_id',$list_auditee_provinsi,set_value('tujuan_provinsi_id',isset($default['tujuan_provinsi_id']) ? $default['tujuan_provinsi_id'] : $detail->tujuan_provinsi_id),'', "id='tujuan_provinsi_id' class='form-control select3' style='width: 100%;' required")?>
							</div>
							<div class="col-sm-4">
								<?=form_dropdown('tujuan_id',$list_tujuan,set_value('tujuan_id',isset($default['tujuan_id']) ? $default['tujuan_id'] : $detail->tujuan_id),'', "id='tujuan_id' class='form-control select3' style='width: 100%;' required")?>
							</div>
							<div class="col-sm-1" style="align-self: center;">
								<img id="tujuan_id_loading" src="<?php echo base_url(); ?>loading.gif" style="display: none;">
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Periode Yang Diaudit</label>
							<div class="col-sm-7">
								<input type="text" class="form-control" name="periode" id="periode" value="<?=$detail->periode?>" placeholder="Periode Yang Diaudit">
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Rencana Pengawasan</label>
							<div class="col-sm-3">
								<div class="input-group date" id="start_date" data-target-input="nearest">
									<input type="text" value="<?=$start_date?>" name="start_date" class="form-control datetimepicker-input" data-target="#start_date" />
									<div class="input-group-append" data-target="#start_date" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
							<div class="col-sm-1" style="align-self: center;">
								<center>
									<span>s/d</span>
								</center>
							</div>
							<div class="col-sm-3">
								<div class="input-group date" id="end_date" data-target-input="nearest">
									<input type="text" value="<?=$end_date?>" name="end_date" class="form-control datetimepicker-input" data-target="#end_date" />
									<div class="input-group-append" data-target="#end_date" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<div class="col-sm-12">
								<label>Dasar Pengawasan</label>
								<textarea type="text" class="form-control textarea" name="dasar" placeholder="Dasar Rencana Pengawasan">
									<ol>
										<li>Peraturan Menteri Komunikasi dan Informatika Nomor : 6 Tahun 2018 tentang Organisasi dan Tata Kerja Kementerian Komunikasi dan Informatika</li>
										<li>Rencana Kinerja Inspektorat Jenderal Kementerian Komunikasi dan Informatika.</li>
									</ol>
								</textarea>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Tugas</label>
							<div class="col-sm-9">
								<textarea type="text" rows="4" class="form-control" name="tugas" id="tugas" placeholder="Tugas Rencana Pengawasan"></textarea>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Sasaran Pengawasan</label>
							<div class="col-sm-9">
								<textarea type="text" rows="4" class="form-control" name="sasaran" placeholder="Sasaran Rencana Pengawasan"></textarea>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Biaya</label>
							<div class="col-sm-9">
								<?php
								$biaya = 'Biaya dibebankan kepada Anggaran DIPA Inspektorat Jenderal Kementerian Komunikasi dan Informatika TA '.date('Y');
								?>
								<textarea type="text" rows="4" class="form-control" name="biaya" placeholder="Biaya Rencana Pengawasan"><?=$biaya?></textarea>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<div class="col-lg-12">
					<div class="form-group row">
						<div class="col-lg-4">
							<button type="button" class="btn btn-default" data-dismiss="modal" style="width: 100%;">Close</button>
						</div>
						<div class="col-lg-4">
							<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="submit_tim" value="submit" style="width: 100%;"><i class="fa fa-arrow-right"></i> Lanjut Tambahkan Tim</button>
						</div>
						<div class="col-lg-4">
							<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="submit" value="submit" style="width: 100%;"><i class="fa fa-check"></i> Simpan</button>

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
		$("#form_modal").modal({
			show:true,
			backdrop:'static'
		});

		$('.select3').select2({
			dropdownParent: $('#form_modal') 
		});
	});
</script>
<script type="text/javascript">
	function defaultTugas(){
		var sub_tipe = $("#sub_tipe_id option:selected").text(),
		periode = $("#periode").val(),
		satker = $("#auditee_id option:selected").text(),
		default_value = "";
		default_value = sub_tipe+' '+periode+' pada '+satker+' Kementerian Komunikasi dan Informatika';
		$("#tugas").val(default_value);
	}

	$(document).ready(function () {
		$('#start_date').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#end_date').datetimepicker({
			format: 'Y-MM-DD'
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
		// $('.textarea').summernote()

		$("#sub_tipe_id").on('change', function(){
			defaultTugas();
		});

		$("#auditee_id").on('change', function(){
			var auditee_id = $(this).val();
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/audit/manajemen/getlast_satker')?>",
				dataType: "json",
				data: {auditee_id: auditee_id},
				beforeSend: function() {
					$("#auditee_id_loading").show();
				},
				success: function(data) {
					console.log(data);	
					if(data.nama_satker!=null){
						default_value = 'Perencanaan Terakhir untuk Satker '+data.nama_satker+' tanggal '+data.tanggal;
						$("#ket_satker").text(default_value);
					}else{
						$("#ket_satker").text('');
					}
				},
				complete: function(){
					$("#auditee_id_loading").hide(); 
				}
			});
			defaultTugas();
		});

		$("#periode").on('change', function(){
			defaultTugas();
		});

		$('#tipe_id').on('change', function() {
			var tipe_id = $(this).val();
			var html = '<option value="0">Pilih Sub Tipe Pengawasan</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/audit/manajemen/get_sub_tipe')?>",
				dataType: "json",
				data: {tipe_id: tipe_id},
				beforeSend: function() {
					$("#sub_tipe_id_loading").show();
				},
				success: function(json){		
					$.each(json, function(i, value) {
						html +='<option value="'+value.id+'">'+value.nama+'</option>';
					});
					$('#sub_tipe_id').html(html);
				},
				complete: function(){
					$("#sub_tipe_id_loading").hide(); 
				}
			});
		});

		$('#auditee_provinsi_id').on('change', function() {
			var auditee_provinsi_id = $(this).val();
			var html = '<option value="0">Pilih Satuan Kerja</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/audit/manajemen/get_auditee')?>",
				dataType: "json",
				data: {auditee_provinsi_id: auditee_provinsi_id},
				beforeSend: function() {
					$("#auditee_id_loading").show();
				},
				success: function(json){		
					$.each(json, function(i, value) {
						html +='<option value="'+value.id+'">'+value.nama+'</option>';
					});
					$('#auditee_id').html(html);
				},
				complete: function(){
					$("#auditee_id_loading").hide(); 
				}
			});
		});

		$('#tujuan_provinsi_id').on('change', function() {
			var tujuan_provinsi_id = $(this).val();
			var html = '<option value="0">Pilih Tujuan / Lokasi</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/audit/manajemen/get_tujuan')?>",
				dataType: "json",
				data: {tujuan_provinsi_id: tujuan_provinsi_id},
				beforeSend: function() {
					$("#tujuan_id_loading").show();
				},
				success: function(json){		
					$.each(json, function(i, value) {
						html +='<option value="'+value.id+'">'+value.kode_tujuan+'</option>';
					});
					$('#tujuan_id').html(html);
				},
				complete: function(){
					$("#tujuan_id_loading").hide(); 
				}
			});
		});

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/perencanaan");
		});	
	});
</script>
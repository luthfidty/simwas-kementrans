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
<style type="text/css">
	.note-editor.note-frame .note-editing-area, .note-editor.note-airframe .note-editing-area {
		overflow: hidden;
		min-height: 200px;
	}
	.note-editor.note-frame .note-editing-area .note-editable, .note-editor.note-airframe .note-editing-area .note-editable {
		background-color: #fff;
		color: #000;
		padding: 10px;
		overflow: auto;
		min-height: 200px;
		word-wrap: break-word;
	}

	.card.card-outline-tabs .card-header a {
		border-top: 3px solid transparent;
		color: #b3b3b3;
	}

	.card-danger.card-outline-tabs>.card-header a.active {
		border-top: 3px solid #dc3545;
		color: #212529;
	}

	.select2-container--default .select2-selection--multiple .select2-selection__choice {
		background-color: #dc3545;
		border: 1px solid #9e0413;
		border-radius: 4px;
		cursor: default;
		float: left;
		margin-right: 5px;
		margin-top: 5px;
		padding: 0 5px;
	}

	.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
		color: #ffc822;
		cursor: pointer;
		display: inline-block;
		font-weight: bold;
		margin-right: 2px;
	}

	.dnone {
		display: none;
	}

	.tvalign {
		vertical-align: middle !important;
	}

	.big-checkbox {
		width: 20px; height: 20px;
	}

	.cpointer {
		cursor: pointer;
	}

	dl, ol, ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}
	p {
		margin-top: 0;
		margin-bottom: 0rem;
	}
</style>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-edit"></i> Form <?=$toolbar_title?></h3>
					</div>
					<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
					<div class="card-body ffRoboto fs14">
						<div class="form-group row mb-0">
							<div class="col-sm-4">
								<div class="row">
									<label class="col-sm-12 col-form-label">Satuan Kerja</label>
									<div class="col-sm-12">
										<?=form_dropdown('satker_id',$list_satker,set_value('satker_id',isset($default['satker_id']) ? $default['satker_id'] : $satker_id),'', "id='satker_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
									</div>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="row">
									<label class="col-sm-12 col-form-label">Periode Tindak Lanjut</label>
									<div class="col-sm-6">
										<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
											<input type="text" value="<?=$tanggal_awal?>" name="tanggal_awal" class="form-control form-control-sm tanggal_awal datetimepicker-input" data-target="#tanggal_awal" />
											<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
												<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
											</div>
										</div>
									</div>
									<div class="col-sm-6">
										<div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
											<input type="text" value="<?=$tanggal_akhir?>" name="tanggal_akhir" class="form-control form-control-sm tanggal_akhir datetimepicker-input" data-target="#tanggal_akhir" />
											<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
												<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="row">
									<label class="col-sm-12 col-form-label">&nbsp;</label>
									<div class="col-sm-12">
										<button type="button" class="btn btn-sm btn-default action-search-tl px-4">
											<i class="fas fa-search fa-fw"></i> Cari <img id="loading-btn" class="dnone" src="<?php echo base_url(); ?>loading.gif">
										</button>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group row mb-0">
							<div class="col-sm-12">
								<div class="row">
									<label class="col-sm-12 col-form-label">Daftar Tindak Lanjut <img id="loading-tl" class="dnone" src="<?php echo base_url(); ?>loading.gif"></label>
									<div class="col-sm-12" id="space-tl" style="overflow:auto;">
										<center>
											<h6 class="p-2 m-0 fs14" style="background: antiquewhite;color: #ff5722;"><i class="fa fa-info-circle"></i> Silahkan Pilih Satuan Kerja & Tanggal Periode Tindak Lanjut Terlebih Dahulu</h6>
										</center>
									</div>
								</div>
							</div>
						</div>
						<hr class="hr-dash mb-0">
						<?php
						if ($detail_ba)
						{
							?>
							<div class="form-group row mb-0">
								<div class="col-sm-12">
									<div class="row">
										<label class="col-sm-12 col-form-label">Berita Acara Tindak Lanjut <img id="loading-ba" class="dnone" src="<?php echo base_url(); ?>loading.gif"></label>
										<div class="col-sm-12" id="space-ba" style="overflow:auto;">

										</div>
									</div>
								</div>
							</div>
							<hr class="hr-dash mb-0">
							<?php
						}
						?>
						<div class="form-group row mb-0">
							<div class="col-sm-3">
								<div class="row">
									<label class="col-sm-12 col-form-label">Tanggal Berita Acara</label>
									<div class="col-sm-12">
										<div class="input-group date" id="tanggal" data-target-input="nearest">
											<input type="text" value="<?=$tanggal?>" name="tanggal" class="form-control form-control-sm tanggal datetimepicker-input" data-target="#tanggal" />
											<div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
												<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group row mb-0">
							<div class="col-sm-6">
								<div class="row">
									<label class="col-sm-9 col-form-label mb-2">Penandatanganan Berita Acara Internal</label>
									<div class="col-sm-3 mb-2">
										<button class="btn btn-default btn-sm btn-block action-add" type="button"><i class="fa fa-plus"></i> Tambah</button>
									</div>
									<div class="col-sm-12">
										<div class="table-responsive" id="form-pegawai" style="width: 100%;">
											<table class="table table-bordered table-sm">
												<tr>
													<td align="center">Nama</td>
													<td align="center">Posisi/Jabatan</td>
													<td width="1%">Aksi</td>
												</tr>
												<?php
												if ($ttd_pegawai_internal)
												{
													foreach ($ttd_pegawai_internal as $row_internal)
													{
														?>
														<tr>
															<td><?=str_replace(array("\r", "\n"),'',form_dropdown('pegawai_id[]',$list_pegawai,$row_internal->pegawai_id,'', "id='$row_internal->id' class='form-control form-control-sm get-nama binput1' style='width:100%;' required"))?></td>
															<td><input type="text" name="pegawai_jabatan[]" value="<?=$row_internal->pegawai_jabatan?>" class="form-control form-control-sm" placeholder="Posisi/Jabatan" required></td>
															<td align="center"><input type="hidden" name="internal_tlhp_ba_ttd_id[]" value="<?=$row_internal->id?>"><input type="hidden" name="tipe[]" value="<?=$row_internal->tipe?>"><input type="hidden" name="pegawai_nama[]" id="pegawai-nama-<?=$row_internal->id?>" value="<?=$row_internal->pegawai_nama?>"><input type="hidden" name="pegawai_kategori[]" class="form-control form-control-sm" value="INTERNAL"><?php if ($akses_ttd_pegawai_internal) { ?><a class="btn btn-sm btn-danger action-delete" href="#"><i class="fa fa-times"></i></a><?php } ?></td>
														</tr>
														<?php
													}
												}
												else
												{
													?>
													<tr>
														<td><?=str_replace(array("\r", "\n"),'',form_dropdown('pegawai_id[]',$list_pegawai,'','', "id='0' class='form-control form-control-sm get-nama binput1' style='width:100%;' required"))?></td>
														<td><input type="text" name="pegawai_jabatan[]" value="" class="form-control form-control-sm" placeholder="Posisi/Jabatan" required></td>
														<td align="center"><input type="hidden" name="internal_tlhp_ba_ttd_id[]" value=""><input type="hidden" name="tipe[]" value="TTD"><input type="hidden" name="pegawai_nama[]" id="pegawai-nama-0" value=""><input type="hidden" name="pegawai_kategori[]" class="form-control form-control-sm" value="INTERNAL"><a class="btn btn-sm btn-danger action-delete" href="#"><i class="fa fa-times"></i></a></td>
													</tr>
													<?php
												}
												?>
											</table>
										</div>
									</div>
								</div>

								<div class="row">
									<label class="col-sm-9 col-form-label mb-2">Paraf Berita Acara Internal</label>
									<div class="col-sm-3 mb-2">
										<button class="btn btn-default btn-sm btn-block action-paraf-add" type="button"><i class="fa fa-plus"></i> Tambah</button>
									</div>
									<div class="col-sm-12">
										<div class="table-responsive" id="form-pegawai-paraf" style="width: 100%;">
											<table class="table table-bordered table-sm">
												<tr>
													<td align="center">Nama</td>
													<td align="center">Posisi/Jabatan</td>
													<td width="1%">Aksi</td>
												</tr>
												<?php
												if ($paraf_pegawai_internal)
												{
													foreach ($paraf_pegawai_internal as $row_internal)
													{
														?>
														<tr>
															<td><?=str_replace(array("\r", "\n"),'',form_dropdown('pegawai_id[]',$list_pegawai,$row_internal->pegawai_id,'', "id='$row_internal->id' class='form-control form-control-sm get-nama binput3' style='width:100%;' required"))?></td>
															<td><input type="text" name="pegawai_jabatan[]" value="<?=$row_internal->pegawai_jabatan?>" class="form-control form-control-sm" placeholder="Posisi/Jabatan" required></td>
															<td align="center"><input type="hidden" name="internal_tlhp_ba_ttd_id[]" value="<?=$row_internal->id?>"><input type="hidden" name="tipe[]" value="<?=$row_internal->tipe?>"><input type="hidden" name="pegawai_nama[]" id="pegawai-nama-<?=$row_internal->id?>" value="<?=$row_internal->pegawai_nama?>"><input type="hidden" name="pegawai_kategori[]" class="form-control form-control-sm" value="INTERNAL"><?php if ($akses_paraf_pegawai_internal) { ?><a class="btn btn-sm btn-danger action-paraf-delete" href="#"><i class="fa fa-times"></i></a><?php } ?></td>
														</tr>
														<?php
													}
												}
												?>
											</table>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-6">
								<div class="row">
									<label class="col-sm-9 col-form-label mb-2">Penandatanganan Berita Acara Eksternal</label>
									<div class="col-sm-3 mb-2">
										<button class="btn btn-default btn-sm btn-block action-eksternal-add" type="button"><i class="fa fa-plus"></i> Tambah</button>
									</div>
									<div class="col-sm-12">
										<div class="table-responsive" id="form-pegawai-eksternal" style="width: 100%;">
											<table class="table table-bordered table-sm">
												<tr>
													<td align="center">Nama</td>
													<td align="center">Posisi/Jabatan</td>
													<td width="1%">Aksi</td>
												</tr>
												<?php
												if ($ttd_pegawai_eksternal)
												{
													foreach ($ttd_pegawai_eksternal as $row_eksternal)
													{
														?>
														<tr>
															<td><input type="hidden" name="internal_tlhp_ba_ttd_id[]" value="<?=$row_eksternal->id?>"><input type="hidden" name="tipe[]" value="<?=$row_eksternal->tipe?>"><input type="hidden" name="pegawai_id[]" value="<?=$row_eksternal->pegawai_id?>"><input type="hidden" name="pegawai_kategori[]" class="form-control form-control-sm" value="EKSTERNAL"><input type="text" name="pegawai_nama[]" value="<?=$row_eksternal->pegawai_nama?>" class="form-control form-control-sm binput2" placeholder="Nama" required></td>
															<td><input type="text" name="pegawai_jabatan[]" value="<?=$row_eksternal->pegawai_jabatan?>" class="form-control form-control-sm" placeholder="Posisi/Jabatan" required></td>
															<td align="center"><?php if ($akses_ttd_pegawai_eksternal) { ?><a class="btn btn-sm btn-danger action-eksternal-delete" href="#"><i class="fa fa-times"></i></a><?php } ?></td>
														</tr>
														<?php
													}
												}
												else
												{
													?>
													<tr>
														<td><input type="hidden" name="internal_tlhp_ba_ttd_id[]" value=""><input type="hidden" name="tipe[]" value="TTD"><input type="hidden" name="pegawai_id[]" value="0"><input type="hidden" name="pegawai_kategori[]" class="form-control form-control-sm" value="EKSTERNAL"><input type="text" name="pegawai_nama[]" value="" class="form-control form-control-sm binput2" placeholder="Nama" required></td>
														<td><input type="text" name="pegawai_jabatan[]" value="" class="form-control form-control-sm" placeholder="Posisi/Jabatan" required></td>
														<td align="center"><a class="btn btn-sm btn-danger action-eksternal-delete" href="#"><i class="fa fa-times"></i></a></td>
													</tr>
													<?php
												}
												?>
											</table>
										</div>
									</div>
								</div>

								<div class="row">
									<label class="col-sm-9 col-form-label mb-2">Paraf Berita Acara Eksternal</label>
									<div class="col-sm-3 mb-2">
										<button class="btn btn-default btn-sm btn-block action-paraf-eksternal-add" type="button"><i class="fa fa-plus"></i> Tambah</button>
									</div>
									<div class="col-sm-12">
										<div class="table-responsive" id="form-pegawai-paraf-eksternal" style="width: 100%;">
											<table class="table table-bordered table-sm">
												<tr>
													<td align="center">Nama</td>
													<td align="center">Posisi/Jabatan</td>
													<td width="1%">Aksi</td>
												</tr>
												<?php
												if ($paraf_pegawai_eksternal)
												{
													foreach ($paraf_pegawai_eksternal as $row_eksternal)
													{
														?>
														<tr>
															<td><input type="hidden" name="internal_tlhp_ba_ttd_id[]" value="<?=$row_eksternal->id?>"><input type="hidden" name="tipe[]" value="<?=$row_eksternal->tipe?>"><input type="hidden" name="pegawai_id[]" value="<?=$row_eksternal->pegawai_id?>"><input type="hidden" name="pegawai_kategori[]" class="form-control form-control-sm" value="EKSTERNAL"><input type="text" name="pegawai_nama[]" value="<?=$row_eksternal->pegawai_nama?>" class="form-control form-control-sm binput4" placeholder="Nama" required></td>
															<td><input type="text" name="pegawai_jabatan[]" value="<?=$row_eksternal->pegawai_jabatan?>" class="form-control form-control-sm" placeholder="Posisi/Jabatan" required></td>
															<td align="center"><?php if ($akses_paraf_pegawai_eksternal) { ?><a class="btn btn-sm btn-danger action-paraf-eksternal-delete" href="#"><i class="fa fa-times"></i></a><?php } ?></td>
														</tr>
														<?php
													}
												}
												?>
											</table>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group row">
							<div class="col-sm-6">
								<button type="button" id="back" class="btn btn-sm btn-default" style="width: 100%;"><i class="fa fa-arrow-left"></i> Kembali</button>
							</div>
							<div class="col-sm-6">
								<input type="hidden" class="form-control" name="id" value="<?=$detail->id?>">
								<?php
								if ($detail->id)
								{
									?>
									<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-sm btn-info" name="submit" value="submit" style="width: 100%;"><i class="fa fa-pencil"></i> Ubah</button>
									<?php
								}
								else
								{
									?>
									<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-sm btn-info" name="submit" value="submit" style="width: 100%;"><i class="fa fa-check"></i> Simpan</button>
									<?php
								}
								?>
							</div>
						</div>
					</div>
					<?php echo form_close()?>
				</div>
			</div>
		</div>
	</div>
</section>
<script type="text/javascript">
	function get_data_pegawai(pegawai_id, id)
	{
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('/audit/manajemen/get_data_pegawai') ?>",
			dataType: "json",
			data: {
				auditor_id: pegawai_id,
			},
			success: function(data) {
				if (data.status == 'success')
				{
					$("#pegawai-nama-"+id).val(data.result['nama_peserta']);
				}
			}
		});
	}

	function get_tindaklanjut_ba(satker_id, tanggal_awal, tanggal_akhir)
	{
		$.ajax({
			url: '<?php echo site_url();?>tlhp/internal/lhp_ba_add_tl/'+btoa(satker_id)+'/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir),
			dataType: 'html',
			beforeSend: function() {
				$("#loading-tl").show();
				$("#loading-btn").show();
			},
			success: function (result) {
				setTimeout(function(){
					$('#space-tl').html(result);
					$("#loading-tl").hide();
					$("#loading-btn").hide();
				}, 1500);
			}
		});
	}

	function get_tindaklanjut_ba_list(internal_tlhp_ba_id)
	{
		$.ajax({
			url: '<?php echo site_url();?>tlhp/internal/lhp_ba_list/'+btoa(internal_tlhp_ba_id),
			dataType: 'html',
			beforeSend: function() {
				$("#loading-ba").show();
			},
			success: function (result) {
				setTimeout(function(){
					$('#space-ba').html(result);
					$("#loading-ba").hide();
				}, 500);
			}
		});
	}

	$(document).ready(function () {
		<?php
		if ($detail_ba)
		{
			?>
			get_tindaklanjut_ba_list('<?=$id?>');
			<?php
		}
		?>

		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.select2').select2();
		$('.binput1').select2();
		$('.binput3').select2();

		$('#tanggal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>tlhp/internal/lhp_ba");
		});

		$('body').on('click', '.action-search-tl', function(e) {
			e.preventDefault();
			var satker_id			 = $("#satker_id").val();
			var tanggal_awal   = $(".tanggal_awal").val();
			var tanggal_akhir  = $(".tanggal_akhir").val();

			if (satker_id == '')
			{
				alert('Satuan kerja harus diisi.');
			}
			else if (tanggal_awal == '')
			{
				alert('Periode tanggal harus diisi.');
			}
			else if (tanggal_akhir == '')
			{
				alert('Periode tanggal harus diisi.');
			}
			else
			{
				get_tindaklanjut_ba(satker_id, tanggal_awal, tanggal_akhir);
			}
		});

		$(".get-nama").change(function() {
			var id = $(this).attr('id');
			var pegawai_id = $(this).val();
			get_data_pegawai(pegawai_id, id);
		});

		$('body').on('click', '.action-add', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random()*500)+1;
			$('#form-pegawai table').append("<tr><td><?=str_replace(array("\r", "\n"),'',form_dropdown('pegawai_id[]',$list_pegawai,'','', "class='form-control form-control-sm binput1' style='width:100%;' required"))?></td><td><input type='text' name='pegawai_jabatan[]' value='' class='form-control form-control-sm' placeholder='Posisi/Jabatan' required></td><td align='center'><input type='hidden' name='internal_tlhp_ba_ttd_id[]' value=''><input type='hidden' name='tipe[]' value='TTD'><input type='hidden' name='pegawai_nama[]' id='pegawai-nama-"+bcount+"' value=''><input type='hidden' name='pegawai_kategori[]' class='form-control form-control-sm' value='INTERNAL'><a class='btn btn-sm btn-danger action-delete' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#form-pegawai table tr:last').find('.binput1').attr('id','binput1-'+bcount);
			$("#binput1-"+bcount).select2();
			$("#binput1-"+bcount).change(function() {
				var pegawai_id = $(this).val();
				get_data_pegawai(pegawai_id, bcount);
			});
		});

		$('body').on('click', '.action-paraf-add', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random()*500)+1;
			$('#form-pegawai-paraf table').append("<tr><td><?=str_replace(array("\r", "\n"),'',form_dropdown('pegawai_id[]',$list_pegawai,'','', "class='form-control form-control-sm binput3' style='width:100%;' required"))?></td><td><input type='text' name='pegawai_jabatan[]' value='' class='form-control form-control-sm' placeholder='Posisi/Jabatan' required></td><td align='center'><input type='hidden' name='internal_tlhp_ba_ttd_id[]' value=''><input type='hidden' name='tipe[]' value='PARAF'><input type='hidden' name='pegawai_nama[]' id='pegawai-nama-"+bcount+"' value=''><input type='hidden' name='pegawai_kategori[]' class='form-control form-control-sm' value='INTERNAL'><a class='btn btn-sm btn-danger action-paraf-delete' href='#'><i class='fa fa-times'></i></a></td></tr>");
			$('#form-pegawai-paraf table tr:last').find('.binput3').attr('id','binput3-'+bcount);
			$("#binput3-"+bcount).select2();
			$("#binput3-"+bcount).change(function() {
				var pegawai_id = $(this).val();
				get_data_pegawai(pegawai_id, bcount);
			});
		});

		$('body').on('click', '.action-eksternal-add', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random()*500)+1;
			$('#form-pegawai-eksternal table').append("<tr><td><input type='hidden' name='internal_tlhp_ba_ttd_id[]' value=''><input type='hidden' name='tipe[]' value='TTD'><input type='hidden' name='pegawai_id[]' value='0'><input type='hidden' name='pegawai_kategori[]' class='form-control form-control-sm' value='EKSTERNAL'><input type='text' name='pegawai_nama[]' value='' class='form-control form-control-sm binput2' placeholder='Nama' required></td><td><input type='text' name='pegawai_jabatan[]' value='' class='form-control form-control-sm' placeholder='Posisi/Jabatan' required></td><td align='center'><a class='btn btn-sm btn-danger action-eksternal-delete' href='#'><i class='fa fa-times'></i></a></td></tr>");
		});

		$('body').on('click', '.action-paraf-eksternal-add', function(e) {
			e.preventDefault();
			var bcount = Math.floor(Math.random()*500)+1;
			$('#form-pegawai-paraf-eksternal table').append("<tr><td><input type='hidden' name='internal_tlhp_ba_ttd_id[]' value=''><input type='hidden' name='tipe[]' value='PARAF'><input type='hidden' name='pegawai_id[]' value='0'><input type='hidden' name='pegawai_kategori[]' class='form-control form-control-sm' value='EKSTERNAL'><input type='text' name='pegawai_nama[]' value='' class='form-control form-control-sm binput4' placeholder='Nama' required></td><td><input type='text' name='pegawai_jabatan[]' value='' class='form-control form-control-sm' placeholder='Posisi/Jabatan' required></td><td align='center'><a class='btn btn-sm btn-danger action-paraf-eksternal-delete' href='#'><i class='fa fa-times'></i></a></td></tr>");
		});

		$("#form-pegawai").delegate("a.action-delete", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-pegawai table tr').length>1){
				if ( trdel.find('.binput1').val()) {
					var setuju = confirm('Anda Yakin Menghapus Data?');
					if(setuju==true)
					{
						trdel.closest("tr").remove();
					}
				}
				else
				{
					trdel.closest("tr").remove();
				}
			}
		});

		$("#form-pegawai-paraf").delegate("a.action-paraf-delete", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-pegawai-paraf table tr').length>1){
				if ( trdel.find('.binput3').val()) {
					var setuju = confirm('Anda Yakin Menghapus Data?');
					if(setuju==true)
					{
						trdel.closest("tr").remove();
					}
				}
				else
				{
					trdel.closest("tr").remove();
				}
			}
		});

		$("#form-pegawai-eksternal").delegate("a.action-eksternal-delete", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-pegawai-eksternal table tr').length>1){
				if ( trdel.find('.binput2').val()) {
					var setuju = confirm('Anda Yakin Menghapus Data?');
					if(setuju==true)
					{
						trdel.closest("tr").remove();
					}
				}
				else
				{
					trdel.closest("tr").remove();
				}
			}
		});

		$("#form-pegawai-paraf-eksternal").delegate("a.action-paraf-eksternal-delete", "click", function(e) {
			e.preventDefault();
			var trdel = $(this).closest("tr");
			if ($('#form-pegawai-paraf-eksternal table tr').length>1){
				if ( trdel.find('.binput4').val()) {
					var setuju = confirm('Anda Yakin Menghapus Data?');
					if(setuju==true)
					{
						trdel.closest("tr").remove();
					}
				}
				else
				{
					trdel.closest("tr").remove();
				}
			}
		});
	});
</script>

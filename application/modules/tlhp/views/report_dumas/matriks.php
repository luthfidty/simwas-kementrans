<style type="text/css">
	.td-valign {
		vertical-align: middle !important;
	}
	.fs28 {
		font-size: 28px;
	}
</style>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-filter"></i> Filter <?=$toolbar_title?></h3>
					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="row">
							<div class="col-sm-3">
								<div class="form-group">
									<label>Tanggal Awal</label>
									<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
										<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control datetimepicker-input" data-target="#tanggal_awal"/>
										<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Tanggal Akhir</label>
									<div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
										<input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control datetimepicker-input" data-target="#tanggal_akhir"/>
										<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Jenis Aduan</label>
									<?=form_dropdown('jenis_aduan_id',$list_jenis,set_value('jenis_aduan_id',isset($default['jenis_aduan_id']) ? $default['jenis_aduan_id'] : $jenis_aduan_id),'', "id='jenis_aduan_id' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Kategori Aduan</label>
									<?=form_dropdown('kategori_aduan_id',$list_kategori,set_value('kategori_aduan_id',isset($default['kategori_aduan_id']) ? $default['kategori_aduan_id'] : $kategori_aduan_id),'', "id='tipe_id' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Posisi / Status Aduan</label>
									<?=form_dropdown('status_aduan',$list_status,set_value('status_aduan',isset($default['status_aduan']) ? $default['status_aduan'] : $status_aduan),'', "id='sub_tipe_id' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Unit Kerja</label>
									<?=form_dropdown('eselon_id',$list_eselon,set_value('eselon_id',isset($default['eselon_id']) ? $default['eselon_id'] : $eselon_id),'', "id='eselon_id' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Satuan Kerja</label>
									<?=form_dropdown('satker_id',$list_satker,set_value('satker_id',isset($default['satker_id']) ? $default['satker_id'] : $satker_id),'', "id='satker_id' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<label>&nbsp;</label>
								<button class="btn btn-default" type="submit" value="cari" name="cari" style="width: 100%;">Cari <i class="fa fa-search"></i></button>
							</div>
						</div>
						<?php echo form_close()?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<div class="card">
					<div class="card-body" style="overflow:auto;">
						<div class="row">
							<div class="col-sm-12">
								<b><i class="fa fa-file-text-o"></i> <?=$toolbar_title?></b>
								<a href="<?=site_url().'tlhp/report_dumas/matriks_add'?>" class="btn btn-sm btn-primary float-right">Tambah <i class="fa fa-plus ml-1"></i></a>
							</div>
							<div class="col-sm-12">
								<table class="table table-sm table-bordered ffRoboto fs14 mb-0" id="datatable">
									<thead>
										<tr align="center" valign="middle">
											<td class="td-valign fw800" width="1%">No</td>
											<td class="td-valign fw800">Satker</td>
											<td class="td-valign fw800">Waktu Penerimaan</td>
											<td class="td-valign fw800">Materi</td>
											<td class="td-valign fw800">Penyebab Aduan</td>
											<td class="td-valign fw800">Jenis Aduan</td>
											<td class="td-valign fw800">Kategori Aduan</td>
											<td class="td-valign fw800">Posisi / Status Aduan</td>
											<td class="td-valign fw800">Hasil Penanganan</td>
											<td class="td-valign fw800">Tanggapan Pengadu</td>
											<td class="td-valign fw800">Aksi</td>
										</tr>
									</thead>
									<tbody>
										<?php
										$no = 1;
										foreach ($result as $row) 
										{
											if ($row->status_aduan == 1) 
											{
												$status_aduan = 'Dalam Proses';
												$background_aduan  = '#fd7e14';
												$color_aduan  = 'white';
											}
											else if ($row->status_aduan == 2) 
											{
												$status_aduan = 'Selesai';
												$background_aduan  = '#28a745';
												$color_aduan  = 'white';
											}
											else
											{
												$status_aduan = 'Belum Ditindaklanjuti';
												$background_aduan  = '#808080';
												$color_aduan  = 'white';
											}
											?>
											<tr valign="middle">
												<td align="center" width="1%"><?=$no++?></td>
												<td><?=$row->satker?></td>
												<td><?=tanggal($row->tanggal_aduan)?></td>
												<td><?=$row->materi_aduan?></td>
												<td><?=$row->penyebab_aduan?></td>
												<td><?=$row->jenis_aduan?></td>
												<td><?=$row->kategori_aduan?></td>
												<td class="td-valign" align="center" style="background: <?=$background_aduan?>;color: <?=$color_aduan?>;"><b><?=$status_aduan?></b></td>
												<td><?=$row->hasil_penanganan?></td>
												<td><?=$row->tanggapan_pengadu?></td>
												<td><a href="<?=site_url().'tlhp/report_dumas/matriks_single_add/'.base64_encode($row->id)?>" class="btn btn-xs btn-warning" title="Ubah Aduan	"><i class="fa fa-pencil"></i></a><a href="<?=site_url().'tlhp/report_dumas/matriks_delete/'.base64_encode($row->id)?>" class="btn btn-xs btn-danger" title="Hapus Aduan" onclick="return confirm('Apakah anda yakin akan menghapus aduan ini?');"><i class="fa fa-trash"></i></a></td>
											</tr>
											<?php
										}
										?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		$('.select2').select2();	

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		oTable = $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"pageLength": 100,
			"buttons": [
			'colvis',
			'copyHtml5',
			'csvHtml5',
			'excelHtml5',
			// 'pdfHtml5',
			// 'print'
			],
		});

		$('#eselon_id').on('change', function() {
			var esselon_id = $(this).val();
			var html = '<option value="ALL">Pilih Semua</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('/tlhp/eksternal/get_satker')?>",
				dataType: "json",
				data: {esselon_id: esselon_id},
				success: function(json){		
					$.each(json, function(i, value) {
						html +='<option value="'+value.id+'">'+value.nama+'</option>';
					});
					$('#satker_id').html(html);
				},
			});
		});
	});
</script>
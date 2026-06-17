<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-filter"></i> Filter</h3>
					</div>
					<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
					<div class="card-body">
						<div class="row">
							<div class="col-sm-2">
								<div class="form-group row mb-0">
									<label class="col-sm-12 fs14 mb-0">Kondisi Aset</label>
									<div class="col-sm-12">
										<?= str_replace(array("\r", "\n"), '', form_dropdown('kondisi', $list_kondisi, $kondisi, '', "class='form-control form-control-sm select2' style='width:100%;'")) ?>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group row mb-0">
									<label class="col-sm-12 fs14 mb-0">Kelompok Aset</label>
									<div class="col-sm-12">
										<?= str_replace(array("\r", "\n"), '', form_dropdown('kelompok', $list_kelompok, $kelompok, '', "class='form-control form-control-sm select2' style='width:100%;'")) ?>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group row mb-0">
									<label class="col-sm-12 fs14 mb-0">Merek Aset</label>
									<div class="col-sm-12">
										<?= str_replace(array("\r", "\n"), '', form_dropdown('merek', $list_merek, $merek, '', "class='form-control form-control-sm select2' style='width:100%;'")) ?>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group row mb-0">
									<label class="col-sm-12 fs14 mb-0">Status Aset</label>
									<div class="col-sm-12">
										<?= str_replace(array("\r", "\n"), '', form_dropdown('active', $list_active, $active, '', "class='form-control form-control-sm select2' style='width:100%;'")) ?>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group row mb-0">
									<label class="col-sm-12 fs14 mb-0">Status Peminjaman</label>
									<div class="col-sm-12">
										<?= str_replace(array("\r", "\n"), '', form_dropdown('status_pinjam', $list_status_pinjam, $status_pinjam, '', "class='form-control form-control-sm select2' style='width:100%;'")) ?>
									</div>
								</div>
							</div>
						</div>
						<div class="row mt-2">
							<div class="col-sm-6">
								<div class="form-check mb-1">
									<input class="form-check-input" type="checkbox" id="filter_tanggal" name="filter_tanggal" value="1" <?= isset($filter_tanggal) && (int)$filter_tanggal === 1 ? 'checked' : '' ?>>
									<label class="form-check-label fs14 mb-0" for="filter_tanggal">Filter Periode Tanggal Perolehan</label>
								</div>
								<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
									<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control form-control-sm datetimepicker-input tanggal_awal" data-target="#tanggal_awal" <?= isset($filter_tanggal) && (int)$filter_tanggal === 1 ? '' : 'disabled' ?>/>
									<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
							<div class="col-sm-6">
								<div class="form-check mb-1">
									<label class="form-check-label fs14 mb-0">&nbsp;</label>
								</div>
								<div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
									<input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control form-control-sm datetimepicker-input tanggal_akhir" data-target="#tanggal_akhir" <?= isset($filter_tanggal) && (int)$filter_tanggal === 1 ? '' : 'disabled' ?>/>
									<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
										<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="card-footer">
						<button type="submit" class="btn btn-default btn-block btn-sm" name="cari" value="cari">Cari</button>
					</div>
					<?php echo form_close()?>
				</div>
			</div>
			<div class="col-sm-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title mt-1 fs16"><i class="fa fa-gear"></i> <?=$toolbar_title?></h3>
						<div class="card-tools">
							<button type="button" class="btn btn-success btn-sm action-manage" title="Tambah Data Angkutan"><i class="fa fa-plus"></i> Tambah Baru</button>
						</div>
					</div>
					<div class="card-body">
						<table id="datatable" class="table table-bordered table-sm fs14">
							<thead>
								<tr>
									<th align="center" width="1%">No</th>
									<th>Kode</th>
									<th>NUP</th>
									<th>Tim Kerja</th>
									<th>Nama</th>
									<th>Merek</th>
									<th>Tahun</th>
									<th>Warna</th>
									<th>Bahan Bakar</th>
									<th>No Polisi</th>
									<th>No Rangka</th>
									<th>No Mesin</th>
									<th>No SPK</th>
									<th>Kondisi</th>
									<th>Aktif</th>
									<th>Aksi</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1;
								foreach ($result as $row)
								{
									if ($row->kondisi == 'Baik')
									{
										$label_kondisi = '<span class="badge badge-success">'.$row->kondisi.'</span>';
									}
									else if ($row->kondisi == 'Rusak Ringan')
									{
										$label_kondisi = '<span class="badge badge-warning">'.$row->kondisi.'</span>';
									}
									else if ($row->kondisi == 'Rusak Berat')
									{
										$label_kondisi = '<span class="badge badge-danger">'.$row->kondisi.'</span>';
									}
									else
									{
										$label_kondisi = '-';
									}
									?>
									<tr>
										<td align="center"><?=$no++?>.</td>
										<td><?=$row->kode_barang?></td>
										<td><?=$row->nup?></td>
										<td><?php if ($row->timker == '') { echo '-'; } else { echo $row->timker; } ?></td>
										<td><?=$row->nama_barang?></td>
										<td><?=$row->merk?><?php if ($row->type != '') { echo $row->type; } ?></td>
										<td><?php if ($row->tahun == '') { echo '-'; } else { echo $row->tahun; } ?></td>
										<td><?php if ($row->bahan_bakar == '') { echo '-'; } else { echo $row->bahan_bakar; } ?></td>
										<td><?php if ($row->warna == '') { echo '-'; } else { echo $row->warna; } ?></td>
										<td><?php if ($row->no_polisi == '') { echo '-'; } else { echo $row->no_polisi; } ?></td>
										<td><?php if ($row->no_rangka == '') { echo '-'; } else { echo $row->no_rangka; } ?></td>
										<td><?php if ($row->no_mesin == '') { echo '-'; } else { echo $row->no_mesin; } ?></td>
										<td><?php if ($row->no_spk == '') { echo '-'; } else { echo $row->no_spk; } ?></td>
										<td align="center"><?=$label_kondisi?></td>
										<td align="center">
											<div class="custom-control custom-switch">
												<input type="checkbox" class="custom-control-input" id="switch-<?=$row->id?>" onclick="activeChecked('switch-<?=$row->id?>')" <?php if ($row->active == 1) { echo 'checked'; } ?>>
												<label class="custom-control-label" for="switch-<?=$row->id?>">&nbsp;</label>
											</div>
										</td>
										<td align="center" width="10%">
											<?php
											if ($row->non_bmn == 1) {
												?>
												<button type="button" class="btn btn-default btn-xs action-manage" id="<?=$row->id?>" title="Manage Aset"><i class="fa fa-pencil"></i></button>
												<button type="button" class="btn btn-default btn-xs action-dokumen" id="<?=$row->id?>" title="Manage Dokumen"><i class="fa fa-file-pdf"></i></button>
												<?php
											}
											?>
											<button type="button" class="btn btn-default btn-xs action-foto" id="<?=$row->id?>" title="Manage Gambar"><i class="fa fa-camera"></i></button>
											<button type="button" class="btn btn-default btn-xs action-deskripsi" id="<?=$row->id?>:<?=$row->kategori?>" title="Manage Deskripsi"><i class="fa fa-list"></i></button>
											<button type="button" class="btn btn-default btn-xs action-detail" id="<?=$row->id?>:<?=$row->kategori?>" title="Detail"><i class="fa fa-search"></i></button>
											<a href="<?= site_url('ebmn/master/aset_alat_angkutan_delete/' . base64_encode($row->id)) ?>" 
												class="btn btn-danger btn-xs" 
												title="Hapus Data" 
												onclick="return confirm('Yakin ingin menghapus data ini?')">
													<i class="fa fa-trash"></i>
											</a>
										</td>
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
</section>
<div id="activator"></div>
<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<script type="text/javascript">
	function activeChecked(id) {
		var exId     = id.split('-');
		var checkBox = document.getElementById(id);
		if (checkBox.checked == true){
			setActive(exId[1], 1);
		} else {
			setActive(exId[1], 0);
		}
	}

	function setActive(id, active) {
		var Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$.ajax({
			url: '<?php echo site_url(); ?>ebmn/master/aset_alat_angkutan_active/'+btoa(id)+'/'+btoa(active),
			dataType: 'json',
			success: function (data) {
				if (data.status == 'success') 
				{
					Toast.fire({
						icon: data.status,
						title: data.msg
					});
				}
			}
		});
	}

	$(document).ready(function () {
		$("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"pageLength": 25,
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
				'colvis',
				'copyHtml5',
				'csvHtml5',
				'excelHtml5',
				'print'
				],
		});

		$('.select2').select2();

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#filter_tanggal').on('change', function() {
			if ($(this).is(':checked')) {
				$('#tanggal_awal').find('input').prop('disabled', false);
				$('#tanggal_akhir').find('input').prop('disabled', false);
			} else {
				$('#tanggal_awal').find('input').prop('disabled', true);
				$('#tanggal_akhir').find('input').prop('disabled', true);
			}
		});
		// Trigger on load
		if (!$('#filter_tanggal').is(':checked')) {
			$('#tanggal_awal').find('input').prop('disabled', true);
			$('#tanggal_akhir').find('input').prop('disabled', true);
		}

		$('body').on('click', '.action-dokumen', function() {
			var id = $(this).attr("id");
			$.ajax({
				url: '<?php echo site_url(); ?>ebmn/master/aset_dokumen/<?=base64_encode(3)?>/'+btoa(id),
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({ css: { 
						border: 'none', 
						backgroundColor: '#000', 
						'-webkit-border-radius': '10px', 
						'-moz-border-radius': '10px', 
						opacity: .5, 
						color: '#fff'
					} }); 
				},
				success: function (data) {
					setTimeout(function(){ 
						$.unblockUI();
						$('#activator').html(data);
					}, 500);
				}
			});
		});

		$('body').on('click', '.action-foto', function() {
			var id = $(this).attr("id");
			window.open("<?php echo site_url();?>ebmn/master/aset_image/<?=base64_encode(3)?>/"+btoa(id), "_blank");
		});

		$('body').on('click', '.action-detail', function() {
			var exId = $(this).attr("id").split(":");
			$.ajax({
				url: '<?php echo site_url(); ?>ebmn/transaksi/peminjaman_content_detail/'+btoa(exId[0])+'/'+btoa(exId[1]),
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({ css: { 
						border: 'none', 
						backgroundColor: '#000', 
						'-webkit-border-radius': '10px', 
						'-moz-border-radius': '10px', 
						opacity: .5, 
						color: '#fff'
					} }); 
				},
				success: function (data) {
					setTimeout(function(){ 
						$.unblockUI();
						$('#activator').html(data);
					}, 500);
				}
			});
		});

		$('body').on('click', '.action-deskripsi', function() {
			var exId = $(this).attr("id").split(":");
			$.ajax({
				url: '<?php echo site_url(); ?>ebmn/master/aset_deskripsi/'+btoa(exId[0])+'/'+btoa(exId[1]),
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({ css: { 
						border: 'none', 
						backgroundColor: '#000', 
						'-webkit-border-radius': '10px', 
						'-moz-border-radius': '10px', 
						opacity: .5, 
						color: '#fff'
					} }); 
				},
				success: function (data) {
					setTimeout(function(){ 
						$.unblockUI();
						$('#activator').html(data);
					}, 500);
				}
			});
		});

		$('body').on('click', '.action-manage', function() {
			var id = $(this).attr("id");
			$.ajax({
				url: '<?php echo site_url(); ?>ebmn/master/aset_alat_angkutan_manage/'+btoa(id),
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({ css: { 
						border: 'none', 
						backgroundColor: '#000', 
						'-webkit-border-radius': '10px', 
						'-moz-border-radius': '10px', 
						opacity: .5, 
						color: '#fff'
					} }); 
				},
				success: function (data) {
					setTimeout(function(){ 
						$.unblockUI();
						$('#activator').html(data);
					}, 500);
				}
			});
		});
	});
</script>

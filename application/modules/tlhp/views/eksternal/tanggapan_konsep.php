<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<style type="text/css">
	.dt-buttons {
		width: 100%;
		margin-bottom: 10px;
	}

	.dt-buttons.btn-group {
		width: auto !important;
		float: left;
		margin-right: 2%;
	}

	.dataTables_filter {
		float: left;
		margin-top: 4px;
		margin-right: 2%;
		text-align: left;
	}

	.dataTables_info {
		float: right;
	}

	.dataTables_length {
		float: right;
		margin-top: 4px;
		margin-left: 2%;
	}

	.dropdown-menu>.active>a,
	.dropdown-menu>.active>a:focus,
	.dropdown-menu>.active>a:hover {
		color: #fff;
		text-decoration: none;
		background-color: #dc3a4a;
		outline: 0;
	}

	.dropdown-menu>li>a {
		display: block;
		padding: 3px 20px;
		clear: both;
		font-weight: 400;
		line-height: 1.42857143;
		color: #333;
		white-space: nowrap;
	}

	.table>tbody>tr.active>td,
	.table>tbody>tr.active>th,
	.table>tbody>tr>td.active,
	.table>tbody>tr>th.active,
	.table>tfoot>tr.active>td,
	.table>tfoot>tr.active>th,
	.table>tfoot>tr>td.active,
	.table>tfoot>tr>th.active,
	.table>thead>tr.active>td,
	.table>thead>tr.active>th,
	.table>thead>tr>td.active,
	.table>thead>tr>th.active {
		background-color: #00152c;
		color: white;
	}
</style>
<?php
if ($this->session->userdata('role_id') == 1) {
?>
	<div id="floatmenu" class="label label-inverse">
		<button type="button" class="btn btn-block bg-gradient-navy action-tambah" title="Tambah Tanggapan"><i class="fa fa-plus"></i></button>
		<button type="button" class="btn btn-block bg-gradient-navy action-ubah" title="Ubah Tanggapan"><i class="fa fa-pencil"></i></button>
		<button type="button" class="btn btn-block bg-gradient-navy action-detail" title="Detail Tanggapan"><i class="fa fa-search"></i></button>
		<button type="button" class="btn btn-block bg-gradient-red action-hapus" title="Hapus Tanggapan"><i class="fa fa-trash"></i></button>
	</div>
<?php
} else {
?>
	<div id="floatmenu" class="label label-inverse">
		<button type="button" class="btn btn-block bg-gradient-navy action-detail" title="Detail Tanggapan"><i class="fa fa-search"></i></button>
	</div>
<?php
}
?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-8">
				<div class="card card-widget collapsed-card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-bookmark"></i> Detail Konsep Temuan</h3>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i>
							</button>
							<button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>
							</button>
						</div>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-sm-12">
								<table class="table table-striped table-bordered table-sm fs14 ffRoboto">
									<tr>
										<th width="25%">Tahun</th>
										<td width="1%">:</td>
										<td><?= $detail->tahun_audit ?></td>
									</tr>
									<tr>
										<th width="25%">Nomor ST</th>
										<td width="1%">:</td>
										<td><?= $detail->nomor_st ?></td>
									</tr>
									<tr>
										<th width="25%">Judul</th>
										<td width="1%">:</td>
										<td><?= $detail->judul_lhp ?></td>
									</tr>
									<tr>
										<th width="25%">Judul Temuan</th>
										<td width="1%">:</td>
										<td><?= $detail->judul_temuan ?></td>
									</tr>
									<tr>
										<th width="25%">Nilai Temuan</th>
										<td width="1%">:</td>
										<td><?= rupiah($detail->nilai_temuan) ?></td>
									</tr>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- <div class="col-4">
				<div class="card card-widget collapsed-card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-filter"></i> Filter <?= $toolbar_title ?></h3>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i>
							</button>
							<button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>
							</button>
						</div>
					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="row">
							<div class="col-sm-12">
								<div class="form-group">
									<label>Eselon I</label>
									<?= form_dropdown('eselon', $list_eselon, set_value('eselon', isset($default['eselon']) ? $default['eselon'] : $eselon), '', "id='eselon' class='form-control select2' style='width: 100%;'") ?>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="form-group">
									<label>Satuan Kerja Obrik</label>
									<?= form_dropdown('satker', $list_satker, set_value('satker', isset($default['satker']) ? $default['satker'] : $satker), '', "id='satker' class='form-control select2' style='width: 100%;'") ?>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="form-group">
									<label>Status Rekomendasi</label>
									<?= form_dropdown('status', $list_status, set_value('status', isset($default['status']) ? $default['status'] : $status), '', "id='status' class='form-control select2' style='width: 100%;'") ?>
								</div>
							</div>
							<div class="col-sm-12">
								<label>&nbsp;</label>
								<button class="btn btn-default" type="submit" value="cari" name="cari" style="width: 100%;">Cari <i class="fa fa-search"></i></button>
							</div>
						</div>
						<?php echo form_close() ?>
					</div>
				</div>
			</div> -->
		</div>
	</div>
</section>

<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-list-alt"></i> <?= $toolbar_title ?></h3>
					</div>
					<!-- /.card-header -->
					<div class="card-body">
						<table id="datatable" class="table table-bordered table-sm fs14 ffRoboto">
							<thead>
								<tr class="tb-header-bg">
									<td align="center" width="1%">ID</td>
									<td>Judul Temuan</td>
									<td>Satker Eselon I</td>
									<td>Satker Obrik </td>
									<td>Tanggal</td>
									<td>Penanggung Jawab</td>
									<td>Tanggapan</td>
									<td>Nilai Tanggapan</td>
								</tr>
							</thead>
							<tbody>
								<?php
								foreach ($result as $row) {
								?>
									<tr>
										<td align="center"><?= $row->id ?></td>
										<td><?= $row->judul ?></td>
										<td width="5%"><?= $row->eselon ?></td>
										<td width="20%"><?= $row->satker ?></td>
										<td><?= tanggal($row->tanggal) ?></td>
										<td><?= $row->penanggung_jawab ?></td>
										<td><?= $row->tanggapan ?></td>
										<td align="right"><?= rupiah2($row->nilai) ?></td>
									</tr>
								<?php
								}
								?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
			<div class="col-12">
				<button type="button" id="back" class="btn btn-default mb-3" style="width: 100%;"><i class="fa fa-arrow-left"></i> Kembali</button>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	var oTable;
	$(document).ready(function() {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.select2').select2();

		$('.swalDefaultSuccess').click(function() {
			Toast.fire({
				icon: 'success',
				title: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
			})
		});

		oTable = $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"paging": false,
			"buttons": [
				'colvis',
				'copyHtml5',
				// 'csvHtml5',
				// 'excelHtml5',
				// 'pdfHtml5',
				// 'print'
			],
		});

		$("#datatable tbody").delegate("tr", "click", function() {
			if ($(this).hasClass('active')) {
				$(this).removeClass('active');
			} else {
				oTable.$('tr.active').removeClass('active');
				$(this).addClass('active');
			}
		});

		function fnGetSelected(oTableconfirmLocal) {
			return oTableconfirmLocal.$('tr.active');
		}

		$('.action-tambah').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?= site_url() ?>tlhp/eksternal/tanggapan_konsep_add/<?= base64_encode($detail->eksternal_konsep_id) ?>/<?= base64_encode($detail->id) ?>',
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({
						css: {
							border: 'none',
							backgroundColor: '#000',
							'-webkit-border-radius': '10px',
							'-moz-border-radius': '10px',
							opacity: .5,
							color: '#fff'
						}
					});
				},
				success: function(data) {
					setTimeout(function() {
						$.unblockUI();
						$('#activator').html(data);
					}, 500);
				}
			});
		});

		$('.action-ubah').bind('click', function(e) {
			e.preventDefault();
			var anSelected = fnGetSelected(oTable);
			if (anSelected.length !== 0) {
				var data = oTable.fnGetData(anSelected[0]);
				$.ajax({
					url: '<?= site_url() ?>tlhp/eksternal/tanggapan_konsep_add/<?= base64_encode($detail->eksternal_konsep_id) ?>/<?= base64_encode($detail->id) ?>/' + btoa(data[0]),
					dataType: 'html',
					beforeSend: function() {
						$.blockUI({
							css: {
								border: 'none',
								backgroundColor: '#000',
								'-webkit-border-radius': '10px',
								'-moz-border-radius': '10px',
								opacity: .5,
								color: '#fff'
							}
						});
					},
					success: function(data) {
						setTimeout(function() {
							$.unblockUI();
							$('#activator').html(data);
						}, 500);
					}
				});
			} else {
				alert("Pilih Baris Terlebih Dahulu");
			}
		});

		$('.action-detail').bind('click', function(e) {
			e.preventDefault();
			var anSelected = fnGetSelected(oTable);
			if (anSelected.length !== 0) {
				var data = oTable.fnGetData(anSelected[0]);
				document.location.href = "<?= site_url() ?>tlhp/eksternal/tanggapan_konsep_detail/<?= base64_encode($detail->eksternal_konsep_id) ?>/<?= base64_encode($detail->id) ?>/" + btoa(data[0]);
			} else {
				alert("Pilih Baris Terlebih Dahulu");
			}
		});

		$('.action-hapus').bind('click', function(e) {
			e.preventDefault();
			var anSelected = fnGetSelected(oTable);
			if (anSelected.length !== 0) {
				var data = oTable.fnGetData(anSelected[0]);
				var setuju = confirm('Apakah anda yakin akan menghapus tanggapan ini?');
				if (setuju == true) {
					document.location.href = "<?= site_url() ?>tlhp/eksternal/tanggapan_konsep_delete/<?= base64_encode($detail->eksternal_konsep_id) ?>/<?= base64_encode($detail->id) ?>/" + btoa(data[0]);
				}
			} else {
				alert("Pilih Baris Terlebih Dahulu");
			}
		});

		$('#eselon').on('change', function() {
			var esselon_id = $(this).val();
			var html = '<option value="ALL">Pilih Semua</option>';
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/tlhp/eksternal/get_satker') ?>",
				dataType: "json",
				data: {
					esselon_id: esselon_id
				},
				success: function(json) {
					$.each(json, function(i, value) {
						html += '<option value="' + value.id + '">' + value.nama + '</option>';
					});
					$('#satker').html(html);
				},
			});
		});

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.href = "<?php echo site_url(); ?>tlhp/eksternal/temuan_konsep/<?= base64_encode($detail->eksternal_konsep_id) ?>/<?= base64_encode($detail->id) ?>";
		});
	});
</script>
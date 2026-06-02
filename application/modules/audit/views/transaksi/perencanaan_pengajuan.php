<style type="text/css">
	.dt-buttons {
		width: 100%;
		margin-bottom: 10px;
	}
	.dt-buttons.btn-group{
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
	.dataTables_length{
		float: right;
		margin-top: 4px;
		margin-left: 2%;
	}
	.dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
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
</style>
<?php
$list_tahun = array(
	'ALL' => 'Pilih Semua',
	date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
);
?>
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<?php
			if ($result_pengajuan) 
			{
				?>
				<div class="col-12">
					<div class="card">
						<div class="card-header">
							<h3 class="card-title"><i class="fa fa-list-alt"></i> History Pengajuan Usulan PKPT / PKPP TA <?=$tahun?> <b><?=$unit_kerja->nama?></b></h3>
						</div>
						<div class="card-body">
							<div class="row">
								<div class="col-lg-12">
									<table class="table table-striped table-sm" id="datatable" style="font-size: 14px;">
										<thead>
											<tr class="tb-header-bg">
												<th>No</th>
												<th>Tahun</th>
												<th>Kode Pengajuan</th>
												<th>Tanggal Pengajuan</th>
												<th>Unit Kerja</th>
												<th>Keterangan</th>
												<th>Jumlah Usulan</th>
												<th>Jumlah Anggaran</th>
												<th>Status</th>
												<th>Aksi</th>
											</tr>
										</thead>
										<tbody>
											<?php
											$no = 1;
											$t_usulan   = 0;
											$t_anggaran = 0;
											foreach ($result_pengajuan as $row) 
											{
												$this->db->select("SUM(anggaran_nominal) as total_anggaran, COUNT(id) as total_usulan", false);
												$this->db->from("z_audit_internal_plan");
												$this->db->where("deleted", 0);
												$this->db->where("kode_pengajuan", $row->kode);
												$this->db->where("revisi", 0);
												$perencanaan = $this->db->get()->row();

												$t_usulan   += $perencanaan->total_usulan * 1;
												$t_anggaran += $perencanaan->total_anggaran * 1;
												?>
												<tr>
													<td width="1%" align="center"><?=$no++?>.</td>
													<td><?=$row->tahun?></td>
													<td><?=$row->kode?></td>
													<td><?=tanggal($row->tanggal)?></td>
													<td><?=$row->unit_kerja?></td>
													<td><?=$row->keterangan?></td>
													<td align="center"><?=rupiah($perencanaan->total_usulan)?></td>
													<td align="right"><?=rupiah($perencanaan->total_anggaran)?></td>
													<td align="center">
														<?php
														if ($row->status == 0) 
														{
															echo "<span class='badge badge-secondary'>Belum Diajukan</span>";
														}
														else if ($row->status == 1) 
														{
															echo "<span class='badge badge-warning'>Sedang Diajukan</span>";
														}
														else if ($row->status == 2) 
														{
															echo "<span class='badge badge-success'>Telah Disetujui</span>";
														}
														else if ($row->status == 3) 
														{
															echo "<span class='badge badge-success'>Telah Ditolak</span>";
														}
														?>
													</td>
													<td align="center">
														<div class="btn-group">
															<button type="button" id="detail-<?=$row->id?>" class="btn btn-sm btn-warning" title="Detail Usulan"><i class="ion-android-search"></i></button>
														</div>
													</td>
												</tr>
												<script type="text/javascript">
													$(document).ready(function () {
														$('#detail-<?=$row->id?>').bind('click', function(e) {
															e.preventDefault();
															window.location.replace("<?php echo site_url();?>audit/transaksi/perencanaan_manage/<?=base64_encode($row->kode)?>");
														});	
													});
												</script>
												<?php
											}
											?>
										</tbody>
										<tfoot>
											<tr class="tb-header-bg">
												<td colspan="6" align="center">Total</td>
												<td align="center"><?=rupiah($t_usulan)?></td>
												<td align="right"><?=rupiah($t_anggaran)?></td>
												<td colspan="2">&nbsp;</td>
											</tr>
										</tfoot>
									</table>
								</div>
							</div>
						</div>
					</div>
				</div>
				<?php
			}
			?>

			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-forward"></i> <?=$toolbar_title?></h3>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-lg-6">
								<div class="form-group row">
									<label class="col-sm-4 col-form-label">Nomor Pengajuan</label>
									<div class="col-sm-4">
										<input type="text" class="form-control" name="kode" placeholder="Nomor Pengajuan" value="<?=$kode_pengajuan?>" readonly>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-sm-4 col-form-label">Yang Mengajukan</label>
									<div class="col-sm-6">
										<input type="text" class="form-control" value="<?=$auditor->nama?>" readonly>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-sm-4 col-form-label">Tanggal Pengajuan</label>
									<div class="col-sm-4">
										<div class="input-group date" id="tanggal" data-target-input="nearest">
											<input type="text" value="<?=date('Y-m-d')?>" name="tanggal" class="form-control datetimepicker-input" data-target="#tanggal" />
											<div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
												<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Keterangan</label>
									<div class="col-sm-9">
										<textarea type="text" rows="3" class="form-control" name="keterangan" placeholder="Keterangan"></textarea>
									</div>
								</div>
								<div class="form-group row">
									<label class="col-sm-3 col-form-label">Ajukan Semua</label>
									<div class="col-sm-4">
										<?php
										$list_pengajuan = array(
											'' => 'Tidak', 
											'ALL' => 'Ya', 
										);
										?>
										<?=form_dropdown('pengajuan[]',$list_pengajuan,set_value('pengajuan',isset($default['pengajuan']) ? $default['pengajuan'] : ''),'', "id='pengajuan' class='form-control' style='width: 100%;'")?>
									</div>
								</div>
							</div>
							<div class="col-lg-12">
								<div class="form-group row">
									<div class="col-lg-12">
										<div class="alert alert-info alert-dismissible">
											<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
											<h5><i class="icon fas fa-info"></i> Alert!</h5>
											Silahkan pilih daftar usulan dibawah ini yang akan diajukan kepada bagian Program dan Evaluasi
										</div>
									</div>
									<div class="col-lg-12">
										<table class="table table-striped table-sm" id="datatable3" style="font-size: 14px;">
											<thead>
												<tr class="tb-header-bg">
													<th>No</th>
													<th>Kategori</th>
													<th>Bidang</th>
													<th>Indikator PK</th>
													<th>Risiko Kejadian</th>
													<th>Tujuan</th>
													<th>Anggaran</th>
													<th>Status</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$no = 1;
												$t_anggaran = 0;
												foreach ($result as $row) 
												{
													$t_anggaran += $row->anggaran_nominal * 1;
													?>
													<tr>
														<td width="1%" align="center">
															<?=$no++?>
															<input type="hidden" name="internal_id[]" value="<?=$row->id?>">
														</td>
														<td><?=$row->kategori?></td>
														<td><?=$row->bidang?></td>
														<td><?=$row->indikator_pk?></td>
														<td><?=$row->risiko_kejadian?></td>
														<td><?=$row->tujuan?></td>
														<td align="right"><?=rupiah($row->anggaran_nominal)?></td>
														<td align="center" width="15%">
															<?php
															$list_status = array(
																'' => 'Tidak Diajukan', 
																'1' => 'Ajukan', 
															);
															?>
															<?=form_dropdown('status[]',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $status),'', "id='status' class='form-control status' style='width: 100%;'")?>
														</td>
													</tr>
													<?php
												}
												?>
											</tbody>
											<tfoot>
												<tr class="tb-header-bg">
													<td colspan="6" align="center">Total Rencana Anggaran</td>
													<td align="right"><?=rupiah($t_anggaran)?></td>
													<td>&nbsp;</td>
												</tr>
											</tfoot>
										</table>
									</div>
								</div>
								<div class="form-group row">
									<div class="col-sm-6">
										<button type="button" id="back" class="btn btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
									</div>
									<div class="col-sm-6">
										<input type="hidden" name="label" value="<?=$label?>">
										<input type="hidden" name="unit_id" value="<?=$unit_id?>">
										<input type="hidden" name="tahun" value="<?=$tahun?>">
										<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="submit" value="submit" style="width: 100%;" <?php if (!$result) { echo "disabled"; } ?>><i class="fa fa-check"></i> Ajukan</button>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php echo form_close()?>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		$('.select2').select2();	
		$('#tanggal').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/transaksi/perencanaan_detail/<?=base64_encode($unit_id)?>/<?=base64_encode($tahun)?>");
		});	
		$('#pengajuan').on('change', function() {
			var value = $(this).val();
			if (value == 'ALL') 
			{
				$('.status').val(1);
			}
			else
			{
				$('.status').val('');
			}
		});
		oTable = $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"paging": false,
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
			'colvis',
			'copyHtml5',
			'csvHtml5',
			'excelHtml5',
			// 'pdfHtml5',
			'print'
			],
		});

		oTable3 = $("#datatable3").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"paging": false,
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
			'colvis',
			'copyHtml5',
			'csvHtml5',
			'excelHtml5',
			// 'pdfHtml5',
			'print'
			],
		});
	});
</script>
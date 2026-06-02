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
</style>
<?php
$list_tahun = array(
	'ALL' => 'Pilih Semua',
	date('Y',strtotime('-20 years')) => date('Y',strtotime('-20 years')),
	date('Y',strtotime('-19 years')) => date('Y',strtotime('-19 years')),
	date('Y',strtotime('-18 years')) => date('Y',strtotime('-18 years')),
	date('Y',strtotime('-17 years')) => date('Y',strtotime('-17 years')),
	date('Y',strtotime('-16 years')) => date('Y',strtotime('-16 years')),
	date('Y',strtotime('-15 years')) => date('Y',strtotime('-15 years')),
	date('Y',strtotime('-14 years')) => date('Y',strtotime('-14 years')),
	date('Y',strtotime('-13 years')) => date('Y',strtotime('-13 years')),
	date('Y',strtotime('-12 years')) => date('Y',strtotime('-12 years')),
	date('Y',strtotime('-11 years')) => date('Y',strtotime('-11 years')),
	date('Y',strtotime('-10 years')) => date('Y',strtotime('-10 years')),
	date('Y',strtotime('-9 years')) => date('Y',strtotime('-9 years')),
	date('Y',strtotime('-8 years')) => date('Y',strtotime('-8 years')),
	date('Y',strtotime('-7 years')) => date('Y',strtotime('-7 years')),
	date('Y',strtotime('-6 years')) => date('Y',strtotime('-6 years')),
	date('Y',strtotime('-5 years')) => date('Y',strtotime('-5 years')),
	date('Y',strtotime('-4 years')) => date('Y',strtotime('-4 years')),
	date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
	date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
	date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
);
?>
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
									<label>Tahun</label>
									<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>LHP</label>
									<?=form_dropdown('eksternal_id',$list_lhp,set_value('eksternal_id',isset($default['eksternal_id']) ? $default['eksternal_id'] : $eksternal_id),'', "id='eksternal_id' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Eselon I</label>
									<?=form_dropdown('eselon_id',$list_eselon,set_value('eselon_id',isset($default['eselon_id']) ? $default['eselon_id'] : $eselon_id),'', "id='eselon_id' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Satuan Kerja</label>
									<?=form_dropdown('satker_id',$list_satker,set_value('satker_id',isset($default['satker_id']) ? $default['satker_id'] : $satker_id),'', "id='satker_id' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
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
			<div class="col-lg-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-chart-bar"></i> Rekap Tindak Lanjut Eksternal</h3>
					</div>
					<div class="card-body py-0 px-2">
						<div class="row">
							<div class="col-lg-12">
								<table id="datatable2" class="table table-bordered table-striped table-sm fs14 ffRoboto" style="width: 120%;">
									<thead>
										<tr align="center" valign="middle">
											<td rowspan="3" style="vertical-align: middle;">No</td>
											<td rowspan="3" style="vertical-align: middle;">Tahun</td>
											<td rowspan="3" style="vertical-align: middle;">Judul LHP</td>
											<td rowspan="3" style="vertical-align: middle;">Eselon I</td>
											<td rowspan="3" style="vertical-align: middle;">Satuan Kerja</td>
											<td colspan="2" rowspan="2" style="vertical-align: middle;">Temuan</td>
											<td colspan="2" rowspan="2" style="vertical-align: middle;">Rekomendasi</td>
											<td colspan="8">Tindak Lanjut Hasil Pengawasan</td>
										</tr>
										<tr>
											<td colspan="2" align="center">Sesuai</td>
											<td colspan="2" align="center">Belum Sesuai</td>
											<td colspan="2" align="center">Belum TL</td>
											<td colspan="2" align="center">Tidak Dapat TL</td>
										</tr>
										<tr>
											<td align="center">Jumlah</td>
											<td align="center">Nilai</td>
											<td align="center">Jumlah</td>
											<td align="center">Nilai</td>
											<td align="center">Jumlah</td>
											<td align="center">Nilai</td>
											<td align="center">Jumlah</td>
											<td align="center">Nilai</td>
											<td align="center">Jumlah</td>
											<td align="center">Nilai</td>
											<td align="center">Jumlah</td>
											<td align="center">Nilai</td>
										</tr>
									</thead>
									<tbody>
										<?php
										$no = 1;
										$t_temuan_jumlah = 0;
										$t_temuan_nilai  = 0;
										$t_rekomendasi_jumlah = 0;
										$t_rekomendasi_nilai  = 0;
										$t_rekomendasi_sesuai_jumlah = 0;
										$t_rekomendasi_sesuai_nilai = 0;
										$t_rekomendasi_belum_sesuai_jumlah = 0;
										$t_rekomendasi_belum_sesuai_nilai = 0;
										$t_rekomendasi_belum_tl_jumlah = 0;
										$t_rekomendasi_belum_tl_nilai = 0;
										$t_rekomendasi_tidak_tl_jumlah = 0;
										$t_rekomendasi_tidak_tl_nilai = 0;
										foreach ($report_lhp_eksternal as $row)
										{
											$this->db->select("COUNT(distinct a.eksternal_temuan_id) as jumlah_temuan, SUM(a.nilai) as nilai_temuan", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal b", "a.eksternal_id = b.id AND b.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan c", "a.eksternal_temuan_id = c.id AND c.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi d", "a.rekomendasi_id = d.id AND d.deleted = 0");
											$this->db->join("z_manajemen_auditee e","a.satker_id = e.id","LEFT");
											$this->db->where("a.satker_id",$row->satker_id);
											$this->db->where("a.eksternal_id", $row->eksternal_id);
											$this->db->where("a.deleted", 0);
											$this->db->where("b.deleted", 0);
											if ($eselon_id != 'ALL')
											{
												$this->db->where("e.esselon_id",$eselon_id);
											}
											$temuan = $this->db->get()->row();

											$this->db->select("COUNT(distinct a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi, SUM(a.sesuai_itjen) as sesuai_itjen, SUM(a.belum_sesuai_itjen) as belum_sesuai_itjen, SUM(a.belum_tl_itjen) as belum_tl_itjen, SUM(a.tidak_dapat_tl_itjen) as tidak_dapat_tl_itjen, SUM(a.sesuai_bpk) as sesuai_bpk, SUM(a.belum_sesuai_bpk) as belum_sesuai_bpk, SUM(a.belum_tl_bpk) as belum_tl_bpk, SUM(a.tidak_dapat_tl_bpk) as tidak_dapat_tl_bpk", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal b", "a.eksternal_id = b.id AND b.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan c", "a.eksternal_temuan_id = c.id AND c.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi d", "a.rekomendasi_id = d.id AND d.deleted = 0");
											$this->db->join("z_manajemen_auditee e","a.satker_id = e.id","LEFT");
											$this->db->where("a.satker_id",$row->satker_id);
											$this->db->where("a.eksternal_id", $row->eksternal_id);
											$this->db->where("a.deleted", 0);
											$this->db->where("b.deleted", 0);
											if ($eselon_id != 'ALL')
											{
												$this->db->where("e.esselon_id",$eselon_id);
											}
											$rekomendasi = $this->db->get()->row();

											$this->db->select("COUNT(a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal b", "a.eksternal_id = b.id AND b.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan c", "a.eksternal_temuan_id = c.id AND c.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi d", "a.rekomendasi_id = d.id AND d.deleted = 0");
											$this->db->join("z_manajemen_auditee e","a.satker_id = e.id","LEFT");
											$this->db->where("a.satker_id",$row->satker_id);
											$this->db->where("a.eksternal_id", $row->eksternal_id);
											$this->db->where("a.deleted", 0);
											$this->db->where("b.deleted", 0);
											if ($eselon_id != 'ALL')
											{
												$this->db->where("e.esselon_id",$eselon_id);
											}
											$this->db->where("a.status", 4);
											$rekomendasi_sesuai = $this->db->get()->row();

											$this->db->select("COUNT(a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal b", "a.eksternal_id = b.id AND b.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan c", "a.eksternal_temuan_id = c.id AND c.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi d", "a.rekomendasi_id = d.id AND d.deleted = 0");
											$this->db->join("z_manajemen_auditee e","a.satker_id = e.id","LEFT");
											$this->db->where("a.satker_id",$row->satker_id);
											$this->db->where("a.eksternal_id", $row->eksternal_id);
											$this->db->where("a.deleted", 0);
											$this->db->where("b.deleted", 0);
											if ($eselon_id != 'ALL')
											{
												$this->db->where("e.esselon_id",$eselon_id);
											}
											$this->db->where("a.status", 2);
											$rekomendasi_belum_sesuai = $this->db->get()->row();

											$this->db->select("COUNT(a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal b", "a.eksternal_id = b.id AND b.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan c", "a.eksternal_temuan_id = c.id AND c.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi d", "a.rekomendasi_id = d.id AND d.deleted = 0");
											$this->db->join("z_manajemen_auditee e","a.satker_id = e.id","LEFT");
											$this->db->where("a.satker_id",$row->satker_id);
											$this->db->where("a.eksternal_id", $row->eksternal_id);
											$this->db->where("a.deleted", 0);
											$this->db->where("b.deleted", 0);
											if ($eselon_id != 'ALL')
											{
												$this->db->where("e.esselon_id",$eselon_id);
											}
											$this->db->where("a.status IN('0','1')");
											$rekomendasi_belum_tl = $this->db->get()->row();

											$this->db->select("COUNT(a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi", false);
											$this->db->from("z_audit_eksternal_satker_rekomendasi a");
											$this->db->join("z_audit_eksternal b", "a.eksternal_id = b.id AND b.deleted = 0");
											$this->db->join("z_audit_eksternal_temuan c", "a.eksternal_temuan_id = c.id AND c.deleted = 0");
											$this->db->join("z_audit_eksternal_rekomendasi d", "a.rekomendasi_id = d.id AND d.deleted = 0");
											$this->db->join("z_manajemen_auditee e","a.satker_id = e.id","LEFT");
											$this->db->where("a.satker_id",$row->satker_id);
											$this->db->where("a.eksternal_id", $row->eksternal_id);
											$this->db->where("a.deleted", 0);
											$this->db->where("b.deleted", 0);
											if ($eselon_id != 'ALL')
											{
												$this->db->where("e.esselon_id",$eselon_id);
											}
											$this->db->where("a.status", 3);
											$rekomendasi_tidak_tl = $this->db->get()->row();

											$t_temuan_jumlah += $temuan->jumlah_temuan * 1;
											$t_temuan_nilai  += $temuan->nilai_temuan * 1;
											$t_rekomendasi_jumlah += $rekomendasi->jumlah_rekomendasi * 1;
											$t_rekomendasi_nilai  += $rekomendasi->nilai_rekomendasi * 1;
											$t_rekomendasi_sesuai_jumlah += $rekomendasi_sesuai->jumlah_rekomendasi * 1;
											$t_rekomendasi_sesuai_nilai += $rekomendasi->sesuai_itjen * 1;
											$t_rekomendasi_belum_sesuai_jumlah += $rekomendasi_belum_sesuai->jumlah_rekomendasi * 1;
											$t_rekomendasi_belum_sesuai_nilai += $rekomendasi->belum_sesuai_itjen * 1;
											$t_rekomendasi_belum_tl_jumlah += $rekomendasi_belum_tl->jumlah_rekomendasi * 1;
											$t_rekomendasi_belum_tl_nilai += $rekomendasi->belum_tl_itjen * 1;
											$t_rekomendasi_tidak_tl_jumlah += $rekomendasi_tidak_tl->jumlah_rekomendasi * 1;
											$t_rekomendasi_tidak_tl_nilai += $rekomendasi->tidak_dapat_tl_itjen * 1;
											?>
											<tr>
												<td align="center" width="1%"><?=$no++?></td>
												<td align="center"><?=$row->tahun_audit?></td>
												<td><?=$row->judul?></td>
												<td><?=$row->eselon_kode?></td>
												<td><?=$row->satker?></td>
												<td align="center"><?=rupiah($temuan->jumlah_temuan)?></td>
												<td align="right"><?=rupiah($temuan->nilai_temuan)?></td>
												<td align="center"><?=rupiah($rekomendasi->jumlah_rekomendasi)?></td>
												<td align="right"><?=rupiah($rekomendasi->nilai_rekomendasi)?></td>
												<td align="center"><?=rupiah($rekomendasi_sesuai->jumlah_rekomendasi)?></td>
												<td align="right"><?=rupiah($rekomendasi->sesuai_itjen)?></td>
												<td align="center"><?=rupiah($rekomendasi_belum_sesuai->jumlah_rekomendasi)?></td>
												<td align="right"><?=rupiah($rekomendasi->belum_sesuai_itjen)?></td>
												<td align="center"><?=rupiah($rekomendasi_belum_tl->jumlah_rekomendasi)?></td>
												<td align="right"><?=rupiah($rekomendasi->belum_tl_itjen)?></td>
												<td align="center"><?=rupiah($rekomendasi_tidak_tl->jumlah_rekomendasi)?></td>
												<td align="right"><?=rupiah($rekomendasi->tidak_dapat_tl_itjen)?></td>
											</tr>
											<?php
										}
										?>
									</tbody>
									<tfoot>
										<tr>
											<td colspan="5" align="center">Total</td>
											<td align="center"><?=rupiah($t_temuan_jumlah)?></td>
											<td align="right"><?=rupiah($t_temuan_nilai)?></td>
											<td align="center"><?=rupiah($t_rekomendasi_jumlah)?></td>
											<td align="right"><?=rupiah($t_rekomendasi_nilai)?></td>
											<td align="center"><?=rupiah($t_rekomendasi_sesuai_jumlah)?></td>
											<td align="right"><?=rupiah($t_rekomendasi_sesuai_nilai)?></td>
											<td align="center"><?=rupiah($t_rekomendasi_belum_sesuai_jumlah)?></td>
											<td align="right"><?=rupiah($t_rekomendasi_belum_sesuai_nilai)?></td>
											<td align="center"><?=rupiah($t_rekomendasi_belum_tl_jumlah)?></td>
											<td align="right"><?=rupiah($t_rekomendasi_belum_tl_nilai)?></td>
											<td align="center"><?=rupiah($t_rekomendasi_tidak_tl_jumlah)?></td>
											<td align="right"><?=rupiah($t_rekomendasi_tidak_tl_nilai)?></td>
										</tr>
									</tfoot>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
<script>
	$(document).ready(function () {
		oTable = $("#datatable1").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
			'colvis',
			'copyHtml5',
			'csvHtml5',
			'excelHtml5',
			],
		});

		oTable = $("#datatable2").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"paging":   false,
			"scrollY": 400,
			"scrollX": true,
			"buttons": [
			'colvis',
			'copyHtml5',
			'csvHtml5',
			'excelHtml5',
			],
		});

		oTable = $("#datatable-tl1").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
			'colvis',
			'copyHtml5',
			'csvHtml5',
			'excelHtml5',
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

<!-- <div class="modal fade" id="modal-filter">
	<div class="modal-dialog">
		<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
		<div class="modal-content bg-default">
			<div class="modal-header">
				<h4 class="modal-title">Filter</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group">
							<label>Eselon I</label>
							<?=form_dropdown('eselon_id',$list_satker,set_value('eselon_id',isset($default['eselon_id']) ? $default['eselon_id'] : $eselon_id),'', "id='eselon_id' class='form-control select2' style='width: 100%;'")?>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
				<button type="submit" value="cari" name="cari" id="cari" class="btn btn-danger">Cari <i class="fa fa-search"></i></button>
			</div>
		</div>
		<?php echo form_close()?>
	</div>
</div> -->

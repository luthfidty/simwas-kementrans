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
							<div class="col-sm-6">
								<div class="form-group">
									<label>Tahun</label>
									<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-6">
								<label>&nbsp;</label>
								<button class="btn btn-secondary" type="submit" value="cari" name="cari" style="width: 100%;border-color: #b9b9b9;font-weight: 800;color: #5f5f5f;background-image: -webkit-linear-gradient(top,#ffffff,#e0e0e0);">Cari <i class="fa fa-search"></i></button>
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
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-list-alt"></i> <?=$toolbar_title?></h3>
					</div>
					<div class="card-body">
						<table id="datatable" class="table table-bordered table-striped table-sm" style="font-size: 12px;">
							<thead>
								<tr align="center" valign="middle" class="tb-header-bg">
									<td rowspan="3" class="btn-default" style="vertical-align: middle;">No</td>
									<td rowspan="3" class="btn-default" style="vertical-align: middle;">Tahun</td>
									<td rowspan="3" class="btn-default" style="vertical-align: middle;">Judul LHP</td>
									<td rowspan="3" class="btn-default" style="vertical-align: middle;">Satuan Kerja Eselon I</td>
									<td colspan="2" rowspan="2" class="btn-warning" style="vertical-align: middle;">Temuan</td>
									<td colspan="2" rowspan="2" class="btn-warning" style="vertical-align: middle;">Rekomendasi</td>
									<td colspan="8" class="btn-warning">Tindak Lanjut Hasil Pengawasan</td>
								</tr>
								<tr class="tb-header-bg">
									<td colspan="2" class="btn-warning" align="center">Sesuai</td>
									<td colspan="2" class="btn-warning" align="center">Belum Sesuai</td>
									<td colspan="2" class="btn-warning" align="center">Belum TL</td>
									<td colspan="2" class="btn-warning" align="center">Tidak Dapat TL</td>
								</tr>
								<tr class="tb-header-bg">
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
								foreach ($result as $row) 
								{
									$this->db->select("COUNT(distinct eksternal_temuan_id) as jumlah_temuan, SUM(nilai) as nilai_temuan", false);
									$this->db->from("z_audit_eksternal_satker_rekomendasi");
									$this->db->where("eksternal_id", $row->eksternal_id);
									$this->db->where("esselon_id", $row->satker_id);
									$this->db->where("deleted", 0);
									$temuan = $this->db->get()->row();

									$this->db->select("COUNT(distinct rekomendasi_id) as jumlah_rekomendasi, SUM(nilai) as nilai_rekomendasi", false);
									$this->db->from("z_audit_eksternal_satker_rekomendasi");
									$this->db->where("eksternal_id", $row->eksternal_id);
									$this->db->where("esselon_id", $row->satker_id);
									$this->db->where("deleted", 0);
									$rekomendasi = $this->db->get()->row();

									$this->db->select("COUNT(distinct rekomendasi_id) as jumlah_rekomendasi, SUM(nilai) as nilai_rekomendasi", false);
									$this->db->from("z_audit_eksternal_satker_rekomendasi");
									$this->db->where("eksternal_id", $row->eksternal_id);
									$this->db->where("esselon_id", $row->satker_id);
									$this->db->where("deleted", 0);
									$this->db->where("status", 4);
									$rekomendasi_sesuai = $this->db->get()->row();

									$this->db->select("COUNT(distinct rekomendasi_id) as jumlah_rekomendasi, SUM(nilai) as nilai_rekomendasi", false);
									$this->db->from("z_audit_eksternal_satker_rekomendasi");
									$this->db->where("eksternal_id", $row->eksternal_id);
									$this->db->where("esselon_id", $row->satker_id);
									$this->db->where("deleted", 0);
									$this->db->where("status", 2);
									$rekomendasi_belum_sesuai = $this->db->get()->row();

									$this->db->select("COUNT(distinct rekomendasi_id) as jumlah_rekomendasi, SUM(nilai) as nilai_rekomendasi", false);
									$this->db->from("z_audit_eksternal_satker_rekomendasi");
									$this->db->where("eksternal_id", $row->eksternal_id);
									$this->db->where("esselon_id", $row->satker_id);
									$this->db->where("deleted", 0);
									$this->db->where("status IN ('0','1')");
									$rekomendasi_belum_tl = $this->db->get()->row();

									$this->db->select("COUNT(distinct rekomendasi_id) as jumlah_rekomendasi, SUM(nilai) as nilai_rekomendasi", false);
									$this->db->from("z_audit_eksternal_satker_rekomendasi");
									$this->db->where("eksternal_id", $row->eksternal_id);
									$this->db->where("esselon_id", $row->satker_id);
									$this->db->where("deleted", 0);
									$this->db->where("status", 3);
									$rekomendasi_tidak_tl = $this->db->get()->row();

									$t_temuan_jumlah += $temuan->jumlah_temuan * 1;
									$t_temuan_nilai  += $temuan->nilai_temuan * 1;
									$t_rekomendasi_jumlah += $rekomendasi->jumlah_rekomendasi * 1;
									$t_rekomendasi_nilai  += $rekomendasi->nilai_rekomendasi * 1;
									$t_rekomendasi_sesuai_jumlah += $rekomendasi_sesuai->jumlah_rekomendasi * 1;
									$t_rekomendasi_sesuai_nilai += $rekomendasi_sesuai->nilai_rekomendasi * 1;
									$t_rekomendasi_belum_sesuai_jumlah += $rekomendasi_belum_sesuai->jumlah_rekomendasi * 1;
									$t_rekomendasi_belum_sesuai_nilai += $rekomendasi_belum_sesuai->nilai_rekomendasi * 1;
									$t_rekomendasi_belum_tl_jumlah += $rekomendasi_belum_tl->jumlah_rekomendasi * 1;
									$t_rekomendasi_belum_tl_nilai += $rekomendasi_belum_tl->nilai_rekomendasi * 1;
									$t_rekomendasi_tidak_tl_jumlah += $rekomendasi_tidak_tl->jumlah_rekomendasi * 1;
									$t_rekomendasi_tidak_tl_nilai += $rekomendasi_tidak_tl->nilai_rekomendasi * 1;
									?>
									<tr>
										<td align="center" width="1%"><?=$no++?></td>
										<td align="center"><?=$row->tahun_audit?></td>
										<td><?=$row->judul?></td>
										<td><?=$row->satker?></td>
										<td align="center"><?=rupiah($temuan->jumlah_temuan)?></td>
										<td align="right"><?=rupiah($temuan->nilai_temuan)?></td>
										<td align="center"><?=rupiah($rekomendasi->jumlah_rekomendasi)?></td>
										<td align="right"><?=rupiah($rekomendasi->nilai_rekomendasi)?></td>
										<td align="center"><?=rupiah($rekomendasi_sesuai->jumlah_rekomendasi)?></td>
										<td align="right"><?=rupiah($rekomendasi_sesuai->nilai_rekomendasi)?></td>
										<td align="center"><?=rupiah($rekomendasi_belum_sesuai->jumlah_rekomendasi)?></td>
										<td align="right"><?=rupiah($rekomendasi_belum_sesuai->nilai_rekomendasi)?></td>
										<td align="center"><?=rupiah($rekomendasi_belum_tl->jumlah_rekomendasi)?></td>
										<td align="right"><?=rupiah($rekomendasi_belum_tl->nilai_rekomendasi)?></td>
										<td align="center"><?=rupiah($rekomendasi_tidak_tl->jumlah_rekomendasi)?></td>
										<td align="right"><?=rupiah($rekomendasi_tidak_tl->nilai_rekomendasi)?></td>
									</tr>
									<?php
								}
								?>
							</tbody>
							<tfoot>
								<tr class="tb-header-bg">
									<td colspan="4" align="center">Total</td>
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
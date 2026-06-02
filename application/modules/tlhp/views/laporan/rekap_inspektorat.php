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
	'' => 'Pilih Semua',
	date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
);

function custom_echo($x, $length)
{
	if(strlen($x)<=$length)
	{
		echo $x;
	}
	else
	{
		$y=substr($x,0,$length) . '...';
		echo $y;
	}
}
?>
<?php
if ($this->auth->role_id() == 1)
{
	?>
	<div id="floatmenu" class="label label-inverse">
		<button type="button" class="btn btn-block bg-gradient-navy" data-toggle="modal" data-target="#modal-filter" title="Filter" ><i class="fa fa-filter"></i></button>
	</div>
	<?php
}
?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<!-- <div class="col-lg-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-chart-bar"></i> Rekap Tindak Lanjut Internal</h3>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
							</button>
							<button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>
							</button>
						</div>
					</div>
					<div class="card-body" style="overflow: auto;">
						<div class="row">
							<div class="col-lg-12">
								<table id="datatable1" class="table table-bordered table-striped table-sm" style="font-size: 12px;width: 120%;">
									<thead>
										<tr align="center" valign="middle" class="tb-header-bg">
											<td rowspan="3" class="btn-default" style="vertical-align: middle;">No</td>
											<td rowspan="3" class="btn-default" style="vertical-align: middle;">Tahun</td>
											<td rowspan="3" class="btn-default" style="vertical-align: middle;">LHP</td>
											<td rowspan="3" class="btn-default" style="vertical-align: middle;">Eselon I</td>
											<td rowspan="3" class="btn-default" style="vertical-align: middle;">Satker</td>
											<td colspan="2" rowspan="2" class="btn-success" style="vertical-align: middle;">Temuan</td>
											<td colspan="2" rowspan="2" class="btn-success" style="vertical-align: middle;">Rekomendasi</td>
											<td colspan="8" class="btn-success">Tindak Lanjut Hasil Pengawasan</td>
										</tr>
										<tr class="tb-header-bg">
											<td colspan="2" class="btn-success" align="center">Sesuai</td>
											<td colspan="2" class="btn-success" align="center">Belum Sesuai</td>
											<td colspan="2" class="btn-success" align="center">Belum TL</td>
											<td colspan="2" class="btn-success" align="center">Tidak Dapat TL</td>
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
										$t_temuan_nilai = 0;
										$t_rekomendasi_jumlah = 0;
										$t_rekomendasi_nilai = 0;
										$t_rekomendasi_sesuai_jumlah = 0;
										$t_rekomendasi_sesuai_nilai = 0;
										$t_rekomendasi_belum_sesuai_jumlah = 0;
										$t_rekomendasi_belum_sesuai_nilai = 0;
										$t_rekomendasi_belum_tl_jumlah = 0;
										$t_rekomendasi_belum_tl_nilai = 0;
										$t_rekomendasi_tidak_tl_jumlah = 0;
										$t_rekomendasi_tidak_tl_nilai = 0;
										foreach ($report_lhp as $row)
										{
											$this->db->select("COUNT(distinct a.id) as jumlah_temuan, SUM(a.nilai) as nilai_temuan");
											$this->db->from("z_audit_internal_tlhp_temuan a");
											$this->db->join("z_manajemen_auditee b","a.satker_id = b.id");
											$this->db->where("a.deleted",0);
											$this->db->where("a.satker_id",$row->satker_id);
											if ($inspektorat_id != 'ALL')
											{
												$this->db->where("b.inspektorat_id",$inspektorat_id);
											}
											$this->db->where("a.internal_tlhp_id",$row->id);
											$temuan = $this->db->get()->row();

											$this->db->select("SUM(a.nilai) as nilai_rekomendasi, SUM(a.sesuai) as nilai_sesuai, SUM(a.belum_sesuai) as nilai_belum_sesuai, SUM(a.belum_tl) as nilai_belum_tl, SUM(a.tidak_dapat_tl) as nilai_tidak_dapat_tl");
											$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
											$this->db->join("z_audit_internal_tlhp_temuan b","a.internal_tlhp_temuan_id = b.id","LEFT");
											$this->db->join("z_audit_internal_tlhp c","a.internal_tlhp_id = c.id","LEFT");
											$this->db->join("z_manajemen_auditee d","a.satker_id = d.id","LEFT");
											$this->db->where("a.deleted",0);
											$this->db->where("b.deleted",0);
											$this->db->where("c.deleted",0);
											$this->db->where("a.satker_id",$row->satker_id);
											if ($inspektorat_id != 'ALL')
											{
												$this->db->where("d.inspektorat_id",$inspektorat_id);
											}
											$this->db->where("a.internal_tlhp_id",$row->id);
											$rekomendasi_nilai = $this->db->get()->row();

											$this->db->select("COUNT(a.id) as jumlah_rekomendasi");
											$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
											$this->db->join("z_audit_internal_tlhp_temuan b","a.internal_tlhp_temuan_id = b.id","LEFT");
											$this->db->join("z_audit_internal_tlhp c","a.internal_tlhp_id = c.id","LEFT");
											$this->db->join("z_manajemen_auditee d","a.satker_id = d.id","LEFT");
											$this->db->where("a.deleted",0);
											$this->db->where("b.deleted",0);
											$this->db->where("c.deleted",0);
											$this->db->where("a.satker_id",$row->satker_id);
											if ($inspektorat_id != 'ALL')
											{
												$this->db->where("d.inspektorat_id",$inspektorat_id);
											}
											$this->db->where("a.internal_tlhp_id",$row->id);
											$rekomendasi_jumlah_all = $this->db->get()->row();

											$this->db->select("COUNT(a.id) as jumlah_rekomendasi");
											$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
											$this->db->join("z_audit_internal_tlhp_temuan b","a.internal_tlhp_temuan_id = b.id","LEFT");
											$this->db->join("z_audit_internal_tlhp c","a.internal_tlhp_id = c.id","LEFT");
											$this->db->join("z_manajemen_auditee d","a.satker_id = d.id","LEFT");
											$this->db->where("a.deleted",0);
											$this->db->where("b.deleted",0);
											$this->db->where("c.deleted",0);
											$this->db->where("a.status_tl",1);
											$this->db->where("a.satker_id",$row->satker_id);
											if ($inspektorat_id != 'ALL')
											{
												$this->db->where("d.inspektorat_id",$inspektorat_id);
											}
											$this->db->where("a.internal_tlhp_id",$row->id);
											$rekomendasi_jumlah_1 = $this->db->get()->row();

											$this->db->select("COUNT(a.id) as jumlah_rekomendasi");
											$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
											$this->db->join("z_audit_internal_tlhp_temuan b","a.internal_tlhp_temuan_id = b.id","LEFT");
											$this->db->join("z_audit_internal_tlhp c","a.internal_tlhp_id = c.id","LEFT");
											$this->db->join("z_manajemen_auditee d","a.satker_id = d.id","LEFT");
											$this->db->where("a.deleted",0);
											$this->db->where("b.deleted",0);
											$this->db->where("c.deleted",0);
											$this->db->where("a.status_tl",2);
											$this->db->where("a.satker_id",$row->satker_id);
											if ($inspektorat_id != 'ALL')
											{
												$this->db->where("d.inspektorat_id",$inspektorat_id);
											}
											$this->db->where("a.internal_tlhp_id",$row->id);
											$rekomendasi_jumlah_2 = $this->db->get()->row();

											$this->db->select("COUNT(a.id) as jumlah_rekomendasi");
											$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
											$this->db->join("z_audit_internal_tlhp_temuan b","a.internal_tlhp_temuan_id = b.id","LEFT");
											$this->db->join("z_audit_internal_tlhp c","a.internal_tlhp_id = c.id","LEFT");
											$this->db->join("z_manajemen_auditee d","a.satker_id = d.id","LEFT");
											$this->db->where("a.deleted",0);
											$this->db->where("b.deleted",0);
											$this->db->where("c.deleted",0);
											$this->db->where("a.status_tl",3);
											$this->db->where("a.satker_id",$row->satker_id);
											if ($inspektorat_id != 'ALL')
											{
												$this->db->where("d.inspektorat_id",$inspektorat_id);
											}
											$this->db->where("a.internal_tlhp_id",$row->id);
											$rekomendasi_jumlah_3 = $this->db->get()->row();

											$this->db->select("COUNT(a.id) as jumlah_rekomendasi");
											$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
											$this->db->join("z_audit_internal_tlhp_temuan b","a.internal_tlhp_temuan_id = b.id","LEFT");
											$this->db->join("z_audit_internal_tlhp c","a.internal_tlhp_id = c.id","LEFT");
											$this->db->join("z_manajemen_auditee d","a.satker_id = d.id","LEFT");
											$this->db->where("a.deleted",0);
											$this->db->where("b.deleted",0);
											$this->db->where("c.deleted",0);
											$this->db->where("a.status_tl",4);
											$this->db->where("a.satker_id",$row->satker_id);
											if ($inspektorat_id != 'ALL')
											{
												$this->db->where("d.inspektorat_id",$inspektorat_id);
											}
											$this->db->where("a.internal_tlhp_id",$row->id);
											$rekomendasi_jumlah_4 = $this->db->get()->row();

											$this->db->select("d.*");
											$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
											$this->db->join("z_audit_internal_tlhp_temuan b","a.internal_tlhp_temuan_id = b.id","LEFT");
											$this->db->join("z_audit_internal_tlhp c","a.internal_tlhp_id = c.id","LEFT");
											$this->db->join("z_manajemen_auditee d","a.satker_id = d.id","LEFT");
											$this->db->where("a.deleted",0);
											$this->db->where("b.deleted",0);
											$this->db->where("c.deleted",0);
											$this->db->where("a.internal_tlhp_id",$row->id);
											$this->db->where("a.satker_id",$row->satker_id);
											if ($inspektorat_id != 'ALL')
											{
												$this->db->where("d.inspektorat_id",$inspektorat_id);
											}
											$this->db->group_by("a.satker_id");
											$satuan_kerja = $this->db->get()->result();

											$this->db->select("c.*");
											$this->db->from("z_audit_internal_tlhp_rekomendasi_satker a");
											$this->db->join("z_manajemen_auditee b","a.satker_id = b.id","LEFT");
											$this->db->join("z_manajemen_auditee c","b.esselon_id = c.id","LEFT");
											$this->db->where("a.deleted",0);
											$this->db->where("b.deleted",0);
											$this->db->where("c.deleted",0);
											$this->db->where("a.internal_tlhp_id",$row->id);
											$this->db->where("a.satker_id",$row->satker_id);
											if ($inspektorat_id != 'ALL')
											{
												$this->db->where("b.inspektorat_id",$inspektorat_id);
											}
											$this->db->group_by("a.satker_id");
											$eselon1 = $this->db->get()->result();

											$jumlah_rekomendasi    = $rekomendasi_jumlah_all->jumlah_rekomendasi;
											$jumlah_sesuai 	  	   = $rekomendasi_jumlah_1->jumlah_rekomendasi;
											$jumlah_belum_sesuai   = $rekomendasi_jumlah_2->jumlah_rekomendasi;
											$jumlah_belum_tl	   = $rekomendasi_jumlah_3->jumlah_rekomendasi;
											$jumlah_tidak_dapat_tl = $rekomendasi_jumlah_4->jumlah_rekomendasi;

											$nilai_rekomendasi 	   = $rekomendasi_nilai->nilai_rekomendasi;
											$nilai_sesuai 	   	   = $rekomendasi_nilai->nilai_sesuai;
											$nilai_belum_sesuai    = $rekomendasi_nilai->nilai_belum_sesuai;
											$nilai_belum_tl 	   = $rekomendasi_nilai->nilai_belum_tl;
											$nilai_tidak_dapat_tl  = $rekomendasi_nilai->nilai_tidak_dapat_tl;

											$t_temuan_jumlah += $temuan->jumlah_temuan;
											$t_temuan_nilai += $temuan->nilai_temuan;
											$t_rekomendasi_jumlah += $jumlah_rekomendasi;
											$t_rekomendasi_nilai += $nilai_rekomendasi;
											$t_rekomendasi_sesuai_jumlah += $jumlah_sesuai;
											$t_rekomendasi_sesuai_nilai += $nilai_sesuai;
											$t_rekomendasi_belum_sesuai_jumlah += $jumlah_belum_sesuai;
											$t_rekomendasi_belum_sesuai_nilai += $nilai_belum_sesuai;
											$t_rekomendasi_belum_tl_jumlah += $jumlah_belum_tl;
											$t_rekomendasi_belum_tl_nilai += $nilai_belum_tl;
											$t_rekomendasi_tidak_tl_jumlah += $jumlah_tidak_dapat_tl;
											$t_rekomendasi_tidak_tl_nilai += $nilai_tidak_dapat_tl;
											?>
											<tr>
												<td align="center" width="1%"><?=$no++?></td>
												<td align="center"><?=$row->tahun_audit?></td>
												<td width="10%">
													<?=$row->nomor?>
													<br>
													<?=$row->judul?>
												</td>
												<td>
													<?php
													$no_eselon1 = 1;
													foreach ($eselon1 as $row_eselon1)
													{
														?>
														<?=$no_eselon1++?>. <?=$row_eselon1->nama?><br><br>
														<?php
													}
													?>
												</td>
												<td>
													<?php
													$no_satker = 1;
													foreach ($satuan_kerja as $row_satker)
													{
														?>
														<?=$no_satker++?>. <?=$row_satker->nama?><br><br>
														<?php
													}
													?>
												</td>
												<td align="center"><?=rupiah($temuan->jumlah_temuan)?></td>
												<td align="right"><?=rupiah($temuan->nilai_temuan)?></td>
												<td align="center"><?=rupiah($jumlah_rekomendasi)?></td>
												<td align="right"><?=rupiah($nilai_rekomendasi)?></td>
												<td align="center"><?=rupiah($jumlah_sesuai)?></td>
												<td align="right"><?=rupiah($nilai_sesuai)?></td>
												<td align="center"><?=rupiah($jumlah_belum_sesuai)?></td>
												<td align="right"><?=rupiah($nilai_belum_sesuai)?></td>
												<td align="center"><?=rupiah($jumlah_belum_tl)?></td>
												<td align="right"><?=rupiah($nilai_belum_tl)?></td>
												<td align="center"><?=rupiah($jumlah_tidak_dapat_tl)?></td>
												<td align="right"><?=rupiah($nilai_tidak_dapat_tl)?></td>
											</tr>
											<?php
										}
										?>
									</tbody>
									<tfoot>
										<tr class="tb-header-bg">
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
			</div> -->
			<div class="col-lg-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-chart-bar"></i> Rekap Tindak Lanjut Eksternal</h3>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
							</button>
							<button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>
							</button>
						</div>
					</div>
					<div class="card-body" style="overflow: auto;">
						<div class="row">
							<div class="col-lg-12">
								<table id="datatable2" class="table table-bordered table-striped table-sm" style="font-size: 12px;width: 120%;">
									<thead>
										<tr align="center" valign="middle" class="tb-header-bg">
											<td rowspan="3" class="btn-default" style="vertical-align: middle;">No</td>
											<td rowspan="3" class="btn-default" style="vertical-align: middle;">Tahun</td>
											<td rowspan="3" class="btn-default" style="vertical-align: middle;">Judul LHP</td>
											<td rowspan="3" class="btn-default" style="vertical-align: middle;">Eselon I</td>
											<td rowspan="3" class="btn-default" style="vertical-align: middle;">Satuan Kerja</td>
											<td colspan="2" rowspan="2" class="btn-info" style="vertical-align: middle;">Temuan</td>
											<td colspan="2" rowspan="2" class="btn-info" style="vertical-align: middle;">Rekomendasi</td>
											<td colspan="8" class="btn-info">Tindak Lanjut Hasil Pengawasan</td>
										</tr>
										<tr class="tb-header-bg">
											<td colspan="2" class="btn-info" align="center">Sesuai</td>
											<td colspan="2" class="btn-info" align="center">Belum Sesuai</td>
											<td colspan="2" class="btn-info" align="center">Belum TL</td>
											<td colspan="2" class="btn-info" align="center">Tidak Dapat TL</td>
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
											if ($inspektorat_id != 'ALL')
											{
												$this->db->where("e.inspektorat_id",$inspektorat_id);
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
											if ($inspektorat_id != 'ALL')
											{
												$this->db->where("e.inspektorat_id",$inspektorat_id);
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
											if ($inspektorat_id != 'ALL')
											{
												$this->db->where("e.inspektorat_id",$inspektorat_id);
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
											if ($inspektorat_id != 'ALL')
											{
												$this->db->where("e.inspektorat_id",$inspektorat_id);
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
											if ($inspektorat_id != 'ALL')
											{
												$this->db->where("e.inspektorat_id",$inspektorat_id);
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
											if ($inspektorat_id != 'ALL')
											{
												$this->db->where("e.inspektorat_id",$inspektorat_id);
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
										<tr class="tb-header-bg">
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
			"buttons": [
			'colvis',
			'copyHtml5',
			'csvHtml5',
			'excelHtml5',
			],
		});
	});
</script>

<div class="modal fade" id="modal-filter">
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
							<label>Inspektorat</label>
							<?=form_dropdown('inspektorat_id',$list_unit,set_value('inspektorat_id',isset($default['inspektorat_id']) ? $default['inspektorat_id'] : $inspektorat_id),'', "id='inspektorat_id' class='form-control select2' style='width: 100%;'")?>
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
</div>

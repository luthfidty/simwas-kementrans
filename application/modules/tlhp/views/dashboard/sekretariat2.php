<?php
$list_tahun = array(
	'' => 'Pilih Tahun',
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
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-lg-12 row">
				<!-- <div class="col-lg-12">
					<div class="card" style="box-shadow: none;background: #e9f3fd;border-radius: 20px;">
						<div class="card-body" style="overflow: auto;">
							<div class="row">
								<div class="col-lg-7" style="place-self: center;">
									<div style="font-family: cursive;padding: 50px;">
										<h4><b style="font-weight: 800;">Welcome back <span style="background: #9cc9f5;color: white;padding: 5px 10px;"><?=$current_user->display_name?></span></b></h4>
										<h6 style="line-height: 25px;margin-top: 10px;"><b style="font-weight: 500;color: #a2a5c1;">Selamat datang di aplikasi SIMWAS, berikut halaman Dashboard terkait Tindak Lanjut Hasil Pengawasan. Enjoyy!</b></h6>
									</div>
								</div>
								<div class="col-lg-5">
									<img src="<?php echo base_url(); ?>uploads/icon/dashboard.PNG" alt="User Image" style="width: 80%;text-align-last: center;">
								</div>
							</div>
						</div>
					</div>
				</div> -->
				<!-- <div class="col-lg-4">
					<hr class="hr-dash">
				</div>
				<div class="col-lg-4">
					<center>
						<h5><b>Dashboard INTERNAL</b></h5>
					</center>
				</div>
				<div class="col-lg-4">
					<hr class="hr-dash">
				</div>
				<div class="col-lg-12">
					<div class="card card-navy card-outline card-outline-tabs">
						<div class="card-header p-0 border-bottom-0">
							<ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
								<li class="pt-2 px-3" style="padding-top: 0.8rem!important;"><h3 class="card-title"><i class="fas fa-tasks" style="color: green;"></i> Pemantauan Tindak Lanjut :</h3></li>
								<li class="nav-item">
									<a class="nav-link active" id="st-approval-tab" data-toggle="pill" href="#st-approval" role="tab" aria-controls="st-approval" aria-selected="true"><b>Butuh Persetujuan <span class="badge badge-warning"><?=COUNT($tindaklanjut_approval)?></span></b></a>
								</li>
							</ul>
						</div>
						<div class="card-body" style="padding: 10px;">
							<div class="tab-content" id="custom-tabs-four-tabContent">
								<div class="tab-pane fade active show" id="st-approval" role="tabpanel" aria-labelledby="st-approval-tab">
									<?php
									if ($tindaklanjut_approval) 
									{
										?>
										<table class="table table-bordered table-sm" id="datatable-tl1" style="font-size: 14px;">
											<thead>
												<tr>
													<th>No</th>
													<th>Obrik</th>
													<th>Judul Temuan</th>
													<th>Rekomendasi</th>
													<th>Nilai Rekomendasi</th>
													<th>Tanggal TL</th>
													<th>Deskripsi TL</th>
													<th>Nilai TL</th>
													<th>Status</th>
													<th>Aksi</th>
												</tr>
											</thead>
											<tbody>
												<?php
												$no_tindaklanjut = 1;
												foreach ($tindaklanjut_approval as $row_tindaklanjut) 
												{
													?>
													<tr>
														<td width="1%" align="center"><?=$no_tindaklanjut++?></td>
														<td title="<?=$row_tindaklanjut->obrik?>"><?=custom_echo($row_tindaklanjut->obrik, 100)?></td>
														<td title="<?=$row_tindaklanjut->temuan_deskripsi?>"><?=custom_echo($row_tindaklanjut->temuan_deskripsi, 100)?></td>
														<td title="<?=$row_tindaklanjut->rekomendasi_deskripsi?>"><?=custom_echo($row_tindaklanjut->rekomendasi_deskripsi, 100)?></td>
														<td align="right"><?=rupiah($row_tindaklanjut->rekomendasi_nilai)?></td>
														<td><?=tanggal($row_tindaklanjut->tanggal)?></td>
														<td title="<?=$row_tindaklanjut->deskripsi?>"><?=custom_echo($row_tindaklanjut->deskripsi, 100)?></td>
														<td align="right"><b style="color: green;"><?=$row_tindaklanjut->currency?></b> <?=rupiah($row_tindaklanjut->nilai)?></td>
														<td align="center"><span class="badge badge-danger">Menunggu Penetapan Status</span></td>
														<td align="center"><a href="<?=site_url()?>tlhp/internal/tindaklanjut/<?=base64_encode($row_tindaklanjut->internal_tlhp_rekomendasi_id)?>/?tabs=<?=$row_tindaklanjut->id?>" class="btn bg-gradient-success btn-xs" title="Rincian Data"><i class="fa fa-arrow-right"></i></a></td>
													</tr>
													<?php
												}
												?>
											</tbody>
										</table>
										<?php
									}
									else
									{
										?>
										<div class="alert alert-warning alert-dismissible" style="background: antiquewhite;margin-top: 10px;">
											<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
											<p style="margin: 0;"><i class="icon fas fa-info"></i> Data Approval tidak tersedia</p>
										</div>
										<?php
									}
									?>
								</div>
							</div>
						</div>
					</div>
				</div> -->
				<div class="col-lg-4">
					<hr class="hr-dash">
				</div>
				<div class="col-lg-4">
					<center>
						<h5><b>Dashboard EKSTERNAL</b></h5>
					</center>
				</div>
				<div class="col-lg-4">
					<hr class="hr-dash">
				</div>
				
				<div class="col-lg-12 mb-3">
					<center>
						<h5><b style="background: #17a2b8;color: white;padding: 5px 10px;">STATUS PENGAJUAN TINDAK LANJUT HASIL PEMERIKSAAN</b></h5>
					</center>
				</div>
				<div class="col-lg-12 row mb-3">
					<div class="col-lg-6 row">
						<div class="col-lg-6">
							<div class="btn-group mb-1" style="width: -webkit-fill-available;">
								<button type="button" class="btn btn-default">1.</button>
								<a id="0" class="btn btn-default open-pengajuan-detail" value="button" style="width: 100%;text-align-last: left;"><b><?=COUNT($status_tl_0)?></b> Belum Diajukan</a>
							</div>
							<div class="btn-group mb-1" style="width: -webkit-fill-available;">
								<button type="button" class="btn btn-default">2.</button>
								<a id="1" class="btn btn-default open-pengajuan-detail" value="button" style="width: 100%;text-align-last: left;"><b><?=COUNT($status_tl_1)?></b> Telah Diajukan</a>
							</div>
							<div class="btn-group mb-1" style="width: -webkit-fill-available;">
								<button type="button" class="btn btn-default">3.</button>
								<a id="2" class="btn btn-default open-pengajuan-detail" value="button" style="width: 100%;text-align-last: left;"><b><?=COUNT($status_tl_2)?></b> Telah Diterima PIC</a>
							</div>
							<div class="btn-group mb-1" style="width: -webkit-fill-available;">
								<button type="button" class="btn btn-default">4.</button>
								<a id="3" class="btn btn-default open-pengajuan-detail" value="button" style="width: 100%;text-align-last: left;"><b><?=COUNT($status_tl_3)?></b> Verifikasi Oleh PIC</a>
							</div>
							<div class="btn-group mb-1" style="width: -webkit-fill-available;">
								<button type="button" class="btn btn-default">5.</button>
								<a id="4" class="btn btn-danger alert-box open-pengajuan-detail" style="width: 100%;text-align-last: left;color: white;"><b><?=COUNT($status_tl_4)?></b> Diajukan Ke APIP</a>
							</div>
							<div class="btn-group mb-1" style="width: -webkit-fill-available;">
								<button type="button" class="btn btn-default">6.</button>
								<a id="5" class="btn btn-default open-pengajuan-detail" value="button" style="width: 100%;text-align-last: left;"><b><?=COUNT($status_tl_5)?></b> Dikembalikan Oleh PIC</a>
							</div>
						</div>
						<div class="col-lg-6">
							<div class="btn-group mb-1" style="width: -webkit-fill-available;">
								<button type="button" class="btn btn-default">7.</button>
								<a id="6" class="btn btn-default open-pengajuan-detail" value="button" style="width: 100%;text-align-last: left;"><b><?=COUNT($status_tl_6)?></b> Telah Diterima APIP</a>
							</div>
							<div class="btn-group mb-1" style="width: -webkit-fill-available;">
								<button type="button" class="btn btn-default">8.</button>
								<a id="7" class="btn btn-default open-pengajuan-detail" value="button" style="width: 100%;text-align-last: left;"><b><?=COUNT($status_tl_7)?></b> Verifikasi Oleh APIP</a>
							</div>
							<div class="btn-group mb-1" style="width: -webkit-fill-available;">
								<button type="button" class="btn btn-default">9.</button>
								<a id="8" class="btn btn-default open-pengajuan-detail" value="button" style="width: 100%;text-align-last: left;"><b><?=COUNT($status_tl_8)?></b> Telah Ditetapkan Status TL</a>
							</div>
							<div class="btn-group mb-1" style="width: -webkit-fill-available;">
								<button type="button" class="btn btn-default">10.</button>
								<a id="9" class="btn btn-default open-pengajuan-detail" value="button" style="width: 100%;text-align-last: left;"><b><?=COUNT($status_tl_9)?></b> Diajukan Validasi BPK</a>
							</div>
							<div class="btn-group mb-1" style="width: -webkit-fill-available;">
								<button type="button" class="btn btn-default">11.</button>
								<a id="10" class="btn btn-default open-pengajuan-detail" value="button" style="width: 100%;text-align-last: left;"><b><?=COUNT($status_tl_10)?></b> Dikembalikan Oleh APIP</a>
							</div>
							<!-- <div class="btn-group mb-1" style="width: -webkit-fill-available;">
								<button type="button" class="btn btn-default">12.</button>
								<a id="11" class="btn btn-default open-pengajuan-detail" value="button" style="width: 100%;text-align-last: left;"><b><?=COUNT($status_tl_11)?></b> Proses Pengajuan Selesai</a>
							</div> -->
							<div class="btn-group mb-1" style="width: -webkit-fill-available;">
								<button type="button" class="btn btn-default">12.</button>
								<a id="12" class="btn btn-default open-pengajuan-detail" value="button" style="width: 100%;text-align-last: left;"><b><?=COUNT($status_tl_12)?></b> Telah Divalidasi BPK</a>
							</div>
						</div>
					</div>
					<div class="col-lg-6">
						<div id="chart_pengajuan_tl" style="height: 300px; width: 100%;"></div>
					</div>
				</div>
				
				<div class="col-lg-12">
					<center>
						<h5><b style="background: #17a2b8;color: white;padding: 5px 10px;">REKAP DATA KEMENTERIAN</b></h5>
					</center>
				</div>
				<div class="col-lg-12" style="overflow: auto;">
					<table class="table table-bordered table-sm mt-3">
						<thead>
							<tr style="background: #17a2b845;font-weight: 800;">
								<td align="center" style="border: 1px solid #ffffff;">TAHUN</td>
								<td align="center" style="border: 1px solid #ffffff;">LHP BPK</td>
								<td colspan="2" align="center" width="20%" style="border: 1px solid #ffffff;">REKOMENDASI</td>
								<td colspan="2" align="center" width="20%" style="border: 1px solid #ffffff;">TELAH SELESAI</td>
								<td colspan="2" align="center" width="20%" style="border: 1px solid #ffffff;">DALAM PROSES & BELUM DITINDAKLANJUTI</td>
								<td colspan="2" align="center" width="20%" style="border: 1px solid #ffffff;">CAPAIAN TL</td>
							</tr>
							<tr style="background: #17a2b845;">
								<td colspan="2" style="border: 1px solid white;"></td>
								<td align="center" style="border: 1px solid white;">Jumlah</td>
								<td align="center" style="border: 1px solid white;">Nilai</td>
								<td align="center" style="border: 1px solid white;">Jumlah</td>
								<td align="center" style="border: 1px solid white;">Nilai</td>
								<td align="center" style="border: 1px solid white;">Jumlah</td>
								<td align="center" style="border: 1px solid white;">Nilai</td>
								<td align="center" style="border: 1px solid white;">Jumlah</td>
								<td align="center" style="border: 1px solid white;">Nilai</td>
							</tr>
						</thead>
						<tbody>
							<?php
							if ($result_years) 
							{
								$total_lhp_bpk = 0;
								$total_lhp_rekomendasi_bpk_jumlah = 0;
								$total_lhp_rekomendasi_bpk_nilai = 0;
								$total_lhp_rekomendasi_bpk_selesai_jumlah = 0;
								$total_lhp_rekomendasi_bpk_selesai_nilai = 0;
								$total_lhp_rekomendasi_bpk_pending_jumlah = 0;
								$total_lhp_rekomendasi_bpk_pending_nilai = 0;
								$total_lhp_rekomendasi_bpk_persentase_jumlah = 0;
								$total_lhp_rekomendasi_bpk_persentase_nilai = 0;

								for ($i=0; $i < COUNT($result_years); $i++) 
								{ 
									$tahun = $result_years[$i];
									$lhp_bpk = $this->db->select("COUNT(*) as jumlah_rekomendasi")->from("z_audit_eksternal")->where("deleted",0)->where("tahun_audit",$tahun)->get()->row();

									$lhp_rekomendasi_bpk = $this->db->select("COUNT(a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi")->from("z_audit_eksternal_satker_rekomendasi a")->join("z_audit_eksternal_rekomendasi b","a.rekomendasi_id = b.id","LEFT")->join("z_audit_eksternal_temuan c","a.eksternal_temuan_id = c.id","LEFT")->join("z_audit_eksternal d","a.eksternal_id = d.id","LEFT")->where("a.deleted",0)->where("b.deleted",0)->where("c.deleted",0)->where("d.deleted",0)->where("d.tahun_audit",$tahun)->group_by("d.tahun_audit")->get()->row();

									$lhp_rekomendasi_bpk_selesai = $this->db->select("COUNT(a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi")->from("z_audit_eksternal_satker_rekomendasi a")->join("z_audit_eksternal_rekomendasi b","a.rekomendasi_id = b.id","LEFT")->join("z_audit_eksternal_temuan c","a.eksternal_temuan_id = c.id","LEFT")->join("z_audit_eksternal d","a.eksternal_id = d.id","LEFT")->where("a.status IN('3','4')")->where("a.deleted",0)->where("b.deleted",0)->where("c.deleted",0)->where("d.deleted",0)->where("d.tahun_audit",$tahun)->group_by("d.tahun_audit")->get()->row();

									$lhp_rekomendasi_bpk_pending = $this->db->select("COUNT(a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi")->from("z_audit_eksternal_satker_rekomendasi a")->join("z_audit_eksternal_rekomendasi b","a.rekomendasi_id = b.id","LEFT")->join("z_audit_eksternal_temuan c","a.eksternal_temuan_id = c.id","LEFT")->join("z_audit_eksternal d","a.eksternal_id = d.id","LEFT")->where("a.status IN('1','2')")->where("a.deleted",0)->where("b.deleted",0)->where("c.deleted",0)->where("d.deleted",0)->where("d.tahun_audit",$tahun)->group_by("d.tahun_audit")->get()->row();

									$lhp_rekomendasi_bpk_persentase_jumlah = round(($lhp_rekomendasi_bpk_selesai->jumlah_rekomendasi / $lhp_rekomendasi_bpk->jumlah_rekomendasi) * 100, 2);
									$lhp_rekomendasi_bpk_persentase_nilai = round(($lhp_rekomendasi_bpk_selesai->nilai_rekomendasi / $lhp_rekomendasi_bpk->nilai_rekomendasi) * 100, 2);

									$total_lhp_bpk += $lhp_bpk->jumlah_rekomendasi;
									$total_lhp_rekomendasi_bpk_jumlah += $lhp_rekomendasi_bpk->jumlah_rekomendasi;
									$total_lhp_rekomendasi_bpk_nilai += $lhp_rekomendasi_bpk->nilai_rekomendasi;
									$total_lhp_rekomendasi_bpk_selesai_jumlah += $lhp_rekomendasi_bpk_selesai->jumlah_rekomendasi;
									$total_lhp_rekomendasi_bpk_selesai_nilai += $lhp_rekomendasi_bpk_selesai->nilai_rekomendasi;
									$total_lhp_rekomendasi_bpk_pending_jumlah += $lhp_rekomendasi_bpk_pending->jumlah_rekomendasi;
									$total_lhp_rekomendasi_bpk_pending_nilai += $lhp_rekomendasi_bpk_pending->nilai_rekomendasi;
									?>
									<tr style="background-color: rgba(0,0,0,.05);">
										<td style="border: 1px solid white;font-weight: 800;" align="center"><?=$result_years[$i]?></td>
										<td style="border: 1px solid white;" align="center"><?=$lhp_bpk->jumlah_rekomendasi?></td>
										<td style="border: 1px solid white;" align="center"><?=rupiah($lhp_rekomendasi_bpk->jumlah_rekomendasi)?></td>
										<td style="border: 1px solid white;" align="center"><?=rupiah($lhp_rekomendasi_bpk->nilai_rekomendasi)?></td>
										<td style="border: 1px solid white;" align="center"><?=rupiah($lhp_rekomendasi_bpk_selesai->jumlah_rekomendasi)?></td>
										<td style="border: 1px solid white;" align="center"><?=rupiah($lhp_rekomendasi_bpk_selesai->nilai_rekomendasi)?></td>
										<td style="border: 1px solid white;" align="center"><?=rupiah($lhp_rekomendasi_bpk_pending->jumlah_rekomendasi)?></td>
										<td style="border: 1px solid white;" align="center"><?=rupiah($lhp_rekomendasi_bpk_pending->nilai_rekomendasi)?></td>
										<td style="border: 1px solid white;" align="center"><?=$lhp_rekomendasi_bpk_persentase_jumlah?>%</td>
										<td style="border: 1px solid white;" align="center"><?=$lhp_rekomendasi_bpk_persentase_nilai?>%</td>
									</tr>
									<?php
								}
								$total_lhp_rekomendasi_bpk_persentase_jumlah = round(($total_lhp_rekomendasi_bpk_selesai_jumlah / $total_lhp_rekomendasi_bpk_jumlah) * 100, 2);
								$total_lhp_rekomendasi_bpk_persentase_nilai = round(($total_lhp_rekomendasi_bpk_selesai_nilai / $total_lhp_rekomendasi_bpk_nilai) * 100, 2);
							}
							?>
						</tbody>
						<tfoot>
							<tr style="font-weight: 800;color: #17a2b8;background-color: rgba(0,0,0,.05);">
								<td align="center">TOTAL</td>
								<td align="center"><?=$total_lhp_bpk?></td>
								<td align="center"><?=rupiah($total_lhp_rekomendasi_bpk_jumlah)?></td>
								<td align="center"><?=rupiah($total_lhp_rekomendasi_bpk_nilai)?></td>
								<td align="center"><?=rupiah($total_lhp_rekomendasi_bpk_selesai_jumlah)?></td>
								<td align="center"><?=rupiah($total_lhp_rekomendasi_bpk_selesai_nilai)?></td>
								<td align="center"><?=rupiah($total_lhp_rekomendasi_bpk_pending_jumlah)?></td>
								<td align="center"><?=rupiah($total_lhp_rekomendasi_bpk_pending_nilai)?></td>
								<td align="center"><?=$total_lhp_rekomendasi_bpk_persentase_jumlah?>%</td>
								<td align="center"><?=$total_lhp_rekomendasi_bpk_persentase_nilai?>%</td>
							</tr>
						</tfoot>
					</table>
				</div>
				<div class="col-lg-12" style="margin-bottom: 10px;">
					<div class="container">
						<div id="slick-slider" class="card-deck">
							<?php
							if ($result_years) 
							{
								$no = 1;
								for ($i=0; $i < COUNT($result_years); $i++) 
								{ 
									$tahun = $result_years[$i];

									$lhp_rekomendasi_bpk_eselon1_chart = $this->db->select("COUNT(a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi, f.kode as eselon1")->from("z_audit_eksternal_satker_rekomendasi a")->join("z_audit_eksternal_rekomendasi b","a.rekomendasi_id = b.id","LEFT")->join("z_audit_eksternal_temuan c","a.eksternal_temuan_id = c.id","LEFT")->join("z_audit_eksternal d","a.eksternal_id = d.id","LEFT")->join("z_manajemen_auditee e","a.satker_id = e.id","LEFT")->join("z_manajemen_auditee f","e.esselon_id = f.id","LEFT")->where("a.deleted",0)->where("b.deleted",0)->where("c.deleted",0)->where("d.deleted",0)->where("d.tahun_audit",$tahun)->group_by("f.id")->get()->result();

									$lhp_rekomendasi_bpk = $this->db->select("COUNT(a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi")->from("z_audit_eksternal_satker_rekomendasi a")->join("z_audit_eksternal_rekomendasi b","a.rekomendasi_id = b.id","LEFT")->join("z_audit_eksternal_temuan c","a.eksternal_temuan_id = c.id","LEFT")->join("z_audit_eksternal d","a.eksternal_id = d.id","LEFT")->where("a.deleted",0)->where("b.deleted",0)->where("c.deleted",0)->where("d.deleted",0)->where("d.tahun_audit",$tahun)->group_by("d.tahun_audit")->get()->row();

									$lhp_rekomendasi_bpk_result = $this->db->select("a.eksternal_id, COUNT(a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi, d.judul")->from("z_audit_eksternal_satker_rekomendasi a")->join("z_audit_eksternal_rekomendasi b","a.rekomendasi_id = b.id","LEFT")->join("z_audit_eksternal_temuan c","a.eksternal_temuan_id = c.id","LEFT")->join("z_audit_eksternal d","a.eksternal_id = d.id","LEFT")->where("a.deleted",0)->where("b.deleted",0)->where("c.deleted",0)->where("d.deleted",0)->where("d.tahun_audit",$tahun)->group_by("d.id")->get()->result();
									?>
									<div>
										<div class="row">
											<div class="col-lg-6 mb-3">
												<div id="chart_eksternal1_<?=$tahun?>" style="height: 300px; width: 100%;"></div>
												<h6 style="font-weight: 800;color: #ff6384;margin-top: 10px;">Terdiri dari <?=$lhp_rekomendasi_bpk->jumlah_rekomendasi?> Rekomendasi senilai Rp. <?=rupiah($lhp_rekomendasi_bpk->nilai_rekomendasi)?></h6>
											</div>
											<div class="col-lg-6">
												<div style="padding: 1.25rem;">
													<h5 style="font-weight: 800;color: #215182;"><u>LHP Tahun <?=$tahun?></u></h5>
													<?php
													foreach ($lhp_rekomendasi_bpk_result as $row) 
													{
														$lhp_rekomendasi_bpk_eselon1 = $this->db->select("f.kode as eselon1")->from("z_audit_eksternal_satker_rekomendasi a")->join("z_audit_eksternal_rekomendasi b","a.rekomendasi_id = b.id","LEFT")->join("z_audit_eksternal_temuan c","a.eksternal_temuan_id = c.id","LEFT")->join("z_audit_eksternal d","a.eksternal_id = d.id","LEFT")->join("z_manajemen_auditee e","a.satker_id = e.id","LEFT")->join("z_manajemen_auditee f","e.esselon_id = f.id","LEFT")->where("a.deleted",0)->where("b.deleted",0)->where("c.deleted",0)->where("d.deleted",0)->where("d.id",$row->eksternal_id)->where("d.tahun_audit",$tahun)->group_by("f.id")->order_by("f.kode")->get()->result();
														?>
														<ul style="padding-left: 15px;margin-bottom: 0px;">
															<li>
																<b style="font-weight: 800;color: #215182;">
																	<?=$row->judul?>
																	<?php
																	if ($lhp_rekomendasi_bpk_eselon1) 
																	{
																		foreach ($lhp_rekomendasi_bpk_eselon1 as $row_eselon)
																		{
																			$data_eselon[$tahun.'-'.$row->eksternal_id][] = $row_eselon->eselon1;
																		}
																		$impEselon = implode(", ", $data_eselon[$tahun.'-'.$row->eksternal_id]);
																		?>
																		(<?=$impEselon?>)
																		<?php
																	}
																	?>
																</b>
																<br>
																<span style="color: #215182;">(<?=$row->jumlah_rekomendasi?> Rekomendasi<?php if(($row->nilai_rekomendasi * 1) > 0) { echo " Rp. ".rupiah($row->nilai_rekomendasi); } ?>)</span>
															</li>
														</ul>
														<?php
													}
													?>
												</div>
											</div>									
										</div>
									</div>
									<?php
									$no++;
								}
							}
							?>
						</div>
					</div>
				</div>
				<div class="col-lg-12">
					<center>
						<h5><b style="background: #17a2b8;color: white;padding: 5px 10px;">PROGRES PENYELESAIAN TINDAK LANJUT</b></h5>
					</center>
				</div>
				<div class="col-lg-12 mt-3">
					<div class="row">
						<div class="col-lg-7" style="margin-bottom: 20px;font-size: 14px;">
							<div class="container">
								<div id="slick-slider-2" class="card-deck">
									<?php
									for ($i=0; $i < COUNT($result_years); $i++) 
									{ 
										$tahun = $result_years[$i];
										$lhp_rekomendasi_bpk_eselon1 = $this->db->select("f.kode as eselon1, f.id as eselon_id")->from("z_audit_eksternal_satker_rekomendasi a")->join("z_audit_eksternal_rekomendasi b","a.rekomendasi_id = b.id","LEFT")->join("z_audit_eksternal_temuan c","a.eksternal_temuan_id = c.id","LEFT")->join("z_audit_eksternal d","a.eksternal_id = d.id","LEFT")->join("z_manajemen_auditee e","a.satker_id = e.id","LEFT")->join("z_manajemen_auditee f","e.esselon_id = f.id","LEFT")->where("a.deleted",0)->where("b.deleted",0)->where("c.deleted",0)->where("d.deleted",0)->where("d.tahun_audit",$tahun)->group_by("f.id")->order_by("f.kode")->get()->result();
										?>
										<div>
											<div class="row">
												<div class="col-lg-12" style="padding: 0px 20px;">
													<h6 style="font-weight: 800;color: #215182;border-bottom: 1px solid #215182;">Tindak Lanjut LHP <?=$tahun?></h6>
													<div style="padding: 10px;border-radius: 10px;background: #e9f3fd;margin-bottom: 20px;">
														<?php
														foreach ($lhp_rekomendasi_bpk_eselon1 as $row) 
														{
															if ($row->eselon1 != '') 
															{
																$lhp_rekomendasi_tl = $this->db->select("COUNT(a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi")->from("z_audit_eksternal_satker_rekomendasi a")->join("z_audit_eksternal_rekomendasi b","a.rekomendasi_id = b.id","LEFT")->join("z_audit_eksternal_temuan c","a.eksternal_temuan_id = c.id","LEFT")->join("z_audit_eksternal d","a.eksternal_id = d.id","LEFT")->join("z_manajemen_auditee e","a.satker_id = e.id","LEFT")->join("z_manajemen_auditee f","e.esselon_id = f.id","LEFT")->where("a.deleted",0)->where("b.deleted",0)->where("c.deleted",0)->where("d.deleted",0)->where("d.tahun_audit",$tahun)->where("f.id",$row->eselon_id)->group_by("f.id")->get()->row();

																$lhp_rekomendasi_tl_selesai = $this->db->select("COUNT(a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi")->from("z_audit_eksternal_satker_rekomendasi a")->join("z_audit_eksternal_rekomendasi b","a.rekomendasi_id = b.id","LEFT")->join("z_audit_eksternal_temuan c","a.eksternal_temuan_id = c.id","LEFT")->join("z_audit_eksternal d","a.eksternal_id = d.id","LEFT")->join("z_manajemen_auditee e","a.satker_id = e.id","LEFT")->join("z_manajemen_auditee f","e.esselon_id = f.id","LEFT")->where("a.status",4)->where("a.deleted",0)->where("b.deleted",0)->where("c.deleted",0)->where("d.deleted",0)->where("d.tahun_audit",$tahun)->where("f.id",$row->eselon_id)->group_by("f.id")->get()->row();

																$lhp_rekomendasi_tl_pending = $this->db->select("COUNT(a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi")->from("z_audit_eksternal_satker_rekomendasi a")->join("z_audit_eksternal_rekomendasi b","a.rekomendasi_id = b.id","LEFT")->join("z_audit_eksternal_temuan c","a.eksternal_temuan_id = c.id","LEFT")->join("z_audit_eksternal d","a.eksternal_id = d.id","LEFT")->join("z_manajemen_auditee e","a.satker_id = e.id","LEFT")->join("z_manajemen_auditee f","e.esselon_id = f.id","LEFT")->where("a.status !=",4)->where("a.deleted",0)->where("b.deleted",0)->where("c.deleted",0)->where("d.deleted",0)->where("d.tahun_audit",$tahun)->where("f.id",$row->eselon_id)->group_by("f.id")->get()->row();

																if ($lhp_rekomendasi_tl->jumlah_rekomendasi > 0) 
																{
																	$jumlah_rekomendasi = $lhp_rekomendasi_tl->jumlah_rekomendasi;
																}
																else
																{
																	$jumlah_rekomendasi = 0;
																}

																if ($lhp_rekomendasi_tl_selesai->jumlah_rekomendasi > 0) 
																{
																	$jumlah_rekomendasi_selesai = $lhp_rekomendasi_tl_selesai->jumlah_rekomendasi;
																}
																else
																{
																	$jumlah_rekomendasi_selesai = 0;
																}

																if ($lhp_rekomendasi_tl_pending->jumlah_rekomendasi > 0) 
																{
																	$jumlah_rekomendasi_pending = $lhp_rekomendasi_tl_pending->jumlah_rekomendasi;
																}
																else
																{
																	$jumlah_rekomendasi_pending = 0;
																}

																$lhp_rekomendasi_tl_persentase_jumlah = round(($jumlah_rekomendasi_selesai / $jumlah_rekomendasi) * 100, 2);

																?>
																<ul style="padding-left: 20px;margin-bottom: 0px;">
																	<li>
																		<b style="font-weight: 800;color: #215182;">
																			<?=$row->eselon1?>
																		</b>
																		<br>
																		<span style="color: #215182;">
																			<?=$jumlah_rekomendasi_selesai?> Selesai (<?=$lhp_rekomendasi_tl_persentase_jumlah?>%), <?=$jumlah_rekomendasi_pending?> Belum Sesuai
																		</span>
																	</li>
																</ul>
																<?php
															}
														}
														?>
													</div>
												</div>
											</div>
										</div>
										<?php
									}
									?>
								</div>
							</div>
						</div>
						<div class="col-lg-5">
							<div id="chart_eksternal2" style="height: 400px; width: 100%;"></div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<div id="floatmenu" class="label label-inverse">  
	<button type="button" class="btn btn-block bg-gradient-navy" data-toggle="modal" data-target="#modal-filter" title="Filter" ><i class="fa fa-filter"></i></button>
	<?php
	if ($this->auth->user_id() == 582) 
	{
		?>
		<button type="button" class="btn btn-block bg-gradient-navy" id="cetak-dashboard" title="Cetak Dashboard" ><i class="fa fa-print"></i></button>
		<?php
	}
	?>
</div>
<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.5.0-beta4/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.5.0-beta4/html2canvas.js"></script>
<?php
$lhp_rekomendasi_bpk_eselon1_chart2 = $this->db->select("COUNT(a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi, f.kode as eselon1, f.id as eselon_id")->from("z_audit_eksternal_satker_rekomendasi a")->join("z_audit_eksternal_rekomendasi b","a.rekomendasi_id = b.id","LEFT")->join("z_audit_eksternal_temuan c","a.eksternal_temuan_id = c.id","LEFT")->join("z_audit_eksternal d","a.eksternal_id = d.id","LEFT")->join("z_manajemen_auditee e","a.satker_id = e.id","LEFT")->join("z_manajemen_auditee f","e.esselon_id = f.id","LEFT")->where("a.deleted",0)->where("b.deleted",0)->where("c.deleted",0)->where("d.deleted",0)->where("d.tahun_audit >= '$tahun_awal' AND d.tahun_audit <= '$tahun_akhir'")->group_by("f.id")->order_by("f.kode")->get()->result();
?>
<script type="text/javascript">
	$(document).ready(function () {
		$('#cetak-dashboard').bind('click', function(e) {
			e.preventDefault();
			html2canvas(document.querySelector("#chart_eksternal3")).then(canvas => {  
				var chart1 = canvas.toDataURL();
				console.log(chart1);
			});
			// window.open("<?php echo site_url();?>tlhp/dashboard/sekretariat_cetak","_blank");
		});

		// Section 1
		$('.open-pengajuan-detail').bind('click', function(e) {
			var status = $(this).attr("id");
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>tlhp/dashboard/tindaklanjut_pemantauan_eksternal_status/'+btoa(status)+'/<?=base64_encode(' ')?>/<?=base64_encode(' ')?>/<?=base64_encode("ALL")?>/<?=base64_encode("ALL")?>',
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

		var chart_pengajuan_tl = new CanvasJS.Chart("chart_pengajuan_tl", {
			exportEnabled: false,
			animationEnabled: true,
			legend:{
				cursor: "pointer",
				itemclick: explodePie
			},
			data: [{
				type: "pie",
				showInLegend: true,
				toolTipContent: "{name}: <strong>{y}</strong>",
				indexLabel: "{name} - {y}",
				dataPoints: [
				<?php
				foreach ($status_tl_group as $row) 
				{
					if ($row->status == 0) 
					{
						$status_tl = 'Belum Diajukan';
					}
					else if ($row->status == 1) 
					{
						$status_tl = 'Telah Diajukan';
					}
					else if ($row->status == 2) 
					{
						$status_tl = 'Telah Diterima PIC';
					}
					else if ($row->status == 3) 
					{
						$status_tl = 'Verifikasi Oleh PIC';
					}
					else if ($row->status == 4) 
					{
						$status_tl = 'Diajukan Ke APIP';
					}
					else if ($row->status == 5) 
					{
						$status_tl = 'Dikembalikan Oleh PIC';
					}
					else if ($row->status == 6) 
					{
						$status_tl = 'Telah Diterima APIP';
					}
					else if ($row->status == 7) 
					{
						$status_tl = 'Verifikasi Oleh APIP';
					}
					else if ($row->status == 8) 
					{
						$status_tl = 'Telah Ditetapkan Status TL';
					}
					else if ($row->status == 9) 
					{
						$status_tl = 'Diajukan Validasi BPK';
					}
					else if ($row->status == 10) 
					{
						$status_tl = 'Dikembalikan Oleh APIP';
					}
					else if ($row->status == 11) 
					{
						$status_tl = 'Proses Pengajuan Selesai';
					}
					else 
					{
						$status_tl = 'Belum Diajukan';
					}

					if ($row->status != 11) 
					{

						?>
						{ y: <?=$row->jumlah?>, name: "<?=$status_tl?>", exploded: true },
						<?php
					}
				}
				?>
				]
			}]
		});
		chart_pengajuan_tl.render();

		function explodePie (e) {
			if(typeof (e.dataSeries.dataPoints[e.dataPointIndex].exploded) === "undefined" || !e.dataSeries.dataPoints[e.dataPointIndex].exploded) {
				e.dataSeries.dataPoints[e.dataPointIndex].exploded = true;
			} else {
				e.dataSeries.dataPoints[e.dataPointIndex].exploded = false;
			}
			e.chart_pengajuan_tl.render();
		}

		// End Section 1

		$('#slick-slider').slick({
			dots: true,
			slidesToShow: 1,
			slidesToScroll: 1,
			autoplay: true,
			autoplaySpeed: 3000,
		});

		$('#slick-slider-2').slick({
			dots: true,
			slidesToShow: 2,
			slidesToScroll: 1,
			autoplay: true,
			autoplaySpeed: 3000,
		});

		oTable = $("#datatable-tl1").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
			'colvis',
			],
		});

		oTable = $("#datatable-tl2").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
			'colvis',
			],
		});

		var chart_eksternal2 = new CanvasJS.Chart("chart_eksternal2", {
			animationEnabled: true,
			title:{
				text: "Total Tindak Lanjut LHP <?=$tahun_awal?> - <?=$tahun_akhir?> Kementrans",
				fontFamily: "arial black",
				fontColor: "#695A42",
				fontSize: 12
			},
			toolTip: {
				shared: true,
				content: toolTipContent
			},
			data: [{
				type: "stackedColumn",
				showInLegend: true,
				color: "#20c997",
				name: "Selesai",
				yValueFormatString: "#",
				indexLabel: "{y}",
				dataPoints: [
				<?php
				foreach ($lhp_rekomendasi_bpk_eselon1_chart2 as $row) 
				{
					$lhp_rekomendasi_bpk_selesai = $this->db->select("COUNT(a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi")->from("z_audit_eksternal_satker_rekomendasi a")->join("z_audit_eksternal_rekomendasi b","a.rekomendasi_id = b.id","LEFT")->join("z_audit_eksternal_temuan c","a.eksternal_temuan_id = c.id","LEFT")->join("z_audit_eksternal d","a.eksternal_id = d.id","LEFT")->join("z_manajemen_auditee e","a.satker_id = e.id","LEFT")->join("z_manajemen_auditee f","e.esselon_id = f.id","LEFT")->where("a.status",4)->where("a.deleted",0)->where("b.deleted",0)->where("c.deleted",0)->where("d.deleted",0)->where("f.id",$row->eselon_id)->where("d.tahun_audit >= '$tahun_awal' AND d.tahun_audit <= '$tahun_akhir'")->group_by("f.id")->get()->row();
					if ($lhp_rekomendasi_bpk_selesai) 
					{
						$jumlah_rekomendasi = $lhp_rekomendasi_bpk_selesai->jumlah_rekomendasi;
					}
					else
					{
						$jumlah_rekomendasi = 0;
					}

					if ($row->eselon1 != '') 
					{
						?>
						{ y: <?=$jumlah_rekomendasi?>, label: "<?=$row->eselon1?>" },
						<?php
					}
				}
				?>
				]
			},
			{        
				type: "stackedColumn",
				showInLegend: true,
				name: "Belum Sesuai",
				color: "#f34848",
				yValueFormatString: "#",
				indexLabel: "{y}",
				dataPoints: [
				<?php
				foreach ($lhp_rekomendasi_bpk_eselon1_chart2 as $row) 
				{
					$lhp_rekomendasi_bpk_pending = $this->db->select("COUNT(a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi")->from("z_audit_eksternal_satker_rekomendasi a")->join("z_audit_eksternal_rekomendasi b","a.rekomendasi_id = b.id","LEFT")->join("z_audit_eksternal_temuan c","a.eksternal_temuan_id = c.id","LEFT")->join("z_audit_eksternal d","a.eksternal_id = d.id","LEFT")->join("z_manajemen_auditee e","a.satker_id = e.id","LEFT")->join("z_manajemen_auditee f","e.esselon_id = f.id","LEFT")->where("a.status !=",4)->where("a.deleted",0)->where("b.deleted",0)->where("c.deleted",0)->where("d.deleted",0)->where("f.id",$row->eselon_id)->where("d.tahun_audit >= '$tahun_awal' AND d.tahun_audit <= '$tahun_akhir'")->group_by("f.id")->get()->row();
					if ($lhp_rekomendasi_bpk_pending) 
					{
						$jumlah_rekomendasi = $lhp_rekomendasi_bpk_pending->jumlah_rekomendasi;
					}
					else
					{
						$jumlah_rekomendasi = 0;
					}

					if ($row->eselon1 != '') 
					{
						?>
						{ y: <?=$jumlah_rekomendasi?>, label: "<?=$row->eselon1?>" },
						<?php
					}
				}
				?>
				]
			},
			{
				type: "line",  
				name: "Total:",
				yValueFormatString: "#",              
				color: "transparent",
				indexLabel: "{y}",
				toolTipContent: null,
				dataPoints: []
			}]
		});

		for(var i = 0; i < chart_eksternal2.options.data[0].dataPoints.length; i++) {
			chart_eksternal2.options.data[2].dataPoints.push({
				label: chart_eksternal2.options.data[0].dataPoints[i].label, 
				y: chart_eksternal2.options.data[0].dataPoints[i].y + chart_eksternal2.options.data[1].dataPoints[i].y
			});
		}

		chart_eksternal2.render();

		function toolTipContent(e) {
			var str = "";
			var total = 0;
			var str2, str3;
			for (var i = 0; i < e.entries.length; i++){
				var  str1 = "<span style= \"color:"+e.entries[i].dataSeries.color + "\"> "+e.entries[i].dataSeries.name+"</span>: <strong>"+e.entries[i].dataPoint.y+"</strong><br/>";
				total = e.entries[i].dataPoint.y + total;
				str = str.concat(str1);
			}
			str2 = "<span style = \"color:DodgerBlue;\"><strong>"+e.entries[0].dataPoint.label+"</strong></span><br/>";
			total = Math.round(total * 100) / 100;
			return (str2.concat(str));
		}
	});
</script>
<?php
if ($result_years) 
{
	$no = 1;
	for ($i=0; $i < COUNT($result_years); $i++) 
	{ 
		$tahun = $result_years[$i];

		$lhp_rekomendasi_bpk_eselon1_chart = $this->db->select("COUNT(a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi, f.kode as eselon1")->from("z_audit_eksternal_satker_rekomendasi a")->join("z_audit_eksternal_rekomendasi b","a.rekomendasi_id = b.id","LEFT")->join("z_audit_eksternal_temuan c","a.eksternal_temuan_id = c.id","LEFT")->join("z_audit_eksternal d","a.eksternal_id = d.id","LEFT")->join("z_manajemen_auditee e","a.satker_id = e.id","LEFT")->join("z_manajemen_auditee f","e.esselon_id = f.id","LEFT")->where("a.deleted",0)->where("b.deleted",0)->where("c.deleted",0)->where("d.deleted",0)->where("d.tahun_audit",$tahun)->group_by("f.id")->get()->result();

		$lhp_rekomendasi_bpk = $this->db->select("COUNT(a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi")->from("z_audit_eksternal_satker_rekomendasi a")->join("z_audit_eksternal_rekomendasi b","a.rekomendasi_id = b.id","LEFT")->join("z_audit_eksternal_temuan c","a.eksternal_temuan_id = c.id","LEFT")->join("z_audit_eksternal d","a.eksternal_id = d.id","LEFT")->where("a.deleted",0)->where("b.deleted",0)->where("c.deleted",0)->where("d.deleted",0)->where("d.tahun_audit",$tahun)->group_by("d.tahun_audit")->get()->row();

		$lhp_rekomendasi_bpk_result = $this->db->select("a.eksternal_id, COUNT(a.id) as jumlah_rekomendasi, SUM(a.nilai) as nilai_rekomendasi, d.judul")->from("z_audit_eksternal_satker_rekomendasi a")->join("z_audit_eksternal_rekomendasi b","a.rekomendasi_id = b.id","LEFT")->join("z_audit_eksternal_temuan c","a.eksternal_temuan_id = c.id","LEFT")->join("z_audit_eksternal d","a.eksternal_id = d.id","LEFT")->where("a.deleted",0)->where("b.deleted",0)->where("c.deleted",0)->where("d.deleted",0)->where("d.tahun_audit",$tahun)->group_by("d.id")->get()->result();
		?>
		<script type="text/javascript">
			$(document).ready(function () {
				var chart_eksternal1_<?=$tahun?> = new CanvasJS.Chart("chart_eksternal1_<?=$tahun?>", {
					animationEnabled: true,
					title:{
						text: "<?=$tahun?>",
						verticalAlign: "center",
						dockInsidePlotArea: true,
						fontColor: "#ff6384",
						fontSize: 36,
						fontFamily: "arial"
					},
					legend:{
						cursor: "pointer",
						itemclick: explodePie
					},
					data: [{
						type: "doughnut",
						showInLegend: true,
						toolTipContent: "{name}: <strong>{y}%</strong>",
						indexLabel: "{name} - {y}%",
						dataPoints: [
						<?php
						foreach ($lhp_rekomendasi_bpk_eselon1_chart as $row) 
						{
							$total_persentase = round(($row->jumlah_rekomendasi / $lhp_rekomendasi_bpk->jumlah_rekomendasi) * 100, 2);
							?>
							{ y: <?=$total_persentase?>, name: "<?=$row->eselon1?>", exploded: true },
							<?php
						}
						?>
						]
					}]
				});
				chart_eksternal1_<?=$tahun?>.render();

				function explodePie (e) {
					if(typeof (e.dataSeries.dataPoints[e.dataPointIndex].exploded) === "undefined" || !e.dataSeries.dataPoints[e.dataPointIndex].exploded) {
						e.dataSeries.dataPoints[e.dataPointIndex].exploded = true;
					} else {
						e.dataSeries.dataPoints[e.dataPointIndex].exploded = false;
					}
					e.chart_eksternal1_<?=$tahun?>.render();
				}
			});
		</script>
		<?php
		$no++;
	}
}
?>
<div class="modal fade" id="modal-filter">
	<div class="modal-dialog">
		<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
		<div class="modal-content bg-default">
			<div class="modal-header">
				<h4 class="modal-title">Filter Dashboard</h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-sm-6">
						<div class="form-group">
							<label>Tahun Awal</label>
							<?=form_dropdown('tahun_awal',$list_tahun,set_value('tahun_awal',isset($default['tahun_awal']) ? $default['tahun_awal'] : $tahun_awal),'', "id='tahun_awal' class='form-control select2' style='width: 100%;' required")?>
						</div>
					</div>
					<div class="col-sm-6">
						<div class="form-group">
							<label>Tahun Akhir</label>
							<?=form_dropdown('tahun_akhir',$list_tahun,set_value('tahun_akhir',isset($default['tahun_akhir']) ? $default['tahun_akhir'] : $tahun_akhir),'', "id='tahun_akhir' class='form-control select2' style='width: 100%;' required")?>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<button type="button" class="btn btn-info" data-dismiss="modal">Close</button>
				<button type="submit" value="cari" name="cari" id="cari" class="btn btn-info">Cari <i class="fa fa-search"></i></button>
			</div>
		</div>
		<?php echo form_close()?>
	</div>
</div>
<?php
if ($tindaklanjut_eksternal_approval) 
{
	?>
	<div class="csslider alert-box">
		<div class="exit close-alert" title="Tutup">
			<span class="badge badge-danger"><?=COUNT($tindaklanjut_eksternal_approval)?></span> Close <i class="fa fa-times"></i>
		</div>
		<?php
		$no_alert = 1;
		foreach ($tindaklanjut_eksternal_approval as $row) 
		{
			if ($no_alert == 1) 
			{
				$checked = 'checked';
			}
			else
			{
				$checked = '';
			}
			?>
			<input type="radio" name="slides" id="slides_<?=$no_alert?>" <?=$checked?> />
			<?php
			$no_alert++;
		}
		?>
		<ul>
			<?php
			$no_alert = 1;
			foreach ($tindaklanjut_eksternal_approval as $row) 
			{
				$this->db->select("*", false);
				$this->db->from("z_audit_eksternal_lampiran");
				$this->db->where("kategori", "TINDAKLANJUT");
				$this->db->where("kode", $row->id);
				$this->db->where("deleted", 0);
				$lampiran = $this->db->get()->result();
				?>
				<li>
					<center>
						<h5 style="font-size: 14px;background: white;font-weight: 800;padding: 10px;color: red;"><i class="fa fa-info-circle mr-1"></i> Approval Alert (Pemantauan TL)</h5>
					</center>
					<div class="row ">
						<div class="col-sm-12" style="height: 350px;max-height: 350px;overflow: auto;">
							<i class="fa fa-building"></i> <?=$row->obrik?>
							<br>
							<br>
							<u>Temuan</u>
							<br>
							<span title="<?=strip_tags($row->temuan_deskripsi)?>"><?=custom_echo(strip_tags($row->temuan_deskripsi), 150)?></span>

							<br>
							<br>
							<u>Rekomendasi</u>
							<?php
							if ($row->rekomendasi_nilai > 0) 
							{
								echo " (<i><b>Rp. ".rupiah($row->rekomendasi_nilai)."</b></i>)";
							}
							?>
							<br>
							<span title="<?=strip_tags($row->rekomendasi_deskripsi)?>"><?=custom_echo(strip_tags($row->rekomendasi_deskripsi), 150)?></span>

							<br>
							<br>
							<u>Tindak Lanjut</u>
							<?php
							if ($row->nilai > 0) 
							{
								echo " (<i><b>".$row->currency.". ".rupiah($row->nilai)."</b></i>)";
							}
							?>
							<?php
							if ($row->tanggal != null) 
							{
								echo " - ".tanggal($row->tanggal);
							}
							?>
							<br>
							<span title="<?=strip_tags($row->deskripsi)?>"><?=custom_echo(strip_tags($row->deskripsi), 160)?></span>

							
							<?php
							if ($lampiran) 
							{
								echo "<br><br>";
								foreach ($lampiran as $row_lampiran) 
								{
									$open_file = 'href="'.base_url().'uploads/lampiran/tlhp/'.$row_lampiran->file_pendukung.'" target="_blank" ';
									?>
									<span id="space-lampiran-<?=$row_lampiran->id?>">
										<i class="fa fa-paperclip fcyellow"></i> <a class="fcyellow" <?=$open_file?> title="<?=$row_lampiran->file_pendukung?>"><?=custom_echo($row_lampiran->file_pendukung, 40)?></a>
										<br>
									</span>
									<?php
								}
								echo "<br>";
							}
							else
							{
								echo "<br><br>";
							}
							?>
							<span class="badge badge-warning">Menunggu Reviu ITJEN</span>
							<br>
							<br>
						</div>
						<div class="col-sm-6">
							<a href="#" class="btn bg-gradient-primary btn-xs action-terima-<?=$row->id?>" title="Terima" style="width: 100%;">Terima</a>
						</div>
						<div class="col-sm-6">
							<a href="#" id="<?=$row->id?>:<?=$row->rekomendasi_satker_id?>" data-toggle="modal" data-target="#modal-alasan" class="btn bg-gradient-danger btn-xs kembalikan" title="Kembalikan" style="width: 100%;">Kembalikan</a>
						</div>
					</div>
				</li>
				<script type="text/javascript">
					$('.action-terima-<?=$row->id?>').bind('click', function(e) {
						e.preventDefault();
						window.location.replace("<?php echo site_url();?>tlhp/eksternal/save_tindaklanjut_status/<?=base64_encode($row->id)?>/<?=base64_encode($row->rekomendasi_satker_id)?>/<?=base64_encode(6)?>/<?=base64_encode('Diterima')?>/<?=base64_encode('Tindak lanjut telah diterima oleh ITJEN')?>/<?=base64_encode('')?>");
					});
				</script>
				<?php
				$no_alert++;
			}
			?>
		</ul>
		<div class="arrows">
			<?php
			$no_alert = 1;
			foreach ($tindaklanjut_eksternal_approval as $row) 
			{
				?>
				<label for="slides_<?=$no_alert?>"></label>
				<?php
				$no_alert++;
			}
			?>
		</div>
		<div class="navigation">
			<div>
				<?php
				$no_alert = 1;
				foreach ($tindaklanjut_eksternal_approval as $row) 
				{
					?>
					<label for="slides_<?=$no_alert?>"></label>
					<?php
					$no_alert++;
				}
				?>
			</div>
		</div>
	</div>

	<div class="modal fade" id="modal-alasan">
		<div class="modal-dialog">
			<div class="modal-content bg-default">
				<div class="modal-header">
					<h4 class="modal-title">Alasan Dikembalikan</h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-sm-12">
							<div class="form-group">
								<input type="hidden" name="rekomendasi_satker_id" id="rekomendasi_satker_id" value="0">
								<input type="hidden" name="tindaklanjut_id" id="tindaklanjut_id" value="0">
								<textarea id="catatan" class="form-control" placeholder="Alasan Dikembalikan"></textarea>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer justify-content-between">
					<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
					<button type="button" value="kembalikan" name="kembalikan" id="kembalikan" class="btn btn-danger">Kembalikan <i class="fa fa-times"></i></button>
				</div>
			</div>
		</div>
	</div>
	<script type="text/javascript">
		$('body').on('click', '.close-alert', function () {
			$('.csslider').hide();
		});

		$('body').on('click', '.kembalikan', function () {
			var id = $(this).attr('id');
			var exId = id.split(":");
			$('#rekomendasi_satker_id').val(exId[1]);
			$('#tindaklanjut_id').val(exId[0]);
			$('#catatan').focus();
			$('#catatan').val('');
		});

		$('body').on('click', '#kembalikan', function () {
			var rekomendasi_satker_id = $('#rekomendasi_satker_id').val();
			var tindaklanjut_id = $('#tindaklanjut_id').val();
			var alasan = $('#catatan').val();
			if (alasan == '') 
			{
				alert("Alasan dikembalikan tidak boleh kosong");
				$('#catatan').focus();
			}
			else
			{
				var setuju = confirm('Anda yakin tindak lanjut ini akan dikembalikan ke satker?');
				if(setuju==true)
				{
					window.location.replace("<?php echo site_url();?>tlhp/eksternal/save_tindaklanjut_status/"+btoa(tindaklanjut_id)+"/"+btoa(rekomendasi_satker_id)+"/<?=base64_encode(10)?>/<?=base64_encode('Dikembalikan')?>/<?=base64_encode('Tindak lanjut telah dikembalikan oleh ITJEN')?>/"+btoa(alasan));
				}
			}
		});
	</script>
	<?php
}
?>
<style type="text/css">

	.main-sidebar {
        position: fixed !important;
        height: 100vh !important;
        overflow-y: auto !important;
    }
	
	/* ======= STYLE BAWAAN YANG DIPERTAHANKAN ======= */
	.text-overflow { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
	article.breadcrumbs { display: none; }
	.fcgrey-light { color:#ccc; }
	.toast { opacity: 1; }

	/* ======= MODERNISASI UI & ANIMASI (DARI SEKRETARIAT) ======= */
	
	::-webkit-scrollbar { width: 8px; height: 8px; }
	::-webkit-scrollbar-track { background: #f1f5f9; border-radius: 4px; }
	::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 4px; }
	::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

	.card-outline-tabs { border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.05); border-radius: 12px; }
	.card-primary.card-outline-tabs>.card-header a.active { border-top: 4px solid #17a2b8; border-radius: 10px 10px 0 0; }
	.nav-tabs .nav-link { font-weight: 700; letter-spacing: 0.5px; padding: 12px 25px; transition: all 0.3s ease; }
	.nav-tabs .nav-link.active { color: #17a2b8 !important; background-color: #fff; }
	.nav-tabs .nav-link:hover:not(.active) { color: #17a2b8; background: #f8f9fa; border-radius: 10px 10px 0 0; }

	.info-box { border-radius: 12px; border: none; box-shadow: 0 4px 12px rgba(0,0,0,0.06); transition: transform 0.3s ease, box-shadow 0.3s ease; }
	.info-box:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.15); }
	.info-box-text { font-weight: 800; font-size: 15px; letter-spacing: 0.5px; }

	.btn-group { margin-bottom: 8px !important; box-shadow: 0 2px 6px rgba(0,0,0,0.03); border-radius: 8px; }
	.btn-group .btn { border: 1px solid #f1f1f1; background: #fff; transition: all 0.2s ease; border-radius: 8px !important; }
	.btn-group .btn:hover { background: #f8f9fa; transform: translateX(4px); border-color: #17a2b8; color: #17a2b8; }
	.btn-group .btn-danger.alert-box { background: #dc3545; color: white !important; border:none; animation: pulse 2s infinite; }
	.btn-group .btn-default.w18 { background: #f8f9fa; font-weight: 800; color: #444; border-right: none; }

	.table { background: #fff; border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: none; }
	.table thead tr:first-child td { background: linear-gradient(135deg, #17a2b8, #117a8b) !important; color: white; border: none; font-weight: 600; letter-spacing: 0.5px; }
	.table thead tr:nth-child(2) td { background: #e0f3f6 !important; font-weight: 800; border-color: #bee5eb !important; color: #0c5460; }
	.table tbody tr { transition: background 0.2s; }
	.table tbody tr:hover { background-color: #f1f8fa !important; }

	center h5 b { border-radius: 25px; box-shadow: 0 4px 10px rgba(23, 162, 184, 0.4); padding: 8px 25px !important; font-size: 15px; letter-spacing: 1px; display: inline-block; }
	hr.hr-dash { border-top: 2px dashed #cbd5e1; margin-top: 1.5rem; }

	@keyframes pulse {
		0% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0.6); }
		70% { box-shadow: 0 0 0 10px rgba(220, 53, 69, 0); }
		100% { box-shadow: 0 0 0 0 rgba(220, 53, 69, 0); }
	}

	#slick-slider .col-lg-6:nth-child(2) > div,
	#slick-slider-2 > div > div > div.col-lg-12 > div { background: #f8fafc !important; border: 1px solid #e2e8f0; border-radius: 12px !important; box-shadow: 0 4px 15px rgba(0,0,0,0.02); padding: 20px !important; }
	#slick-slider h5 u { text-decoration: none !important; border-bottom: 3px solid #17a2b8; padding-bottom: 6px; display: inline-block; margin-bottom: 15px; color: #0f172a !important; }
	#slick-slider-2 h6 { border-bottom: none !important; position: relative; padding-bottom: 12px; margin-bottom: 18px !important; color: #0f172a !important; }
	#slick-slider-2 h6::after { content: ''; position: absolute; left: 0; bottom: 0; width: 45px; height: 4px; background: #17a2b8; border-radius: 4px; }
	#slick-slider ul, #slick-slider-2 ul { list-style-type: none; padding-left: 0 !important; }
	#slick-slider ul li, #slick-slider-2 ul li { background: #ffffff; border-left: 4px solid #17a2b8; padding: 12px 16px; margin-bottom: 12px; border-radius: 0 8px 8px 0; box-shadow: 0 2px 8px rgba(0,0,0,0.04); transition: transform 0.2s ease, box-shadow 0.2s ease; }
	#slick-slider ul li:hover, #slick-slider-2 ul li:hover { transform: translateX(5px); box-shadow: 0 4px 12px rgba(0,0,0,0.08); border-left-color: #117a8b; }
	#slick-slider ul li b, #slick-slider-2 ul li b { color: #1e293b !important; font-size: 14.5px; letter-spacing: 0.2px; }
	#slick-slider ul li span, #slick-slider-2 ul li span { color: #64748b !important; font-size: 13px; font-weight: 500; display: inline-block; margin-top: 4px; }
	.slick-dots li button:before { font-size: 12px; color: #cbd5e1; }
	.slick-dots li.slick-active button:before { color: #17a2b8; }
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
			<div class="col-lg-12">
				<div class="row">
					<div class="col-lg-4">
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
					<div class="col-lg-12 mb-3">
						<center>
							<h5><b style="background: #17a2b8;color: white;padding: 5px 10px;">REKAP DATA PENYELESAIAN TL TINGKAT SATKER</b></h5>
						</center>
					</div>
					<div class="col-lg-12 mb-3">
						<div class="row">
							<div class="col-lg-6">
								<div class="row">
									<div class="col-lg-12">
										<div class="btn-group mb-1" style="width: -webkit-fill-available;">
											<a id="ALL-TL" class="btn btn-default text-overflow open-pengajuan-internal-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;" title="Total Pengajuan"><b>Total Pengajuan</b></a>
											<button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=$status_tl_internal_all?></b></button>
										</div>
									</div>
									<div class="col-lg-6">
										<div class="btn-group mb-1" style="width: -webkit-fill-available;">
											<button type="button" class="btn btn-default w18 fs14 ffRoboto">1.</button>
											<a id="0" class="btn btn-default text-overflow open-pengajuan-internal-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;" title="Draft Tindak Lanjut">Draft Tindak Lanjut</a>
											<button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_tl_internal_0)?></b></button>
										</div>
										<div class="btn-group mb-1" style="width: -webkit-fill-available;">
											<button type="button" class="btn btn-default w18 fs14 ffRoboto">2.</button>
											<a id="1" class="btn btn-default text-overflow open-pengajuan-internal-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;" title="Diajukan Ke APIP">Diajukan Ke APIP</a>
											<button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_tl_internal_1)?></b></button>
										</div>
										<div class="btn-group mb-1" style="width: -webkit-fill-available;">
											<button type="button" class="btn btn-default w18 fs14 ffRoboto">3.</button>
											<a id="3" class="btn <?php if (COUNT($status_tl_internal_3) > 0) { echo 'btn-danger alert-box'; } else { echo 'btn-default'; } ?> text-overflow open-pengajuan-internal-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;<?php if (COUNT($status_tl_internal_3) > 0) { echo 'color:white;'; } ?>" title="Dikembalikan Oleh APIP">Dikembalikan Oleh APIP</a>
											<button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_tl_internal_3)?></b></button>
										</div>
										<div class="btn-group mb-1" style="width: -webkit-fill-available;">
											<button type="button" class="btn btn-default w18 fs14 ffRoboto">4.</button>
											<a id="2" class="btn btn-default text-overflow open-pengajuan-internal-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;" title="Verifikasi Oleh APIP">Verifikasi Oleh APIP</a>
											<button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_tl_internal_2)?></b></button>
										</div>
									</div>
									<div class="col-lg-6">
										<div class="btn-group mb-1" style="width: -webkit-fill-available;">
											<button type="button" class="btn btn-default w18 fs14 ffRoboto">5.</button>
											<a id="4" class="btn btn-default text-overflow open-pengajuan-internal-detail fs14 ffRoboto" style="width: 100%;text-align-last: left;" title="Telah Ditetapkan Status TL">Telah Ditetapkan Status TL</a>
											<button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_tl_internal_4)?></b></button>
										</div>
										<div class="btn-group mb-1" style="width: -webkit-fill-available;">
											<button type="button" class="btn btn-default w18 fs14 ffRoboto"><i class="fa fa-angle-double-right fcgrey"></i></button>
											<a id="BA-NONE" class="btn btn-default text-overflow open-pengajuan-internal-detail fs14 ffRoboto" style="width: 100%;text-align-last: left;" title="BA Belum Tersedia"><b><?=COUNT($status_tl_internal_ba_none)?></b> - Berita Acara Belum Tersedia</a>
										</div>
										<div class="btn-group mb-1" style="width: -webkit-fill-available;">
											<button type="button" class="btn btn-default w18 fs14 ffRoboto"><i class="fa fa-angle-double-right fcgrey"></i></button>
											<a id="BA-DRAFT" class="btn btn-default text-overflow open-pengajuan-internal-detail fs14 ffRoboto" style="width: 100%;text-align-last: left;" title="Draft BA"><b><?=COUNT($status_tl_internal_ba_draft)?></b> - Draft Berita Acara</a>
										</div>
										<div class="btn-group mb-1" style="width: -webkit-fill-available;">
											<button type="button" class="btn btn-default w18 fs14 ffRoboto"><i class="fa fa-angle-double-right fcgrey"></i></button>
											<a id="BA-FINAL" class="btn btn-default text-overflow open-pengajuan-internal-detail fs14 ffRoboto" style="width: 100%;text-align-last: left;" title="Draft BA"><b><?=COUNT($status_tl_internal_ba_final)?></b> - Berita Acara Final</a>
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="row">

									<div class="col-lg-6">
										<div class="info-box bg-success open-rekap-internal-detail mb-2 fs14 ffRoboto" id="1" title="Rincian Data Sesuai" style="cursor: pointer;">
											<div class="info-box-content">
												<span class="info-box-text">Sesuai</span>
												<span class="info-box-number"><?=$jumlah_internal_status1?> Rekomendasi</span>

												<div class="progress">
													<div class="progress-bar" style="width: 100%"></div>
												</div>
												<span class="progress-description">
													Rp. <?=rupiah($nilai_internal_status1)?>
												</span>
											</div>
										</div>
									</div>

									<div class="col-lg-6">
										<div class="info-box bg-danger open-rekap-internal-detail mb-2 fs14 ffRoboto" id="2" title="Rincian Data Belum Sesuai" style="cursor: pointer;">
											<div class="info-box-content">
												<span class="info-box-text">Belum Sesuai</span>
												<span class="info-box-number"><?=$jumlah_internal_status2?> Rekomendasi</span>

												<div class="progress">
													<div class="progress-bar" style="width: 100%"></div>
												</div>
												<span class="progress-description">
													Rp. <?=rupiah($nilai_internal_status2)?>
												</span>
											</div>
										</div>
									</div>

									<div class="col-lg-6">
										<div class="info-box bg-secondary open-rekap-internal-detail mb-2 fs14 ffRoboto" id="3" title="Rincian Data Belum Di Tindaklanjuti" style="cursor: pointer;">
											<div class="info-box-content">
												<span class="info-box-text">Belum Di Tindaklanjuti</span>
												<span class="info-box-number"><?=$jumlah_internal_status3?> Rekomendasi</span>

												<div class="progress">
													<div class="progress-bar" style="width: 100%"></div>
												</div>
												<span class="progress-description">
													Rp. <?=rupiah($nilai_internal_status3)?>
												</span>
											</div>
										</div>
									</div>

									<div class="col-lg-6">
										<div class="info-box bg-info open-rekap-internal-detail mb-2 fs14 ffRoboto" id="4" title="Rincian Data Tidak Dapat Di Tindaklanjuti" style="cursor: pointer;">
											<div class="info-box-content">
												<span class="info-box-text">Tidak Dapat Di Tindaklanjuti</span>
												<span class="info-box-number"><?=$jumlah_internal_status4?> Rekomendasi</span>

												<div class="progress">
													<div class="progress-bar" style="width: 100%"></div>
												</div>
												<span class="progress-description">
													Rp. <?=rupiah($nilai_internal_status4)?>
												</span>
											</div>
										</div>
									</div>

									<div class="col-lg-12" style="overflow:auto;">
										<table class="table table-sm table-bordered fs14 ffRoboto">
											<tr style="background: azure;font-weight: 700;">
												<td>Total Rekomendasi</td>
												<td width="1%" align="center">:</td>
												<td align="center"><?=$jumlah_internal_all?></td>
												<td align="right">Rp. <?=rupiah($nilai_internal_all)?></td>
												<td align="center"><a id="ALL" class="btn bg-gradient-warning btn-xs open-rekap-internal-detail" title="Rincian Data"><i class="fa fa-search"></i></a></td>
											</tr>
										</table>
									</div>

								</div>
							</div>
						</div>
					</div>
					<div class="col-lg-12" style="overflow: auto;">
						<table class="table table-bordered table-sm fs14 ffRoboto">
							<thead>
								<tr style="background: #17a2b845;font-weight: 800;">
									<td align="center" style="border: 1px solid #ffffff;">TAHUN</td>
									<td align="center" style="border: 1px solid #ffffff;">LHP</td>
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
									$total_lhp = 0;
									$total_lhp_rekomendasi_jumlah = 0;
									$total_lhp_rekomendasi_nilai = 0;
									$total_lhp_rekomendasi_selesai_jumlah = 0;
									$total_lhp_rekomendasi_selesai_nilai = 0;
									$total_lhp_rekomendasi_pending_jumlah = 0;
									$total_lhp_rekomendasi_pending_nilai = 0;
									$total_lhp_rekomendasi_persentase_jumlah = 0;
									$total_lhp_rekomendasi_persentase_nilai = 0;

									for ($i=0; $i < COUNT($result_years); $i++)
									{
										$tahun = $result_years[$i];

										$lhp 										 = $this->audit_internal_tlhp_model->get_jumlah_lhp($tahun, $inspektorat_id, $eselon_id, $satker_id);
										$lhp_rekomendasi 				 = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi_status($tahun, 'ALL', $inspektorat_id, $eselon_id, $satker_id);
										$lhp_rekomendasi_selesai = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi_status($tahun, 'DONE', $inspektorat_id, $eselon_id, $satker_id);
										$lhp_rekomendasi_pending = $this->audit_internal_tlhp_model->get_jumlah_rekomendasi_status($tahun, 'PENDING', $inspektorat_id, $eselon_id, $satker_id);

										$lhp_rekomendasi_persentase_jumlah = round(($lhp_rekomendasi_selesai->jumlah_rekomendasi / $lhp_rekomendasi->jumlah_rekomendasi) * 100, 2);
										if ($lhp_rekomendasi->nilai_rekomendasi == 0 && $lhp_rekomendasi_selesai->nilai_rekomendasi == 0 && $lhp_rekomendasi_pending->nilai_rekomendasi == 0) {
											$lhp_rekomendasi_persentase_nilai  = 100;
										} else {
											$lhp_rekomendasi_persentase_nilai  = round(($lhp_rekomendasi_selesai->nilai_rekomendasi / $lhp_rekomendasi->nilai_rekomendasi) * 100, 2);
										}

										if ($lhp->jumlah_lhp > 0)
										{
											if ($lhp_rekomendasi_persentase_jumlah < 100 || $lhp_rekomendasi_persentase_nilai < 100) 
											{
												$total_lhp += $lhp->jumlah_lhp;
												$total_lhp_rekomendasi_jumlah += $lhp_rekomendasi->jumlah_rekomendasi;
												$total_lhp_rekomendasi_nilai += $lhp_rekomendasi->nilai_rekomendasi;
												$total_lhp_rekomendasi_selesai_jumlah += $lhp_rekomendasi_selesai->jumlah_rekomendasi;
												$total_lhp_rekomendasi_selesai_nilai += $lhp_rekomendasi_selesai->nilai_rekomendasi;
												$total_lhp_rekomendasi_pending_jumlah += $lhp_rekomendasi_pending->jumlah_rekomendasi;
												$total_lhp_rekomendasi_pending_nilai += $lhp_rekomendasi_pending->nilai_rekomendasi;
												?>
												<tr style="background-color: rgba(0,0,0,.05);">
													<td style="border: 1px solid white;font-weight: 800;" align="center"><?=$result_years[$i]?></td>
													<td style="border: 1px solid white;" align="center"><?=$lhp->jumlah_lhp?></td>
													<td style="border: 1px solid white;" align="center"><?=rupiah($lhp_rekomendasi->jumlah_rekomendasi)?></td>
													<td style="border: 1px solid white;" align="center"><?=rupiah($lhp_rekomendasi->nilai_rekomendasi)?></td>
													<td style="border: 1px solid white;" align="center"><?=rupiah($lhp_rekomendasi_selesai->jumlah_rekomendasi)?></td>
													<td style="border: 1px solid white;" align="center"><?=rupiah($lhp_rekomendasi_selesai->nilai_rekomendasi)?></td>
													<td style="border: 1px solid white;" align="center"><?=rupiah($lhp_rekomendasi_pending->jumlah_rekomendasi)?></td>
													<td style="border: 1px solid white;" align="center"><?=rupiah($lhp_rekomendasi_pending->nilai_rekomendasi)?></td>
													<td style="border: 1px solid white;" align="center"><?=$lhp_rekomendasi_persentase_jumlah?>%</td>
													<td style="border: 1px solid white;" align="center"><?=$lhp_rekomendasi_persentase_nilai?>%</td>
												</tr>
												<?php
											}
										}
									}
									$total_lhp_rekomendasi_persentase_jumlah = round(($total_lhp_rekomendasi_selesai_jumlah / $total_lhp_rekomendasi_jumlah) * 100, 2);
									$total_lhp_rekomendasi_persentase_nilai = round(($total_lhp_rekomendasi_selesai_nilai / $total_lhp_rekomendasi_nilai) * 100, 2);
								}
								?>
							</tbody>
							<tfoot>
								<tr style="font-weight: 800;color: #17a2b8;background-color: rgba(0,0,0,.05);">
									<td align="center">TOTAL</td>
									<td align="center"><?=$total_lhp?></td>
									<td align="center"><?=rupiah($total_lhp_rekomendasi_jumlah)?></td>
									<td align="center"><?=rupiah($total_lhp_rekomendasi_nilai)?></td>
									<td align="center"><?=rupiah($total_lhp_rekomendasi_selesai_jumlah)?></td>
									<td align="center"><?=rupiah($total_lhp_rekomendasi_selesai_nilai)?></td>
									<td align="center"><?=rupiah($total_lhp_rekomendasi_pending_jumlah)?></td>
									<td align="center"><?=rupiah($total_lhp_rekomendasi_pending_nilai)?></td>
									<td align="center"><?=$total_lhp_rekomendasi_persentase_jumlah?>%</td>
									<td align="center"><?=$total_lhp_rekomendasi_persentase_nilai?>%</td>
								</tr>
							</tfoot>
						</table>
					</div>
				</div>
			</div>

			<div class="col-lg-12">
				<div class="row">
					<div class="col-lg-4">
						<hr class="hr-dash">
					</div>
					<div class="col-lg-4">
						<center>
							<h5><b>Dashboard Eksternal</b></h5>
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
					<div class="col-lg-12 mb-3">
						<div class="row">
							<div class="col-lg-6">
								<div class="row">
									<div class="col-lg-12">
										<div class="btn-group mb-1" style="width: -webkit-fill-available;">
											<a id="ALL-TL" class="btn btn-default text-overflow open-pengajuan-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;" title="Total Pengajuan"><b>Total Pengajuan</b></a>
											<button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=$status_tl_all?></b></button>
										</div>
									</div>
									<div class="col-lg-6">
										<div class="btn-group mb-1" style="width: -webkit-fill-available;">
											<button type="button" class="btn btn-default w18 fs14 ffRoboto">1.</button>
											<a id="0" class="btn btn-default text-overflow open-pengajuan-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;" title="Konsep TLHP">Konsep TLHP</a>
											<button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_tl_0)?></b></button>
										</div>
										<div class="btn-group mb-1" style="width: -webkit-fill-available;">
											<button type="button" class="btn btn-default w18 fs14 ffRoboto">2.</button>
											<a id="5" class="btn btn-default text-overflow open-pengajuan-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;" title="Pengembalian Dari PIC Es.1">Pengembalian Dari PIC Es.1</a>
											<button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_tl_5)?></b></button>
										</div>
										<div class="btn-group mb-1" style="width: -webkit-fill-available;">
											<button type="button" class="btn btn-default w18 fs14 ffRoboto">3.</button>
											<a id="1" class="btn <?php if (COUNT($status_tl_1) > 0) { echo 'btn-danger alert-box'; } else { echo 'btn-default'; } ?> text-overflow open-pengajuan-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;<?php if (COUNT($status_tl_1) > 0) { echo 'color:white;'; } ?>" title="Pengajuan TLHP">Pengajuan TLHP</a>
											<button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_tl_1)?></b></button>
										</div>
										<!-- <div class="btn-group mb-1" style="width: -webkit-fill-available;">
											<button type="button" class="btn btn-default w18 fs14 ffRoboto">3.</button>
											<a id="2" class="btn btn-default text-overflow open-pengajuan-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;" title="Telah Diterima PIC Es.1">Telah Diterima PIC Es.1</a>
											<button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_tl_2)?></b></button>
										</div> -->
										<div class="btn-group mb-1" style="width: -webkit-fill-available;">
											<button type="button" class="btn btn-default w18 fs14 ffRoboto">4.</button>
											<a id="3" class="btn btn-default text-overflow open-pengajuan-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;" title="Verifikasi Oleh PIC Es.1">Verifikasi Oleh PIC Es.1</a>
											<button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_tl_3)?></b></button>
										</div>
										<div class="btn-group mb-1" style="width: -webkit-fill-available;">
											<button type="button" class="btn btn-default w18 fs14 ffRoboto">5.</button>
											<a id="10" class="btn btn-default text-overflow open-pengajuan-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;" title="Pengembalian Dari APIP">Pengembalian Dari APIP</a>
											<button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_tl_10)?></b></button>
										</div>
									</div>
									<div class="col-lg-6">
										<div class="btn-group mb-1" style="width: -webkit-fill-available;">
											<button type="button" class="btn btn-default w18 fs14 ffRoboto">6.</button>
											<a id="4" class="btn btn-default text-overflow open-pengajuan-detail fs14 ffRoboto" style="width: 100%;text-align-last: left;" title="Pengajuan TLHP Ke APIP">Pengajuan TLHP Ke APIP</a>
											<button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_tl_4)?></b></button>
										</div>
										<div class="btn-group mb-1" style="width: -webkit-fill-available;">
											<button type="button" class="btn btn-default w18 fs14 ffRoboto">7.</button>
											<a id="6" class="btn btn-default text-overflow open-pengajuan-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;" title="Proses Verifikasi APIP">Proses Verifikasi APIP</a>
											<button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_tl_6)?></b></button>
										</div>
										<div class="btn-group mb-1" style="width: -webkit-fill-available;">
											<button type="button" class="btn btn-default w18 fs14 ffRoboto">8.</button>
											<a id="7" class="btn btn-default text-overflow open-pengajuan-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;" title="Pengajuan Penetapan Status">Pengajuan Penetapan Status</a>
											<button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_tl_7)?></b></button>
										</div>
										<div class="btn-group mb-1" style="width: -webkit-fill-available;">
											<button type="button" class="btn btn-default w18 fs14 ffRoboto">9.</button>
											<a id="8" class="btn btn-default text-overflow open-pengajuan-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;" title="Asessment Oleh APIP">Asessment Oleh APIP</a>
											<button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_tl_8)?></b></button>
										</div>
										<div class="btn-group mb-1" style="width: -webkit-fill-available;">
											<button type="button" class="btn btn-default w18 fs14 ffRoboto">10.</button>
											<a id="9" class="btn btn-default text-overflow open-pengajuan-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;" title="Pengajuan Validasi BPK RI">Pengajuan Validasi BPK RI</a>
											<button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_tl_9)?></b></button>
										</div>
										
										<div class="btn-group mb-1" style="width: -webkit-fill-available;">
											<button type="button" class="btn btn-default w18 fs14 ffRoboto">11.</button>
											<a id="12" class="btn btn-default text-overflow open-pengajuan-detail fs14 ffRoboto" value="button" style="width: 100%;text-align-last: left;" title="Validasi BPK RI">Validasi BPK RI</a>
											<button type="button" class="btn btn-default w18 fs14 ffRoboto"><b><?=COUNT($status_tl_12)?></b></button>
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div id="chart_pengajuan_tl" style="height: 300px; width: 100%;"></div>
							</div>
						</div>
					</div>
					<div class="col-lg-12">
						<center>
							<h5><b style="background: #17a2b8;color: white;padding: 5px 10px;">REKAP DATA PENYELESAIAN TL TINGKAT SATKER</b></h5>
						</center>
					</div>
					<div class="col-lg-6 mt-3">
						<div id="chart_rekap_summary" style="height: 300px; width: 100%;"></div>
					</div>
					<div class="col-lg-6 mt-3 fs14 ffRoboto">
						<div class="row">
							<?php
							$persentase_rekomendasi = ($jumlah_eksternal_status1 / $jumlah_eksternal_all) * 100;
							if ($persentase_rekomendasi < 30)
							{
								$class_progressbar = 'bg-danger';
							}
							else if ($persentase_rekomendasi < 60)
							{
								$class_progressbar = 'bg-warning';
							}
							else
							{
								$class_progressbar = 'bg-success';
							}
							?>
							<div class="col-lg-12 mb-3">
								<b>Persentase Rekomendasi :</b>
								<div class="progress">
									<div class="progress-bar <?=$class_progressbar?> progress-bar-striped progress-bar-animated active" role="progressbar" aria-valuenow="<?=round($persentase_rekomendasi)?>" aria-valuemin="0" aria-valuemax="100" style="width:<?=round($persentase_rekomendasi)?>%">
										<b><?=round($persentase_rekomendasi)?>%</b>
									</div>
								</div>
							</div>

							<div class="col-lg-6">
								<div class="info-box bg-success open-rekap-detail" id="4" title="Rincian Data Sesuai" style="cursor: pointer;">
									<div class="info-box-content">
										<span class="info-box-text">Sesuai</span>
										<span class="info-box-number"><?=$jumlah_eksternal_status1?> Rekomendasi</span>

										<div class="progress">
											<div class="progress-bar" style="width: 100%"></div>
										</div>
										<span class="progress-description">
											Rp. <?=rupiah($nilai_eksternal_status1)?>
										</span>
									</div>
								</div>
							</div>

							<div class="col-lg-6">
								<div class="info-box bg-danger open-rekap-detail" id="2" title="Rincian Data Belum Sesuai" style="cursor: pointer;">
									<div class="info-box-content">
										<span class="info-box-text">Belum Sesuai</span>
										<span class="info-box-number"><?=$jumlah_eksternal_status2?> Rekomendasi</span>

										<div class="progress">
											<div class="progress-bar" style="width: 100%"></div>
										</div>
										<span class="progress-description">
											Rp. <?=rupiah($nilai_eksternal_status2)?>
										</span>
									</div>
								</div>
							</div>

							<div class="col-lg-6">
								<div class="info-box bg-secondary open-rekap-detail" id="0" title="Rincian Data Belum Di Tindaklanjuti" style="cursor: pointer;">
									<div class="info-box-content">
										<span class="info-box-text">Belum Di Tindaklanjuti</span>
										<span class="info-box-number"><?=$jumlah_eksternal_status3?> Rekomendasi</span>

										<div class="progress">
											<div class="progress-bar" style="width: 100%"></div>
										</div>
										<span class="progress-description">
											Rp. <?=rupiah($nilai_eksternal_status3)?>
										</span>
									</div>
								</div>
							</div>

							<div class="col-lg-6">
								<div class="info-box bg-info open-rekap-detail" id="3" title="Rincian Data Tidak Dapat Di Tindaklanjuti" style="cursor: pointer;">
									<div class="info-box-content">
										<span class="info-box-text">Tidak Dapat Di Tindaklanjuti</span>
										<span class="info-box-number"><?=$jumlah_eksternal_status4?> Rekomendasi</span>

										<div class="progress">
											<div class="progress-bar" style="width: 100%"></div>
										</div>
										<span class="progress-description">
											Rp. <?=rupiah($nilai_eksternal_status4)?>
										</span>
									</div>
								</div>
							</div>
						</div>

						<div class="row">
							<div class="col-lg-12" style="overflow:auto;">
								<table class="table table-bordered fs14 mb-0">
									<tr style="background: azure;font-weight: 700;">
										<td>Total Rekomendasi</td>
										<td width="1%" align="center">:</td>
										<td align="center"><?=$jumlah_eksternal_all?></td>
										<td align="right">Rp. <?=rupiah($nilai_eksternal_all)?></td>
										<td align="center"><a id="ALL" class="btn bg-gradient-warning btn-xs open-rekap-detail" title="Rincian Data"><i class="fa fa-search"></i></a></td>
									</tr>
								</table>
							</div>
						</div>
					</div>
					<div class="col-lg-12" style="overflow: auto;">
						<table class="table table-bordered table-sm fs14 ffRoboto mt-3">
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
										$lhp_bpk = $this->audit_eksternal_model->get_jumlah_lhp($tahun, $inspektorat_id, $eselon_id, $satker_id);
										$nilai_rekomendasi = $this->audit_eksternal_model->get_nilai_rekomendasi_status($tahun, $inspektorat_id, $eselon_id, $satker_id);
										$lhp_rekomendasi_bpk = $this->audit_eksternal_model->get_jumlah_rekomendasi_status($tahun, 'ALL', $inspektorat_id, $eselon_id, $satker_id);
										$lhp_rekomendasi_bpk_selesai = $this->audit_eksternal_model->get_jumlah_rekomendasi_status($tahun, 'DONE', $inspektorat_id, $eselon_id, $satker_id);
										$lhp_rekomendasi_bpk_pending = $this->audit_eksternal_model->get_jumlah_rekomendasi_status($tahun, 'PENDING', $inspektorat_id, $eselon_id, $satker_id);

										$lhp_rekomendasi_bpk_persentase_jumlah = round(($lhp_rekomendasi_bpk_selesai->jumlah_rekomendasi / $lhp_rekomendasi_bpk->jumlah_rekomendasi) * 100, 2);
										if ($lhp_rekomendasi_bpk->nilai_rekomendasi == 0 && ($nilai_rekomendasi->sesuai_itjen + $nilai_rekomendasi->tidak_dapat_tl_itjen) == 0 && ($nilai_rekomendasi->belum_sesuai_itjen + $nilai_rekomendasi->belum_tl_itjen) == 0) {
											$lhp_rekomendasi_bpk_persentase_nilai  = 100;
										} else {
											$lhp_rekomendasi_bpk_persentase_nilai = round((($nilai_rekomendasi->sesuai_itjen + $nilai_rekomendasi->tidak_dapat_tl_itjen) / $lhp_rekomendasi_bpk->nilai_rekomendasi) * 100, 2);
										}

										if ($lhp_bpk->jumlah_rekomendasi > 0)
										{
											if ($lhp_rekomendasi_bpk_persentase_jumlah < 100 || $lhp_rekomendasi_bpk_persentase_nilai < 100) 
											{
												$total_lhp_bpk += $lhp_bpk->jumlah_rekomendasi;
												$total_lhp_rekomendasi_bpk_jumlah += $lhp_rekomendasi_bpk->jumlah_rekomendasi;
												$total_lhp_rekomendasi_bpk_nilai += $lhp_rekomendasi_bpk->nilai_rekomendasi;
												$total_lhp_rekomendasi_bpk_selesai_jumlah += $lhp_rekomendasi_bpk_selesai->jumlah_rekomendasi;
												$total_lhp_rekomendasi_bpk_selesai_nilai += ($nilai_rekomendasi->sesuai_itjen + $nilai_rekomendasi->tidak_dapat_tl_itjen);
												$total_lhp_rekomendasi_bpk_pending_jumlah += $lhp_rekomendasi_bpk_pending->jumlah_rekomendasi;
												$total_lhp_rekomendasi_bpk_pending_nilai += ($nilai_rekomendasi->belum_sesuai_itjen + $nilai_rekomendasi->belum_tl_itjen);
												?>
												<tr style="background-color: rgba(0,0,0,.05);">
													<td style="border: 1px solid white;font-weight: 800;" align="center"><?=$result_years[$i]?></td>
													<td style="border: 1px solid white;" align="center"><?=$lhp_bpk->jumlah_rekomendasi?></td>
													<td style="border: 1px solid white;" align="center"><?=rupiah($lhp_rekomendasi_bpk->jumlah_rekomendasi)?></td>
													<td style="border: 1px solid white;" align="center"><?=rupiah($lhp_rekomendasi_bpk->nilai_rekomendasi)?></td>
													<td style="border: 1px solid white;" align="center"><?=rupiah($lhp_rekomendasi_bpk_selesai->jumlah_rekomendasi)?></td>
													<td style="border: 1px solid white;" align="center"><?=rupiah($nilai_rekomendasi->sesuai_itjen + $nilai_rekomendasi->tidak_dapat_tl_itjen)?></td>
													<td style="border: 1px solid white;" align="center"><?=rupiah($lhp_rekomendasi_bpk_pending->jumlah_rekomendasi)?></td>
													<td style="border: 1px solid white;" align="center"><?=rupiah($nilai_rekomendasi->belum_sesuai_itjen + $nilai_rekomendasi->belum_tl_itjen)?></td>
													<td style="border: 1px solid white;" align="center"><?=$lhp_rekomendasi_bpk_persentase_jumlah?>%</td>
													<td style="border: 1px solid white;" align="center"><?=$lhp_rekomendasi_bpk_persentase_nilai?>%</td>
												</tr>
												<?php
											}
										}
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
				</div>
			</div>
		</div>
	</div>
</section>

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
							<span class="badge badge-warning">Menunggu Reviu PIC</span>
							<br>
							<br>
						</div>
						<div class="col-sm-12">
							<a href="#" class="btn bg-gradient-success btn-xs action-terima-<?=$row->id?>" title="Verifikasi" style="width: 100%;">Verifikasi</a>
						</div>
						<!-- <div class="col-sm-6">
							<a href="#" id="<?=$row->id?>:<?=$row->rekomendasi_satker_id?>" data-toggle="modal" data-target="#modal-alasan" class="btn bg-gradient-danger btn-xs kembalikan" title="Kembalikan" style="width: 100%;">Kembalikan</a>
						</div> -->
					</div>
				</li>
				<script type="text/javascript">
					$('.action-terima-<?=$row->id?>').bind('click', function(e) {
						e.preventDefault();
						window.location.replace("<?php echo site_url();?>tlhp/eksternal/tindaklanjut/<?=base64_encode($row->rekomendasi_satker_id)?>/?tabs=<?=$row->id?>");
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
					window.location.replace("<?php echo site_url();?>tlhp/eksternal/save_tindaklanjut_status/"+btoa(tindaklanjut_id)+"/"+btoa(rekomendasi_satker_id)+"/<?=base64_encode(5)?>/<?=base64_encode('Dikembalikan')?>/<?=base64_encode('Tindak lanjut telah dikembalikan oleh PIC')?>/"+btoa(alasan));
				}
			}
		});
	</script>
	<?php
}
?>

<div id="activator"></div>
<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>
<script>
	$(document).ready(function () {
		// INTERNAL
		$('.open-pengajuan-internal-detail').bind('click', function(e) {
			var status = $(this).attr("id");
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>tlhp/dashboard/tindaklanjut_pemantauan_internal_status/'+btoa(status)+'/<?=base64_encode($tahun_awal)?>/<?=base64_encode($tahun_akhir)?>/<?=base64_encode($inspektorat_id)?>/<?=base64_encode($eselon_id)?>/<?=base64_encode($satker_id)?>',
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

		$('.open-rekap-internal-detail').bind('click', function(e) {
			var status = $(this).attr("id");
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>tlhp/dashboard/rekomendasi_pemantauan_internal/<?=base64_encode($tahun_awal)?>/<?=base64_encode($tahun_akhir)?>/<?=base64_encode($inspektorat_id)?>/<?=base64_encode($eselon_id)?>/<?=base64_encode($satker_id)?>/'+btoa(status),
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

		// Section 1
		$('.open-pengajuan-detail').bind('click', function(e) {
			var status = $(this).attr("id");
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>tlhp/dashboard/tindaklanjut_pemantauan_eksternal_status/'+btoa(status)+'/<?=base64_encode($tahun_awal)?>/<?=base64_encode($tahun_akhir)?>/<?=base64_encode("ALL")?>/<?=base64_encode($eselon_id)?>/<?=base64_encode("ALL")?>/<?=base64_encode("ESELON1")?>',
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
						if ($row->status != 11)
						{

							?>
							{ y: <?=$row->jumlah?>, name: "<?=$row->status_label?>", exploded: true },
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

		$('.open-rekap-detail').bind('click', function(e) {
			var status = $(this).attr("id");
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>tlhp/dashboard/rekomendasi_pemantauan_eksternal/<?=base64_encode("ESELON1")?>/<?=base64_encode($tahun_awal)?>/<?=base64_encode($tahun_akhir)?>/<?=base64_encode("ALL")?>/<?=base64_encode($eselon_id)?>/<?=base64_encode("ALL")?>/'+btoa(status),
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

		var chart_rekap_summary = new CanvasJS.Chart("chart_rekap_summary", {
			animationEnabled: true,
			theme: "light2",
			legend:{
				cursor: "pointer",
				verticalAlign: "center",
				itemclick: explodePie
			},
			data: [{
				type: "doughnut",
				innerRadius: 90,
				showInLegend: true,
				toolTipContent: "{name}: <strong>{y}%</strong>",
				indexLabel: "{name} - {y}%",
				dataPoints: [
					{ y: <?=$persentase_jumlah_eksternal_status1?>, name: "Sesuai", exploded: true },
					{ y: <?=$persentase_jumlah_eksternal_status2?>, name: "Belum Sesuai", exploded: true },
					{ y: <?=$persentase_jumlah_eksternal_status3?>, name: "Belum Di TL", exploded: true },
					{ y: <?=$persentase_jumlah_eksternal_status4?>, name: "Tidak Dapat Di TL", exploded: true },
					]
			}]
		});
		chart_rekap_summary.render();

		function explodePie (e) {
			if(typeof (e.dataSeries.dataPoints[e.dataPointIndex].exploded) === "undefined" || !e.dataSeries.dataPoints[e.dataPointIndex].exploded) {
				e.dataSeries.dataPoints[e.dataPointIndex].exploded = true;
			} else {
				e.dataSeries.dataPoints[e.dataPointIndex].exploded = false;
			}
			e.chart_rekap_summary.render();
		}

		var chart_eksternal1 = new CanvasJS.Chart("chart_eksternal1", {
			// exportEnabled: true,
			animationEnabled: true,
			legend:{
				cursor: "pointer",
				itemclick: explodePie
			},
			data: [{
				type: "pie",
				showInLegend: true,
				toolTipContent: "{name}: <strong>{y}%</strong>",
				indexLabel: "{name} - {y}%",
				dataPoints: [
					{ y: <?=$persentase_jumlah_eksternal_status1?>, name: "Sesuai", exploded: true },
					{ y: <?=$persentase_jumlah_eksternal_status2?>, name: "Belum Sesuai", exploded: true },
					{ y: <?=$persentase_jumlah_eksternal_status3?>, name: "Belum Di TL", exploded: true },
					{ y: <?=$persentase_jumlah_eksternal_status4?>, name: "Tidak Dapat Di TL", exploded: true },
					]
			}]
		});
		chart_eksternal1.render();

		function explodePie (e) {
			if(typeof (e.dataSeries.dataPoints[e.dataPointIndex].exploded) === "undefined" || !e.dataSeries.dataPoints[e.dataPointIndex].exploded) {
				e.dataSeries.dataPoints[e.dataPointIndex].exploded = true;
			} else {
				e.dataSeries.dataPoints[e.dataPointIndex].exploded = false;
			}
			e.chart_eksternal1.render();
		}

	});
</script>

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
</div>

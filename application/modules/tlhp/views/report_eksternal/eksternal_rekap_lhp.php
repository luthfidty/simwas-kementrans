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
	.middle-align {
		vertical-align: middle !important;
	}
	.action-detail {
		color: green !important;
		font-weight: 800;
		cursor: pointer;
	}
	dl, ol, ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}
	p {
		margin-top: 0;
		margin-bottom: 0rem !important;
	}
	.card-header>.card-tools {
		margin: 0;
	}
</style>
<?php
$list_tingkat = array(
	'0' => 'Tingkat UPT',
	'1' => 'Tingkat Kementerian',
);
$list_kategori = array(
	'ITJEN' => 'ITJEN',
	'BPK' => 'BPK',
);
$list_tahun = array(
	'ALL' => 'Pilih Semua',
	date('Y', strtotime('-20 years')) => date('Y', strtotime('-20 years')),
	date('Y', strtotime('-19 years')) => date('Y', strtotime('-19 years')),
	date('Y', strtotime('-18 years')) => date('Y', strtotime('-18 years')),
	date('Y', strtotime('-17 years')) => date('Y', strtotime('-17 years')),
	date('Y', strtotime('-16 years')) => date('Y', strtotime('-16 years')),
	date('Y', strtotime('-15 years')) => date('Y', strtotime('-15 years')),
	date('Y', strtotime('-14 years')) => date('Y', strtotime('-14 years')),
	date('Y', strtotime('-13 years')) => date('Y', strtotime('-13 years')),
	date('Y', strtotime('-12 years')) => date('Y', strtotime('-12 years')),
	date('Y', strtotime('-11 years')) => date('Y', strtotime('-11 years')),
	date('Y', strtotime('-10 years')) => date('Y', strtotime('-10 years')),
	date('Y', strtotime('-9 years')) => date('Y', strtotime('-9 years')),
	date('Y', strtotime('-8 years')) => date('Y', strtotime('-8 years')),
	date('Y', strtotime('-7 years')) => date('Y', strtotime('-7 years')),
	date('Y', strtotime('-6 years')) => date('Y', strtotime('-6 years')),
	date('Y', strtotime('-5 years')) => date('Y', strtotime('-5 years')),
	date('Y', strtotime('-4 years')) => date('Y', strtotime('-4 years')),
	date('Y', strtotime('-3 years')) => date('Y', strtotime('-3 years')),
	date('Y', strtotime('-2 years')) => date('Y', strtotime('-2 years')),
	date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
);
?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-list-alt"></i> <?=$toolbar_title?></h3>
						<div class="card-tools">
							<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
							<div class="row">
								<div class="col-sm-4">
									<?= form_dropdown('tingkat', $list_tingkat, set_value('tingkat', isset($default['tingkat']) ? $default['tingkat'] : $tingkat), '', "id='tingkat' class='form-control' style='width: 100%;'") ?>
								</div>
								<div class="col-sm-3">
									<?= form_dropdown('kategori', $list_kategori, set_value('kategori', isset($default['kategori']) ? $default['kategori'] : $kategori), '', "id='kategori' class='form-control' style='width: 100%;'") ?>
								</div>
								<div class="col-sm-3">
									<?= form_dropdown('tahun', $list_tahun, set_value('tahun', isset($default['tahun']) ? $default['tahun'] : $tahun), '', "id='tahun' class='form-control select2' style='width: 100%;'") ?>
								</div>
								<div class="col-sm-2">
									<button class="btn btn-default" type="submit" value="cari" name="cari">Cari</button>
								</div>
							</div>
							<?php echo form_close() ?>
						</div>
					</div>
					<div class="card-body">
						<center>
							<h5 class="fw800" style="background: #0058b4;color: white;padding: 8px;">REKAPITULASI LHP MATRIKS PEMANTAUAN TINDAK LANJUT REKOMENDASI HASIL PEMERIKSAAN</h5>
						</center>
						<table id="datatable" class="table table-bordered table-striped table-sm fs14">
							<thead class="fw800">
								<tr>
									<td rowspan="3" align="center" class="middle-align" width="1%">No</td>
									<td rowspan="3" align="center" class="middle-align" width="5%">Judul</td>
									<td rowspan="2" colspan="2" align="center" class="middle-align" width="15%">Temuan Pemeriksaan</td>
									<td rowspan="2" colspan="2" align="center" class="middle-align" width="15%">Rekomendasi</td>
									<td colspan="8" align="center" width="20%">Hasil Pemantauan Tindak Lanjut</td>
									<td rowspan="3" align="center" class="middle-align" width="5%">Nilai Penyerahan Aset atau Penyetoran Uang ke Kas Negara/ Daerah/ Perusahaan</td>
								</tr>
								<tr>
									<td align="center" colspan="2">Sesuai dengan Rekomendasi</td>
									<td align="center" colspan="2">Belum Sesuai dan dalam Proses Tindak Lanjut</td>
									<td align="center" colspan="2">Belum Ditindaklanjuti</td>
									<td align="center" colspan="2">Tidak Dapat Ditindaklanjuti dgn Alasan yang Sah</td>
								</tr>
								<tr>
									<td align="center" width="1%">Jml</td>
									<td align="center" width="5%">Nilai (Rp)</td>

									<td align="center" width="1%">Jml</td>
									<td align="center" width="5%">Nilai (Rp)</td>

									<td align="center" width="1%">Jml</td>
									<td align="center" width="5%">Nilai (Rp)</td>
									<td align="center" width="1%">Jml</td>
									<td align="center" width="5%">Nilai (Rp)</td>
									<td align="center" width="1%">Jml</td>
									<td align="center" width="5%">Nilai (Rp)</td>
									<td align="center" width="1%">Jml</td>
									<td align="center" width="5%">Nilai (Rp)</td>
								</tr>
								<tr>
									<td align="center">1</td>
									<td align="center">2</td>
									<td align="center">3</td>
									<td align="center">4</td>
									<td align="center">5</td>
									<td align="center">6</td>
									<td align="center">7</td>
									<td align="center">8</td>
									<td align="center">9</td>
									<td align="center">10</td>
									<td align="center">11</td>
									<td align="center">12</td>
									<td align="center">13</td>
									<td align="center">14</td>
									<td align="center">15</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$no                           = 1;
								$t_jml_temuan                 = 0;
								$t_nilai_temuan               = 0;
								$t_jml_rekomendasi            = 0;
								$t_nilai_rekomendasi          = 0;
								$t_jml_sesuai_itjen           = 0;
								$t_nilai_sesuai_itjen         = 0;
								$t_jml_belum_sesuai_itjen     = 0;
								$t_nilai_belum_sesuai_itjen   = 0;
								$t_jml_belum_tl_itjen         = 0;
								$t_nilai_belum_tl_itjen       = 0;
								$t_jml_tidak_dapat_tl_itjen   = 0;
								$t_nilai_tidak_dapat_tl_itjen = 0;
								$t_nilai_setoran              = 0;
								foreach ($result as $row) 
								{
									if ($tingkat == 1) 
									{
										$rekomendasi             = $this->audit_eksternal_model->get_rekomendasi_kementerian_all($tahun, $row->eksternal_id, $inspektorat_id, $eselon_id, $satker_id);
										$rekomendasi_kementerian = $this->audit_eksternal_model->get_rekomendasi_kementerian_jumlah($tahun, $row->eksternal_id, $inspektorat_id, $eselon_id, $satker_id);

										if ($kategori == 'BPK') 
										{
											$rekomendasi_sesuai         = $this->audit_eksternal_model->get_rekomendasi_kementerian_status($tahun, $row->eksternal_id, $inspektorat_id, $eselon_id, $satker_id, 'BPK', '4');
											$rekomendasi_belum_sesuai   = $this->audit_eksternal_model->get_rekomendasi_kementerian_status($tahun, $row->eksternal_id, $inspektorat_id, $eselon_id, $satker_id, 'BPK', '2');
											$rekomendasi_belum_tl       = $this->audit_eksternal_model->get_rekomendasi_kementerian_status($tahun, $row->eksternal_id, $inspektorat_id, $eselon_id, $satker_id, 'BPK', '0');
											$rekomendasi_tidak_dapat_tl = $this->audit_eksternal_model->get_rekomendasi_kementerian_status($tahun, $row->eksternal_id, $inspektorat_id, $eselon_id, $satker_id, 'BPK', '3');
										}
										else
										{
											$rekomendasi_sesuai         = $this->audit_eksternal_model->get_rekomendasi_kementerian_status($tahun, $row->eksternal_id, $inspektorat_id, $eselon_id, $satker_id, 'ITJEN', '4');
											$rekomendasi_belum_sesuai   = $this->audit_eksternal_model->get_rekomendasi_kementerian_status($tahun, $row->eksternal_id, $inspektorat_id, $eselon_id, $satker_id, 'ITJEN', '2');
											$rekomendasi_belum_tl       = $this->audit_eksternal_model->get_rekomendasi_kementerian_status($tahun, $row->eksternal_id, $inspektorat_id, $eselon_id, $satker_id, 'ITJEN', '0');
											$rekomendasi_tidak_dapat_tl = $this->audit_eksternal_model->get_rekomendasi_kementerian_status($tahun, $row->eksternal_id, $inspektorat_id, $eselon_id, $satker_id, 'ITJEN', '3');
										}
									}
									else
									{
										$rekomendasi             = $this->audit_eksternal_model->get_rekomendasi_apip_all($tahun, $row->eksternal_id, $inspektorat_id, $eselon_id, $satker_id);

										if ($kategori == 'BPK') 
										{
											$rekomendasi_sesuai         = $this->audit_eksternal_model->get_rekomendasi_apip_status($tahun, $row->eksternal_id, $inspektorat_id, $eselon_id, $satker_id, 'BPK', '4');
											$rekomendasi_belum_sesuai   = $this->audit_eksternal_model->get_rekomendasi_apip_status($tahun, $row->eksternal_id, $inspektorat_id, $eselon_id, $satker_id, 'BPK', '2');
											$rekomendasi_belum_tl       = $this->audit_eksternal_model->get_rekomendasi_apip_status($tahun, $row->eksternal_id, $inspektorat_id, $eselon_id, $satker_id, 'BPK', '0');
											$rekomendasi_tidak_dapat_tl = $this->audit_eksternal_model->get_rekomendasi_apip_status($tahun, $row->eksternal_id, $inspektorat_id, $eselon_id, $satker_id, 'BPK', '3');
										}
										else
										{
											$rekomendasi_sesuai         = $this->audit_eksternal_model->get_rekomendasi_apip_status($tahun, $row->eksternal_id, $inspektorat_id, $eselon_id, $satker_id, 'ITJEN', '4');
											$rekomendasi_belum_sesuai   = $this->audit_eksternal_model->get_rekomendasi_apip_status($tahun, $row->eksternal_id, $inspektorat_id, $eselon_id, $satker_id, 'ITJEN', '2');
											$rekomendasi_belum_tl       = $this->audit_eksternal_model->get_rekomendasi_apip_status($tahun, $row->eksternal_id, $inspektorat_id, $eselon_id, $satker_id, 'ITJEN', '0');
											$rekomendasi_tidak_dapat_tl = $this->audit_eksternal_model->get_rekomendasi_apip_status($tahun, $row->eksternal_id, $inspektorat_id, $eselon_id, $satker_id, 'ITJEN', '3');
										}
									}

									$jumlah_temuan                = $row->jumlah_temuan * 1;
									$nilai_temuan                 = $row->nilai_temuan * 1;
									if ($tingkat == 1) 
									{
										$jumlah_rekomendasi       = $rekomendasi_kementerian->jumlah_rekomendasi * 1;
									}
									else
									{
										$jumlah_rekomendasi       = $rekomendasi->jumlah_rekomendasi * 1;
									}

									if ($kategori == 'BPK') 
									{
										$nilai_rekomendasi            = $rekomendasi->nilai_rekomendasi * 1;
										$jumlah_sesuai_itjen          = $rekomendasi_sesuai->jumlah_rekomendasi * 1;
										$nilai_sesuai_itjen           = $rekomendasi->sesuai_bpk * 1;
										$jumlah_belum_sesuai_itjen    = $rekomendasi_belum_sesuai->jumlah_rekomendasi * 1;
										$nilai_belum_sesuai_itjen     = $rekomendasi->belum_sesuai_bpk * 1;
										$jumlah_belum_tl_itjen        = $rekomendasi_belum_tl->jumlah_rekomendasi * 1;
										$nilai_belum_tl_itjen         = $rekomendasi->belum_tl_bpk * 1;
										$jumlah_tidak_dapat_tl_itjen  = $rekomendasi_tidak_dapat_tl->jumlah_rekomendasi * 1;
										$nilai_tidak_dapat_tl_itjen   = $rekomendasi->tidak_dapat_tl_bpk * 1;
										$nilai_setoran                = $rekomendasi->sesuai_bpk * 1;
									}
									else
									{
										$nilai_rekomendasi            = $rekomendasi->nilai_rekomendasi * 1;
										$jumlah_sesuai_itjen          = $rekomendasi_sesuai->jumlah_rekomendasi * 1;
										$nilai_sesuai_itjen           = $rekomendasi->sesuai_itjen * 1;
										$jumlah_belum_sesuai_itjen    = $rekomendasi_belum_sesuai->jumlah_rekomendasi * 1;
										$nilai_belum_sesuai_itjen     = $rekomendasi->belum_sesuai_itjen * 1;
										$jumlah_belum_tl_itjen        = $rekomendasi_belum_tl->jumlah_rekomendasi * 1;
										$nilai_belum_tl_itjen         = $rekomendasi->belum_tl_itjen * 1;
										$jumlah_tidak_dapat_tl_itjen  = $rekomendasi_tidak_dapat_tl->jumlah_rekomendasi * 1;
										$nilai_tidak_dapat_tl_itjen   = $rekomendasi->tidak_dapat_tl_itjen * 1;
										$nilai_setoran                = $rekomendasi->sesuai_itjen * 1;
									}

									$t_jml_temuan                 += $jumlah_temuan;
									$t_nilai_temuan               += $nilai_temuan;
									$t_jml_rekomendasi            += $jumlah_rekomendasi;
									$t_nilai_rekomendasi          += $nilai_rekomendasi;
									$t_jml_sesuai_itjen           += $jumlah_sesuai_itjen;
									$t_nilai_sesuai_itjen         += $nilai_sesuai_itjen;
									$t_jml_belum_sesuai_itjen     += $jumlah_belum_sesuai_itjen;
									$t_nilai_belum_sesuai_itjen   += $nilai_belum_sesuai_itjen;
									$t_jml_belum_tl_itjen         += $jumlah_belum_tl_itjen;
									$t_nilai_belum_tl_itjen       += $nilai_belum_tl_itjen;
									$t_jml_tidak_dapat_tl_itjen   += $jumlah_tidak_dapat_tl_itjen;
									$t_nilai_tidak_dapat_tl_itjen += $nilai_tidak_dapat_tl_itjen;
									$t_nilai_setoran              += $nilai_setoran;

									$jumlah_aktual = ($nilai_sesuai_itjen + $nilai_belum_sesuai_itjen + $nilai_belum_tl_itjen + $nilai_tidak_dapat_tl_itjen) * 1;
									if ($jumlah_aktual != $nilai_rekomendasi) 
									{
										$bg_color = '#ffbdbd';
									}
									else
									{
										$bg_color = '';
									}
									?>
									<tr style="background:<?=$bg_color?>;">
										<td align="center"><?=$no++?>.</td>
										<td align="center"><?=$row->judul_lhp?></td>
										<td align="center"><a class="open-detail-temuan-sidebar action-detail" title="Rincian Data" id="temuan-<?=$row->eksternal_id?>"><?=rupiah($jumlah_temuan)?></a></td>
										<td align="right"><?=rupiah($nilai_temuan)?></td>
										<td align="center"><a class="open-detail-rekomendasi-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->eksternal_id?>"><?=rupiah($jumlah_rekomendasi)?></a></td>
										<td align="right"><?=rupiah($nilai_rekomendasi)?></td>
										<td align="center"><a class="open-detail-rekomendasi-4-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->eksternal_id?>"><?=rupiah($jumlah_sesuai_itjen)?></a></td>
										<td align="right"><?=rupiah($nilai_sesuai_itjen)?></td>
										<td align="center"><a class="open-detail-rekomendasi-2-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->eksternal_id?>"><?=rupiah($jumlah_belum_sesuai_itjen)?></a></td>
										<td align="right"><?=rupiah($nilai_belum_sesuai_itjen)?></td>
										<td align="center"><a class="open-detail-rekomendasi-0-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->eksternal_id?>"><?=rupiah($jumlah_belum_tl_itjen)?></a></td>
										<td align="right"><?=rupiah($nilai_belum_tl_itjen)?></td>
										<td align="center"><a class="open-detail-rekomendasi-3-sidebar action-detail" title="Rincian Data" id="rekomendasi-<?=$row->eksternal_id?>"><?=rupiah($jumlah_tidak_dapat_tl_itjen)?></a></td>
										<td align="right"><?=rupiah($nilai_tidak_dapat_tl_itjen)?></td>
										<td align="right"><?=rupiah($nilai_setoran)?></td>
									</tr>
									<?php
								}
								?>
							</tbody>
							<tfoot class="fw800">
								<tr class="tb-header-bg">
									<td colspan="2" align="center">Total</td>
									<td align="center"><?=rupiah($t_jml_temuan)?></td>
									<td align="right"><?=rupiah($t_nilai_temuan)?></td>
									<td align="center"><?=rupiah($t_jml_rekomendasi)?></td>
									<td align="right"><?=rupiah($t_nilai_rekomendasi)?></td>
									<td align="center"><?=rupiah($t_jml_sesuai_itjen)?></td>
									<td align="right"><?=rupiah($t_nilai_sesuai_itjen)?></td>
									<td align="center"><?=rupiah($t_jml_belum_sesuai_itjen)?></td>
									<td align="right"><?=rupiah($t_nilai_belum_sesuai_itjen)?></td>
									<td align="center"><?=rupiah($t_jml_belum_tl_itjen)?></td>
									<td align="right"><?=rupiah($t_nilai_belum_tl_itjen)?></td>
									<td align="center"><?=rupiah($t_jml_tidak_dapat_tl_itjen)?></td>
									<td align="right"><?=rupiah($t_nilai_tidak_dapat_tl_itjen)?></td>
									<td align="right"><?=rupiah($t_nilai_setoran)?></td>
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
			"paging": false,
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"aaSorting": [],
			"buttons": [
			'colvis',
			'copyHtml5',
			'csvHtml5',
			'excelHtml5',
			'print'
			],
		});

		$('.open-detail-temuan-sidebar').bind('click', function(e) {
			e.preventDefault();
			var eksternal_id = $(this).attr("id").split("-")[1];
			var tingkat      = $("#tingkat").val();
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/report_eksternal/eksternal_rekap_detail_temuan/'+btoa("ALL")+'/'+btoa(tingkat)+'/'+btoa(eksternal_id),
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
						$('.sidebar_tlhp').html(data);
						$(".sidebar_tlhp").toggleClass('is-shift-sidebar-tlhp');
					}, 500);
				}
			});
		});

		// ALL
		$('.open-detail-rekomendasi-sidebar').bind('click', function(e) {
			e.preventDefault();
			var eksternal_id = $(this).attr("id").split("-")[1];
			var tingkat = $("#tingkat").val();
			var kategori = $("#kategori").val();
			openDetailRekomendasi(eksternal_id, tingkat, kategori, "ALL");
		});

		// Sesuai
		$('.open-detail-rekomendasi-4-sidebar').bind('click', function(e) {
			e.preventDefault();
			var eksternal_id = $(this).attr("id").split("-")[1];
			var tingkat = $("#tingkat").val();
			var kategori = $("#kategori").val();
			openDetailRekomendasi(eksternal_id, tingkat, kategori, "4");
		});

		// Belum Sesuai
		$('.open-detail-rekomendasi-2-sidebar').bind('click', function(e) {
			e.preventDefault();
			var eksternal_id = $(this).attr("id").split("-")[1];
			var tingkat = $("#tingkat").val();
			var kategori = $("#kategori").val();
			openDetailRekomendasi(eksternal_id, tingkat, kategori, "2");
		});

		// Belum Ditindaklanjuti
		$('.open-detail-rekomendasi-0-sidebar').bind('click', function(e) {
			e.preventDefault();
			var eksternal_id = $(this).attr("id").split("-")[1];
			var tingkat = $("#tingkat").val();
			var kategori = $("#kategori").val();
			openDetailRekomendasi(eksternal_id, tingkat, kategori, "0");
		});

		// Tidak Dapat Ditindaklanjuti
		$('.open-detail-rekomendasi-3-sidebar').bind('click', function(e) {
			e.preventDefault();
			var eksternal_id = $(this).attr("id").split("-")[1];
			var tingkat = $("#tingkat").val();
			var kategori = $("#kategori").val();
			openDetailRekomendasi(eksternal_id, tingkat, kategori, "3");
		});

		function openDetailRekomendasi(eksternal_id, tingkat, kategori, status_itjen) 
		{
			if (kategori == 'BPK') 
			{
				status_bpk   = status_itjen;
				status_itjen = 'ALL';
			}
			else
			{
				status_bpk = 'ALL';
				status_itjen = status_itjen;
			}

			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/report_eksternal/eksternal_rekap_detail_rekomendasi/'+btoa("ALL")+'/'+btoa(tingkat)+'/'+btoa(eksternal_id)+'/<?=base64_encode($inspektorat_id)?>/<?=base64_encode($eselon_id)?>/<?=base64_encode($satker_id)?>/'+btoa(status_itjen)+'/'+btoa(status_bpk),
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
						$('.sidebar_tlhp').html(data);
						$(".sidebar_tlhp").toggleClass('is-shift-sidebar-tlhp');
					}, 500);
				}
			});
		}
	});
</script>
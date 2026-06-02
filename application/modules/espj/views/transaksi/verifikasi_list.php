<?php
function tanggal_indo($tanggal, $cetak_hari = false){
	$hari = array ( 1 =>    'Senin',
		'Selasa',
		'Rabu',
		'Kamis',
		'Jumat',
		'Sabtu',
		'Minggu'
	);

	$bulan = array (1 =>   'Januari',
		'Februari',
		'Maret',
		'April',
		'Mei',
		'Juni',
		'Juli',
		'Agustus',
		'September',
		'Oktober',
		'November',
		'Desember'
	);
	$split    = explode('-', $tanggal);
	$tgl_indo = $split[2] . ' ' . $bulan[ (int)$split[1] ] . ' ' . $split[0];

	if ($cetak_hari) {
		$num = date('N', strtotime($tanggal));
		return $hari[$num] . ', ' . $tgl_indo;
	}
	return $tgl_indo;
}
?>
<?php
if ($result)
{
	?>
	<div class="accordion kegiatan-content">
		<?php
		foreach ($result as $row)
		{
			$detail_pelaksana          = $this->spj_model->get_detail_pelaksana($row->spj_id, 'ALL');
			$detail_pelaksana_waiting  = $this->spj_model->get_detail_pelaksana_waiting($row->id);
			$detail_pelaksana_waiting2 = $this->spj_model->get_detail_pelaksana_waiting2($row->id);
			$detail_pelaksana_non      = $this->spj_model->get_detail_pelaksana_non($row->id);
			$pelaksana_tugas           = $this->spj_model->get_jumlah_pelaksana_tugas($row->id, $row->spj_id);

			$transportasi              = $this->spj_model->sum_biaya_spj($row->spj_id, 'ALL', 1);
			$harian                    = $this->spj_model->sum_biaya_spj($row->spj_id, 'ALL', 2);
			$penginapan                = $this->spj_model->sum_biaya_spj($row->spj_id, 'ALL', 3);
			$representasi              = $this->spj_model->sum_biaya_spj($row->spj_id, 'ALL', 4);

			$verifikasi_all            = COUNT($this->spj_model->cek_verifikasi($row->spj_id, 'ALL', 'ALL'));
			$verifikasi_pending        = COUNT($this->spj_model->cek_verifikasi($row->spj_id, 'ALL', '0'));
			$verifikasi_done           = COUNT($this->spj_model->cek_verifikasi($row->spj_id, 'ALL', '1'));

			$verifikasi2_all            = COUNT($this->spj_model->cek_verifikasi2($row->spj_id, 'ALL', 'ALL'));
			$verifikasi2_pending        = COUNT($this->spj_model->cek_verifikasi2($row->spj_id, 'ALL', '0'));
			$verifikasi2_done           = COUNT($this->spj_model->cek_verifikasi2($row->spj_id, 'ALL', '1'));

			if (($verifikasi_pending + $verifikasi2_pending) > 0)
			{
				if (($verifikasi_all + $verifikasi2_all) == ($verifikasi_pending + $verifikasi2_pending))
				{
					$status_verifikasi = '<span><i class="fa fa-warning fcred"></i> Belum Verifikasi</span>';
				}
				else
				{
					$status_verifikasi = '<span><i class="fa fa-info-circle fcorange"></i> Sudah Verifikasi Sebagian</span>';
				}
			}
			else
			{
				$status_verifikasi = '<span><i class="fa fa-check-circle fcgreen"></i> Sudah Verifikasi</span>';
			}

			$this->db->select("a.*, b.nama as provinsi_nama, c.nama as kota_nama, d.nama as negara_nama");
			$this->db->from("z_audit_internal_lokasi a");
			$this->db->join("z_parameter_satker_provinsi b","a.provinsi_id = b.id","LEFT");
			$this->db->join("z_parameter_satker_kabkota c","a.kabkota_id = c.id","LEFT");
			$this->db->join("z_parameter_satker_negara d","a.negara_id = d.id","LEFT");
			$this->db->where("a.internal_id",$row->id);
			$this->db->where("a.deleted",0);
			$lokasi = $this->db->get()->result();

			if ($row->tipe_pengawasan == 'Audit') { $bg_tipe = '#001F3F'; } else if ($row->tipe_pengawasan == 'Reviu') { $bg_tipe = '#605ca8'; } else if ($row->tipe_pengawasan == 'Evaluasi') { $bg_tipe = '#0073b7'; } else if ($row->tipe_pengawasan == 'Pemantauan/Monitoring') { $bg_tipe = '#F012BE'; } else if ($row->tipe_pengawasan == 'Non Audit') { $bg_tipe = '#00a65a'; } else if ($row->tipe_pengawasan == 'Pengawasan Lainnya') { $bg_tipe = '#FF851B'; } else { $bg_tipe = '#777'; }

			if ($row->start_date == $row->end_date)
			{
				$tanggal_pelaksanaan = tanggal_indo(date('Y-m-d', strtotime($row->start_date)), true);
			}
			else
			{
				$tanggal_pelaksanaan = tanggal_indo(date('Y-m-d', strtotime($row->start_date)), true).' s.d '.tanggal_indo(date('Y-m-d', strtotime($row->end_date)), true);
			}

			if ($row->status_spj == 1)
			{
				$status_spj    = '<i class="fa fa-clock-o"></i> Menunggu Persetujuan PPK';
				$status_spj_bg = '#fcfab6';
				$status_spj_cl = 'red';
				$label_btn     = 'Proses';
				$color_btn     = '#f96d01';
			}
			else if ($row->status_spj == 7)
			{
				$status_spj    = '<i class="fa fa-times-circle fw800 mr-1"></i> Dikembalikan Bendahara';
				$status_spj_bg = '#fcfab6';
				$status_spj_cl = 'red';
				$label_btn     = 'Proses';
				$color_btn     = '#f96d01';
			}
			else
			{
				$status_spj    = '<i class="fa fa-check-circle"></i> Diterima PPK';
				$status_spj_bg = 'aliceblue';
				$status_spj_cl = 'darkslateblue';
				$label_btn     = 'Verifikasi';
				$color_btn     = '#0069d9';
			}
			?>
			<div class="card width-available box-border">
				<div class="card-header pd0" id="heading-kegiatan-<?=$row->id?>" style="background-image: url('<?=base_url()?>/uploads/icon/bgcard-content-spj.png');background-repeat: no-repeat;background-size: cover;">
					<div class="row m-0">
						<div class="col-sm-12">
							<button class="btn btn-link collapsed width-available pd0 fs14" id="<?=$row->id?>" type="button" data-toggle="collapse" data-target="#collapse-kegiatan-<?=$row->id?>" aria-expanded="false" aria-controls="collapse-kegiatan-<?=$row->id?>" style="text-align: left;">
								<span class="ribbon"><i class="ion-radio-waves mr-1"></i> <?=$row->pelaksana?></span>
								<span class="ribbon-second" style="background: <?=$bg_tipe?>;"><i class="fas fa-tags fs10 mr-1"></i> <?=$row->tipe_pengawasan?></span>
								<span class="ribbon-third"><?=$row->nomor_st?></span>
								<span class="ribbon-right"><i class="ion-android-calendar mr-1"></i> <?=$tanggal_pelaksanaan?></span>
								<div class="row mt-2 mb-2" style="display: block;">
									<div class="col-sm-12">
										<span class="fcgrey fw400"><?php if ($row->judul_spj != null ) { echo $row->judul_spj; } else if ($row->judul != '') { echo $row->judul; } else { echo $row->tugas; }?></span>
									</div>
								</div>
								<div class="row">
									<div class="col-sm-12">
										<div class="fs12 mb-2">
											<span class="mr-3 fcgrey fw400"><i class="fa fa-square fcgreen mr-1"></i> Active : <b class="fcgrey fw400"><?=rupiah(COUNT($detail_pelaksana))?></b></span>
											<span class="mr-3 fcgrey fw400"><i class="fa fa-square fcorange mr-1"></i> Waitting : <b class="fcgrey fw400"><?=rupiah(COUNT($detail_pelaksana_waiting) + COUNT($detail_pelaksana_waiting2))?></b></span>
											<span class="fcgrey fw400"><i class="fa fa-square fcred mr-1"></i> Non-Active : <b class="fcgrey fw400"><?=rupiah(COUNT($detail_pelaksana_non))?></b></span>
										</div>
										<div class="ribbon-bottom fs12" style="background:<?=$status_spj_bg?>;color: <?=$status_spj_cl?>;">
											<span class="fw800"><?=$status_spj?></span>
										</div>
										<div class="ribbon-bottom fs12">
											<span class="fw800 fcdarkblue"><?=$status_verifikasi?></span>
										</div>
										<div class="ribbon-bottom fs12">
											<?php
											if ($lokasi)
											{
												echo '<span>';
												echo '<i class="ion-android-pin fcred"></i>';
												foreach ($lokasi as $row_lokasi)
												{
													if ($row->jenis_perjadin == 1)
													{
														?>
														<b class="fcdarkblue"><?=$row_lokasi->negara_nama?><?php if (COUNT($lokasi) > 1) { echo " - "; } else { echo ""; } ?></b>
														<?php
													}
													else
													{
														?>
														<b class="fcdarkblue"><?=$row_lokasi->provinsi_nama?><?php if ($row_lokasi->kota_nama != '') { echo ", ".$row_lokasi->kota_nama; } ?><?php if (COUNT($lokasi) > 1) { echo " - "; } else { echo ""; } ?></b>
														<?php
													}
													?>
													<?php
												}
												echo '</span>';
												echo '<span class="ml-1 mr-1"> | </span>';
											}
											else
											{
												if ($row->provinsi != '')
												{
													echo '<span>';
													echo '<i class="ion-android-pin fcred"></i>';
													echo '<b class="fcdarkblue">'.$row->provinsi.', '.$row->lokasi.'</b>';
													echo '</span>';
													echo '<span class="ml-1 mr-1"> | </span>';
												}
											}
											?>
											<span><i class="ion-clipboard fcred"></i> <b class="fcdarkblue"><?=$row->sub_tipe_pengawasan?></b></span>
											<span class="ml-1 mr-1"> | </span>
											<span><i class="ion-android-people fcred"></i> <b class="fcdarkblue"><?=rupiah($pelaksana_tugas->jumlah)?> Orang</b></span>
										</div>
										<div class="ribbon-bottom fs12">
											<span class="fw800 fcdarkblue">
												<?php 
												if ($row->kode_kegiatan == '4491' && $row->kode_output == 'EBA' && $row->kode_rincian_output == '994') { 
													echo '<i class="fa fa-dot-circle-o mr-1"></i>Operasional'; 
												} else { 
													echo '<i class="fa fa-dot-circle-o mr-1"></i>Non-Operasional'; 
												}; 
												?>	
											</span>
										</div>
									</div>
									<!-- <div class="col-sm-4"> -->
										<!-- <div class="card p-2 mb-2" style="border: 1px dashed #2f72a9;box-shadow: none;display: flow-root;background: transparent;">
											<?php
											if ($transportasi->sub_total > 0)
											{
												?>
												<span class="fcgrey fw400 fs14 float-left">Transportasi</span> <span class="fcgrey fw400 fs14 float-right"><?=rupiah($transportasi->sub_total)?></span>
												<?php
											}
											?>
											<br>
											<?php
											if ($harian->sub_total > 0)
											{
												?>
												<span class="fcgrey fw400 fs14 float-left">Uang Harian</span> <span class="fcgrey fw400 fs14 float-right"><?=rupiah($harian->sub_total)?></span>
												<?php
											}
											?>
											<br>
											<?php
											if ($penginapan->sub_total > 0)
											{
												?>
												<span class="fcgrey fw400 fs14 float-left">Biaya Penginapan</span> <span class="fcgrey fw400 fs14 float-right"><?=rupiah($penginapan->sub_total)?></span>
												<?php
											}
											?>
											<br>
											<?php
											if ($representasi->sub_total > 0)
											{
												?>
												<span class="fcgrey fw400 fs14 float-left">Uang Representasi</span> <span class="fcgrey fw400 fs14 float-right"><?=rupiah($representasi->sub_total)?></span>
												<?php
											}
											?>
										</div> -->

										<!-- <div class="card p-2 mb-2" style="border: 1px dashed #2f72a9;box-shadow: none;display: flow-root;background: transparent;">
											<span class="fcgrey fw400 fs14 float-left">Total Biaya</span> <span class="fcgrey fw400 fs14 float-right"><?=rupiah($transportasi->sub_total + $harian->sub_total + $penginapan->sub_total + $representasi->sub_total)?></span>
										</div> -->
									<!-- </div> -->
									<div class="col-sm-12" style="display: inline-flex;justify-content: right;right: 0;bottom: 0;margin-bottom: 10px;">
										<div class="card px-2 pt-1 mb-0" style="border: 1px dashed #2f72a9;box-shadow: none;display: flow-root;background: #d4eeb7;">
											<span class="fcgreen fw800 fs14 float-left mr-1">Total Biaya : </span> <span class="fcgreen fw800 fs14 float-right"><?=rupiah($transportasi->sub_total + $harian->sub_total + $penginapan->sub_total + $representasi->sub_total)?></span>
										</div>
										<a class="btn btn-secondary ml-2 btn-sm fw800 detail" type="button" value="detail" name="detail" id="<?=$row->id?>:<?=$row->spj_id?>" style=";background: <?=$color_btn?>;border-color: <?=$color_btn?>;color: white;float: right;"><?=$label_btn?></a>
									</div>
								</div>
							</button>
						</div>
					</div>
				</div>
			</div>
			<?php
		}
		?>
	</div>
	<?php
}
else
{
	?>
	<div class="col-sm-12 bg-white mb-2" style="text-align-last:center;">
		<img src="<?php echo base_url(); ?>uploads/icon/no_available.jpg" class="user-image" style="width: 60%;">
	</div>
	<?php
}
?>

<script type="text/javascript">
	// function search
	var qsRegex;
	var buttonFilter;

	var $grid = $('.kegiatan-content').isotope({
		itemSelector: '.box-border',
		layoutMode: 'fitRows',
		filter: function() {
			var $this = $(this);
			var searchResult = qsRegex ? $this.text().match( qsRegex ) : true;
			var buttonResult = buttonFilter ? $this.is( buttonFilter ) : true;
			return searchResult && buttonResult;
		}
	});

	var $search = $('.search-data').keyup( debounce( function() {
		qsRegex = new RegExp( $search.val(), 'gi' );
		$grid.isotope();
	}) );

	function debounce( fn, threshold ) {
		var timeout;
		return function debounced() {
			if ( timeout ) {
				clearTimeout( timeout );
			}
			function delayed() {
				fn();
				timeout = null;
			}
			setTimeout( delayed, threshold || 100 );
		};
	}
</script>

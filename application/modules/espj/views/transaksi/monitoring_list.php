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
			$this->db->select("COUNT(*) as jumlah");
			$this->db->from("z_audit_internal_auditor");
			$this->db->where("internal_id",$row->id);
			$this->db->where("deleted",0);
			$this->db->group_by("internal_id");
			$auditor = $this->db->get()->row();

			$this->db->select("*");
			$this->db->from("z_spj");
			$this->db->where("internal_id",$row->id);
			$this->db->where("kategori",1);
			$this->db->where("deleted",0);
			$spj = $this->db->get()->row();

			$this->db->select("*");
			$this->db->from("z_spj_pelaksana");
			$this->db->where("spj_id",$spj->id);
			$this->db->where("internal_id",$row->id);
			$this->db->where("internal_auditor_id",$row->internal_auditor_id);
			$this->db->where("deleted",0);
			$spj_pelaksana = $this->db->get()->row();

			$this->db->select("*", false);
			$this->db->from("z_spj_lampiran");
			$this->db->where("internal_id", $row->id);
			$this->db->where("spj_id", $spj->id);
			$this->db->where("kategori", "PEMBAYARAN SPJ");
			$this->db->where("deleted", 0);
			$lampiran_pembayaran = $this->db->get()->row();

			$this->db->select("a.*, b.nama as provinsi_nama, c.nama as kota_nama, d.nama as negara_nama");
			$this->db->from("z_audit_internal_lokasi a");
			$this->db->join("z_parameter_satker_provinsi b","a.provinsi_id = b.id","LEFT");
			$this->db->join("z_parameter_satker_kabkota c","a.kabkota_id = c.id","LEFT");
			$this->db->join("z_parameter_satker_negara d","a.negara_id = d.id","LEFT");
			$this->db->where("a.internal_id",$row->id);
			$this->db->where("a.deleted",0);
			$lokasi = $this->db->get()->result();

			$detail_pelaksana          = $this->spj_model->get_detail_pelaksana($spj->id, 'ALL');
			$detail_pelaksana_waiting  = $this->spj_model->get_detail_pelaksana_waiting($row->id);
			$detail_pelaksana_waiting2 = $this->spj_model->get_detail_pelaksana_waiting2($row->id);
			$detail_pelaksana_non      = $this->spj_model->get_detail_pelaksana_non($row->id);

			$transportasi              = $this->spj_model->sum_biaya_spj($spj->id, 'ALL', 1);
			$harian                    = $this->spj_model->sum_biaya_spj($spj->id, 'ALL', 2);
			$penginapan                = $this->spj_model->sum_biaya_spj($spj->id, 'ALL', 3);
			$representasi              = $this->spj_model->sum_biaya_spj($spj->id, 'ALL', 4);

			$daftar_bukti_done         = COUNT($this->spj_model->cek_bukti_fisik($spj->id, 'ALL', 'ALL', 'DONE')) + COUNT($this->spj_model->cek_bukti_fisik_visum($spj->id, 'ALL', 'DONE'));
			$daftar_bukti_all          = COUNT($this->spj_model->cek_bukti_fisik($spj->id, 'ALL', 'ALL', 'ALL')) + COUNT($this->spj_model->cek_bukti_fisik_visum($spj->id, 'ALL', 'ALL'));

			if ($daftar_bukti_done > 0)
			{
				if ($daftar_bukti_done == $daftar_bukti_all)
				{
					$status_bukti       = '<i class="fa fa-check-circle"></i> Bukti Fisik : Sudah Lengkap';
					$status_bukti_color = 'alert-success';
				}
				else
				{
					$status_bukti       = '<i class="fa fa-warning"></i> Bukti Fisik : Sudah Sebagian';
					$status_bukti_color = 'alert-yellow';
				}
			}
			else
			{
				$status_bukti       = '<i class="fa fa-info-circle"></i> Bukti Fisik : Belum Diterima';
				$status_bukti_color = 'alert-danger';
			}

			if ($row->tipe_pengawasan == 'Audit') { $bg_tipe = '#001F3F'; } else if ($row->tipe_pengawasan == 'Reviu') { $bg_tipe = '#605ca8'; } else if ($row->tipe_pengawasan == 'Evaluasi') { $bg_tipe = '#0073b7'; } else if ($row->tipe_pengawasan == 'Pemantauan/Monitoring') { $bg_tipe = '#F012BE'; } else if ($row->tipe_pengawasan == 'Non Audit') { $bg_tipe = '#00a65a'; } else if ($row->tipe_pengawasan == 'Pengawasan Lainnya') { $bg_tipe = '#FF851B'; } else { $bg_tipe = '#777'; }

			if ($row->start_date == $row->end_date)
			{
				$tanggal_pelaksanaan = tanggal_indo(date('Y-m-d', strtotime($row->start_date)), true);
			}
			else
			{
				$tanggal_pelaksanaan = tanggal_indo(date('Y-m-d', strtotime($row->start_date)), true).' s.d '.tanggal_indo(date('Y-m-d', strtotime($row->end_date)), true);
			}

			if ($row->status_spj == '0')
			{
				$status_spj       = '<i class="fa fa-info-circle"></i> Belum Diajukan';
				$status_spj_cl = '#6c757d';
			}
			else if ($row->status_spj == '1')
			{
				$status_spj       = '<i class="fa fa-clock-o"></i> Menunggu Persetujuan PPK';
				$status_spj_cl = 'orange';
			}
			else if ($row->status_spj == '2')
			{
				$status_spj       = '<i class="fa fa-check-circle"></i> Diterima PPK';
				$status_spj_cl = '#3c8dbc';
			}
			else if ($row->status_spj == '3')
			{
				$status_spj       = '<i class="fa fa-star"></i> Menunggu Persetujuan Bendahara';
				$status_spj_cl = '#28a745';
			}
			else if ($row->status_spj == '4')
			{
				$status_spj       = '<i class="fa fa-times-circle"></i> Dikembalikan PPK';
				$status_spj_cl = '#dc3545';
			}
			else if ($row->status_spj == '5')
			{
				$status_spj       = '<i class="fa fa-clock-o"></i> Proses Pembayaran';
				$status_spj_cl = '#ffc107';
			}
			else if ($row->status_spj == '6')
			{
				$status_spj       = '<i class="fa fa-thumbs-up"></i> Telah Dibayar';
				$status_spj_cl = '#28a745';
			}
			else if ($row->status_spj == '7')
			{
				$status_spj       = '<i class="fa fa-ban"></i> Dikembalikan Bendahara';
				$status_spj_cl = '#dc3545';
			}
			else
			{
				if ($row->sppd_verifikasi == '0')
				{
					$status_spj       = '<i class="fa fa-info-circle"></i> SPD Belum Terbit';
					$status_spj_cl = '#6c757d';
				}
				else
				{
					$status_spj       = '<i class="fa fa-info-circle"></i> SPJ Belum Dibuat';
					$status_spj_cl = '#6c757d';
				}
			}

			if (trim($row->spby) != '')
			{
				$spby_color = '#28a745';
				$spby_nomor = '<i class="fa fa-check-circle"></i> SPBy : '.$row->spby.' by <b style="color:black;">'.$row->spby_by_name.'</b> On '.tanggal($row->spby_on).' '.date('H:i A', strtotime($row->spby_on));
			}
			else
			{
				$result_spby = $this->spby_model->get_list('PERJADIN', $spj->id);
				if ($result_spby) {
					$i++;
					foreach ($result_spby as $row_spby) {
						$data_spby['union'][$i][] = $row_spby->nomor;
					}
					$impSpby = implode(", ", $data_spby['union'][$i]);
					$spby_color = '#28a745';
					$spby_nomor = '<i class="fa fa-check-circle"></i> SPBy : '.$impSpby.' By <b class="text-dark">'.$result_spby[0]->created_name.'</b> On '.tanggal($result_spby[0]->created_on).' '.date('H:i A', strtotime($result_spby[0]->created_on));
				} else {
					$spby_color = '#f96d01';
					$spby_nomor = '<i class="fa fa-info-circle"></i> SPBy (Surat Perintah Bayar) Belum Tersedia';
				}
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
								<div class="row mt-2" style="display: block;">
									<div class="col-sm-12">
										<span class="fcgrey fw400"><?php if ($row->judul_spj != null ) { echo $row->judul_spj; } else if ($row->judul != '') { echo $row->judul; } else { echo $row->tugas; }?></span>
									</div>
								</div>
							</button>
							<div class="row">
								<div class="col-sm-12 fs12">
									<div class="fs12 mb-2 mt-2">
										<?php
										if ($row->nomor_spj != null)
										{
											?>
											<span class="mr-3 fw400 fs12 badge badge-default" style="background: gainsboro;"><i class="ion ion-clipboard mr-1"></i> <b><?=$row->nomor_spj?></b></span>
											<?php
										}
										?>
										<span class="mr-3 fcgrey fw400"><i class="fa fa-square fcgreen mr-1"></i> Active : <b class="fcgrey fw400"><?=rupiah(COUNT($detail_pelaksana))?></b></span>
										<span class="mr-3 fcgrey fw400"><i class="fa fa-square fcorange mr-1"></i> Waitting : <b class="fcgrey fw400"><?=rupiah(COUNT($detail_pelaksana_waiting) + COUNT($detail_pelaksana_waiting2))?></b></span>
										<span class="fcgrey fw400"><i class="fa fa-square fcred mr-1"></i> Non-Active : <b class="fcgrey fw400"><?=rupiah(COUNT($detail_pelaksana_non))?></b></span>
									</div>

									<div class="fs12 mt-2">
										<div class="ribbon-bottom" style="color: <?=$spby_color?>;">
											<span class="fw800"><?=$spby_nomor?></span>
										</div>
										<?php
										if ($daftar_bukti_all > 0)
										{
											?>
											<div class="ribbon-bottom <?=$status_bukti_color?>">
												<span class="fw800"><?=$status_bukti?></span>
											</div>
											<?php
										}
										?>
									</div>

									<div class="ribbon-bottom" style="color: <?=$status_spj_cl?>;">
										<span class="fw800"><?=$status_spj?></span>
									</div>
									<div class="ribbon-bottom">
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
										<span><i class="ion-android-people fcred"></i> <b class="fcdarkblue"><?=rupiah($auditor->jumlah)?> Orang</b></span>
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
								<div class="col-sm-12" style="display: inline-flex;justify-content: right;right: 0;bottom: 0;margin-bottom: 10px;">
									<?php
									if ($this->auth->role_id() == 1 || $this->auth->role_id() == 5 || $this->auth->role_id() == 13 || $this->auth->role_id() == 14 || $this->auth->role_id() == 15)
									{
										if ($spj)
										{
											?>
											<div class="card px-2 pt-1 mb-0" style="border: 1px dashed #2f72a9;box-shadow: none;display: flow-root;background: #d4eeb7;">
												<span class="fcgreen fw800 fs14 float-left mr-1">Total Biaya : </span> <span class="fcgreen fw800 fs14 float-right"><?=rupiah($transportasi->sub_total + $harian->sub_total + $penginapan->sub_total + $representasi->sub_total)?></span>
											</div>
											<?php
										}
									}
									?>
									<?php
									if ($row->status_spj == 4)
									{
										?>
										<a class="btn btn-secondary btn-sm fw800 detail" type="button" value="detail" name="detail" id="<?=$row->id?>:<?=$spj->id?>" style="border-color: #f96d01;background: #f96d01;color: white;">Ajukan Ulang</a>
										<?php
									}
									else
									{
										if ($spj)
										{
											?>
											<a class="btn btn-secondary btn-sm ml-2 fw800 detail" type="button" value="detail" name="detail" id="<?=$row->id?>:<?=$spj->id?>" style="border-color: #f96d01;background: #f96d01;color: white;">Detail</a>
											<!-- <a class="btn btn-info btn-sm ml-2 fw800 download-spj" id="<?=$row->id?>:<?=$spj->id?>:<?=$spj_pelaksana->id?>" style="color: white;">Download SPJ</a> -->
											<?php
											if ($lampiran_pembayaran)
											{
												?>
												<a href="<?=base_url().'uploads/lampiran/espj/'.$lampiran_pembayaran->file_pendukung?>" class="btn btn-info btn-sm ml-2 fw800 download-bukti-transfer" id="<?=$row->id?>:<?=$spj->id?>" style="color: white;" target="_blank">Download Bukti Transfer</a>
												<?php
											}
										}
									}
									?>
								</div>
							</div>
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

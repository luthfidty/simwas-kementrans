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
      		$this->db->select("*", false);
			$this->db->from("z_spj_non_lampiran");
			$this->db->where("spj_non_id", $row->id);
			$this->db->where("kategori", "PEMBAYARAN SPJ");
			$this->db->where("deleted", 0);
			$lampiran_pembayaran = $this->db->get()->row();

			$total_spj = $this->spj_non_model->sum_detail_non_spj($row->id);
			$tanggal_pelaksanaan = tanggal_indo(date('Y-m-d', strtotime($row->created_on)), true);

			$daftar_bukti_done = COUNT($this->spj_non_model->cek_bukti_fisik($row->id, 'DONE'));
			$daftar_bukti_all  = COUNT($this->spj_non_model->cek_bukti_fisik($row->id, 'ALL'));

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

      		if (trim($row->spby) != '')
			{
				$spby_color = '#28a745';
				$spby_nomor = '<i class="fa fa-check-circle"></i> SPBy : '.$row->spby.' by <b style="color:black;">'.$row->spby_by_name.'</b> On '.tanggal($row->spby_on).' '.date('H:i A', strtotime($row->spby_on));
			}
			else
			{
				$result_spby = $this->spby_model->get_list('PAKET MEETING', $row->id);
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

      		if ($row->status == '0')
			{
				$status_spj       = '<i class="fa fa-info-circle"></i> Belum Diajukan';
				$status_spj_cl = '#6c757d';
			}
			else if ($row->status == '1')
			{
				$status_spj       = '<i class="fa fa-clock-o"></i> Menunggu Persetujuan PPK';
				$status_spj_cl = 'orange';
			}
			else if ($row->status == '2')
			{
				$status_spj       = '<i class="fa fa-check-circle"></i> Diterima PPK';
				$status_spj_cl = '#3c8dbc';
			}
			else if ($row->status == '3')
			{
				$status_spj       = '<i class="fa fa-star"></i> Menunggu Persetujuan Bendahara';
				$status_spj_cl = '#28a745';
			}
			else if ($row->status == '4')
			{
				$status_spj       = '<i class="fa fa-times-circle"></i> Dikembalikan PPK';
				$status_spj_cl = '#dc3545';
			}
			else if ($row->status == '5')
			{
				$status_spj       = '<i class="fa fa-clock-o"></i> Proses Pembayaran';
				$status_spj_cl = '#ffc107';
			}
			else if ($row->status == '6')
			{
				$status_spj       = '<i class="fa fa-thumbs-up"></i> Telah Dibayar';
				$status_spj_cl = '#28a745';
			}
			else if ($row->status == '7')
			{
				$status_spj       = '<i class="fa fa-ban"></i> Dikembalikan Bendahara';
				$status_spj_cl = '#dc3545';
			}
			else
			{
        		$status_spj       = '<i class="fa fa-info-circle"></i> Belum Diajukan';
				$status_spj_cl = '#6c757d';
			}
			?>
			<div class="card width-available box-border">
        		<div class="card-header pd0" id="heading-kegiatan-<?=$row->id?>" style="background-image: url('<?=base_url()?>/uploads/icon/bgcard-content-spj.png');background-repeat: no-repeat;background-size: cover;">
					<div class="row m-0">
						<div class="col-sm-12">
							<button class="btn btn-link collapsed width-available pd0 fs14" id="<?=$row->id?>" type="button" data-toggle="collapse" data-target="#collapse-kegiatan-<?=$row->id?>" aria-expanded="false" aria-controls="collapse-kegiatan-<?=$row->id?>" style="text-align: left;">
								<span class="ribbon bg-purple"><i class="ion-radio-waves mr-1"></i> <?=$row->pelaksana?></span>
								<?php
								if ($row->nomor_st != '')
								{
								?>
								<span class="ribbon-second bg-warning"><i class="fas fa-user fs10 mr-1"></i> <?=$row->pegawai_nama?></span>
								<span class="ribbon-third"><?=$row->nomor_st?></span>
								<?php
								}
								else
								{
								?>
								<span class="ribbon-third fw800 bg-warning"><i class="fas fa-user fs10 mr-1"></i> <?=$row->pegawai_nama?></span>
								<?php
								}
								?>
								<span class="ribbon-right" style="background: #e9dcff;"><i class="ion-android-calendar mr-1"></i> <?=$tanggal_pelaksanaan?></span>
								<div class="row mt-2 mb-2" style="display: block;">
									<div class="col-sm-12">
										<span class="fcgrey fw400"><?=$row->uraian?></span>
									</div>
								</div>
							</button>
							<div class="row">
								<div class="col-sm-12 fs12">
								<div class="ribbon-bottom" style="background: #e9dcff;color: <?=$spby_color?>;">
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
								<div class="col-sm-12 fs12">
									<div class="ribbon-bottom" style="background: #e9dcff;color: <?=$status_spj_cl?>;">
										<span class="fw800"><?=$status_spj?></span>
									</div>
									<div class="ribbon-bottom" style="background: #e9dcff;color:#3949ab;">
										<?=$row->jenis_belanja_akun?> - <?=$row->jenis_belanja?>
									</div>
                  					<div class="ribbon-bottom" style="background: #e9dcff;color:#3949ab;">
										<?=$row->jenis_belanja_sub_akun?> - <?=$row->jenis_belanja_sub?>
									</div>
                  					<div class="ribbon-bottom" style="background: #e9dcff;color:#3949ab;">
										<?=$row->jenis_belanja_sub_detail?>
									</div>
								</div>
								<div class="col-sm-12" style="display: inline-flex;justify-content: right;right: 0;bottom: 0;margin-bottom: 10px;">
									<div class="card px-2 pt-1 mb-0" style="border: 1px dashed #2f72a9;box-shadow: none;display: flow-root;background: #d4eeb7;">
										<span class="fcgreen fw800 fs14 float-left mr-1">Total Biaya : </span> <span class="fcgreen fw800 fs14 float-right"><?=rupiah($total_spj->total)?></span>
									</div>
									<?php
									if ($row->status == 4)
									{
										?>
										<a class="btn btn-secondary btn-sm fw800 detail-nonperjadin" type="button" value="detail" name="detail" id="<?=$row->id?>" style="border-color: #f96d01;background: #f96d01;color: white;">Ajukan Ulang</a>
										<?php
									}
									else
									{
										?>
										<a class="btn btn-secondary btn-sm ml-2 fw800 detail-nonperjadin" type="button" value="detail" name="detail" id="<?=$row->id?>" style="border-color: #f96d01;background: #f96d01;color: white;">Detail</a>
										<?php
										if ($lampiran_pembayaran)
										{
											?>
											<a href="<?=base_url().'uploads/lampiran/espj/'.$lampiran_pembayaran->file_pendukung?>" class="btn btn-info btn-sm ml-2 fw800 download-bukti-transfer" id="<?=$row->id?>" style="color: white;" target="_blank">Download Bukti Transfer</a>
											<?php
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
	<div class="col-12 bg-white mb-2" style="text-align-last:center;">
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

<?php
if ($header->program_prioritas == 1) {
	?>
	<button type="button" class="btn btn-sm btn-default border-0 rounded-pill px-3 mr-2" title="Program Prioritas"><i class="fa fa-check-circle text-success"></i> <span class="fw400" style="font-family: system-ui;">Program Prioritas</span></button>
	<?php
}

$label_alert_laporan   = '';
if ($header->st_status == 2)
{
	$cut_off = '2021-07-01';
	if (strtotime($header->start_date) > strtotime($cut_off))
	{
		if (!$dokumen_laporan)
		{
			date_default_timezone_set("Asia/Jakarta");
			$time   = date('Y-m-d H:i:s');
			$durasi = (strtotime($time) - strtotime($header->end_date));
			$a      = floor($durasi / 86400);
			$sisa   = $durasi % 86400;
			$b      = floor($sisa / 3600);
			$sisa   = $sisa % 3600;
			$c      = floor($sisa / 60);
			$sisa   = $sisa % 60;
			$d      = floor($sisa / 1);

			$upload_laporan = true;
			if ($header->sub_tipe_id == 71) {
				$batas_laporan = 2;
				if ($a > 0) {
					$class     = 'alert-danger';
					$bgColor   = 'red';
					$fontColor = 'white';
					if ($a == 1) {
						$keterangan_deadline = 'Hari Ini Terakhir';
					} else if ($a > 1) {
						$keterangan_deadline = 'Sudah Melewati Batas Waktu';
						$upload_laporan      = false;
					}

					$label_alert_laporan = '<button type="button" class="btn btn-sm btn-default '.$class.' border-0 rounded-pill px-3 mr-2" style="color: '.$fontColor.';"><i class="fa fa-warning"></i> Batas waktu masa pelaporan <b>'.$keterangan_deadline.'</b></button>';
				}
			} else {
				$batas_laporan = 5;
				if ($a > 0) {
					$class      = 'alert-warning';
					$bgColor    = 'yellow';
					$fontColor  = '#c15800';
					if ($a > 2) {
						$class     = 'alert-danger';
						$bgColor   = 'red';
						$fontColor = 'white';
					}

					if ($a > 5) {
						$keterangan_deadline = 'Sudah Melewati Batas Waktu';
						$upload_laporan      = false;
					} else if ($a == 0) {
						$keterangan_deadline = '4 Hari lagi';
					} else if ($a == 1) {
						$keterangan_deadline = '3 Hari lagi';
					} else if ($a == 2) {
						$keterangan_deadline = '2 Hari lagi';
					} else if ($a == 3) {
						$keterangan_deadline = '1 Hari lagi';
					} else if ($a == 4) {
						$keterangan_deadline = 'Hari Ini Terakhir';
					}

					$label_alert_laporan = '<button type="button" class="btn btn-sm btn-default '.$class.' border-0 rounded-pill px-3 mr-2" style="color: '.$fontColor.';"><i class="fa fa-warning"></i> Batas waktu masa pelaporan <b>'.$keterangan_deadline.'</b></button>';
				}
			}
		}
	}
}

if ($cek_spd) { 
	?> 
	<button type="button" class="btn btn-sm btn-danger alert-danger border-0 rounded-pill px-3 mr-2"><i class="fa fa-warning"></i> SPD Belum Diajukan</button>
	<?php 
}

if ($label_alert_laporan != '') {
	echo $label_alert_laporan;
}
?>
<span></span>
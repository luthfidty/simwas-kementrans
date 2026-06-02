<?php
function formatBytes($bytes, $precision = 2) { 
	$base = log($bytes, 1024);
	$suffixes = array('B', 'KB', 'MB', 'GB', 'TB'); 

	return round(pow(1024, $base - floor($base)), $precision) .' '. $suffixes[floor($base)];
} 

if ($detail->file_tipe == 'pdf') {
	?>
	<embed src="<?=base_url().'uploads/lampiran/tlhp/'.$detail->file_pendukung?>" type="application/pdf" height="1200" style="width: 100%;"/>
		<?php
	} else if ($detail->file_tipe == 'jpg' || $detail->file_tipe == 'jpeg' || $detail->file_tipe == 'png') {
		?>
		<div class="align-middle" style="min-height: 500px;">
			<img src="<?=base_url().'uploads/lampiran/tlhp/'.$detail->file_pendukung?>" style="width: 100%;">
		</div>
		<?php
	} else {
		?>
		<div class="align-middle" style="min-height: 500px;padding: 300px 0px;background: #ebebeb;">
			<?php
			if ($detail->file_tipe == 'pdf') {
				$icon = '<i class="fa fa-file-pdf-o"></i>';
			} else if ($detail->file_tipe == 'xls' || $detail->file_tipe == 'xlsx') {
				$icon = '<i class="fa fa-file-excel-o"></i>';
			} else if ($detail->file_tipe == 'doc' || $detail->file_tipe == 'docs') {
				$icon = '<i class="fa fa-file-word-o"></i>';
			} else if ($detail->file_tipe == 'jpg' || $detail->file_tipe == 'jpeg' || $detail->file_tipe == 'png') {
				$icon = '<i class="fa fa-file-image-o"></i>';
			} else if ($detail->file_tipe == 'ppt' || $detail->file_tipe == 'pptx') {
				$icon = '<i class="fa fa-file-powerpoint-o"></i>';
			} else if ($detail->file_tipe == 'rar' || $detail->file_tipe == 'zip') {
				$icon = '<i class="fa fa-file-archive-o"></i>';
			} else {
				$icon = '<i class="fa fa-file-o"></i>';
			}
			?>
			<h1 class="text-center fw400"><?=$icon?></h1>
			<?php 
			if ($detail->file_ukuran > 0) {
				?>
				<h6 class="text-center fw400" style="font-family: system-ui;"><?=formatBytes($detail->file_ukuran)?></h6>
				<?php
			}
			?>
			<h6 class="text-center fw400" style="font-family: system-ui;"><i class="fa fa-info-circle"></i> <?=$detail->file_pendukung?></h6>
			<center>
				<a href="<?=base_url().'uploads/lampiran/tlhp/'.$detail->file_pendukung?>" class="btn btn-sm btn-default" target="_blank">Download</a>
			</center>
		</div>
		<?php
	}
?>
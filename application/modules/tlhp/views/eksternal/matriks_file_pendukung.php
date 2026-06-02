<div class="card-header">
	<h3 class="card-title"><i class="fa fa-paperclip"></i> &nbsp;Detail Bukti Pendukung</h3>
	<div class="card-tools">
		<i class="fa fa-times-circle close_sidebar" title="Close" style="cursor: pointer;"></i>
	</div>
</div>
<div style="overflow: auto;max-height: 520px;background: #424242;">
	<?php
	if ($detail->file_tipe == 'pdf') 
	{
		?>
		<embed src="<?=base_url().'uploads/lampiran/tlhp/'.$detail->file_pendukung?>" type="application/pdf" height="1200px" width="650"/>
		<?php
	}
	else
	{
		?>
		<img src="<?=base_url().'uploads/lampiran/tlhp/'.$detail->file_pendukung?>">
		<?php
	}
	?>
</div>
<script type="text/javascript">
	$('.close_sidebar').bind('click', function(e) {
		e.preventDefault();
		$(".sidebar_custom").toggleClass('is-shift-sidebar');
	});
</script>
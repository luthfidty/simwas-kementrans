<?php
if ($result) 
{
	foreach ($result as $row) 
	{
		if ($this->auth->user_id() == $row->created_by) 
		{
			$float_name = 'float-right';
			$float_time = 'float-left';
			$position   = 'right';
		}
		else
		{
			$float_name = 'float-left';
			$float_time = 'float-right';
			$position   = '';
		}
		?>
		<div class="direct-chat-msg <?=$position?>">
			<div class="direct-chat-infos clearfix">
				<span class="direct-chat-name <?=$float_name?>"><?=$row->pengirim?></span>
				<span class="direct-chat-timestamp <?=$float_time?>"><?=date('d M H:i a', strtotime($row->created_on));?></span>
			</div>
			<img class="direct-chat-img" src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" alt="message user image">
			<div class="direct-chat-text">
				<?=$row->uraian?>
			</div>
		</div>
		<?php
	}
}
else
{
	?>
	<center>
		<h6 class="fs14 fw800 fcgrey m-0" style="background: #e8e8e8;padding: .75rem;"><i class="fa fa-info-circle"></i> Komentar tidak tersedia</h6>
	</center>
	<?php
}
?>
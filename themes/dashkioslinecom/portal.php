<?php echo theme_view('header_portal');?>
<?php echo theme_view('sidebar_portal');?>	
<section class="content">
	<div class="container-fluid">
		<?php echo Template::message();?>
		<?php echo isset($content) ? $content : Template::content();?>
	</div>
</section>
<?php echo theme_view('footer_portal');?>	
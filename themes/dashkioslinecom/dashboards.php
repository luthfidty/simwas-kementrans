<?php echo theme_view('header_dashboard');?>
<?php echo theme_view('sidebar_dashboard');?>	
<section class="content">
	<div class="container-fluid">
		<?php echo Template::message();?>
		<?php echo isset($content) ? $content : Template::content();?>
	</div>
</section>
<?php echo theme_view('footer_dashboard');?>

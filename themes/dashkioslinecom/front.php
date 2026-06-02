<?php echo theme_view('header_front');?>
<?php echo isset($content) ? $content : Template::content();?>
<?php echo theme_view('footer_front');?>	
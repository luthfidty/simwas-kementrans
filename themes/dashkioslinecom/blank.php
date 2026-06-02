<?php echo theme_view('header_blank');?>
<?php
echo Template::message();
?>
<?php echo isset($content) ? $content : Template::content();?>
<?php echo theme_view('footer_blank');?>	
<?php echo theme_view('header_login'); ?>
<!-- <?php echo Template::message();?> -->
<?php
echo isset($content) ? $content : Template::content();
?>
<?php	
echo theme_view('footer_login');
?>
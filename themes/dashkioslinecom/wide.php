<?php echo theme_view('header_wide'); ?>
<div class="inner-content col-lg-12">
<?php
echo Template::message();
?>
</div>
<div class="inner-content">
<?php
echo isset($content) ? $content : Template::content();
?>
</div>
<?php	
echo theme_view('footer');
?>	
<?php echo theme_view('header'); ?>
<div class="inner-content col-lg-10">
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
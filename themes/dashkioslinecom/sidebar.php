<?php
$type = "vertical-compact";
$menu_kat = modules::run('navigation/menu_kategori');
if(is_array($menu_kat) && !empty($menu_kat)){
  $type = "vertical";
}
?>
<div class="app-content content">
  <div class="content-wrapper">
    <div class="content-header row">
    </div>
    <div class="main-menu menu-static menu-light menu-accordion menu-shadow" data-scroll-to-active="true">
      <div class="main-menu-content">
        <?php
        if(is_array($menu_kat) && !empty($menu_kat)):
          ?>
        <ul class="navigation navigation-main" id="main-menu-navigation" data-menu="menu-navigation">
          <?php 
          $count = 0;
          foreach ($menu_kat as $kat) :
            if($count==0)
            {
              $open = "active";
            }
            else
            {
              $open = "";
            } 
            ?>
            <li class=" nav-item"><a href="javascript:void(0)"><i class="la la-home"></i><span class="menu-title" data-i18n="nav.dash.main"><?php echo $kat['caption']; ?></span><span class="badge badge badge-info badge-pill float-right mr-2">3</span></a>
              <ul class="menu-content">
                <?php foreach ($kat['submenu'] as $sub) : ?>
                  <li class="<?=$open?>"><a class="menu-item" href="<?=$sub['uri']?>" data-i18n="nav.dash.sales"><?=$sub['caption']?></a>
                  </li>
                <?php endforeach; ?>
              </ul>
            </li>
            <?php 
            $count++;
          endforeach; 
          ?>
        </ul> 
        <?php
      endif;
      ?>
    </div>
  </div>
<?php
if ($barang_nontik)
{
  foreach ($barang_nontik as $row_nontik)
  {
    ?>
    <div class="col-md-3 mb-3">
      <div class="product-grid" id="product-class-<?=$row_nontik->id?>" style="padding:0 0 40px;">
        <div class="product-image">
          <a class="open-katalog-nontik-merek" id="<?=$row_nontik->nama?>">
            <img class="pic-1" src="<?=base_url().'uploads/icon/noimage placeholder.png'?>">
          </a>
          <ul class="social">
            <li><a class="open-katalog-nontik-merek" id="<?=$row_nontik->nama?>" data-tip="Lihat Katalog"><i class="fa fa-search"></i></a></li>
          </ul>
        </div>
        <div class="product-content p-0" style="background-color: transparent;bottom:0;">
          <h3 class="title" title="<?=$row_nontik->nama?>"><a href="#"><?=$row_nontik->nama?></a></h3>
        </div>
      </div>
    </div>
    <?php
  }
}
else
{
  ?>
  <div class="col-md-12">
    <center>
      <h5 class="fcred px-3 py-2 fs14 ffRoboto" style="background: antiquewhite;">Data Katalog Tidak Tersedia</h5>
    </center>
  </div>
  <?php
}
?>

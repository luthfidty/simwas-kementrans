<style>
  @import url("https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700;800&display=swap");
  .card-body img {
    width: 100%;
    display: block;
    max-height: 100%;
  }
  .card-body ul {
    padding: 0px;
  }
  .card-wrapper {
    max-width: 1099px;
    margin: 0 auto;
  }
  .img-display {
    overflow: hidden;
  }
  .img-showcase {
    display: flex;
    width: 100%;
    max-height: 500px;
    transition: all 0.5s ease;
  }
  .img-showcase img {
    object-fit: cover;
    min-width: 100%;
  }
  .img-select {
    display: flex;
  }
  .img-item {
    margin: 0.3rem;
    max-width: 20%;
  }
  .img-item:nth-child(1),
  .img-item:nth-child(2),
  .img-item:nth-child(3) {
    margin-right: 0;
  }
  .img-item:hover {
    opacity: 0.8;
  }
  .product-content {
    padding: 1rem;
  }
  .product-title {
    font-size: 2.5rem;
    text-transform: capitalize;
    font-weight: 700;
    position: relative;
    color: #12263a;
    margin: 1rem 0;
    text-overflow: ellipsis;
    overflow: hidden;
    white-space: nowrap;
  }
  .product-title::after {
    content: "";
    position: absolute;
    left: 0;
    bottom: 0;
    height: 4px;
    width: 80px;
    background: #12263a;
  }
  .product-link {
    text-decoration: none;
    text-transform: uppercase;
    font-weight: 400;
    font-size: 0.9rem;
    display: inline-block;
    margin-bottom: 0.5rem;
    background: #256eff;
    color: #fff;
    padding: 0 0.3rem;
    transition: all 0.5s ease;
  }
  .product-link:hover {
    opacity: 0.9;
  }
  .product-rating {
    color: #ffc107;
  }
  .product-rating span {
    font-weight: 600;
    color: #252525;
  }
  .product-price {
    margin: 1rem 0;
    font-size: 1rem;
    font-weight: 700;
  }
  .product-price span {
    font-weight: 400;
  }
  .last-price span {
    color: #f64749;
    text-decoration: line-through;
  }
  .new-price span {
    color: #256eff;
  }
  .product-detail h2 {
    text-transform: capitalize;
    color: #12263a;
    padding-bottom: 0.6rem;
  }
  .product-detail p {
    font-size: 0.9rem;
    padding: 0.3rem;
    opacity: 0.8;
  }
  .product-detail ul {
    margin: 1rem 0;
    font-size: 0.9rem;
  }
  .product-detail ul li {
    margin: 0;
    list-style: none;
    background: url(https://fadzrinmadu.github.io/hosted-assets/product-detail-page-design-with-image-slider-html-css-and-javascript/checked.png)
    left center no-repeat;
    background-size: 18px;
    padding-left: 1.7rem;
    margin: 0.4rem 0;
    font-weight: 600;
    opacity: 0.9;
  }
  .product-detail ul li span {
    font-weight: 400;
  }
  @media screen and (min-width: 992px) {
    .card-content {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      grid-gap: 1.5rem;
    }
    .card-wrapper {
      height: auto;
      display: flex;
      justify-content: center;
      /*align-items: center;*/
    }
    .product-imgs {
      display: flex;
      flex-direction: column;
      /*justify-content: center;*/
    }
    .product-content {
      padding-top: 0;
    }
  }
  .cpointer {
    cursor: pointer;
  }
</style>
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-camera"></i> <?=$toolbar_title?></h3>
					</div>
					<div class="card-body">
            <div class="card-content">
              <!-- card left -->
              <div class = "product-imgs">
                <div class = "img-display">
                  <div class = "img-showcase">
                    <?php
                    if ($detail_gambar)
                    {
                      foreach ($detail_gambar as $row)
                      {
                        ?>
                        <img src = "<?php echo base_url().'uploads/lampiran/ebmn/master/'.$row->file_pendukung?>" alt = "shoe image">
                        <?php
                      }
                    }
                    else
                    {
                      ?>
                      <img src = "<?php echo base_url()?>uploads/no-photo-available.png" alt = "shoe image">
                      <img src = "<?php echo base_url()?>uploads/no-photo-available.png" alt = "shoe image">
                      <img src = "<?php echo base_url()?>uploads/no-photo-available.png" alt = "shoe image">
                      <?php
                    }
                    ?>
                  </div>
                </div>
                <div class = "img-select">
                  <?php
                  if ($detail_gambar)
                  {
                    $no = 1;
                    foreach ($detail_gambar as $row)
                    {
                      ?>
                      <div class = "img-item">
                        <a href = "#" data-id = "<?=$no?>">
                          <img src = "<?php echo base_url().'uploads/lampiran/ebmn/master/'.$row->file_pendukung?>" alt = "shoe image">
                          <div style="display:block;text-align-last: center;">
                            <?php
                            if ($row->thumbnail == 1)
                            {
                              ?>
                              <button class="btn btn-xs btn-success" title="Thumbnail"><i class="fa fa-check-square"></i></button>
                              <?php
                            }
                            else
                            {
                              ?>
                              <button class="btn btn-xs btn-default set-thumbnail" title="Set Thumbnail" id="<?=$row->id?>"><i class="fa fa-square-o"></i></button>
                              <?php
                            }
                            ?>
                            <button class="btn btn-xs btn-danger action-delete" title="Hapus Foto" id="<?=$row->id?>"><i class="fa fa-times"></i></button>
                          </div>
                        </a>
                      </div>
                      <?php
                      $no++;
                    }
                  }
                  else
                  {
                    ?>
                    <div class = "img-item">
                      <a href = "#" data-id = "1">
                        <img src = "<?php echo base_url()?>uploads/no-photo-available.png" alt = "shoe image">
                      </a>
                    </div>
                    <div class = "img-item">
                      <a href = "#" data-id = "2">
                        <img src = "<?php echo base_url()?>uploads/no-photo-available.png" alt = "shoe image">
                      </a>
                    </div>
                    <div class = "img-item">
                      <a href = "#" data-id = "3">
                        <img src = "<?php echo base_url()?>uploads/no-photo-available.png" alt = "shoe image">
                      </a>
                    </div>
                    <?php
                  }
                  ?>
                  <div class = "img-item">
                    <a class="action-tambah cpointer" title="Tambah Foto">
                      <img src = "<?php echo base_url()?>uploads/add-photo.png">
                    </a>
                  </div>
                </div>
              </div>
              <!-- card right -->
              <div class = "product-content p-0">
                <h5 class = "product-title" title="<?=$detail->nama_barang?> - <?=$detail->merk?>" style="font-size: 1.5rem;"><?=$detail->nama_barang?> - <?=$detail->merk?></h5>
                <div class = "product-detail">
                  <h5>about this item: </h5>
                  <table class="table table-sm">
                    <tr>
                      <td width="25%">NUP</td>
                      <td width="1%">:</td>
                      <td><?=$detail->nup?></td>
                    </tr>
                    <tr>
                      <td>Kode</td>
                      <td width="1%">:</td>
                      <td><?=$detail->kode_barang?></td>
                    </tr>
                    <tr>
                      <td>Nama</td>
                      <td width="1%">:</td>
                      <td><?=$detail->nama_barang?></td>
                    </tr>
                    <tr>
                      <td>Merek</td>
                      <td width="1%">:</td>
                      <td><?=$detail->merk?></td>
                    </tr>
                    <?php
                    if ($kategori == 3) {
                      ?>
                      <tr>
                        <td>Tipe</td>
                        <td width="1%">:</td>
                        <td><?=$detail->type?></td>
                      </tr>
                      <?php
                    }
                    ?>
                    <tr>
                      <td>Kelompok</td>
                      <td width="1%">:</td>
                      <td><?=$detail->kelompok?></td>
                    </tr>
                    <tr>
                      <td>Sub Kelompok</td>
                      <td width="1%">:</td>
                      <td><?=$detail->sub_kelompok?></td>
                    </tr>
                    <tr>
                      <td>Tanggal Perolehan</td>
                      <td width="1%">:</td>
                      <td><?=tanggal2($detail->tanggal_perolehan)?></td>
                    </tr>
                    <tr>
                      <td>Nilai Perolehan</td>
                      <td width="1%">:</td>
                      <td><?=rupiah2($detail->nilai_perolehan)?></td>
                    </tr>
                    <?php
                    if ($kategori == 3) {
                      ?>
                      <tr>
                        <td>Nomor Mesin</td>
                        <td width="1%">:</td>
                        <td><?=$detail->no_mesin?></td>
                      </tr>
                      <tr>
                        <td>Nomor Rangka</td>
                        <td width="1%">:</td>
                        <td><?=$detail->no_rangka?></td>
                      </tr>
                      <tr>
                        <td>Nomor BPKB</td>
                        <td width="1%">:</td>
                        <td><?=$detail->no_bpkb?></td>
                      </tr>
                      <tr>
                        <td>Nomor STNK</td>
                        <td width="1%">:</td>
                        <td><?=$detail->no_stnk?></td>
                      </tr>
                      <tr>
                        <td>Nomor Polisi</td>
                        <td width="1%">:</td>
                        <td><?=$detail->no_polisi?></td>
                      </tr>
                      <?php
                      if ($detail->no_spk != '') {
                        ?>
                        <tr>
                          <td>No SPK</td>
                          <td width="1%">:</td>
                          <td><?=$detail->no_spk?></td>
                        </tr>
                        <tr>
                          <td>Tanggal SPK</td>
                          <td width="1%">:</td>
                          <td><?=tanggal2($detail->tanggal_spk)?></td>
                        </tr>
                        <?php
                      }
                    }
                    ?>
                    <tr>
                      <td>Kondisi</td>
                      <td width="1%">:</td>
                      <td><?=$detail->kondisi?></td>
                    </tr>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		$('.select2').select2();

    $('body').on('click', '.action-delete', function() {
      var id = $(this).attr("id");
      var setuju = confirm('Apakah anda yakin akan menghapus foto ini?');
      if (setuju)
      {
        window.open("<?php echo site_url();?>ebmn/master/aset_image_delete/<?=base64_encode($kategori)?>/<?=base64_encode($id)?>/"+btoa(id), "_self");
      }
    });

    $('body').on('click', '.set-thumbnail', function() {
      var id = $(this).attr("id");
      var setuju = confirm('Apakah anda yakin foto ini akan dijadikan thumbnail?');
      if (setuju)
      {
        window.open("<?php echo site_url();?>ebmn/master/aset_image_thumbnail/<?=base64_encode($kategori)?>/<?=base64_encode($id)?>/"+btoa(id), "_self");
      }
    });

    $('body').on('click', '.action-tambah', function() {
      $.ajax({
        url: '<?php echo site_url();?>ebmn/master/aset_image_add/<?=base64_encode($kategori)?>/<?=base64_encode($id)?>',
        dataType: 'html',
        beforeSend: function() {
          $.blockUI({ css: {
            border: 'none',
            backgroundColor: '#000',
            '-webkit-border-radius': '10px',
            '-moz-border-radius': '10px',
            opacity: .5,
            color: '#fff'
          } });
        },
        success: function (data) {
          setTimeout(function(){
            $.unblockUI();
            $('#activator').html(data);
          }, 500);
        }
      });
    });
  });

  var imgs = document.querySelectorAll('.img-select a');
  var imgBtns = [...imgs];
  var imgId = 1;

  imgBtns.forEach((imgItem) => {
    imgItem.addEventListener('click', (event) => {
     event.preventDefault();
     imgId = imgItem.dataset.id;
     slideImage();
   });
  });

  function slideImage(){
    var displayWidth = document.querySelector('.img-showcase img:first-child').clientWidth;

    document.querySelector('.img-showcase').style.transform = `translateX(${- (imgId - 1) * displayWidth}px)`;
  }

  window.addEventListener('resize', slideImage);
</script>

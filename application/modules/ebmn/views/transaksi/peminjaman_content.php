<div class="row" id="search-filter">
	<?php
	if ($data) {
		for ($i=0; $i < COUNT($data); $i++) 
		{ 
			$detail_gambar    = $this->bmn_model->get_aset_image_list($data[$i]['kategori'], $data[$i]['id']);
			// if ($data[$i]['status'] == 1) 
			// {
			// 	$label_status = 'Dipinjam';
			// 	$label_class  = 'product-new-label-1';
			// }
			// else if ($data[$i]['status'] == 2) 
			// {
			// 	$label_status = 'Tersedia';
			// 	$label_class  = 'product-new-label-0';
			// }
			// else if ($data[$i]['status'] == 3) 
			// {
			// 	$label_status = 'Pemeliharaan';
			// 	$label_class  = 'product-new-label-2';
			// }
			// else
			// {
			// 	$label_status = 'Tersedia';
			// 	$label_class  = 'product-new-label-0';
			// }
			?>
			<div class="col-6 col-xl-2 col-lg-3 col-md-4 col-sm-6 col-xs-6 mb-0 product-search" data-category="<?=$data[$i]['kategori']?>;<?=$data[$i]['nama_barang']?>;<?=$data[$i]['merk']?>">
				<div class="product-grid bg-white shadow-sm mb-3 <?php if ($data[$i]['status'] == 3) { echo 'product-grid-booked'; }?>" id="product-class-<?=$data[$i]['id']?>">
					<div class="product-image">
						<a class="open-detail" id="<?=$data[$i]['id']?>:<?=$data[$i]['kategori']?>">
							<?php
							if ($detail_gambar) {
								?>
								<img class="pic-1" src="<?php echo base_url().'uploads/lampiran/ebmn/master/'.$detail_gambar[0]->file_pendukung?>">
								<?php
							} else {
								?>
								<img class="pic-1" src="<?=base_url().'uploads/icon/noimage placeholder.png'?>">
								<?php
							}
							?>
						</a>
						<ul class="social">
							<li><a class="open-detail" id="<?=$data[$i]['id']?>:<?=$data[$i]['kategori']?>" data-tip="Lihat Sekilas"><i class="fa fa-search"></i></a></li>
							<?php
							if ($data[$i]['status'] == 0 || $data[$i]['status'] == 2) 
							{
								?>
								<li id="product-cart-<?=$data[$i]['id']?>"><a class="open-detail" id="<?=$data[$i]['id']?>:<?=$data[$i]['kategori']?>" data-tip="Tambahkan Ke Pesanan"><i class="fa fa-shopping-cart"></i></a></li>
								<?php
							}
							?>
						</ul>
						<!-- <span class="<?=$label_class?>" id="product-label-<?=$data[$i]['id']?>"><?=$label_status?></span> -->
						 <?php
						 if ($data[$i]['kategori'] == '3') {
							?>
							<span class="product-discount-label fw800"><?=$data[$i]['no_polisi']?></span>
							<?php
						 } else {
							 if ($data[$i]['nup'] == '' || $data[$i]['nup'] == '0') {
							 } else {
								 ?>
								 <span class="product-discount-label fw800">NUP : <?=$data[$i]['nup']?></span>
								<?php
							 }
						 }
						 ?>
					</div>
				<!-- <ul class="rating">
					<li class="fa fa-star"></li>
					<li class="fa fa-star"></li>
					<li class="fa fa-star"></li>
					<li class="fa fa-star"></li>
					<li class="fa fa-star disable"></li>
				</ul> -->
				<div class="product-content">
					<div class="price text-dark mb-0" title="<?=$data[$i]['merk']?><?php if ($data[$i]['kategori'] == '3') { echo ' '.$data[$i]['type']; } ?>"><?=$data[$i]['merk']?><?php if ($data[$i]['kategori'] == '3') { echo ' '.$data[$i]['type']; } ?></div>
					<span class="title d-block text-left mb-0" title="<?=$data[$i]['nama_barang']?>"><a href="#"><?=$data[$i]['nama_barang']?></a></span>
				</div>
			</div>
		</div>
		<?php
	}
} else {
	?>
	<div class="bg-white text-center">
		<img class="w-50" src="<?=base_url().'uploads/empty-bmn.jpg'?>">
		<h3 class="fw800"><b>Tidak di temukan!</b></h3>
		<h5 class="fw400 fs16">Yah.. mohon maaf barang yang anda cari tidak di temukan</h5>
		<h5 class="fw400 fs16">Yuk cari barang lain yang tersedia</h5>
		<br>
		<br>
	</div>
	<?php
}
?>
</div>
<div id="pagination-container"></div>
<script type="text/javascript">
	// function pagination
	var items = $(".product-search");
	var numItems = items.length;
	var perPage = 54;

	items.slice(perPage).hide();

	$('#pagination-container').pagination({
		items: numItems,
		itemsOnPage: perPage,
		prevText: "&laquo;",
		nextText: "&raquo;",
		onPageClick: function (pageNumber) {
			var showFrom = perPage * (pageNumber - 1);
			var showTo = showFrom + perPage;
			items.hide().slice(showFrom, showTo).show();
		}
	});
</script>
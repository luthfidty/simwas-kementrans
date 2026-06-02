<style type="text/css">
	@import url("https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;600;700;800&display=swap");
	.modal-body img {
		width: 100%;
		display: block;
	}
	.modal-body ul {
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
		transition: all 0.5s ease;
	}
	.img-showcase img {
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
</style>
<div class="modal fade" id="detail_product">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-body">
				<div class="row m-0">
					<div class="col-lg-12 card-wrapper m-0">
						<div class="card-content">
							<!-- card left -->
							<div class = "product-imgs">
								<div class = "img-display">
									<div class = "img-showcase">
										<img src = "https://images.tokopedia.net/img/cache/700/VqbcmM/2020/11/11/15801523-dd3c-451b-b0bb-a753e77af1df.jpg.webp?ect=4g" alt = "shoe image">
										<img src = "https://images.tokopedia.net/img/cache/700/VqbcmM/2020/11/11/a6250f91-6a68-487d-a115-73ad3e9fa41e.jpg.webp?ect=4g" alt = "shoe image">
										<img src = "https://images.tokopedia.net/img/cache/700/VqbcmM/2020/11/11/fed2807a-e876-4449-bc58-5a32efd4dde1.jpg.webp?ect=4g" alt = "shoe image">
									</div>
								</div>
								<div class = "img-select">
									<div class = "img-item">
										<a href = "#" data-id = "1">
											<img src = "https://images.tokopedia.net/img/cache/700/VqbcmM/2020/11/11/15801523-dd3c-451b-b0bb-a753e77af1df.jpg.webp?ect=4g" alt = "shoe image">
										</a>
									</div>
									<div class = "img-item">
										<a href = "#" data-id = "2">
											<img src = "https://images.tokopedia.net/img/cache/700/VqbcmM/2020/11/11/a6250f91-6a68-487d-a115-73ad3e9fa41e.jpg.webp?ect=4g" alt = "shoe image">
										</a>
									</div>
									<div class = "img-item">
										<a href = "#" data-id = "3">
											<img src = "https://images.tokopedia.net/img/cache/700/VqbcmM/2020/11/11/fed2807a-e876-4449-bc58-5a32efd4dde1.jpg.webp?ect=4g" alt = "shoe image">
										</a>
									</div>
								</div>
							</div>
							<!-- card right -->
							<div class = "product-content p-0">
								<h2 class = "product-title" title="<?=$detail->tipe?>"><?=$detail->tipe?></h2>
								<a href = "#" class = "product-link"><?=$label_status?></a>
								<div class = "product-rating">
									<i class = "fas fa-star"></i>
									<i class = "fas fa-star"></i>
									<i class = "fas fa-star"></i>
									<i class = "fas fa-star"></i>
									<i class = "fas fa-star-half-alt"></i>
									<span>4.7(21)</span>
								</div>

								<div class = "product-price">
									<p class = "last-price">Old Price: <span>$257.00</span></p>
									<p class = "new-price">New Price: <span>$249.00 (5%)</span></p>
								</div>

								<div class = "product-detail">
									<h2>about this item: </h2>
									<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Illo eveniet veniam tempora fuga tenetur placeat sapiente architecto illum soluta consequuntur, aspernatur quidem at sequi ipsa!</p>
									<p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Consequatur, perferendis eius. Dignissimos, labore suscipit. Unde.</p>
									<ul>
										<li>Color: <span>Black</span></li>
										<li>Available: <span>in stock</span></li>
										<li>Category: <span>Note Book</span></li>
										<li>Shipping Area: <span>All over the world</span></li>
										<li>Shipping Fee: <span>Free</span></li>
									</ul>
								</div>

								<div class="row">
									<div class="col-sm-12">
										<button class="btn btn-primary btn-sm float-right mt-2 add-order-modal" id="<?=$detail->id?>:<?=$detail->tipe?>" type="button" <?php if ($cek_pesanan) { echo 'disabled'; }?>>Tambahkan Ke Pesanan</button>
										<button class="btn btn-outline-primary btn-sm float-right mt-2 mr-2 histori-pesanan" type="button">Histori Pesanan</button>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function(){
		$('#detail_product').modal('show');	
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
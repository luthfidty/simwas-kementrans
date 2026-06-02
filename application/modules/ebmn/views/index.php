
<style type="text/css">
	.content-wrapper {
		background: white !important;
	}
	.card {
		box-shadow: rgb(3 18 26 / 20%) 0px 1px 2px;
	}
	.fcorange {
		color: #f96d01;
	}
	.bgorange {
		background: #f96d01;
	}
	.fcprimary {
		color: #0194f3;
	}
	.bgprimary {
		background: #0194f3;
	}
	.fcdarkblue {
		color: darkblue;
	}
	.box-border {
		position: initial !important;
		border: 1px solid #cccccc;
		box-shadow: rgb(3 18 26 / 20%) 0px 1px 2px;
		margin-bottom: 15px;
		border-radius: 6px !important;
	}
	.catalog-list::-webkit-scrollbar {
		display: none;
	}
	.width-available {
		width: -webkit-fill-available;
	}
	.card-header-title {
		position: absolute;
		bottom: 8px;
	}
	p {
		margin-top: 0;
		margin-bottom: 0;
	}
	dl, ol, ul {
		padding-left: 1rem;
		margin-top: 0;
		margin-bottom: 0.5rem;
	}
	article.breadcrumbs {
		display: none;
	}
	.dnone {
		display: none;
	}
	.cpointer {
		cursor: pointer;
	}
	.card-kategori {
		border-radius: 5%;
	}
	.card-kategori:hover {
		border: 2px solid red !important;
	}
	.card-active {
		border: 2px solid red;
		box-shadow: red 0px 1px 20px;
	}
	.img-fluid {
		max-height: 200px;
		width: -webkit-fill-available;
		object-fit: cover;
	}
	.input-search {
		border-top-left-radius: 25rem !important;
		border-bottom-left-radius: 25rem !important;
		font-size: 1rem !important;
		height: calc(3rem + 2px) !important;
		padding: 15px 20px !important;
		font-family: 'Roboto';
	}
	.button-search {
		border-top-right-radius: 25rem !important;
		border-bottom-right-radius: 25rem !important;
		padding: 0px 35px !important;
		font-size: 1.25rem !important;
		font-weight: 800 !important;
	}
</style>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<div class="row justify-content-center">
					<div class="col-sm-6 text-center">
						<div class="input-group input-group-sm mt-lg-3">
							<input type="text" class="form-control input-search" placeholder="Cari aset berdasarkan NUP atau Merk...">
							<span class="input-group-append">
								<button type="button" class="btn btn-danger btn-flat button-search cari">CARI<i class="fa fa-search ml-2"></i></button>
							</span>
						</div>
					</div>
					<div class="col-sm-12 text-center">
						<h5 class="ffRoboto my-4">Atau silahkan pilih kategori aset yang akan anda pinjam / pakai</h5>
					</div>
					<div class="col-sm-3">
						<div class="card card-kategori border cpointer" id="1">
							<div class="card-body p-0" style="overflow: auto;">
								<img class="img-fluid pad" src="<?=base_url()?>uploads/image/kategori-tik.png" alt="Photo">
								<div class="px-3 pb-3 pt-0 text-center">
									<h2 class="mb-0 ffSystemUi fw800">Aset <span class="text-danger">TIK</span></h2>
								</div>
							</div>
						</div>
					</div>
					<div class="col-sm-3">
						<div class="card card-kategori border cpointer" id="2">
							<div class="card-body p-0" style="overflow: auto;">
								<img class="img-fluid pad" src="<?=base_url()?>uploads/image/kategori-nontik.png" alt="Photo">
								<div class="px-3 pb-3 pt-0 text-center">
									<h2 class="mb-0 ffSystemUi fw800">Aset <span class="text-danger">Non TIK</span></h2>
								</div>
							</div>
						</div>
					</div>
					<div class="col-sm-3">
						<div class="card card-kategori border cpointer" id="3">
							<div class="card-body p-0" style="overflow: auto;">
								<img class="img-fluid pad" src="<?=base_url()?>uploads/image/kategori-kendaraan.png" alt="Photo">
								<div class="px-3 pb-3 pt-0 text-center">
									<h2 class="mb-0 ffSystemUi fw800">Aset <span class="text-danger">Kendaraan</span></h2>
								</div>
							</div>
						</div>
					</div>
				</div>
				<div class="row justify-content-center ffSystemUi">
					<div class="col-sm-12">
						<h5 class="ffRoboto mb-4 mt-2 text-center">Masukan tanggal peminjaman anda</h5>
					</div>
					<div class="col-sm-4">
						<div class="input-group date" id="tanggal_pinjam" data-target-input="nearest">
							<input type="text" name="tanggal_pinjam" value="<?=date('Y-m-d')?>" class="form-control datetimepicker-input tanggal_pinjam input-search" data-target="#tanggal_pinjam">
							<div class="input-group-append" data-target="#tanggal_pinjam" data-toggle="datetimepicker">
								<div class="input-group-text button-search"><i class="far fa-calendar-alt"></i></div>
							</div>
						</div>
					</div>
					<div class="col-sm-12 text-center mt-4">
						<button type="button" class="btn btn-danger btn-lg rounded-pill px-5 py-2 fw800 cari">CARI<i class="fa fa-search ml-2"></i></button>
					</div>
				</div>
			</div>
			<div class="col-sm-12">
				<input type="hidden" id="kategori" val=""/>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		$('body').on('click', '.card-kategori', function() {
			var kategori = $(this).attr('id');
			$('#kategori').val(kategori);
			$('.card-kategori').removeClass('card-active');
			$(this).addClass('card-active');
		});

		$('#tanggal_pinjam').datetimepicker({
			format: 'Y-MM-DD',
		});

		$('body').on('click', '.cari', function() {
			var search 	   = $('.input-search').val();
			var tanggal    = $('.tanggal_pinjam').val();
			var kategori   = $('#kategori').val();
			var targetUrl  = '<?=site_url()?>ebmn/transaksi/peminjaman/';
			window.open(
				`${targetUrl}?search=${encodeURIComponent(search)}&tanggal=${encodeURIComponent(tanggal)}&kategori=${encodeURIComponent(kategori)}`, 
				'_blank'
			);
		});
	});
</script>

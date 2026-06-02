<?php
if ($result)
{
	?>
	<div class="accordion kegiatan-content">
		<?php
		foreach ($result as $row)
		{
			if ($row->verifikasi == 1) {
				$status_verifikasi = '<span><i class="fa fa-check-circle fcgreen"></i> Sudah Verifikasi</span>';
			} else {
				if ($row->status == 1) {
					$status_verifikasi = '<span><i class="fa fa-warning fcred"></i> Dalam Proses Verifikasi</span>';
				} else {
					$status_verifikasi = '<span><i class="fa fa-info-circle fcorange"></i> Belum Verifikasi</span>';
				}
			}

      		if ($row->status == 1) {
				$status_spj    = '<i class="fa fa-clock-o"></i> Menunggu Persetujuan PPK';
				$status_spj_bg = '#fcfab6';
				$status_spj_cl = 'red';
				$label_btn     = 'Proses';
				$color_btn     = '#f96d01';
			} else if ($row->status == 7) {
				$status_spj    = '<i class="fa fa-times-circle fw800 mr-1"></i> Dikembalikan Bendahara';
				$status_spj_bg = '#fcfab6';
				$status_spj_cl = 'red';
				$label_btn     = 'Proses';
				$color_btn     = '#f96d01';
			} else {
				$status_spj    = '<i class="fa fa-check-circle"></i> Diterima PPK';
				$status_spj_bg = 'aliceblue';
				$status_spj_cl = 'darkslateblue';
				$label_btn     = 'Verifikasi';
				$color_btn     = '#0069d9';
			}
			?>
			<div class="card width-available box-border">
                <div class="card-header pd0" id="heading-kegiatan-<?=$row->id?>" style="background-image: url('<?=base_url()?>/uploads/icon/bgcard-content-spj.png');background-repeat: no-repeat;background-size: cover;">
					<div class="row m-0">
						<div class="col-sm-12">
							<button class="btn btn-link collapsed width-available pd0 fs14" id="<?=$row->id?>" type="button" data-toggle="collapse" data-target="#collapse-kegiatan-<?=$row->id?>" aria-expanded="false" aria-controls="collapse-kegiatan-<?=$row->id?>" style="text-align: left;">
								<span class="ribbon bg-purple"><i class="ion-radio-waves mr-1"></i> <?=$row->satuan_kerja?></span>
                                <span class="ribbon-third fw800 bg-warning"><i class="fas fa-user fs10 mr-1"></i> <?=$row->pegawai_nama?></span>
								<span class="ribbon-right" style="background: #e9dcff;"><i class="ion-android-calendar mr-1"></i> <?=tanggal7($row->tanggal)?></span>
								<div class="row mt-2 mb-2" style="display: block;">
									<div class="col-sm-12">
										<span class="fcgrey fw400"><?=$row->uraian?></span>
									</div>
								</div>
							</button>
							<div class="row">
								<div class="col-sm-12 fs12">
									<div class="ribbon-bottom" style="background: #e9dcff;color:#3949ab;">
										<?=$row->kode_spp?> - <?=$row->kode_spp_sub?> - <?=$row->kode_spp_sub_detail?> - <?=$row->nama_spp_sub_detail?>
									</div>
								</div>
								<div class="col-sm-12" style="display: inline-flex;justify-content: right;right: 0;bottom: 0;margin-bottom: 10px;">
									<a class="btn btn-secondary ml-2 btn-sm fw800 detail-belanjapegawai" type="button" value="detail" name="detail" id="<?=$row->id?>" style=";background: <?=$color_btn?>;border-color: <?=$color_btn?>;color: white;float: right;"><?=$label_btn?></a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<?php
		}
		?>
	</div>
	<?php
}
else
{
	?>
	<div class="col-12 bg-white mb-2" style="text-align-last:center;">
		<img src="<?php echo base_url(); ?>uploads/icon/no_available.jpg" class="user-image" style="width: 60%;">
	</div>
	<?php
}
?>
<script type="text/javascript">
	// function search
	var qsRegex;
	var buttonFilter;

	var $grid = $('.kegiatan-content').isotope({
		itemSelector: '.box-border',
		layoutMode: 'fitRows',
		filter: function() {
			var $this = $(this);
			var searchResult = qsRegex ? $this.text().match( qsRegex ) : true;
			var buttonResult = buttonFilter ? $this.is( buttonFilter ) : true;
			return searchResult && buttonResult;
		}
	});

	var $search = $('.search-data').keyup( debounce( function() {
		qsRegex = new RegExp( $search.val(), 'gi' );
		$grid.isotope();
	}) );

	function debounce( fn, threshold ) {
		var timeout;
		return function debounced() {
			if ( timeout ) {
				clearTimeout( timeout );
			}
			function delayed() {
				fn();
				timeout = null;
			}
			setTimeout( delayed, threshold || 100 );
		};
	}
</script>

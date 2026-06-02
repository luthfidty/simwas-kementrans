<?php
if ($result)
{
	?>
	<div class="accordion kegiatan-content">
		<?php
		foreach ($result as $row)
		{
            $total_spj          = $this->spj_sk_detail_model->sum_detail($row->id);
            $verifikasi_all     = COUNT($this->spj_sk_detail_model->get_detail($row->id, 'ALL', 'ALL', 'ALL'));
		    $verifikasi_pending = COUNT($this->spj_sk_detail_model->get_detail($row->id, 'ALL', '0', 'ALL'));
		    $verifikasi_done    = COUNT($this->spj_sk_detail_model->get_detail($row->id, 'ALL', '1', 'ALL'));
			if ($verifikasi_pending > 0)
			{
				if ($verifikasi_all == $verifikasi_pending)
				{
					$status_verifikasi = '<span><i class="fa fa-warning fcred"></i> Belum Verifikasi</span>';
				}
				else
				{
					$status_verifikasi = '<span><i class="fa fa-info-circle fcorange"></i> Sudah Verifikasi Sebagian</span>';
				}
			}
			else
			{
				$status_verifikasi = '<span><i class="fa fa-check-circle fcgreen"></i> Sudah Verifikasi</span>';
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
								<span class="ribbon bg-purple"><i class="ion-radio-waves mr-1"></i> <?=$row->nomor_sk?></span>
								<span class="ribbon-right" style="background: #e9dcff;"><i class="ion-android-calendar mr-1"></i> <?=getRangeBulanTahun($row->periode_awal, $row->periode_akhir)?></span>
								<div class="row mt-2 mb-2" style="display: block;">
									<div class="col-sm-12">
										<span class="fcgrey fw400"><?=$row->uraian?></span>
									</div>
								</div>
							</button>
							<div class="row">
								<div class="col-sm-12 fs12">
                                    <div class="ribbon-bottom" style="background:<?=$status_spj_bg?>;color: <?=$status_spj_cl?>;">
                                        <span class="fw800"><?=$status_spj?></span>
                                    </div>
									<div class="ribbon-bottom">
										<span class="fw800 fcdarkblue"><?=$status_verifikasi?></span>
									</div>
								</div>
                                <div class="col-sm-12 fs12">
									<div class="ribbon-bottom" style="background: #e9dcff;color:#3949ab;">
										<?=$row->jenis_belanja_akun?> - <?=$row->jenis_belanja?>
									</div>
                                    <div class="ribbon-bottom" style="background: #e9dcff;color:#3949ab;">
										<?=$row->jenis_belanja_sub_akun?> - <?=$row->jenis_belanja_sub?>
									</div>
                                    <div class="ribbon-bottom" style="background: #e9dcff;color:#3949ab;">
										<?=$row->jenis_belanja_sub_detail?>
									</div>
								</div>
								<div class="col-sm-12" style="display: inline-flex;justify-content: right;right: 0;bottom: 0;margin-bottom: 10px;">
                                    <div class="card px-2 pt-1 mb-0" style="border: 1px dashed #2f72a9;box-shadow: none;display: flow-root;background: #d4eeb7;">
										<span class="fcgreen fw800 fs14 float-left mr-1">Total Biaya : </span> <span class="fcgreen fw800 fs14 float-right"><?=rupiah($total_spj->total)?></span>
									</div>
									<a class="btn btn-secondary ml-2 btn-sm fw800 detail-sk" type="button" value="detail" name="detail" id="<?=$row->id?>" style=";background: <?=$color_btn?>;border-color: <?=$color_btn?>;color: white;float: right;"><?=$label_btn?></a>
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

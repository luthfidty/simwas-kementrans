<?php
if ($result)
{
	?>
	<div class="accordion kegiatan-content">
		<?php
		foreach ($result as $row)
		{
            $detail_pelaksana         = $this->spj_sk_detail_model->get_detail($row->id, 'ALL', 'ALL', 'ALL');
		    $detail_pelaksana_waiting = $this->spj_sk_detail_model->get_detail_waiting($row->sk_master_id, $row->id);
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
                                    <div class="fs12 mb-2 mt-2">
                                        <span class="mr-3 fcgrey fw400"><i class="fa fa-square fcgreen mr-1"></i> Active : <b class="fcgrey fw400"><?=rupiah(COUNT($detail_pelaksana))?></b></span>
                                        <span class="mr-3 fcgrey fw400"><i class="fa fa-square fcorange mr-1"></i> Waitting : <b class="fcgrey fw400"><?=rupiah(COUNT($detail_pelaksana_waiting))?></b></span>
                                    </div>
								</div>
								<div class="col-sm-12" style="display: inline-flex;justify-content: right;right: 0;bottom: 0;margin-bottom: 10px;">
                                    <a class="btn btn-secondary btn-sm fw800 detail-sk px-5" type="button" value="detail" name="detail" id="<?=$row->id?>" style="border-color: #f96d01;background: #f96d01;color: white;float: right;">Detail</a>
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

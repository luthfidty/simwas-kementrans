<?php
if ($result)
{
	?>
	<div class="accordion kegiatan-content">
		<?php
		foreach ($result as $row)
		{
            $total_spj         = $this->spj_sk_detail_model->sum_detail($row->id);
			if ($row->status == '0')
			{
				$status_spj       = '<i class="fa fa-info-circle"></i> Belum Diajukan';
				$status_spj_cl = '#6c757d';
			}
			else if ($row->status == '1')
			{
				$status_spj       = '<i class="fa fa-clock-o"></i> Menunggu Persetujuan PPK';
				$status_spj_cl = 'orange';
			}
			else if ($row->status == '2')
			{
				$status_spj       = '<i class="fa fa-check-circle"></i> Diterima PPK';
				$status_spj_cl = '#3c8dbc';
			}
			else if ($row->status == '3')
			{
				$status_spj       = '<i class="fa fa-star"></i> Menunggu Persetujuan Bendahara';
				$status_spj_cl = '#28a745';
			}
			else if ($row->status == '4')
			{
				$status_spj       = '<i class="fa fa-times-circle"></i> Dikembalikan PPK';
				$status_spj_cl = '#dc3545';
			}
			else if ($row->status == '5')
			{
				$status_spj       = '<i class="fa fa-clock-o"></i> Proses Pembayaran';
				$status_spj_cl = '#ffc107';
			}
			else if ($row->status == '6')
			{
				$status_spj       = '<i class="fa fa-thumbs-up"></i> Telah Dibayar';
				$status_spj_cl = '#28a745';
			}
			else if ($row->status == '7')
			{
				$status_spj       = '<i class="fa fa-ban"></i> Dikembalikan Bendahara';
				$status_spj_cl = '#dc3545';
			}

            $result_spby = $this->spby_model->get_list('SURAT KEPUTUSAN', $row->id);
            if ($result_spby) {
                $i++;
                foreach ($result_spby as $row_spby) {
                    $data_spby['union'][$i][] = $row_spby->nomor;
                }
                $impSpby = implode(", ", $data_spby['union'][$i]);
                $spby_color = '#28a745';
                $spby_nomor = '<i class="fa fa-check-circle"></i> SPBy : '.$impSpby.' By <b class="text-dark">'.$result_spby[0]->created_name.'</b> On '.tanggal($result_spby[0]->created_on).' '.date('H:i A', strtotime($result_spby[0]->created_on));
            } else {
                $spby_color = '#f96d01';
                $spby_nomor = '<i class="fa fa-info-circle"></i> SPBy (Surat Perintah Bayar) Belum Tersedia';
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
                                    <div class="ribbon-bottom" style="background: #e9dcff;color: <?=$spby_color?>;">
                                        <span class="fw800"><?=$spby_nomor?></span>
                                    </div>
								</div>
                                <div class="col-sm-12 fs12">
                                    <div class="ribbon-bottom" style="background: #e9dcff;color: <?=$status_spj_cl?>;">
										<span class="fw800"><?=$status_spj?></span>
									</div>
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
									<a class="btn btn-secondary btn-sm ml-2 fw800 detail-sk" type="button" value="detail" name="detail" id="<?=$row->id?>" style="border-color: #f96d01;background: #f96d01;color: white;">Detail</a>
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

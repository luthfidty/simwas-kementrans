<div class="accordion" id="rekomendasi-satker-<?=$id?>">
	<h5 class="fw800 fs14">Rekomendasi Satker (<?=COUNT($result)?>)</h5>
	<?php
	foreach ($result as $row) 
	{
		if ($row->status == 0 || $row->status == 1) {
			$class = 'badge badge-secondary';
			$status = 'Belum Ditindaklanjuti';
		} else if ($row->status == 2) {
			$class = 'badge badge-warning';
			$status = 'Belum Sesuai';
		} else if ($row->status == 3) {
			$class = 'badge badge-danger';
			$status = 'Tidak Dapat Ditindaklanjuti';
		} else if ($row->status == 4) {
			$class = 'badge badge-success';
			$status = 'Sesuai';
		} else {
			$class = 'badge badge-secondary';
			$status = '-';
		}
		?>
		<div class="card box-border">
			<div class="card-header" id="heading-rekomendasi-satker-<?=$row->id?>" style="padding: 10px;">
				<div class="row m-0">
					<div class="col-12">
						<h2 class="mb-0">
							<button class="btn btn-link collapsed pd0 fs14 open-tl" id="<?=$row->id?>" type="button" data-toggle="collapse" data-target="#collapse-rekomendasi-satker-<?=$row->id?>" aria-expanded="false" aria-controls="collapse-rekomendasi-satker-<?=$row->id?>" style="text-align: left;width: -webkit-fill-available;">
								<span class="fcgreen"><b><?=$row->eselon?></b> (<?=$row->satker?>)</span>
								<br>
								<span class="fcgrey"><?=$row->rekomendasi_deskripsi?></span>
								<hr class="hr-dash">
								<span style="padding: 5px 10px;border-radius: 20px;font-size: 12px;" class="<?= $class ?>"><?= $status ?></span>
								<span class="fcgreen fw800" style="float: right;">Rp. <?=rupiah($row->nilai)?></span>
							</button>
						</h2>
					</div>
				</div>
			</div>

			<div id="collapse-rekomendasi-satker-<?=$row->id?>" class="collapse" aria-labelledby="heading-rekomendasi-satker-<?=$row->id?>" data-parent="#rekomendasi-satker-<?=$id?>">
				<div class="card-body">
					<img id="loading-rekomendasi-satker-<?=$row->id?>" src="<?php echo base_url(); ?>loading.gif" style="display: none;">
					<div id="content-tl-<?=$row->id?>"></div>
				</div>
			</div>
		</div>
		<?php
	}
	?>
</div>
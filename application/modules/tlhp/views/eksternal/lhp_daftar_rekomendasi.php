<div class="accordion" id="rekomendasi-<?=$id?>">
	<h5 class="fw800 fs14">Rekomendasi BPK (<?=COUNT($result)?>)</h5>
	<?php
	foreach ($result as $row) 
	{
		?>
		<div class="card box-border">
			<div class="card-header" id="heading-rekomendasi-<?=$row->id?>" style="padding: 10px;">
				<div class="row m-0">
					<div class="col-12">
						<h2 class="mb-0">
							<button class="btn btn-link collapsed pd0 fs14 open-rekomendasi-satker" id="<?=$row->id?>" type="button" data-toggle="collapse" data-target="#collapse-rekomendasi-<?=$row->id?>" aria-expanded="false" aria-controls="collapse-rekomendasi-<?=$row->id?>" style="text-align: left;width: -webkit-fill-available;">
								<span class="fcgrey"><?=$row->deskripsi?></span>
							</button>
						</h2>
					</div>
				</div>
			</div>

			<div id="collapse-rekomendasi-<?=$row->id?>" class="collapse" aria-labelledby="heading-rekomendasi-<?=$row->id?>" data-parent="#rekomendasi-<?=$id?>">
				<div class="card-body">
					<img id="loading-rekomendasi-<?=$row->id?>" src="<?php echo base_url(); ?>loading.gif" style="display: none;">
					<div id="content-rekomendasi-satker-<?=$row->id?>"></div>
				</div>
			</div>
		</div>
		<?php
	}
	?>
</div>
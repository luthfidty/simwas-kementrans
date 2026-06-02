<div class="accordion" id="temuan-<?=$id?>">
	<h5 class="fw800 fs14">Temuan (<?=COUNT($result)?>)</h5>
	<?php
	$no_temuan = 1;
	foreach ($result as $row) 
	{
		?>
		<div class="card box-border">
			<div class="card-header" id="heading-temuan-<?=$row->id?>" style="padding: 10px;">
				<div class="row m-0">
					<div class="col-12">
						<h2 class="mb-0">
							<button class="btn btn-link collapsed pd0 fs14 open-rekomendasi" id="<?=$row->id?>" type="button" data-toggle="collapse" data-target="#collapse-temuan-<?=$row->id?>" aria-expanded="false" aria-controls="collapse-temuan-<?=$row->id?>" style="text-align: left;width: -webkit-fill-available;">
								<span class="fcgrey"><?=$no_temuan++?>.) <?=$row->judul?></span>
							</button>
						</h2>
					</div>
				</div>
			</div>

			<div id="collapse-temuan-<?=$row->id?>" class="collapse" aria-labelledby="heading-temuan-<?=$row->id?>" data-parent="#temuan-<?=$id?>">
				<div class="card-body">
					<img id="loading-temuan-<?=$row->id?>" src="<?php echo base_url(); ?>loading.gif" style="display: none;">
					<div id="content-rekomendasi-<?=$row->id?>"></div>
				</div>
			</div>
		</div>
		<?php
	}
	?>
</div>
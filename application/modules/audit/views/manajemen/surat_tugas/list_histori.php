<div class="card p-0 mt-1 shadow-none border" style="max-height: 450px;overflow: auto;">
	<div class="container fs14 ffRoboto pd0">
		<?php
		if ($result)
		{
			?>
			<div class="timeline">
				<?php
				foreach ($result as $result)
				{
					$exNama     = explode(' ', $result->created_nama);
					$nama_awal  = $exNama[0];
					$nama_akhir = substr($exNama[1], 0, 1).''.substr($exNama[2], 0, 1).''.substr($exNama[3], 0, 1);
					?>
					<div class="entry">
						<div class="title mt-2">
							<h3 class="fw200"><i class="fa fa-clock mr-1"></i><?=tanggal($result->created_on) ?> - <?=date('H:i', strtotime($result->created_on))?></h3>
							<p class="fcgreen" title="<?=$result->created_nama?>"><i class="ion-android-contact mr-1"></i><?=$nama_awal.' '.$nama_akhir?></p>
						</div>
						<div class="body mt-2">
							<p class="fcgrey" style="font-weight:200;"><?=$result->message?></p>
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
			<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2">Histori belum tersedia</h6>
			<?php
		}
		?>
	</div>
</div>
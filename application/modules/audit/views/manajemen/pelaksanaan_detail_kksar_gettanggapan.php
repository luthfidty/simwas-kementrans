<div class="form-group row">
	<div class="col-12">
		<div class="card card-widget">
			<div class="card-header">
				<h3 class="card-title"><i class="fa fa-bookmark"></i> Rincian Data KKSAR</h3>
				<div class="card-tools">
					<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-minus"></i>
					</button>
				</div>
			</div>
			<div class="card-body" style="padding: 0px;">
				<div class="row">
					<div class="col-sm-12">
						<table class="table table-bordered table-striped m-0">
							<tr>
								<th width="20%">Kondisi</th>
								<td width="1%">:</td>
								<td><?=$temuan->kondisi?></td>
							</tr>
							<tr>
								<th width="20%">Kriteria</th>
								<td width="1%">:</td>
								<td><?=$temuan->kriteria?></td>
							</tr>
							<tr>
								<th width="20%">Sebab</th>
								<td width="1%">:</td>
								<td><?=$temuan->sebab?></td>
							</tr>
							<tr>
								<th width="20%">Akibat</th>
								<td width="1%">:</td>
								<td><?=$temuan->akibat?></td>
							</tr>
							<tr>
								<th width="20%">Nilai Temuan</th>
								<td width="1%">:</td>
								<td><?=rupiah($temuan->nilai_temuan)?></td>
							</tr>
							<tr>
								<th width="20%">Rekomendasi</th>
								<td width="1%">:</td>
								<td>
									<?php
									$no = 1;
									if ($rekomendasi) 
									{
										?>
										<table class="table table-sm">
											<?php
											foreach ($rekomendasi as $row) 
											{
												?>
												<tr>
													<td width="1%"><?=$no++?></td>
													<td><?=$row->rekomendasi?></td>
													<td align="right" width="10%"><?=rupiah($row->nilai_rekomendasi)?></td>
												</tr>
												<?php
											}
											?>
										</table>
										<?php
									}
									else
									{
										?>
										<span>Rekomendasi tidak tersedia</span>
										<?php
									}
									?>
								</td>
							</tr>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
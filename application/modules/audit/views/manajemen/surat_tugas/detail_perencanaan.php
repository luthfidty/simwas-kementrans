<?php
if ($pk) {
	?>
	<table class="table mb-0 fs14 ffRoboto">
		<tr>
			<td>
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group row">
							<div class="col-sm-12">
								<p class="mb-0"><?php if ($pk->unit_bidang != '') { echo $pk->unit_bidang.' - '; } ?> <?php if ($pk->indikator_pk == '') { echo '-'; } else { echo $pk->indikator_pk; }?></p>
							</div>
						</div>
						<div class="form-group row mb-0">
							<div class="col-sm-12">
								<ul class="nav nav-tabs mb-2" id="custom-content-below-tab" role="tablist">
									<li class="nav-item">
										<a class="px-2 py-1 nav-link active" id="custom-content-below-risiko-tab" data-toggle="pill" href="#custom-content-below-risiko" role="tab" aria-controls="custom-content-below-risiko" aria-selected="true">Risiko</a>
									</li>
									<li class="nav-item">
										<a class="px-2 py-1 nav-link" id="custom-content-below-output-tab" data-toggle="pill" href="#custom-content-below-output" role="tab" aria-controls="custom-content-below-output" aria-selected="false">Output</a>
									</li>
									<li class="nav-item">
										<a class="px-2 py-1 nav-link" id="custom-content-below-tahapan-tab" data-toggle="pill" href="#custom-content-below-tahapan" role="tab" aria-controls="custom-content-below-tahapan" aria-selected="false">Tahapan</a>
									</li>
									<li class="nav-item">
										<a class="px-2 py-1 nav-link" id="custom-content-below-anggaran-tab" data-toggle="pill" href="#custom-content-below-anggaran" role="tab" aria-controls="custom-content-below-anggaran" aria-selected="false">Anggaran</a>
									</li>
								</ul>

								<div class="tab-content" id="custom-content-below-tabContent">
									<div class="tab-pane fade active show" id="custom-content-below-risiko" role="tabpanel" aria-labelledby="custom-content-below-risiko-tab">
										<div class="form-group row mb-0">
											<label class="col-sm-12"><i class="fa fa-angle-double-right"></i> Kejadian Risiko</label>
											<div class="col-sm-12">
												<p class="mb-0"><?php if ($pk->risiko_kejadian == '') { echo '-'; } else { echo $pk->risiko_kejadian; }?></p>
											</div>
										</div>
										<hr class="hr-dash my-2">
										<div class="form-group row mb-0">
											<label class="col-sm-12"><i class="fa fa-angle-double-right"></i> Peyebab Risiko</label>
											<div class="col-sm-12">
												<p class="mb-0"><?php if ($pk->risiko_penyebab == '') { echo '-'; } else { echo $pk->risiko_penyebab; }?></p>
											</div>
										</div>
										<hr class="hr-dash my-2">
										<div class="form-group row mb-0">
											<label class="col-sm-12"><i class="fa fa-angle-double-right"></i> Penanganan Risiko</label>
											<div class="col-sm-12">
												<p class="mb-0"><?php if ($pk->risiko_penanganan == '') { echo '-'; } else { echo $pk->risiko_penanganan; }?></p>
											</div>
										</div>
									</div>
									<div class="tab-pane fade" id="custom-content-below-output" role="tabpanel" aria-labelledby="custom-content-below-output-tab">
										<div class="form-group row mb-0">
											<label class="col-sm-12"><i class="fa fa-angle-double-right"></i> Rincian Output</label>
											<div class="col-sm-12">
												<p class="mb-0"><?php if ($pk->rincian_output == '') { echo '-'; } else { echo $pk->rincian_output; }?></p>
											</div>
										</div>
										<hr class="hr-dash my-2">
										<div class="form-group row mb-0">
											<label class="col-sm-12"><i class="fa fa-angle-double-right"></i> Indikator RO</label>
											<div class="col-sm-12">
												<p class="mb-0"><?php if ($pk->indikator_ro == '') { echo '-'; } else { echo $pk->indikator_ro; }?></p>
											</div>
										</div>
										<hr class="hr-dash my-2">
										<div class="form-group row mb-0">
											<label class="col-sm-12"><i class="fa fa-angle-double-right"></i> Detail RO / Komponen</label>
											<div class="col-sm-12">
												<p class="mb-0"><?php if ($pk->detail_ro == '') { echo '-'; } else { echo $pk->detail_ro; }?></p>
											</div>
										</div>
										<hr class="hr-dash my-2">
										<div class="form-group row mb-0">
											<label class="col-sm-12"><i class="fa fa-angle-double-right"></i> Sub Detail RO / Sub Komponen</label>
											<div class="col-sm-12">
												<p class="mb-0"><?php if ($pk->sub_detail_ro == '') { echo '-'; } else { echo $pk->sub_detail_ro; }?></p>
											</div>
										</div>
										<hr class="hr-dash my-2">
										<div class="form-group row mb-0">
											<label class="col-sm-12"><i class="fa fa-angle-double-right"></i> Output / Produk / Hasil</label>
											<div class="col-sm-12">
												<p class="mb-0"><?php if ($pk->output == '') { echo '-'; } else { echo $pk->output; }?></p>
											</div>
										</div>
									</div>
									<div class="tab-pane fade" id="custom-content-below-tahapan" role="tabpanel" aria-labelledby="custom-content-below-tahapan-tab">
										<div class="form-group row mb-0">
											<label class="col-sm-12"><i class="fa fa-angle-double-right"></i> Rincian / Tahapan</label>
											<div class="col-sm-12">
												<p class="mb-0"><?php if ($pk->rincian_tahapan == '') { echo '-'; } else { echo $pk->rincian_tahapan; }?></p>
											</div>
										</div>
										<hr class="hr-dash my-2">
										<div class="form-group row mb-0">
											<label class="col-sm-12"><i class="fa fa-angle-double-right"></i> Tujuan</label>
											<div class="col-sm-12">
												<p class="mb-0"><?php if ($pk->tujuan == '') { echo '-'; } else { echo $pk->tujuan; }?></p>
											</div>
										</div>
									</div>
									<div class="tab-pane fade" id="custom-content-below-anggaran" role="tabpanel" aria-labelledby="custom-content-below-anggaran-tab">
										<div class="form-group row mb-0">
											<label class="col-sm-12"><i class="fa fa-angle-double-right"></i> Anggaran</label>
											<div class="col-sm-12">
												<p class="mb-0"><?=rupiah($pk->anggaran_nominal)?></p>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</td>
		</tr>
	</table>
	<?php
} else {
	?>
	<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2"><i class="fa fa-warning"></i> Perencanaan tidak berbasis PKPT / PKPP</h6>
	<?php
}
?>
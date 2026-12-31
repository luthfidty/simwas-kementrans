<?php
function custom_echo($x, $length)
{
	if (strlen($x) <= $length) {
		echo $x;
	} else {
		$y = substr($x, 0, $length) . '...';
		echo $y;
	}
}
?>
<style type="text/css">
	dl,
	ol,
	ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}

	p {
		margin-top: 0;
		margin-bottom: 0rem !important;
	}
</style>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header bg-info">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?= $toolbar_title ?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="col-lg-12">
					<table class="table table-sm table-bordered">
						<thead>
							<tr>
								<td width="25%">Judul LHP</td>
								<td width="1%">:</td>
								<td><?= $detail->judul_lhp ?></td>
							</tr>
							<tr>
								<td width="25%">Judul Temuan</td>
								<td width="1%">:</td>
								<td><?= $detail->judul ?></td>
							</tr>
							<tr>
								<td width="25%">Nilai Temuan</td>
								<td width="1%">:</td>
								<td><?= rupiah($detail->nilai) ?></td>
							</tr>
							<tr>
								<td width="25%">Jumlah Rekomendasi</td>
								<td width="1%">:</td>
								<td><?= rupiah($rekomendasi->jumlah_rekomendasi) ?></td>
							</tr>
							<tr>
								<td width="25%">Nilai Rekomendasi</td>
								<td width="1%">:</td>
								<td><?= rupiah($rekomendasi->nilai_rekomendasi) ?></td>
							</tr>
							<tr>
								<td width="25%">Unit Kerja</td>
								<td width="1%">:</td>
								<td>
									<?php
									if ($satker) {
										foreach ($satker as $row_satker) {
									?>
											<i class="fa fa-building"></i> <span style="font-style: italic;"><?= $row_satker->satker ?></span><br>
									<?php
										}
									} else {
										echo "-";
									}
									?>
								</td>
							</tr>
						</thead>
					</table>

					<div class="card card-info card-outline card-outline-tabs">
						<div class="card-header p-0 border-bottom-0">
							<ul class="nav nav-tabs" id="textArea" role="tablist">
								<li class="nav-item">
									<a class="nav-link active" id="kondisi-tab" data-toggle="pill" href="#kondisi" role="tab" aria-controls="kondisi" aria-selected="true" style="font-weight: 800;">Kondisi</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="kriteria-tab" data-toggle="pill" href="#kriteria" role="tab" aria-controls="kriteria" aria-selected="false" style="font-weight: 800;">Kriteria</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="sebab-tab" data-toggle="pill" href="#sebab" role="tab" aria-controls="sebab" aria-selected="false" style="font-weight: 800;">Sebab</a>
								</li>
								<li class="nav-item">
									<a class="nav-link" id="akibat-tab" data-toggle="pill" href="#akibat" role="tab" aria-controls="akibat" aria-selected="false" style="font-weight: 800;">Akibat</a>
								</li>
							</ul>
						</div>
						<div class="card-body" style="overflow: auto;max-height: 200px;">
							<div class="tab-content" id="textAreaContent">
								<div class="tab-pane fade show active" id="kondisi" role="tabpanel" aria-labelledby="kondisi-tab">
									<?= $detail->kondisi ?>
								</div>
								<div class="tab-pane fade" id="kriteria" role="tabpanel" aria-labelledby="kriteria-tab">
									<?= $detail->kriteria ?>
								</div>
								                                                                <div class="tab-pane fade" id="sebab" role="tabpanel" aria-labelledby="sebab-tab">
                                                                        <?php if (!empty($detail->kode_penyebab)) { ?>
                                                                                <div class="mb-2">
                                                                                        <span class="badge badge-info">Kode Penyebab: <?= htmlspecialchars($detail->kode_penyebab) ?><?= !empty($detail->penyebab_nama) ? ' - ' . htmlspecialchars($detail->penyebab_nama) : '' ?></span>
                                                                                </div>
                                                                        <?php } ?>
                                                                        <?= $detail->sebab ?>
                                                                </div>

								<div class="tab-pane fade" id="akibat" role="tabpanel" aria-labelledby="akibat-tab">
									<?= $detail->akibat ?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<div class="col-lg-12">
					<button type="button" class="btn btn-default" data-dismiss="modal" style="width: 100%;">Close <i class="fa fa-times"></i></button>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function() {
		$("#form_modal").modal({
			show: true,
			backdrop: 'static'
		});
	});
</script>
<style type="text/css">
	.card-wrapper {
		max-width: 1099px;
		margin: 0 auto;
	}
	.timeline {
		width: 100%;
		max-width: 800px;
		background: #f6f6f6;
		padding: 0px;
		margin: 0px;
		position: relative;
	}

	.timeline:before {
		content: "";
		position: absolute;
		top: 0px;
		left: calc(33% + 15px);
		bottom: 0px;
		width: 4px;
		background: #ddd;
	}

	.timeline:after {
		content: "";
		display: table;
		clear: both;
	}

	.entry {
		clear: both;
		text-align: left;
		position: relative;
	}

	.entry .title {
		margin-bottom: 0.5em;
		float: left;
		width: 33%;
		padding-right: 0px;
		text-align: right;
		position: relative;
	}

	.entry .title:before {
		content: "";
		position: absolute;
		width: 8px;
		height: 8px;
		border: 4px solid salmon;
		background-color: #fff;
		border-radius: 100%;
		top: 15%;
		right: -24px;
		z-index: 99;
	}

	.entry .title h3 {
		margin: 0;
		font-size: 100%;
	}

	.entry .title p {
		margin: 0;
		font-size: 100%;
	}

	.entry .body {
		margin: 0 0 1em;
		float: right;
		width: 66%;
		padding-left: 30px;
	}

	.entry .body p {
		line-height: 1.4em;
	}

	.entry .body p:first-child {
		margin-top: 0;
		font-weight: 400;
	}

	.entry .body ul {
		color: #aaa;
		padding-left: 0;
		list-style-type: none;
	}

	.entry .body ul li:before {
		content: "–";
		margin-right: 0.5em;
	}
</style>
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<div class="modal fade" id="modal_pemeliharaan">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-body ffRoboto fs14 fcgrey">
				<div class="row m-0">
					<div class="col-lg-12 m-0 p-0">
						<div class="card mb-0" style="overflow:auto;">
							<div class="card-body px-2 pb-0 pt-2">
								<div class="row">
									<div class="col-sm-12 mb-0">
										<table class="table table-sm m-0">
											<tr class="fw800">
												<td class="tvalign tborder">Nama</td>
												<td class="tvalign tborder">NIP</td>
												<td class="tvalign tborder">Jabatan</td>
												<td class="tvalign tborder">Referensi Peminjaman</td>
												<td class="tvalign tborder" align="center">Metode Perbaikan</td>
											</tr>
											<tr>
												<td class="tvalign" width="25%"><img src="<?=base_url().'assets/simwas-assets/dist/img/user_blank.png'?>" class="img-circle-sm" title="<?=$result[0]->pegawai_nama?>"> <b class="ml-2 fcgreen"><?=$result[0]->pegawai_nama?></b></td>
												<td class="tvalign"><?=$result[0]->pegawai_nip?></td>
												<td class="tvalign"><?=$result[0]->pegawai_jabatan?></td>
												<td class="tvalign" align="center"><?=$ref_peminjaman?></td>
												<td class="tvalign" align="center"><span class="badge badge-primary fs12"><?=$metode?></span></td>
											</tr>
										</table>
									</div>
									<div class="col-sm-12">
										<table class="table table-sm table-bordered m-0">
											<tr class="fcprimary fw800" style="background: aliceblue;">
												<td class="tvalign" colspan="11" align="center">Daftar Unit Yang Diajukan Pemeliharaan</td>
											</tr>
											<tr>
												<th class="tvalign">Kode</th>
												<th class="tvalign">NUP</th>
												<th class="tvalign">Nama Unit</th>
												<th class="tvalign">Merek</th>
												<th class="tvalign">Tahun Perolehan</th>
												<th class="tvalign">Tanggal Pengajuan</th>
												<th class="tvalign">Tanggal Rencana Penyerahan</th>
												<th class="tvalign">Perkiraan Biaya</th>
											</tr>
											<?php
											foreach ($result as $row) 
											{
												$aset          = Modules::run('ebmn/ebmn/get_aset', $row->aset_kategori, $row->aset_id);
												$aset_image    = $this->bmn_model->get_aset_image_list($row->aset_kategori, $row->aset_id);
												?>
												<tr>
													<td width="3%" class="tvalign"><?=$aset->kode_barang?></td>
													<td width="2%" class="tvalign"><?=$aset->nup?></td>
													<td width="15%" class="tvalign"><?=$aset->nama_barang?></td>
													<td width="15%" class="tvalign"><?=$aset->merk?></td>
													<td width="5%" class="tvalign" align="center"><?=date('Y', strtotime($aset->tanggal_perolehan))?></td>
													<td width="10%" class="tvalign" align="center"><?=tanggal($row->tanggal_pengajuan)?></td>
													<td width="10%" class="tvalign" align="center"><?php if ($row->tanggal_penyerahan == '') { echo '-'; } else { echo tanggal($row->tanggal_penyerahan); } ?></td>
													<td width="10%" class="tvalign" align="center"><?php if ($row->perkiraan_biaya == '') { echo '-'; } else { echo $row->perkiraan_biaya; } ?></td>
												</tr>
												<?php
											}
											?>
										</table>
									</div>
									<div class="col-sm-12">
										<div class="form-group row mb-0">
											<div class="col-sm-12">
												<div class="row mb-0">
													<div class="col-sm-6">
														<div class="my-2 p-2" style="background: #f6f6f6;">
															<label>Keterangan : </label>
															<?php if ($result[0]->keterangan == '') {echo "-"; } else { echo $result[0]->keterangan; }?>
														</div>
														<div class="my-2 p-2" style="background: #f6f6f6;">
															<label>Bukti / Foto Pendukung (Semula) : </label>
															<?php
															if ($bukti) {
																echo '<ol class="pl-3 mb-0">';
																foreach ($bukti as $row_bukti) {
																	?>
																	<li>
																		<a class="fs14" href="<?=base_url().'uploads/lampiran/ebmn/'.$row_bukti->file_pendukung?>" target="_blank">
																			<?=$row_bukti->file_pendukung?>
																		</a>
																	</li>
																	<?php
																}
																echo '</ol>';
															} else {
																echo '<br><span class="badge badge-warning fs12">Tidak ada bukti pendukung</span>';
															}
															?>
														</div>
														<div class="my-2 p-2" style="background: #f6f6f6;">
															<label>Bukti / Foto Pendukung (Sesudah) : </label>
															<?php
															if ($bukti_sesudah) {
																echo '<ol class="pl-3 mb-0">';
																foreach ($bukti_sesudah as $row_bukti) {
																	?>
																	<li>
																		<a class="fs14" href="<?=base_url().'uploads/lampiran/ebmn/'.$row_bukti->file_pendukung?>" target="_blank">
																			<?=$row_bukti->file_pendukung?>
																		</a>
																	</li>
																	<?php
																}
																echo '</ol>';
															} else {
																echo '<br><span class="badge badge-warning fs12">Tidak ada bukti pendukung</span>';
															}
															?>
														</div>
														<?php
														if ($spj_nonperjadin) {
															?>
															<table class="table table-sm table-bordered mt-2" width="100%">
																<tr style="background: beige;">
																	<td align="center" colspan="10" class="fw800">INFORMASI RINCIAN BIAYA</td>
																</tr>
																<tr>
																	<td colspan="2" width="10%">Uraian SPJ</td>
																	<td align="center" width="1%">:</td>
																	<td colspan="7"><?=$spj_nonperjadin->uraian?></td>
																</tr>
																<?php
																if ($spj_nonperjadin->kategori == 2)
																{
																	?>
																	<tr style="background: beige;">
																		<td align="center" colspan="5" width="60%">Kategori SPJ</td>
																		<td align="center" width="10%">Pax</td>
																		<td align="center" width="10%">Harga</td>
																		<td align="center" width="10%">Jumlah</td>
																		<td align="center" width="10%">Hari</td>
																		<td align="center" width="10%">Total</td>
																	</tr>
																	<?php
																}
																?>
																<?php
																$no      = 1;
																$tjumlah = 0;
																foreach ($detail_rinci as $row)
																{
																	if ($row->kategori == 1)
																	{
																		$kategori_spj = 'Fullboard';
																	}
																	else if ($row->kategori == 2)
																	{
																		$kategori_spj = 'Fullday';
																	}
																	else if ($row->kategori == 3)
																	{
																		$kategori_spj = 'Halfday';
																	}
																	else if ($row->kategori == 4)
																	{
																		$kategori_spj = 'Room Only';
																	}
																	else if ($row->kategori == 5)
																	{
																		$kategori_spj = 'Additional';
																	}
																	else
																	{
																		$kategori_spj = 'Non Perjadin';
																	}

																	if ($row->keterangan != '')
																	{
																		$keterangan_spj = '<i class="fcgrey ml-1">('.$row->keterangan.')</i>';
																	}
																	else
																	{
																		$keterangan_spj = '';
																	}

																	$jumlah_biaya = ($row->kuantitas * 1) * ($row->harga * 1);
																	$total_biaya  = $jumlah_biaya * ($row->hari * 1);
																	$tjumlah += $row->jumlah * 1;
																	?>
																	<?php
																	if ($spj_nonperjadin->kategori == 2)
																	{
																		?>
																		<tr>
																			<td colspan="5">
																				<?php if ($spj_nonperjadin->kategori == 1) { echo $row->jenis_belanja.' - ('.$row->jenis_belanja_sub_akun.') '.$row->jenis_belanja_sub.' - '.$row->jenis_belanja_sub_detail; } else { echo $kategori_spj.''.$keterangan_spj; } ?>
																			</td>
																			<td align="center"><?=rupiah2($row->kuantitas * 1)?> Qty</td>
																			<td align="right"><?=rupiah2($row->harga * 1)?></td>
																			<td align="right"><?=rupiah2($jumlah_biaya)?></td>
																			<td align="center"><?=rupiah2($row->hari * 1)?> Hari</td>
																			<td align="right"><?=rupiah2($total_biaya)?></td>
																		</tr>
																		<?php
																	}
																	?>
																	<?php
																}
																?>
																<tr>
																	<td colspan="7">&nbsp;</td>
																	<td align="center" class="fw800">Jumlah</td>
																	<td colspan="2" align="right" class="fw800"><?=rupiah2($tjumlah)?></td>
																</tr>
																<?php
																$jenis_pajak = json_decode($spj_nonperjadin->pajak_jenis);
																?>
																<tr>
																	<td align="center" colspan="7" style="background: beige;">Bukti Lampiran</td>
																	<td align="center" colspan="3" style="background: beige;">Dasar Pengenaan Pajak</td>
																</tr>
																<tr>
																	<td colspan="7">
																		<?php
																		if ($detail_bukti)
																		{
																			echo "<ul class='mb-0 pl-2'>";
																			foreach ($detail_bukti as $row_bukti)
																			{
																				?>
																				<li class="ml-2" style="border-bottom: 1px dashed #b2b2b2;">
																					<a class="fs14" href="<?=base_url().'uploads/lampiran/espj/'.$row_bukti->file_pendukung?>" target="_blank">
																						<?=$row_bukti->file_pendukung?>
																						<?php
																						if (trim($row_bukti->keterangan) != '')
																						{
																							echo '<span class="fcgrey">(<i>'.$row_bukti->keterangan.'</i>)</span>';
																						}
																						?>
																					</a>
																				</li>
																				<?php
																			}
																			echo "</ul>";
																		}
																		else
																		{
																			?>
																			<center>
																				<h6 class="fs14 fw800 fcwhite m-0" style="background: #dc3545;padding: .75rem;"><i class="fa fa-info-circle"></i> Bukti lampiran tidak tersedia</h6>
																			</center>
																			<?php
																		}
																		?>
																	</td>
																	<td align="right">DPP</td>
																	<td align="right" colspan="2"><?=rupiah2($spj_nonperjadin->pajak_dpp)?></td>
																</tr>
															</table>
															<a class="btn btn-sm btn-default float-right ffSystemUi mb-3" href="<?=site_url()?>espj/transaksi/pengajuan_nonperjadin_review/<?=base64_encode($spj_nonperjadin->id)?>" target="_blank">Rincian Non Perjadin</a>
															<?php
														}
														?>
													</div>
													<div class="col-sm-6 pt-2">
														<span class="fw800 fs14"><i class="fas fa-history fcgreen mr-1 fs12"></i> Histori Pengajuan</span>
														<div class="card shadow-none p-0 mt-1" style="max-height: 400px;overflow: auto;">
															<div class="container fs14 pd0">
																<?php
																if ($histori)
																{
																	?>
																	<div class="timeline">
																		<?php
																		foreach ($histori as $row_histori)
																		{
																			$exNama     = explode(' ', $row_histori->created_nama);
																			$nama_awal  = $exNama[0];
																			$nama_akhir = substr($exNama[1], 0, 1).''.substr($exNama[2], 0, 1).''.substr($exNama[3], 0, 1);
																			?>
																			<div class="entry">
																				<div class="title mt-2">
																					<h3 class="fcorange fw200"><i class="fa fa-clock mr-1"></i><?=tanggal($row_histori->created_on) ?> - <?=date('H:i', strtotime($row_histori->created_on))?></h3>
																					<p class="fcgreen" title="<?=$row_histori->created_nama?>"><i class="ion-android-contact mr-1"></i><?=$nama_awal.' '.$nama_akhir?></p>
																				</div>
																				<div class="body mt-2">
																					<p class="fcgrey" style="font-weight:200;"><?=$row_histori->keterangan?> <?php if($row_histori->catatan != '') { echo '<span class="fcorange">('.$row_histori->catatan.')</span>'; } ?></p>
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
																	<center>
																		<h6 class="fs14 fw800 m-0" style="background: #f6f6f6;padding: .75rem;"><i class="fa fa-info-circle"></i> Histori pengajuan belum tersedia</h6>
																	</center>
																	<?php
																}
																?>
															</div>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php echo form_close() ?>
<script type="text/javascript">
	$(document).ready(function(){
		$('#modal_pemeliharaan').modal('show');	

		$('#modal_pemeliharaan').scroll(function() {
			$('.tanggal_pengambilan').datepicker('place');
		});

		$('.tanggal_pengambilan').datepicker({
			format: 'yyyy-mm-dd',
			autoclose: true
		});
	});
</script>
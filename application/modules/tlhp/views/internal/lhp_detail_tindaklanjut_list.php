<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/css/fileinput.css" media="all" rel="stylesheet" type="text/css"/>
<link href="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.css" media="all" rel="stylesheet" type="text/css"/>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/piexif.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/plugins/sortable.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/fileinput.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/fr.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/js/locales/es.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/fas/theme.js" type="text/javascript"></script>
<script src="<?php echo base_url(); ?>assets/bootstrap-fileinput/themes/explorer-fas/theme.js" type="text/javascript"></script>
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

function getStatus($status)
{
	if ($status == 1)
	{
		$data['status']     = 'Sesuai';
		$data['background'] = '#28a745';
		$data['color']      = 'white';
	}
	else if ($status == 2)
	{
		$data['status']     = 'Belum Sesuai';
		$data['background'] = '#dc3545';
		$data['color']      = 'white';
	}
	else if ($status == 3)
	{
		$data['status']     = 'Belum Di Tindakanjuti';
		$data['background'] = '#808080';
		$data['color']      = 'white';
	}
	else if ($status == 4)
	{
		$data['status']     = 'Tidak Dapat Di Tindaklanjuti';
		$data['background'] = '#17a2b8';
		$data['color']      = 'white';
	}
	else
	{
		$data['status']     = 'Belum Di Tindakanjuti';
		$data['background'] = '#808080';
		$data['color']      = 'white';
	}

	return $data;
}

function getStatusTL($status, $status_ba)
{
	if ($status == 0) {
		$data['status_tl']       = 'Draft';
		$data['status_tl_color'] = 'secondary';
	} else if ($status == 1) {
		$data['status_tl'] 			 = 'Diajukan Ke APIP';
		$data['status_tl_color'] = 'warning';
	} else if ($status == 2) {
		$data['status_tl'] 			 = 'Verifikasi Oleh APIP';
		$data['status_tl_color'] = 'success';
	} else if ($status == 3) {
		$data['status_tl'] 			 = 'Dikembalikan Oleh APIP';
		$data['status_tl_color'] = 'danger';
	} else if ($status == 4) {
		if ($status_ba == 1) {
			$data['status_tl'] = 'Telah Ditetapkan Status TL Final';
			$data['status_tl_color'] = 'success';
		} else {
			$data['status_tl'] = 'Telah Ditetapkan Status TL Sementara';
			$data['status_tl_color'] = 'success';
		}
	} else if ($status == 5) {
		$data['status_tl'] 			 = 'Proses Pengajuan Selesai';
		$data['status_tl_color'] = 'success';
	} else {
		$data['status_tl'] 			 = 'Draft';
		$data['status_tl_color'] = 'secondary';
	}

	return $data;
}
?>
<table class="table table-bordered table-sm" id="datatable-tindaklanjut">
	<thead>
		<tr class="fw800 fcwhite" style="background: #00679e;">
			<td align="center" class="tvalign" colspan="6">Detail Usulan Tindak Lanjut</td>
		</tr>
		<tr class="fw800">
			<td align="center" class="tvalign" rowspan="2" width="1%">No.</td>
			<td align="center" class="tvalign" rowspan="2" width="10%">Tanggal TL</td>
			<td align="center" class="tvalign" colspan="2">Tindak Lanjut Hasil Pengawasan</td>
			<td align="center" class="tvalign" rowspan="2" width="50%">Lampiran Bukti</td>
			<td align="center" class="tvalign" rowspan="2" width="10%">Aksi</td>
		</tr>
		<tr class="fw800">
			<td align="center" class="tvalign">Diajukan Satker</td>
			<td align="center" class="tvalign">Ditetapkan APIP</td>
		</tr>
	</thead>
	<tbody>
		<?php
		$i  = 0;
		$no = 1;
		$tnilai_satker = 0;
		$tnilai_apip   = 0;
		if ($tindaklanjut)
		{
			$numItems = count($tindaklanjut);
			foreach ($tindaklanjut as $row_tindaklanjut)
			{
				$lampiran		= $this->audit_internal_tlhp_model->get_lampiran_list($row_tindaklanjut->id, 'TINDAKLANJUT');
				$lampiran_apip	= $this->audit_internal_tlhp_model->get_lampiran_list($row_tindaklanjut->id, 'VERIFIKASI_TL');
				$histori		= $this->audit_internal_tlhp_model->get_tindaklanjut_histori_tl($row_tindaklanjut->id);
				$histori_review = $this->audit_internal_tlhp_model->get_tindaklanjut_histori_review($row_tindaklanjut->id);
				$tim_pemantau   = $this->audit_internal_tlhp_model->get_tindaklanjut_tim_pemantau($row_tindaklanjut->internal_st_id, 'ALL', 'ALL');
				$akses_at       = $this->audit_internal_tlhp_model->get_tindaklanjut_tim_pemantau($row_tindaklanjut->internal_st_id, 4, $this->auth->user_id());
				$akses_kt       = $this->audit_internal_tlhp_model->get_tindaklanjut_tim_pemantau($row_tindaklanjut->internal_st_id, 1, $this->auth->user_id());
				$akses_pt       = $this->audit_internal_tlhp_model->get_tindaklanjut_tim_pemantau($row_tindaklanjut->internal_st_id, 3, $this->auth->user_id());
				$penetapan_at   = $this->audit_internal_tlhp_model->get_penetapan_status_detail($row_tindaklanjut->id, 4);
				$penetapan_kt   = $this->audit_internal_tlhp_model->get_penetapan_status_detail($row_tindaklanjut->id, 1);
				$penetapan_pt   = $this->audit_internal_tlhp_model->get_penetapan_status_detail($row_tindaklanjut->id, 3);

				if ($row_tindaklanjut->internal_tlhp_ba_kode != null)
				{
					if ($row_tindaklanjut->internal_tlhp_ba_status == 1)
					{
						$ba_tl 			 = '<i class="fa fa-check-circle"></i> '.$row_tindaklanjut->internal_tlhp_ba_kode;
						$ba_tl_color = 'success';
					}
					else
					{
						$ba_tl 			 = '<i class="fa fa-file-o"></i> '.$row_tindaklanjut->internal_tlhp_ba_kode;
						$ba_tl_color = 'danger';
					}
					$ba_tl_class = 'open-detail-ba cpointer';
					$ba_tl_title = 'Lihat Berita Acara';
				}
				else
				{
					$ba_tl 			 = 'BA Belum Tersedia';
					$ba_tl_color = 'secondary';
					$ba_tl_class = '';
					$ba_tl_title = '';
				}

				if ($row_tindaklanjut->status == 5 || $row_tindaklanjut->internal_tlhp_ba_status == 1)
				{
					$color_tl = 'green';
				}
				else
				{
					$color_tl = 'orange';
				}

				if(++$i === $numItemss)
				{
					$tabActive   = 'collapse show';
					$tabExpanded = 'true';
				}
				else
				{
					$tabActive   = 'collapse';
					$tabExpanded = 'false';
				}

				$tnilai_satker += $row_tindaklanjut->nilai;
				$tnilai_apip   += ($row_tindaklanjut->sesuai + $row_tindaklanjut->tidak_dapat_tl);
				?>
				<tr data-toggle="collapse" id="tr-tl-<?=$row_tindaklanjut->id?>"  data-target="#tr-tl-target-<?=$row_tindaklanjut->id?>" aria-expanded="<?=$tabExpanded?>" aria-controls="tr-tl-target-<?=$row_tindaklanjut->id?>" class="accordion-toggle cpointer">
					<td align="center"><?=$no++?>.</td>
					<td align="center"><?=tanggal($row_tindaklanjut->tanggal)?></td>
					<td align="right"><?=rupiah($row_tindaklanjut->nilai)?></td>
					<td align="right" style="color:<?=$color_tl?>;"><?=rupiah($row_tindaklanjut->sesuai + $row_tindaklanjut->tidak_dapat_tl)?></td>
					<td>
						<?php
						if ($lampiran) {
							foreach ($lampiran as $row_lampiran) {
								?>
								<i class="fa fa-paperclip"></i> <a href="<?= base_url() . 'uploads/lampiran/tlhp/internal/' . $row_lampiran->file_pendukung ?>" target="_blank" title="<?= $row_lampiran->file_pendukung ?>"><?= custom_echo($row_lampiran->file_pendukung, 50) ?></a>
								<?php
								if ($this->session->userdata('role_id') != 35) {
									if ($this->session->userdata('role_id') != 22) {
										if ($this->session->userdata('role_id') != 19) {
											?>
											<a class="btn bg-gradient-default btn-sm delete-lampiran-tl" id="<?=$internal_tlhp_rekomendasi_id?>:<?=$row_lampiran->id?>" title="Hapus Lampiran"><i class="fa fa-trash fcred"></i></a>
											<?php
										}
									}
								}
								?>
								<br>
								<?php
							}
						} else {
							echo "<i class='fcgrey'>Tidak ada bukti lampiran</i>";
						}
						?>
					</td>
					<td align="center">
						<?php
						if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 2 || $this->session->userdata('role_id') == 23 || $this->session->userdata('role_id') == 24)
						{
							?>
							<button type="button" class="btn btn-xs btn-success bypass-tindaklanjut" id="<?=$internal_tlhp_rekomendasi_id?>:<?=$row_tindaklanjut->id?>" title="By Pass Tindak Lanjut"><i class="fa fa-key"></i></button>
							<?php
						}
						?>
						<?php
						if ($row_tindaklanjut->status == 0 || $row_tindaklanjut->status == 3)
						{
							if ($akses_manage_tl == true)
							{
								?>
								<button type="button" class="btn btn-xs btn-primary ajukan-tindaklanjut" id="<?=$row_tindaklanjut->id?>" title="Ajukan Tindak Lanjut"><i class="fa fa-mail-forward"></i></button>
								<button type="button" class="btn btn-xs btn-warning edit-tindaklanjut" id="<?=$internal_tlhp_rekomendasi_id?>:<?=$row_tindaklanjut->id?>" title="Ubah Tindak Lanjut"><i class="fa fa-pencil"></i></button>
								<button type="button" class="btn btn-xs btn-danger delete-tindaklanjut" id="<?=$internal_tlhp_rekomendasi_id?>:<?=$row_tindaklanjut->id?>" title="Hapus Tindak Lanjut"><i class="fa fa-trash"></i></button>
								<?php
							}
							else
							{
								echo "<span style='display:block;'>-</span>";
							}
						}
						else if ($row_tindaklanjut->status == 1)
						{
							if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6 || $this->session->userdata('role_id') == 8 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 2 || $this->session->userdata('role_id') == 23 || $this->session->userdata('role_id') == 24)
							{
								?>
								<button type="button" class="btn btn-xs btn-primary verifikasi-tindaklanjut" id="<?=$row_tindaklanjut->id?>" title="Verifikasi Tindak Lanjut"><i class="fa fa-check"></i></button>
								<button type="button" class="btn btn-xs btn-danger tolak-tindaklanjut" id="<?=$row_tindaklanjut->id?>" title="Kembalikan Tindak Lanjut"><i class="fa fa-times"></i></button>
								<?php
							}
							else
							{
								echo "<span style='display:block;'>-</span>";
							}
						}
						else if ($row_tindaklanjut->status == 2)
						{
							if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6 || $this->session->userdata('role_id') == 8 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 2 || $this->session->userdata('role_id') == 23 || $this->session->userdata('role_id') == 24)
							{
								?>
								<button type="button" class="btn btn-xs btn-warning edit-tindaklanjut" id="<?=$internal_tlhp_rekomendasi_id?>:<?=$row_tindaklanjut->id?>" title="Ubah Tindak Lanjut"><i class="fa fa-pencil"></i></button>
								<button type="button" class="btn btn-xs btn-danger tolak-tindaklanjut" id="<?=$row_tindaklanjut->id?>" title="Kembalikan Tindak Lanjut"><i class="fa fa-times"></i></button>
								<button type="button" class="btn btn-xs btn-success tetapkan-tindaklanjut" id="<?=$row_tindaklanjut->id?>" title="Tetapkan Status Tindak Lanjut"><i class="fa fa-check-circle"></i></button>
								<?php
							}
							else
							{
								echo "<span style='display:block;'>-</span>";
							}
						}
						else if ($row_tindaklanjut->status == 4)
						{
							if ($row_tindaklanjut->internal_tlhp_ba_status != null)
							{
								if ($row_tindaklanjut->internal_tlhp_ba_status == 1)
								{
									if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6 || $this->session->userdata('role_id') == 8 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 2 || $this->session->userdata('role_id') == 23 || $this->session->userdata('role_id') == 24)
									{
										?>
										<button type="button" class="btn btn-xs btn-primary tetapkan-tindaklanjut" id="<?=$row_tindaklanjut->id?>" title="Ubah Status Tindak Lanjut"><i class="fa fa-pencil"></i></button>
										<button type="button" class="btn btn-xs btn-success closing-tindaklanjut" id="<?=$internal_tlhp_rekomendasi_id?>:<?=$row_tindaklanjut->id?>" title="Closing Tindak Lanjut"><i class="fa fa-check-circle"></i></button>
										<?php
									}
									else
									{
										echo "<span style='display:block;'>-</span>";
									}
								}
								else
								{
									if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6 || $this->session->userdata('role_id') == 8 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 2 || $this->session->userdata('role_id') == 23 || $this->session->userdata('role_id') == 24)
									{
										echo '<button type="button" class="btn btn-xs btn-primary tetapkan-tindaklanjut" id="'.$row_tindaklanjut->id.'" title="Ubah Status Tindak Lanjut"><i class="fa fa-pencil"></i></button>';
										echo '<button type="button" class="btn btn-xs btn-primary edit-tindaklanjut" id="'.$internal_tlhp_rekomendasi_id.':'.$row_tindaklanjut->id.'" title="Ubah Status Tindak Lanjut"><i class="fa fa-pencil"></i></button>';
									}
									else
									{
										echo "<span style='display:block;'>-</span>";
									}
								}
							}
							else
							{
								if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6 || $this->session->userdata('role_id') == 8 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 2 || $this->session->userdata('role_id') == 23 || $this->session->userdata('role_id') == 24)
								{
									echo '<button type="button" class="btn btn-xs btn-primary tetapkan-tindaklanjut mr-1" id="'.$row_tindaklanjut->id.'" title="Ubah Status Tindak Lanjut"><i class="fa fa-pencil"></i></button>';
									echo '<button type="button" class="btn btn-xs btn-warning edit-tindaklanjut" id="'.$internal_tlhp_rekomendasi_id.':'.$row_tindaklanjut->id.'" title="Ubah Tindak Lanjut"><i class="fa fa-edit"></i></button>';
								}
								echo "<span class='fs12 fcgrey' style='display:block;'><i class='fa fa-info-circle'></i> <i>Menunggu Pembuatan BA</i></span>";
							}
						}
						else
						{
							echo "<span style='display:block;'>-</span>";
						}
						?>
					</td>
				</tr>
				<tr>
					<td colspan="6" class="hiddenRow">
						<div class="accordian-body <?=$tabActive?>" id="tr-tl-target-<?= $row_tindaklanjut->id ?>" data-parent="#datatable-tindaklanjut" style="padding: 10px;background: white;">
							<div class="row">
								<?php
								if ($this->auth->user_id() == 1 && $tim_pemantau)
								{
									?>
									<div class="col-sm-12 mb-2">
										<div class="card m-0 noshadow border-dash">
											<div class="card-body">
												<div class="row">
													<div class="col-sm-12">
														<center>
															<h4 class="fw800 fs14 py-2" style="background:beige;border:1px solid #ccc;">Review Proses Penetapan Status Tindak Lanjut</h4>
														</center>
													</div>
													<div class="col-sm-7">
														<table class="table table-sm table-bordered">
															<tr style="background: beige;" class="fw800">
																<td align="center" colspan="5">Reviewer Anggota Tim <?php if (!$penetapan_kt && $akses_at || !$penetapan_kt && $this->auth->user_id() == 582) { ?> <button type="button" class="btn btn-xs btn-secondary float-right tetapkan-status" id="<?=$row_tindaklanjut->id?>:4:<?=$penetapan_at->id?>" title="Tetapkan Status Rekomendasi"><i class="fa fa-pencil"></i></button> <?php } ?></td>
															</tr>
															<?php
															if ($penetapan_at)
															{
																?>
																<tr>
																	<td align="center" width="20%">Sesuai</td>
																	<td align="center" width="20%">Belum Sesuai</td>
																	<td align="center" width="20%">Belum TL</td>
																	<td align="center" width="20%">Tidak Dapat TL</td>
																	<td align="center" width="20%">Status</td>
																</tr>
																<tr>
																	<td align="right"><?=rupiah($penetapan_at->sesuai)?></td>
																	<td align="right"><?=rupiah($penetapan_at->belum_sesuai)?></td>
																	<td align="right"><?=rupiah($penetapan_at->belum_tl)?></td>
																	<td align="right"><?=rupiah($penetapan_at->tidak_dapat_tl)?></td>
																	<td align="center" style="background: <?=getStatus($penetapan_at->status)['background']?>;color: <?=getStatus($penetapan_at->status)['color']?>;"><?=getStatus($penetapan_at->status)['status']?></td>
																</tr>
																<?php
																if (trim($penetapan_at->catatan) != '')
																{
																	?>
																	<tr>
																		<td colspan="5"><b>Catatan : </b><?=$penetapan_at->catatan?></td>
																	</tr>
																	<?php
																}
																?>
																<?php
															}
															else
															{
																?>
																<tr>
																	<td align="center" colspan="5" class="fcorange"><i class="fa fa-info-circle mr-1"></i>Belum ada penetapan status</td>
																</tr>
																<?php
															}
															?>
														</table>

														<table class="table table-sm table-bordered">
															<tr style="background: beige;" class="fw800">
																<td align="center" colspan="5">Reviewer Ketua Tim <?php if (!$penetapan_pt && $akses_kt || !$penetapan_pt && $this->auth->user_id() == 582) { ?> <button type="button" class="btn btn-xs btn-secondary float-right tetapkan-status" id="<?=$row_tindaklanjut->id?>:1:<?=$penetapan_kt->id?>" title="Tetapkan Status Rekomendasi"><i class="fa fa-pencil"></i></button> <?php } ?></td>
															</tr>
															<?php
															if ($penetapan_kt)
															{
																?>
																<tr>
																	<td align="center" width="20%">Sesuai</td>
																	<td align="center" width="20%">Belum Sesuai</td>
																	<td align="center" width="20%">Belum TL</td>
																	<td align="center" width="20%">Tidak Dapat TL</td>
																	<td align="center" width="20%">Status</td>
																</tr>
																<tr>
																	<td align="right"><?=rupiah($penetapan_kt->sesuai)?></td>
																	<td align="right"><?=rupiah($penetapan_kt->belum_sesuai)?></td>
																	<td align="right"><?=rupiah($penetapan_kt->belum_tl)?></td>
																	<td align="right"><?=rupiah($penetapan_kt->tidak_dapat_tl)?></td>
																	<td align="center" style="background: <?=getStatus($penetapan_kt->status)['background']?>;color: <?=getStatus($penetapan_kt->status)['color']?>;"><?=getStatus($penetapan_kt->status)['status']?></td>
																</tr>
																<?php
																if (trim($penetapan_kt->catatan) != '')
																{
																	?>
																	<tr>
																		<td colspan="5"><b>Catatan : </b><?=$penetapan_kt->catatan?></td>
																	</tr>
																	<?php
																}
																?>
																<?php
															}
															else
															{
																?>
																<tr>
																	<td align="center" colspan="5" class="fcorange"><i class="fa fa-info-circle mr-1"></i>Belum ada penetapan status</td>
																</tr>
																<?php
															}
															?>
														</table>

														<table class="table table-sm table-bordered mb-0">
															<tr style="background: beige;" class="fw800">
																<td align="center" colspan="5">Reviewer Pengendali Teknis/Mutu <?php if ($akses_pt || $this->auth->user_id() == 582) { ?> <button type="button" class="btn btn-xs btn-secondary float-right tetapkan-status" id="<?=$row_tindaklanjut->id?>:3:<?=$penetapan_ptt->id?>" title="Tetapkan Status Rekomendasi"><i class="fa fa-pencil"></i></button> <?php } ?></td>
															</tr>
															<?php
															if ($penetapan_pt)
															{
																?>
																<tr>
																	<td align="center" width="20%">Sesuai</td>
																	<td align="center" width="20%">Belum Sesuai</td>
																	<td align="center" width="20%">Belum TL</td>
																	<td align="center" width="20%">Tidak Dapat TL</td>
																	<td align="center" width="20%">Status</td>
																</tr>
																<tr>
																	<td align="right"><?=rupiah($penetapan_pt->sesuai)?></td>
																	<td align="right"><?=rupiah($penetapan_pt->belum_sesuai)?></td>
																	<td align="right"><?=rupiah($penetapan_pt->belum_tl)?></td>
																	<td align="right"><?=rupiah($penetapan_pt->tidak_dapat_tl)?></td>
																	<td align="center" style="background: <?=getStatus($penetapan_pt->status)['background']?>;color: <?=getStatus($penetapan_pt->status)['color']?>;"><?=getStatus($penetapan_pt->status)['status']?></td>
																</tr>
																<?php
																if (trim($penetapan_pt->catatan) != '')
																{
																	?>
																	<tr>
																		<td colspan="5"><?=$penetapan_pt->catatan?></td>
																	</tr>
																	<?php
																}
																?>
																<?php
															}
															else
															{
																?>
																<tr>
																	<td align="center" colspan="5" class="fcorange"><i class="fa fa-info-circle mr-1"></i>Belum ada penetapan status</td>
																</tr>
																<?php
															}
															?>
														</table>
													</div>
													<div class="col-sm-5">
														<table class="table table-sm table-bordered fs14 mb-0">
															<tr style="background: beige;">
																<td align="center" class="fw800" colspan="3">Informasi Penugasan</td>
															</tr>
															<tr>
																<td width="25%">Nomor ST</td>
																<td width="1%">:</td>
																<td><?=$tim_pemantau[0]->nomor_st?></td>
															</tr>
															<tr>
																<td>Tanggal</td>
																<td width="1%">:</td>
																<td>
																	<?php
																	if ($tim_pemantau[0]->start_date == $tim_pemantau[0]->end_date)
																	{
																		echo tanggal($tim_pemantau[0]->start_date);
																	}
																	else
																	{
																		echo tanggal($tim_pemantau[0]->start_date).' s.d. '.tanggal($tim_pemantau[0]->end_date);
																	}
																	?>
																</td>
															</tr>
															<tr>
																<td>Judul</td>
																<td width="1%">:</td>
																<td><?=$tim_pemantau[0]->judul?></td>
															</tr>
															<tr style="background: beige;">
																<td align="center" class="fw800" colspan="3">Tim Pemantau</td>
															</tr>
															<?php
															foreach ($tim_pemantau as $row_tim)
															{
																?>
																<tr>
																	<td colspan="3" class="py-0"><img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1"> <?=$row_tim->eksternal_nama?> : <b class="fcgreen"><?=$row_tim->posisi?></b></td>
																</tr>
																<?php
															}
															?>
														</table>

														<table class="table table-sm table-bordered fs14 mb-0">
															<tr style="background: beige;">
																<td align="center" class="fw800">Histori Reviewer</td>
															</tr>
															<tr>
																<td>
																	<div class="container p-0" style="max-height: 350px;overflow: auto;">
																		<?php
																		if ($histori_review) {
																			?>
																			<div class="timeline">
																				<?php
																				foreach ($histori_review as $row_histori_review) {
																					?>
																					<div class="entry">
																						<div class="title">
																							<h3 style="color: orange;"><i class="fa fa-clock mr-1"></i><?= tanggal($row_histori_review->created_on) ?></h3>
																							<p style="color: green;"><i class="ion-android-people mr-1"></i><?= $row_histori_review->created_nama ?></p>
																						</div>
																						<div class="body">
																							<p><i><?= $row_histori_review->message ?></i></p>
																						</div>
																					</div>
																					<?php
																				}
																				?>
																			</div>
																			<?php
																		} else {
																			?>
																			<center>
																				<h6 class="fw800 fcwhite fs14 mb-0" style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;border-radius: 5px;"><i class="fa fa-info-circle"></i> Histori reviewer belum tersedia</h6>
																			</center>
																			<?php
																		}
																		?>
																	</div>
																</td>
															</tr>
														</table>
													</div>
												</div>
											</div>
										</div>
									</div>
									<?php
								}
								?>
								<div class="col-sm-7">
									<div class="row">
										<div class="col-sm-12">
											<div class="card m-0 noshadow border-dash">
												<div class="card-body">
													<b>Uraian Tindak Lanjut :</b>
													<br>
													<?php
													if (trim($row_tindaklanjut->deskripsi) != '')
													{
														echo $row_tindaklanjut->deskripsi;
													}
													else
													{
														echo $row_tindaklanjut->deskripsi_usulan;
													}
													?>
													<?php
													if (trim($row_tindaklanjut->rencana_aksi) != '') {
														?>
														<br>
														<b>Uraian Rencana Aksi :</b>
														<br>
														<?= $row_tindaklanjut->rencana_aksi ?>
														<?php
													}
													?>
													<br>
													<b>Nilai Tindak Lanjut :</b>
													<br>
													<b><i style="color: green;"><?= $row_tindaklanjut->currency ?></i> <?= rupiah($row_tindaklanjut->nilai) ?></b>
													<br>
													<br>
													<?php
													if ($row_tindaklanjut->status > 3)
													{
														if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 2 || $this->session->userdata('role_id') == 23 || $this->session->userdata('role_id') == 24)
														{
															?>
															<span style="border-radius: 20px;font-size: 9pt;" title="Mapping Berita Acara" id="<?=$row_tindaklanjut->id?>" class="mapping-ba px-2 py-1 mb-3 badge badge-secondary cpointer"><i class="fa fa-pencil"></i></span>
															<?php
														}
														?>
														<?php
														if ($row_tindaklanjut->metode == 1)
														{
															?>
															<span style="border-radius: 20px;font-size: 9pt;min-width: 50px;" title="<?=$ba_tl_title?>" id="<?=$row_tindaklanjut->lampiran_ba?>" class="open-lampiran-ba cpointer px-2 py-1 mb-3 badge badge-<?= $ba_tl_color ?>"><?= $ba_tl ?></span>
															<?php
														}
														else
														{
															?>
															<span style="border-radius: 20px;font-size: 9pt;min-width: 50px;" title="<?=$ba_tl_title?>" id="<?=$row_tindaklanjut->internal_tlhp_ba_id?>" class="<?=$ba_tl_class?> px-2 py-1 mb-3 badge badge-<?= $ba_tl_color ?>"><?= $ba_tl ?></span>
															<?php
														}
													}
													?>
													<span style="border-radius: 20px;font-size: 9pt;min-width: 50px;" class="px-2 py-1 mb-3 badge badge-<?=getStatusTL($row_tindaklanjut->status, $row_tindaklanjut->internal_tlhp_ba_status)['status_tl_color']?>"><?=getStatusTL($row_tindaklanjut->status, $row_tindaklanjut->internal_tlhp_ba_status)['status_tl']?></span>
													<?php
													if ($rekomendasi->kode_kelompok == 1) {
														?>
														<br>
														<br>
														<table class="table table-sm table-bordered fs14 mb-0" width="100%">
															<tr style="background-color: beige;">
																<td colspan="6" class="ffSystemUi fw600"><i class="fa fa-angle-double-right mr-2"></i><?=$rekomendasi->kelompok_nama?></td>
															</tr>
															<tr>
																<td align="center" class="tvalign" width="1%">No</td>
																<td align="center" class="tvalign" width="20%">No Bukti (Kode Billing/NTPN)</td>
																<td align="center" class="tvalign" width="15%">Tanggal Bukti Setor</td>
																<td align="center" class="tvalign" width="15%">Nilai Bukti Setor</td>
																<td align="center" class="tvalign" width="1%">Bukti Dukung</td>
																<td align="center" class="tvalign" width="1%">Aksi</td>
															</tr>
															<?php
															$detail_penyetoran = $this->audit_internal_tlhp_model->get_tindaklanjut_penyetoran($row_tindaklanjut->id);
															if ($detail_penyetoran) {
																$no_penyetoran    = 1;
																$total_penyetoran = 0;
																foreach ($detail_penyetoran as $row_penyetoran) {
																	$penyetoran_lampiran = $this->audit_internal_tlhp_model->get_tindaklanjut_penyetoran_lampiran($row_penyetoran->bukti_dukung);
																	$total_penyetoran += $row_penyetoran->nilai_setoran;
																	?>
																	<tr>
																		<td align="center" width="1%"><?=$no_penyetoran++?>.</td>
																		<td><?=$row_penyetoran->bukti_nomor?></td>
																		<td><?=tanggal2($row_penyetoran->bukti_tanggal)?></td>
																		<td align="right"><?=rupiah2($row_penyetoran->nilai_setoran)?></td>
																		<td align="center">
																			<?php
																			if ($penyetoran_lampiran) {
																				?>
																				<a class="cpointer" href="<?= base_url() . 'uploads/lampiran/tlhp/internal/' . $penyetoran_lampiran->file_pendukung ?>" target="_blank"><i class="fa fa-file-pdf-o" style="color: red;"></i></a>
																				<?php
																			} else {
																				echo '-';
																			}
																			?>
																		</td>
																		<td align="center">
																			<?php
																			if ($row_tindaklanjut->status == '0' || $row_tindaklanjut->status == '3') {
																				?>
																				<button type="button" class="btn btn-xs btn-default mapping-penyetoran" id="<?=$row_tindaklanjut->id?>-<?=$row_penyetoran->id?>" title="Mapping Bukti Penyetoran"><i class="fa fa-upload"></i></button>
																				<?php
																			} else {
																				echo '-';
																			}
																			?>
																		</td>
																	</tr>
																	<?php
																}
																?>
																<tr>
																	<td align="center" colspan="3">Total Penyetoran</td>
																	<td align="right"><?=rupiah2($total_penyetoran)?></td>
																	<td align="center" colspan="2">&nbsp;</td>
																</tr>
																<?php
															} else {
																?>
																<tr>
																	<td colspan="6" class="ffSystemUi fw200" align="center"><i class="fa fa-info-circle mr-2"></i>Belum ada data penyetoran</td>
																</tr>
																<?php
															}
															?>
														</table>
														<?php
													}											
													?>
													<?php
													if ($rekomendasi->nilai > 0 && $row_tindaklanjut->status > 3)
													{
														?>
														<br>
														<table class="table table-sm table-bordered mb-0">
															<tr style="background: beige;">
																<td align="center" class="fw800" colspan="4">Telah Ditetapkan Nilai <?php if ($row_tindaklanjut->internal_tlhp_ba_status == 1) { echo "Final"; } else { echo "Sementara"; }?> :</td>
															</tr>
															<tr>
																<td align="center" class="fw800" width="25%">Sesuai</td>
																<td align="center" class="fw800" width="25%">Belum Sesuai</td>
																<td align="center" class="fw800" width="25%">Belum Ditindaklanjuti</td>
																<td align="center" class="fw800" width="25%">Tidak Dapat Ditindaklanjuti</td>
															</tr>
															<tr>
																<td align="right"><?=rupiah($row_tindaklanjut->sesuai)?></td>
																<td align="right"><?=rupiah($row_tindaklanjut->belum_sesuai)?></td>
																<td align="right"><?=rupiah($row_tindaklanjut->belum_tl)?></td>
																<td align="right"><?=rupiah($row_tindaklanjut->tidak_dapat_tl)?></td>
															</tr>
														</table>
														<?php
													}
													?>
													<?php
													if ($row_tindaklanjut->status == 2 || $row_tindaklanjut->status == 3 || $row_tindaklanjut->status == 4 || $row_tindaklanjut->status == 5) {
														?>
														<div class="p-3 rounded" style="border: 1px dashed #b1b1b1;">
															<b><i class="fa fa-sticky-note-o"></i> Lampiran ITJEN :</b>
															<br>
															<?php
															if ($lampiran_apip) {
																foreach ($lampiran_apip as $row_lampiran_apip) {
																	?>
																	<i class="fa fa-paperclip"></i> <a href="<?= base_url() . 'uploads/lampiran/tlhp/internal/' . $row_lampiran_apip->file_pendukung ?>" target="_blank" title="<?= $row_lampiran_apip->file_pendukung ?>"><?= $row_lampiran_apip->file_pendukung ?></a><?php if ($row_lampiran_apip->keterangan != '') { ?> <i class="text-muted">(<?= $row_lampiran_apip->keterangan ?>)</i><?php } ?><?php if ($akses_manage_tl) { ?><a href="javascript:void(0)" class="btn bg-gradient-default btn-xs fs12 delete-lampiran-apip" id="<?= $internal_tlhp_rekomendasi_id ?>:<?= $row_tindaklanjut->id ?>:<?= $row_lampiran_apip->id ?>" class="btn bg-gradient-default btn-xs fs12" title="Hapus Lampiran"><i class="fa fa-trash text-danger"></i></a><?php } ?>
																	<br>
																	<?php
																}
															} else {
																echo "<b class='alert text-danger d-block mb-0 p-2 mt-1 fs14' style='background:#fff4f4;'><i class='fa fa-info-circle mr-1'></i>Tidak ada lampiran</b>";
															}
															?>
															<?php
															if ($akses_manage_tl) {
																?>
																<button type="button" class="btn btn-default btn-sm mt-2 manage-lampiran-verifikator" id="<?= $internal_tlhp_rekomendasi_id ?>:<?= $row_tindaklanjut->id ?>">Tambah Lampiran</button>
																<?php
															}
															?>
														</div>
														<?php
													}
													?>
													<?php
													if (trim($row_tindaklanjut->catatan_apip) != '')
													{
														?>
														<br>
														<div class="alert alert-info fcblack alert-dismissible" style="background: #b4ffd7;margin: 0;">
															<b><i class="fa fa-sticky-note-o"></i> Catatan APIP :</b>
															<br>
															<?= $row_tindaklanjut->catatan_apip ?>
														</div>
														<?php
													}
													?>
												</div>
											</div>
										</div>
										<div class="col-sm-12">
											<?php
											if ($akses_manage_tl == true)
											{
												if ($row_tindaklanjut->status == 0 || $row_tindaklanjut->status == 3 || $this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 4 || $this->session->userdata('role_id') == 6 || $this->session->userdata('role_id') == 22 || $this->session->userdata('role_id') == 2 || $this->session->userdata('role_id') == 23 || $this->session->userdata('role_id') == 24){
													?>
													<button type="button" id="button-lampiran-<?= $row_tindaklanjut->id ?>" class="btn btn-success btn-sm btn-block mt-2 add-lampiran">Klik disini untuk menambahkan lampiran <i class="fa fa-upload"></i></button>
													<?php
												}
											}
											?>
											<div class="dnone" id="space-lampiran-<?=$row_tindaklanjut->id?>">
												<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-manage-lampiran-'.$row_tindaklanjut->id.'"'); ?>
												<div class="row">
													<div class="col-lg-12">
														<div class="form-group row mb-0">
															<label class="col-sm-12 col-form-label">Lampiran Bukti</label>
															<div class="col-sm-12">
																<div class="file-loading">
																	<input name="lampiran_bukti[]" data-show-upload="false" class="file" type="file" multiple data-min-file-count="0" data-theme="fas" accept=".doc, .docx, .xls, .xlsx, .ppt, .pptx, application/pdf, image/*">
																</div>
															</div>
														</div>
													</div>
													<div class="col-lg-12">
														<div class="form-group row mt-0 mb-2">
															<label class="col-sm-12 col-form-label">Keterangan Lampiran</label>
															<div class="col-sm-12">
																<textarea type="text" class="form-control form-control-sm" name="keterangan_lampiran" id="keterangan_lampiran" placeholder="Keterangan Lampiran"></textarea>
															</div>
														</div>
													</div>
													<div class="col-lg-12" style="text-align-last: center;">
														<input type="hidden" name="internal_tlhp_tindaklanjut_id" value="<?=$row_tindaklanjut->id?>">
														<button type="button" class="btn btn-success btn-sm btn-block submit-lampiran" id="submit-lampiran-<?=$row_tindaklanjut->id?>" name="submit" value="submit"><img id="loading-lampiran-form-<?=$row_tindaklanjut->id?>" class="dnone" src="<?php echo base_url(); ?>loading.gif"> Unggah Lampiran <i class="fa fa-upload"></i></button>
													</div>
												</div>
												<?php echo form_close() ?>
											</div>
										</div>
									</div>
								</div>
								<div class="col-sm-5">
									<div class="card card-primary card-outline card-outline-tabs noshadow border-dash mb-0">
										<div class="card-header p-0 border-bottom-0">
											<ul class="nav nav-tabs" id="widget-tab" role="tablist">
												<li class="nav-item">
													<a class="nav-link" id="histori-<?= $row_tindaklanjut->id ?>-tab" data-toggle="pill" href="#histori-<?= $row_tindaklanjut->id ?>" role="tab" aria-controls="histori-<?= $row_tindaklanjut->id ?>" aria-selected="true"><i class="fas fa-tasks mr-1" style="color: green;"></i> Histori Pengajuan TL</a>
												</li>
												<li class="nav-item">
													<a class="nav-link active" id="komentar-<?= $row_tindaklanjut->id ?>-tab" data-toggle="pill" href="#komentar-<?= $row_tindaklanjut->id ?>" role="tab" aria-controls="komentar-<?= $row_tindaklanjut->id ?>" aria-selected="false"><i class="fa fa-commenting-o mr-1" style="color: green;"></i> Komentar TL <span class="badge badge-warning ml-1 fs12"><?=COUNT($komentar_detail_result)?></span></a>
												</li>
											</ul>
										</div>
										<div class="card-body p-0">
											<div class="tab-content" id="widget-tabContent">
												<div class="tab-pane fade" id="histori-<?= $row_tindaklanjut->id ?>" role="tabpanel" aria-labelledby="histori-<?= $row_tindaklanjut->id ?>-tab">
													<div class="container p-3" style="max-height: 350px;overflow: auto;">
														<?php
														if ($histori) {
															?>
															<div class="timeline">
																<?php
																foreach ($histori as $row_histori) {
																	?>
																	<div class="entry">
																		<div class="title">
																			<h3 style="color: orange;"><i class="fa fa-clock mr-1"></i><?= tanggal($row_histori->created_on) ?></h3>
																			<p style="color: green;"><i class="ion-android-people mr-1"></i><?= $row_histori->created_nama ?></p>
																		</div>
																		<div class="body">
																			<p><i><?= $row_histori->message ?></i></p>
																		</div>
																	</div>
																	<?php
																}
																?>
															</div>
															<?php
														} else {
															?>
															<center>
																<h6 class="fw800 fcwhite fs14" style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;border-radius: 5px;"><i class="fa fa-info-circle"></i> Histori belum tersedia</h6>
															</center>
															<?php
														}
														?>
													</div>
												</div>
												<div class="tab-pane fade show active" id="komentar-<?= $row_tindaklanjut->id ?>" role="tabpanel" aria-labelledby="komentar-<?= $row_tindaklanjut->id ?>-tab">
													<div class="row">
														<div class="col-lg-12 col-md-12 col-sm-12">
															<div class="form-group row mb-0">
																<div class="col-lg-12 col-sm-12">
																	<div class="direct-chat-messages direct-chat-primary" id="space-komentar-detail-<?= $row_tindaklanjut->id ?>" style="max-height: 350px;height: auto;">

																	</div>
																</div>
															</div>
															<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form_komentar_tl_'.$row_tindaklanjut->id.'" '); ?>
															<hr class="hr-dash my-0">
															<div class="form-group row py-2 m-0">
																<div class="col-sm-12">
																	<input type="hidden" name="internal_tlhp_rekomendasi_id" value="<?= $internal_tlhp_rekomendasi_id ?>">
																	<input type="hidden" name="internal_tlhp_tindaklanjut_id" value="<?= $row_tindaklanjut->id ?>">
																	<div class="input-group">
																		<textarea type="text" class="form-control form-control-sm" rows="3" id="komentar-tl-<?= $row_tindaklanjut->id ?>" name="komentar" placeholder="Komentar" rows="2"></textarea>
																		<span class="input-group-append">
																			<button type="button" class="btn btn-default btn-sm btn-block save-komentar-tl" id="<?= $row_tindaklanjut->id ?>" title="Kirim Komentar"><img class="dnone" id="komentar-tl-loading-<?= $row_tindaklanjut->id ?>" src="<?php echo base_url(); ?>loading.gif"> Kirim</button>
																		</span>
																	</div>
																</div>
															</div>
															<?php echo form_close() ?>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</td>
					<td class="dnone"></td>
					<td class="dnone"></td>
					<td class="dnone"></td>
					<td class="dnone"></td>
					<td class="dnone"></td>
				</tr>
				<script>
					$(document).ready(function() {
						get_komentar_detail('<?= $row_tindaklanjut->id ?>');
					});
				</script>
				<?php
			}
		}
		else
		{
			?>
			<tr>
				<td colspan="6" align="center" class="fcgrey"><i>Tindak lanjut belum tersedia, silahkan tambahkan <a class="cpointer fw800 add-tindaklanjut" id="<?=$internal_tlhp_rekomendasi_id?>" style="color:red;">klik disini</a></i></td>
			</tr>
			<?php
		}
		?>
	</tbody>
	<tfoot>
		<tr class="fw800" style="background: aliceblue;">
			<td align="center" colspan="2">Total</td>
			<td align="right"><?=rupiah($tnilai_satker)?></td>
			<td align="right"><?=rupiah($tnilai_apip)?></td>
			<td colspan="2">&nbsp;</td>
		</tr>
	</tfoot>
</table>

<script type="text/javascript">
	function get_komentar_detail(internal_tlhp_tindaklanjut_id)
	{
		$.ajax({
			url: '<?php echo site_url(); ?>tlhp/internal/lhp_detail_tindaklanjut_komentar/'+btoa(internal_tlhp_tindaklanjut_id),
			dataType: 'html',
			success: function(data) {
				$('#space-komentar-detail-'+internal_tlhp_tindaklanjut_id).html(data);
			}
		});
	}

	function save_status_tindaklanjut(internal_tlhp_tindaklanjut_id, internal_tlhp_tindaklanjut_status)
	{
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$.ajax({
			url: '<?php echo site_url(); ?>tlhp/internal/save_lhp_tindaklanjut_status/'+btoa(internal_tlhp_tindaklanjut_id)+'/'+btoa(internal_tlhp_tindaklanjut_status),
			dataType: 'json',
			beforeSend: function() {
				$("#loading-tindaklanjut-form").show();
			},
			success: function (dt) {
				if (dt.penyetoran == true) {
					loadModalReminderPenyetoran('<?=$internal_tlhp_rekomendasi_id?>', dt.id);
				}

				$("#loading-tindaklanjut-form").hide();
				Toast.fire({
					icon: dt.status,
					title: dt.msg
				});
				if(loadTindaklanjutList('<?=$internal_tlhp_rekomendasi_id?>')) {
					if (dt.id != null)
					{
						setTimeout(function(){
							$("#tr-tl-"+dt.id).attr("aria-expanded","true");
							$("#tr-tl-target-"+dt.id).addClass("collapse show");
							$('html, body').animate({
								scrollTop: $("#datatable-tindaklanjut").offset().top
							}, 500);
						}, 1500);
					}
				}
			}
		});
	}

	function tetapkan_status_berjenjang(pengawasan_posisi_id, internal_tlhp_rekomendasi_id, internal_tlhp_tindaklanjut_id, internal_tlhp_tindaklanjut_detail_id)
	{
		$.ajax({
			url: '<?php echo site_url(); ?>tlhp/internal/lhp_manage_tindaklanjut_detail_penetapan/'+btoa(pengawasan_posisi_id)+'/'+btoa(internal_tlhp_rekomendasi_id)+'/'+btoa(internal_tlhp_tindaklanjut_id)+'/'+btoa(internal_tlhp_tindaklanjut_detail_id),
			dataType: 'html',
			beforeSend: function() {
				$.blockUI({ css: {
					border: 'none',
					backgroundColor: '#000',
					'-webkit-border-radius': '10px',
					'-moz-border-radius': '10px',
					opacity: .5,
					color: '#fff'
				} });
			},
			success: function (data) {
				$.unblockUI();
				$('#activator').html(data);
			}
		});
	}

	function loadModalReminderPenyetoran(internal_tlhp_rekomendasi_id, internal_tlhp_tindaklanjut_id) {
		$.ajax({
			url: '<?php echo site_url(); ?>tlhp/internal/lhp_reminder_tindaklanjut_penyetoran/'+btoa(internal_tlhp_rekomendasi_id)+'/'+btoa(internal_tlhp_tindaklanjut_id),
			dataType: 'html',
			beforeSend: function() {
				$.blockUI({ css: {
					border: 'none',
					backgroundColor: '#000',
					'-webkit-border-radius': '10px',
					'-moz-border-radius': '10px',
					opacity: .5,
					color: '#fff'
				} });
			},
			success: function (data) {
				$.unblockUI();
				$('#activator').html(data);
			}
		});
	}

	$(".file").fileinput({
		showPreview: false,
		previewFileType: "image",
		browseClass: "btn btn-default",
		browseLabel: "Browse...",
	});

	$(document).ready(function() {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.mapping-ba').bind('click', function(e) {
			e.preventDefault();
			var internal_tlhp_tindaklanjut_id = $(this).attr("id");
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/internal/lhp_ba_mapping/<?=base64_encode($internal_tlhp_rekomendasi_id)?>/'+btoa(internal_tlhp_tindaklanjut_id),
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({ css: {
						border: 'none',
						backgroundColor: '#000',
						'-webkit-border-radius': '10px',
						'-moz-border-radius': '10px',
						opacity: .5,
						color: '#fff'
					} });
				},
				success: function (data) {
					$.unblockUI();
					$('#activator').html(data);
				}
			});
		});

		$('.mapping-penyetoran').bind('click', function(e) {
			e.preventDefault();
			var tindaklanjut_id = $(this).attr("id").split('-')[0];
			var penyetoran_id   = $(this).attr("id").split('-')[1];
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/internal/lhp_manage_tindaklanjut_penyetoran/<?=base64_encode($internal_tlhp_rekomendasi_id)?>/'+btoa(tindaklanjut_id)+'/'+btoa(penyetoran_id),
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({ css: {
						border: 'none',
						backgroundColor: '#000',
						'-webkit-border-radius': '10px',
						'-moz-border-radius': '10px',
						opacity: .5,
						color: '#fff'
					} });
				},
				success: function (data) {
					$.unblockUI();
					$('#activator').html(data);
				}
			});
		});

		$('.ajukan-tindaklanjut').bind('click', function(e) {
			e.preventDefault();
			var internal_tlhp_tindaklanjut_id     = $(this).attr("id");
			var internal_tlhp_tindaklanjut_status = 1;
			var setuju = confirm('Apakah anda yakin data tindak lanjut akan di ajukan?');
			if(setuju==true)
			{
				save_status_tindaklanjut(internal_tlhp_tindaklanjut_id, internal_tlhp_tindaklanjut_status);
			}
		});

		$('.verifikasi-tindaklanjut').bind('click', function(e) {
			e.preventDefault();
			var internal_tlhp_tindaklanjut_id     = $(this).attr("id");
			var internal_tlhp_tindaklanjut_status = 2;
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/internal/lhp_manage_tindaklanjut_verifikasi/<?=base64_encode($internal_tlhp_rekomendasi_id)?>/'+btoa(internal_tlhp_tindaklanjut_id)+'/'+btoa(internal_tlhp_tindaklanjut_status),
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({ css: {
						border: 'none',
						backgroundColor: '#000',
						'-webkit-border-radius': '10px',
						'-moz-border-radius': '10px',
						opacity: .5,
						color: '#fff'
					} });
				},
				success: function (data) {
					$.unblockUI();
					$('#activator').html(data);
				}
			});
		});

		$('.tolak-tindaklanjut').bind('click', function(e) {
			e.preventDefault();
			var internal_tlhp_tindaklanjut_id     = $(this).attr("id");
			var internal_tlhp_tindaklanjut_status = 3;
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/internal/lhp_manage_tindaklanjut_reject/<?=base64_encode($internal_tlhp_rekomendasi_id)?>/'+btoa(internal_tlhp_tindaklanjut_id)+'/'+btoa(internal_tlhp_tindaklanjut_status),
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({ css: {
						border: 'none',
						backgroundColor: '#000',
						'-webkit-border-radius': '10px',
						'-moz-border-radius': '10px',
						opacity: .5,
						color: '#fff'
					} });
				},
				success: function (data) {
					$.unblockUI();
					$('#activator').html(data);
				}
			});
		});

		$('.tetapkan-tindaklanjut').bind('click', function(e) {
			e.preventDefault();
			var internal_tlhp_tindaklanjut_id = $(this).attr("id");
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/internal/lhp_manage_tindaklanjut_penetapan/<?=base64_encode($internal_tlhp_rekomendasi_id)?>/'+btoa(internal_tlhp_tindaklanjut_id),
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({ css: {
						border: 'none',
						backgroundColor: '#000',
						'-webkit-border-radius': '10px',
						'-moz-border-radius': '10px',
						opacity: .5,
						color: '#fff'
					} });
				},
				success: function (data) {
					$.unblockUI();
					$('#activator').html(data);
				}
			});
		});

		$('.tetapkan-status').bind('click', function(e) {
			e.preventDefault();
			var internal_tlhp_rekomendasi_id  			 = '<?=$internal_tlhp_rekomendasi_id?>';
			var internal_tlhp_tindaklanjut_id 			 = $(this).attr("id").split(":")[0];
			var pengawasan_posisi_id 								 = $(this).attr("id").split(":")[1];
			var internal_tlhp_tindaklanjut_detail_id = $(this).attr("id").split(":")[2];
			tetapkan_status_berjenjang(pengawasan_posisi_id, internal_tlhp_rekomendasi_id, internal_tlhp_tindaklanjut_id, internal_tlhp_tindaklanjut_detail_id);
		});

		$('.submit-lampiran').bind('click', function(e) {
			e.preventDefault();
			var id = $(this).attr("id").split("-")[2];
			var setuju = confirm('Apakah anda yakin data sudah benar?');
			if(setuju==true)
			{
				var form = $('#form-manage-lampiran-'+id)[0];
				var data = new FormData(form);
				$.ajax({
					type: "POST",
					dataType: 'json',
					enctype: 'multipart/form-data',
					url: "<?php echo site_url('/tlhp/internal/save_lhp_tindaklanjut_lampiran/') ?>",
					data: data,
					processData: false,
					contentType: false,
					cache: false,
					beforeSend: function() {
						document.getElementById("submit-lampiran-"+id).disabled = true;
						$("#loading-lampiran-form-"+id).show();
					},
					success: function (dt) {
						document.getElementById("submit-lampiran-"+id).disabled = false;
						$("#loading-lampiran-form-"+id).hide();
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
						if(loadTindaklanjutList('<?=$internal_tlhp_rekomendasi_id?>')) {
							if (dt.id != null)
							{
								setTimeout(function(){
									$("#tr-tl-"+dt.id).attr("aria-expanded","true");
									$("#tr-tl-target-"+dt.id).addClass("collapse show");
									$('html, body').animate({
										scrollTop: $("#datatable-tindaklanjut").offset().top
									}, 500);
								}, 1500);
							}
						}
					}
				});
			}
		});

		$('.save-komentar-tl').bind('click', function(e) {
			e.preventDefault();
			var id = $(this).attr('id');
			$.ajax({
				type: 'post',
				url: '<?php echo site_url('/tlhp/internal/save_lhp_tindaklanjut_komentar/') ?>',
				data: $('#form_komentar_tl_'+id).serialize(),
				dataType: 'json',
				beforeSend: function() {
					$('#komentar-tl-loading-'+id).show();
				},
				success: function(dt) {
					setTimeout(function() {
						$('#komentar-tl-loading-'+id).hide();
						$('#komentar-tl-'+id).focus();
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
						if (dt.status == 'success') {
							get_komentar_detail(id);
							$('#komentar-tl-'+id).val('');
						}
					}, 500);
				}
			});
		});

	});
</script>

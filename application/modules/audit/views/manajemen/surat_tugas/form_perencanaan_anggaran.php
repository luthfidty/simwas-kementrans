<div class="row">
	<div class="col-sm-12">
		<h6 class="fw800">
			<span><i class="fa fa-angle-double-right"></i> Formulir Mapping Perencanaan Anggaran</span>
		</h6>
	</div>
	<div class="col-sm-12">
		<table class="table mb-0 fs14">
			<tr>
				<td>
					<div class="row">
						<div class="col-sm-12 ffRoboto">
							<table class="table table-sm table-bordered fs14" width="100%">
								<thead>
									<tr class="fw800">
										<td align="center" class="tvalign" width="15%">Negara / Provinsi / Kota</td>
										<td align="center" class="tvalign" width="6%">Biaya Transportasi</td>
										<td align="center" class="tvalign" width="6%">Uang Harian</td>
										<td align="center" class="tvalign" width="6%">Biaya Paket Meeting</td>
										<td align="center" class="tvalign" width="6%">Biaya Penginapan</td>
										<td align="center" class="tvalign" width="6%">Biaya Representasi</td>
										<td align="center" class="tvalign" width="6%">Biaya Narasumber</td>
										<td align="center" class="tvalign" width="6%">Biaya Lain-Lain</td>
										<td align="center" class="tvalign" width="6%">Total Biaya</td>
										<td align="center" class="tvalign" width="12%">Aksi</td>
									</tr>
								</thead>
								<tbody class="fw200">
									<?php
									$no 			= 1;
									$ttransportasi 	= 0;
									$tuang_harian 	= 0;
									$tpaket_meeting = 0;
									$tpenginapan 	= 0;
									$trepresentasi 	= 0;
									$tnarasumber 	= 0;
									$tlain_lain 	= 0;
									$ttotal 		= 0;
									if ($detail_lokasi) 
									{
										foreach ($detail_lokasi as $row) 
										{
											$cek_anggaran  = $this->audit_internal_surat_tugas_model->get_surat_tugas_perencanaan_anggaran($internal_id, $row->negara_id, $row->provinsi_id, $row->kabkota_id);
											$transportasi  = $this->audit_internal_surat_tugas_model->get_sum_perencanaan_anggaran($internal_id, 1, $row->negara_id, $row->provinsi_id, $row->kabkota_id);
											$uang_harian   = $this->audit_internal_surat_tugas_model->get_sum_perencanaan_anggaran($internal_id, 2, $row->negara_id, $row->provinsi_id, $row->kabkota_id);
											$paket_meeting = $this->audit_internal_surat_tugas_model->get_sum_perencanaan_anggaran($internal_id, 8, $row->negara_id, $row->provinsi_id, $row->kabkota_id);
											$penginapan    = $this->audit_internal_surat_tugas_model->get_sum_perencanaan_anggaran($internal_id, 3, $row->negara_id, $row->provinsi_id, $row->kabkota_id);
											$representasi  = $this->audit_internal_surat_tugas_model->get_sum_perencanaan_anggaran($internal_id, 4, $row->negara_id, $row->provinsi_id, $row->kabkota_id);
											$narasumber    = $this->audit_internal_surat_tugas_model->get_sum_perencanaan_anggaran($internal_id, 6, $row->negara_id, $row->provinsi_id, $row->kabkota_id);
											$lain_lain     = $this->audit_internal_surat_tugas_model->get_sum_perencanaan_anggaran($internal_id, 7, $row->negara_id, $row->provinsi_id, $row->kabkota_id);

											$total           = $transportasi->total + $uang_harian->total + $paket_meeting->total + $penginapan->total + $representasi->total + $narasumber->total + $lain_lain->total;

											$ttransportasi 	+= $transportasi->total;
											$tuang_harian 	+= $uang_harian->total;
											$tpaket_meeting += $paket_meeting->total;
											$tpenginapan 	+= $penginapan->total;
											$trepresentasi 	+= $representasi->total;
											$tnarasumber 	+= $narasumber->total;
											$tlain_lain 	+= $lain_lain->total;
											$ttotal 		+= $total;
											?>
											<tr>
												<td><i class="fa fa-map-marker mx-2 text-danger"></i> <?=$row->negara_nama?><?php if ($row->provinsi_nama != '') { echo ' - '.$row->provinsi_nama; } ?><?php if ($row->kabkota_nama != '') { echo ' - '.$row->kabkota_nama; } ?></td>
												<td align="right"><?=rupiah2($transportasi->total)?></td>
												<td align="right"><?=rupiah2($uang_harian->total)?></td>
												<td align="right"><?=rupiah2($paket_meeting->total)?></td>
												<td align="right"><?=rupiah2($penginapan->total)?></td>
												<td align="right"><?=rupiah2($representasi->total)?></td>
												<td align="right"><?=rupiah2($narasumber->total)?></td>
												<td align="right"><?=rupiah2($lain_lain->total)?></td>
												<td align="right"><?=rupiah2($total)?></td>
												<td align="center"><button type="button" class="btn btn-sm btn-default manage-perencanaan-anggaran" id="<?=$row->id?>">Manage Anggaran</button><?php if ($cek_anggaran) { ?><button type="button" class="btn btn-sm btn-danger delete-perencanaan-anggaran ml-2" id="<?=$row->id?>" title="Hapus Rencana Anggaran"><i class="fa fa-trash"></i></button><?php } ?></td>
											</tr>
											<?php
										}
									} else {
										?>
										<tr>
											<td colspan="10">
												<h6 class="ffRoboto text-center bg-empty fs14 text-danger mb-0 py-2"><br><br><br><br><i class="fa fa-warning"></i> <span style="font-family: system-ui;">Lokasi belum tersedia, Silahkan tambahkan lokasi terlebih dahulu</span><br><br><button type="button" class="btn btn-sm btn-danger kelola-st" id="<?=$internal_id?>" title="Kelola Penugasan">Kelola Penugasan</button><br><br><br><br></h6>
											</td>
										</tr>
										<?php
									}
									?>
								</tbody>
								<?php
								if (COUNT($detail_lokasi) > 1) {
									?>
									<tfoot>
										<tr>
											<td align="center">Grand Total</td>
											<td align="right"><?=rupiah($ttransportasi)?></td>
											<td align="right"><?=rupiah($tuang_harian)?></td>
											<td align="right"><?=rupiah($tpaket_meeting)?></td>
											<td align="right"><?=rupiah($tpenginapan)?></td>
											<td align="right"><?=rupiah($trepresentasi)?></td>
											<td align="right"><?=rupiah($tnarasumber)?></td>
											<td align="right"><?=rupiah($tlain_lain)?></td>
											<td align="right"><?=rupiah($ttotal)?></td>
											<td align="right"></td>
										</tr>
									</tfoot>
									<?php
								}
								?>
							</table>

							<div class="space-formulir-anggaran"></div>
						</div>
					</div>
				</td>
			</tr>
		</table>
	</div>
</div>
<script type="text/javascript">
	function loadFormManageAnggaran(internal_id, internal_lokasi_id) {
		$.ajax({
			url: '<?php echo site_url();?>audit/manajemen/surat_tugas_perencanaan_anggaran_manage/'+btoa(internal_id)+'/'+btoa(internal_lokasi_id),
			dataType: 'html',
			beforeSend: function() {
				placeholderListLampiran('space-formulir-anggaran');
			},
			success: function(dt) {
				$('.space-formulir-anggaran').html(dt);
				$('#space-btn-save-anggaran').show();
			}
		});
	}

	function deletePerencanaanAnggaran(internal_id, internal_lokasi_id) {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$.ajax({
			type: 'POST',
			url: '<?php echo site_url('/audit/manajemen/surat_tugas_perencanaan_anggaran_delete') ?>',
			data: {internal_id: internal_id, internal_lokasi_id: internal_lokasi_id},
			dataType: 'json',
			success: function (dt) {
				Toast.fire({
					icon: dt.status,
					title: dt.msg
				});

				if (dt.status == 'success') {
					loadFormPerencanaanAnggaran(internal_id);
				}
			}
		});
	}

	$(document).ready(function(){
		<?php
		if (COUNT($detail_lokasi) == 1) {
			?>
			loadFormManageAnggaran('<?=$internal_id?>', '<?=$detail_lokasi[0]->id?>');
			<?php
		}
		?>

		$('.manage-perencanaan-anggaran').on('click', function() {
			var internal_id = '<?=$internal_id?>';
			var internal_lokasi_id = $(this).attr('id');
			loadFormManageAnggaran(internal_id, internal_lokasi_id);
		});

		$('.kelola-st').on('click', function() {
			var internal_id = $(this).attr('id');
			loadFormPenugasan(internal_id);
			$('#header-detail').hide();
			$('#header-detail-sub').show();

			selectedSuratTugasButton('kelola-st');
		});

		$('.delete-perencanaan-anggaran').on('click', function(e) {
			var internal_id = '<?=$internal_id?>';
			var internal_lokasi_id = $(this).attr('id');
			var setuju = confirm('Apakah anda yakin akan menghapus rencana anggaran ini?');
			if(setuju==true) {
				deletePerencanaanAnggaran(internal_id, internal_lokasi_id);
			}
			e.preventDefault();
		});
	});
</script>
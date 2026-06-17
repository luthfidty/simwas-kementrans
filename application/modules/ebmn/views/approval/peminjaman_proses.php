<style type="text/css">
	.card-wrapper {
		max-width: 1099px;
		margin: 0 auto;
	}
</style>
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<div class="modal fade" id="detail_proses">
	<div class="modal-dialog modal-xl" style="width:fit-content;">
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
												<td class="tvalign tborder">Peminjam</td>
												<td class="tvalign tborder">NIP Peminjam</td>
												<td class="tvalign tborder">Jabatan Peminjam</td>
												<td class="tvalign tborder" align="center">Metode</td>
												<td class="tvalign tborder" align="center">Jumlah Unit</td>
											</tr>
											<tr>
												<td class="tvalign" width="25%"><img src="<?=base_url().'assets/simwas-assets/dist/img/user_blank.png'?>" class="img-circle-sm" title="<?=$result[0]->pegawai_nama?>"> <b class="ml-2 fcgreen"><?=$result[0]->pegawai_nama?></b></td>
												<td class="tvalign"><?=$result[0]->pegawai_nip?></td>
												<td class="tvalign"><?=$result[0]->pegawai_jabatan?></td>
												<td class="tvalign" align="center"><span class="badge badge-primary fs12"><?=$metode?></span></td>
												<td class="tvalign" align="center"><?=COUNT($result)?> Unit</td>
											</tr>
										</table>
									</div>
									<div class="col-sm-12">
										<table class="table table-sm table-bordered m-0">
											<tr class="fcprimary fw800" style="background: aliceblue;">
												<td class="tvalign" colspan="11" align="center">Daftar Unit Yang Dipinjam / Dipakai</td>
											</tr>
											<tr>
												<th class="tvalign">Kode</th>
												<th class="tvalign">NUP</th>
												<th class="tvalign">Nama Unit</th>
												<th class="tvalign">Merek</th>
												<th class="tvalign"><?php if ($result[0]->aset_kategori == 3) { echo 'No Polisi'; } else { echo 'Tahun Perolehan'; } ?></th>
												<th class="tvalign">Tanggal Peminjaman</th>
												<th class="tvalign">Tanggal Pengembalian</th>
												<th class="tvalign">Tanggal Pengambilan</th>
												<th class="tvalign">Approval</th>
												<th class="tvalign">Keterangan Tambahan</th>
											</tr>
											<?php
											foreach ($result as $row) 
											{
												$aset       = Modules::run('ebmn/ebmn/get_aset', $row->aset_kategori, $row->aset_id);
												$aset_image = $this->bmn_model->get_aset_image_list($row->aset_kategori, $row->aset_id);
												?>
												<tr>
													<td width="3%" class="tvalign"><?=$aset->kode_barang?></td>
													<td width="2%" class="tvalign"><?=$aset->nup?></td>
													<td width="15%" class="tvalign"><?=$aset->nama_barang?></td>
													<td width="15%" class="tvalign"><?=$aset->merk?></td>
													<td width="5%" class="tvalign" align="center"><?php if ($row->aset_kategori == 3) { echo $aset->no_polisi; } else { echo date('Y', strtotime($aset->tanggal_perolehan)); } ?></td>
													<td width="10%" class="tvalign" align="center"><?=tanggal($row->tanggal_peminjaman)?></td>
													<td width="10%" class="tvalign" align="center"><?=tanggal($row->tanggal_pengembalian)?></td>
													<td width="10%" class="tvalign" align="center">
														<input type="text" name="tanggal_pengambilan[]" class="form-control form-control-sm tanggal_pengambilan" value="<?=$row->tanggal_pengambilan?>" placeholder="Tanggal Pengambilan" readonly>
													</td>
													<td width="8%" class="tvalign" align="center">
														<?=form_dropdown('approval[]',$list_approval,set_value('approval',isset($default['approval']) ? $default['approval'] : ''),'', "id='approval' class='form-control form-control-sm' style='width: 100%;' required")?>
													</td>
													<td width="15%" class="tvalign" align="center">
														<textarea class="form-control form-control-sm" name="keterangan_tambahan3[]" placeholder="Kosongkan jika tidak ada keterangan"><?=$row->keterangan_tambahan3?></textarea>
														<input type="hidden" name="id[]" value="<?=$row->id?>">
														<input type="hidden" name="aset_id[]" value="<?=$row->aset_id?>">
														<input type="hidden" name="aset_kategori[]" value="<?=$row->aset_kategori?>">
													</td>
												</tr>
												<?php
											}
											?>
										</table>
									</div>
									<div class="col-sm-12">
										<div class="form-group row mb-0">
											<div class="col-sm-7">
												<table align="center" width="100%" style="font-size: 11pt;">
													<tr>
														<td colspan="9" style="line-height: 1;">&nbsp;</td>
													</tr>
													<tr>
														<td colspan="3" align="center" width="33%">
															Memvalidasi
														</td>
														<td colspan="3" align="center" width="33%">
															Menyetujui
														</td>
														<td colspan="3" align="center" width="33%">
															Jakarta, <?=tanggal($result[0]->tanggal_pengambilan)?>
														</td>
													</tr>
													<tr>
														<td colspan="3" align="center">
															PIC Tim Kerja,
														</td>
														<td colspan="3" align="center">
															Kepala Sub Bagian,
														</td>
														<td colspan="3" align="center">
															Pemakai,
														</td>
													</tr>
													<tr style="line-height: 50px;">
														<td colspan="3" align="center">
															<?php
															if ($result[0]->pengajuan_status == 5 || $result[0]->pengajuan_status == 7) 
															{
																?>
																<img src="<?=$result[0]->signature_memvalidasi?>" style="width: 40%;">
																<?php
															}
															else
															{
																echo '&nbsp;';
															}
															?>
														</td>
														<td colspan="3" align="center">&nbsp;</td>
														<td colspan="3" align="center">
															<?php
															if ($result[0]->pengajuan_status == 1 || $result[0]->pengajuan_status == 2 || $result[0]->pengajuan_status == 4 || $result[0]->pengajuan_status == 5 || $result[0]->pengajuan_status == 7) 
															{
																?>
																<img src="<?=$result[0]->signature_pemakai?>" style="width: 40%;">
																<?php
															}
															else
															{
																echo '&nbsp;';
															}
															?>
														</td>
													</tr>
													<tr>
														<td colspan="3" align="center">
															<?=$result[0]->nama_memvalidasi?>
														</td>
														<td colspan="3" align="center">
															<?=$result[0]->nama_menyetujui?>
														</td>
														<td colspan="3" align="center">
															<?=$result[0]->pegawai_nama?>,
														</td>
													</tr>
												</table>
											</div>
											<div class="col-sm-5">
												<div class="my-2 ml-0 p-2" style="border: 1px dashed blue;">
													<label>Nomor Surat Peminjaman : </label>
													<input type="text" size="25" name="nomor" class="form-control form-control-sm" value="<?=$result[0]->nomor?>" placeholder="Masukan Nomor Surat" readonly>
													<?php
													if ($data_penugasan) {
														?>
														<label class="mt-2">Ref Surat Tugas : </label>
														<input type="text" id="nomor_st" class="form-control form-control-sm" value="<?=$data_penugasan->nomor_st?>" placeholder="Nomor Surat Tugas" readonly/>
														<div class="row">
															<label class="col-sm-12 col-form-label pt-0 fw800 mt-2">Judul Kegiatan :</label>
															<div class="col-sm-12">
																<textarea type="text" rows="3" class="form-control form-control-sm" placeholder="Judul Kegiatan" readonly><?=$data_penugasan->judul?></textarea>
															</div>
															<label class="col-sm-12 col-form-label pt-0 fw800 mt-2">Tanggal Kegiatan :</label>
															<div class="col-sm-6">
																<input type="text" class="form-control form-control-sm" value="<?=tanggal2($data_penugasan->start_date)?>" placeholder="Tanggal Keberangkatan" readonly/>
															</div>
															<div class="col-sm-6">
																<input type="text" class="form-control form-control-sm" value="<?=tanggal2($data_penugasan->end_date)?>" placeholder="Tanggal Kepulangan" readonly/>
															</div>
														</div>
														<?php
													}
													?>
													<label class="mt-2">Untuk Keperluan : </label>
													<textarea name="keterangan" class="form-control form-control-sm" readonly><?php if ($result[0]->keterangan == '') {echo "Tidak ada keterangan"; } else { echo $result[0]->keterangan; }?></textarea>
												</div>
											</div>
											<div class="col-sm-12">
												<button onclick="return confirm('Apakah anda yakin data sudah benar-benar sesuai?');" class="btn btn-secondary btn-sm float-right mb-2 fw800" type="submit" value="submit" name="submit" style="border-color: #f96d01;background: #f96d01;color: white;width: 20%;">Submit</button>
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
		$('#detail_proses').modal('show');	

		$('#detail_proses').scroll(function() {
			$('.tanggal_pengambilan').datepicker('place');
		});

		$('.tanggal_pengambilan').datepicker({
			format: 'yyyy-mm-dd',
			autoclose: true
		});
	});
</script>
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
												<td class="tvalign" align="center"><span class="badge badge-success fs12"><?=$metode?></span></td>
												<td class="tvalign" align="center"><?=COUNT($result)?> Unit</td>
											</tr>
										</table>
									</div>
									<div class="col-sm-12">
										<table class="table table-sm table-bordered m-0">
											<tr class="fcprimary fw800" style="background: aliceblue;">
												<td class="tvalign" colspan="7" align="center">Daftar Unit Yang Dipinjam / Dipakai</td>
											</tr>
											<tr>
												<th class="tvalign">Kode</th>
												<th class="tvalign">NUP</th>
												<th class="tvalign">Nama Unit</th>
												<th class="tvalign">Merek</th>
												<th class="tvalign">Tanggal Penyerahan</th>
												<th class="tvalign">Kondisi Terakhir</th>
												<th class="tvalign">Foto Terakhir</th>
											</tr>
											<?php
											foreach ($result as $row) 
											{
												$aset          = Modules::run('ebmn/ebmn/get_aset', $row->aset_kategori, $row->aset_id);
												$aset_image    = $this->bmn_model->get_aset_image_list($row->aset_kategori, $row->aset_id);
												$foto          = Modules::run('ebmn/transaksi/pengembalian_image_list', $row->peminjaman_id, 'PENGEMBALIAN');
												?>
												<tr>
													<td width="3%" class="tvalign"><?=$aset->kode_barang?></td>
													<td width="2%" class="tvalign"><?=$aset->nup?></td>
													<td width="15%" class="tvalign"><?=$aset->nama_barang?></td>
													<td width="15%" class="tvalign"><?=$aset->merk?></td>
													<td width="10%" class="tvalign" align="center">
														<input type="text" name="tanggal[]" class="form-control form-control-sm tanggal_penyerahan" value="<?=$row->tanggal?>" placeholder="Tanggal Penyerahan">
													</td>
													<td width="10%">
														<?php if ($row->kondisi != '') { echo $row->kondisi; } else { echo '-'; } ?>
													</td>
													<td width="10%">
														<?php
														if ($foto) {
															echo '<ol class="pl-3 mb-0">';
															foreach ($foto as $row_foto) {
																?>
																<li>
																	<a class="fs14" href="<?=base_url().'uploads/lampiran/ebmn/'.$row_foto->file_pendukung?>" target="_blank">
																		<?=$row_foto->file_pendukung?>
																	</a>
																</li>
																<?php
															}
															echo '</ol>';
														} else {
															echo '-';
														}
														?>
													</td>
													<input type="hidden" name="id[]" value="<?=$row->id?>">
													<input type="hidden" name="peminjaman_id[]" value="<?=$row->peminjaman_id?>">
													<input type="hidden" name="aset_id[]" value="<?=$row->aset_id?>">
													<input type="hidden" name="aset_kategori[]" value="<?=$row->aset_kategori?>">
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
														<td colspan="6" style="line-height: 1;">&nbsp;</td>
													</tr>
													<tr>
														<td colspan="3" align="center">
															Memvalidasi
														</td>
														<td colspan="3" align="center">
															Jakarta, <?=tanggal($result[0]->tanggal)?>
														</td>
													</tr>
													<tr>
														<td colspan="3" align="center">
															PIC Tim Kerja,
														</td>
														<td colspan="3" align="center">
															Pemakai,
														</td>
													</tr>
													<tr style="line-height: 50px;">
														<td colspan="6" align="center">&nbsp;</td>
													</tr>
													<tr>
														<td colspan="3" align="center">
															<?=$result[0]->nama_memvalidasi?>
														</td>
														<td colspan="3" align="center">
															<?=$result[0]->pegawai_nama?>,
														</td>
													</tr>
												</table>
											</div>
											<div class="col-sm-5">
												<div class="my-2 ml-0 p-2" style="border: 1px dashed blue;">
													<label>Nomor Surat : </label>
													<input type="text" size="25" name="nomor" class="form-control form-control-sm" value="<?=$result[0]->nomor?>" placeholder="Masukan Nomor Surat" required>
													<label class="mt-2">Mengetahui : </label>
													<?=form_dropdown('mengetahui_pegawai_id',$list_mengetahui,set_value('mengetahui_pegawai_id',isset($default['mengetahui_pegawai_id']) ? $default['mengetahui_pegawai_id'] : $result[0]->mengetahui_pegawai_id),'', "id='mengetahui_pegawai_id' class='form-control form-control-sm select2' style='width: 100%;' required")?>
													<label class="mt-2">Jabatan Pejabat TTD : </label>
													<input type="text" class="form-control form-control-sm" name="mengetahui_pegawai_jabatan" id="mengetahui_pegawai_jabatan" value="<?=$result[0]->mengetahui_pegawai_jabatan?>" placeholder="Jabatan Pejabat TTD" required>
													<label class="mt-2">Penerima Barang : </label>
													<?=form_dropdown('menerima_pegawai_id',$list_pegawai,set_value('menerima_pegawai_id',isset($default['menerima_pegawai_id']) ? $default['menerima_pegawai_id'] : ''),'', "id='menerima_pegawai_id' class='select2 form-control form-control-sm' style='width: 100%;' required")?>
												</div>
											</div>
											<div class="col-sm-12">
												<button onclick="return confirm('Apakah anda yakin data pengembalian sudah benar dan diterima?');" class="btn btn-success btn-sm float-right mb-2 fw800 ml-2" type="submit" value="submit" name="submit" style="width: 25%;">Terima Pengembalian</button>
												
												<button onclick="return confirm('Yakin ingin MENOLAK pengembalian ini? Barang akan dikembalikan ke User.');" class="btn btn-danger btn-sm float-right mb-2 fw800" type="submit" value="tolak" name="tolak" style="width: 25%;"><i class="fa fa-times"></i> Tolak</button>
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
        // Ini untuk dropdown "Mengetahui" bawaan
        $('.select2').select2();

        // Ini script tambahan agar dropdown "Penerima Barang" bisa diketik bebas
        $('.select2-tags').select2({
            tags: true,
            placeholder: "Pilih atau ketik penerima...",
            allowClear: true
        });

        $('#detail_proses').modal('show');

		$('#detail_proses').scroll(function() {
			$('.tanggal_penyerahan').datepicker('place');
		});

		$('.tanggal_penyerahan').datepicker({
			format: 'yyyy-mm-dd',
			autoclose: true
		});

		$('#mengetahui_pegawai_id').on('change', function() {
			var auditor_id = $(this).val();
			$.ajax({
				type: 'post',
				url: '<?php echo site_url('/audit/manajemen/get_data_pegawai') ?>',
				data: {auditor_id: auditor_id},
				dataType: 'json',
				success: function (dt) {
					if (dt.status == 'success') {
						$('#mengetahui_pegawai_jabatan').val(dt.result['jabatan'])
					} else {
						$('#mengetahui_pegawai_jabatan').val('')
					}
				}
			});
		});
	});
</script>
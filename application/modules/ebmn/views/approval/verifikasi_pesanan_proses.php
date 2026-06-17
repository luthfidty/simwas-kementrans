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
												<th class="tvalign">Verifikasi</th>
												<th class="tvalign">Keterangan Tambahan</th>
											</tr>
											<?php
											foreach ($result as $row) 
											{
												$aset          = Modules::run('ebmn/ebmn/get_aset', $row->aset_kategori, $row->aset_id);
												$aset_image    = $this->bmn_model->get_aset_image_list($row->aset_kategori, $row->aset_id);
												$cek_duplicate = $this->bmn_peminjaman_model->check_duplicate($row->id, $row->aset_kategori, $row->aset_id, $row->tanggal_peminjaman, $row->tanggal_pengembalian);
												?>
												<tr class="<?php if ($cek_duplicate) { echo 'alert-box text-white'; } ?>" <?php if ($cek_duplicate) { echo 'data-toggle="collapse" data-target="#tr-duplicate-'.$row->id.'" aria-expanded="false" aria-controls="tr-duplicate-'.$row->id.'" class="accordion-toggle"'; } ?>>
													<td width="3%" class="tvalign"><?=$aset->kode_barang?></td>
													<td width="2%" class="tvalign"><?=$aset->nup?></td>
													<td width="15%" class="tvalign"><?=$aset->nama_barang?></td>
													<td width="15%" class="tvalign"><?=$aset->merk?></td>
													<td width="5%" class="tvalign" align="center"><?php if ($row->aset_kategori == 3) { echo $aset->no_polisi; } else { echo date('Y', strtotime($aset->tanggal_perolehan)); }?></td>
													<td width="10%" class="tvalign" align="center">
														<input type="text" name="tanggal_peminjaman[]" class="form-control form-control-sm tanggal_peminjaman" value="<?=$row->tanggal_peminjaman?>" placeholder="Tanggal Peminjaman">
													</td>
													<td width="10%" class="tvalign" align="center">
														<input type="text" name="tanggal_pengembalian[]" class="form-control form-control-sm tanggal_pengembalian" value="<?=$row->tanggal_pengembalian?>" placeholder="Tanggal Pengembalian">
													</td>
													<td width="10%" class="tvalign" align="center">
														<input type="text" name="tanggal_pengambilan[]" class="form-control form-control-sm tanggal_pengambilan" value="<?=$row->tanggal_pengambilan?>" placeholder="Tanggal Pengambilan">
													</td>
													<td width="8%" class="tvalign" align="center">
														<?=form_dropdown('verifikasi[]',$list_verifikasi,set_value('verifikasi',isset($default['verifikasi']) ? $default['verifikasi'] : ''),'', "id='verifikasi' class='form-control form-control-sm' style='width: 100%;'")?>
													</td>
													<td width="15%" class="tvalign" align="center">
														<textarea class="form-control form-control-sm" name="keterangan_tambahan[]" placeholder="Kosongkan jika tidak ada keterangan"><?=$row->keterangan_tambahan?></textarea>
														<input type="hidden" name="id[]" value="<?=$row->id?>">
														<input type="hidden" name="aset_id[]" value="<?=$row->aset_id?>">
														<input type="hidden" name="aset_kategori[]" value="<?=$row->aset_kategori?>">
													</td>
												</tr>
												<?php
												if ($cek_duplicate) {
													?>
													<tr class="collapse" id="tr-duplicate-<?=$row->id?>">
														<td colspan="11" class="p-0">
															<table class="table table-sm table-bordered m-0">
																<tr class="fcred fw800" style="background: antiquewhite;">
																	<td class="tvalign" colspan="8" align="center">Tanggal Peminjaman Unit Yang Sama</td>
																</tr>
																<tr>
																	<td>Nama</td>
																	<td>NIP</td>
																	<td>Jabatan</td>
																	<td>Waktu Pengajuan</td>
																	<td>Tanggal Peminjaman</td>
																	<td>Tanggal Pengembalian</td>
																	<td>Tanggal Pengambilan</td>
																	<td>Status</td>
																</tr>
																<?php
																foreach ($cek_duplicate as $row_duplicate) {
																	$status_duplicate = Modules::run('ebmn/ebmn/get_status', $row_duplicate->pengajuan_status);
																	?>
																	<tr>
																		<td><?=$row_duplicate->pegawai_nama?></td>
																		<td><?=$row_duplicate->pegawai_nip?></td>
																		<td><?=$row_duplicate->pegawai_jabatan?></td>
																		<td width="10%" align="center"><?=tanggal($row_duplicate->pengajuan_on)?> - <?=date('H:i', strtotime($row_duplicate->pengajuan_on))?> WIB</td>
																		<td width="10%" align="center"><?=tanggal($row_duplicate->tanggal_peminjaman)?></td>
																		<td width="10%" align="center"><?=tanggal($row_duplicate->tanggal_pengembalian)?></td>
																		<td width="10%" align="center"><?=tanggal($row_duplicate->tanggal_pengambilan)?></td>
																		<td width="10%" align="center"><?=$status_duplicate?></td>
																	</tr>
																	<?php
																}
																?>
															</table>
														</td>
													</tr>
													<?php
												}
												?>
												<?php
											}
											?>
										</table>
									</div>
									<div class="col-sm-12">
										<div class="form-group row mb-0">
											<div class="col-sm-7">
												<table align="center" width="100%" style="font-size: 11pt; table-layout: fixed; word-wrap: break-word;">
													<tr>
														<td width="33%" align="center" style="vertical-align: top; padding: 0 5px;">
															<br>
															Penanggungjawab/Pemakai,<br>
															<?=$result[0]->pegawai_jabatan?>
														</td>
														<td width="33%" align="center" style="vertical-align: top; padding: 0 5px;">
															<br>
															Mengetahui,<br>
															<span id="prev_jabatan_mengetahui">( Jabatan Mengetahui )</span>
														</td>
														<td width="33%" align="center" style="vertical-align: top; padding: 0 5px;">
															Jakarta, <?=tanggal($result[0]->tanggal_pengambilan)?><br>
															Menyetujui,<br>
															<span id="prev_jabatan_menyetujui">( Jabatan Penyetuju )</span>
														</td>
													</tr>
													<tr>
														<td width="33%" align="center" style="height: 90px; vertical-align: bottom;">
															<u><?=$result[0]->pegawai_nama?></u>
														</td>
														<td width="33%" align="center" style="height: 90px; vertical-align: bottom;" id="prev_nama_mengetahui">
															<u>( Nama Mengetahui )</u>
														</td>
														<td width="33%" align="center" style="height: 90px; vertical-align: bottom;" id="prev_nama_menyetujui">
															<u>( Nama Penyetuju )</u>
														</td>
													</tr>
												</table>
											</div>

											<div class="col-sm-5">
												<div class="my-2 ml-0 p-2" style="border: 1px dashed blue;">
													<label>Nomor Surat Peminjaman : </label>
													<input type="text" size="25" name="nomor" class="form-control form-control-sm" value="<?=$result[0]->nomor?>" placeholder="Masukan Nomor Surat Peminjaman" required>
													
													<label class="mt-2">Ref Surat Tugas : </label>
													<?=form_dropdown('internal_id',$list_st,set_value('internal_id',isset($default['internal_id']) ? $default['internal_id'] : $result[0]->internal_id),'', "id='internal_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
													
													<div id="space-st" class="row" style="<?php if (!$penugasan) { echo 'display:none;'; } ?>">
														<label class="col-sm-12 col-form-label pt-0 fw800 mt-2">Judul Kegiatan :</label>
														<div class="col-sm-12">
															<textarea type="text" rows="3" id="judul_st" class="form-control form-control-sm" name="judul_st" placeholder="Judul Kegiatan" readonly><?=$penugasan->judul?></textarea>
														</div>
														<label class="col-sm-12 col-form-label pt-0 fw800 mt-2">Tanggal Kegiatan :</label>
														<div class="col-sm-6">
															<input type="text" id="tanggal_awal_st" class="form-control form-control-sm" name="tanggal_awal_st" value="<?=$penugasan->start_date?>" placeholder="Tanggal Keberangkatan" readonly/>
														</div>
														<div class="col-sm-6">
															<input type="text" id="tanggal_akhir_st" class="form-control form-control-sm" name="tanggal_akhir_st" value="<?=$penugasan->end_date?>" placeholder="Tanggal Kepulangan" readonly/>
														</div>
													</div>

													<label class="mt-2">Mengetahui : </label>
													<?=form_dropdown('mengetahui_pegawai_id',$list_mengetahui,set_value('mengetahui_pegawai_id',isset($default['mengetahui_pegawai_id']) ? $default['mengetahui_pegawai_id'] : $result[0]->mengetahui_pegawai_id),'', "id='mengetahui_pegawai_id' class='form-control form-control-sm select2 dropdown-tanda-tangan' style='width: 100%;' required")?>
													
													<label class="mt-2">Menyetujui : </label>
													<?=form_dropdown('menyetujui_pegawai_id', $list_menyetujui, set_value('menyetujui_pegawai_id', isset($default['menyetujui_pegawai_id']) ? $default['menyetujui_pegawai_id'] : $result[0]->menyetujui_pegawai_id), '', "id='menyetujui_pegawai_id' class='form-control form-control-sm select2 dropdown-tanda-tangan' style='width: 100%;' required")?>

													<label class="mt-2">Untuk Keperluan : </label>
													<textarea name="keterangan" class="form-control form-control-sm"><?php if ($result[0]->keterangan == '') { echo "Tidak ada keterangan"; } else { echo $result[0]->keterangan; } ?></textarea>
												</div>
											</div>

											<div class="col-sm-12 mt-3">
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
            $('.tanggal_peminjaman').datepicker('place');
            $('.tanggal_pengembalian').datepicker('place');
            $('.tanggal_pengambilan').datepicker('place');
        });

        $('.select2').select2();

        $('.tanggal_peminjaman').datepicker({ format: 'yyyy-mm-dd', autoclose: true });
        $('.tanggal_pengembalian').datepicker({ format: 'yyyy-mm-dd', autoclose: true });
        $('.tanggal_pengambilan').datepicker({ format: 'yyyy-mm-dd', autoclose: true });

        // =========================================================
		// 1 & 2. AJAX UNTUK DROPDOWN TANDA TANGAN (Global Semua Aset)
		// =========================================================
		$('.dropdown-tanda-tangan').on('change', function() {
			var auditor_id = $(this).val();
			var nama_pegawai = $(this).find("option:selected").text(); 
			var jenis_dropdown = $(this).attr('id'); // 'mengetahui_pegawai_id' atau 'menyetujui_pegawai_id'
			
			// Tentukan ID mana yang mau diupdate di preview View Kiri
			var target_nama = (jenis_dropdown == 'mengetahui_pegawai_id') ? '#prev_nama_mengetahui' : '#prev_nama_menyetujui';
			var target_jabatan = (jenis_dropdown == 'mengetahui_pegawai_id') ? '#prev_jabatan_mengetahui' : '#prev_jabatan_menyetujui';
			var default_nama = (jenis_dropdown == 'mengetahui_pegawai_id') ? '( Nama Mengetahui )' : '( Nama Penyetuju )';
			var default_jabatan = (jenis_dropdown == 'mengetahui_pegawai_id') ? '( Jabatan Mengetahui )' : '( Jabatan Penyetuju )';

			if (auditor_id) {
				$.ajax({
					type: 'post',
					url: '<?php echo site_url('/audit/manajemen/get_data_pegawai') ?>',
					data: {auditor_id: auditor_id},
					dataType: 'json',
					success: function (dt) {
						if (dt.status == 'success') {
							$(target_nama).html('<u>' + nama_pegawai + '</u>');
							$(target_jabatan).html(dt.result['jabatan']);
						} else {
							$(target_nama).html(default_nama);
							$(target_jabatan).html(default_jabatan);
						}
					}
				});
			} else {
				$(target_nama).html(default_nama);
				$(target_jabatan).html(default_jabatan);
			}
		});

        // =========================================================
        // 3. AJAX UNTUK SURAT TUGAS (DIBIARKAN SEPERTI ASLINYA)
        // =========================================================
        $('#internal_id').on('change', function() {
            var internal_id = $(this).val();
            $.ajax({
                type: "POST",
                url: "<?php echo site_url('/ebmn/transaksi/get_surat_tugas') ?>",
                dataType: "json",
                data: {
                    internal_id: internal_id,
                },
                success: function(dt) {
                    if (dt.status == 'success') {
                        $("#space-st").show();
                        $("#judul_st").val(dt.data.judul);
                        $("#tanggal_awal_st").val(dt.data.start_date);
                        $("#tanggal_akhir_st").val(dt.data.end_date);
                    } else {
                        $('#space-st').hide();
                        $('#judul_st').val('');
                        $('#tanggal_awal_st').val('');
                        $('#tanggal_akhir_st').val('');
                    }
                }
            });
        });
    });

	// =========================================================
        // 4. LOGIKA HILANGKAN WAJIB ISI (REQUIRED) JIKA DITOLAK
        // =========================================================
        $('select[name="verifikasi[]"]').on('change', function() {
            var adaTolak = false;

            // Cek setiap dropdown verifikasi (berjaga-jaga jika ada lebih dari 1 barang dipinjam)
            $('select[name="verifikasi[]"]').each(function() {
                var teks = $(this).find("option:selected").text().toLowerCase();
                var val  = $(this).val();
                
                // Jika teks pilihannya mengandung kata "tolak" atau ID value-nya tolak
                if (teks.includes('tolak') || val === '3' || val === '6' || val === '8') {
                    adaTolak = true;
                }
            });

            if (adaTolak) {
                // JIKA DITOLAK -> Cabut status Wajib Isi
                $('input[name="nomor"]').removeAttr('required');
                $('#mengetahui_pegawai_id').removeAttr('required');
                $('#menyetujui_pegawai_id').removeAttr('required');
                if ($('#mengetahui_pegawai_jabatan').length) {
                    $('#mengetahui_pegawai_jabatan').removeAttr('required');
                }
            } else {
                // JIKA DISETUJUI -> Pasang lagi status Wajib Isi
                $('input[name="nomor"]').prop('required', true);
                $('#mengetahui_pegawai_id').prop('required', true);
                $('#menyetujui_pegawai_id').prop('required', true);
                if ($('#mengetahui_pegawai_jabatan').length) {
                    $('#mengetahui_pegawai_jabatan').prop('required', true);
                }
            }
        });

        // Jalankan otomatis satu kali saat modal baru dibuka
        $('select[name="verifikasi[]"]').trigger('change');

		// =========================================================
        // 5. BIKIN PATEN MENYETUJUI & MENGETAHUI (FULL BYPASS)
        // =========================================================
        var valMengetahui = $('#mengetahui_pegawai_id option').filter(function () { 
            return $(this).text().toLowerCase().indexOf('adityo wisnu') > -1; 
        }).val();
        
        var valMenyetujui = $('#menyetujui_pegawai_id option').filter(function () { 
            return $(this).text().toLowerCase().indexOf('dimas hardiansyah') > -1; 
        }).val();

        // 1. Set Value Dropdown Kanan
        if(valMengetahui) { $('#mengetahui_pegawai_id').val(valMengetahui).trigger('change.select2'); }
        if(valMenyetujui) { $('#menyetujui_pegawai_id').val(valMenyetujui).trigger('change.select2'); }

        // 2. Kunci Dropdown Kanan agar tidak bisa diklik
        $('#mengetahui_pegawai_id').on('select2:opening', function (e) { e.preventDefault(); });
        $('#menyetujui_pegawai_id').on('select2:opening', function (e) { e.preventDefault(); });
        $('#mengetahui_pegawai_id').next('.select2-container').find('.select2-selection').css('background-color', '#e9ecef');
        $('#menyetujui_pegawai_id').next('.select2-container').find('.select2-selection').css('background-color', '#e9ecef');

        // 3. Tembak Paksa Tampilan Kiri (Bypass AJAX)
        // Menggunakan setTimeout agar script ini menang dan menimpa teks bawaan sistem
        setTimeout(function() {
            // Tampilan Mengetahui
            $('#prev_nama_mengetahui').html('<u>Adityo Wisnu S</u>');
            $('#prev_jabatan_mengetahui').html('Kepala Bagian Fasilitasi TLHP dan Umum');
            
            // Tampilan Menyetujui
            $('#prev_nama_menyetujui').html('<u>Dimas Hardiansyah</u>');
            $('#prev_jabatan_menyetujui').html('Kepala Subbagian Administrasi TLHP dan Umum');
        }, 300);
        // =========================================================
</script>
<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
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
												<td class="tvalign" colspan="7" align="center">Daftar Unit Yang Dipinjam / Dipakai</td>
											</tr>
											<tr>
												<th class="tvalign">Kode</th>
												<th class="tvalign">NUP</th>
												<th class="tvalign">Nama Unit</th>
												<th class="tvalign">Merek</th>
												<th class="tvalign">Tahun Perolehan</th>
												<th class="tvalign">Tanggal Peminjaman</th>
												<th class="tvalign">Tanggal Pengembalian</th>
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
													<td width="5%" class="tvalign" align="center"><?=date('Y', strtotime($aset->tanggal_perolehan))?></td>
													<td width="10%" class="tvalign" align="center"><?=tanggal($row->tanggal_peminjaman)?></td>
													<td width="10%" class="tvalign" align="center"><?=tanggal($row->tanggal_pengembalian)?></td>
												</tr>
												<?php
											}
											?>
										</table>
									</div>
									<div class="col-sm-12">
										<div class="form-group row mb-0">
											<div class="col-sm-6">
                                                <div class="my-2 ml-0 p-2 border">
												    <div class="d-flex justify-content-center">
														<div class="w-auto mr-3">
															<h5 class="fs14 text-center mb-0 py-1 border" style="background: #f3f3f3;">Tanggal Pinjam</h5>
															<div id="datepicker-peminjaman" data-date="<?=$result[0]->tanggal_peminjaman?>"></div>
															<input value="<?=$result[0]->tanggal_peminjaman?>" type="hidden" name="tanggal_peminjaman" id="tanggal_peminjaman" required>
														</div>
														<div class="w-auto">
															<h5 class="fs14 text-center mb-0 py-1 border" style="background: #f3f3f3;">Tanggal Kembali</h5>
															<div id="datepicker-pengembalian" data-date="<?=$result[0]->tanggal_pengembalian?>"></div>
															<input value="<?=$result[0]->tanggal_pengembalian?>" type="hidden" name="tanggal_pengembalian" id="tanggal_pengembalian" required>
														</div>
													</div>
											    </div>
											</div>
											<div class="col-sm-6">
												<div class="my-2 ml-0 p-2 border">
													<label class="">Nomor Surat Pengembalian : </label>
                                                    <input type="text" value="" name="nomor" class="form-control form-control-sm" placeholder="Kosongkan jika belum ada nomor..."/>
                                                    <label class="mt-2">Penerima Barang : </label>
													<?=form_dropdown('menerima_pegawai_id',$list_pegawai,set_value('menerima_pegawai_id',isset($default['menerima_pegawai_id']) ? $default['menerima_pegawai_id'] : ''),'', "id='menerima_pegawai_id' class='select2 form-control form-control-sm' style='width: 100%;' required")?>
												</div>
											</div>
											<div class="col-sm-12">
                                                <input type="hidden" name="metode" id="metode" value="<?=$result[0]->metode?>" />
                                                <input type="hidden" name="peminjaman_id" value="<?=$result[0]->id?>" />
                                                <input type="hidden" name="keterangan" value="<?=$result[0]->keterangan?>" />
                                                <input type="hidden" name="aset_id" value="<?=$result[0]->aset_id?>" />
                                                <input type="hidden" name="aset_kategori" value="<?=$result[0]->aset_kategori?>" />
                                                <input type="hidden" name="pelaksana_id" value="<?=$result[0]->pelaksana_id?>" />
                                                <input type="hidden" name="pegawai_id" value="<?=$result[0]->pegawai_id?>" />
                                                <input type="hidden" name="pegawai_nip" value="<?=$result[0]->pegawai_nip?>" />
                                                <input type="hidden" name="pegawai_nama" value="<?=$result[0]->pegawai_nama?>" />
                                                <input type="hidden" name="pegawai_jabatan" value="<?=$result[0]->pegawai_jabatan?>" />
                                                <input type="hidden" name="pegawai_users_id" value="<?=$result[0]->pegawai_users_id?>" />
												<button onclick="return confirm('Apakah anda yakin data sudah benar-benar sesuai?');" class="btn btn-secondary btn-sm float-right mb-2 fw800" type="submit" value="submit" name="submit" style="border-color: #f96d01;background: #f96d01;color: white;width: 20%;">Perpanjang</button>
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
    function cek_aset_booked(tanggal_peminjaman, tanggal_pengembalian) {
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('/ebmn/transaksi/cek_aset_booked') ?>",
			dataType: "json",
			data: {
				aset_id: '<?=$result[0]->aset_id?>',
				aset_kategori: '<?=$result[0]->aset_kategori?>',
				tanggal_peminjaman: tanggal_peminjaman,
				tanggal_pengembalian: tanggal_pengembalian,
			},
			success: function(dt) {
				if (dt.status == 'success') 
				{
					alert('Mohon maaf barang tersebut sudah dipinjam antara pada periode yang di pilih');
					$('#tanggal_pengembalian').val('');
					$('#datepicker-pengembalian').datepicker('update', '');
				}
			}
		});
	}

	function get_aset_booked() 
	{
		var start_date = "<?=date('Y-m-d')?>";
		$.ajax({
			type: "POST",
			url: "<?php echo site_url('/ebmn/transaksi/get_aset_booked') ?>",
			dataType: "json",
			data: {
				aset_id: '<?=$result[0]->aset_id?>',
				aset_kategori: '<?=$result[0]->aset_kategori?>',
			},
			success: function(dt) {
				var bookDate = dt.dateblock;
				if (dt.status == 'success') 
				{
					$('#datepicker-peminjaman').datepicker("destroy");
					$('#datepicker-peminjaman').datepicker({
						format: "yyyy-mm-dd",
						multidate: false,
						todayHighlight: true,
						startDate : start_date,
						beforeShowDay: function(date){
							ymd = date.getFullYear() + '-' + ('0' + (date.getMonth()+1)).slice(-2) + '-' + ('0' + date.getDate()).slice(-2);
							if(bookDate.indexOf(ymd) != -1){
								return false;
							}
							else{
								return true;
							}
						}
					});
					$('#datepicker-peminjaman').datepicker("refresh");

					$('#datepicker-pengembalian').datepicker("destroy");
					$('#datepicker-pengembalian').datepicker({
						format: "yyyy-mm-dd",
						multidate: false,
						todayHighlight: true,
						startDate : start_date,
						beforeShowDay: function(date){
							ymd = date.getFullYear() + '-' + ('0' + (date.getMonth()+1)).slice(-2) + '-' + ('0' + date.getDate()).slice(-2);
							if(bookDate.indexOf(ymd) != -1){
								return false;
							}
							else{
								return true;
							}
						}
					});
					$('#datepicker-pengembalian').datepicker("refresh");
				}
			}
		});
	}

	function loadDatePicker() {
		var start_date = "<?=date('Y-01-01')?>";

		$('#datepicker-peminjaman').datepicker({
			format: "yyyy-mm-dd",
			multidate: false,
			todayHighlight: true,
			startDate : start_date,
		});

		$('#datepicker-pengembalian').datepicker({
			format: "yyyy-mm-dd",
			multidate: false,
			todayHighlight: true,
			startDate : start_date,
		});

        get_aset_booked();
	}

    function changeMetode(metode) {
		var today 			   = "<?=date('Y-01-01')?>";
		var tanggal_peminjaman = $('#tanggal_peminjaman').val();
		if (metode == 1) 
		{
			if (tanggal_peminjaman == '') {
				var tanggal_pengembalian = "<?=date('Y-12-31')?>";
				$("#tanggal_peminjaman").val(today);
				$("#tanggal_pengembalian").val(tanggal_pengembalian);
				$("#datepicker-peminjaman").datepicker('update', today);
				$("#datepicker-pengembalian").datepicker('update', tanggal_pengembalian);
				$('#datepicker-pengambilan').datepicker('update', today);
				cek_aset_booked(today, tanggal_pengembalian);
			} else {
				var dt = new Date(tanggal_peminjaman);
				var tanggal_pengembalian = dt.getFullYear()+'-12-31';
				$("#tanggal_peminjaman").val(tanggal_peminjaman);
				$("#tanggal_pengembalian").val(tanggal_pengembalian);
				$("#datepicker-peminjaman").datepicker('update', tanggal_peminjaman);
				$("#datepicker-pengembalian").datepicker('update', tanggal_pengembalian);
				cek_aset_booked(tanggal_peminjaman, tanggal_pengembalian);
			}
		}
		else
		{
			$('#tanggal_peminjaman').val('');
			$('#tanggal_pengembalian').val('');
			$('#datepicker-peminjaman').datepicker('update', '');
			$('#datepicker-pengembalian').datepicker('update', '');
		}
	}
    
	$(document).ready(function(){
		$('#detail_proses').modal('show');	

		$('#menerima_pegawai_id').select2({
            dropdownParent: $('#detail_proses'), // Wajib ada agar tidak nge-bug di dalam Modal
            placeholder: "Ketik untuk mencari nama penerima...",
            allowClear: true,
            width: '100%'
        });

        $('#tanggal_peminjaman').datetimepicker({
			format: 'Y-MM-DD'
		});

        $('#tanggal_pengembalian').datetimepicker({
			format: 'Y-MM-DD'
		});

        $('#datepicker-peminjaman').on('changeDate', function() {
			var metode 				 = $('#metode').val();
			var tanggal_pengembalian = $('#tanggal_pengembalian').val();
			var date 				 = $('#datepicker-peminjaman').datepicker('getFormattedDate');
			$('#tanggal_peminjaman').val(date);
			$('#datepicker-pengambilan').datepicker('update', date);

            if (metode == 1) {
				changeMetode(metode);
			}

			if (tanggal_pengembalian != '') {
				if (date > tanggal_pengembalian) {
					$('#tanggal_pengembalian').val('');
					$('#datepicker-pengembalian').datepicker('update', '');
				} else {
					cek_aset_booked(date, tanggal_pengembalian);
				}
			}
		});

		$('#datepicker-pengembalian').on('changeDate', function() {
			var tanggal_peminjaman = $('#tanggal_peminjaman').val();
			var date = $('#datepicker-pengembalian').datepicker('getFormattedDate');
			if (tanggal_peminjaman != '') {
				if (tanggal_peminjaman <= date) {
					$('#tanggal_pengembalian').val(date);
					cek_aset_booked(tanggal_peminjaman, date);
				} else {
					alert('Tanggal pengembalian lebih besar dari tanggal peminjaman');
					$('#tanggal_pengembalian').val('');
					$('#datepicker-pengembalian').datepicker('update', '');
				}
			} else {
				alert('Silahkan pilih tanggal peminjaman terlebih dahulu');
				$('#tanggal_peminjaman').val('');
				$('#tanggal_pengembalian').val('');
				$('#datepicker-peminjaman').datepicker('update', '');
				$('#datepicker-pengembalian').datepicker('update', '');
			}
		});

        loadDatePicker();
	});
</script>
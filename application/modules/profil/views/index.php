<style type="text/css">
	.hr-dash {
		margin-top: 0.5rem;
		margin-bottom: 0.5rem;
	}
	.cpointer {
		cursor:pointer;
	}
</style>
<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-lg-6">
				<div class="card border shadow-none" style="box-shadow: none;background: #323d90;border-radius: 20px;">
					<div class="card-body" style="overflow: auto;">
						<div class="row">
							<div class="col-lg-5">
								<img src="<?php echo base_url(); ?>uploads/icon/welcome-profil.png" alt="User Image" style="width: 100%;text-align-last: center;">
							</div>
							<div class="col-lg-7" style="place-self: center;">
								<div class="pd-4 mt-2">
									<h6 style="line-height: 25px;"><b class="ffRoboto fcwhite fw400">Selamat datang <b><?=$current_user->display_name?></b> di aplikasi SIMWAS, pastikan data pegawai sudah sesuai dengan data SIMPATIK ya. Jika data anda tidak sesuai, maka silahkan hubungi Administrator.</b></h6>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-6"></div>
			
			<div class="col-lg-7">
				<div class="card border shadow-none">
					<div class="card-header">
						<h3 class="card-title fs14 ffRoboto"><i class="far fa-user mr-1"></i> Personal Data</h3>
					</div>
					<div class="card-body ffRoboto fs14">
						<div class="form-group row mb-0">
							<label class="col-sm-3 col-form-label">NIP</label>
							<div class="col-sm-4">
								<input type="number" class="form-control form-control-sm fs14 nip" name="nip" placeholder="NIP" value="<?=$result->nip?>" required readonly>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row mb-0">
							<label class="col-sm-3 col-form-label">Glr Dpn/Nama/Glr Blkg</label>
							<div class="col-sm-2">
								<input type="text" class="form-control form-control-sm fs14 gelar_depan" name="gelar_depan" value="<?=$result->gelar_depan?>" placeholder="Gelar Depan" readonly>
							</div>
							<div class="col-sm-5">
								<input type="text" class="form-control form-control-sm fs14 nama" name="nama" value="<?=$result->nama?>" required placeholder="Nama Pegawai" readonly>
							</div>
							<div class="col-sm-2">
								<input type="text" class="form-control form-control-sm fs14 gelar_belakang" name="gelar_belakang" value="<?=$result->gelar_belakang?>" placeholder="Gelar Belakang" readonly>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row mb-0">
							<label class="col-sm-3 col-form-label">Tempat, Tanggal Lahir</label>
							<div class="col-sm-5">
								<input type="text" class="form-control form-control-sm fs14 tempat_lahir" name="tempat_lahir" value="<?=$result->tempat_lahir?>" placeholder="Tempat Lahir" readonly>
							</div>
							<div class="col-sm-4">
								<div class="input-group date" id="tgl_lahir" data-target-input="nearest">
									<input type="text" value="<?=$result->tgl_lahir?>" name="tgl_lahir" class="form-control form-control-sm fs14" placeholder="Tanggal Lahir" readonly/>
									<div class="input-group-append">
										<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
									</div>
								</div>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row mb-0">
							<label class="col-sm-3 col-form-label">Satuan Kerja</label>
							<div class="col-sm-9">
								<input type="text" class="form-control form-control-sm fs14" value="<?=$result->satker_nama?>" placeholder="Satuan Kerja" readonly>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row mb-0">
							<label class="col-sm-3 col-form-label">Golongan/Pangkat</label>
							<div class="col-sm-2">
								<input type="text" class="form-control form-control-sm fs14 golongan" name="golongan" value="<?=$result->golongan?>" placeholder="Golongan" readonly>
							</div>
							<div class="col-sm-5">
								<input type="text" class="form-control form-control-sm fs14 pangkat" name="pangkat" value="<?=$result->pangkat?>" placeholder="Pangkat" readonly>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row mb-0">
							<label class="col-sm-3 col-form-label">Jabatan</label>
							<div class="col-sm-6">
								<input type="text" class="form-control form-control-sm fs14 jabatan" name="jabatan" value="<?=$result->jabatan?>" placeholder="Jabatan" readonly>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row mb-0">
							<label class="col-sm-3 col-form-label">Mobile</label>
							<div class="col-sm-3">
								<input type="text" class="form-control form-control-sm fs14 mobile" name="mobile" value="<?=$result->mobile?>" placeholder="Nomor Handphone" readonly>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row mb-0">
							<label class="col-sm-3 col-form-label">Telepon</label>
							<div class="col-sm-3">
								<input type="text" class="form-control form-control-sm fs14 telp" name="telp" value="<?=$result->telp?>" placeholder="Nomor Telp" readonly>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row mb-0">
							<label class="col-sm-3 col-form-label">Email</label>
							<div class="col-sm-6">
								<input type="email" class="form-control form-control-sm fs14 email" name="email" value="<?=$result->email?>" placeholder="Alamat Email" readonly>
							</div>
						</div>
					</div>
				</div>
				<hr class="hr-dash">
				<div class="form-group row ffRoboto mb-3">
					<div class="col-sm-12">
						<a href="<?php echo site_url('logout'); ?>" onclick="return confirm('Apakah anda yakin akan keluar dari aplikasi SIMWAS ?')" class="btn btn-sm btn-default" style="width:100%;">Sign out</a>
					</div>
				</div>
			</div>
			
			<div class="col-lg-5">
				<?php if ($result->internal == 1) { ?>
				<!-- <div class="card border shadow-none">
					<div class="card-header">
						<h3 class="card-title fs14 ffRoboto"><i class="fa fa-whatsapp mr-1"></i> Notifikasi WhatsApp</h3>
					</div>
					<div class="card-body ffRoboto fs14">
						<div id="form-wa">
							<input type="hidden" name="pegawai_id" value="<?=$result->id?>">
							<input type="hidden" name="pegawai_nama" value="<?= isset($result->nama) ? $result->nama : 'Pegawai' ?>">
							<input type="hidden" name="pegawai_internal" value="1">
							<input type="hidden" name="whatsapp_send" id="val-whatsapp-send" value="<?=$result->whatsapp_send?>">

							<div class="form-group row ffRoboto fs14 mb-2">
								<label class="col-sm-4 col-form-label">Nomor WhatsApp</label>
								<div class="col-sm-8">
									<input type="number" class="form-control form-control-sm fs14" id="input-wa" name="whatsapp" value="<?=$result->whatsapp?>" placeholder="Contoh: 0812..." autocomplete="off">
								</div>
							</div>
							
							<hr class="hr-dash mt-2 mb-2">
							
							<div class="form-group row ffRoboto fs14 mb-0">
								<div class="col-sm-12 mb-1">
									<p class="text-muted" style="font-size: 12px;">Klik teks di bawah untuk mengaktifkan/menonaktifkan notifikasi:</p>
								</div>
								<div class="col-sm-12">
									<h4 class="fs14 cpointer" id="btn-toggle-wa">
										<?php if ($result->whatsapp_send == 1) { ?>
											<i class="fa fa-check-square text-primary" id="icon-wa"></i> 
										<?php } else { ?>
											<i class="fa fa-square-o" id="icon-wa"></i> 
										<?php } ?>
										<b class="ffSystemUi">Notif Penugasan dan tandatangan Perjadin</b>
									</h4>
								</div>
							</div>

							<div class="form-group row mt-3 mb-0">
								<div class="col-sm-12 text-right">
									<button type="button" class="btn btn-sm btn-success" id="btn-simpan-wa">
										<i class="fa fa-save"></i> Simpan Preferensi WA
									</button>
								</div>
							</div>
						</div> </div>
				</div> -->
				<?php } ?>

				<div id="activator"></div>

				<div class="card border shadow-none">
					<div class="card-header">
						<h3 class="card-title fs14 ffRoboto"><i class="fa fa-lock mr-1"></i> Security</h3>
					</div>
					<div class="card-body ffRoboto fs14">
						<div class="form-group row ffRoboto fs14 mb-0">
							<label class="col-sm-4 col-form-label">Password Baru</label>
							<div class="col-sm-8">
								<input type="password" class="form-control form-control-sm fs14" name="password_hash" value="xxxxxxxx" placeholder="Password" autocomplete="off" required>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row ffRoboto fs14 mb-0">
							<label class="col-sm-4 col-form-label">Konfirmasi Password</label>
							<div class="col-sm-8">
								<input type="password" class="form-control form-control-sm fs14" name="password_confirm" value="xxxxxxxx" placeholder="Password" autocomplete="off" required>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row ffRoboto fs14 mb-0">
							<label class="col-sm-4 col-form-label">Upload Foto</label>
							<div class="col-sm-8">
								<div class="input-group">
									<div class="custom-file">
										<input type="file" name="foto" class="custom-file-input" id="exampleInputFile" accept="image/png, image/jpeg">
										<label class="custom-file-label" for="exampleInputFile">Choose file</label>
									</div>
								</div>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row ffRoboto mb-0">
							<div class="col-sm-12">
								<input type="hidden" name="user_id" value="<?=$result->users_id?>">
								<input type="hidden" name="auditor_id" value="<?=$result->id?>" readonly>
								<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-sm btn-info" name="submit" value="submit" style="width: 100%;background: #323d90;">Simpan</button>
							</div>
						</div>
					</div>
				</div>

				<!-- <div class="card border shadow-none">
					<div class="card-header">
						<h3 class="card-title fs14 ffRoboto"><i class="fas fa-signature mr-1"></i> Signature</h3>
					</div>
					<div class="card-body pt-2 ffRoboto fs14">
						<div class="form-group row ffRoboto fs14 mb-0">
							<?php
							if ($result->signature != null) 
							{
								?>
								<div class="col-sm-12" style="text-align: center;">
									<img src="<?=$result->signature?>" style="width: 50%;">
								</div>
								<?php
							}
							else
							{
								?>
								<div class="col-sm-12 py-2" style="text-align: center;background: antiquewhite;">
									<span class="fs14 fcred fw800">Tanda tangan belum dibuat</span>
								</div>
								<?php
							}
							?>
						</div>
						<hr class="hr-dash">
						<div class="form-group row ffRoboto mb-0">
							<?php
							if ($result->signature != null) 
							{
								?>
								<div class="col-sm-6">
									<button type="button" class="btn btn-sm btn-info manage-ttd" name="ttd" value="ttd" style="width: 100%;background: #323d90;">Ubah Tanda Tangan</button>
								</div>
								<div class="col-sm-6">
									<button type="button" class="btn btn-sm btn-danger delete-ttd" name="ttd" value="ttd" style="width: 100%;">Hapus Tanda Tangan</button>
								</div>
								<?php
							}
							else
							{
								?>
								<div class="col-sm-12">
									<button type="button" class="btn btn-sm btn-info manage-ttd" name="ttd" value="ttd" style="width: 100%;background: #323d90;">Buat Tanda Tangan</button>
								</div>
								<?php
							}
							?>
						</div>
					</div>
				</div> -->
			</div>
		</div>
	</div>
</section>
<?php echo form_close()?>
<div id="activator"></div>
<script>
	$(document).ready(function () {
		bsCustomFileInput.init();

		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.manage-ttd').on('click', function() {
			$.ajax({
				url: '<?php echo site_url();?>espj/espj/signature',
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
					setTimeout(function(){ 
						$.unblockUI();
						$('#activator').html(data);
					}, 500);
				}
			});
		});

		$('.delete-ttd').on('click', function() {
			var setuju = confirm("Apakah anda yakin akan menghapus tanda tangan master?");
			if (setuju) {
				$.ajax({
					url: '<?php echo site_url();?>espj/espj/delete_signature',
					dataType: 'json',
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
					success: function (dt) {
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
						if (dt.status == 'success') 
						{
							setTimeout(function(){ 
								window.location.reload();
							}, 300);
						}
					}
				});
			}
		});

		// 1. Logika: Otomatis copy Nomor WA ke kolom Mobile
        $('#input-wa').on('input', function() {
            var nilaiWa = $(this).val();
            $('.mobile').val(nilaiWa); // .mobile adalah class dari input Mobile di Personal Data
        });

        // 2. Logika Klik Check/Uncheck
        $('#btn-toggle-wa').on('click', function() {
            var icon = $('#icon-wa');
            var inputSend = $('#val-whatsapp-send');
            
            if (inputSend.val() == '1') {
                // Ubah menjadi Unchecked
                icon.removeClass('fa-check-square text-primary').addClass('fa-square-o');
                inputSend.val('0');
            } else {
                // Ubah menjadi Checked
                icon.removeClass('fa-square-o').addClass('fa-check-square text-primary');
                inputSend.val('1');
            }
        });

        // 3. Logika Submit Simpan WA
        // Logika Submit WA + Verifikasi OTP
        $('#btn-simpan-wa').on('click', function(e) {
            e.preventDefault();
            
            var btn = $(this);
            var originalText = btn.html();
            var waNumber = $('#input-wa').val();
            var waSend = $('#val-whatsapp-send').val();

            // Skenario 1: Jika User Menyalakan Notifikasi
            if (waSend == '1') {
                if (waNumber == '' || waNumber == '0') {
                    Swal.fire('Perhatian', 'Nomor WhatsApp wajib diisi!', 'warning');
                    $('#input-wa').focus();
                    return;
                }

                // Ubah tombol jadi loading saat proses kirim API
                btn.html('<i class="fa fa-spinner fa-spin"></i> Mengirim OTP...').prop('disabled', true);

                // Minta OTP ke Controller
                $.ajax({
                    type: "POST",
                    url: "<?php echo site_url('profil/profil/send_otp_wa'); ?>",
                    data: { whatsapp: waNumber },
                    dataType: "json",
                    success: function(res) {
                        btn.html(originalText).prop('disabled', false); // Kembalikan tombol

                        if(res.status == 'success') {
                            // Munculkan Pop-Up SweetAlert untuk Input OTP
                            Swal.fire({
                                title: 'Verifikasi Nomor WA',
                                text: 'Masukkan 6 digit kode OTP yang baru saja kami kirimkan ke nomor ' + waNumber,
                                input: 'text',
                                inputAttributes: {
                                    maxlength: 6,
                                    autocapitalize: 'off',
                                    autocorrect: 'off',
                                    style: 'text-align: center; font-size: 24px; letter-spacing: 5px;'
                                },
                                showCancelButton: true,
                                confirmButtonText: 'Verifikasi',
                                cancelButtonText: 'Batal',
                                showLoaderOnConfirm: true,
                                preConfirm: (otpInput) => {
                                    if (!otpInput || otpInput.length < 6) {
                                        Swal.showValidationMessage('Masukkan 6 digit OTP dengan benar');
                                        return false;
                                    }
                                    return otpInput;
                                }
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    // Jika user mengisi OTP dan klik Verifikasi, panggil fungsi eksekusi simpan
                                    eksekusiSimpanWa(result.value); 
                                }
                            });
                        } else {
                            Swal.fire('Gagal', res.msg, 'error');
                        }
                    },
                    error: function() {
                        btn.html(originalText).prop('disabled', false);
                        Swal.fire('Error', 'Gagal terhubung ke server Qontak', 'error');
                    }
                });

            } else {
                // Skenario 2: Jika User Mematikan Notifikasi (Langsung simpan tanpa OTP)
                eksekusiSimpanWa('');
            }
        });

        // Fungsi Eksekusi Simpan Akhir ke Pangkalan Data
        function eksekusiSimpanWa(otpCode) {
            var formData = $('#form-wa :input').serialize() + '&otp_code=' + otpCode;
            
            // Paparkan visual "Menyimpan..."
            Swal.fire({
                title: 'Menyimpan...',
                allowOutsideClick: false,
                didOpen: () => { Swal.showLoading(); }
            });

            $.ajax({
                type: "POST",
                url: "<?php echo site_url('profil/profil/save_nomor_wa'); ?>",
                data: formData,
                dataType: "json",
                success: function(response) {
                    if (response.status === 'success') {
                        // Jika berjaya, tunjuk mesej dan reload selepas pengguna klik OK
                        Swal.fire('Berjaya!', response.msg, 'success').then(() => {
                            window.location.reload();
                        });
                    } else {
                        // Jika OTP salah atau ralat lain
                        Swal.fire('Gagal', response.msg, 'error');
                    }
                },
                error: function(xhr, status, error) {
                    // Jika pelayan (server) tergendala (Error 500)
                    console.log("Ralat penuh:", xhr.responseText);
                    Swal.fire('Ralat Sistem', 'Gagal berhubung dengan pelayan. Sila periksa Console.', 'error');
                }
            });
        }
	});
</script>

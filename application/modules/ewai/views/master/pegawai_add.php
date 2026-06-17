<?php
$list_ttd = array(
	'' 	=> 'Pilih Satu',
	'1' => 'Ya',
	'0' => 'Tidak',
);
$list_golongan_biaya = array(
	'' 	=> 'Pilih Satu',
	'A' => 'A',
	'B' => 'B',
	'C' => 'C',
	'D' => 'D',
	'E' => 'E',
);
$list_status_pegawai = array(
	'' 		=> 'Pilih Satu',
	'PNS' 	=> 'PNS',
	'PPPK' 	=> 'PPPK',
	'CPNS' 	=> 'CPNS',
	'PRAMUBAKTI' => 'PRAMUBAKTI',
);
$list_jenis_kelamin = array(
	'' 	=> 'Pilih Jenis Kelamin',
	'L' => 'Laki-laki',
	'P' => 'Perempuan',
);
$list_pendidikan = array(
	'' 		=> 'Pilih Satu',
	'SD' 	=> 'SD',
	'SMP' 	=> 'SMP',
	'SMA' 	=> 'SMA',
	'D3'	=> 'D3',
	'D4'	=> 'D4',
	'S1' 	=> 'S1',
	'S2' 	=> 'S2',
	'S3' 	=> 'S3',
);
$list_tugas = array(
	'' 						=> 'Pilih Tugas',
	'Inspektur Jenderal'	=> 'Inspektur Jenderal',
	'Inspektur'				=> 'Inspektur',
	'Sekretaris Itjen'		=> 'Sekretaris Itjen',
	'KT'					=> 'KT',
	'PIC'					=> 'PIC',
	'S'						=> 'S',
	'PPPK'					=> 'PPPK',
	'A'						=> 'A',
	'TB'					=> 'TB'
);
$list_kelas = array(
	'' 	=> 'Pilih Kelas',
	'1' => '1',
	'2' => '2',
	'3' => '3',
	'4' => '4',
	'5' => '5',
	'6' => '6',
	'7' => '7',
	'8' => '8',
	'9' => '9',
	'10' => '10',
	'11' => '11',
	'12' => '12',
	'13' => '13',
	'14' => '14',
	'15' => '15',
	'16' => '16',
	'17' => '17',
);
$list_kelas_jabatan = array(
	'' 			=> 'Pilih Kelas Jabatan',
	'Es I.a' 	=> 'ESLON I',
	'Es II'		=> 'ESLON II',
	'Es III'	=> 'ESLON III',
	'Es IV'		=> 'ESLON IV',
	'Pelaksana'	=> 'Jabatan Pelaksana',
	'JF L'		=> 'Jabatan Fungsional Lainnya',
	'A'			=> 'Jabatan Fungsional Auditor'
);
?>

<div class="modal fade" id="form_pegawai">
	<div class="modal-dialog  modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h4>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-pegawai-add"'); ?>
			<div class="modal-body" style="max-height: 80vh; overflow-y: auto;">
				<div class="form-group row">
					<label class="col-sm-4 col-form-label"><b style="color: red;">*</b> NIP</label>
					<div class="col-sm-4">
						<input type="number" class="form-control nip" name="nip" placeholder="NIP" value="<?=$detail->nip?>" required>
					</div>
					<!--<div class="col-sm-2">
						<button type="button" id="cari-data-pegawai" class="btn btn-sm btn-info"><img class="dnone cari-data-pegawai-loading" src="<?php echo base_url(); ?>loading.gif"> Cari <i class="fa fa-search"></i></button>
					</div>-->
				</div>
				<div class="form-group row">
					<label class="col-sm-4 col-form-label"><b style="color: red;">*</b> Glr Dpn/Nama/Glr Blkg</label>
					<div class="col-sm-2">
						<input type="text" class="form-control gelar_depan" name="gelar_depan" value="<?=$detail->gelar_depan?>" placeholder="Gelar Depan">
					</div>
					<div class="col-sm-4">
						<input type="text" class="form-control nama" name="nama" value="<?=$detail->nama?>" required placeholder="Nama Pegawai">
					</div>
					<div class="col-sm-2">
						<input type="text" class="form-control gelar_belakang" name="gelar_belakang" value="<?=$detail->gelar_belakang?>" placeholder="Gelar Belakang">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4 col-form-label"><b style="color: red;">*</b> Tempat, Tanggal Lahir</label>
					<div class="col-sm-3">
						<input type="text" class="form-control tempat_lahir" name="tempat_lahir" value="<?=$detail->tempat_lahir?>" placeholder="Tempat Lahir">
					</div>
					<div class="col-sm-3">
						<!-- <div class="input-group date" id="tgl_lahir" data-target-input="nearest">
							<input type="text" value="<?=$tgl_lahir?>" name="tgl_lahir" class="form-control datetimepicker-input tgl_lahir" data-target="#tgl_lahir" placeholder="Tanggal Lahir"/>
							<div class="input-group-append" data-target="#tgl_lahir" data-toggle="datetimepicker">
								<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
							</div>
						</div> -->
						<!-- <div class="input-group">
							<input type="text" class="form-control" name="tmt_akhir" value="<?=$tgl_lahir?>" id="tgl_lahir" />
							<button class="btn btn-sm btn-outline-dark" type="button">
								<div class="mdi mdi-calendar"></div>
							</button>
						</div> -->
						<div class="input-group input-group-merge">
							<input type="text" class="form-control" name="tgl_lahir" value="<?=$tgl_lahir?>" id="tgl_lahir" />
							<span class="input-group-text cursor-pointer"><i class="mdi mdi-calendar"></i></span>
						</div>
					</div>
					<div class="col-sm-2">
						<?=form_dropdown('jenis_kelamin',$list_jenis_kelamin,set_value('jenis_kelamin',isset($default['jenis_kelamin']) ? $default['jenis_kelamin'] : $detail->jenis_kelamin),'', "id='jenis_kelamin' class='form-control select2' style='width: 100%;'")?>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4 col-form-label"><b style="color: red;">*</b> Pendidikan</label>
					<div class="col-sm-2">
						<?=form_dropdown('pendidikan',$list_pendidikan,set_value('pendidikan',isset($default['pendidikan']) ? $default['pendidikan'] : $detail->pendidikan),'', "id='pendidikan' class='form-control select2' style='width: 100%;'")?>
					</div>
					<div class="col-sm-6">
					<input type="text" class="form-control jurusan" name="jurusan" value="<?=$detail->jurusan?>" placeholder="Jurusan">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4 col-form-label"><b style="color: red;"></b> </label>
					<div class="col-sm-5">
						<input type="text" class="form-control universitas" name="universitas" value="<?=$detail->universitas?>" placeholder="Universitas">
					</div>
					<div class="col-sm-3">
						<input type="number" class="form-control" name="tahun_lulus" value="<?=$tahun_lulus?>" id="tahun_lulus" placeholder="Tahun Lulus" />
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4 col-form-label">Alamat</label>
					<div class="col-sm-8">
						<textarea class="form-control alamat" name="alamat" placeholder="Alamat"><?=$detail->alamat?></textarea>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4 col-form-label"><b style="color: red;">*</b> Satuan Kerja</label>
					<div class="col-sm-8">
						<?=form_dropdown('auditee_id',$list_satker,set_value('auditee_id',isset($default['auditee_id']) ? $default['auditee_id'] : $detail->auditee_id),'', "id='auditee_id' class='form-control select2' style='width: 100%;'")?>
					</div>
				</div>

				<div class="form-group row" id="form-group-inspektorat" style="display: none;">
					<label class="col-sm-4 col-form-label"><b style="color: red;">*</b> Inspektorat</label>
					<div class="col-sm-4">
						<?=form_dropdown('inspektorat_id',$list_inspektorat,set_value('inspektorat_id',isset($default['inspektorat_id']) ? $default['inspektorat_id'] : $detail->inspektorat_id),'', "id='inspektorat_id' class='form-control select2' style='width: 100%;'")?>
					</div>
					<div class="col-sm-4">
						<?=form_dropdown('inspektorat_bidang_id',$list_bidang,set_value('inspektorat_bidang_id',isset($default['inspektorat_bidang_id']) ? $default['inspektorat_bidang_id'] : $detail->inspektorat_bidang_id),'', "id='inspektorat_bidang_id' class='form-control select2' style='width: 100%;'")?>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4 col-form-label">Tanggal Mulai Bekerja </label>
					<div class="col-sm-8">
						<div class="input-group input-group-merge">
							<input type="date" class="form-control" name="tmt_cpns" value="<?=$tmt_cpns?>" id="tmt_cpns" placeholder="Tahun Lulus" />
							<span class="input-group-text cursor-pointer"><i class="mdi mdi-calendar"></i></span>
						</div>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4 col-form-label">Golongan/Pangkat</label>
					<div class="col-sm-2">
						<input type="text" class="form-control golongan" name="golongan" value="<?=$detail->golongan?>" placeholder="Golongan">
					</div>
					<div class="col-sm-3">
						<input type="text" class="form-control pangkat" name="pangkat" value="<?=$detail->pangkat?>" placeholder="Pangkat">
					</div>
					<div class="col-sm-3">
						<div class="input-group input-group-merge">
							<input type="text" class="form-control" name="tmt_pangkat" value="<?=$tmt_pangkat?>" id="tmt_pangkat" placeholder="TMT Pangkat" />
							<span class="input-group-text cursor-pointer"><i class="mdi mdi-calendar"></i></span>
						</div>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4 col-form-label"><b style="color: red;">*</b> Jabatan SIMPATIK</label>
					<div class="col-sm-8">
						<input type="text" class="form-control jabatan_simpatik" name="jabatan_simpatik" value="<?=$detail->jabatan_simpatik?>" placeholder="Jabatan SIMPATIK">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4 col-form-label"><b style="color: red;">*</b> Jabatan</label>
					<div class="col-sm-5">
						<input type="text" class="form-control jabatan" name="jabatan" value="<?=$detail->jabatan?>" placeholder="Jabatan">
					</div>
					<div class="col-sm-3">
						<div class="input-group input-group-merge">
							<input type="text" class="form-control" name="tmt_jabatan" value="<?=$tmt_jabatan?>" id="tmt_jabatan" placeholder="TMT Jabatan" />
							<span class="input-group-text cursor-pointer"><i class="mdi mdi-calendar"></i></span>
						</div>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4 col-form-label"><b style="color: red;">*</b> Kelas Jabatan</label>
					<div class="col-sm-3">
						<?=form_dropdown('kelas',$list_kelas,set_value('kelas',isset($default['kelas']) ? $default['kelas'] : $detail->kelas),'', "id='kelas' class='form-control select2' style='width: 100%;'")?>
					</div>
					<div class="col-sm-5">
						<?=form_dropdown('kelas_jabatan',$list_kelas_jabatan,set_value('kelas_jabatan',isset($default['kelas_jabatan']) ? $default['kelas_jabatan'] : $detail->kelas_jabatan),'', "id='kelas_jabatan' class='form-control select2' style='width: 100%;'")?>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4 col-form-label">Jabatan Auditor</label>
					<div class="col-sm-6">
						<?=form_dropdown('jabatan_auditor_id',$list_jabatan_auditor,set_value('jabatan_auditor_id',isset($default['jabatan_auditor_id']) ? $default['jabatan_auditor_id'] : $detail->jabatan_auditor_id),'', "id='jabatan_auditor_id' class='form-control select2' style='width: 100%;'")?>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4 col-form-label">Tugas</label>
					<div class="col-sm-6">
						<?=form_dropdown('tugas',$list_tugas,set_value('tugas',isset($default['tugas']) ? $default['tugas'] : $detail->tugas),'', "id='tugas' class='form-control select2' style='width: 100%;'")?>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4 col-form-label">Keterangan</label>
					<div class="col-sm-8">
						<textarea class="form-control keterangan" name="keterangan" placeholder="Keterangan"><?=$detail->keterangan?></textarea>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4 col-form-label">Batas Usia Pensiun</label>
					<div class="col-sm-4">
						<div class="input-group input-group-merge">
							<input type="text" class="form-control" name="tmt_pensiun" value="<?=$detail->tmt_pensiun?>" id="tmt_pensiun" placeholder="Tanggal Pensiun" />
							<span class="input-group-text cursor-pointer"><i class="mdi mdi-calendar"></i></span>
						</div>
					</div>
					<div class="col-sm-3">
						<div class="input-group input-group-merge">
							<input type="text" class="form-control" name="bup" value="<?=$bup?>" id="bup" placeholder="BUP" />
						</div>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4 col-form-label"><b style="color: red;">*</b> Status Pegawai</label>
					<div class="col-sm-3">
						<?=form_dropdown('status_pegawai',$list_status_pegawai,set_value('status_pegawai',isset($default['status_pegawai']) ? $default['status_pegawai'] : $detail->status_pegawai),'', "id='status_pegawai' class='form-control select2' style='width: 100%;' required")?>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4 col-form-label"><b style="color: red;">*</b> Penandatangan</label>
					<div class="col-sm-3">
						<?=form_dropdown('ttd_st',$list_ttd,set_value('ttd_st',isset($default['ttd_st']) ? $default['ttd_st'] : $detail->ttd_st),'', "id='ttd_st' class='form-control select2' style='width: 100%;' required")?>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4 col-form-label"><b style="color: red;">*</b> Golongan Biaya</label>
					<div class="col-sm-3">
						<?=form_dropdown('golongan_biaya',$list_golongan_biaya,set_value('golongan_biaya',isset($default['golongan_biaya']) ? $default['golongan_biaya'] : $detail->golongan_biaya),'', "id='golongan_biaya' class='form-control select2' style='width: 100%;' required")?>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4 col-form-label">Mobile</label>
					<div class="col-sm-4">
						<input type="text" class="form-control mobile" name="mobile" value="<?=$detail->mobile?>" placeholder="Nomor Handphone">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4 col-form-label">Telepon</label>
					<div class="col-sm-4">
						<input type="text" class="form-control telp" name="telp" value="<?=$detail->telp?>" placeholder="Nomor Telp">
					</div>
				</div>
				<!-- <div class="form-group row mb-1">
					<label class="col-sm-4 col-form-label">Nomor WhatsApp</label>
					<div class="col-sm-4">
						<input type="number" class="form-control whatsapp" name="whatsapp" value="<?=$detail->whatsapp?>" placeholder="Nomor WhatsApp">
						<br>
						<div class="col-sm-12 pl-0 d-inline-flex">
							<div class="form-check" style="padding-left: 0;">
								<input type="checkbox" name="whatsapp_send" class="me-2" value="1" id="whatsapp_send" <?php if ($detail->whatsapp_send == 1) { echo 'checked'; } ?> />
								<label class="form-check-label" for="defaultCheck1">
									Kirim Notifikasi WhatsApp
								</label>
							</div>
						</div>
					</div>
				</div> -->
				<div class="form-group row">
					<label class="col-sm-4 col-form-label">Email</label>
					<div class="col-sm-4">
						<input type="email" class="form-control email" name="email" value="<?=$detail->email?>" placeholder="Alamat Email">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4 col-form-label">Users Login</label>
					<div class="col-sm-3">
						<?=form_dropdown('users_id',$list_users,set_value('users_id',isset($default['users_id']) ? $default['users_id'] : $detail->users_id),'', "id='users_id' class='form-control select2' style='width: 100%;'")?>
					</div>
				</div>
				<div class="form-group row mb-0">
					<label class="col-sm-4 col-form-label">Signature</label>
					<?php
					if ($detail->signature != null)
					{
						?>
						<div class="col-sm-3">
							<img src="<?=$detail->signature?>" style="width: 80%;">
						</div>
						<?php
					}
					else
					{
						?>
						<div class="col-sm-6 py-2" style="background: antiquewhite;">
							<span class="fs14 fcred fw800">Tanda tangan belum dibuat</span>
						</div>
						<?php
					}
					?>
				</div>
			</div>

			<hr style="border-top: 1px dashed #c1c1c1">

			<div class="form-group row">
				<label class="col-sm-3 col-form-label"></label>
				<div class="col-sm-9">
					<div class="icheck-success d-inline">
						<hr style="border-top: 1px dashed #c1c1c1">
							<div class="form-group row">
								<label class="col-sm-3 col-form-label"></label>
								<div class="col-sm-9">
									<div class="icheck-success d-inline">
										
										<?php 
											// --- KODINGAN PINTAR UNTUK MENGECEK STATUS DATABASE ---
											$is_verified = 0; // Default kosong
											// Cek apakah sedang mode Edit (punya users_id)
											if(isset($detail->users_id) && $detail->users_id != 0 && $detail->users_id != '') {
												// Intip tabel users sebentar untuk melihat status verifikasi aslinya
												$cek_user = $this->db->get_where('users', ['id' => $detail->users_id])->row();
												if($cek_user) {
													$is_verified = $cek_user->verifikasi;
												}
											}
										?>

										<input type="checkbox" id="verifikasi_admin" name="verifikasi_admin" value="1" <?php echo ($is_verified == 1) ? 'checked' : ''; ?>>
										
										<label for="verifikasi_admin" class="text-success">
											<i class="fa fa-check-circle mr-1"></i> Langsung Verifikasi Mapping User
										</label>
									</div>
								</div>
							</div>
					</div>
				</div>
			</div>
			<div class="modal-footer">
				<input type="hidden" name="id" value="<?=$detail->id?>">
				<button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
				<button formnovalidate onclick="return confirm('Apakah anda yakin data sudah benar?');" type="submit" class="btn btn-primary waves-effect waves-light btn-block form-pegawai-add-save" name="submit" value="submit">
					<img class="dnone form-pegawai-add-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan 
				</button>
		</div>
	</div>
</div>

<script type="text/javascript">
	function capitalizeFirstLetter(str) {
		var lowerCase = str.toLowerCase();
		var words = lowerCase.split(' ');
		for (var i = 0; i < words.length; i++) {
			words[i] = words[i].charAt(0).toUpperCase() + words[i].slice(1);
		}
		return words.join(' ');
	}

	function lowerLastLetter(str) {
		var words = str.split('/');
		var lowerCase = words[1].toLowerCase();
		return words[0]+'/'+lowerCase;
	}

	var tgl_lahir = document.querySelector("#tgl_lahir");
	var tahun_lulus = document.querySelector("#tahun_lulus");
	var tmt_cpns = document.querySelector("#tmt_cpns");
	var tmt_pangkat = document.querySelector("#tmt_pangkat");
	var tmt_jabatan = document.querySelector("#tmt_jabatan");
	var tmt_pensiun = document.querySelector("#tmt_pensiun");

	$(document).ready(function () {
		tgl_lahir.flatpickr({
			monthSelectorType: "static",
		});
		// tahun_lulus.flatpickr({
		// 	dateFormat: "Y",        
		// 	defaultDate: "today"
		// });
		tmt_cpns.flatpickr({
			monthSelectorType: "static",
		});
		tmt_pangkat.flatpickr({
			monthSelectorType: "static",
		});
		tmt_jabatan.flatpickr({
			monthSelectorType: "static",
		});
		tmt_pensiun.flatpickr({
			monthSelectorType: "static",
		});

		$("#form_pegawai").modal('show');

		$('.select2').select2({
			dropdownParent: $('#form_pegawai') 
		});

		// $('#tgl_lahir').datetimepicker({
		// 	format: 'Y-MM-DD'
		// });

		// $('#tahun_lulus').datetimepicker({
		// 	format: 'Y'
		// });

		// $('#tmt_cpns').datetimepicker({
		// 	format: 'Y-MM-DD'
		// });

		// $('#tmt_pangkat').datetimepicker({
		// 	format: 'Y-MM-DD'
		// });

		// $('#tmt_jabatan').datetimepicker({
		// 	format: 'Y-MM-DD'
		// });

		// $('#tmt_pensiun').datetimepicker({
		// 	format: 'Y-MM-DD'
		// });
		
		$('#cari-data-pegawai').bind('click', function(e) {
			e.preventDefault();
			var nip = $('.nip').val();
			$.ajax({
				url: '<?php echo site_url();?>api/ewai/get_data_pegawai/'+nip,
				dataType: 'json',
				beforeSend: function() {
					$('.cari-data-pegawai-loading').show(); 
					$('#cari-data-pegawai').attr('disabled','disabled');
				},
				success: function (data) {
					setTimeout(function(){
						$('.cari-data-pegawai-loading').hide(); 
						$('#cari-data-pegawai').prop('disabled', false);
						if (data.gelar_depan != '') { var gelar_depan = data.gelar_depan; } else { var gelar_depan = ''; }
						if (data.gelar_belakang != '') { var gelar_belakang = data.gelar_belakang; } else { var gelar_belakang = ''; }
						if (data.nama != '') { var nama = data.nama; } else { var nama = ''; }
						if (data.tempat_lahir != '') { var tempat_lahir = data.tempat_lahir; } else { var tempat_lahir = ''; }
						if (data.tgl_lahir != '') { var tgl_lahir = data.tgl_lahir; } else { var tgl_lahir = ''; }
						if (data.pangkat_kode != '') { var pangkat_kode = data.pangkat_kode; } else { var pangkat_kode = ''; }
						if (data.pangkat != '') { var pangkat = data.pangkat; } else { var pangkat = ''; }
						if (data.jabatan != '') { var jabatan = data.jabatan; } else { var jabatan = ''; }
						if (data.telpon != '') { var telpon = data.telpon; } else { var telpon = '0'; }
						if (data.email != '') { var email = data.email; } else { var email = ''; }
						if (data.alamat != '') { var alamat = data.alamat; } else { var alamat = ''; }
						if (data.tmt_cpns != '') { var tmt_cpns = data.tmt_cpns; } else { var tmt_cpns = ''; }

						$('.gelar_depan').val(gelar_depan);
						if (nama != '') { $('.nama').val(capitalizeFirstLetter(nama)); }
						$('.gelar_belakang').val(gelar_belakang);
						if (tempat_lahir != '') { $('.tempat_lahir').val(capitalizeFirstLetter(tempat_lahir)); }
						$('.tgl_lahir').val(tgl_lahir);
						$('.golongan').val(pangkat_kode);
						if (pangkat != '') { $('.pangkat').val(capitalizeFirstLetter(pangkat)); }
						if (jabatan != '') { $('.jabatan_simpatik').val(capitalizeFirstLetter(jabatan)); }
						$('.mobile').val(telpon);
						$('.telp').val(telpon);
						$('.email').val(email);
						$('.alamat').val(alamat);
						$('.tmt_cpns').val(tmt_cpns);
					}, 500);
				}
			});
		});

		$('#inspektorat_id').on('change', function() {
			var unit_id = $(this).val();
			var html = '<option value="0">Pilih Bagian</option>';
			$.ajax({
				type: "POST",
				url : "<?php echo site_url('ewai/master/get_unit_bidang')?>",
				dataType: "json",
				data: {unit_id: unit_id},
				success: function(json){
					$.each(json, function(i, value) {
						html +='<option value="'+value.id+'">'+value.nama+'</option>';
					});
					$('#inspektorat_bidang_id').html(html);
				}
			});
		});

		$("#form-pegawai-add").on("submit", function(e) {
			var satker_id_internal = $('#satker_id_internal').val();
			var active_internal    = $('#active_internal').val();
			var satker_id_eksternal = $('#satker_id_eksternal').val();
			var active_eksternal    = $('#active_eksternal').val();

			var form     = $('#form-pegawai-add')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>ewai/master/pegawai_save';
			
			$.ajax({
				type: "POST",
				dataType: 'json',
				enctype: 'multipart/form-data',
				url: send_url,
				data: data,
				processData: false,
				contentType: false,
				cache: false,
				beforeSend: function() {
					$('.form-pegawai-add-loading').show(); 
					$('.form-pegawai-add-save').attr('disabled','disabled');
				},
				success: function (dt) {
					showToast(dt.msg, dt.status);

					if (dt.status == 'success') {
						loadContent(1, satker_id_internal, active_internal);
						loadContent(0, satker_id_eksternal, active_eksternal);
						$('#form_pegawai').modal('hide');
						$('.form-pegawai-add-loading').hide(); 
						$('.form-pegawai-add-save').prop('disabled', false);
					} else {
						$('.form-pegawai-add-loading').hide(); 
						$('.form-pegawai-add-save').prop('disabled', false);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>

<script type="text/javascript">
$(document).ready(function() {
    
    // Fungsi untuk mengecek dan menyembunyikan/menampilkan form Inspektorat
    function cekSatuanKerja() {
        // Ambil teks dari pilihan Satuan Kerja saat ini
        var selectedText = $('#auditee_id option:selected').text().trim().toUpperCase();
        
        // Daftar nama Satker yang diperbolehkan memunculkan form (Gunakan huruf KAPITAL semua agar presisi)
        var satkerKhusus = [
            'INSPEKTORAT I',
            'INSPEKTORAT II',
            'INSPEKTORAT JENDERAL',
            'SEKRETARIAT INSPEKTORAT JENDERAL'
        ];

        // Cek apakah teks yang dipilih ada di dalam daftar di atas
        if (satkerKhusus.includes(selectedText)) {
            $('#form-group-inspektorat').slideDown(); // Tampilkan form
        } else {
            $('#form-group-inspektorat').slideUp();   // Sembunyikan form
            
            // Opsional: Jika ingin otomatis mereset form inspektorat saat disembunyikan
            // $('#inspektorat_id').val('0').trigger('change');
            // $('#inspektorat_bidang_id').val('0').trigger('change');
        }
    }

    // 1. Jalankan fungsi saat halaman pertama kali dimuat 
    // (Sangat penting agar saat mode "Ubah Data", form otomatis muncul jika dari awal satkernya sudah Inspektorat)
    cekSatuanKerja();

    // 2. Jalankan fungsi setiap kali dropdown Satuan Kerja diubah (diklik)
    $('#auditee_id').on('change', function() {
        cekSatuanKerja();
    });

});
</script>

<style type="text/css">
	.format-st-selected {
		background: #ccffee !important;
		border: 1px solid green !important;
	}

	@media (min-width: 320px) and (max-width: 767px){
        .brand-image-logo {
            width:25%;
            margin-bottom:10px;
        }
    }

    @media (min-width: 768px) and (max-width: 1024px){
        .brand-image-logo {
            width:20%;
            margin-bottom:10px;
        }
    }

    @media (min-width: 1024px){
        .brand-image-logo {
            width:10%;
            margin-bottom:10px;
        }
    }

    .colorPrimary {
        color:#118eea;
    }

    .colorSecondary {
        color:#6889a6;
    }

	.ui-widget.ui-widget-content {
		z-index: 99999 !important;
	}
</style>
<?php
if ($surat_tugas->status == 0) {
	$status_st = 'Draft ST';
} else if ($surat_tugas->status == 1) {
	$status_st = 'Butuh Approval';
} else if ($surat_tugas->status == 2) {
	$status_st = 'Telah Disetujui';
} else if ($surat_tugas->status == 3) {
	$status_st = 'Telah Ditolak';
} else if ($surat_tugas->status == 4) {
	$status_st = 'Sedang Direvisi';
} else {
	$status_st = '-';
}

if ($header->start_date == $header->end_date) {
	$waktu_pelaksanaan = tanggal2($header->start_date);
} else {
	$waktu_pelaksanaan = tanggal2($header->start_date)." s/d ".tanggal2($header->end_date);
}

$link_st    = site_url().'api/api/surat_tugas/'.base64_encode($internal_id);
$invitation = "";
$invitation .= "*Job Alert!*\n";

$invitation .= "*Nomor ST* : ".$surat_tugas->nomor."\n";
$invitation .= "*Penanggungjawab Penugasan* : ".$header->satuan_kerja."\n";
$invitation .= "*Pelaksana* : (Daftar Nama Terlampir)\n";
$invitation .= "*Waktu Pelaksanaan* : ".$waktu_pelaksanaan."\n";
$invitation .= "*Link ST* : ".$link_st."\n";
$invitation .= "*Status* : ".$status_st."";
?>
<div class="row">
	<div class="col-sm-2">
		<div class="row">
			<div class="col-sm-12">
				<h6 class="fw800"><i class="fa fa-share-alt mr-2"></i> SHARE VIA WHATSAPP</h6>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto share-whatsapp" id="<?=$internal_id?>" title="Share Jadwal Penugasan"><i class="fa fa-whatsapp fa-lg mr-2 fw800 text-success"></i>Jadwal Penugasan <span class="ml-1 ffSystemUi fw800 dnone" id="timer-whatsapp"></span></button>
				</div>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto share-whatsapp-konfirmasi" id="<?=$internal_id?>" title="Share Konfirmasi Kehadiran"><i class="fa fa-whatsapp fa-lg mr-2 fw800 text-success"></i>Konfirmasi Kehadiran <span class="ml-1 ffSystemUi fw800 dnone" id="timer-whatsapp-konfirmasi"></span></button>
				</div>
				<?php
				if ($header->survey == 1 && $file_laporan) {
					?>
					<div class="form-group">
						<button type="button" class="btn btn-sm btn-action btn-block ffRoboto share-whatsapp-survey" id="<?=$internal_id?>" title="Share Survey Pengawasan Auditee"><i class="fa fa-whatsapp fa-lg mr-2 fw800 text-success"></i>Survey Pengawasan Auditee <span class="ml-1 ffSystemUi fw800 dnone" id="timer-whatsapp-survey"></span></button>
					</div>
					<?php
				}
				?>
				<h6 class="fw800"><i class="fa fa-dot-circle-o mr-2"></i> ACTION DAFTAR HADIR</h6>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto daftar-hadir" id="<?=$internal_id?>" title="Kelola Daftar Hadir">Kelola Daftar Hadir <span class="badge badge-danger">New</span></button>
				</div>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto manage-seminarkit" id="<?=$internal_id?>" title="Kelola Seminar Kit">Kelola Seminar Kit <span class="badge badge-danger">New</span></button>
				</div>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto rekap-presensi" id="<?=$internal_id?>" title="Rekap Presensi">Rekap Presensi <span class="badge badge-danger">New</span></button>
				</div>
				<h6 class="fw800"><i class="fa fa-file-text-o mr-2"></i> ACTION ST</h6>
				<?php
				if ($this->auth->user_id() == 582 || $this->auth->user_id() == 1 || $this->auth->role_id() == 8) {
					?>
					<div class="form-group">
						<button type="button" class="btn btn-sm btn-action btn-block ffRoboto d-flex justify-content-center align-items-center" id="<?=$internal_id?>" title="Database TL">
							Database TL
							<div class="custom-control custom-switch ml-2">
								<input type="checkbox" class="custom-control-input" id="database-tl" <?php if ($header->database_tl == 1) { echo 'checked'; } ?>>
								<label class="custom-control-label database-tl" for="database-tl"><?php if ($header->database_tl == 1) { echo ''; } else { echo ''; } ?></label>
							</div>
						</button>
					</div>
					<?php
				}
				?>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto d-flex justify-content-center align-items-center" id="<?=$internal_id?>" title="Dokumen Pengawasan">
						Dokumen Pengawasan
						<div class="custom-control custom-switch ml-2">
							<input type="checkbox" class="custom-control-input" id="dokumen-pengawasan" <?php if ($header->pengawasan == 1) { echo 'checked'; } ?>>
							<label class="custom-control-label dokumen-pengawasan" for="dokumen-pengawasan"><?php if ($header->pengawasan == 1) { echo ''; } else { echo ''; } ?></label>
						</div>
					</button>
				</div>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto d-flex justify-content-center align-items-center" id="<?=$internal_id?>" title="Database TL">
						Survey Pengawasan
						<div class="custom-control custom-switch ml-2">
							<input type="checkbox" class="custom-control-input" id="survey-pengawasan" <?php if ($header->survey == 1) { echo 'checked'; } ?>>
							<label class="custom-control-label survey-pengawasan" for="survey-pengawasan"><?php if ($header->survey == 1) { echo ''; } else { echo ''; } ?></label>
						</div>
					</button>
				</div>
				<div class="form-group">
					<textarea class="form-control" id="myInvitation" rows="5" style="position: fixed;left: -10000px;"><?=$invitation?></textarea>
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto kelola-st" id="<?=$internal_id?>" title="Kelola Surat Tugas">Kelola Surat Tugas</button>
				</div>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto tambah-peserta" id="<?=$internal_id?>" title="Kelola Peserta"><?php if (!$list_peserta) { echo '<i class="fa fa-info-circle text-danger mr-1" title="Peserta Belum Tersedia"></i>'; } ?>Kelola Peserta<?php if ($list_peserta) { echo ' ('.COUNT($list_peserta).')'; } ?></button>
				</div>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto daftar-konfirmasi" id="<?=$internal_id?>" title="Daftar Konfirmasi Kehadiran">Daftar Konfirmasi Kehadiran</button>
				</div>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto mapping-perencanaan-anggaran" id="<?=$internal_id?>" title="Mapping Perencanaan Anggaran"><?php if (!$cek_anggaran) { echo '<i class="fa fa-info-circle text-danger mr-1" title="Rencana Anggaran Belum Dimapping"></i>'; } ?>Mapping Perencanaan Anggaran</button>
				</div>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto mapping-perencanaan-kerja" id="<?=$internal_id?>" title="Mapping PKPT/PKPP"><?php if (!$pk) { echo '<i class="fa fa-info-circle text-danger mr-1" title="Surat Tugas Tidak Berbasis PKPT/PKPP"></i>'; } ?>Mapping PKPT/PKPP</button>
				</div>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto mapping-tanggal-peserta" id="<?=$internal_id?>" title="Mapping Tanggal & Lokasi Peserta">Mapping Tanggal & Lokasi Peserta</button>
				</div>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto mapping-anggaran-peserta" id="<?=$internal_id?>" title="Mapping Anggaran Acara">Mapping Anggaran Peserta</button>
				</div>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto mapping-susunan-acara" id="<?=$internal_id?>" title="Kelola Susunan Acara">Kelola Susunan Acara</button>
				</div>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto mapping-ruangan-peserta" id="<?=$internal_id?>" title="Mapping Urutan &  Ruangan Peserta">Mapping Urutan &  Ruangan Peserta</button>
				</div>
				<h6 class="fw800"><i class="fas fa-link mr-2"></i> ACTION LAMPIRAN</h6>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto add-lampiran" id="<?=$internal_id?>:SURAT PENUGASAN" title="Unggah Surat Tugas TTE">Unggah Surat Tugas TTE</button>
				</div>
				<?php
				if ($header->tipe_id == 1) {
					?>
					<div class="form-group">
						<button type="button" class="btn btn-sm btn-action btn-block ffRoboto add-lampiran" id="<?=$internal_id?>:BUKTI SERAH TERIMA" title="Unggah Bukti Serah Terima">Unggah Bukti Serah Terima</button>
					</div>
					<?php
				} else {
					?>
					<div class="form-group">
						<button type="button" class="btn btn-sm btn-action btn-block ffRoboto add-lampiran" id="<?=$internal_id?>:LAPORAN PENUGASAN" title="Unggah Laporan Final">Unggah Laporan Final</button>
					</div>
					<div class="form-group">
						<button type="button" class="btn btn-sm btn-action btn-block ffRoboto add-lampiran" id="<?=$internal_id?>:DRAFT LAPORAN PENUGASAN" title="Unggah Draft Laporan">Unggah Draft Laporan</button>
					</div>
					<div class="form-group">
						<button type="button" class="btn btn-sm btn-action btn-block ffRoboto add-lampiran" id="<?=$internal_id?>:NOTULA" title="Unggah Notula">Unggah Notula</button>
					</div>
					<div class="form-group">
						<button type="button" class="btn btn-sm btn-action btn-block ffRoboto add-lampiran" id="<?=$internal_id?>:UNDANGAN" title="Unggah Undangan">Unggah Undangan</button>
					</div>
					<?php
				}
				?>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto add-lampiran" id="<?=$internal_id?>:BAHAN NARASUMBER" title="Unggah Data Dukung Narasumber">Unggah Data Dukung Narasumber</button>
				</div>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto add-lampiran" id="<?=$internal_id?>:DAFTAR HADIR" title="Unggah Daftar Hadir">Unggah Daftar Hadir</button>
				</div>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto add-lampiran" id="<?=$internal_id?>:FILE PENDUKUNG PENUGASAN" title="Unggah Pendukung Lainnya">Unggah Pendukung Lainnya</button>
				</div>
				<h6 class="fw800"><i class="fa fa-gears mr-2"></i> ACTION FORMAT ST</h6>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto <?php if ($header->format_st == 7 || $header->format_st == 8) { echo 'format-st-selected'; } else { echo 'change-format'; } ?>" id="<?=$internal_id?>:8:Format Surat Tugas Baru" title="Format Surat Tugas Baru"><?php if ($header->format_st == 7 || $header->format_st == 8) { echo '<i class="fa fa-check-circle text-success mr-2"></i>'; } ?>Format Surat Tugas Baru</button>
				</div>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto <?php if ($header->format_st != 1) { echo 'change-format'; } else { echo 'format-st-selected'; } ?>" id="<?=$internal_id?>:1:Format Surat Tugas I" title="Format Surat Tugas I"><?php if ($header->format_st == 1) { echo '<i class="fa fa-check-circle text-success mr-2"></i>'; } ?>Format Surat Tugas I</button>
				</div>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto <?php if ($header->format_st != 2) { echo 'change-format'; } else { echo 'format-st-selected'; } ?>" id="<?=$internal_id?>:2:Format Surat Tugas II" title="Format Surat Tugas II"><?php if ($header->format_st == 2) { echo '<i class="fa fa-check-circle text-success mr-2"></i>'; } ?>Format Surat Tugas II</button>
				</div>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto <?php if ($header->format_st != 3) { echo 'change-format'; } else { echo 'format-st-selected'; } ?>" id="<?=$internal_id?>:3:Format Surat Tugas III" title="Format Surat Tugas III"><?php if ($header->format_st == 3) { echo '<i class="fa fa-check-circle text-success mr-2"></i>'; } ?>Format Surat Tugas III</button>
				</div>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto <?php if ($header->format_st != 5) { echo 'change-format'; } else { echo 'format-st-selected'; } ?>" id="<?=$internal_id?>:5:Format Surat Tugas IV" title="Format Surat Tugas IV"><?php if ($header->format_st == 5) { echo '<i class="fa fa-check-circle text-success mr-2"></i>'; } ?>Format Surat Tugas IV</button>
				</div>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto <?php if ($header->format_st != 4) { echo 'change-format'; } else { echo 'format-st-selected'; } ?>" id="<?=$internal_id?>:4:Format Surat Tugas Lembur" title="Format Surat Tugas Lembur"><?php if ($header->format_st == 4) { echo '<i class="fa fa-check-circle text-success mr-2"></i>'; } ?>Format Surat Tugas Lembur</button>
				</div>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto <?php if ($header->format_st != 6) { echo 'change-format'; } else { echo 'format-st-selected'; } ?>" id="<?=$internal_id?>:6:Format Surat Tugas Belajar" title="Format Surat Tugas Belajar"><?php if ($header->format_st == 6) { echo '<i class="fa fa-check-circle text-success mr-2"></i>'; } ?>Format Surat Tugas Belajar</button>
				</div>
				<h6 class="fw800"><i class="fa fa-gears mr-2"></i> FORMAT ST TAMBAHAN</h6>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto <?php if ($header->format_st_gelar != 0) { echo 'change-format-gelar'; } else { echo 'format-st-selected'; } ?>" id="<?=$internal_id?>:0:Format ST Tanpa Gelar" title="Format ST Tanpa Gelar"><?php if ($header->format_st_gelar == 0) { echo '<i class="fa fa-check-circle text-success mr-2"></i>'; } ?>Format ST Tanpa Gelar</button>
				</div>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto <?php if ($header->format_st_gelar != 1) { echo 'change-format-gelar'; } else { echo 'format-st-selected'; } ?>" id="<?=$internal_id?>:1:Format ST Dengan Gelar" title="Format ST Dengan Gelar"><?php if ($header->format_st_gelar == 1) { echo '<i class="fa fa-check-circle text-success mr-2"></i>'; } ?>Format ST Dengan Gelar</button>
				</div>
				<hr class="hr-dash">
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto <?php if ($header->format_st_peran != 0) { echo 'change-format-peran'; } else { echo 'format-st-selected'; } ?>" id="<?=$internal_id?>:0:Format ST Tanpa Peran" title="Format ST Tanpa Peran"><?php if ($header->format_st_peran == 0) { echo '<i class="fa fa-check-circle text-success mr-2"></i>'; } ?>Format ST Tanpa Peran</button>
				</div>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto <?php if ($header->format_st_peran != 1) { echo 'change-format-peran'; } else { echo 'format-st-selected'; } ?>" id="<?=$internal_id?>:1:Format ST Dengan Peran" title="Format ST Dengan Peran"><?php if ($header->format_st_peran == 1) { echo '<i class="fa fa-check-circle text-success mr-2"></i>'; } ?>Format ST Dengan Peran</button>
				</div>
			</div>
		</div>
	</div>
	<div class="col-sm-10">
		<div class="space-formulir">
			<div class="row">
				<div class="col-sm-5">
					<h6 class="fw800">
						<span><i class="fa fa-angle-double-right"></i> Rincian Penugasan</span>
						<span class="float-right">
							<?php
							$tanggal_awal  = date('j', strtotime($header->start_date));
							$tanggal_akhir = date('j', strtotime($header->end_date));
							$bulan_awal    = date('M', strtotime($header->start_date));
							$bulan_akhir   = date('M', strtotime($header->end_date));
							$tahun_awal    = date('Y', strtotime($header->start_date));
							$tahun_akhir   = date('Y', strtotime($header->end_date));

							if ($header->start_date != $header->end_date) {
								if ($bulan_awal != $bulan_akhir) {
									echo "<b>".$tanggal_awal." ".$bulan_awal." - ".$tanggal_akhir." ".$bulan_akhir." ".$tahun_akhir."</b>";
								} else {
									echo "<b>".$tanggal_awal." - ".$tanggal_akhir." ".$bulan_awal." ".$tahun_akhir."</b>";
								}
							} else {
								echo "<b>".$tanggal_awal." ".$bulan_awal." ".$tahun_awal."</b>";
							}
							?>
						</span>
					</h6>
					<div class="form-group">
						<table class="table mb-0 fs14">
							<tr class="cpointer">
								<td width="15%"><div class="fw800 ffRoboto"><?=$header->tim_kerja?></div></td>
								<td>
									<?php
									if ($lokasi)
									{
										foreach ($lokasi as $row_lokasi)
										{
											if ($header->jenis_perjadin == 1)
											{
												?>
												<span class="badge badge-default mr-2">
													<i class="ion-android-pin"></i> <?=$row_lokasi->negara_nama?>
												</span>
												<?php
											}
											else
											{
												?>
												<span class="badge badge-default mr-2">
													<i class="ion-android-pin"></i> <?=$row_lokasi->provinsi_nama?><?php if ($row_lokasi->kota_nama != '') { echo ", ".$row_lokasi->kota_nama; } ?>
												</span>
												<?php
											}
										}
									}
									?>
									<?php if ($header->tipe_penugasan != '') { echo "<span class='badge badge-default mr-2'>".$header->tipe_penugasan."</span>"; } ?>
									<?php if ($header->sub_tipe_penugasan != '') { echo "<b class='fw600'>".$header->sub_tipe_penugasan."</b>  -  "; } ?>
									<?php if ($header->judul != '') { echo "<span class='fw200 ffRoboto'>".$header->judul."</span>"; } else { echo "<span class='fw200 ffRoboto'>Judul belum diisi</span>"; } ?>
								</td>
							</tr>
						</table>
					</div>
					<?php
					if ($header->tipe_id != 5) {
						?>
						<h6 class="fw800">
							<span><i class="fa fa-angle-double-right"></i> Pelaksanaan Pengawasan</span>
						</h6>

						<div class="form-group">
							<div class="space-surat-tugas-pelaksanaan"></div>
						</div>
						<?php
					}
					?>
					<h6 class="fw800">
						<span><i class="fa fa-angle-double-right"></i> Referensi PKPT / PKPP</span>
					</h6>

					<div class="form-group">
						<div class="space-surat-tugas-perencanaan"></div>
					</div>

					<h6 class="fw800">
						<span><i class="fa fa-angle-double-right"></i> Perencanaan & Realisasi Anggaran</span>
						<span class="float-right">
							<?php if ($header->jenis_anggaran == 1) { echo "<span class='fw800 badge badge-default bg-white'><i class='fa fa-money mr-1'></i> Anggaran ITJEN</span>"; } else if ($header->jenis_anggaran == 2) { echo "<span class='fw800 badge badge-default bg-white'><i class='fa fa-money mr-1'></i> Anggaran Non ITJEN</span>"; } else { echo "<span class='fw800 badge badge-default bg-white'><i class='fa fa-money mr-1'></i> Tanpa Anggaran</span>"; } ?>
						</span>
					</h6>

					<div class="form-group">
						<div class="space-surat-tugas-perbandingan-anggaran"></div>
					</div>

					<h6 class="fw800">
						<span><i class="fa fa-angle-double-right"></i> Lampiran</span>
					</h6>
					<div class="form-group mb-0">
						<div class="space-surat-tugas-lampiran"></div>
					</div>

					<h6 class="fw800">
						<span><i class="fa fa-angle-double-right"></i> Log Histori</span>
					</h6>
					<div class="form-group">
						<div class="space-surat-tugas-histori"></div>
					</div>
				</div>
				<div class="col-sm-7">
					<div class="space-surat-tugas"></div>
				</div>
			</div>
		</div>
	</div>
</div>
<input type="hidden" name="internal_id" class="internal_id" value="<?=$internal_id?>">
<input type="hidden" name="status_st" class="status_st" value="<?=$surat_tugas->status?>">
<script type="text/javascript">
	function copyClipboard() {
		const Toast = Swal.mixin({
			toast: true,
			position: 'left-top',
			showConfirmButton: false,
			timer: 3000
		});

		var copyText = document.getElementById("myInvitation");
		/* Select the text field */
		copyText.select();
		copyText.setSelectionRange(0, 99999); /* For mobile devices */
		/* Copy the text inside the text field */
		document.execCommand("copy");
		/* Alert the copied text */
		Toast.fire({
			icon: 'info',
			title: 'Invitation Has Been Copied!'
		});
	}

	function loadSuratTugas(internal_id) {
		$.ajax({
			url: '<?php echo site_url();?>audit/manajemen/surat_tugas_output/'+btoa(internal_id),
			dataType: 'html',
			beforeSend: function() {
				placeholderSuratTugas('space-surat-tugas');
			},
			success: function(dt) {
				setTimeout(function() {
					$('.space-surat-tugas').html(dt);
				}, 1000);
			}
		});
	}

	function loadSuratTugasLampiran(internal_id, kategori) {
		$.ajax({
			url: '<?php echo site_url();?>audit/manajemen/surat_tugas_lampiran/'+btoa(internal_id)+'/'+btoa(kategori),
			dataType: 'html',
			beforeSend: function() {
				placeholderListLampiran('space-surat-tugas-lampiran');
			},
			success: function(dt) {
				setTimeout(function() {
					$('.space-surat-tugas-lampiran').html(dt);
				}, 1000);
			}
		});
	}

	function loadSuratTugasPelaksanaan(internal_id) {
		$.ajax({
			url: '<?php echo site_url();?>audit/manajemen/surat_tugas_pelaksanaan/'+btoa(internal_id),
			dataType: 'html',
			beforeSend: function() {
				placeholderListLampiran('space-surat-tugas-pelaksanaan');
			},
			success: function(dt) {
				setTimeout(function() {
					$('.space-surat-tugas-pelaksanaan').html(dt);
				}, 1000);
			}
		});
	}

	function loadSuratTugasPerencanaan(internal_id) {
		$.ajax({
			url: '<?php echo site_url();?>audit/manajemen/surat_tugas_perencanaan/'+btoa(internal_id),
			dataType: 'html',
			beforeSend: function() {
				placeholderListLampiran('space-surat-tugas-perencanaan');
			},
			success: function(dt) {
				setTimeout(function() {
					$('.space-surat-tugas-perencanaan').html(dt);
				}, 1000);
			}
		});
	}

	function loadSuratTugasPerbandinganAnggaran(internal_id) {
		$.ajax({
			url: '<?php echo site_url();?>audit/manajemen/surat_tugas_perbandingan_anggaran/'+btoa(internal_id),
			dataType: 'html',
			beforeSend: function() {
				placeholderListLampiran('space-surat-tugas-perbandingan-anggaran');
			},
			success: function(dt) {
				setTimeout(function() {
					$('.space-surat-tugas-perbandingan-anggaran').html(dt);
				}, 1000);
			}
		});
	}

	function loadSuratTugasHistori(internal_id) {
		$.ajax({
			url: '<?php echo site_url();?>audit/manajemen/surat_tugas_histori/'+btoa(internal_id),
			dataType: 'html',
			beforeSend: function() {
				placeholderListLampiran('space-surat-tugas-histori');
			},
			success: function(dt) {
				setTimeout(function() {
					$('.space-surat-tugas-histori').html(dt);
				}, 1000);
			}
		});
	}

	function placeholderListLampiran(id_content) {
		var loading = '';
		loading += '<div class="col-sm-12 px-0 py-0">';
		loading += '<div class="ph-item border-none m-0 p-0">';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';
		$("."+id_content+"").html(loading);
	}

	function placeholderSuratTugas(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12 px-0 pt-4 pb-2">';
		loading += '<div class="ph-item m-0 p-0 pt-4">';

		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row" style="justify-content: center;">';
		loading += '<div class="ph-col-2 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row" style="justify-content: center;">';
		loading += '<div class="ph-col-6 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row" style="justify-content: center;">';
		loading += '<div class="ph-col-4 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<br><br><br>';

		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';

		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';

		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';
		$("."+id_content+"").html(loading);
	}

	function loadDaftarHadir(internal_id) {
		$.ajax({
			url: '<?php echo site_url();?>audit/manajemen/daftar_hadir_list/'+btoa(internal_id),
			dataType: 'html',
			beforeSend: function() {
				placeholderListLampiran('space-formulir');
			},
			success: function(dt) {
				setTimeout(function() {
					$('.space-formulir').html(dt);
				}, 500);
			}
		});
	}

	function loadSeminarKit(internal_id) {
		$.ajax({
			url: '<?php echo site_url();?>audit/manajemen/seminarkit_list/'+btoa(internal_id),
			dataType: 'html',
			beforeSend: function() {
				placeholderListLampiran('space-formulir');
			},
			success: function(dt) {
				setTimeout(function() {
					$('.space-formulir').html(dt);
				}, 500);
			}
		});
	}

	function loadPresensi(internal_id) {
		$.ajax({
			url: '<?php echo site_url();?>audit/manajemen/presensi_list/'+btoa(internal_id),
			dataType: 'html',
			beforeSend: function() {
				placeholderListLampiran('space-formulir');
			},
			success: function(dt) {
				setTimeout(function() {
					$('.space-formulir').html(dt);
				}, 500);
			}
		});
	}

	function loadFormShareWhatsApp(internal_id) {
		$.ajax({
			url: '<?php echo site_url();?>audit/manajemen/surat_tugas_share_wa/'+btoa(internal_id),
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
	}

	function loadFormShareWhatsAppKonfirmasi(internal_id) {
		$.ajax({
			url: '<?php echo site_url();?>audit/manajemen/surat_tugas_konfirmasi_share_wa/'+btoa(internal_id),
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
	}

	function loadFormShareWhatsAppSurvey(internal_id) {
		$.ajax({
			url: '<?php echo site_url();?>audit/manajemen/surat_tugas_survey_share_wa/'+btoa(internal_id),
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
	}

	function setTimerShareWhatsApp() {
		$('#timer-whatsapp').show();
		$('.share-whatsapp').attr('disabled','disabled');
        var display = document.querySelector('#timer-whatsapp');
		var timer   = 60, seconds;
		var intervalId;
		intervalId  = setInterval(function () {
			seconds = parseInt(timer % 60, 10);
			seconds = seconds < 10 ? "[0" + seconds +"]" : "["+seconds+"]";
			display.textContent = seconds;
			if (--timer < 0) {
				clearInterval(intervalId);
				$('.share-whatsapp').prop('disabled', false);
				$('#timer-whatsapp').hide();
			}
		}, 1000);
	}

	function setTimerShareWhatsAppKonfirmasi() {
		$('#timer-whatsapp-konfirmasi').show();
		$('.share-whatsapp-konfirmasi').attr('disabled','disabled');
        var display = document.querySelector('#timer-whatsapp-konfirmasi');
		var timer   = 60, seconds;
		var intervalId;
		intervalId  = setInterval(function () {
			seconds = parseInt(timer % 60, 10);
			seconds = seconds < 10 ? "[0" + seconds +"]" : "["+seconds+"]";
			display.textContent = seconds;
			if (--timer < 0) {
				clearInterval(intervalId);
				$('.share-whatsapp-konfirmasi').prop('disabled', false);
				$('#timer-whatsapp-konfirmasi').hide();
			}
		}, 1000);
	}

	function setTimerShareWhatsAppSurvey() {
		$('#timer-whatsapp-survey').show();
		$('.share-whatsapp-survey').attr('disabled','disabled');
        var display = document.querySelector('#timer-whatsapp-survey');
		var timer   = 60, seconds;
		var intervalId;
		intervalId  = setInterval(function () {
			seconds = parseInt(timer % 60, 10);
			seconds = seconds < 10 ? "[0" + seconds +"]" : "["+seconds+"]";
			display.textContent = seconds;
			if (--timer < 0) {
				clearInterval(intervalId);
				$('.share-whatsapp-survey').prop('disabled', false);
				$('#timer-whatsapp-survey').hide();
			}
		}, 1000);
	}

	function loadFormPenugasan(internal_id) {
		$.ajax({
			url: '<?php echo site_url();?>audit/manajemen/surat_tugas_form/'+btoa(internal_id),
			dataType: 'html',
			beforeSend: function() {
				placeholderListLampiran('space-formulir');
			},
			success: function(dt) {
				setTimeout(function() {
					$('.space-formulir').html(dt);
				}, 1000);
			}
		});
	}

	function loadFormPeserta(internal_id) {
		$.ajax({
			url: '<?php echo site_url();?>audit/manajemen/surat_tugas_form_peserta/'+btoa(internal_id),
			dataType: 'html',
			beforeSend: function() {
				placeholderListLampiran('space-formulir');
			},
			success: function(dt) {
				$('.space-formulir').html(dt);
			}
		});
	}

	function loadFormKonfirmasiKehadiran(internal_id) {
		$.ajax({
			url: '<?php echo site_url();?>audit/manajemen/surat_tugas_konfirmasi_list/'+btoa(internal_id),
			dataType: 'html',
			beforeSend: function() {
				placeholderListLampiran('space-formulir');
			},
			success: function(dt) {
				$('.space-formulir').html(dt);
			}
		});
	}

	function loadFormPesertaTanggal(internal_id) {
		$.ajax({
			url: '<?php echo site_url();?>audit/manajemen/surat_tugas_mapping_peserta/'+btoa(internal_id),
			dataType: 'html',
			beforeSend: function() {
				placeholderListLampiran('space-formulir');
			},
			success: function(dt) {
				$('.space-formulir').html(dt);
			}
		});
	}

	function loadFormPesertaAnggaran(internal_id) {
		$.ajax({
			url: '<?php echo site_url();?>audit/manajemen/surat_tugas_mapping_peserta_anggaran/'+btoa(internal_id),
			dataType: 'html',
			beforeSend: function() {
				placeholderListLampiran('space-formulir');
			},
			success: function(dt) {
				$('.space-formulir').html(dt);
			}
		});
	}

	function loadFormSusunanAcara(internal_id) {
		$.ajax({
			url: '<?php echo site_url();?>audit/manajemen/surat_tugas_susunan_acara/'+btoa(internal_id),
			dataType: 'html',
			beforeSend: function() {
				placeholderListLampiran('space-formulir');
			},
			success: function(dt) {
				$('.space-formulir').html(dt);
			}
		});
	}

	function loadFormPesertaRuangan(internal_id) {
		$.ajax({
			url: '<?php echo site_url();?>audit/manajemen/surat_tugas_mapping_peserta_ruangan/'+btoa(internal_id),
			dataType: 'html',
			beforeSend: function() {
				placeholderListLampiran('space-formulir');
			},
			success: function(dt) {
				$('.space-formulir').html(dt);
			}
		});
	}

	function loadFormPerencanaanAnggaran(internal_id) {
		$.ajax({
			url: '<?php echo site_url();?>audit/manajemen/surat_tugas_perencanaan_anggaran/'+btoa(internal_id),
			dataType: 'html',
			beforeSend: function() {
				placeholderListLampiran('space-formulir');
			},
			success: function(dt) {
				$('.space-formulir').html(dt);
			}
		});
	}

	function loadFormPerencanaanMapping(internal_id, pelaksana_id, pelaksana_bidang_id, tahun) {
		$.ajax({
			url: '<?php echo site_url();?>audit/manajemen/surat_tugas_mapping_perencanaan/'+btoa(internal_id)+'/'+btoa(pelaksana_id)+'/'+btoa(pelaksana_bidang_id)+'/'+btoa(tahun),
			dataType: 'html',
			beforeSend: function() {
				placeholderListLampiran('space-formulir');
			},
			success: function(dt) {
				$('.space-formulir').html(dt);
			}
		});
	}

	function loadSuratTugasReminder() {
		var internal_id = $('.internal_id').val();
		$.ajax({
			url: '<?php echo site_url();?>audit/manajemen/surat_tugas_reminder/'+btoa(internal_id),
			dataType: 'html',
			success: function(dt) {
				$('.space-reminder').html(dt);
			}
		});
	}

	function loadSuratTugasButton() {
		var internal_id = $('.internal_id').val();
		var status_st   = $('.status_st').val();
		if (status_st != '') {
			if (status_st == '0') {
				$('.space-save-st').show();
				$('.space-delete-surat-tugas').show();
				$('.space-ajukan-st').show();
				$('.space-terima-st').hide();
				$('.space-tolak-st').hide();
				$('.space-unlock-st').hide();
				$('.space-ajukan-spd').hide();
				$('.status-surat-tugas').html('Draft Surat Tugas');
			} else if (status_st == '1') {
				$('.space-save-st').hide();
				$('.space-delete-surat-tugas').hide();
				$('.space-ajukan-st').hide();
				<?php
				if ($surat_tugas->auditor_id_ttd == $user_auditor->id || $this->auth->role_id() == 1) {
					?>
					$('.space-terima-st').show();
					$('.space-tolak-st').show();
					<?php
				} else {
					?>
					$('.space-terima-st').hide();
					$('.space-tolak-st').hide();
					<?php
				}
				?>
				$('.space-unlock-st').show();
				$('.space-ajukan-spd').hide();
				$('.status-surat-tugas').html('Menunggu Persetujuan');
			} else if (status_st == '2') {
				$('.space-save-st').hide();
				$('.space-delete-surat-tugas').hide();
				$('.space-ajukan-st').hide();
				$('.space-terima-st').hide();
				$('.space-tolak-st').hide();
				$('.space-unlock-st').show();
				<?php
				if ($cek_spd) {
					?>
					$('.space-ajukan-spd').show();
					<?php
				} else {
					?>
					$('.space-ajukan-spd').hide();
					<?php
				}
				?>
				$('.status-surat-tugas').html('Telah Disetujui');
			} else if (status_st == '3') {
				$('.space-save-st').show();
				$('.space-delete-surat-tugas').show();
				$('.space-ajukan-st').show();
				$('.space-terima-st').hide();
				$('.space-tolak-st').hide();
				$('.space-unlock-st').hide();
				$('.space-ajukan-spd').hide();
				$('.status-surat-tugas').html('Telah Ditolak');
			} else if (status_st == '4') {
				$('.space-save-st').show();
				$('.space-delete-surat-tugas').show();
				$('.space-ajukan-st').show();
				$('.space-terima-st').hide();
				$('.space-tolak-st').hide();
				$('.space-unlock-st').hide();
				$('.space-ajukan-spd').hide();
				$('.status-surat-tugas').html('Draft Surat Tugas - Unlock');
			} else {
				$('.space-save-st').show();
				$('.space-delete-surat-tugas').show();
				$('.space-ajukan-st').show();
				$('.space-terima-st').show();
				$('.space-tolak-st').show();
				$('.space-unlock-st').show();
				$('.space-ajukan-spd').hide();
				$('.status-surat-tugas').html('Draft Surat Tugas');
			}
		} else {
			if (internal_id != '') {
				$('.space-save-st').show();
				$('.space-delete-surat-tugas').show();
				$('.space-ajukan-st').show();
				$('.space-terima-st').hide();
				$('.space-tolak-st').hide();
				$('.space-unlock-st').hide();
				$('.space-ajukan-spd').hide();
				$('.status-surat-tugas').html('Draft Surat Tugas');
			} else {
				$('.space-save-st').hide();
				$('.space-delete-surat-tugas').hide();
				$('.space-ajukan-st').hide();
				$('.space-terima-st').hide();
				$('.space-tolak-st').hide();
				$('.space-unlock-st').hide();
				$('.space-ajukan-spd').hide();
				$('.status-surat-tugas').html('Draft Surat Tugas');
			}
		}

		<?php
		if ($this->auth->user_id() == 582) {
			?>
			$('.space-delete-surat-tugas').show();
			<?php
		}
		?>
	}

	function selectedSuratTugasButton(kelas) {
		$('.kelola-st').removeClass("format-st-selected");
		$('.tambah-peserta').removeClass("format-st-selected");
		$('.daftar-hadir').removeClass("format-st-selected");
		$('.manage-seminarkit').removeClass("format-st-selected");
		$('.rekap-presensi').removeClass("format-st-selected");
		$('.daftar-konfirmasi').removeClass("format-st-selected");
		$('.mapping-perencanaan-anggaran').removeClass("format-st-selected");
		$('.mapping-perencanaan-kerja').removeClass("format-st-selected");
		$('.mapping-tanggal-peserta').removeClass("format-st-selected");
		$('.mapping-anggaran-peserta').removeClass("format-st-selected");
		$('.mapping-susunan-acara').removeClass("format-st-selected");
		$('.mapping-ruangan-peserta').removeClass("format-st-selected");
		$('.'+kelas).addClass("format-st-selected");
	}

	function checkSuratTugasButton() {
		var hasil 	  = false;
		var status_st = $('.status_st').val();
		if (status_st == '0') {
			hasil = true;
		} else if (status_st == '1') {
			hasil = false;
		} else if (status_st == '2') {
			hasil = false;
		} else if (status_st == '3') {
			hasil = true;
		} else if (status_st == '4') {
			hasil = true;
		} else {
			hasil = true;
		}

		<?php
		if ($this->auth->user_id() == 582) {
			?>
			hasil = true;
			<?php
		}
		?>

		return hasil;
	}

	function checkSuratTugasShare() {
		var hasil 	      = false;
		var today 		  = "<?=date('Y-m-d')?>";
		var tanggal_mulai = "<?=$header->start_date?>";
		if (tanggal_mulai >= today) {
			hasil = true;
		} else {
			hasil = false;
		}
		
		<?php
		if ($this->auth->user_id() == 582) {
			?>
			hasil = true;
			<?php
		}
		?>

		return hasil;
	}

	function validateDokumenPengawasan() {
		if (document.getElementById('dokumen-pengawasan').checked) {
			changeStatusPengawasan(1);
		} else {
			changeStatusPengawasan(0);
		}
	}

	function validateDatabaseTl() {
		if (document.getElementById('database-tl').checked) {
			changeStatusDatabaseTl(1);
		} else {
			changeStatusDatabaseTl(0);
		}
	}

	function validateSurveyPengawasan() {
		if (document.getElementById('survey-pengawasan').checked) {
			changeStatusSurvey(1);
		} else {
			changeStatusSurvey(0);
		}
	}

	function changeStatusPengawasan(pengawasan) {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$.ajax({
			type: 'POST',
			url: '<?php echo site_url(); ?>audit/manajemen/surat_tugas_pengawasan_change',
			dataType: 'json',
			data: {
				internal_id: '<?=$internal_id?>', 
				pengawasan: pengawasan, 
			},
			success: function (dt) {
				setTimeout(function(){ 
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});
				}, 500);
			}
		});
	}

	function changeStatusDatabaseTl(database_tl) {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$.ajax({
			type: 'POST',
			url: '<?php echo site_url(); ?>audit/manajemen/surat_tugas_database_tl_change',
			dataType: 'json',
			data: {
				internal_id: '<?=$internal_id?>', 
				database_tl: database_tl, 
			},
			success: function (dt) {
				setTimeout(function(){ 
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});
				}, 500);
			}
		});
	}

	function changeStatusSurvey(survey) {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$.ajax({
			type: 'POST',
			url: '<?php echo site_url(); ?>audit/manajemen/surat_tugas_survey_change',
			dataType: 'json',
			data: {
				internal_id: '<?=$internal_id?>', 
				survey: survey, 
			},
			success: function (dt) {
				setTimeout(function(){ 
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});
				}, 500);
			}
		});
	}

	$(document).ready(function () {
		loadSuratTugasReminder();
		loadSuratTugasButton();
		loadSuratTugas('<?=$internal_id?>');
		loadSuratTugasLampiran('<?=$internal_id?>', 'SURAT PENUGASAN');
		loadSuratTugasPerencanaan('<?=$internal_id?>');
		loadSuratTugasPerbandinganAnggaran('<?=$internal_id?>');
		loadSuratTugasHistori('<?=$internal_id?>');
		<?php
		if ($header->tipe_id != 5) {
			?>
			loadSuratTugasPelaksanaan('<?=$internal_id?>');
			<?php
		}
		?>

		const Toast = Swal.mixin({
			toast: true,
			position: 'top-center',
			showConfirmButton: false,
			timer: 3000
		});

		setTimeout(function() {
			$('html, body').animate({scrollTop:0},500);
		}, 1000);

		<?php
		if ($this->auth->user_id() == 582 || $this->auth->user_id() == 1 || $this->auth->role_id() == 8) {
			?>
			document.getElementById('database-tl').addEventListener('change', validateDatabaseTl);
			<?php
		}
		?>

		document.getElementById('survey-pengawasan').addEventListener('change', validateSurveyPengawasan);
		document.getElementById('dokumen-pengawasan').addEventListener('change', validateDokumenPengawasan);

		$('.kelola-st').on('click', function() {
			var internal_id = $(this).attr('id');
			if (checkSuratTugasButton()) {
				loadFormPenugasan(internal_id);
				$('#header-detail').hide();
				$('#header-detail-sub').show();
				
				selectedSuratTugasButton('kelola-st');
			} else {
				Toast.fire({
					icon: 'warning',
					title: 'Surat tugas sudah dikunci, tidak bisa diakses'
				});
			}
		});

		$('.share-whatsapp').on('click', function() {
			var internal_id = $(this).attr('id');
			if (checkSuratTugasShare()) {
				loadFormShareWhatsApp(internal_id);
			} else {
				Toast.fire({
					icon: 'warning',
					title: 'Penugasan sedang berjalan atau sudah berlalu, tidak bisa untuk di share'
				});
			}
		});

		$('.share-whatsapp-konfirmasi').on('click', function() {
			var internal_id = $(this).attr('id');
			if (checkSuratTugasShare()) {
				loadFormShareWhatsAppKonfirmasi(internal_id);
			} else {
				Toast.fire({
					icon: 'warning',
					title: 'Penugasan sedang berjalan atau sudah berlalu, tidak bisa untuk di share'
				});
			}
		});
		$('.share-whatsapp-survey').on('click', function() {
			var internal_id = $(this).attr('id');
			loadFormShareWhatsAppSurvey(internal_id);
		});

		$('.tambah-peserta').on('click', function() {
			var internal_id = $(this).attr('id');
			if (checkSuratTugasButton()) {
				loadFormPeserta(internal_id);
				$('#header-detail').hide();
				$('#header-detail-sub').show();

				selectedSuratTugasButton('tambah-peserta');
			} else {
				Toast.fire({
					icon: 'warning',
					title: 'Surat tugas sudah dikunci, tidak bisa diakses'
				});
			}
		});
		
		$('.daftar-hadir').on('click', function() {
			var internal_id = $(this).attr('id');
			loadDaftarHadir(internal_id);
			$('#header-detail').hide();
			$('#header-detail-sub').show();

			selectedSuratTugasButton('daftar-hadir');
		});

		$('.manage-seminarkit').on('click', function() {
			var internal_id = $(this).attr('id');
			loadSeminarKit(internal_id);
			$('#header-detail').hide();
			$('#header-detail-sub').show();

			selectedSuratTugasButton('manage-seminarkit');
		});

		$('.rekap-presensi').on('click', function() {
			var internal_id = $(this).attr('id');
			loadPresensi(internal_id);
			$('#header-detail').hide();
			$('#header-detail-sub').show();

			selectedSuratTugasButton('rekap-presensi');
		});

		$('.daftar-konfirmasi').on('click', function() {
			var internal_id = $(this).attr('id');
			loadFormKonfirmasiKehadiran(internal_id);
			$('#header-detail').hide();
			$('#header-detail-sub').show();

			selectedSuratTugasButton('daftar-konfirmasi');
		});

		$('.mapping-tanggal-peserta').on('click', function() {
			var internal_id = $(this).attr('id');
			loadFormPesertaTanggal(internal_id);
			$('#header-detail').hide();
			$('#header-detail-sub').show();

			selectedSuratTugasButton('mapping-tanggal-peserta');
		});

		$('.mapping-anggaran-peserta').on('click', function() {
			var internal_id = $(this).attr('id');
			loadFormPesertaAnggaran(internal_id);
			$('#header-detail').hide();
			$('#header-detail-sub').show();

			selectedSuratTugasButton('mapping-anggaran-peserta');
		});

		$('.mapping-susunan-acara').on('click', function() {
			var internal_id = $(this).attr('id');
			loadFormSusunanAcara(internal_id);
			$('#header-detail').hide();
			$('#header-detail-sub').show();

			selectedSuratTugasButton('mapping-susunan-acara');
		});

		$('.mapping-ruangan-peserta').on('click', function() {
			var internal_id = $(this).attr('id');
			loadFormPesertaRuangan(internal_id);
			$('#header-detail').hide();
			$('#header-detail-sub').show();

			selectedSuratTugasButton('mapping-ruangan-peserta');
		});

		$('.mapping-perencanaan-anggaran').on('click', function() {
			var internal_id = $(this).attr('id');
			loadFormPerencanaanAnggaran(internal_id);
			$('#header-detail').hide();
			$('#header-detail-sub').show();

			selectedSuratTugasButton('mapping-perencanaan-anggaran');
		});

		$('.mapping-perencanaan-kerja').on('click', function() {
			var internal_id 		= $(this).attr('id');
			var pelaksana_id 		= '<?=$header->pelaksana_id?>';
			var pelaksana_bidang_id = '<?=$header->pelaksana_bidang_id?>';
			var tahun 				= '<?=$header->tahun?>';
			loadFormPerencanaanMapping(internal_id, pelaksana_id, pelaksana_bidang_id, tahun);
			$('#header-detail').hide();
			$('#header-detail-sub').show();

			selectedSuratTugasButton('mapping-perencanaan-kerja');
		});
	});
</script>
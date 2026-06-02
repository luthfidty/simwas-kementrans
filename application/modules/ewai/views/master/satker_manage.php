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
	'PPNPN' => 'PPNPN',
);
$list_jenis_kelamin = array(
	'' 	=> 'Pilih Jenis Kelamin',
	'L' => 'Laki-laki',
	'P' => 'Perempuan',
);
$list_pendidikan = array(
	'' 		=> 'Pilih Satu',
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
	'Es I.a' 	=> 'Es I.a',
	'Es II'		=> 'Es II',
	'JFT-K'		=> 'JFT-K',
	'JFU'		=> 'JFU',
	'JFT'		=> 'JFT',
	'A'			=> 'A'
);
?>

<div class="modal fade" id="form_satker">
	<div class="modal-dialog  modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h4>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-satker-add"'); ?>
			<div class="modal-body" style="max-height: 80vh; overflow-y: auto;">
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Kode</label>
                    <div class="col-sm-3">
                        <input type="text" class="form-control" name="kode" placeholder="Kode Satuan Kerja" value="<?=$detail->kode?>">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Nama</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="nama" value="<?=$detail->nama?>" placeholder="Nama Satuan Kerja">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Eselon</label>
                    <div class="col-sm-8">
                        <?=form_dropdown('eselon',$list_eselon_param,set_value('eselon',isset($default['eselon']) ? $default['eselon'] : $detail->esselon),'', "id='eselon' class='form-control select2' style='width: 100%;' required")?>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Eselon I</label>
                    <div class="col-sm-8">
                        <?=form_dropdown('eselon_id',$list_eselon,set_value('eselon_id',isset($default['eselon_id']) ? $default['eselon_id'] : $detail->esselon_id),'', "id='eselon_id' class='form-control select2' style='width: 100%;'")?>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Referensi Satker</label>
                    <div class="col-sm-8">
                        <?=form_dropdown('referensi_id',$list_referensi,set_value('referensi_id',isset($default['referensi_id']) ? $default['referensi_id'] : $detail->referensi_id),'', "id='referensi_id' class='form-control select2' style='width: 100%;'")?>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Mitra Kerja</label>
                    <div class="col-sm-3">
                        <?=form_dropdown('inspektorat_id',$list_inspektorat,set_value('inspektorat_id',isset($default['inspektorat_id']) ? $default['inspektorat_id'] : $detail->inspektorat_id),'', "id='inspektorat_id' class='form-control select2' style='width: 100%;'")?>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Alamat</label>
                    <div class="col-sm-9">
                        <textarea class="form-control" name="alamat" placeholder="Alamat"><?=$detail->alamat?></textarea>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Lokasi</label>
                    <div class="col-sm-3">
                        <?=form_dropdown('lokasi',$list_lokasi_param,set_value('lokasi',isset($default['lokasi']) ? $default['lokasi'] : $detail->lokasi),'', "id='lokasi' class='form-control select2' style='width: 100%;'")?>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-3 col-form-label">Telepon</label>
                    <div class="col-sm-4">
                        <input type="text" class="form-control" name="telp" value="<?=$detail->telp?>" placeholder="Nomor Telepon">
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label class="col-sm-3 col-form-label">Fax</label>
                    <div class="col-sm-4">
                        <input type="text" class="form-control" name="fax" value="<?=$detail->fax?>" placeholder="Nomor Fax">
                    </div>
                </div>
			</div>
			<div class="modal-footer">
				<input type="hidden" name="id" value="<?=$detail->id?>">
				<button type="button" class="btn btn btn-outline-secondary" data-dismiss="modal">Batal</button>
				<button onclick="return confirm('Apakah anda yakin data sudah benar?');" type="submit" class="btn btn-primary waves-effect waves-lightform-satker-add-save" name="submit" value="submit"><img class="dnone form-satker-add-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan</button>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function () {
		$('.form-satker-add-loading').hide();
		$("#form_satker").modal('show');

		$('.select2').select2({
			dropdownParent: $('#form_satker') 
		});

		$("#form-satker-add").on("submit", function(e) {
			var form     = $('#form-satker-add')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>ewai/master/satker_save';
			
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
					$('.form-satker-add-loading').show(); 
					$('.form-satker-add-save').attr('disabled','disabled');
				},
				success: function (dt) {
					if (dt.status == 'success') {
						showToast(dt.msg, dt.status);
						loadContent('1');
						loadContent('0');
						$('#form_satker').modal('hide');
						$('.form-satker-add-loading').hide(); 
						$('.form-satker-add-save').prop('disabled', false);
					} else {
						$('.form-satker-add-loading').hide(); 
						$('.form-satker-add-save').prop('disabled', false);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>

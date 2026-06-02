<?php
$list_eselon_param = array(
	'' => 'Pilih Eselon',
	'Eselon 1' => 'Eselon 1',
	'Eselon 2' => 'Eselon 2',
	'Eselon 3' => 'Eselon 3',
	'Eselon 4' => 'Eselon 4',
);
$list_lokasi_param = array(
	'' => 'Pilih Lokasi',
	'KP' => 'Kantor Pusat',
	'KD' => 'Kantor Daerah',
);
?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-edit"></i> Form <?=$toolbar_title?></h3>
					</div>
					<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
					<div class="card-body">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Kode</label>
							<div class="col-sm-3">
								<input type="text" class="form-control" name="kode" placeholder="Kode Satuan Kerja" value="<?=$detail->kode?>">
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Nama</label>
							<div class="col-sm-6">
								<input type="text" class="form-control" name="nama" value="<?=$detail->nama?>" placeholder="Nama Satuan Kerja">
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Eselon</label>
							<div class="col-sm-2">
								<?=form_dropdown('eselon',$list_eselon_param,set_value('eselon',isset($default['eselon']) ? $default['eselon'] : $detail->esselon),'', "id='eselon' class='form-control select2' style='width: 100%;' required")?>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label"><b style="color: red;">*</b> Eselon I</label>
							<div class="col-sm-6">
								<?=form_dropdown('eselon_id',$list_eselon,set_value('eselon_id',isset($default['eselon_id']) ? $default['eselon_id'] : $detail->esselon_id),'', "id='eselon_id' class='form-control select2' style='width: 100%;' required")?>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Inspektorat</label>
							<div class="col-sm-3">
								<?=form_dropdown('inspektorat_id',$list_inspektorat,set_value('inspektorat_id',isset($default['inspektorat_id']) ? $default['inspektorat_id'] : $detail->inspektorat_id),'', "id='inspektorat_id' class='form-control select2' style='width: 100%;'")?>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Alamat</label>
							<div class="col-sm-9">
								<input type="text" class="form-control" name="alamat" value="<?=$detail->alamat?>" placeholder="Alamat">
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Lokasi</label>
							<div class="col-sm-3">
								<?=form_dropdown('lokasi',$list_lokasi_param,set_value('lokasi',isset($default['lokasi']) ? $default['lokasi'] : $detail->lokasi),'', "id='lokasi' class='form-control select2' style='width: 100%;'")?>
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Telepon</label>
							<div class="col-sm-4">
								<input type="text" class="form-control" name="telp" value="<?=$detail->telp?>" placeholder="Nomor Telepon">
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Fax</label>
							<div class="col-sm-4">
								<input type="text" class="form-control" name="fax" value="<?=$detail->fax?>" placeholder="Nomor Fax">
							</div>
						</div>
						<hr class="hr-dash">
						<div class="form-group row">
							<div class="col-sm-6">
								<button type="button" id="back" class="btn btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
							</div>
							<div class="col-sm-6">
								<input type="hidden" class="form-control" name="satker_id" value="<?=$satker_id?>">
								<?php
								if ($detail->id)
								{
									?>
									<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="submit" value="submit" style="width: 100%;"><i class="fa fa-pencil"></i> Ubah</button>
									<?php
								}
								else
								{
									?>
									<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="submit" value="submit" style="width: 100%;"><i class="fa fa-check"></i> Simpan</button>
									<?php
								}
								?>
							</div>
						</div>
					</div>
					<?php echo form_close()?>
				</div>
			</div>
		</div>
	</div>
</section>
<script type="text/javascript">
	$(document).ready(function () {
		$('.select2').select2();	
		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>ewai/master/satker");
		});
	});
</script>

<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<style type="text/css">
	.note-editor.note-frame .note-editing-area, .note-editor.note-airframe .note-editing-area {
		overflow: hidden;
		min-height: 200px;
	}
	.note-editor.note-frame .note-editing-area .note-editable, .note-editor.note-airframe .note-editing-area .note-editable {
		background-color: #fff;
		color: #000;
		padding: 10px;
		overflow: auto;
		min-height: 200px;
		word-wrap: break-word;
	}

	.card.card-outline-tabs .card-header a {
		border-top: 3px solid transparent;
		color: #b3b3b3;
	}

	.card-danger.card-outline-tabs>.card-header a.active {
		border-top: 3px solid #dc3545;
		color: #212529;
	}

	.select2-container--default .select2-selection--multiple .select2-selection__choice {
		background-color: #dc3545;
		border: 1px solid #9e0413;
		border-radius: 4px;
		cursor: default;
		float: left;
		margin-right: 5px;
		margin-top: 5px;
		padding: 0 5px;
	}

	.select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
		color: #ffc822;
		cursor: pointer;
		display: inline-block;
		font-weight: bold;
		margin-right: 2px;
	}
</style>
<?php
$list_status_tgr = array(
	'0' => 'Pilih Status',
	'1' => 'TGR',
	'2' => 'Non TGR',
);
?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card card-widget collapsed-card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-bookmark"></i> Detail Temuan Eksternal</h3>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i>
							</button>
							<button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>
							</button>
						</div>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-sm-12">
								<table class="table table-striped table-sm">
									<tr>
										<th width="20%">Tahun</th>
										<td width="1%">:</td>
										<td><?=$header->tahun_audit?></td>
									</tr>
									<tr>
										<th width="20%">No LHP</th>
										<td width="1%">:</td>
										<td><?=$header->nomor_lhp?></td>
									</tr>
									<tr>
										<th width="20%">Judul LHP</th>
										<td width="1%">:</td>
										<td><?=$header->judul_lhp?></td>
									</tr>
									<tr>
										<th width="20%">Judul Temuan</th>
										<td width="1%">:</td>
										<td><?=$header->judul_temuan?></td>
									</tr>
									<tr>
										<th width="20%">Nilai Temuan</th>
										<td width="1%">:</td>
										<td><?=rupiah($header->nilai_temuan)?></td>
									</tr>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-edit"></i> Form <?=$toolbar_title?></h3>
					</div>
					<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
					<div class="card-body">
						<div class="form-group row">
							<label class="col-sm-12 col-form-label"><b style="color: red;">*</b> Rekomendasi</label>
							<div class="col-sm-12">
								<textarea type="text" class="form-control textarea" name="deskripsi" placeholder="Deskripsi Rekomendasi">
									<?=$detail->deskripsi?>
								</textarea>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Kode Rekomendasi</label>
							<div class="col-sm-9">
								<?= form_dropdown('kode_kelompok', $list_kelompok, set_value('kode_kelompok', isset($default['kode_kelompok']) ? $default['kode_kelompok'] : $detail->kode_kelompok), '', "id='kode_kelompok' class='form-control select2' style='width: 100%;'") ?>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Nilai Rekomendasi</label>
							<div class="col-sm-3">
								<input type="text" alt="integer" class="form-control" name="nilai" id="nilai" value="<?=$detail->nilai * 1?>" placeholder="Nilai Rekomendasi">
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Satuan Kerja Eselon I</label>
							<div class="col-sm-6">
								<?= form_dropdown('eselon[]', $list_eselon, set_value('eselon', isset($default['eselon']) ? $default['eselon'] : $eselon), '', "id='eselon' class='form-control select2' multiple='multiple' data-placeholder='Pilih Satuan Kerja' style='width: 100%;'") ?>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<label class="col-sm-3 col-form-label">Unit Kerja</label>
							<div class="col-sm-9">
								<select name="jenis_unit" id="jenis_unit" class="form-control select2" style="width: 100%;">
									<option value="">Pilih Unit</option>
									<option value="pusat">Pusat</option>
									<option value="daerah">Daerah</option>
								</select>
							</div>
						</div>

						<hr style="border-top: 1px dashed #c1c1c1">
						<div id="wrap_provinsi" class="form-group row dnone">
							<label class="col-sm-3 col-form-label">Provinsi</label>
							<div class="col-sm-9">
								<select id="provinsi" name="provinsi_id" class="form-control select2" style="width:100%">
									<option value="">Pilih Provinsi</option>
								</select>
							</div>
						</div>

						<hr style="border-top: 1px dashed #c1c1c1">
						<div id="wrap_kabupaten" class="form-group row dnone">
							<label class="col-sm-3 col-form-label">Kabupaten</label>
							<div class="col-sm-9">
								<select id="kabupaten" name="kabupaten_id" class="form-control select2" style="width:100%">
									<option value="">Pilih Kabupaten</option>
								</select>
							</div>
						</div>

						<hr style="border-top: 1px dashed #c1c1c1">
						<div class="form-group row">
							<div class="col-sm-6">
								<button type="button" id="back" class="btn btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
							</div>
							<div class="col-sm-6">
								<input type="hidden" class="form-control" name="id" value="<?=$detail->id?>">
								<input type="hidden" class="form-control" name="eksternal_id" value="<?=$eksternal_id?>">
								<input type="hidden" class="form-control" name="temuan_id" value="<?=$temuan_id?>">
								<?php
								if ($detail->id)
								{
									?>
									<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="submit" value="submit" style="width: 100%;"><i class="fa fa-pencil-alt"></i> Ubah</button>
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
		tinymce.init({
			selector: '.textarea',
			plugins: 'print preview paste importcss searchreplace autolink autosave save directionality code visualblocks visualchars fullscreen image link media template codesample table charmap hr pagebreak nonbreaking anchor toc insertdatetime advlist lists wordcount imagetools textpattern noneditable help charmap quickbars emoticons',
			menubar: 'file edit view insert format tools table help',
			toolbar: 'undo redo | bold italic underline strikethrough | fontselect fontsizeselect formatselect | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | pagebreak | charmap emoticons | fullscreen  preview save print | insertfile image media template link anchor codesample | ltr rtl',
			height: 300,
			toolbar_mode: 'sliding',
			setup: function (editor) {
				editor.on('change', function () {
					editor.save();
				});
			}
		});
		// $('.textarea').summernote();

		$('input[type="text"]').setMask();

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>tlhp/eksternal/rekomendasi/<?=base64_encode($eksternal_id)?>/<?=base64_encode($temuan_id)?>");
		});
	});

	// Script untuk menampilkan/menyembunyikan Provinsi & Kabupaten
        $('#jenis_unit').on('change', function () {
            let val = $(this).val();

            if (val === 'daerah') {
                $('#wrap_provinsi').removeClass('dnone');
                $('#wrap_kabupaten').removeClass('dnone');
            } else {
                $('#wrap_provinsi').addClass('dnone');
                $('#wrap_kabupaten').addClass('dnone');
            }
        });

        // Script Load Provinsi saat halaman siap
        function loadProvinsi() {
            $.ajax({
                url: "<?= site_url('tlhp/eksternal/get_provinsi') ?>",
                type: "GET",
                dataType: "json",
                success: function(res) {
                    let html = '<option value="">Pilih Provinsi</option>';
                    $.each(res, function(i, v) {
                        html += `<option value="${v.id}">${v.nama}</option>`;
                    });
                    $('#provinsi').html(html);
                }
            });
        }

        // Script Load Kabupaten ketika Provinsi berubah
        $('#provinsi').on('change', function () {
            let id = $(this).val();
            if(id !== "") {
                $.ajax({
                    url: "<?= site_url('tlhp/eksternal/get_kabupaten') ?>",
                    type: "POST",
                    data: { id_provinsi: id },
                    dataType: "json",
                    success: function(res) {
                        let html = '<option value="">Pilih Kabupaten</option>';
                        $.each(res, function(i, v) {
                            html += `<option value="${v.id}">${v.nama}</option>`;
                        });
                        $('#kabupaten').html(html);
                    }
                });
            } else {
                $('#kabupaten').html('<option value="">Pilih Kabupaten</option>');
            }
        });

        // Panggil fungsi loadProvinsi saat halaman dibuka
        loadProvinsi();
</script>

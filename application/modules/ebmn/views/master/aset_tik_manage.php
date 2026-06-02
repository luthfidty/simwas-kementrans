<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg ffRoboto fs14">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h6>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
			<div class="modal-body">
                <div class="form-group row">
                    <label class="col-sm-2">Jenis BMN</label>
                    <div class="col-sm-4">
                        <?= str_replace(array("\r", "\n"), '', form_dropdown('non_bmn', $list_jenis_bmn, $detail->non_bmn, '', "class='form-control form-control-sm' style='width:100%;' required")) ?>
                    </div>
                    <label class="col-sm-2">Tahun</label>
                    <div class="col-sm-4">
                        <?= str_replace(array("\r", "\n"), '', form_dropdown('tahun', $list_tahun, $detail->tahun, '', "class='form-control form-control-sm select2' style='width:100%;' required")) ?>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2">Kode NUP</label>
                    <div class="col-sm-4">
                        <input type="number" name="nup" class="form-control form-control-sm" value="<?=isset($detail->nup) ? $detail->nup * 1 : ''?>" placeholder="Kode NUP" required>
                    </div>
                    <label class="col-sm-2">Kode Barang</label>
                    <div class="col-sm-4">
                        <input type="number" name="kode_barang" class="form-control form-control-sm" value="<?=isset($detail->kode_barang) ? $detail->kode_barang * 1 : ''?>" placeholder="Kode Barang" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2">Kelompok</label>
                    <div class="col-sm-4">
                        <?= str_replace(array("\r", "\n"), '', form_dropdown('kelompok', $list_kelompok, $detail->kelompok, '', "class='form-control form-control-sm select2-tags' style='width:100%;'")) ?>
                    </div>
                    <label class="col-sm-2">Sub Kelompok</label>
                    <div class="col-sm-4">
                        <?= str_replace(array("\r", "\n"), '', form_dropdown('sub_kelompok', $list_sub_kelompok, $detail->sub_kelompok, '', "class='form-control form-control-sm select2-tags' style='width:100%;'")) ?>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2">Nama Barang</label>
                    <div class="col-sm-4">
                        <input type="text" name="nama_barang" class="form-control form-control-sm" value="<?=isset($detail->nama_barang) ? $detail->nama_barang : ''?>" placeholder="Nama Barang" required>
                    </div>
                    <label class="col-sm-2">Merk</label>
                    <div class="col-sm-4">
                        <input type="text" name="merk" class="form-control form-control-sm" value="<?=isset($detail->merk) ? $detail->merk : ''?>" placeholder="Merk" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2">Tanggal</label>
                    <div class="col-sm-4">
                        <div class="input-group date" id="tanggal" data-target-input="nearest">
                            <input type="text" name="tanggal" value="<?=isset($detail->tanggal) ? $detail->tanggal : ''?>" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal"/>
                            <div class="input-group-append" data-target="#tanggal" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
                            </div>
                        </div>
                    </div>
                    <label class="col-sm-2">Tanggal Perolehan</label>
                    <div class="col-sm-4">
                        <div class="input-group date" id="tanggal_perolehan" data-target-input="nearest">
                            <input type="text" name="tanggal_perolehan" value="<?=isset($detail->tanggal_perolehan) ? $detail->tanggal_perolehan : ''?>" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal_perolehan"/>
                            <div class="input-group-append" data-target="#tanggal_perolehan" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2">Tanggal Buku</label>
                    <div class="col-sm-4">
                        <div class="input-group date" id="tgl_buku" data-target-input="nearest">
                            <input type="text" name="tgl_buku" value="<?=isset($detail->tgl_buku) ? $detail->tgl_buku : ''?>" class="form-control form-control-sm datetimepicker-input" data-target="#tgl_buku"/>
                            <div class="input-group-append" data-target="#tgl_buku" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
                            </div>
                        </div>
                    </div>
                    <label class="col-sm-2">Tanggal Rekam</label>
                    <div class="col-sm-4">
                        <div class="input-group date" id="tgl_rekam" data-target-input="nearest">
                            <input type="text" name="tgl_rekam" value="<?=isset($detail->tgl_rekam) ? $detail->tgl_rekam : ''?>" class="form-control form-control-sm datetimepicker-input" data-target="#tgl_rekam"/>
                            <div class="input-group-append" data-target="#tgl_rekam" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2">Tanggal Rekam Pertama</label>
                    <div class="col-sm-4">
                        <div class="input-group date" id="tgl_rekam_pertama" data-target-input="nearest">
                            <input type="text" name="tgl_rekam_pertama" value="<?=isset($detail->tgl_rekam_pertama) ? $detail->tgl_rekam_pertama : ''?>" class="form-control form-control-sm datetimepicker-input" data-target="#tgl_rekam_pertama"/>
                            <div class="input-group-append" data-target="#tgl_rekam_pertama" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
                            </div>
                        </div>
                    </div>
                    <label class="col-sm-2">Tanggal Tarik</label>
                    <div class="col-sm-4">
                        <div class="input-group date" id="tgl_tarik" data-target-input="nearest">
                            <input type="text" name="tgl_tarik" value="<?=isset($detail->tgl_tarik) ? $detail->tgl_tarik : ''?>" class="form-control form-control-sm datetimepicker-input" data-target="#tgl_tarik"/>
                            <div class="input-group-append" data-target="#tgl_tarik" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2">Nilai Perolehan Pertama</label>
                    <div class="col-sm-4">
                        <input type="number" name="nilai_perolehan_pertama" class="form-control form-control-sm" value="<?=isset($detail->nilai_perolehan_pertama) ? $detail->nilai_perolehan_pertama * 1 : ''?>" placeholder="Nilai Perolehan Pertama">
                    </div>
                    <label class="col-sm-2">Nilai Mutasi</label>
                    <div class="col-sm-4">
                        <input type="number" name="nilai_mutasi" class="form-control form-control-sm" value="<?=isset($detail->nilai_mutasi) ? $detail->nilai_mutasi * 1 : ''?>" placeholder="Nilai Mutasi">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2">Nilai Perolehan</label>
                    <div class="col-sm-4">
                        <input type="number" name="nilai_perolehan" class="form-control form-control-sm" value="<?=isset($detail->nilai_perolehan) ? $detail->nilai_perolehan * 1 : ''?>" placeholder="Nilai Perolehan">
                    </div>
                    <label class="col-sm-2">Nilai Penyusutan</label>
                    <div class="col-sm-4">
                        <input type="number" name="nilai_penyusutan" class="form-control form-control-sm" value="<?=isset($detail->nilai_penyusutan) ? $detail->nilai_penyusutan * 1 : ''?>" placeholder="Nilai Penyusutan">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2">Nilai Buku</label>
                    <div class="col-sm-4">
                        <input type="number" name="nilai_buku" class="form-control form-control-sm" value="<?=isset($detail->nilai_buku) ? $detail->nilai_buku * 1 : ''?>" placeholder="Nilai Buku">
                    </div>
                    <label class="col-sm-2">Kondisi</label>
                    <div class="col-sm-4">
                        <?= str_replace(array("\r", "\n"), '', form_dropdown('kondisi', $list_kondisi, $detail->kondisi, '', "class='form-control form-control-sm' style='width:100%;'")) ?>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2">Nomor Kontrak</label>
                    <div class="col-sm-4">
                        <input type="text" name="nomor_kontrak" class="form-control form-control-sm" value="<?=isset($detail->nomor_kontrak) ? $detail->nomor_kontrak : ''?>" placeholder="Nomor Kontrak">
                    </div>
                    <label class="col-sm-2">Tanggal Kontrak</label>
                    <div class="col-sm-4">
                        <div class="input-group date" id="tanggal_kontrak" data-target-input="nearest">
                            <input type="text" name="tanggal_kontrak" value="<?=isset($detail->tanggal_kontrak) ? $detail->tanggal_kontrak : ''?>" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal_kontrak" placeholder="Tanggal Kontrak"/>
                            <div class="input-group-append" data-target="#tanggal_kontrak" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-2">Serial Number</label>
                    <div class="col-sm-4">
                        <input type="text" name="serial_number" class="form-control form-control-sm" value="<?=isset($detail->serial_number) ? $detail->serial_number : ''?>" placeholder="Serial Number">
                    </div>
                    <label class="col-sm-2">Service Tag</label>
                    <div class="col-sm-4">
                        <input type="text" name="service_tag" class="form-control form-control-sm" value="<?=isset($detail->service_tag) ? $detail->service_tag : ''?>" placeholder="Service Tag">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-12">Deskripsi Barang</label>
                    <div class="col-12">
                        <textarea name="deskripsi_barang" id="deskripsi_barang" class="form-control form-control-sm textarea" rows="4" placeholder="Deskripsi Barang"><?=isset($detail->deskripsi_barang) ? $detail->deskripsi_barang : ''?></textarea>
                    </div>
                </div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="id" value="<?=$detail->id?>">
				<input type="hidden" name="kuantitas" value="<?=$detail->kuantitas ? $detail->kuantitas * 1 : '1'?>">
				<button type="button" class="btn btn-sm btn-default" data-dismiss="modal">Close</button>
				<button type="submit" class="btn btn-sm btn-success" name="submit" value="submit">Simpan</button>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#form_modal').modal('show');

        $('#tanggal, #tanggal_perolehan, #tgl_buku, #tgl_rekam, #tgl_rekam_pertama, #tgl_tarik, #tanggal_kontrak').datetimepicker({
			format: 'Y-MM-DD'
		});

        $('.select2-tags').select2({
            dropdownParent: $('#form_modal'),
            tags: true, // Ini fitur ajaibnya
            placeholder: "Pilih atau ketik baru...",
            allowClear: true
        });

        $('#form_modal').on('shown.bs.modal', function (e) {
            if (tinymce.get('deskripsi_barang')) {
                tinymce.get('deskripsi_barang').remove();
            }
            tinymce.init({
                selector: '#deskripsi_barang',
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
        });
        $('#form_modal').on('hidden.bs.modal', function (e) {
            if (tinymce.get('deskripsi_barang')) {
                tinymce.get('deskripsi_barang').remove();
            }
        });
	});
</script>


<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-md ffRoboto fs14">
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
                    <label class="col-sm-4">Kode NUP</label>
                    <div class="col-sm-3">
                        <input type="number" name="nup" class="form-control form-control-sm" value="<?=$detail->nup?>" placeholder="Kode NUP" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4">Kode Barang</label>
                    <div class="col-sm-4">
                        <input type="number" name="kode_barang" class="form-control form-control-sm" value="<?=$detail->kode_barang?>" placeholder="Kode Barang" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4">Tim Kerja</label>
                    <div class="col-sm-6">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('tim_kerja', $list_tim_kerja, $detail->tim_kerja, '', "class='form-control form-control-sm' style='width:100%;' required")) ?>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4">Nama Barang</label>
                    <div class="col-sm-6">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('nama_barang', $list_nama_barang, $detail->nama_barang, '', "class='form-control form-control-sm' style='width:100%;' required")) ?>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4">Tahun</label>
                    <div class="col-sm-3">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('tahun', $list_tahun, $detail->tahun, '', "class='form-control form-control-sm' style='width:100%;' required")) ?>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4">Kelompok</label>
                    <div class="col-sm-8">
                        <?= str_replace(array("\r", "\n"), '', form_dropdown('kelompok', $list_kelompok, $detail->kelompok, '', "class='form-control form-control-sm select2-tags' style='width:100%;'")) ?>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4">Sub Kelompok</label>
                    <div class="col-sm-8">
                        <?= str_replace(array("\r", "\n"), '', form_dropdown('sub_kelompok', $list_sub_kelompok, $detail->sub_kelompok, '', "class='form-control form-control-sm select2-tags' style='width:100%;'")) ?>
                    </div>
                </div>
				<div class="form-group row">
                    <label class="col-sm-4">Merk Kendaraan</label>
                    <div class="col-sm-6">
                        <input type="text" name="merk" class="form-control form-control-sm" value="<?=$detail->merk?>" placeholder="Merk Kendaraan" required>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4">Tipe Kendaraan</label>
                    <div class="col-sm-5">
                        <input type="text" name="type" class="form-control form-control-sm" value="<?=$detail->type?>" placeholder="Tipe Kendaraan">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4">Nomor Rangka</label>
                    <div class="col-sm-8">
                        <input type="text" name="no_rangka" class="form-control form-control-sm" value="<?=$detail->no_rangka?>" placeholder="Nomor Rangka Kendaraan">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4">Nomor Mesin</label>
                    <div class="col-sm-5">
                        <input type="text" name="no_mesin" class="form-control form-control-sm" value="<?=$detail->no_mesin?>" placeholder="Nomor Mesin Kendaraan">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4">Nomor BPKB</label>
                    <div class="col-sm-6">
                        <input type="text" name="no_bpkb" class="form-control form-control-sm" value="<?=$detail->no_bpkb?>" placeholder="Nomor BPKB">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4">Nomor STNK</label>
                    <div class="col-sm-6">
                        <input type="text" name="no_stnk" class="form-control form-control-sm" value="<?=$detail->no_stnk?>" placeholder="Nomor STNK">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4">Tanggal STNK</label>
                    <div class="col-sm-5">
                        <div class="input-group date" id="tanggal_stnk" data-target-input="nearest">
                            <input type="text" name="tanggal_stnk" value="<?php if ($detail->tanggal_stnk != '') { echo $detail->tanggal_stnk; } else { echo date('Y-m-d'); } ?>" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal_stnk"/>
                            <div class="input-group-append" data-target="#tanggal_stnk" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4">Nomor Polisi</label>
                    <div class="col-sm-4">
                        <input type="text" name="no_polisi" class="form-control form-control-sm" value="<?=$detail->no_polisi?>" placeholder="Nomor Kendaraan">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4">Nomor SPK</label>
                    <div class="col-sm-8">
                        <input type="text" name="no_spk" class="form-control form-control-sm" value="<?=$detail->no_spk?>" placeholder="Nomor SPK">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4">Tanggal SPK</label>
                    <div class="col-sm-5">
                        <div class="input-group date" id="tanggal_spk" data-target-input="nearest">
                            <input type="text" name="tanggal_spk" value="<?php if ($detail->tanggal_spk != '') { echo $detail->tanggal_spk; } else { echo date('Y-m-d'); } ?>" class="form-control form-control-sm datetimepicker-input" data-target="#tanggal_spk"/>
                            <div class="input-group-append" data-target="#tanggal_spk" data-toggle="datetimepicker">
                                <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4">Warna</label>
                    <div class="col-sm-6">
                        <input type="text" name="warna" class="form-control form-control-sm" value="<?=$detail->warna?>" placeholder="Warna">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4">Bahan Bakar</label>
                    <div class="col-sm-4">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('bahan_bakar', $list_bahan_bakar, $detail->bahan_bakar, '', "class='form-control form-control-sm' style='width:100%;' required")) ?>
                    </div>
                </div>
                <div class="form-group row mb-0">
                    <label class="col-sm-4">Kondisi</label>
                    <div class="col-sm-4">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('kondisi', $list_kondisi, $detail->kondisi, '', "class='form-control form-control-sm' style='width:100%;'")) ?>
                    </div>
                </div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="id" value="<?=$detail->id?>">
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

        $('#tanggal_spk').datetimepicker({
			format: 'Y-MM-DD'
		});

        $('#tanggal_stnk').datetimepicker({
			format: 'Y-MM-DD'
		});
	});
</script>

<script type="text/javascript">
    $(document).ready(function(){
        $('#form_modal').modal('show');

        $('#tanggal_spk').datetimepicker({
            format: 'Y-MM-DD'
        });

        $('#tanggal_stnk').datetimepicker({
            format: 'Y-MM-DD'
        });

        // Script tambahan untuk membuat dropdown bisa diketik
        $('.select2-tags').select2({
            dropdownParent: $('#form_modal'),
            tags: true,
            placeholder: "Pilih atau ketik baru...",
            allowClear: true
        });
    });
</script>

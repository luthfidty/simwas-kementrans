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
					<label class="col-sm-4">Kode Barang</label>
					<div class="col-sm-4">
						<input type="number" class="form-control form-control-sm" name="kode" id="kode" value="<?=$detail->kode?>" placeholder="Kode Barang">
					</div>
				</div>
        <div class="form-group row">
					<label class="col-sm-4">NUP</label>
					<div class="col-sm-8">
						<input type="text" class="form-control form-control-sm" name="nup" id="nup" value="<?=$detail->nup?>" placeholder="NUP">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Nama Barang</label>
					<div class="col-sm-8">
						<input type="text" class="form-control form-control-sm" name="nama" id="nama" value="<?=$detail->nama?>" placeholder="Nama Barang">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Kondisi Barang</label>
					<div class="col-sm-8">
            <?= str_replace(array("\r", "\n"), '', form_dropdown('kondisi', $list_kondisi, $detail->kondisi, '', "class='form-control form-control-sm select2' style='width:100%;' required")) ?>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Merek Barang</label>
					<div class="col-sm-8">
            <input type="text" class="form-control form-control-sm" name="merek" id="merek" value="<?=$detail->merek?>" placeholder="Merek Barang">
					</div>
				</div>
        <div class="form-group row">
					<label class="col-sm-4">Tipe Barang</label>
					<div class="col-sm-8">
            <input type="text" class="form-control form-control-sm" name="tipe" id="tipe" value="<?=$detail->tipe?>" placeholder="Tipe Barang">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Tanggal Perolehan</label>
					<div class="col-sm-8">
            <div class="input-group date" id="tanggal_perolehan" data-target-input="nearest">
              <input type="text" name="tanggal_perolehan" value="<?=$tanggal_perolehan?>" class="form-control form-control-sm datetimepicker-input tanggal_perolehan" data-target="#tanggal_perolehan"/>
              <div class="input-group-append" data-target="#tanggal_perolehan" data-toggle="datetimepicker">
                <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
              </div>
            </div>
					</div>
				</div>
        <div class="form-group row">
          <label class="col-sm-4">Kategori Barang</label>
          <div class="col-sm-8">
            <?= str_replace(array("\r", "\n"), '', form_dropdown('kategori', $list_kategori, $detail->kategori, '', "class='form-control form-control-sm select2' style='width:100%;' required")) ?>
          </div>
        </div>
        <div class="form-group row">
          <label class="col-sm-4">Status Barang</label>
          <div class="col-sm-8">
            <?= str_replace(array("\r", "\n"), '', form_dropdown('status', $list_status, $detail->status, '', "class='form-control form-control-sm select2' style='width:100%;' required")) ?>
          </div>
        </div>
        <div class="form-group row">
					<label class="col-sm-12">Deskripsi Barang</label>
					<div class="col-sm-12">
            <textarea class="form-control form-control-sm textarea" name="deskripsi" placeholder="Deskripsi Barang"><?=$detail->deskripsi?></textarea>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="id" value="<?=$detail->id?>">
				<button type="button" class="btn btn-sm btn-default" data-dismiss="modal">Close</button>
				<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-sm btn-primary" name="submit" value="submit">Simpan</button>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#form_modal').modal('show');

    $('.select2').select2();

    $('#tanggal_perolehan').datetimepicker({
			format: 'Y-MM-DD'
		});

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
	});
</script>

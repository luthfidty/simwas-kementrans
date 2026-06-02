<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
	<div class="modal fade" id="form_modal">
		<div class="modal-dialog modal-md">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				</div>
				<div class="modal-body p-2">
					<div class="col-lg-12">
						<div class="form-group row">
              <label class="col-sm-4">MAK</label>
							<div class="col-sm-8">
                <input type="text" name="mak" class="form-control form-control-sm" value="<?=$spj->mak?>" placeholder="MAK" required/>
							</div>
						</div>
						<div class="form-group row">
              <label class="col-sm-4">Akun</label>
							<div class="col-sm-8">
								<?= form_dropdown('akun', $list_akun, set_value('akun', isset($default['akun']) ? $default['akun'] : $spj->akun), '', "id='akun' class='form-control form-control-sm select2' style='width: 100%;' required") ?>
							</div>
						</div>
            <div class="form-group row mb-0">
              <label class="col-sm-4">Keterangan Lain</label>
							<div class="col-sm-8">
								<textarea type="text" class="form-control form-control-sm" name="keterangan_lain" placeholder="Keterangan Lain" rows="5"><?=$spj->keterangan_lain?></textarea>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer p-2 justify-content-between">
					<div class="col-lg-12">
						<div class="row">
							<div class="col-lg-6 pl-1">
								<button type="button" class="btn btn-danger" data-dismiss="modal" style="width: 100%;"><i class="fa fa-times"></i> Batal</button>
							</div>
							<div class="col-lg-6 pr-2">
								<input type="hidden" class="form-control" id="internal_id" name="internal_id" value="<?=$internal_id?>">
                <input type="hidden" class="form-control" id="spj_id" name="spj_id" value="<?=$spj_id?>">
								<input type="hidden" class="form-control" id="kategori" name="kategori" value="<?=$spj->kategori?>">
								<button onclick="return confirm('Apakah anda yakin data sudah benar?')" type="submit" id="submit" class="btn btn-success" name="submit" value="submit" style="width: 100%;"><i class="fa fa-check"></i> Simpan</button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php echo form_close() ?>
<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal({
			show:true,
			backdrop:'static'
		});

		$('.select2').select2({
			dropdownParent: $('#form_modal') 
		});
	});
</script>

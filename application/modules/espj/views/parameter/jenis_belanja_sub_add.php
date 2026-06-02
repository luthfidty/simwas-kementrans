<div class="modal fade" id="form_modal">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
			<div class="modal-body">
				<div class="form-group row">
				<label class="col-sm-4">Jenis Belanja</label>
					<div class="col-sm-8">
						<input type="text" class="form-control" name="jenis_belanja_nama" id="jenis_belanja_nama" value="<?=$header->nama?>" placeholder="Jenis Belanja" readonly>
						<input type="hidden" class="form-control" name="jenis_belanja_id" id="jenis_belanja_id" value="<?=$header->id?>">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Akun</label>
					<div class="col-sm-8">
						<input type="text" class="form-control" name="akun" id="akun" value="<?=$detail->akun?>" placeholder="Akun" required>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Tipe Akun</label>
					<div class="col-sm-8">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('tipe', $list_tipe_akun, $detail->tipe, '', "id='tipe' class='form-control form-control-sm' style='width:100%;' required")) ?>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Sub Nama</label>
					<div class="col-sm-8">
						<input type="text" class="form-control" name="nama" id="nama" value="<?=$detail->nama?>" placeholder="Sub Nama" required>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Keterangan</label>
					<div class="col-sm-8">
						<textarea name="alamat" class="form-control" placeholder="Keterangan"><?=$detail->keterangan?></textarea>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="id" value="<?=$detail->id?>">
				<button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
				<button type="submit" class="btn btn-primary" name="submit" value="submit">Save changes</button>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#form_modal').modal('show');
	});
</script>

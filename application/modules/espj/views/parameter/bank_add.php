<div class="modal fade" id="form_modal">
	<div class="modal-dialog">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
			<div class="modal-body">
				<div class="form-group row">
					<label class="col-sm-4">Kode Bank</label>
					<div class="col-sm-3">
						<input type="number" class="form-control" name="kode" id="kode" value="<?=$detail->kode?>" placeholder="Kode Bank">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Nama Bank</label>
					<div class="col-sm-8">
						<input type="text" class="form-control" name="nama" id="nama" value="<?=$detail->nama?>" placeholder="Nama Bank">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Alamat</label>
					<div class="col-sm-8">
						<textarea name="alamat" class="form-control" placeholder="Alamat Bank"><?=$detail->alamat?></textarea>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Nomor Telp</label>
					<div class="col-sm-8">
						<textarea name="no_telp" class="form-control" placeholder="Nomor Telp Bank"><?=$detail->no_telp?></textarea>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Nomor Fax</label>
					<div class="col-sm-8">
						<textarea name="no_fax" class="form-control" placeholder="Nomor Fax Bank"><?=$detail->no_fax?></textarea>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Website Bank</label>
					<div class="col-sm-8">
						<input type="text" class="form-control" name="website" id="website" value="<?=$detail->website?>" placeholder="Website Bank">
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
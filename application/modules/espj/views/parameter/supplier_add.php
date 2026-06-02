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
					<label class="col-sm-4">Nama Supplier</label>
					<div class="col-sm-8">
						<input type="text" class="form-control" name="nama_alias" id="nama_alias" value="<?=$detail->nama_alias?>" placeholder="Nama Supplier">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Nomor NPWP</label>
					<div class="col-sm-8">
            <input type="text" class="form-control" name="npwp" id="npwp" value="<?=$detail->npwp?>" placeholder="Nomor NPWP">
					</div>
				</div>
        <div class="form-group row">
					<label class="col-sm-4">Nama NPWP</label>
					<div class="col-sm-8">
						<input type="text" class="form-control" name="nama_perusahaan" id="nama_perusahaan" value="<?=$detail->nama_perusahaan?>" placeholder="Nama NPWP">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Alamat Supplier</label>
					<div class="col-sm-8">
						<textarea class="form-control" name="alamat" id="alamat" placeholder="Alamat"><?=$detail->alamat?></textarea>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Nomor Rekening</label>
					<div class="col-sm-8">
            <input type="text" class="form-control" name="rekening_nomor" id="rekening_nomor" value="<?=$detail->rekening_nomor?>" placeholder="Nomor Rekening">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Nama Bank</label>
					<div class="col-sm-8">
            <input type="text" class="form-control" name="bank_nama" id="bank_nama" value="<?=$detail->bank_nama?>" placeholder="Nama Bank">
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Keterangan</label>
					<div class="col-sm-8">
						<textarea class="form-control" name="keterangan" id="keterangan" placeholder="Keterangan"><?=$detail->keterangan?></textarea>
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

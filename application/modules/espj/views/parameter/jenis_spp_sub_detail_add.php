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
                    <label class="col-sm-4">Jenis SPP</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="spp_nama" id="spp_nama" value="<?=$header->jenis_spp?>" placeholder="Jenis SPP" readonly>
                        <input type="hidden" class="form-control" name="spp_id" id="spp_id" value="<?=$header->spp_id?>">
                        <input type="hidden" class="form-control" name="spp_sub_id" id="spp_sub_id" value="<?=$header->id?>">
                    </div>
                </div>
                <div class="form-group row">
                    <label class="col-sm-4">Sub Jenis SPP</label>
                    <div class="col-sm-8">
                        <input type="text" class="form-control" name="sub_spp_nama" id="sub_spp_nama" value="<?=$header->nama?>" placeholder="Sub Jenis SPP" readonly>
                    </div>
                </div>
                <div class="form-group row">
					<label class="col-sm-4">Kode</label>
					<div class="col-sm-8">
						<input type="text" class="form-control" name="kode" id="kode" value="<?=$detail->kode?>" placeholder="Kode" required>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-4">Detail Nama</label>
					<div class="col-sm-8">
						<input type="text" class="form-control" name="nama" id="nama" value="<?=$detail->nama?>" placeholder="Detail Nama" required>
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
		$('.select2').select2();
	});
</script>

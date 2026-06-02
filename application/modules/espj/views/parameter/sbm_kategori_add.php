<div class="modal fade" id="form_modal">
	<div class="modal-dialog">
		<div class="modal-content fs14 ffRoboto">
			<div class="modal-header">
				<h4 class="modal-title fs16 ffSystemUi fw800"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
			<div class="modal-body">
                <div class="form-group row">
					<label class="col-sm-12">Nama Komponen</label>
					<div class="col-sm-12">
						<input type="text" class="form-control form-control-sm" name="nama" id="nama" value="<?=$detail->nama?>" placeholder="Nama Komponen">
					</div>
				</div>
                <div class="form-group row">
					<label class="col-sm-12">Urutan Komponen</label>
					<div class="col-sm-12">
						<input type="number" class="form-control form-control-sm" name="urutan" id="urutan" value="<?=$detail->urutan?>" placeholder="Urutan">
					</div>
				</div>
				<div class="form-group row mb-0">
					<div class="col-sm-12">
                        <div class="icheck-primary">
                            <input type="checkbox" value="1" name="plan" id="plan" <?php if ($detail->plan == 1) { echo 'checked'; } ?>>
                            <label for="plan">Plan</label>
                        </div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="id" value="<?=$detail->id?>">
				<button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
				<button type="submit" class="btn btn-primary btn-sm" name="submit" value="submit">Save changes</button>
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
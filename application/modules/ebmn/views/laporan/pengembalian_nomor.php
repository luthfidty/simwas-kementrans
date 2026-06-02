<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-sm ffRoboto fs14">
		<div class="modal-content">
			<div class="modal-header">
				<h6 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h6>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
			<div class="modal-body">
				<div class="form-group row mb-0">
                    <label class="col-sm-12">Nomor Surat Pengembalian <b class="fcred">*</b></label>
					<div class="col-sm-12">
						<input type="text" name="nomor" id="nomor" class="form-control form-control-sm" placeholder="Masukan Nomor Surat..." value="<?=$detail->nomor?>" required>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="pengembalian_kode" value="<?=$pengembalian_kode?>">
				<button type="button" class="btn btn-sm btn-default" data-dismiss="modal">Close</button>
				<button type="submit" class="btn btn-sm btn-success" name="submit" value="submit">Sesuaikan</button>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal({
			show:true
		});
	});
</script>

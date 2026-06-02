<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
	<div class="modal fade" id="form_modal">
		<div class="modal-dialog modal-md">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				</div>
				<div class="modal-body p-2">
					<div class="col-lg-12">
						<div class="form-group row mb-0">
							<div class="col-sm-12">
								<textarea type="text" class="form-control" name="catatan" placeholder="Jika ada catatan, silahkan isi disini..." rows="5"><?=$detail->catatan_database_tl?></textarea>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer p-2 justify-content-between">
					<div class="col-lg-12">
						<div class="row">
							<div class="col-lg-6 pl-1">
								<button type="button" class="btn btn-danger btn-block" data-dismiss="modal"><i class="fa fa-times"></i> Batal</button>
							</div>
							<div class="col-lg-6 pr-2">
                <input type="hidden" class="form-control" name="id" value="<?=$detail->id?>">
								<input type="hidden" class="form-control" name="internal_id" value="<?=$internal_id?>">
								<button onclick="return confirm('Apakah data yang dimasukan sudah benar?')" type="submit" class="btn btn-success btn-block" name="submit" value="submit"><i class="fa fa-check"></i> Submit</button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
<?php echo form_close()?>
<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal({
			show:true,
			backdrop:'static'
		});
	});
</script>

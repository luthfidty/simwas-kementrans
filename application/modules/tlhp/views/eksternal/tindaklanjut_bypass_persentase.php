<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-sm">
		<div class="modal-content ffRoboto">
			<div class="modal-header bg-info">
				<h5 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body fs14">
				<div class="col-lg-12">
					<div class="form-group row mb-0">
						<label class="col-sm-12 col-form-label">Progress Menurut Satker</label>
						<div class="col-sm-12">
							<input type="text" name="progress_satker" value="<?=$detail->progress_satker * 1?>" class="form-control form-control-sm" placeholder="(%) Progress Penyelesaian TL">
						</div>
					</div>
					<div class="form-group row mb-0">
						<label class="col-sm-12 col-form-label">Progress Menurut ITJEN</label>
						<div class="col-sm-12">
							<input type="text" name="progress_itjen" value="<?=$detail->progress_itjen * 1?>" class="form-control form-control-sm" placeholder="(%) Progress Penyelesaian TL">
						</div>
					</div>
					<input type="hidden" class="form-control form-control-sm" id="tindaklanjut_id" name="tindaklanjut_id" value="<?=$tindaklanjut_id?>">
					<input type="hidden" class="form-control form-control-sm" name="rekomendasi_satker_id" value="<?=$rekomendasi_satker_id?>">
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<div class="col-lg-12">
					<button type="submit" id="simpan" class="btn btn-info btn-sm btn-block" name="submit" value="submit">Simpan <i class="fa fa-check"></i></button>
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

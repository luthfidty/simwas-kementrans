<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-sm">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
			</div>
			<div class="modal-body p-2" style="max-height: 500px;overflow: auto;">
				<div class="col-sm-12">
					<div class="form-group">
						<label>Pelaksana :</label>
						<br>
						<img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1"> <?=$pelaksana->eksternal_nama?>
					</div>
				</div>
				<div class="col-sm-12">
					<hr class="hr-dash mb-2 mt-0">
				</div>
				<div class="col-sm-12">
					<div class="form-group">
						<label>Anggaran :</label>
						<br>
						<?= str_replace(array("\r", "\n"), '', form_dropdown('sppd_anggaran', $list_sppd_anggaran, $pelaksana->sppd_anggaran, '', "class='form-control form-control-sm' style='width:100%;' required")) ?>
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
							<input type="hidden" class="form-control" id="internal_auditor_id" name="internal_auditor_id" value="<?=$internal_auditor_id?>">
							<input type="hidden" class="form-control" id="internal_id" name="internal_id" value="<?=$internal_id?>">
							<input type="hidden" class="form-control" id="spj_id" name="spj_id" value="<?=$spj_id?>">
							<button onclick="return confirm('Apakah anda yakin akan mengubah anggaran atas nama <?=$pelaksana->eksternal_nama?>?');" type="submit" id="submit" class="btn btn-success" name="submit" value="submit" style="width: 100%;"><i class="fa fa-pencil"></i> Ubah</button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
</form>
<?php echo form_close() ?>
<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal({
			show:true,
			backdrop:'static'
		});
	});
</script>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content ffRoboto fs14">
			<div class="modal-header">
				<h4 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
			<div class="modal-body">
				<div class="form-group row">
					<label class="col-sm-3">Tahun</label>
					<div class="col-sm-9">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('tahun', $list_tahun, $detail->tahun, '', "id='modal_tahun' class='form-control form-control-sm select2' style='width:100%;' required")) ?>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-3">Satuan Kerja</label>
					<div class="col-sm-9">
						<?= str_replace(array("\r", "\n"), '', form_dropdown('pelaksana_id', $list_pelaksana, $detail->pelaksana_id, '', "id='modal_pelaksana_id' class='form-control form-control-sm select2' style='width:100%;' required")) ?>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-3">Sasaran</label>
					<div class="col-sm-9">
						<textarea class="form-control form-control-sm" name="sasaran" placeholder="Sasaran" required><?=$detail->sasaran?></textarea>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-3">Urutan Indikator</label>
					<div class="col-sm-9">
						<input type="number" class="form-control form-control-sm" name="indikator_no" value="<?=$detail->indikator_no?>" placeholder="Urutan Indikator" required>
					</div>
				</div>
				<div class="form-group row">
					<label class="col-sm-3">Uraian Indikator</label>
					<div class="col-sm-9">
						<textarea class="form-control form-control-sm" name="indikator" placeholder="Uraian Indikator" required><?=$detail->indikator?></textarea>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="id" value="<?=$detail->id?>">
				<button type="button" class="btn btn-default btn-sm" data-dismiss="modal">Close</button>
				<button type="submit" class="btn btn-success btn-sm" name="submit" value="submit">Save changes</button>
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
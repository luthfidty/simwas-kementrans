<?php
if ($kka) 
{
	$start_date = $kka->start_date;
	$end_date   = $kka->end_date;
}
else
{
	$start_date = date('Y-m-d');
	$end_date   = date('Y-m-d');
}
?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header bg-navy">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
			<div class="modal-body">
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Auditor</label>
					<div class="col-sm-4">
						<input type="hidden" class="form-control" name="auditor_id" value="<?=$auditor->id?>" required>
						<input type="text" class="form-control" name="auditor_nama" value="<?=$auditor->nama?>" placeholder="Auditor" readonly required>
					</div>
				</div>
				<hr style="border-top: 1px dashed #c1c1c1">
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">TAO</label>
					<div class="col-sm-9">
						<textarea type="text" class="form-control" placeholder="Langkah kerja" readonly><?=$tao->judul?></textarea>
					</div>
				</div>
				<hr style="border-top: 1px dashed #c1c1c1">
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Langkah Kerja</label>
					<div class="col-sm-9">
						<textarea type="text" class="form-control" name="langkah_kerja" placeholder="Langkah kerja" required><?=$kka->langkah_kerja?></textarea>
					</div>
				</div>
				<hr style="border-top: 1px dashed #c1c1c1">
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Hasil Atas Langkah</label>
					<div class="col-sm-9">
						<textarea type="text" class="form-control" name="langkah_jawaban" placeholder="Hasil atas langkah kerja"><?=$kka->langkah_jawaban?></textarea>
					</div>
				</div>
				<hr style="border-top: 1px dashed #c1c1c1">
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Tanggal Mulai</label>
					<div class="col-sm-3">
						<div class="input-group date" id="start_date" data-target-input="nearest">
							<input type="text" value="<?=$start_date?>" name="start_date" class="form-control datetimepicker-input" data-target="#start_date" />
							<div class="input-group-append" data-target="#start_date" data-toggle="datetimepicker">
								<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
							</div>
						</div>
					</div>
				</div>
				<hr style="border-top: 1px dashed #c1c1c1">
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Tanggal Selesai</label>
					<div class="col-sm-3">
						<div class="input-group date" id="end_date" data-target-input="nearest">
							<input type="text" value="<?=$end_date?>" name="end_date" class="form-control datetimepicker-input" data-target="#end_date" />
							<div class="input-group-append" data-target="#end_date" data-toggle="datetimepicker">
								<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="internal_id" value="<?=$internal_id?>">
				<input type="hidden" name="internal_pka_id" value="<?=$internal_pka_id?>">
				<input type="hidden" name="internal_tao_id" value="<?=$internal_tao_id?>">
				<input type="hidden" name="internal_kka_id" value="<?=$internal_kka_id?>">
				<div class="col-lg-12">
					<div class="form-group row">
						<div class="col-lg-12">
							<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-success" name="submit" value="submit" style="width: 100%;">Simpan Langkah Kerja <i class="fa fa-check"></i></button>
						</div>
					</div>
				</div>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#form_modal').modal('show');	

		bsCustomFileInput.init();
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});
		$('#start_date').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#end_date').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#ubah_lampiran').bind('click', function inputLokasi(){
			if ($(this).is(':checked')) {
				$('#lampiran-space').show();
			} 
			else{
				$('#lampiran-space').hide();
			}
		});
	});
</script>
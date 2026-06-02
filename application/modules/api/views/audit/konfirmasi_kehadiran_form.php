<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-md">
		<div class="modal-content fs14">
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
			<div class="modal-header ffRoboto">
				<h5 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body pt-2 ffRoboto">
				<div class="form-group mb-0 row">
                    <label class="col-sm-12 col-form-label"><?php if ($status == 1) { echo 'Catatan Tambahan'; } else { echo 'Alasan'; } ?></label>
					<div class="col-sm-12">
						<textarea rows="5" class="form-control form-control-sm" name="konfirmasi_keterangan" placeholder="Kosongkan jika tidak ada catatan"></textarea>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between ffSystemUi">
                <input type="hidden" value="<?=$internal_id?>" name="internal_id"/>
                <input type="hidden" value="<?=$pegawai_id?>" name="pegawai_id"/>
                <input type="hidden" value="<?=$status?>" name="konfirmasi_status"/>
				<button onclick="return confirm('Apakah anda yakin <?php if ($status == 1) { echo 'akan'; } else { echo 'tidak akan'; } ?> menghadiri kegiatan ini?')" type="submit" class="btn btn-<?php if ($status == 1) { echo 'success'; } else { echo 'danger'; } ?> btn-md btn-block fs16 fw800" name="submit" value="submit"><?php if ($status == 1) { echo 'Hadir'; } else { echo 'Tidak Hadir'; } ?></button>
			</div>
            <?php echo form_close(); ?>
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
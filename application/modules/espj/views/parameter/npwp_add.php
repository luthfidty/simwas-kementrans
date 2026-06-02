<div class="modal fade" id="form_modal">
	<div class="modal-dialog">
		<div class="modal-content fs14 ffRoboto">
			<div class="modal-header">
				<h4 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h4>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
			<div class="modal-body">
                <input type="hidden" name="id" value="<?=isset($detail->id) ? $detail->id : ''?>" />
                <div class="form-group row mb-2">
                    <label class="col-sm-3 fs14">Nama Pegawai</label>
                    <div class="col-sm-9">
                        <?= str_replace(array("\r", "\n"), '', form_dropdown('pegawai_id', $list_pegawai, isset($detail->pegawai_id) ? $detail->pegawai_id : '', '', "class='form-control form-control-sm select2' style='width:100%;' id='pegawai_id'")) ?>
                        <input type="hidden" name="npwp_nama" id="npwp_nama" value="<?=isset($detail->npwp_nama) ? $detail->npwp_nama : ''?>" />
                    </div>
                </div>
                <div class="form-group row mb-2">
                    <label class="col-sm-3 fs14">Nomor NPWP</label>
                    <div class="col-sm-9">
                        <input type="text" name="npwp_no" value="<?=isset($detail->npwp_no) ? $detail->npwp_no : ''?>" class="form-control form-control-sm" placeholder="Contoh: 12.345.678.9-012.345" />
                    </div>
                </div>
			</div>
			<div class="modal-footer justify-content-between">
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

        $('#pegawai_id').on('change', function(){
            var selectedText = $('#pegawai_id option:selected').text();
            $('#npwp_nama').val(selectedText);
        });
	});
</script>

<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-md ffRoboto fs14">
		<div class="modal-content">
			<div class="modal-body">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="alert alert-danger alert-dismissible mb-0">
                            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                            <h5><i class="icon fas fa-ban"></i> Peringatan!</h5>
                            <?php if ($header->kelompok_nama != '') { echo '<b>'.$header->kelompok_nama.'</b>'; } else { echo 'Penyetoran'; } ?> belum dilakukan, silahkan dilakukan terlebih dahulu dengan mengisi pada form tindak lanjut. Jika sudah dilakukan, pastikan bukti dukungnya telah diupload.
                        </div>
                    </div>
                    <div class="col-sm-12">
						<button type="button" class="btn btn-default btn-sm btn-block mt-3" data-dismiss="modal">Tutup</button>
                    </div>
                </div>
			</div>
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

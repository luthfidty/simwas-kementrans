<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-md">
		<div class="modal-content fs14">
			<?php echo form_open($this->uri->uri_string(), 'id="form-transaksi" class="form-horizontal form-validation"'); ?>
			<div class="modal-header ffRoboto">
				<h5 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body pt-2 ffRoboto">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="form-group mb-0 row">
                            <label class="col-sm-12 col-form-label">Pilih Pejabat Penandatangan</label>
                            <div class="col-sm-12">
                                <?= str_replace(array("\r", "\n"), '', form_dropdown('pejabat_id', $list_pejabat, '', '', "id='pejabat_id' class='form-control form-control-sm select2' style='width:100%;' required")) ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="alert alert-default mt-3 mb-0 p-0" role="alert">
                            <strong>Keterangan:</strong>
                            <ul class="mb-2 mt-2">
                                <li>
                                    Pegawai dinyatakan <span class="text-success ffSystemUi font-weight-bold">WAJAR</span> jika semua kategori di atas berada dalam kondisi wajar.
                                </li>
                                <li>
                                    Pegawai dinyatakan <span class="text-danger ffSystemUi font-weight-bold">TIDAK WAJAR</span> jika ada satu atau lebih kategori dengan status tidak wajar yang bersifat substansial (misalnya LHKPN bermasalah, ada pelanggaran terbukti dari WBS/Dumas, atau temuan audit terkait integritas pegawai).
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
			</div>
			<div class="modal-footer justify-content-between ffSystemUi">
                <button type="button" class="btn btn-sm btn-default" data-dismiss="modal"><i class="fa fa-times"></i> Tutup</button>
                <button type="button" class="btn btn-sm btn-primary" id="btn-cetak"><i class="fa fa-print"></i> Cetak</button>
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

        $('.select2').select2({
            dropdownParent: $('#form_modal') 
        });

        // Fungsi base64 encode JS (btoa, tapi handle unicode)
        function base64EncodeUnicode(str) {
            return btoa(unescape(encodeURIComponent(str)));
        }

        $('#btn-cetak').on('click', function(e) {
            var pejabat_id = $('#pejabat_id').val();
            if (!pejabat_id) {
                alert('Silakan pilih Pejabat Penandatangan terlebih dahulu.');
                return false;
            }
            var pejabat_id_b64 = base64EncodeUnicode(pejabat_id);
            var url = "<?=site_url()?>tlhp/dashboard/rekam_jejak_catatan_pdf/<?= base64_encode($pegawai_id) ?>/"+pejabat_id_b64;
            window.open(url, '_blank');
        });
	});
</script>
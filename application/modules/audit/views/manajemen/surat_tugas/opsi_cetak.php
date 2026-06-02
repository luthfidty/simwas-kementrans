<div class="modal fade" id="form-opsi-cetak">
	<div class="modal-dialog modal-sm">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs16 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
			</div>
			<div class="modal-body ffRoboto fs14 p-2">
				<div class="col-lg-12">
                    <button type="button" class="btn btn-sm btn-block rounded-pill btn-default cetak-st mb-2" title="Cetak Surat Tugas"><i class="fa fa-print mr-1"></i>Cetak Surat Tugas</button>
				</div>
				<div class="col-lg-12">
                    <button type="button" class="btn btn-sm btn-block rounded-pill btn-default cetak-st-srikandi" title="Cetak Surat Tugas"><i class="fa fa-print mr-1"></i>Cetak Surat Tugas (Srikandi)</button>
				</div>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function(){
		$("#form-opsi-cetak").modal({
			show:true
		});

        $('.cetak-st').on('click', function() {
			var url         = '<?=site_url()?>audit/manajemen/pelaksanaan_surat_tugas_cetak/<?=base64_encode($internal_id)?>';
			window.open(url, '_blank').focus();
		});

        $('.cetak-st-srikandi').on('click', function() {
			var url         = "<?=site_url()?>audit/manajemen/pelaksanaan_surat_tugas_cetak/<?=base64_encode($internal_id)?>/<?=base64_encode('SRIKANDI')?>";
			window.open(url, '_blank').focus();
		});
	});
</script>

<div class="row">
	<div class="col-sm-5">
		<h6 class="fw800">
			<span><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></span>
		</h6>
		<?php
		if (!$akses) {
			?>
			<div class="alert alert-danger ffRoboto fs14">
				<i class="fa fa-exclamation-triangle mr-1"></i>
				Anda tidak memiliki akses untuk mengelola daftar hadir.
			</div>
			<?php
		}
		?>
        <hr class="mt-0">
		<div class="space-detail-daftar-hadir"></div>
	</div>
	<div class="col-sm-7">
		<div class="space-output-daftar-hadir"></div>
	</div>
</div>
<script type="text/javascript">
    function loadDaftarHadirDetail(internal_id) {
        $.ajax({
			url: '<?php echo site_url();?>audit/manajemen/daftar_hadir_detail/'+btoa(internal_id),
			dataType: 'html',
			beforeSend: function() {
				placeholderListLampiran('space-detail-daftar-hadir');
			},
			success: function(dt) {
				setTimeout(function() {
					$('.space-detail-daftar-hadir').html(dt);
				}, 500);
			}
		});
    }

    function loadDaftarHadirOutput(daftar_hadir_id, daftar_hadir_waktu_id) {
        $.ajax({
            type: 'POST',
			url: '<?php echo site_url();?>audit/manajemen/daftar_hadir_output',
			dataType: 'html',
            data: {
                internal_id: '<?=$internal_id?>', 
                daftar_hadir_id: daftar_hadir_id, 
                daftar_hadir_waktu_id: daftar_hadir_waktu_id
            },
			beforeSend: function() {
				placeholderListLampiran('space-output-daftar-hadir');
			},
			success: function(dt) {
				setTimeout(function() {
					$('.space-output-daftar-hadir').html(dt);
				}, 500);
			}
		});
    }

	$(document).ready(function(){
        loadDaftarHadirDetail('<?=$internal_id?>');
        loadDaftarHadirOutput('<?=$daftar_hadir_id?>', '<?=$daftar_hadir_waktu_id?>');
	});
</script>
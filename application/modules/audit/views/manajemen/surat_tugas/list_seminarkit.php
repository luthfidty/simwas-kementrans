<div class="row">
	<div class="col-sm-5">
		<h6 class="fw800">
			<span><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></span>
		</h6>
        <hr class="mt-0">
		<div class="card border shadow-none fs14 ffRoboto">
            <div class="card-body">
                <?php
                if (!$result) {
                    ?>
                    <div class="text-center ffRoboto">
                        <img src="<?=base_url().'assets/simwas-assets/dist/img/daftar-hadir-digital.png'?>" class="img-fluid w-75">
                        <h3 class="fw800 ffSystemUi">Daftar Hadir Belum Tersedia</h3>
                        <h5 class="fw200 ffSystemUi fs14">Silahkan membuat daftar hadir terlebih dahulu pada bagian Kelola Daftar Hadir</h5>
                    </div>
                    <?php
                } else {
                    ?>
                    <h4 class="ffSystemUi fw600 text-orange fs16">Pengaturan Tanda Terima</h4>
                    <?php
                    foreach ($result as $row) {
		                $detail = $this->daftar_hadir_model->get_daftar_hadir_detail($row->id);
                        ?>
                        <h4 class="ffSystemUi fw600 text-orange fs16 pb-2 border-bottom">
                            <span class="ffSystemUi fw200 fs14"><i class="fa fa-angle-double-right mr-1"></i>Lokasi : <?php if ($detail->lokasi_detail != '') { echo $detail->lokasi_detail; } else { echo '-'; } ?></span>
                        </h4>
                        <div class="form-group clearfix mb-2">
                            <div class="icheck-primary d-inline">
                                <?php
                                if ($akses) {
                                    ?>
                                    <input type="checkbox" class="cb-tanda-terima" id="cb-tanda-terima-<?=$row->id?>" data-id="<?=$row->id?>" <?php if ($detail->tanda_terima == 1) echo 'checked';?>>
                                    <?php
                                }
                                ?>
                                <label for="cb-tanda-terima-<?=$row->id?>">
                                    Tanda Terima Handout/Seminar Kit/Konsumsi dll.
                                    <h4 class="ffSystemUi fw200 text-grey fs12">Ceklis jika kegiatan ini membutuhkan Tanda Terima dari Peserta</h4>
                                </label>
                            </div>
                            <button type="button" class="btn btn-sm btn-default float-right open-output-seminarkit" id="<?=$row->id?>"><i class="fa fa-search"></i></button>
                        </div>
                        <?php
                    }
                }
                ?>
            </div>
        </div>
	</div>
	<div class="col-sm-7">
		<div class="space-output-seminarkit"></div>
	</div>
</div>
<script type="text/javascript">
    function loadSeminarKitOutput(daftar_hadir_id) {
        $.ajax({
            type: 'POST',
			url: '<?php echo site_url();?>audit/manajemen/seminarkit_output',
			dataType: 'html',
            data: {
                internal_id: '<?=$internal_id?>', 
                daftar_hadir_id: daftar_hadir_id, 
            },
			beforeSend: function() {
				placeholderListLampiran('space-output-seminarkit');
			},
			success: function(dt) {
				setTimeout(function() {
					$('.space-output-seminarkit').html(dt);
				}, 500);
			}
		});
    }

    function changeTandaTerima(daftar_hadir_id, checked) {
        const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

        $.ajax({
            type: 'POST',
            url: '<?php echo site_url(); ?>audit/manajemen/seminarkit_update',
            data: {
                daftar_hadir_id: daftar_hadir_id,
                tanda_terima: checked
            },
            dataType: 'json',
            success: function(dt) {
                Toast.fire({
                    icon: dt.status,
                    title: dt.msg
                });
                if (dt.status == 'success') {
                    loadSeminarKitOutput(daftar_hadir_id);
                }
            }
        });
    }

	$(document).ready(function(){
        loadSeminarKitOutput('<?=$daftar_hadir_id?>');

        $('.cb-tanda-terima').on('change', function() {
            var daftar_hadir_id = $(this).attr('data-id');
            if (this.checked) {
                changeTandaTerima(daftar_hadir_id, 1);
            } else {
                changeTandaTerima(daftar_hadir_id, 0);
            }
        });

        $('.open-output-seminarkit').on('click', function() {
            var daftar_hadir_id = $(this).attr('id');
            loadSeminarKitOutput(daftar_hadir_id);
        });
	});
</script>
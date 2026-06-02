<style type="text/css">
	.format-st-selected {
		background: #ccffee !important;
		border: 1px solid green !important;
	}

	@media (min-width: 320px) and (max-width: 767px){
        .brand-image-logo {
            width:25%;
            margin-bottom:10px;
        }
    }

    @media (min-width: 768px) and (max-width: 1024px){
        .brand-image-logo {
            width:20%;
            margin-bottom:10px;
        }
    }

    @media (min-width: 1024px){
        .brand-image-logo {
            width:10%;
            margin-bottom:10px;
        }
    }

    .colorPrimary {
        color:#118eea;
    }

    .colorSecondary {
        color:#6889a6;
    }
</style>
<div class="row">
	<div class="col-sm-2">
		<div class="row">
			<div class="col-sm-12">
				<h6 class="fw800"><i class="fa fa-dot-circle-o mr-2"></i> ACTION SHARE</h6>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto share-daftar-hadir" title="Share Via Link"><i class="fa fa-share-alt mr-1"></i>Copy Link Peserta</button>
				</div>
				<?php
				if (isset($detail->kategori) && $detail->kategori == 2) {
				?>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto link-penanda-tangan1" title="Share TTD 1"><i class="fa fa-share-alt mr-1"></i>Copy Link Penanda Tangan 1</button>
				</div>

				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto link-penanda-tangan2" title="Share TTD 2"><i class="fa fa-share-alt mr-1"></i>Copy Link Penanda Tangan 2</button>
				</div>
				<?php
				}
				?>   
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto qr-daftar-hadir" title="Qr Code"><i class="fa fa-qrcode mr-1"></i>Qr Code</button>
				</div>
             
				<h6 class="fw800"><i class="fa fa-dot-circle-o mr-2"></i> ACTION DAFTAR HADIR</h6>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto daftar-hadir" title="Kelola Daftar Hadir">Kelola Daftar Hadir</button>
				</div>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto manage-seminarkit" title="Kelola Seminar Kit">Kelola Seminar Kit</button>
				</div>
				<div class="form-group">
					<button type="button" class="btn btn-sm btn-action btn-block ffRoboto rekap-presensi" title="Rekap Presensi">Rekap Presensi</button>
				</div>
			</div>
		</div>
	</div>
	<div class="col-sm-10">
		<div class="space-formulir">
		</div>
	</div>
</div>
<input type="hidden" name="daftar_hadir_id" class="daftar_hadir_id" value="<?=$daftar_hadir_id?>">
<script type="text/javascript">
	function placeholderListLampiran(id_content) {
		var loading = '';
		loading += '<div class="col-sm-12 px-0 py-0">';
		loading += '<div class="ph-item border-none m-0 p-0">';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';
		$("."+id_content+"").html(loading);
	}

	function placeholderSuratTugas(id_content)
	{
		var loading = '';
		loading += '<div class="col-sm-12 px-0 pt-4 pb-2">';
		loading += '<div class="ph-item m-0 p-0 pt-4">';

		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row" style="justify-content: center;">';
		loading += '<div class="ph-col-2 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row" style="justify-content: center;">';
		loading += '<div class="ph-col-6 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row" style="justify-content: center;">';
		loading += '<div class="ph-col-4 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<br><br><br>';

		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-6">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '<div class="ph-col-4">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-2">';
		loading += '<div class="ph-picture"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';

		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';

		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '<div class="ph-col-12 mb-2">';
		loading += '<div class="ph-row">';
		loading += '<div class="ph-col-12 big"></div>';
		loading += '</div>';
		loading += '</div>';
		loading += '</div>';
		$("."+id_content+"").html(loading);
	}

	function loadDaftarHadir() {
		$.ajax({
            type: "POST",
			url: '<?php echo site_url();?>audit/manajemen/daftar_hadir_main',
			dataType: 'html',
            data: { 
                daftar_hadir_id: '<?=$daftar_hadir_id?>' 
            },
			beforeSend: function() {
				placeholderListLampiran('space-formulir');
			},
			success: function(dt) {
				setTimeout(function() {
					$('.space-formulir').html(dt);
				}, 500);
			}
		});
	}

	function loadSeminarKit() {
		$.ajax({
            type: "POST",
			url: '<?php echo site_url();?>audit/manajemen/seminarkit_main',
			dataType: 'html',
            data: { 
                daftar_hadir_id: '<?=$daftar_hadir_id?>' 
            },
			beforeSend: function() {
				placeholderListLampiran('space-formulir');
			},
			success: function(dt) {
				setTimeout(function() {
					$('.space-formulir').html(dt);
				}, 500);
			}
		});
	}

	function loadPresensi() {
		$.ajax({
            type: "POST",
			url: '<?php echo site_url();?>audit/manajemen/presensi_main',
			dataType: 'html',
            data: { 
                daftar_hadir_id: '<?=$daftar_hadir_id?>' 
            },
			beforeSend: function() {
				placeholderListLampiran('space-formulir');
			},
			success: function(dt) {
				setTimeout(function() {
					$('.space-formulir').html(dt);
				}, 500);
			}
		});
	}

    function selectedSuratTugasButton(kelas) {
		$('.daftar-hadir').removeClass("format-st-selected");
		$('.manage-seminarkit').removeClass("format-st-selected");
		$('.rekap-presensi').removeClass("format-st-selected");
		$('.'+kelas).addClass("format-st-selected");
	}

	$(document).ready(function () {
        const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

        <?php
        if (!$detail) {
            ?>
            window.location.href = '<?=site_url()?>audit/manajemen/daftar_hadir';
            <?php
        }
        ?>

        selectedSuratTugasButton('daftar-hadir');
        loadDaftarHadir();

        $('.daftar-hadir').on('click', function() {
            selectedSuratTugasButton('daftar-hadir');
            loadDaftarHadir();
        });

        $('.manage-seminarkit').on('click', function() {
            selectedSuratTugasButton('manage-seminarkit');
            loadSeminarKit();
        });

        $('.rekap-presensi').on('click', function() {
            selectedSuratTugasButton('rekap-presensi');
            loadPresensi();
        });

        $('.share-daftar-hadir').on('click', function() {
            var id = '<?=$daftar_hadir_id?>';
            var link = '<?=site_url()?>api/v1/daftar_hadir/'+btoa(id);

            var tempInput = $('<input>');
            $('body').append(tempInput);
            tempInput.val(link).select();
            document.execCommand('copy');
            tempInput.remove();

            Toast.fire({
                icon: 'success',
                title: 'Link daftar hadir berhasil disalin'
            });
        });

        $('.qr-daftar-hadir').on('click', function() {
            var id = '<?=$daftar_hadir_id?>';
            $.ajax({
                url: '<?php echo site_url();?>api/v1/presensi_qr/'+btoa(id),
                dataType: 'html',
                beforeSend: function() {
                    $.blockUI({ css: {
                        border: 'none',
                        backgroundColor: '#000',
                        '-webkit-border-radius': '10px',
                        '-moz-border-radius': '10px',
                        opacity: .5,
                        color: '#fff'
                    } });
                },
                success: function (data) {
                    setTimeout(function(){
                        $.unblockUI();
                        $('#activator').html(data);
                    }, 500);
                }
            });
        });

        $('.link-penanda-tangan1').on('click', function() {
            var id = '<?=$daftar_hadir_id?>';
            var link = '<?=site_url()?>api/v1/tte/' + btoa(id) + '/' + btoa('ttd1');

            var tempInput = $('<input>');
            $('body').append(tempInput);
            tempInput.val(link).select();
            document.execCommand('copy');
            tempInput.remove();

			Toast.fire({
                icon: 'success',
                title: 'Link Penanda Tangan 1 berhasil disalin'
            });
        });		
        $('.link-penanda-tangan2').on('click', function() {
            var id = '<?=$daftar_hadir_id?>';
            var link = '<?=site_url()?>api/v1/tte/' + btoa(id) + '/' + btoa('ttd2');            var tempInput = $('<input>');
            $('body').append(tempInput);
            tempInput.val(link).select();
            document.execCommand('copy');
            tempInput.remove();

            Toast.fire({
                icon: 'success',
                title: 'Link Penanda Tangan 2 berhasil disalin'
            });
        });
	});
</script>
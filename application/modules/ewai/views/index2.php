<style>
    .progress-rounded {
        background-color: #e0e0e0;
        border-radius: 50px;
        height: 25px;
        overflow: hidden;
    }

    .progress-rounded .progress-bar {
        background-color: #7ed957; /* warna hijau terang seperti gambar */
        border-radius: 50px;
        height: 100%;
        transition: width 0.5s ease;
    }

    .profile-header {
    background-color: #dce6fa;
    border-radius: 10px;
    position: relative;
    overflow: hidden;
  }

  .photo-container {
    width: 160px;
    height: 160px;
    border-radius: 50%;
    background: linear-gradient(#0c1c4d, #5285f0);
    padding: 5px;
    position: relative;
    flex-shrink: 0;
  }

  .photo-container img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
    background-color: white;
  }

  .profile-info h3 {
    color: #1c2a64;
  }

  .badge-container .nip-badge {
    background-color: #6c9ae7;
    color: white;
    font-weight: 800;
    padding: 4px 12px;
    border-radius: 4px;
    display: inline-block;
    margin-bottom: 5px;
    font-size: 18px;
  }

  .info-container {
    font-family: 'Segoe UI', sans-serif;
  }

  .info-row {
    display: flex;
    margin-bottom: 12px;
  }

  .info-label {
	height: fit-content;
    background-color: #6c9ae7;
    color: white;
    padding: 14px 18px;
    font-weight: 600;
    width: 50%;
    border-top-right-radius: 8px;
    border-bottom-right-radius: 50px;
    border-top-left-radius: 0px;
    border-bottom-left-radius: 8px;
  }

  .info-value {
    background-color: #1c2a64;
    color: white;
    padding: 14px 18px;
    font-weight: 600;
    width: 50%;
    border-radius: 15px;
  }

  .products-list>.item {
		padding: 0;
		margin-bottom: 0.75rem;
	}

	.products-list .product-img {
		float: left;
	}

	.products-list .product-title {
		color: #172b4d;
		font-weight: 800;
		overflow-wrap: anywhere;
		font-family: sans-serif;
	}

	.products-list .product-info {
		margin-left: 130px;
	}

	.item-attachment-label {
		padding: 0;
		line-height: 70px;
		width: 115px;
		height: 70px;
		text-align: -webkit-center;
		font-weight: 800;
		font-size: 20px;
		color: #5e6c84;
		background: rgba(9, 30, 66, .04);
		margin-right: 15px;
		font-family: sans-serif;
	}

	.product-grid .product-image {
		position: relative;
		transition: all 0.3s ease 0s;
		padding: 10px;
	}
	.product-grid .product-image a {
		display: block;
	}
	.product-grid .product-image img {
		width: 100%;
		height: 140px;
		object-fit: cover;
	}
	.product-grid .pic-1 {
		opacity: 1;
		transition: all 0.3s ease-out 0s;
	}
	.product-grid:hover .pic-1 {
		opacity: 1;
	}
	.product-grid .pic-2 {
		opacity: 0;
		position: absolute;
		top: 0;
		left: 0;
		transition: all 0.3s ease-out 0s;
	}
	.product-grid:hover .pic-2 {
		opacity: 1;
	}
	.product-grid .social {
		width: 150px;
		padding: 0;
		margin: 0;
		list-style: none;
		cursor: pointer;
		opacity: 0;
		transform: translateY(-50%) translateX(-50%);
		position: absolute;
		top: 60%;
		left: 50%;
		z-index: 1;
		transition: all 0.3s ease 0s;
	}
	.product-grid:hover .social {
		opacity: 1;
		top: 70%;
	}
	.product-grid .social li {
		display: inline-block;
	}
	.product-grid .social li a {
		color: #fff;
		background-color: #333;
		font-size: 16px;
		line-height: 40px;
		text-align: center;
		height: 40px;
		width: 40px;
		margin: 0 2px;
		display: block;
		position: relative;
		transition: all 0.3s ease-in-out;
	}
	.product-grid .social li a:hover {
		color: #fff;
		background-color: #ff5e1f;
	}
	.product-grid .social li a:after, .product-grid .social li a:before {
		content: attr(data-tip);
		color: #fff;
		background-color: #000;
		font-size: 12px;
		letter-spacing: 1px;
		line-height: 20px;
		padding: 1px 5px;
		white-space: nowrap;
		opacity: 0;
		transform: translateX(-50%);
		position: absolute;
		left: 50%;
		top: -30px;
	}
	.product-grid .social li a:after {
		content: "";
		height: 15px;
		width: 15px;
		border-radius: 0;
		transform: translateX(-50%) rotate(45deg);
		top: -20px;
		z-index: -1;
	}
	.product-grid .social li a:hover:after, .product-grid .social li a:hover:before {
		opacity: 1;
	}
	.product-grid .product-discount-label, .product-grid .product-new-label {
		color: #fff;
		background-color: #6c757d !important;
		font-size: 10px;
		text-transform: uppercase;
		padding: 2px 7px;
		display: block;
		position: absolute;
		top: 15px;
		left: 0;
	}
	.product-grid .product-discount-label, .product-grid .product-new-label-0 {
		color: #fff;
		background-color: #3d9970;
		font-size: 10px;
		text-transform: uppercase;
		padding: 2px 7px;
		display: block;
		position: absolute;
		top: 15px;
		left: 0;
	}
	.product-grid .product-discount-label, .product-grid .product-new-label-1 {
		color: #fff;
		background-color: #6c757d;
		font-size: 10px;
		text-transform: uppercase;
		padding: 2px 7px;
		display: block;
		position: absolute;
		top: 15px;
		left: 0;
	}
	.product-grid .product-discount-label, .product-grid .product-new-label-2 {
		color: #fff;
		background-color: #dc3545;
		font-size: 10px;
		text-transform: uppercase;
		padding: 2px 7px;
		display: block;
		position: absolute;
		top: 15px;
		left: 0;
	}
	.product-grid .product-discount-label {
		background-color: #333;
		border-radius: 5px 0px 0px 5px;
		left: auto;
		right: 0;
	}
	.product-grid .rating {
		color: #FFD200;
		font-size: 12px;
		padding: 12px 0 0;
		margin: 0;
		list-style: none;
		position: relative;
		z-index: -1;
	}
	.product-grid .rating li.disable {
		color: rgba(0, 0, 0, 0.2);
	}
	.product-grid .product-content {
		height: auto;
		font-family: 'Roboto';
		background: transparent;
		text-align: center;
		padding: 12px 0;
		margin: 0 auto;
		z-index: 1;
		transition: all 0.3s;
	}
	.product-grid:hover .product-content {
		bottom: 0;
	}
	.product-grid .title {
		font-size: 13px;
		font-weight: 400;
		letter-spacing: 0.5px;
		text-transform: capitalize;
		margin: 0 0 10px;
		transition: all 0.3s ease 0s;
		padding: 0px 15px;
		text-overflow: ellipsis;
		white-space: nowrap;
		overflow: hidden;
	}
	.product-grid .title a {
		color: #828282;
	}
	.product-grid .title a:hover {
		color: #ef5777;
	}
	.product-grid:hover .title a {
		color: #ef5777;
	}
	/*.product-grid .price {
		color: rgb(253 126 20);
		font-size: 14px;
		font-family: Montserrat, sans-serif;
		font-weight: 700;
		letter-spacing: 0.6px;
		margin-bottom: 8px;
		text-align: center;
		transition: all 0.3s;
		padding: 0px 20px;
		text-overflow: ellipsis;
		white-space: nowrap;
		overflow: hidden;
	}*/
	.product-grid .price {
		color: rgb(253 126 20);
		font-size: 12px;
		font-family: Montserrat, sans-serif;
		font-weight: 700;
		letter-spacing: 0.6px;
		margin-bottom: 8px;
		text-align: start;
		transition: all 0.3s;
		padding: 0px 15px;
		overflow: hidden;
	}
	.product-grid .price span {
		color: #999;
		font-size: 13px;
		font-weight: 400;
		text-decoration: line-through;
		margin-left: 3px;
		display: inline-block;
	}
	.product-grid .add-to-cart {
		color: #000;
		font-size: 13px;
		font-weight: 600;
	}

	@media only screen and (max-width: 990px) {
		.product-grid {
			margin-bottom: 30px;
		}
	}

	/* Mobile (Small devices, less than 768px) */
	@media only screen and (max-width: 767px) {
		#floatmenu { display: block; }
		.card-img-top { height: 120px !important; object-fit: cover; }
		.info-container {
			padding-bottom: 90px;
		}
	}

	/* Tablet (Medium devices, 768px to 1024px) */
	@media only screen and (min-width: 768px) and (max-width: 1024px) {
		#floatmenu {
			display: none;
		}

		.card-img-top {
			height: 80px !important;
			object-fit: cover;
		}
	}

	/* Laptop/Desktop (Large devices, more than 1024px) */
	@media only screen and (min-width: 1025px) {
		#floatmenu {
			display: none;
		}

		.card-img-top {
			height: 150px !important;
			object-fit: cover;
		}
	}

	.product-image a {
		cursor: pointer;
	}

	.breadcrumb-wrapper {
		display: none;
	}

	.user-profile-header-banner img {
    width: 100%;
    object-fit: cover;
}
.info-value {
    word-break: break-word;
}

@media only screen and (max-width: 575.98px) {
    .profile-info {
        margin-left: 0 !important;
        width: 100%;
    }
    .profile-info h3 {
        font-size: 1.25rem;
        word-break: break-word;
    }
    .badge-container .nip-badge {
        font-size: 13px !important;
        padding: 7px 12px !important;
        width: 100%;
        white-space: normal;
        word-break: break-word;
        line-height: 1.35;
    }
    /* Tumpuk Label di atas Value agar teks panjang tidak terpotong */
    .info-row {
        flex-direction: column;
        margin-bottom: 10px;
    }
    .info-label {
        width: 100%;
        margin-right: 0 !important;
        padding: 8px 14px;
        font-size: 12px;
        border-radius: 10px 10px 0 0;
    }
    .info-value {
        width: 100%;
        padding: 10px 14px;
        font-size: 13.5px;
        border-radius: 0 0 10px 10px;
    }
}
</style>
<div class="row">
    <div class="col-12">
      <div class="card mb-4">
        <div class="user-profile-header-banner">
          <img src="<?=base_url()?>assets/simwas-assets/dist/img/profile-banner.png" alt="Banner image" class="rounded-top h-px-150">
        </div>
        <div class="user-profile-header d-flex flex-column flex-sm-row text-sm-start text-center mb-4">
          <div class="flex-shrink-0 mt-n2 mx-sm-0 mx-auto">
            <img src="<?=$foto_user?>" alt="user image" class="d-block h-px-130 ms-0 ms-sm-4 rounded user-profile-img object-fit-cover">
          </div>
          <div class="flex-grow-1 mt-3 mt-sm-5">
            <div class="d-flex align-items-md-start align-items-sm-start align-items-center justify-content-md-between justify-content-start mx-3 mx-sm-4 flex-md-row flex-column gap-3">
				<div class="profile-info ms-0 ms-sm-4 w-100">
					<h3 class="fw-bold text-uppercase mb-2"><?= !empty($users->nama) ? $users->nama : '-' ?></h3>
					<div class="badge-container mb-0">
						<?php if (!empty(trim((string) $users->nip))): ?>
							<div class="nip-badge text-uppercase w-100 px-3 px-sm-5"><?= $users->nip ?></div>
						<?php endif; ?>
						<?php if (!empty(trim((string) $users->jabatan))): ?>
							<div class="nip-badge text-uppercase w-100 px-3 px-sm-5 mb-0"><?= $users->jabatan ?></div>
						<?php endif; ?>
					</div>
				</div>  
                <div class="card shadow-none mb-0 border-0 mt-5">
                    <!-- <div class="card-body p-0">
                         <div class="card-title header-elements">
                            <h5 class="m-0 me-2 fs16"><i class="mdi mdi-timer-settings-outline mdi-24px mr-2"></i> Informasi Jam Pelajaran</h5>
                            <div class="card-title-elements ms-auto">
                                <?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($tahun) ? $tahun : date('Y')),'', "id='tahun-diklat' class='form-select form-select-sm w-px-100'")?>
                            </div>
                        </div> 
                        <div id="content-diklat"></div>
                    </div> -->
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
<div class="row">
    <div class="col-12">
        <div class="info-container">
            <div class="info-row">
                <div class="info-label me-2">SATUAN KERJA</div>
                <div class="info-value text-uppercase"><?= !empty($users->satker) ? $users->satker : '-' ?></div>
            </div>
            <div class="info-row">
                <div class="info-label me-2">JABATAN</div>
                <div class="info-value text-uppercase"><?= !empty($users->jabatan) ? $users->jabatan : '-' ?></div>
            </div>
            <div class="info-row">
                <div class="info-label me-2">PANGKAT/GOLONGAN</div>
                <div class="info-value">
                    <?php
                    $gol_pangkat = array_filter([
                        !empty($users->pangkat) ? trim($users->pangkat) : '',
                        !empty($users->golongan) ? trim($users->golongan) : '',
                    ]);
                    echo !empty($gol_pangkat) ? implode(' - ', $gol_pangkat) : '-';
                    ?>
                </div>
            </div>
            <div class="info-row">
                <div class="info-label me-2">EMAIL</div>
                <div class="info-value"><?= !empty($users->email) ? $users->email : '-' ?></div>
            </div>
        </div>
      </div>
      <!-- <div class="col-xl-4 col-lg-4 col-md-4">
        <h5 class="p-0 fs16 ffSystemUi fw600 mb-3"><i class="fa fa-bell text-danger me-2"></i>Announcement</h5>
		<hr class="mt-0">
        <div id="content-announcement"></div> -->

		<?php
		if ($summary_jabatan) {
			?>
			<table class="table table-sm mb-0 mt-4 fs14">
				<thead style="background: #6c9ae7;">
					<tr>
						<td align="center" class="fw800 text-white">Jenis Jabatan</td>
						<td align="center" class="fw800 text-white">Jumlah Eksisting</td>
					</tr>
				</thead>
				<tbody>
					<?php
					$total_jabatan = 0;
					foreach ($summary_jabatan as $row_jabatan) {
						$total_jabatan += $row_jabatan->jumlah;
						if ($row_jabatan->jumlah > 0) {
							?>
							<tr>
								<td align="center" class="fw400" style="color:black;background:#d5e0fb;"><?=$row_jabatan->jabatan?></td>
								<td align="center" class="fw400" style="color:black;background-image: linear-gradient(to right, #c0ffc5, #6b9ae6);"><?=$row_jabatan->jumlah?></td>
							</tr>
							<?php
						}
					}
					?>
				</tbody>
				<tfoot style="background: #6c9ae7;">
					<tr>
						<td align="center" class="fw800 text-white">Total</td>
						<td align="center" class="fw800 text-white"><?=$total_jabatan?></td>
					</tr>
				</tfoot>
			</table>
			<?php
		}
		?>
    </div>
</div>
<div id="activator"></div>
<script>
    function placeholderDiklat(id_content)
    {
      var loading = '';
      loading += '<div class="col-sm-12 p-0">';
      loading += '<div class="ph-item border-0 m-0 p-0">';
      loading += '<div class="ph-col-12 p-0 m-0">';
      loading += '<div class="ph-row">';
      loading += '<div class="ph-col-12 big mt-2"></div>';
      loading += '</div>';
      loading += '</div>';
      loading += '</div>';

      loading += '<div class="ph-item border-0 my-2 p-0">';
      loading += '<div class="ph-col-12 p-0 m-0">';
      loading += '<div class="ph-row">';
      loading += '<div class="ph-col-8 big mt-2"></div>';
      loading += '<div class="ph-col-2 big mt-2 ml-2"></div>';
      loading += '</div>';
      loading += '</div>';
      loading += '</div>';

      loading += '<div class="ph-item border-0 my-2 p-0">';
      loading += '<div class="ph-col-12 p-0 m-0">';
      loading += '<div class="ph-row">';
      loading += '<div class="ph-col-8 big mt-2"></div>';
      loading += '<div class="ph-col-2 big mt-2 ml-2"></div>';
      loading += '</div>';
      loading += '</div>';
      loading += '</div>';

      loading += '<div class="ph-item border-0 mt-2 mb-0 p-0">';
      loading += '<div class="ph-col-12 p-0 m-0">';
      loading += '<div class="ph-row">';
      loading += '<div class="ph-col-8 big mt-2"></div>';
      loading += '<div class="ph-col-2 big mt-2 ml-2"></div>';
      loading += '</div>';
      loading += '</div>';
      loading += '</div>';
      loading += '</div>';
      $("#"+id_content+"").html(loading);
    }

    function loadContentPengumuman() {
      var tahun  = 'ALL';
      var bulan  = 'ALL';
      var tipe   = 'ALL';
      var status = '1';

      $.ajax({
        type: 'POST',
        url: '<?php echo site_url();?>ewai/ewai/pengumuman',
        dataType: 'html',
        data: {
          tahun: tahun, 
          bulan: bulan, 
          tipe: tipe, 
          status: status, 
        },
        beforeSend: function() {
          placeholderDiklat("content-announcement");
        },
        success: function(dt) {
          $('#content-announcement').html(dt);
        }
      });
    }

    function loadContentPengumumanDetail(post_id) {
      $.ajax({
        type: 'POST',
        url: '<?php echo site_url(); ?>ewai/ewai/pengumungan_detail',
        dataType: 'html',
        data: {
          post_id: post_id, 
        },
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
    }

    function loadContentDiklat() {
    //   var tahun = $('#tahun-diklat').val();
      var tahun = '<?=date('Y')?>';
      $.ajax({
        type: 'POST',
        url: '<?php echo site_url();?>ewai/ewai/dashboard_diklat',
        dataType: 'html',
        data: {
          tahun: tahun, 
          pegawai_id: '<?=$users->id?>', 
        },
        beforeSend: function() {
          placeholderDiklat("content-diklat");
        },
        success: function(dt) {
                  setTimeout(function() {
              $('#content-diklat').html(dt);
              }, 500);
        }
      });
    }

    $(document).ready(function() {
        loadContentDiklat();
        loadContentPengumuman();

        $('#tahun-diklat').on('change', function() {
            loadContentDiklat();
        });

        $('body').on('click', '.open-modal-posts', function () {
          var id = $(this).attr('id');
          loadContentPengumumanDetail(id);
        });
    });
</script>
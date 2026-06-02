<?php
if ($daftar_hadir) {
    ?>
    <div class="card border shadow-none fs14 ffRoboto">
        <div class="card-header border-bottom">
            <h3 class="card-title fs14 mt-1"><i class="fa fa-map-marker text-danger mr-2"></i><?=$daftar_hadir->kabkota?> - <?=$daftar_hadir->provinsi?></h3>
            <?php
            if ($akses) {
                ?>
                <div class="card-tools">
                    <button type="button" class="btn btn-tool btn-sm btn-default manage-daftar-hadir" id="<?=$daftar_hadir->id?>"><i class="fa fa-pencil"></i> Ubah Daftar Hadir</button>
                </div>
                <?php
            }
            ?>
        </div>
        <div class="card-body">
            <table class="table table-sm table-bordered mb-0">
                <tr>
                    <td width="25%">Jenis Kegiatan</td>
                    <td width="1%">:</td>
                    <td><?= isset($jenis_kegiatan) ? $jenis_kegiatan : '-' ?></td>
                </tr>
                <tr>
                    <td width="25%">Kategori</td>
                    <td width="1%">:</td>
                    <td><?=$kategori_kegiatan?></td>
                </tr>
                <tr>
                    <td width="25%">Surat Tugas</td>
                    <td width="1%">:</td>
                    <td id="surat_tugas_cell">-</td>
                </tr>
                <tr>
                    <td>Judul</td>
                    <td>:</td>
                    <td><?=$daftar_hadir->judul?></td>
                </tr>
                <tr>
                    <td width="25%">Pelaksana</td>
                    <td width="1%">:</td>
                    <td><?=$daftar_hadir->tim_kerja?></td>
                </tr>
  
                <tr>
                    <td>Lokasi</td>
                    <td>:</td>
                    <td><?=$daftar_hadir->lokasi_detail?></td>
                </tr>
                <tr>
                    <td>Periode</td>
                    <td>:</td>
                    <td><?=tanggal6($daftar_hadir->tanggal_awal, $daftar_hadir->tanggal_akhir)?></td>
                </tr>
                <tr>
                    <td>&nbsp;</td>
                    <td>&nbsp;</td>
                    <td>
                        <?php
                        if ($waktu_pelaksanaan) {
                            foreach ($waktu_pelaksanaan as $waktu) {
                                ?>
                                <div class="d-block">
                                    <button type="button" class="btn btn-sm btn-default mb-1 open-output-daftar-hadir" id="<?=$daftar_hadir->id?>:<?=$waktu->id?>"><i class="fa fa-calendar mr-2"></i><?=tanggal8($waktu->tanggal)?> <i class="fa fa-clock ml-2 mr-1"></i><?= date('H:i', strtotime($waktu->jam_awal)) ?> - <?= date('H:i', strtotime($waktu->jam_akhir)) ?></button> 
                                    <?php
                                    if ($akses) {
                                        ?>
                                        <button type="button" class="btn btn-sm btn-danger mb-1 delete-waktu-daftar-hadir" id="<?=$daftar_hadir->id?>:<?=$waktu->id?>"><i class="fa fa-trash"></i></button>
                                        <button type="button" class="btn btn-sm btn-default mb-1 edit-waktu-daftar-hadir" id="<?=$daftar_hadir->id?>:<?=$waktu->id?>"><i class="fa fa-pencil"></i></button>
                                        <?php
                                    }
                                    ?>
                                </div>
                                <?php
                            }
                        } else {
                            
                        }
                        ?>
                    </td>
                </tr>
                <tr>
                    <td>Lampiran</td>
                    <td>:</td>
                    <td class="p-0">
                        <ul class="nav nav-tabs" id="custom-content-below-<?=$daftar_hadir->id?>-tab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="custom-content-below-<?=$daftar_hadir->id?>-linkzoom-tab" data-toggle="pill" href="#custom-content-below-<?=$daftar_hadir->id?>-linkzoom" role="tab" aria-controls="custom-content-below-<?=$daftar_hadir->id?>-linkzoom" aria-selected="true">Link Zoom</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="custom-content-below-<?=$daftar_hadir->id?>-vb-tab" data-toggle="pill" href="#custom-content-below-<?=$daftar_hadir->id?>-vb" role="tab" aria-controls="custom-content-below-<?=$daftar_hadir->id?>-vb" aria-selected="false">Virtual Background</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="custom-content-below-<?=$daftar_hadir->id?>-materi-tab" data-toggle="pill" href="#custom-content-below-<?=$daftar_hadir->id?>-materi" role="tab" aria-controls="custom-content-below-<?=$daftar_hadir->id?>-materi" aria-selected="false">Materi</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="custom-content-below-<?=$daftar_hadir->id?>-deklarasi-tab" data-toggle="pill" href="#custom-content-below-<?=$daftar_hadir->id?>-deklarasi" role="tab" aria-controls="custom-content-below-<?=$daftar_hadir->id?>-deklarasi" aria-selected="false">Deklarasi</a>
                            </li>
                        </ul>   
                        <div class="tab-content" id="custom-content-below-<?=$daftar_hadir->id?>-tabContent">
                            <div class="tab-pane fade p-2 show active" id="custom-content-below-<?=$daftar_hadir->id?>-linkzoom" role="tabpanel" aria-labelledby="custom-content-below-<?=$daftar_hadir->id?>-linkzoom-tab">
                                <?php if ($daftar_hadir->link_zoom != '') { echo '<a href="'.$daftar_hadir->link_zoom.'" target="_blank" class="btn btn-sm btn-primary d-block" style="overflow-wrap: anywhere;"><i class="fa fa-link mr-2"></i>'.$daftar_hadir->link_zoom.'</a>'; } else { echo '<h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2"><i class="fa fa-info-circle mr-1"></i>Link Zoom belum tersedia</h6>'; } ?>
                                <?php
                                if ($akses) {
                                    ?>
                                    <button type="button" class="btn btn-sm btn-default btn-block manage-link-daftar-hadir mt-2" id="<?=$daftar_hadir->id?>"><i class="fa fa-pencil mr-1"></i>Kelola Link</button>
                                    <?php
                                }
                                ?>
                            </div>
                            <div class="tab-pane fade p-2" id="custom-content-below-<?=$daftar_hadir->id?>-vb" role="tabpanel" aria-labelledby="custom-content-below-<?=$daftar_hadir->id?>-vb-tab">
                                <?php
                                if ($lampiran_vb) {
                                    echo '<ul class="products-list mb-3 ul-attachment">';
                                    foreach ($lampiran_vb as $vb) {
                                        ?>
                                        <li class="item item-attachment">
                                            <div class="product-img item-attachment-label"><?=strtoupper(strtolower($vb->file_tipe))?></div>
                                            <div class="product-info item-attachment-info" id="product-info">
                                                <a href="<?=base_url().'uploads/lampiran/'.$vb->file_pendukung?>" target="_blank" class="product-title"><?=$vb->file_pendukung?></a> <?php if (trim($vb->keterangan) != '') { echo '<span>('.$vb->keterangan.')</span>'; } ?>
                                                <br>
                                                <span class="item-attachment-time">
                                                    Added <?=date('M d', strtotime($vb->created_on))?> at <?=date('H:i A', strtotime($vb->created_on))?> - 
                                                    <?php
                                                    if ($akses) {
                                                        ?>
                                                        <a class="delete-lampiran-daftar-hadir" id="<?=$daftar_hadir->id?>:VIRTUAL BACKGROUND:<?=$vb->id?>"><u>Hapus</u></a>
                                                        <?php
                                                    }
                                                    ?>
                                                </span>
                                            </div>
                                        </li>
                                        <?php
                                    }
                                    echo '</ul>';
                                } else {
                                    ?>
                                    <h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2"><i class="fa fa-info-circle mr-1"></i>Virtual Background belum tersedia</h6>
                                    <?php
                                }
                                ?>
                                <?php
                                if ($akses) {
                                    ?>
                                    <button type="button" class="btn btn-sm btn-default btn-block add-lampiran-daftar-hadir mt-2" id="<?=$daftar_hadir->id?>:VIRTUAL BACKGROUND"><i class="fa fa-plus mr-1"></i>Tambah Lampiran</button>
                                    <?php
                                }
                                ?>
                            </div>
                            <div class="tab-pane fade p-2" id="custom-content-below-<?=$daftar_hadir->id?>-materi" role="tabpanel" aria-labelledby="custom-content-below-<?=$daftar_hadir->id?>-materi-tab">
                            <?php
                                if ($lampiran_materi) {
                                    echo '<ul class="products-list mb-3 ul-attachment">';
                                    foreach ($lampiran_materi as $materi) {
                                        ?>
                                        <li class="item item-attachment">
                                            <div class="product-img item-attachment-label"><?=strtoupper(strtolower($materi->file_tipe))?></div>
                                            <div class="product-info item-attachment-info" id="product-info">
                                                <a href="<?=base_url().'uploads/lampiran/'.$materi->file_pendukung?>" target="_blank" class="product-title"><?=$materi->file_pendukung?></a> <?php if (trim($materi->keterangan) != '') { echo '<span>('.$materi->keterangan.')</span>'; } ?>
                                                <br>
                                                <span class="item-attachment-time">
                                                    Added <?=date('M d', strtotime($materi->created_on))?> at <?=date('H:i A', strtotime($materi->created_on))?> - 
                                                    <?php
                                                    if ($akses) {
                                                        ?>
                                                        <a class="delete-lampiran-daftar-hadir" id="<?=$daftar_hadir->id?>:MATERI:<?=$materi->id?>"><u>Hapus</u></a>
                                                        <?php
                                                    }
                                                    ?>
                                                </span>
                                            </div>
                                        </li>
                                        <?php
                                    }
                                    echo '</ul>';
                                } else {
                                    ?>
                                    <h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2"><i class="fa fa-info-circle mr-1"></i>Materi belum tersedia</h6>
                                    <?php
                                }
                                ?>
                                <?php
                                if ($akses) {
                                    ?>
                                    <button type="button" class="btn btn-sm btn-default btn-block add-lampiran-daftar-hadir mt-2" id="<?=$daftar_hadir->id?>:MATERI"><i class="fa fa-plus mr-1"></i>Tambah Lampiran</button>
                                    <?php
                                }
                                ?>
                            </div>
                            <div class="tab-pane fade p-2" id="custom-content-below-<?=$daftar_hadir->id?>-deklarasi" role="tabpanel" aria-labelledby="custom-content-below-<?=$daftar_hadir->id?>-deklarasi-tab">
                            <?php
                                if ($lampiran_deklarasi) {
                                    echo '<ul class="products-list mb-3 ul-attachment">';
                                    foreach ($lampiran_deklarasi as $deklarasi) {
                                        ?>
                                        <li class="item item-attachment">
                                            <div class="product-img item-attachment-label"><?=strtoupper(strtolower($deklarasi->file_tipe))?></div>
                                            <div class="product-info item-attachment-info" id="product-info">
                                                <a href="<?=base_url().'uploads/lampiran/'.$deklarasi->file_pendukung?>" target="_blank" class="product-title"><?=$deklarasi->file_pendukung?></a> <?php if (trim($deklarasi->keterangan) != '') { echo '<span>('.$deklarasi->keterangan.')</span>'; } ?>
                                                <br>
                                                <span class="item-attachment-time">
                                                    Added <?=date('M d', strtotime($deklarasi->created_on))?> at <?=date('H:i A', strtotime($deklarasi->created_on))?> - 
                                                    <?php
                                                    if ($akses) {
                                                        ?>
                                                        <a class="delete-lampiran-daftar-hadir" id="<?=$daftar_hadir->id?>:DEKLARASI:<?=$deklarasi->id?>"><u>Hapus</u></a>
                                                        <?php
                                                    }
                                                    ?>
                                                </span>
                                            </div>
                                        </li>
                                        <?php
                                    }
                                    echo '</ul>';
                                } else {
                                    ?>
                                    <h6 class="ffRoboto text-center bg-empty fs14 mb-0 py-2"><i class="fa fa-info-circle mr-1"></i>Deklarasi belum tersedia</h6>
                                    <?php
                                }
                                ?>
                                <?php
                                if ($akses) {
                                    ?>
                                    <button type="button" class="btn btn-sm btn-default btn-block add-lampiran-daftar-hadir mt-2" id="<?=$daftar_hadir->id?>:DEKLARASI"><i class="fa fa-plus mr-1"></i>Tambah Lampiran</button>
                                    <?php
                                }
                                ?>
                            </div>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    </div>
    <?php
} else {
    ?>
    <div class="text-center ffRoboto">
        <img src="<?=base_url().'assets/simwas-assets/dist/img/daftar-hadir-digital.png'?>" class="img-fluid w-75">
        <h3 class="fw800 ffSystemUi">Daftar Hadir Belum Tersedia</h3>
    </div>
    <?php
}
?>
<script type="text/javascript">
    function loadDaftarHadirForm(daftar_hadir_id) {
        $.ajax({
            type: 'POST',
			url: '<?php echo site_url();?>audit/manajemen/daftar_hadir_form2',
            data: {
                daftar_hadir_id: daftar_hadir_id
            },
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

    function loadDaftarHadirLampiranForm(daftar_hadir_id, kategori) {
        $.ajax({
            type: 'POST',
			url: '<?php echo site_url();?>audit/manajemen/daftar_hadir_lampiran_form2',
            data: {
                daftar_hadir_id: daftar_hadir_id,
                kategori: kategori
            },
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
			success: function(dt) {
				setTimeout(function(){
					$.unblockUI();
					$('#activator').html(dt);
				}, 500);
			}
		});
    }

    function loadDaftarHadirLinkForm(daftar_hadir_id) {
        $.ajax({
            type: 'POST',
			url: '<?php echo site_url();?>audit/manajemen/daftar_hadir_link_form2',
            data: {
                daftar_hadir_id: daftar_hadir_id
            },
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
			success: function(dt) {
				setTimeout(function(){
					$.unblockUI();
					$('#activator').html(dt);
				}, 500);
			}
		});
    }

    function loadDaftarHadirWaktu(daftar_hadir_id, daftar_hadir_waktu_id) {
        $.ajax({
            type: 'POST',
			url: '<?php echo site_url();?>audit/manajemen/daftar_hadir_waktu_form2',
            data: {
                daftar_hadir_id: daftar_hadir_id,
                daftar_hadir_waktu_id: daftar_hadir_waktu_id
            },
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
			success: function(dt) {
				setTimeout(function(){
					$.unblockUI();
					$('#activator').html(dt);
				}, 500);
			}
		});
    }

    function deleteDaftarHadirWaktu(daftar_hadir_id, daftar_hadir_waktu_id) {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$.ajax({
			type: 'POST',
			url: '<?php echo site_url('/audit/manajemen/daftar_hadir_waktu_delete') ?>',
			data: {
                daftar_hadir_id: daftar_hadir_id, 
                daftar_hadir_waktu_id: daftar_hadir_waktu_id
            },
			dataType: 'json',
			success: function (dt) {
				Toast.fire({
					icon: dt.status,
					title: dt.msg
				});

				if (dt.status == 'success') {
                    loadDaftarHadirDetail('<?=$daftar_hadir_id?>');
				}
			}
		});
	}

    function deleteDaftarHadirLampiran(daftar_hadir_id, kategori, daftar_hadir_lampiran_id) {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$.ajax({
			type: 'POST',
			url: '<?php echo site_url('/audit/manajemen/daftar_hadir_lampiran_delete') ?>',
			data: {
                daftar_hadir_id: daftar_hadir_id, 
                kategori: kategori, 
                daftar_hadir_lampiran_id: daftar_hadir_lampiran_id
            },
			dataType: 'json',
			success: function (dt) {
				Toast.fire({
					icon: dt.status,
					title: dt.msg
				});

				if (dt.status == 'success') {
                    loadDaftarHadirDetail('<?=$daftar_hadir_id?>');
				}
			}
		});
	}
    
    $(document).ready(function(){
        const Toast = Swal.mixin({
			toast: true,
			position: 'top-end',
			showConfirmButton: false,
			timer: 3000
		});

        $('.manage-daftar-hadir').on('click', function() {
            var daftar_hadir_id = $(this).attr('id');
			loadDaftarHadirForm(daftar_hadir_id);
		});

        $('.open-output-daftar-hadir').on('click', function() {
            var daftar_hadir_id = $(this).attr('id').split(':')[0];
            var daftar_hadir_waktu_id = $(this).attr('id').split(':')[1];
			loadDaftarHadirOutput(daftar_hadir_id, daftar_hadir_waktu_id);
		});

        $('.edit-waktu-daftar-hadir').on('click', function() {
            var daftar_hadir_id = $(this).attr('id').split(':')[0];
            var daftar_hadir_waktu_id = $(this).attr('id').split(':')[1];
			loadDaftarHadirWaktu(daftar_hadir_id, daftar_hadir_waktu_id);
		});

        $('.delete-waktu-daftar-hadir').on('click', function() {
            var daftar_hadir_id = $(this).attr('id').split(':')[0];
            var daftar_hadir_waktu_id = $(this).attr('id').split(':')[1];
            var setuju = confirm('Apakah anda yakin akan menghapus jadwal ini?');
			if(setuju==true) {
				deleteDaftarHadirWaktu(daftar_hadir_id, daftar_hadir_waktu_id);
			}
		});

        $('.add-lampiran-daftar-hadir').on('click', function() {
            var daftar_hadir_id = $(this).attr('id').split(':')[0];
            var kategori        = $(this).attr('id').split(':')[1];
			loadDaftarHadirLampiranForm(daftar_hadir_id, kategori);
		});

        $('.delete-lampiran-daftar-hadir').on('click', function() {
            var daftar_hadir_id          = $(this).attr('id').split(':')[0];
            var kategori                 = $(this).attr('id').split(':')[1];
            var daftar_hadir_lampiran_id = $(this).attr('id').split(':')[2];
            var setuju = confirm('Apakah anda yakin akan menghapus lampiran ini?');
			if(setuju==true) {
				deleteDaftarHadirLampiran(daftar_hadir_id, kategori, daftar_hadir_lampiran_id);
			}
		});

        $('.manage-link-daftar-hadir').on('click', function() {
            var daftar_hadir_id = $(this).attr('id');
			loadDaftarHadirLinkForm(daftar_hadir_id);
		});
	});

</script>
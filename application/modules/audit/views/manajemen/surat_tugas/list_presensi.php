<div class="card shadow-none border m-0">
    <div class="card-body text-center p-0">
        <?php
        if (!$daftar_lokasi) {
            ?>
            <div class="text-center ffRoboto">
                <img src="<?=base_url().'assets/simwas-assets/dist/img/daftar-hadir-digital.png'?>" class="img-fluid w-50">
                <h3 class="fw800 ffSystemUi">Daftar Hadir Belum Tersedia</h3>
                <h5 class="fw200 ffSystemUi fs14">Silahkan membuat daftar hadir terlebih dahulu pada bagian Kelola Daftar Hadir</h5>
            </div>
            <?php
        } else {
            ?>
            <div class="card card-primary card-outline card-outline-tabs m-0 shadow-none">
                <div class="card-header p-0 border-bottom-0">
                    <ul class="nav nav-tabs fs14 ffRoboto" id="custom-content-below-tab" role="tablist">
                        <?php
                        $no = 0;
                        foreach ($daftar_lokasi as $row) {
                            ?>
                            <li class="nav-item">
                                <a class="px-2 py-1 nav-link <?php if ($no == '0') { echo 'active'; } ?>" id="custom-content-below-presensi-<?=$row->id?>-tab" data-toggle="pill" href="#custom-content-below-presensi-<?=$row->id?>" role="tab" aria-controls="custom-content-below-presensi-<?=$row->id?>" aria-selected="<?php if ($no == '0') { echo 'true'; } else { echo 'false'; } ?>"><?=$row->lokasi_detail?></a>
                            </li>
                            <?php
                            $no++;
                        }
                        ?>
                    </ul>
                    <div class="tab-content p-3" id="custom-content-below-tabContent">
                        <?php
                        $no = 0;
                        foreach ($daftar_lokasi as $row) {
                            $detail  = $this->daftar_hadir_model->get_daftar_hadir_detail($row->id);
                            $waktu   = $this->daftar_hadir_waktu_model->get_list($row->id);
                            $peserta = $this->daftar_hadir_pegawai_model->get_group_by_name($row->id, 'ALL', 'ALL');
                            
                            // Ensure data is an array, not null or false
                            if (!is_array($waktu)) { $waktu = array(); }
                            if (!is_array($peserta)) { $peserta = array(); }
                            ?>
                            <div class="tab-pane fade <?php if ($no == '0') { echo 'active show'; } ?>" id="custom-content-below-presensi-<?=$row->id?>" role="tabpanel" aria-labelledby="custom-content-below-presensi-<?=$row->id?>-tab">
                                <img src="<?php echo base_url(); ?>uploads/logo-kementrans.png" class="brand-image-logo mt-3">
                                <br>
                                <div class="row">
                                    <div class="col-sm-4 align-self-center">
                                        <hr class="hr-dash my-2">
                                    </div>
                                    <div class="col-sm-4">
                                        <h3 class="fw800 ffSystemUi mb-0 colorPrimary">SIMWAS</h3>
                                    </div>
                                    <div class="col-sm-4 align-self-center">
                                        <hr class="hr-dash my-2">
                                    </div>
                                    <div class="col-sm-12">
                                        <h5 class="fs16 ffSystemUi fw200 mb-0 mt-3">DAFTAR HADIR DAN TANDA TERIMA SEMINAR KIT</h5>
                                        <h5 class="fs16 ffSystemUi fw200 mb-3"><?php echo !empty($detail->pelaksana) ? strtoupper(strtolower($detail->pelaksana)) : ''; ?></h5>
                                        <h5 class="fs18 ffSystemUi colorPrimary fw600 mb-3 mt-3"><?php echo !empty($detail->judul) ? '"'.$detail->judul.'"' : ''; ?></h5>
                                        <h5 class="fs16 ffSystemUi text-orange fw600 mb-1"><i class="fa fa-map-marker mr-1"></i><?php echo !empty($detail->lokasi_detail) ? $detail->lokasi_detail : '-'; ?></h5>
                                        <h5 class="fs16 ffSystemUi text-orange fw400 mb-3"><i class="fa fa-calendar mr-1"></i><?php echo !empty($detail->tanggal_awal) && !empty($detail->tanggal_akhir) ? tanggal6($detail->tanggal_awal, $detail->tanggal_akhir) : '-'; ?></h5>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="table-responsive">
                                            <table class="table table-sm table-striped table-bordered fs14 ffRoboto mb-0" id="table-participant-<?=$row->id?>">
                                                <thead>
                                                    <tr>
                                                        <td rowspan="<?php echo (count($waktu) > 0 && $detail->is_jam == 1) ? 2 : 1; ?>" class="align-middle" align="center">NO</td>
                                                        <td rowspan="<?php echo (count($waktu) > 0 && $detail->is_jam == 1) ? 2 : 1; ?>" class="align-middle" align="center">NAMA</td>
                                                        <td rowspan="<?php echo (count($waktu) > 0 && $detail->is_jam == 1) ? 2 : 1; ?>" class="align-middle" align="center">JABATAN</td>
                                                        <td rowspan="<?php echo (count($waktu) > 0 && $detail->is_jam == 1) ? 2 : 1; ?>" class="align-middle" align="center">SATKER/INSTANSI</td>
                                                        <td rowspan="<?php echo (count($waktu) > 0 && $detail->is_jam == 1) ? 2 : 1; ?>" class="align-middle" align="center">JML PRESENSI</td>
                                                        <?php if (count($waktu) > 0): ?>
                                                            <?php foreach ($waktu as $row_waktu): ?>
                                                                <?php if ($detail->is_jam == 1): ?>
                                                                    <td colspan="<?php echo (isset($detail->kategori) && ($detail->kategori == 2 || $detail->kategori == 3)) ? (isset($detail->kategori) && $detail->kategori == 3 ? 3 : 2) : 2; ?>" class="align-middle" align="center"><?= tanggal2($row_waktu->tanggal) ?></td>
                                                                <?php else: ?>
                                                                    <td class="align-middle" align="center"><?= tanggal2($row_waktu->tanggal) ?></td>
                                                                <?php endif; ?>
                                                            <?php endforeach; ?>
                                                        <?php endif; ?>
                                                        <?php
                                                        if ($detail->tanda_terima == '1') {
                                                            ?>
                                                            <td rowspan="<?php echo (count($waktu) > 0 && $detail->is_jam == 1) ? 2 : 1; ?>" class="align-middle" align="center">SEMINAR KIT</td>
                                                            <?php
                                                        }
                                                        ?>
                                                        <td rowspan="<?php echo (count($waktu) > 0 && $detail->is_jam == 1) ? 2 : 1; ?>" class="align-middle" align="center">LOKASI</td>
                                                        <td rowspan="<?php echo (count($waktu) > 0 && $detail->is_jam == 1) ? 2 : 1; ?>" class="align-middle" align="center">AKSI</td>
                                                    </tr>
                                                    <?php if (count($waktu) > 0 && $detail->is_jam == 1): ?>
                                                    <tr>
                                                        <?php foreach ($waktu as $row_waktu): ?>
                                                            <td align="center">Check In</td>
                                                            <td align="center">Check Out</td>
                                                            <?php if (isset($detail->kategori) && $detail->kategori == 3): ?>
                                                            <?php 
                                                            $kategori_nama = '';
                                                            if ($detail->kategori == 1) { $kategori_nama = 'Penugasan'; }
                                                            else if ($detail->kategori == 2) { $kategori_nama = 'Pengawasan'; }
                                                            else if ($detail->kategori == 3) { $kategori_nama = 'Lembur'; }
                                                            else if ($detail->kategori == 4) { $kategori_nama = 'RDK'; }
                                                            ?>
                                                            <td align="center">Durasi <?=$kategori_nama?></td>
                                                            <?php endif; ?>
                                                        <?php endforeach; ?>
                                                    </tr>
                                                    <?php endif; ?>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $no = 1;
                                                    foreach ($peserta as $row_peserta) {
                                                        $summary_tanggal = $this->daftar_hadir_pegawai_model->get_presensi_by_name2($row->id, 'ALL', $row_peserta->nama, 'DAFTAR HADIR');
                                                        ?>
                                                        <tr>
                                                            <td align="center" width="1%"><?=$no++?></td>
                                                            <td align="left">
                                                                <span class="ffSystemUi fw400"><?=$row_peserta->nama?></span><br>
                                                                <?php if ($row_peserta->no_telp != '') { echo $row_peserta->no_telp.'<br>'; } ?>
                                                                <?php if ($row_peserta->email != '') { echo $row_peserta->email.'<br>'; } ?>
                                                                <?php if ($row_peserta->peran == 1) { echo 'Internal'; } else if ($row_peserta->peran == 3) { echo 'Narasumber'; } else { echo 'Eksternal'; } ?>
                                                            </td>
                                                            <td align="left">
                                                                <?php if ($row_peserta->jabatan != '') { echo $row_peserta->jabatan; } else { echo '-'; } ?>
                                                            </td>
                                                            <td align="left">
                                                                <?php if ($row_peserta->organisasi != '') { echo $row_peserta->organisasi; } else { echo '-'; } ?>
                                                            </td>
                                                            <td align="center" width="1%"><span class="fw600 ffSystemUi <?php if (COUNT($summary_tanggal) > COUNT($waktu)) { echo 'text-danger'; } else if (COUNT($summary_tanggal) == COUNT($waktu)) { echo 'text-success'; } ?>"><?=COUNT($summary_tanggal)?>x</span></td>
                                                            <?php
                                                            foreach ($waktu as $row_waktu) {
                                                                $result_tanggal = $this->daftar_hadir_pegawai_model->get_presensi_by_name($row->id, $row_waktu->tanggal, $row_peserta->nama, 'DAFTAR HADIR');
                                                                if ($detail->is_jam == 1) {
                                                                    ?>
                                                                    <td width="8%" class="align-middle">
                                                                        <?php
                                                                        if ($result_tanggal && $result_tanggal->jam_checkin != '00:00:00') {
                                                                            echo date('H:i', strtotime($result_tanggal->jam_checkin));
                                                                        } else {
                                                                            echo '-';
                                                                        }
                                                                        ?>
                                                                    </td>
                                                                    <td width="8%" class="align-middle">
                                                                        <?php
                                                                        if ($result_tanggal && $result_tanggal->jam_checkout != '00:00:00') {
                                                                            echo date('H:i', strtotime($result_tanggal->jam_checkout));
                                                                        } else {
                                                                            echo '-';
                                                                        }
                                                                        ?>
                                                                    </td>
                                                                    <?php if (isset($detail->kategori) && $detail->kategori == 3): ?>
                                                                    <td width="8%" class="align-middle">
                                                                        <?php
                                                                        if ($result_tanggal) {
                                                                            $jam_checkin = isset($result_tanggal->jam_checkin) ? trim($result_tanggal->jam_checkin) : '';
                                                                            $jam_checkout = isset($result_tanggal->jam_checkout) ? trim($result_tanggal->jam_checkout) : '';
                                                                            
                                                                            if (!empty($jam_checkin) && !empty($jam_checkout) && $jam_checkin != '00:00:00' && $jam_checkout != '00:00:00') {
                                                                                $time_checkin = strtotime($jam_checkin);
                                                                                $time_checkout = strtotime($jam_checkout);
                                                                                $total_detik = abs($time_checkout - $time_checkin);
                                                                                
                                                                                $jam = intdiv($total_detik, 3600);
                                                                                $sisa_detik = $total_detik % 3600;
                                                                                $menit = intdiv($sisa_detik, 60);
                                                                                $detik = $sisa_detik % 60;
                                                                                echo sprintf('%02d:%02d:%02d', $jam, $menit, $detik);
                                                                            } else {
                                                                                echo '-';
                                                                            }
                                                                        } else {
                                                                            echo '-';
                                                                        }
                                                                        ?>
                                                                    </td>
                                                                    <?php endif; ?>
                                                                    <?php
                                                                } else {
                                                                    ?>
                                                                    <td width="8%" class="align-middle"><?php if ($result_tanggal) { echo '<i class="fa fa-check-circle text-success" style="font-size: 20px;"></i>'; } else { echo '<i class="fa fa-times-circle text-danger" style="font-size: 20px;"></i>'; } ?></td>
                                                                    <?php
                                                                }
                                                            }
                                                            ?>
                                                            <?php
                                                            if ($detail->tanda_terima == '1') {
                                                                $result_seminarkit = $this->daftar_hadir_pegawai_model->get_presensi_by_name($row->id, 'ALL', $row_peserta->nama, 'SEMINAR KIT');
                                                                ?>
                                                                <td width="8%" class="align-middle"><?php if ($result_seminarkit) { echo '<i class="fa fa-check-circle text-success" style="font-size: 20px;"></i>'; } else { echo '<i class="fa fa-times-circle text-danger" style="font-size: 20px;"></i>'; } ?></td>
                                                                <?php
                                                            }
                                                            ?>
                                                            <td class="align-middle">
                                                                <?php
                                                                if ($row_peserta->alamat != '') {
                                                                    if ($row_peserta->latlng != '' && $row_peserta->latlng != '0,0') {
                                                                        $latlng = explode(',', $row_peserta->latlng);
                                                                        ?>
                                                                        <a class="btn btn-sm btn-default" href="https://www.google.com/maps/search/?api=1&query=<?=$latlng[0]?>,<?=$latlng[1]?>" target="_blank" class="text-primary fs14"><i class="fa fa-map-marker"></i> Lihat</a>
                                                                        <?php
                                                                    } else {
                                                                        echo '-';
                                                                    }
                                                                } else {
                                                                    echo '-';
                                                                }
                                                                ?>
                                                            </td>
                                                            <td width="8%" class="align-middle" align="center">
                                                                <?php
                                                                if ($akses) {
                                                                    ?>
                                                                    <button type="button" class="btn btn-sm btn-primary manage-presensi" id="<?=$row->id?>:<?=$row_peserta->nama?>" title="Kelola Presensi"><i class="fa fa-pencil"></i></button>
                                                                    <button type="button" class="btn btn-sm btn-danger delete-presensi" id="<?=$row->id?>:ALL:<?=$row_peserta->nama?>:ALL" title="Hapus Presensi"><i class="fa fa-trash"></i></button>
                                                                    <?php
                                                                } else {
                                                                    echo '-';
                                                                }
                                                                ?>
                                                            </td>
                                                        </tr>
                                                        <?php
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <script type="text/javascript">
                                $(document).ready(function(){
                                    $("#table-participant-<?=$row->id?>").dataTable({
                                        "dom": '<"dt-buttons"Bfli>rtp',
                                        "paging": false,
                                        "responsive": false,
                                        "autoWidth": false,
                                        "fixedHeader": false,
                                        "buttons": [
                                        'colvis',
                                        'copyHtml5',
                                        // 'csvHtml5',
                                        // 'excelHtml5',
                                        // 'pdfHtml5',
                                        // 'print'
                                        ],
                                    });
                                });
                            </script>
                            <?php
                            $no++;
                        }
                        ?>
                    </div>
                </div>
            </div>
            <?php
        }
        ?>
    </div>
</div>
<script type="text/javascript">
    function managePresensi(daftar_hadir_id, pegawai_nama) {
        var send_url = '<?php echo site_url();?>audit/manajemen/presensi_manage';
        $.ajax({
            type: 'POST',
			url: send_url,
			dataType: 'html',
            data: {
                daftar_hadir_id: daftar_hadir_id,
                pegawai_nama: pegawai_nama,
                internal_id: '<?=$internal_id?>',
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

    function deletePresensi(daftar_hadir_id, tanggal, pegawai_nama, kategori) {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$.ajax({
			type: 'POST',
			url: '<?php echo site_url('/audit/manajemen/presensi_delete') ?>',
			data: {
                daftar_hadir_id: daftar_hadir_id,
                tanggal: tanggal,
                pegawai_nama: pegawai_nama,
                kategori: kategori,
            },
			dataType: 'json',
			success: function (dt) {
				Toast.fire({
					icon: dt.status,
					title: dt.msg
				});

				if (dt.status == 'success') {
					loadPresensi('<?=$internal_id?>');
				}
			}
		});
	}

    function deletePresensiDetail(id) {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$.ajax({
			type: 'POST',
			url: '<?php echo site_url('/audit/manajemen/presensi_delete_detail') ?>',
			data: {
                id: id,
            },
			dataType: 'json',
			success: function (dt) {
				Toast.fire({
					icon: dt.status,
					title: dt.msg
				});

				if (dt.status == 'success') {
					loadPresensi('<?=$internal_id?>');
                    $('#form-presensi-modal').modal('hide');
				}
			}
		});
	}

    $(document).ready(function(){
        $('.manage-presensi').on('click', function(e) {
			var daftar_hadir_id = $(this).attr('id').split(':')[0];
			var pegawai_nama    = $(this).attr('id').split(':')[1];
            managePresensi(daftar_hadir_id, pegawai_nama);
			e.preventDefault();
		});

        $('.delete-presensi').on('click', function(e) {
			var daftar_hadir_id = $(this).attr('id').split(':')[0];
			var tanggal         = $(this).attr('id').split(':')[1];
			var pegawai_nama    = $(this).attr('id').split(':')[2];
			var kategori        = $(this).attr('id').split(':')[3];
			var setuju = confirm('Apakah anda yakin akan menghapus presensi ini?');
            if(setuju==true) {
                deletePresensi(daftar_hadir_id, tanggal, pegawai_nama, kategori);
            }
			e.preventDefault();
		});
    });
</script>
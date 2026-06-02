<div class="row">
    <div class="col-sm-12">
        <table class="table table-sm table-hover ffRoboto mb-0" id="dataTablesTiket">
            <thead class="ffSystemUi fw600">
                <tr>
                    <th class="align-middle text-center">No</th>
                    <th class="align-middle text-center" colspan="2">Pemohon</th>
                    <th class="align-middle text-center">Judul</th>
                    <th class="align-middle text-center">Tanggal Pengajuan</th>
                    <?php
                    if ($status_tiket == 'CLOSE') {
                        ?>
                        <th class="align-middle text-center">Tanggal Selesai</th>
                        <?php
                        }
                    ?>
                    <th class="align-middle text-center">Assigned</th>
                    <th class="align-middle text-center">Status</th>
                    <th class="align-middle text-center">Prioritas</th>
                    <th class="align-middle text-center">Tags</th>
                    <?php
                    if ($status_tiket == 'CLOSE') {
                        ?>
                        <th class="align-middle text-center">Rating</th>
                        <?php
                    }
                    ?>
                    <th class="align-middle text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($result as $row) {
                    if ($row->status == 1) {
                        $status_color = 'warning';
                        $status_icon  = 'fa fa-info-circle';
                    } else if ($row->status == 2) {
                        $status_color = 'success';
                        $status_icon  = 'fa fa-random';
                    } else if ($row->status == 3) {
                        $status_color = 'danger';
                        $status_icon  = 'fa fa-times-circle';
                    } else if ($row->status == 4) {
                        $status_color = 'warning';
                        $status_icon  = 'fa fa-hourglass-2';
                    } else if ($row->status == 5) {
                        $status_color = 'success';
                        $status_icon  = 'fa fa-check-circle';
                    } else if ($row->status == 6) {
                        $status_color = 'danger';
                        $status_icon  = 'fa fa-times-circle';
                    } else if ($row->status == 7) {
                        $status_color = 'primary';
                        $status_icon  = 'fa fa-clock';
                    } else if ($row->status == 8) {
                        $status_color = 'warning';
                        $status_icon  = 'fa fa-clock';
                    } else if ($row->status == 9) {
                        $status_color = 'warning';
                        $status_icon  = 'fa fa-hourglass-2';
                    } else if ($row->status == 10) {
                        $status_color = 'success';
                        $status_icon  = 'fa fa-check-circle';
                    }

                    if ($row->eksternal == 1) {
                        $foto_pemohon = base_url().'/assets/simwas-assets/dist/img/user_blank.png';
                    } else {
                        if ($row->pemohon_foto == '0' || $row->pemohon_foto == '') {
                            $foto_pemohon = base_url().'/assets/simwas-assets/dist/img/user_blank.png';
                        } else {
                            $foto_pemohon = $row->pemohon_foto;
                        }
                    }

                    $assign   = $this->pasti_tiket_assignment_model->get_list($row->id,'ASSIGN');
                    $rating   = $this->pasti_tiket_rating_model->get_rating($row->id);
                    $komentar = $this->pasti_tiket_komentar_model->get_list($row->id);
                    ?>
                    <tr>
                        <td width="1%" align="center"><?=$no++?>.</td>
                        <td width="1%" align="center">
                            <img src="<?=$foto_pemohon?>" class="img-circle-sm" title="<?php if ($row->pengaju_nama != '') { echo $row->pengaju_nama; } else { echo $row->pemohon_nama; } ?>')?>">
                        </td>
                        <td width="15%"><?php if ($row->pengaju_nama != '') { echo $row->pengaju_nama; } else { echo $row->pemohon_nama; } ?></td>
                        <td width="30%"><?=$row->judul?></td>
                        <td width="15%"><?=tanggal2($row->tanggal_pengajuan)?> - <?=date('H:i', strtotime($row->tanggal_pengajuan))?></td>
                        <?php
                        if ($status_tiket == 'CLOSE') {
                            ?>
                            <td width="15%"><?php if ($row->tanggal_selesai == '') { echo '-'; } else { echo tanggal2($row->tanggal_selesai).' - '.date('H:i', strtotime($row->tanggal_selesai)); } ?></td>
                            <?php
                            }
                        ?>
                        <td width="10%">
                            <?php
                            if ($assign) {
                                foreach ($assign as $row_assign) {
                                    if ($row_assign->assign_to_foto == '0' || $row_assign->assign_to_foto == '') {
                                        $foto_assign = base_url().'/assets/simwas-assets/dist/img/user_blank.png';
                                    } else {
                                        $foto_assign = $row_assign->assign_to_foto;
                                    }
                                    ?>
                                    <img src="<?=$foto_assign?>" class="img-circle-sm" title="<?=$row_assign->assign_to_name?>">
                                    <?php
                                }
                            } else {
                                echo '-';
                            }
                            ?>
                        </td>
                        <td width="15%" align="center"><span class="text-<?=$status_color?> ffSystemUi fw800"><i class="<?=$status_icon?> mr-1"></i><?=$row->status_nama?></span></td>
                        <td width="10%" align="center"><span class="px-2 rounded-pill ffSystemUi fs14 fw600 badge <?php if ($row->prioritas_nama == 'Tinggi') { echo 'badge-danger'; } else if ($row->prioritas_nama == 'Sedang') { echo 'badge-warning'; } else if ($row->prioritas_nama == 'Rendah') { echo 'badge-success'; } ?>"><i class="fa fa-info-circle mr-1"></i><?=$row->prioritas_nama?></span></td>
                        <td width="1%">
                            <?php
                            if ($row->tags != null) {
                                $tags = json_decode($row->tags, true);
                                if (is_array($tags)) {
                                    foreach ($tags as $tag) {
                                        if (isset($tag['value'])) {
                                            ?>
                                            <span class="badge badge-default border fs14 px-2 mb-1 rounded-lg">#<?=$tag['value']?></span>
                                            <?php
                                        }
                                    }
                                }
                            } else {
                                echo '-';
                            }
                            ?>
                            <!-- <?php
                            if ($komentar) {
                                ?>
                                <div class="comment-container ffSystemUi">
                                    <i class="fas fa-comment"></i>
                                    <span class="number"><?=COUNT($komentar)?></span>
                                </div>
                                <?php
                            } else {
                                echo '-';
                            }
                            ?> -->
                        </td>
                        <?php
                        if ($status_tiket == 'CLOSE') {
                            ?>
                            <td width="1%" align="center">
                                <?php
                                if ($rating && $row->status == 10) {
                                    ?>
                                    <div class="star-container ffSystemUi">
                                        <i class="fas fa-star"></i>
                                        <span class="number"><?=$rating->rating * 1?></span>
                                    </div>
                                    <?php
                                } else {
                                    echo '<i class="fa fa-times text-danger"></i>';
                                }
                                ?>
                            </td>
                            <?php
                        }
                        ?>
                        <td width="1%" align="center">
                            <a class="btn btn-sm btn-default" target="_blank" href="<?=base_url()?>pasti/transaksi/tiket/<?=base64_encode($row->id)?>" title="Detail Tiket"><i class="fa fa-search"></i></a>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script type="text/javascript">
	$(document).ready(function () {
        $("#dataTablesTiket").dataTable({
            "dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"paging":   false,
			"ordering": true,
			"searching": true,
			"info": true,
            "buttons": [
                'colvis',
                'copyHtml5',
                // 'csvHtml5',
                // 'excelHtml5',
                // 'pdfHtml5',
                // 'print'
			],
		});

        $('.select2').select2();

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});
    });
</script>
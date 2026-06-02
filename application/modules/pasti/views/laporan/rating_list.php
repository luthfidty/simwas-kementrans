<div class="row">
    <div class="col-sm-12">
        <table class="table table-sm table-hover ffRoboto mb-0" id="dataTablesTiket">
            <thead class="ffSystemUi fw600">
                <tr>
                    <th class="align-middle text-center">No</th>
                    <th class="align-middle text-center" colspan="2">Pemohon</th>
                    <th class="align-middle text-center">Judul</th>
                    <th class="align-middle text-center">Tanggal Pengajuan</th>
                    <th class="align-middle text-center">Tanggal Selesai</th>
                    <th class="align-middle text-center">Assigned</th>
                    <th class="align-middle text-center">Rating</th>
                    <th class="align-middle text-center">Review</th>
                    <th class="align-middle text-center">Komentar</th>
                    <th class="align-middle text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($result as $row) {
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
                        <td width="8%"><?=tanggal2($row->tanggal_pengajuan)?> - <?=date('H:i', strtotime($row->tanggal_pengajuan))?></td>
                        <td width="8%"><?php if ($row->tanggal_selesai == '') { echo '-'; } else { echo tanggal2($row->tanggal_selesai).' - '.date('H:i', strtotime($row->tanggal_selesai)); } ?></td>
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
                        <td width="8%" align="center">
                            <?php
                            if ($rating && $row->status == 10) {
                                if ($rating->rating == 1) {
                                    ?>
                                    <i class="fas fa-star text-yellow"></i>
                                    <i class="fa fa-star-o text-yellow"></i>
                                    <i class="fa fa-star-o text-yellow"></i>
                                    <i class="fa fa-star-o text-yellow"></i>
                                    <i class="fa fa-star-o text-yellow"></i>
                                    <?php
                                } else if ($rating->rating == 2) {
                                    ?>
                                    <i class="fas fa-star text-yellow"></i>
                                    <i class="fas fa-star text-yellow"></i>
                                    <i class="fa fa-star-o text-yellow"></i>
                                    <i class="fa fa-star-o text-yellow"></i>
                                    <i class="fa fa-star-o text-yellow"></i>
                                    <?php
                                } else if ($rating->rating == 3) {
                                    ?>
                                    <i class="fas fa-star text-yellow"></i>
                                    <i class="fas fa-star text-yellow"></i>
                                    <i class="fas fa-star text-yellow"></i>
                                    <i class="fa fa-star-o text-yellow"></i>
                                    <i class="fa fa-star-o text-yellow"></i>
                                    <?php
                                } else if ($rating->rating == 4) {
                                    ?>
                                    <i class="fas fa-star text-yellow"></i>
                                    <i class="fas fa-star text-yellow"></i>
                                    <i class="fas fa-star text-yellow"></i>
                                    <i class="fas fa-star text-yellow"></i>
                                    <i class="fa fa-star-o text-yellow"></i>
                                    <?php
                                } else if ($rating->rating == 5) {
                                    ?>
                                    <i class="fas fa-star text-yellow"></i>
                                    <i class="fas fa-star text-yellow"></i>
                                    <i class="fas fa-star text-yellow"></i>
                                    <i class="fas fa-star text-yellow"></i>
                                    <i class="fas fa-star text-yellow"></i>
                                    <?php
                                } else {
                                    echo '-';
                                }
                            } else {
                                echo '<i class="fa fa-times text-danger"></i>';
                            }
                            ?>
                        </td>
                        <td width="30%">
                            <?php
                            if ($rating->feedback != '') {
                                echo $rating->feedback;
                            } else {
                                echo '-';
                            }
                            ?>
                        </td>
                        <td width="1%" align="center">
                            <?php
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
                            ?>
                        </td>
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
    });
</script>
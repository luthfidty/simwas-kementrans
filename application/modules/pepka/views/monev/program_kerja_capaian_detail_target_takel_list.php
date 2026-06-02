<div class="table-container">
    <table class="table table-bordered table-sm" id="datatablex">
        <thead>
            <tr class="tb-header-bg">
                <th class="align-middle" align="center">No</th>
                <th class="align-middle" align="center">Satuan Kerja</th>
                <th class="align-middle" align="center">Tim Kerja</th>
                <th class="align-middle" align="center">Indikator PK</th>
                <th class="align-middle" align="center">Risiko</th>
                <th class="align-middle" align="center">Komponen</th>
                <th class="align-middle" align="center">Sub Komponen</th>
                <th class="align-middle" align="center">Rincian Tahapan</th>
                <th class="align-middle" align="center">Output/Produk/Hasil</th>
                <th class="align-middle" align="center">Rencana Mulai Penugasan</th>
                <th class="align-middle" align="center">Anggaran</th>
                <th class="align-middle" align="center">Status</th>
                <?php
                if ($this->auth->role_id() == 1 || $this->auth->role_id() == 3) {
                    ?>
                    <th class="align-middle" align="center">Aksi</th>
                    <?php
                }
                ?>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            foreach ($result as $row) 
            {
                $list_st    = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana_st_detail($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'IN', $row->kode, $sub_detail_ro);
                $list_nonst = $this->pepka_program_kerja_model->get_list_program_kerja_target_takel_rencana_nonst_detail($tanggal_awal, $tanggal_akhir, $pelaksana_id, $pelaksana_bidang_id, 'ALL', $row->kode, $sub_detail_ro);
                ?>
                <tr data-toggle="collapse" data-target="#tr-<?=$row->kode?>" aria-expanded="false" aria-controls="tr-<?=$row->kode?>" class="accordion-toggle">
                    <td align="center"><?=$no++?>.</td>
                    <td><?=$row->satuan_kerja?></td>
                    <td><?=$row->tim_kerja?></td>
                    <td><?=$row->indikator_pk?></td>
                    <td><?=$row->risiko_kejadian?></td>
                    <td><?=$row->detail_ro?></td>
                    <td><?=$row->sub_detail_ro?></td>
                    <td><?=$row->rincian_tahapan?></td>
                    <td><?=$row->output?></td>
                    <td><?php if ($row->start_date == $row->end_date) { echo tanggal2($row->start_date); } else { echo tanggal2($row->start_date).' - '.tanggal2($row->end_date); } ?></td>
                    <td align="right"><?=rupiah2($row->anggaran_nominal)?></td>
                    <td align="center" width="1%">
                        <?php 
                        if (COUNT($list_st) > 0) { 
                            echo '<span class="ffSystemUi text-success fw800 fs14">Tercapai</span>'; 
                        } else if (COUNT($list_st2) > 0) { 
                            echo '<span class="ffSystemUi text-success fw800 fs14">Tercapai</span>'; 
                        } else if (COUNT($list_nonst) > 0) {
                            echo '<span class="ffSystemUi text-primary fw800 fs14">Tercapai</span>'; 
                        } else { 
                            echo '<span class="ffSystemUi text-danger fw800 fs14">Belum Tercapai</span>'; 
                        } 
                        ?>
                    </td>
                    <?php
                    if ($this->auth->role_id() == 1 || $this->auth->role_id() == 3) {
                        ?>
                        <td align="center" width="1%">
                            <button type="button" class="btn btn-sm btn-default action-realisasi-non-st" id="<?=$row->kode?>" title="Realisasi Tanpa ST"><i class="fa fa-gears"></i></button>
                        </td>
                        <?php
                    }
                    ?>
                </tr>
                <?php
                if ($list_st || $list_st2 || $list_nonst) {
                    ?>
                    <tr>
                        <td class="hiddenRow p-0" colspan="<?php if ($this->auth->role_id() == 1 || $this->auth->role_id() == 3) { echo '13'; } else { echo '12'; } ?>">
                            <div class="accordian-body collapse" id="tr-<?=$row->kode?>" data-parent="#datatablex">
                                <?php 
                                if ($list_nonst) {
                                    ?>
                                    <table class="table table-bordered table-sm mb-0">
                                        <thead class="text-white" style="background: #445485;">
                                            <tr>
                                                <td class="align-middle" align="center">No</td>
                                                <td class="align-middle" align="center">Rencana Mulai Penugasan</td>
                                                <td class="align-middle" align="center">Tanggal Realisasi</td>
                                                <td class="align-middle" align="center">File Pendukung</td>
                                                <td class="align-middle" align="center">Keterangan</td>
                                                <?php
                                                if ($this->auth->role_id() == 1 || $this->auth->role_id() == 3) {
                                                    ?>
                                                    <td class="align-middle" align="center">Aksi</td>
                                                    <?php
                                                }
                                                ?>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-aliceblue">
                                            <?php
                                            $no_nonst = 1;
                                            foreach ($list_nonst as $row_nonst) 
                                            {
                                                $lampiran = $this->pepka_program_kerja_model->get_list_program_kerja_target_realisasi_rencana_nonst_lampiran($row_nonst->id);
                                                ?>
                                                <tr>
                                                    <td align="center" width="1%"><?=$no_nonst++?>.</td>
                                                    <td><?php if ($row_nonst->start_date_plan == $row_nonst->end_date_plan) { echo tanggal2($row_nonst->start_date_plan); } else { echo tanggal2($row_nonst->start_date_plan).' - '.tanggal2($row_nonst->end_date_plan); } ?></td>
                                                    <td><?php if ($row_nonst->start_date == $row_nonst->end_date) { echo tanggal2($row_nonst->start_date); } else { echo tanggal2($row_nonst->start_date).' - '.tanggal2($row_nonst->end_date); } ?></td>
                                                    <td width="40%">
                                                        <?php
                                                        if ($lampiran) {
                                                            foreach ($lampiran as $row_lampiran)
                                                            {
                                                                ?>
                                                                <i class="fa fa-link fcgrey"></i> <a href="<?=base_url().'uploads/lampiran/'.$row_lampiran->file_pendukung?>" target="_blank" style="overflow-wrap: anywhere;"><?=$row_lampiran->file_pendukung?></a><br>
                                                                <?php
                                                            }
                                                        } else {
                                                            echo '<i class="fa fa-info-circle fcred"></i> <span>Lampiran tidak tersedia</span>';
                                                        }
                                                        ?>
                                                    </td>
                                                    <td width="20%"><?=$row_nonst->keterangan?></td>
                                                    <?php
                                                    if ($this->auth->role_id() == 1 || $this->auth->role_id() == 3) {
                                                        ?>
                                                        <td class="align-middle" align="center" width="5%">
                                                            <button type="button" class="btn btn-sm btn-warning edit-realisasi-nonst" id="<?=$row_nonst->id?>|<?=$row->kode?>" title="Ubah Realisasi"><i class="fa fa-pencil"></i></button>
                                                            <button type="button" class="btn btn-sm btn-danger delete-realisasi-nonst" id="<?=$row_nonst->id?>" title="Hapus Realisasi"><i class="fa fa-trash-o"></i></button>
                                                        </td>
                                                        <?php
                                                    }
                                                    ?>
                                                </tr>
                                                <?php
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                    <?php
                                } 
                                ?>
                                <?php 
                                if ($list_st || $list_st2) {
                                    ?>
                                    <table class="table table-bordered table-sm mb-0">
                                        <thead class="text-white" style="background: #445485;">
                                            <tr>
                                                <td class="align-middle" align="center">No</td>
                                                <td class="align-middle" align="center">Satuan Kerja</td>
                                                <td class="align-middle" align="center">Tim Kerja</td>
                                                <td class="align-middle" align="center">Tipe Penugasan</td>
                                                <td class="align-middle" align="center">Sub Tipe Penugasan</td>
                                                <td class="align-middle" align="center">Rencana Mulai Penugasan</td>
                                                <td class="align-middle" align="center">Tanggal Penugasan</td>
                                                <td class="align-middle" align="center">Nomor ST</td>
                                                <td class="align-middle" align="center">Judul Penugasan</td>
                                                <td class="align-middle" align="center">File Laporan</td>
                                                <td class="align-middle" align="center" width="1%">Aksi</td>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-aliceblue">
                                            <?php
                                            $no_st = 1;
                                            if ($list_st) {
                                                foreach ($list_st as $row_st) 
                                                {
                                                    $this->db->select("*");
                                                    $this->db->from("z_audit_internal_lampiran");
                                                    $this->db->where("internal_id",$row_st->id);
                                                    $this->db->where("kategori","LAPORAN PENUGASAN");
                                                    $this->db->where("deleted",0);
                                                    $this->db->group_by("internal_id");
                                                    $dokumen_laporan = $this->db->get()->result();
                                                    if ($dokumen_laporan) {
                                                        $laporan = "<span class='text-success fw800' style='font-family: system-ui;'><i class='ion-clipboard mr-1'></i> ".COUNT($dokumen_laporan)." Dokumen Laporan</span>";
                                                    } else {
                                                        if (strtotime($row_st->end_date) >= strtotime(date('Y-m-d'))) {
                                                            $laporan = "<span class='text-warning fw800' style='font-family: system-ui;'><i class='ion-clipboard mr-1'></i> Laporan Dalam Proses</span>";
                                                        } else {
                                                            $laporan = "<span class='text-danger fw800' style='font-family: system-ui;'><i class='ion-clipboard mr-1'></i> Laporan Belum Tersedia</span>";
                                                        }
                                                    }
                                                    ?>
                                                    <tr>
                                                        <td align="center"><?=$no_st++?>.</td>
                                                        <td><?=$row_st->satuan_kerja?></td>
                                                        <td><?=$row_st->tim_kerja?></td>
                                                        <td><?=$row_st->tipe_penugasan?></td>
                                                        <td><?=$row_st->sub_tipe_penugasan?></td>
                                                        <td><?php if ($row_st->start_date_plan == $row_st->end_date_plan) { echo tanggal2($row_st->start_date_plan); } else { echo tanggal2($row_st->start_date_plan).' - '.tanggal2($row_st->end_date_plan); } ?></td>
                                                        <td><?php if ($row_st->start_date == $row_st->end_date) { echo tanggal2($row_st->start_date); } else { echo tanggal2($row_st->start_date).' - '.tanggal2($row_st->end_date); } ?></td>
                                                        <td align="center"><?php if ($row_st->nomor_st == '') { echo '-'; } else { echo $row_st->nomor_st; } ?></td>
                                                        <td><?=$row_st->judul?></td>
                                                        <td align="center"><?=$laporan?></td>
                                                        <td align="center">
                                                            <a href="<?=site_url()?>audit/manajemen/surat_tugas/?internal_id=<?=$row_st->id?>" class="btn btn-sm btn-warning" target="_blank"><i class="fa fa-search"></i></a>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                            } else {
                                                foreach ($list_st2 as $row_st) 
                                                {
                                                    $this->db->select("*");
                                                    $this->db->from("z_audit_internal_lampiran");
                                                    $this->db->where("internal_id",$row_st->id);
                                                    $this->db->where("kategori","LAPORAN PENUGASAN");
                                                    $this->db->where("deleted",0);
                                                    $this->db->group_by("internal_id");
                                                    $dokumen_laporan = $this->db->get()->result();
                                                    if ($dokumen_laporan) {
                                                        $laporan = "<span class='text-success fw800' style='font-family: system-ui;'><i class='ion-clipboard mr-1'></i> ".COUNT($dokumen_laporan)." Dokumen Laporan</span>";
                                                    } else {
                                                        if (strtotime($row_st->end_date) >= strtotime(date('Y-m-d'))) {
                                                            $laporan = "<span class='text-warning fw800' style='font-family: system-ui;'><i class='ion-clipboard mr-1'></i> Laporan Dalam Proses</span>";
                                                        } else {
                                                            $laporan = "<span class='text-danger fw800' style='font-family: system-ui;'><i class='ion-clipboard mr-1'></i> Laporan Belum Tersedia</span>";
                                                        }
                                                    }
                                                    ?>
                                                    <tr>
                                                        <td align="center"><?=$no_st++?>.</td>
                                                        <td><?=$row_st->satuan_kerja?></td>
                                                        <td><?=$row_st->tim_kerja?></td>
                                                        <td><?=$row_st->tipe_penugasan?></td>
                                                        <td><?=$row_st->sub_tipe_penugasan?></td>
                                                        <td><?php if ($row_st->start_date_plan == $row_st->end_date_plan) { echo tanggal2($row_st->start_date_plan); } else { echo tanggal2($row_st->start_date_plan).' - '.tanggal2($row_st->end_date_plan); } ?></td>
                                                        <td><?php if ($row_st->start_date == $row_st->end_date) { echo tanggal2($row_st->start_date); } else { echo tanggal2($row_st->start_date).' - '.tanggal2($row_st->end_date); } ?></td>
                                                        <td align="center"><?php if ($row_st->nomor_st == '') { echo '-'; } else { echo $row_st->nomor_st; } ?></td>
                                                        <td><?=$row_st->judul?></td>
                                                        <td align="center"><?=$laporan?></td>
                                                        <td align="center">
                                                            <a href="<?=site_url()?>audit/manajemen/surat_tugas/?internal_id=<?=$row_st->id?>" class="btn btn-sm btn-warning" target="_blank"><i class="fa fa-search"></i></a>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                    <?php
                                }
                                ?>
                            </div>
                        </td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <?php
                        if ($this->auth->role_id() == 1 || $this->auth->role_id() == 3) {
                            ?>
                            <td class="d-none"></td>
                            <?php
                        }
                        ?>
                    </tr>
                    <?php
                }
            }
            ?>
        </tbody>
    </table>
</div>
<div class="sidebar_custom_left"></div>
<script type="text/javascript">
	$(document).ready(function(){
        const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$("#datatablex").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": false,
			"ordering": false,
			"paging": false,
			"info": false,
			"buttons": [
				'colvis',
				// 'copyHtml5',
				// 'csvHtml5',
				// 'excelHtml5',
				// 'pdfHtml5',
				// 'print'
				],
		});

        $('.action-realisasi-non-st').bind('click', function(e) {
            e.preventDefault();
            var kode = $(this).attr('id');
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url(); ?>pepka/monev/program_kerja_capaian_detail_target_realisasi',
			    dataType: 'html',
                data: {
                    kode: kode, 
                },
                success: function(data) {
                    $('.sidebar_custom_left').html(data);
                    $(".sidebar_custom_left").toggleClass('is-shift-sidebar-left');
                }
            });
        });

        $('.edit-realisasi-nonst').bind('click', function(e) {
            e.preventDefault();
            var ex   = $(this).attr('id').split('|');
            var id   = ex[0];
            var kode = ex[1];
            $.ajax({
                type: 'POST',
                url: '<?php echo site_url(); ?>pepka/monev/program_kerja_capaian_detail_target_realisasi',
			    dataType: 'html',
                data: {
                    id: id, 
                    kode: kode, 
                },
                success: function(data) {
                    $('.sidebar_custom_left').html(data);
                    $(".sidebar_custom_left").toggleClass('is-shift-sidebar-left');
                }
            });
        });

        $('.delete-realisasi-nonst').bind('click', function(e) {
            e.preventDefault();
            var id = $(this).attr('id');
            var setuju = confirm('Apakah anda yakin data realisasi ini akan dihapus?');
            if(setuju == true)
            {
                $.ajax({
                    type: 'POST',
                    url: '<?php echo site_url(); ?>pepka/monev/program_kerja_capaian_detail_target_realisasi_delete',
                    dataType: 'json',
                    data: {
                        id: id, 
                    },
                    success: function (dt) {
                        if (dt.status == 'success') {
		                    loadListTarget();
                            var tanggal_awal_all    = $('.tanggal_awal_all').val();
                            var tanggal_akhir_all   = $('.tanggal_akhir_all').val();
                            var tanggal_awal_sdm    = $('.tanggal_awal_sdm').val();
                            var tanggal_akhir_sdm   = $('.tanggal_akhir_sdm').val();
                            var tanggal_awal_takel  = $('.tanggal_awal_takel').val();
                            var tanggal_akhir_takel = $('.tanggal_akhir_takel').val();
                            loadListALL(tanggal_awal_all, tanggal_akhir_all);
                            loadListSDM(tanggal_awal_sdm, tanggal_akhir_sdm, 'sdm');
                            loadListTakel(tanggal_awal_takel, tanggal_akhir_takel, 'takel');
                        }

                        Toast.fire({
                            icon: dt.status,
                            title: dt.msg
                        });
                    }
                });
            }
        });
	});
</script>
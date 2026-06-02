<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content fs14">
			<div class="modal-header ffRoboto">
				<h5 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body p-0 ffRoboto">
                <?php
                if ($result) {
                    echo '<table class="table table-list table-hover m-0 list-content-st">';
                    foreach ($result as $row) {
                        $lokasi  			   = $this->audit_internal_surat_tugas_model->get_surat_tugas_lokasi($row->id);
                        $peserta 			   = $this->audit_internal_surat_tugas_model->get_surat_tugas_pelaksana_jumlah($row->id);
                        $dokumen_draft_laporan = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($row->id, 'DRAFT LAPORAN PENUGASAN');
                        $dokumen_laporan 	   = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($row->id, 'LAPORAN PENUGASAN');
                        $dokumen_pendukung 	   = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($row->id, 'FILE PENDUKUNG PENUGASAN');
                        $dokumen_serah_terima  = $this->audit_internal_surat_tugas_model->get_list_surat_tugas_lampiran($row->id, 'BUKTI SERAH TERIMA');
                        $cek_spd  			   = $this->audit_internal_surat_tugas_model->cek_list_surat_tugas_spd($row->id);

                        $label_alert_laporan   = '';
                        if ($row->st_status == 2)
                        {
                            $cut_off = '2021-07-01';
                            if (strtotime($row->start_date) > strtotime($cut_off))
                            {
                                if (!$dokumen_laporan)
                                {
                                    date_default_timezone_set("Asia/Jakarta");
                                    $time   = date('Y-m-d H:i:s');
                                    $durasi = (strtotime($time) - strtotime($row->end_date));
                                    $a      = floor($durasi / 86400);
                                    $sisa   = $durasi % 86400;
                                    $b      = floor($sisa / 3600);
                                    $sisa   = $sisa % 3600;
                                    $c      = floor($sisa / 60);
                                    $sisa   = $sisa % 60;
                                    $d      = floor($sisa / 1);

                                    $upload_laporan = true;
                                    if ($row->sub_tipe_id == 71) {
                                        $batas_laporan = 2;
                                        if ($a > 0) {
                                            $class     = 'alert-danger';
                                            $bgColor   = 'red';
                                            $fontColor = 'white';
                                            if ($a == 1) {
                                                $keterangan_deadline = 'Hari Ini Terakhir';
                                            } else if ($a > 1) {
                                                $keterangan_deadline = 'Sudah Melewati Batas Waktu';
                                                $upload_laporan      = false;
                                            }

                                            $label_alert_laporan = '<span class="badge badge-default border-danger mr-2 mt-2 '.$class.'" style="color: '.$fontColor.';border-radius: 5px;padding: 5px;background: '.$bgColor.';"><i class="fa fa-info-circle"></i> Batas waktu masa pelaporan <b>'.$keterangan_deadline.'</b></span>';
                                        }
                                    } else {
                                        $batas_laporan = 5;
                                        if ($a > 0) {
                                            $class      = 'alert-warning';
                                            $bgColor    = 'yellow';
                                            $fontColor  = '#c15800';
                                            if ($a > 2) {
                                                $class     = 'alert-danger';
                                                $bgColor   = 'red';
                                                $fontColor = 'white';
                                            }

                                            if ($a > 5) {
                                                $keterangan_deadline = 'Sudah Melewati Batas Waktu';
                                                $upload_laporan      = false;
                                            } else if ($a == 0) {
                                                $keterangan_deadline = '4 Hari lagi';
                                            } else if ($a == 1) {
                                                $keterangan_deadline = '3 Hari lagi';
                                            } else if ($a == 2) {
                                                $keterangan_deadline = '2 Hari lagi';
                                            } else if ($a == 3) {
                                                $keterangan_deadline = '1 Hari lagi';
                                            } else if ($a == 4) {
                                                $keterangan_deadline = 'Hari Ini Terakhir';
                                            }

                                            $label_alert_laporan = '<span class="badge badge-default border-warning mr-2 mt-2 '.$class.'" style="color: '.$fontColor.';border-radius: 5px;padding: 5px;background: '.$bgColor.';"><i class="fa fa-info-circle"></i> Batas waktu masa pelaporan <b>'.$keterangan_deadline.'</b></span>';
                                        }
                                    }
                                }
                            }
                        }
                        ?>
                        <tr class="cpointer box-border-st open-tab-st header-st-<?=$row->id?>" id="<?=$row->id?>">
                            <td width="15%"><div class="fw800"><?php if ($row->st_status == 4) { echo "<i class='fa fa-unlock text-danger mr-2'></i>"; } else if ($row->st_status == 2) { echo "<i class='fa fa-lock text-success mr-2'></i>"; } ?><?php if ($row->tim_kerja == '') { echo $row->satuan_kerja; } else { echo $row->tim_kerja; }?></div></td>
                            <td>
                                <?php if ($row->indikator_pk != '') { echo '<span class="fw600 text-info"><i class="fa fa-dot-circle-o text-sucess mr-2"></i>'.$row->indikator_pk.'</span><br>'; } ?>
                                <?php if ($peserta->jumlah > 0) { echo "<span class='badge badge-default mr-2' title='".$peserta->jumlah." Peserta'><i class='ion-android-people'></i> ".$peserta->jumlah."</span>"; } ?>
                                <?php
                                if ($lokasi)
                                {
                                    foreach ($lokasi as $row_lokasi)
                                    {
                                        if ($row->jenis_perjadin == 1)
                                        {
                                            ?>
                                            <span class="badge badge-default mr-2 mt-1">
                                                <i class="ion-android-pin"></i> <?=$row_lokasi->negara_nama?>
                                            </span>
                                            <?php
                                        }
                                        else
                                        {
                                            ?>
                                            <span class="badge badge-default mr-2 mt-1">
                                                <i class="ion-android-pin"></i> <?=$row_lokasi->provinsi_nama?><?php if ($row_lokasi->kota_nama != '') { echo ", ".$row_lokasi->kota_nama; } ?>
                                            </span>
                                            <?php
                                        }
                                    }
                                }
                                ?>
                                <?php if ($row->tipe_pengawasan != '') { echo "<span class='badge badge-default mr-2 mt-1'>".$row->tipe_pengawasan."</span>"; } ?>
                                <?php if ($row->sub_tipe_pengawasan != '') { echo "<b class='fw600'>".$row->sub_tipe_pengawasan."</b>  -  "; } ?>
                                <?php if ($row->judul != '') { echo "<span class='fw400'>".$row->judul."</span>"; } else { if (trim($row->tugas) != '') { echo "<span class='fw400'>".$row->tugas."</span>"; } else { echo "Judul belum diisi"; } } ?>
                                <br>
                                <?php if ($row->program_prioritas == 1) { echo "<span class='fw800 badge badge-default bg-white mr-2 mt-2'><i class='fa fa-check-circle text-success mr-1'></i> Program Prioritas</span>"; } ?>
                                <?php if (trim($row->st_nomor) != '') { echo "<span class='fw800 badge badge-default bg-white mr-2 mt-2'><i class='ion-clipboard mr-1'></i> ".$row->st_nomor."</span>"; } else { echo "<span class='fw800 badge badge-default bg-white mr-2 mt-2'><i class='ion-clipboard mr-1'></i> Penomoran ST Belum dibuat</span>"; } ?>
                                <?php if ($row->jenis_anggaran == 1) { echo "<span class='fw800 badge badge-default bg-white mr-2 mt-2'><i class='fa fa-money mr-1'></i> Anggaran ITJEN</span>"; } else if ($row->jenis_anggaran == 2) { echo "<span class='fw800 badge badge-default bg-white mr-2 mt-2'><i class='fa fa-money mr-1'></i> Anggaran Non ITJEN</span>"; } else { echo "<span class='fw800 badge badge-default bg-white mr-2 mt-2'><i class='fa fa-money mr-1'></i> Tanpa Anggaran</span>"; } ?>
                                <?php if ($dokumen_draft_laporan) { echo "<span class='fw200 font-italic text-blue badge badge-default bg-white mr-2 mt-2'><i class='ion-clipboard mr-1'></i> ".COUNT($dokumen_draft_laporan)." Dokumen Draft Laporan</span>"; } ?>
                                <?php if ($dokumen_laporan) { echo "<span class='fw200 font-italic text-blue badge badge-default bg-white mr-2 mt-2'><i class='ion-clipboard mr-1'></i> ".COUNT($dokumen_laporan)." Dokumen Laporan</span>"; } ?>
                                <?php if ($dokumen_pendukung) { echo "<span class='fw200 font-italic text-blue badge badge-default bg-white mr-2 mt-2'><i class='ion-clipboard mr-1'></i> ".COUNT($dokumen_pendukung)." File Pendukung</span>"; } ?>
                                <?php if ($dokumen_serah_terima) { echo "<span class='fw200 font-italic text-blue badge badge-default bg-white mr-2 mt-2'><i class='ion-clipboard mr-1'></i> ".COUNT($dokumen_serah_terima)." Bukti Serah Terima</span>"; } ?>
                                <?php if ($cek_spd) { echo "<span class='fw200 font-italic fs12 badge badge-danger alert-danger mr-2 mt-2 py-1 px-2'><i class='fa fa-warning'></i> SPD Belum Diajukan</span>"; } ?>
                                <?php echo $label_alert_laporan; ?>
                            </td>
                            <td width="10%" align="right">
                                <?php
                                $tanggal_awal  = date('j', strtotime($row->start_date));
                                $tanggal_akhir = date('j', strtotime($row->end_date));
                                $bulan_awal    = date('M', strtotime($row->start_date));
                                $bulan_akhir   = date('M', strtotime($row->end_date));
                                $tahun_awal    = date('Y', strtotime($row->start_date));
                                $tahun_akhir   = date('Y', strtotime($row->end_date));

                                if ($row->start_date != $row->end_date) {
                                    if ($bulan_awal != $bulan_akhir) {
                                        echo "<b>".$tanggal_awal." ".$bulan_awal." - ".$tanggal_akhir." ".$bulan_akhir." ".$tahun_akhir."</b>";
                                    } else {
                                        echo "<b>".$tanggal_awal." - ".$tanggal_akhir." ".$bulan_awal." ".$tahun_akhir."</b>";
                                    }
                                } else {
                                    echo "<b>".$tanggal_awal." ".$bulan_awal." ".$tahun_awal."</b>";
                                }
                                ?>
                            </td>
                            <td align="center" width="5%">
                                <button type="button" class="btn btn-sm btn-warning ffRoboto fs12 open-detail-st" id="<?=$row->id?>" title="Lihat Sekilas"><i class="fa fa-search"></i></button>
                            </td>
                        </tr>
                        <?php
                    }
                    echo '</table>';
                } else {
                    ?>
                    
                    <?php
                }
                ?>
			</div>
			<div class="modal-footer justify-content-between ffSystemUi">
				<button type="button" class="btn btn-default btn-sm btn-block" data-dismiss="modal">Close</button>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal({
			show:true
		});
	});
</script>
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-add"'); ?>
    <input type="hidden" name="tahun" value="<?=$tahun?>"/>
    <center>
        <h5 class="fw800 ffSystemUi" style="background: #0058b4;color: white;padding: 8px;">CAPAIAN KINERJA PENYELESAIAN TLHP BPK RI</h5>
    </center>
    <table id="datatable" class="table table-bordered table-sm fs14 ffRoboto mb-0">
        <thead class="fw600 ffSystemUi">
            <tr>
                <td rowspan="2" align="center" class="middle-align" width="1%">No</td>
                <td rowspan="2" align="center" class="middle-align">Satuan Kerja</td>
                <td colspan="3" align="center" class="middle-align">Rekomendasi BPK Yang Belum Selesai</td>
                <td rowspan="2" align="center" class="middle-align" width="10%">Target Kinerja Penyelesaian TLHP BPK</td>
                <td colspan="3" align="center" class="middle-align">Capaian Penyelesaian TLHP BPK</td>
                <td align="center" class="middle-align bg-aliceblue" width="7%">Capaian Kinerja</td>
            </tr>
            <tr>
                <td align="center" class="middle-align" width="20%">Keterangan</td>
                <td colspan="2" align="center" class="middle-align">Rekomendasi</td>
                <td align="center" class="middle-align">Jumlah & Nilai</td>
                <td align="center" class="middle-align">%</td>
                <td align="center" class="middle-align">%</td>
                <td align="center" class="middle-align bg-aliceblue">%</td>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            foreach ($unit_kerja as $row) 
            {
                if(count($eksternal_id) > 0)
                {
                    $where_eksternal_id = '(';
                    for($i=0; $i<count($eksternal_id); $i++)
                    {
                        if($i == count($eksternal_id)-1)
                        {
                            $where_eksternal_id .= "'$eksternal_id[$i]'";	
                        }
                        else
                        {
                            $where_eksternal_id .= "'$eksternal_id[$i]',";	
                        }
                    }
                    $where_eksternal_id .= ')';	
                }

                if ($row->id == '' || $row->id == '147') 
                {

                }
                else
                {
                    if ($row->id != '') 
                    {
                        $eselon = $row->kode;
                        $val_eselon_id = $row->id;
                    }
                    else
                    {
                        $eselon = 'BLANK';
                        $val_eselon_id = '0';
                    }

                    // PARAMETER CAPAIAN KINERJA RENVAL
                    $result_parameter30 = $this->pepka_program_kerja_model->get_parameter_capaian_kinerja($tahun, $val_eselon_id, 30);
                    $result_parameter70 = $this->pepka_program_kerja_model->get_parameter_capaian_kinerja($tahun, $val_eselon_id, 70);

                    // PARAMETER CAPAIAN KINERJA
                    $result_parameter = $this->audit_eksternal_model->get_parameter_capaian_kinerja($tahun, $val_eselon_id);
                    if ($result_parameter) 
                    {
                        $param_jumlah = $result_parameter->belum_tl_jumlah + $result_parameter->belum_sesuai_jumlah;
                        $param_nilai  = $result_parameter->belum_tl_nilai + $result_parameter->belum_sesuai_nilai;
                        $target1      = $result_parameter->persentase_target.'%';
                        $target2      = $result_parameter->persentase_target2.'%';
                    }
                    else
                    {
                        $param_jumlah = 0;
                        $param_nilai  = 0;
                        $target1      = 'Parameter Belum Di Input';
                        $target2      = 'Parameter Belum Di Input';
                    }

                    //CAPAIAN 30% LHP TAHUN SEBELUM YANG DI AJUKAN DI TAHUN BERJALAN (SESUAI & TIDAK DAPAT DI TL)
                    $result_jumlah_sebelum     = $this->audit_eksternal_model->get_rekomendasi_jumlah_satker_sebelum($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir, $status, $lhp_id, $eksternal_id, $where_eksternal_id);
                    $result_nilai_sebelum      = $this->audit_eksternal_model->get_rekomendasi_nilai_satker_sebelum($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir, $status, $lhp_id, $eksternal_id, $where_eksternal_id);
                    $jumlah_sebelum            = $result_jumlah_sebelum->jumlah_rekomendasi;
                    $nilai_sebelum             = $result_nilai_sebelum->nilai_rekomendasi;
                    if ($jumlah_sebelum == 0 || $param_jumlah == 0) 
                    {
                        if ($param_jumlah && $jumlah_sebelum == 0) 
                        {
                            $jumlah_persentase_sebelum = 0;
                        }
                        else
                        {
                            $jumlah_persentase_sebelum = 100;
                        }
                    } 
                    else
                    {
                        $jumlah_persentase_sebelum = ($jumlah_sebelum / $param_jumlah) * 100;
                    }
                    if ($nilai_sebelum == 0 || $param_nilai == 0) 
                    {
                        $nilai_persentase_sebelum = 0;
                    } 
                    else
                    {
                        $nilai_persentase_sebelum = ($nilai_sebelum / $param_nilai) * 100;
                    }

                    //CAPAIAN 70% LHP TAHUN BERJALAN YANG DI AJUKAN DI TAHUN BERJALAN (BELUM SESUAI & BELUM DI TL)
                    $result_jumlah_sesudah     = $this->audit_eksternal_model->get_rekomendasi_jumlah_satker_sesudah($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir, $status, $lhp_id, $eksternal_id, $where_eksternal_id);
                    $result_nilai_sesudah      = $this->audit_eksternal_model->get_rekomendasi_nilai_satker_sesudah($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir, $status, $lhp_id, $eksternal_id, $where_eksternal_id);
                    $jumlah_sesudah            = $result_jumlah_sesudah->jumlah_rekomendasi;
                    $nilai_sesudah             = $result_nilai_sesudah->nilai_rekomendasi;

                    //CAPAIAN 70% LHP TAHUN BERJALAN YANG DI AJUKAN DI TAHUN BERJALAN (SESUAI & TIDAK DAPAT DI TL)
                    $result_jumlah_sesudah2     = $this->audit_eksternal_model->get_rekomendasi_jumlah_satker_sesudah2($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir, $status, $lhp_id, $eksternal_id, $where_eksternal_id);
                    $result_nilai_sesudah2      = $this->audit_eksternal_model->get_rekomendasi_nilai_satker_sesudah2($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir, $status, $lhp_id, $eksternal_id, $where_eksternal_id);
                    $jumlah_sesudah2            = $result_jumlah_sesudah2->jumlah_rekomendasi;
                    $nilai_sesudah2             = $result_nilai_sesudah2->nilai_rekomendasi;

                    $nilai_sesudah_all          = $nilai_sesudah;
                    if ($jumlah_sesudah2 == 0 && $jumlah_sesudah == 0 || $jumlah_sesudah == 0) 
                    {
                        $jumlah_persentase_sesudah = 100;
                    } 
                    else
                    {
                        $jumlah_persentase_sesudah = ($jumlah_sesudah2 / ($jumlah_sesudah)) * 100;
                    }
                    if ($nilai_sesudah2 == 0 || $nilai_sesudah == 0) 
                    {
                        $nilai_persentase_sesudah = 0;
                    } 
                    else
                    {
                        $nilai_persentase_sesudah = ($nilai_sesudah2 / ($nilai_sesudah)) * 100;
                    }

                    if ($jumlah_persentase_sebelum > 0 && $nilai_persentase_sebelum > 0 || $jumlah_persentase_sebelum > 0 && $param_nilai > 0) 
                    {
                        $persentase_all_sebelum    = (($jumlah_persentase_sebelum + $nilai_persentase_sebelum) / 2);
                    }
                    else
                    {
                        if ($jumlah_persentase_sebelum == 0) 
                        {
                            $persentase_all_sebelum    = $nilai_persentase_sebelum;
                        }
                        else
                        {
                            $persentase_all_sebelum    = $jumlah_persentase_sebelum;
                        }
                    }

                    if ($jumlah_persentase_sesudah > 0 && $nilai_persentase_sesudah > 0 || $jumlah_persentase_sesudah > 0 && $nilai_sesudah_all > 0) 
                    {
                        $persentase_all_sesudah    = (($jumlah_persentase_sesudah + $nilai_persentase_sesudah) / 2);
                    }
                    else
                    {
                        if ($jumlah_persentase_sesudah == 0) 
                        {
                            $persentase_all_sesudah    = $nilai_persentase_sesudah;
                        }
                        else
                        {
                            $persentase_all_sesudah    = $jumlah_persentase_sesudah;
                        }
                    }
                    ?>
                    <tr>
                        <td align="center" rowspan="4" class="fw800 middle-align"><?=$no++?>.</td>
                        <td align="center" rowspan="4" class="fw800 middle-align"><?=$eselon?></td>
                        <td align="center" rowspan="2" class="middle-align">Temuan BPK < Tahun <?=$tahun?></td>
                        <td align="center" class="middle-align">Jumlah</td>
                        <td align="right" class="middle-align"><?=rupiah($param_jumlah)?></td>
                        <td align="center" rowspan="2" class="middle-align"><?=$target1?></td>
                        <td align="right" class="middle-align"><?=rupiah($jumlah_sebelum)?></td>
                        <td align="center" class="middle-align"><?=round($jumlah_persentase_sebelum, 2)?>%</td>
                        <td align="center" rowspan="2" class="middle-align"><?=round($persentase_all_sebelum, 2)?>%</td>
                        <td align="center" rowspan="2" class="middle-align bg-aliceblue">
                            <?php
                            if ($action == 'manage') {
                                ?>
                                <input type="hidden" name="id_30[]" value="<?=$result_parameter30->id?>"/>
                                <input type="hidden" name="eselon_id_30[]" value="<?=$val_eselon_id?>"/>
                                <input type="number" name="persentase_30[]" class="form-control form-control-sm" placeholder="%" value="<?=$result_parameter30->persentase_value * 1?>"/>
                                <?php
                            } else {
                                ?>
                                <?=$result_parameter30->persentase_value?>%
                                <?php
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td align="center" class="middle-align">Nilai</td>
                        <td align="right" class="middle-align"><?=rupiah($param_nilai)?></td>
                        <td align="right" class="middle-align"><?=rupiah($nilai_sebelum)?></td>
                        <td align="center" class="middle-align"><?=round($nilai_persentase_sebelum, 2)?>%</td>
                    </tr>
                    <tr>
                        <td align="center" rowspan="2" class="middle-align">Temuan BPK Tahun <?=$tahun?></td>
                        <td align="center" class="middle-align">Jumlah</td>
                        <td align="right" class="middle-align"><?=rupiah($jumlah_sesudah)?></td>
                        <td align="center" rowspan="2" class="middle-align"><?=$target2?></td>
                        <td align="right" class="middle-align"><?=rupiah($jumlah_sesudah2)?></td>
                        <td align="center" class="middle-align"><?=round($jumlah_persentase_sesudah, 2)?>%</td>
                        <td align="center" rowspan="2" class="middle-align"><?=round($persentase_all_sesudah, 2)?>%</td>
                        <td align="center" rowspan="2" class="middle-align bg-aliceblue">
                            <?php
                            if ($action == 'manage') {
                                ?>
                                <input type="hidden" name="id_70[]" value="<?=$result_parameter70->id?>"/>
                                <input type="hidden" name="eselon_id_70[]" value="<?=$val_eselon_id?>"/>
                                <input type="number" name="persentase_70[]" class="form-control form-control-sm" placeholder="%" value="<?=$result_parameter70->persentase_value * 1?>"/>
                                <?php
                            } else {
                                ?>
                                <?=$result_parameter70->persentase_value?>%
                                <?php
                            }
                            ?>    
                        </td>
                    </tr>
                    <tr>
                        <td align="center" class="middle-align">Nilai</td>
                        <td align="right" class="middle-align"><?=rupiah($nilai_sesudah_all)?></td>
                        <td align="right" class="middle-align"><?=rupiah($nilai_sesudah2)?></td>
                        <td align="center" class="middle-align"><?=round($nilai_persentase_sesudah, 2)?>%</td>
                    </tr>
                    <?php
                }
            }
            ?>
        </tbody>
    </table>
<?php echo form_close(); ?>
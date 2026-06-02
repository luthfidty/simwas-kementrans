<div class="row">
    <div class="col-sm-12">
        <button type="button" class="btn btn-tool btn-default manage-catatan mt-2 mb-0 mx-2"><i class="fas fa-plus"></i> Tambah Catatan APIP</button>
    </div>
    <div class="col-sm-12">
        <table class="table table-sm table-bordered ffSystemUi" id="dataTablesCatatan">
            <thead style="background: #323d90;color: white;">
                <tr>
                    <td align="center" class="tvalign" width="1%">No</td>
                    <td align="center" class="tvalign" width="25%" colspan="2">Nama</td>
                    <td align="center" class="tvalign" width="15%">NIP</td>
                    <td align="center" class="tvalign" width="30%">Jabatan</td>
                    <td align="center" class="tvalign" width="30%">Satuan Kerja</td>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($result as $row) {
                    $result_bpk      = $this->rekam_jejak_pegawai_catatan_model->get_list_pemantauan('Temuan BPK', $row['id']);
                    $result_internal = $this->rekam_jejak_pegawai_catatan_model->get_list_pemantauan('Temuan Internal', $row['id']);
                    $result_lhkpn    = $this->rekam_jejak_pegawai_catatan_model->get_list_pemantauan('LHKPN', $row['id']);
                    $result_medsos   = $this->rekam_jejak_pegawai_catatan_model->get_list_pemantauan('Media Sosial', $row['id']);
                    $result_dumaswbs = $this->rekam_jejak_pegawai_catatan_model->get_list_pemantauan('Dumas & WBS', $row['id']);
                    $result_lainnya  = $this->rekam_jejak_pegawai_catatan_model->get_list_pemantauan('Observasi Lainnya', $row['id']);
                    ?>
                    <tr style="background: #d8f1ff;">
                        <td align="center"><?=$no++?>.</td>
                        <td align="center" class="fw800" width="1%">
                            <img src="<?=base_url()."assets/simwas-assets/dist/img/user_blank.png"?>" class="img-circle-sm mr-1"> 
                        </td>
                        <td class="fw800 tvalign">
                            <?php
                            $nama = $row['nama'];
                            $len = mb_strlen($nama, 'UTF-8');
                            if ($len > 2) {
                                $first = mb_substr($nama, 0, 1, 'UTF-8');
                                $last = mb_substr($nama, -1, 1, 'UTF-8');
                                $masked = $first . str_repeat('*', $len - 2) . $last;
                            } else {
                                $masked = $nama;
                            }
                            echo $masked;
                            ?>
                        </td>
                        <td class="tvalign"><?php if ($row['nip'] != '') { echo $row['nip']; } else { echo '-'; } ?></td>
                        <td class="tvalign"><?php if ($row['jabatan'] != '') { echo $row['jabatan']; } else { echo '-'; } ?></td>
                        <td class="tvalign"><?php if ($row['satker'] != '') { echo $row['satker']; } else { echo '-'; } ?></td>
                    </tr>
                    <tr style="background: bisque;">
                        <td align="center" class="fw600" colspan="6">CATATAN APIP</td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                    </tr>
                    <tr>
                        <td class="fw600" colspan="6">Temuan BPK<i class="fa fa-angle-down ml-1"></i></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                    </tr>
                    <tr>
                        <td colspan="6" class="p-0">
                            <table class="table table-sm table-bordered mb-0">
                                <tbody>
                                    <?php
                                    if ($result_bpk) {
                                        foreach ($result_bpk as $row_bpk) {
                                            ?>
                                            <tr class="open-detail-bpk" id="<?=$row_bpk->catatan?>">
                                                <td>
                                                    <?php if ($row_bpk->periode != '') { echo tanggal2($row_bpk->periode); } ?><?=$row_bpk->catatan?>
                                                </td>
                                                <td width="10%" align="center">
                                                    <?php
                                                    if ($row_bpk->status == 1) {
                                                        echo '<button type="button" class="btn btn-sm btn-success w-100">Wajar</button>';
                                                    } else if ($row_bpk->status == 2) {
                                                        echo '<button type="button" class="btn btn-sm btn-danger w-100">Tidak Wajar</button>';
                                                    } else {
                                                        echo '-';
                                                    }
                                                    ?>
                                                </td>
                                                <td width="1%">
                                                    <button type="button" class="btn btn-sm btn-warning edit-catatan" id="<?=$row_bpk->id?>"><i class="fa fa-pencil"></i></button>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td colspan="3" align="center">Tidak ada catatan</td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                    </tr>
                    <tr>
                        <td class="fw600" colspan="6">Temuan Internal<i class="fa fa-angle-down ml-1"></i></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                    </tr>
                    <tr>
                        <td colspan="6" class="p-0">
                            <table class="table table-sm table-bordered mb-0">
                                <tbody>
                                    <?php
                                    if ($result_internal) {
                                        foreach ($result_internal as $row_internal) {
                                            ?>
                                            <tr class="open-detail-internal" id="<?=$row_internal->catatan?>">
                                                <td>
                                                    <?php if ($row_internal->periode != '') { echo tanggal2($row_internal->periode); } ?><?=$row_internal->catatan?>
                                                </td>
                                                <td width="10%" align="center">
                                                    <?php
                                                    if ($row_internal->status == 1) {
                                                        echo '<button type="button" class="btn btn-sm btn-success w-100">Wajar</button>';
                                                    } else if ($row_internal->status == 2) {
                                                        echo '<button type="button" class="btn btn-sm btn-danger w-100">Tidak Wajar</button>';
                                                    } else {
                                                        echo '-';
                                                    }
                                                    ?>
                                                </td>
                                                <td width="1%">
                                                    <button type="button" class="btn btn-sm btn-warning edit-catatan" id="<?=$row_internal->id?>"><i class="fa fa-pencil"></i></button>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td colspan="3" align="center">Tidak ada catatan</td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                    </tr>
                    <tr>
                        <td class="fw600" colspan="6">LHKPN<i class="fa fa-angle-down ml-1"></i></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                    </tr>
                    <tr>
                        <td colspan="6" class="p-0">
                            <table class="table table-sm table-bordered mb-0">
                                <tbody>
                                    <?php
                                    if ($result_lhkpn) {
                                        foreach ($result_lhkpn as $row_lhkpn) {
                                            ?>
                                            <tr class="open-detail-lhkpn" id="<?=$row_lhkpn->catatan?>">
                                                <td>
                                                    <?php if ($row_lhkpn->periode != '') { echo tanggal2($row_lhkpn->periode); } ?><?=$row_lhkpn->catatan?>
                                                </td>
                                                <td width="10%" align="center">
                                                    <?php
                                                    if ($row_lhkpn->status == 1) {
                                                        echo '<button type="button" class="btn btn-sm btn-success w-100">Wajar</button>';
                                                    } else if ($row_lhkpn->status == 2) {
                                                        echo '<button type="button" class="btn btn-sm btn-danger w-100">Tidak Wajar</button>';
                                                    } else {
                                                        echo '-';
                                                    }
                                                    ?>
                                                </td>
                                                <td width="1%">
                                                    <button type="button" class="btn btn-sm btn-warning edit-catatan" id="<?=$row_lhkpn->id?>"><i class="fa fa-pencil"></i></button>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td colspan="3" align="center">Tidak ada catatan</td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                    </tr>
                    <tr>
                        <td class="fw600" colspan="6">Dumas & WBS<i class="fa fa-angle-down ml-1"></i></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                    </tr>
                    <tr>
                        <td colspan="6" class="p-0">
                            <table class="table table-sm table-bordered mb-0">
                                <tbody>
                                    <?php
                                    if ($result_dumaswbs) {
                                        foreach ($result_dumaswbs as $row_dumaswbs) {
                                            ?>
                                            <tr class="open-detail-dumaswbs" id="<?=$row_dumaswbs->catatan?>">
                                                <td>
                                                    <?php if ($row_dumaswbs->periode != '') { echo tanggal2($row_dumaswbs->periode); } ?><?=$row_dumaswbs->catatan?>
                                                </td>
                                                <td width="10%" align="center">
                                                    <?php
                                                    if ($row_dumaswbs->status == 1) {
                                                        echo '<button type="button" class="btn btn-sm btn-success w-100">Wajar</button>';
                                                    } else if ($row_dumaswbs->status == 2) {
                                                        echo '<button type="button" class="btn btn-sm btn-danger w-100">Tidak Wajar</button>';
                                                    } else {
                                                        echo '-';
                                                    }
                                                    ?>
                                                </td>
                                                <td width="1%">
                                                    <button type="button" class="btn btn-sm btn-warning edit-catatan" id="<?=$row_dumaswbs->id?>"><i class="fa fa-pencil"></i></button>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td colspan="3" align="center">Tidak ada catatan</td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                    </tr>
                    <tr>
                        <td class="fw600" colspan="6">Media Sosial<i class="fa fa-angle-down ml-1"></i></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                    </tr>
                    <tr>
                        <td colspan="6" class="p-0">
                            <table class="table table-sm table-bordered mb-0">
                                <tbody>
                                    <?php
                                    if ($result_medsos) {
                                        foreach ($result_medsos as $row_medsos) {
                                            ?>
                                            <tr class="open-detail-medsos" id="<?=$row_medsos->catatan?>">
                                                <td>
                                                    <?php if ($row_medsos->periode != '') { echo tanggal2($row_medsos->periode); } ?><?=$row_medsos->catatan?>
                                                </td>
                                                <td width="10%" align="center">
                                                    <?php
                                                    if ($row_medsos->status == 1) {
                                                        echo '<button type="button" class="btn btn-sm btn-success w-100">Wajar</button>';
                                                    } else if ($row_medsos->status == 2) {
                                                        echo '<button type="button" class="btn btn-sm btn-danger w-100">Tidak Wajar</button>';
                                                    } else {
                                                        echo '-';
                                                    }
                                                    ?>
                                                </td>
                                                <td width="1%">
                                                    <button type="button" class="btn btn-sm btn-warning edit-catatan" id="<?=$row_medsos->id?>"><i class="fa fa-pencil"></i></button>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td colspan="3" align="center">Tidak ada catatan</td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                    </tr>
                    <tr>
                        <td class="fw600" colspan="6">Observasi Lainnya<i class="fa fa-angle-down ml-1"></i></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                    </tr>
                    <tr>
                        <td colspan="6" class="p-0">
                            <table class="table table-sm table-bordered mb-0">
                                <tbody>
                                    <?php
                                    if ($result_lainnya) {
                                        foreach ($result_lainnya as $row_lainnya) {
                                            ?>
                                            <tr class="open-detail-lainnya" id="<?=$row_lainnya->catatan?>">
                                                <td>
                                                    <?php if ($row_lainnya->periode != '') { echo tanggal2($row_lainnya->periode); } ?><?=$row_lainnya->catatan?>
                                                </td>
                                                <td width="10%" align="center">
                                                    <?php
                                                    if ($row_lainnya->status == 1) {
                                                        echo '<button type="button" class="btn btn-sm btn-success w-100">Wajar</button>';
                                                    } else if ($row_lainnya->status == 2) {
                                                        echo '<button type="button" class="btn btn-sm btn-danger w-100">Tidak Wajar</button>';
                                                    } else {
                                                        echo '-';
                                                    }
                                                    ?>
                                                </td>
                                                <td width="1%">
                                                    <button type="button" class="btn btn-sm btn-warning edit-catatan" id="<?=$row_lainnya->id?>"><i class="fa fa-pencil"></i></button>
                                                </td>
                                            </tr>
                                            <?php
                                        }
                                    } else {
                                        ?>
                                        <tr>
                                            <td colspan="3" align="center">Tidak ada catatan</td>
                                        </tr>
                                        <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                    </tr>
                    <tr>
                        <td class="fw600" align="center" colspan="6">
                            <button type="button" class="btn btn-tool btn-default cetak-catatan my-2" data-id="<?=$row['id']?>"><i class="fas fa-print"></i> Cetak Catatan APIP</button>
                        </td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
                        <td class="d-none"></td>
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
		$("#dataTablesCatatan").dataTable({
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"paging":   false,
			"ordering": false,
			"searching": false,
			"info": false,
		});
	});
</script>
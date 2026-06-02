<?php
if ($this->auth->role_id() == 7 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30 || $this->auth->role_id() == 1) {
    $akses = true;
} else {
    $akses = false;
}
?>
<div class="row">
    <?php
    if ($akses) {
        ?>
        <div class="col-sm-12">
            <button type="button" class="btn btn-tool btn-primary manage-pj"><i class="mdi mdi-plus"></i> Tambah Peta Jabatan</button>
        </div>
        <?php
    }
    ?>
    <div class="col-sm-12">
        <table class="table table-sm table-bordered table-striped" id="dataTablesJabatan">
            <thead class="tb-header-primary">
                <tr>
                    <td align="center" class="tvalign text-white" rowspan="2" width="1%">No</td>
                    <td align="center" class="tvalign text-white" rowspan="2" width="20%">Nomenklatur Jabatan</td>
                    <td align="center" class="tvalign text-white" rowspan="2" width="5%">ABK</td>
                    <td align="center" class="tvalign text-white" rowspan="2" width="5%">Bezetting</td>
                    <td align="center" class="tvalign text-white" rowspan="2" width="5%">+/-</td>
                    <?php
                    if ($akses) {
                        ?>
                        <td align="center" class="tvalign text-white" colspan="5">Penataan SDM Formasi</td>
                        <td align="center" class="tvalign text-white" rowspan="2" width="15%">Peruntukan Formasi</td>
                        <?php
                    }
                    ?>
                    <td align="center" class="tvalign text-white" rowspan="2" width="15%">Nama Pegawai</td>
                    <?php
                    if ($akses) {
                        ?>
                        <td align="center" class="tvalign text-white" rowspan="2" width="5%">Aksi</td>
                        <?php
                    }
                    ?>
                </tr>
                <?php
                if ($akses) {
                    ?>
                    <tr>
                        <td align="center" class="tvalign text-white" width="5%">PNS</td>
                        <td align="center" class="tvalign text-white" width="5%">CPNS</td>
                        <td align="center" class="tvalign text-white" width="5%">PPPK</td>
                        <td align="center" class="tvalign text-white" width="5%">Total</td>
                        <td align="center" class="tvalign text-white" width="5%">+/-</td>
                    </tr>
                    <?php
                }
                ?>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($result as $row) {
                    $jumlah_abk_bezetting = $row->abk - $row->bezetting;
                    $jumlah_formasi       = $row->pns + $row->cpns + $row->pppk;
                    $jumlah_formasi2      = $jumlah_abk_bezetting - $jumlah_formasi;
                    ?>
                    <tr>
                        <td class="align-middle text-dark" align="center"><?=$no++?>.</td>
                        <td class="align-middle text-dark"><?=$row->jabatan_nama?></td>
                        <td class="align-middle text-dark" align="center"><?=$row->abk?></td>
                        <td class="align-middle text-dark" align="center"><?=$row->bezetting?></td>
                        <td class="align-middle text-dark" align="center"><?=$jumlah_abk_bezetting?></td>
                        <?php
                        if ($akses) {
                            ?>
                            <td class="align-middle text-dark" align="center"><?=$row->pns?></td>
                            <td class="align-middle text-dark" align="center"><?=$row->cpns?></td>
                            <td class="align-middle text-dark" align="center"><?=$row->pppk?></td>
                            <td class="align-middle text-dark" align="center"><?=$jumlah_formasi?></td>
                            <td class="align-middle text-dark" align="center"><?=$jumlah_formasi2?></td>
                            <td class="align-middle text-dark"><?=$row->peruntukan_formasi?></td>
                            <?php
                        }
                        ?>
                        <td class="align-middle text-dark"><?=nl2br($row->keterangan_pegawai)?></td>
                        <?php
                        if ($akses) {
                            ?>
                            <td class="align-middle text-dark" align="center">
                            <div class="btn-group no-export" role="group" aria-label="Basic checkbox toggle button group">
                                <button type="button" class="btn btn-sm btn-warning edit-pj" id="<?=$row->id?>"><i class="fa fa-pencil"></i></button>
                                <button type="button" class="btn btn-sm btn-danger delete-pj" id="<?=$row->id?>"><i class="fa fa-trash"></i></button>
                            </div>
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
    </div>
</div>

<script type="text/javascript">
        $(document).ready(function () {
            $("#dataTablesJabatan").dataTable({
                "dom": '<"dt-buttons"Bfli>rtp',
                "responsive": false,
                "autoWidth": false,
                "fixedHeader": false,
                "paging":   false,
                "ordering": false,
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
        });
</script>
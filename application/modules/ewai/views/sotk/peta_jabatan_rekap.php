<div class="row">
    <div class="col-sm-12">
        <!-- <h5 class="fw800 text-center text-white rounded" style="background: #0058b4;padding: 8px;font-family: sans-serif;">Rekap Peta Jabatan Inspektorat Jenderal Kementerian Komunikasi dan Digital Tahun <?=$tahun?></h5> -->
    </div>
    <div class="col-sm-12">
        <?php
        if ($result) {
            $no = 1;
            foreach ($result as $row) {
                $list_jabatan = $this->wai_peta_jabatan_model->get_list_jabatan($tahun, $row->group_jabatan);
                ?>
                <table class="table table-sm table-bordered table-striped">
                    <thead class="tb-header-primary">
                        <tr>
                            <td align="center" class="align-middle text-white" rowspan="2" width="20%"><?=$no++?>. <?=strtoupper(strtolower($row->group_jabatan))?></td>
                            <?php
                            foreach ($list_satker as $row_satker) {
                                if ($row_satker->nama == 'Sekretariat Inspektorat Jenderal') {
                                    $satker = 'SEKRETARIAT';
                                } else if ($row_satker->nama == 'Inspektorat I') {
                                    $satker = 'IR I';
                                } else if ($row_satker->nama == 'Inspektorat II') {
                                    $satker = 'IR II';
                                } else if ($row_satker->nama == 'Inspektorat III') {
                                    $satker = 'IR III';
                                } else if ($row_satker->nama == 'Inspektorat IV') {
                                    $satker = 'IR IV';
                                } else {
                                    $satker = $row_satker->nama;
                                }
                                ?>
                                <td align="center" class="align-middle text-white" colspan="2"><?=$satker?></td>
                                <?php
                            }
                            ?>
                            <td align="center" class="align-middle text-white" colspan="3">TOTAL</td>
                        </tr>
                        <tr>
                            <?php
                            foreach ($list_satker as $row_satker) {
                                ?>
                                <td align="center" class="align-middle text-white" width="5%">FORMASI</td>
                                <td align="center" class="align-middle text-white" width="5%">BEZZETING</td>
                                <?php
                            }
                            ?>
                            <td align="center" class="align-middle text-white" width="5%">FORMASI</td>
                            <td align="center" class="align-middle text-white" width="5%">BEZZETING</td>
                            <td align="center" class="align-middle text-white" width="5%">+/-</td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($list_jabatan as $row_jabatan) {
                            ?>
                            <tr>
                                <td class="align-middle text-dark"><?=$row_jabatan->jabatan_nama?></td>
                                <?php
                                $jumlah_formasi     = 0;
                                $jumlah_bezetting   = 0;
                                $jumlah_pengurangan = 0;
                                foreach ($list_satker as $row_satker) {
                                    $peta_jabatan      = $this->wai_peta_jabatan_model->get_peta_jabatan($tahun, $row_satker->id, $row_jabatan->jabatan_id);
                                    $jumlah_formasi   += $peta_jabatan->abk * 1;
                                    $jumlah_bezetting += $peta_jabatan->bezetting * 1;
                                    ?>
                                    <td align="center" class="align-middle text-dark"><?=$peta_jabatan->abk * 1?></td>
                                    <td align="center" class="align-middle text-dark"><?=$peta_jabatan->bezetting * 1?></td>
                                    <?php
                                }
                                $jumlah_pengurangan = $jumlah_formasi - $jumlah_bezetting;
                                ?>
                                <td align="center" class="align-middle text-dark"><?=$jumlah_formasi?></td>
                                <td align="center" class="align-middle text-dark"><?=$jumlah_bezetting?></td>
                                <td align="center" class="align-middle text-dark"><?=$jumlah_pengurangan?></td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                </table>
                <?php
            }
        } else {
            ?>
            <h5 class="p-3 mb-0 fs14 bg-light rounded"><i class="fa fa-warning mr-2"></i> Data tidak tersedia</h5>
            <?php
        }
        ?>
    </div>
</div>

<script type="text/javascript">
    $(document).ready(function () {
        $("#dataTablesRekap").dataTable({
            "dom": '<"dt-buttons"Bfli>rtp',
            "responsive": false,
            "autoWidth": false,
            "fixedHeader": true,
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
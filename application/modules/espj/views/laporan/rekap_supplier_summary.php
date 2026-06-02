<center>
    <h5 class="fw800 fcwhite p-2" style="background: #323d90;font-family: 'Arial';"><?=$toolbar_title?> Per Tanggal <?=tanggal($tanggal_awal)?> s.d <?=tanggal($tanggal_akhir)?></h5>
</center>
<table id="datatable-summary" class="table table-bordered table-sm fs14">
    <thead class="fw800">
        <tr>
            <td align="center" class="align-middle">No</td>
            <td align="center" class="align-middle">Nama Supplier</td>
            <td align="center" class="align-middle">Nama Perusahaan</td>
            <td align="center" class="align-middle">Alamat</td>
            <td align="center" class="align-middle">Jumlah Transaksi</td>
            <td align="center" class="align-middle">Jumlah Tagihan</td>
            <td align="center" class="align-middle">Aksi</td>
        </tr>
    </thead>
    <tbody>
        <?php
        $no      = 1;
        $tnilai  = 0;
        $tjumlah = 0;
        foreach ($result as $row)
        {
		    $transaksi = $this->spj_model->get_summary_supplier_detail($tanggal_awal, $tanggal_akhir, $kategori, $row->supplier_id);
            $tnilai += $row->jumlah_tagihan;
            $tjumlah += COUNT($transaksi);
            ?>
            <tr>
                <td align="center" width="1%"><?=$no++?>.</td>
                <td><?php if ($row->nama_supplier != '') { echo $row->nama_supplier; } else { echo '-'; } ?></td>
                <td><?php if ($row->nama_perusahaan != '') { echo $row->nama_perusahaan; } else { echo '-'; } ?></td>
                <td><?php if ($row->alamat_supplier != '') { echo $row->alamat_supplier; } else { echo '-'; } ?></td>
                <td align="center" width="10%"><?=COUNT($transaksi)?></td>
                <td align="right" width="20%"><?=rupiah2($row->jumlah_tagihan)?></td>
                <td align="center" width="1%">
                    <button type="button" class="btn btn-sm btn-default open-detail" id="<?=$tanggal_awal?>:<?=$tanggal_akhir?>:<?=$kategori?>:<?=$row->supplier_id?>" title="Rincian Transaksi"><i class="fa fa-search"></i></button>
                </td>
            </tr>
            <?php
        }
        ?>
    </tbody>
    <tfoot>
        <tr class="fw800" style="background: aliceblue;">
            <td colspan="4" align="center">Total</td>
            <td align="center"><?=rupiah2($tjumlah)?></td>
            <td align="right"><?=rupiah2($tnilai)?></td>
            <td>&nbsp;</td>
        </tr>
    </tfoot>
</table>
<script>
    $("#datatable-summary").dataTable({
        "dom": '<"dt-buttons"Bfli>rtp',
        "responsive": false,
        "autoWidth": false,
        "fixedHeader": true,
        "ordering": false,
        "paging": true,
		"pageLength": 50,
        "buttons": [
            'colvis',
            'copyHtml5',
            'copyHtml5',
            'csvHtml5',
			'excelHtml5',
        ],
    });
</script>
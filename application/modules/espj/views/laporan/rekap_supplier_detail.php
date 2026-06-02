<center>
    <h5 class="fw800 fcwhite p-2" style="background: #323d90;font-family: 'Arial';"><?=$toolbar_title?> Per Tanggal <?=tanggal($tanggal_awal)?> s.d <?=tanggal($tanggal_akhir)?></h5>
</center>
<table id="datatable-detail" class="table table-bordered table-sm fs14">
    <thead class="fw800">
        <tr>
            <td align="center" class="align-middle">No</td>
            <td align="center" class="align-middle">Nama Supplier</td>
            <td align="center" class="align-middle">Kategori</td>
            <td align="center" class="align-middle">Tanggal Kuitansi</td>
            <td align="center" class="align-middle">Uraian</td>
            <td align="center" class="align-middle">Jumlah Tagihan</td>
            <td align="center" class="align-middle">Aksi</td>
        </tr>
    </thead>
    <tbody>
        <?php
        $no      = 1;
        $tnilai  = 0;
        foreach ($result as $row)
        {
            $tnilai += $row->jumlah_tagihan;
            ?>
            <tr>
                <td align="center" width="1%"><?=$no++?>.</td>
                <td><?php if ($row->nama_supplier != '') { echo $row->nama_supplier; } else { echo '-'; } ?></td>
                <td width="10%"><?php if ($row->kategori == 1) { echo 'NON PERJADIN'; } else if ($row->kategori == 2) { echo 'PAKET MEETING'; } else { echo '-'; } ?></td>
                <td width="10%"><?php if ($row->tanggal_kuitansi != '') { echo tanggal2($row->tanggal_kuitansi); } else { echo '-'; } ?></td>
                <td><?php if ($row->uraian != '') { echo $row->uraian; } else { echo '-'; } ?></td>
                <td align="right" width="15%"><?=rupiah2($row->jumlah_tagihan)?></td>
                <td align="cente" width="1%">
                    <button type="button" class="btn btn-sm btn-default open-transaksi" id="<?=$row->id?>" title="Rincian Transaksi"><i class="fa fa-search"></i></button>
                </td>
            </tr>
            <?php
        }
        ?>
    </tbody>
    <tfoot>
        <tr class="fw800" style="background: aliceblue;">
            <td colspan="5" align="center">Total</td>
            <td align="right"><?=rupiah2($tnilai)?></td>
            <td>&nbsp;</td>
        </tr>
    </tfoot>
</table>
<script>
    $("#datatable-detail").dataTable({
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
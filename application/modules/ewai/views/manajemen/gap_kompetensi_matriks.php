<?php
function buatSingkatan($kalimat) {
    $kataArray = explode(' ', trim($kalimat));
    $singkatan = '';
    foreach ($kataArray as $kata) {
        if (!empty($kata)) {
            $singkatan .= strtoupper($kata[0]);
        }
    }

    return $singkatan;
}
?>
<table class="table table-sm table-bordered border" style="width: 200%;" id="dataTablesMatriks">
    <thead class="fw800">
        <tr>
            <td align="center" class="align-middle bg-white" width="1%" rowspan="2">No</td>
            <td align="center" class="align-middle bg-white" rowspan="2">Nama</td>
            <?php
            foreach ($kelompok as $row_kelompok) {
                $subkelompok = $this->wai_subkelompok_kompetensi_model->get_list_by_kelompok_jabatan($row_kelompok->id, '0');
                ?>
                <td align="center" class="align-middle" colspan="<?=COUNT($subkelompok)?>"><?=$row_kelompok->nama?></td>
                <?php
            }   
            ?>
            <td align="center" class="align-middle" rowspan="2">Aksi</td>
        </tr>
        <?php
        foreach ($kelompok as $row_kelompok) {
            $subkelompok = $this->wai_subkelompok_kompetensi_model->get_list_by_kelompok_jabatan($row_kelompok->id, '0');
            foreach ($subkelompok as $row_subkelompok) {
                ?>
                <td align="center" class="align-middle"><?=buatSingkatan($row_subkelompok->nama)?></td>
                <?php
            }
        }   
        ?>
    </thead>
    <tbody>
        <?php
        $no = 1;
        foreach ($result as $row) {
            ?>
            <tr>
                <td align="center" class="bg-white"><?=$no++?></td>
                <td width="30%" class="bg-white"><?=$row->nama_pegawai?></td>
                <?php
                foreach ($kelompok as $row_kelompok) {
                    $subkelompok = $this->wai_subkelompok_kompetensi_model->get_list_by_kelompok_jabatan($row_kelompok->id, '0');
                    foreach ($subkelompok as $row_subkelompok) {
                        $gap_kompetensi = $this->wai_gap_kompetensi_detail_model->get_list_by_matriks($row->id, $row_kelompok->id, $row_subkelompok->id, 'REALISASI');
                        if ($gap_kompetensi->prioritas == 'Tinggi') {
                            $bg_color  = 'danger';
                            $ft_color  = 'white';
                            $ft_weight = 'fw800';
                        } else if ($gap_kompetensi->prioritas == 'Sedang') {
                            $bg_color  = 'warning';
                            $ft_color  = 'white';
                            $ft_weight = 'fw800';
                        } else if ($gap_kompetensi->prioritas == 'Rendah') {
                            $bg_color  = '';
                            $ft_color  = '';
                            $ft_weight = '';
                        } else {
                            $bg_color  = 'light';
                            $ft_color  = '';
                            $ft_weight = '';
                        }
                        ?>
                        <td align="center" class="bg-<?=$bg_color?> text-<?=$ft_color?> <?=$ft_weight?>"><?=$gap_kompetensi->prioritas?></td>
                        <?php
                    }
                }   
                ?>
                <td align="center">
                    <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
                        <button type="button" class="btn btn-sm btn-primary detail-matriks" id="<?=$row->id?>"><i class="fa fa-search"></i></button>
                        <button type="button" class="btn btn-sm btn-primary manage-matriks" id="<?=$row->id?>"><i class="fa fa-pencil"></i></button>
                        <button type="button" class="btn btn-sm btn-danger delete-matriks" id="<?=$row->id?>"><i class="fa fa-trash"></i></button>
                    </div>
                </td>
            </tr>
            <?php
        }
        ?>
    </tbody>
</table>
<script type="text/javascript">
	$(document).ready(function () {
		$("#dataTablesMatriks").dataTable({
            "dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"paging":   false,
			"ordering": false,
			"searching": true,
			"info": true,
            "fixedColumns": {
                leftColumns: 2
            },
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
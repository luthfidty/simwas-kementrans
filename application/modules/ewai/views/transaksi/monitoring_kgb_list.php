<div class="p-3">
  <div class="row">
    <div class="col-sm-12">
      <table id="datatable" class="table table-bordered table-sm fs14">
        <thead>
          <tr>
            <td align="center">No</td>
            <td>NIP</td>
            <td>Nama Pegawai</td>
            <td>Jabatan</td>
            <td>Gol/Pangkat</td>
            <td>TMT KGB Terakhir</td>
            <td>Masa Kerja</td>
            <td>Status</td>
            <td>Catatan</td>
          </tr>
        </thead>
        <tbody>
          <?php
          $no = 1;
          foreach ($result as $row)
          {
            if ($row->status == 1)
            {
              $bg_color   = 'bg-warning';
              $status     = 'Sedang Diajukan';
            }
            else if ($row->status == 2)
            {
              $bg_color   = 'bg-purple';
              $status     = 'Sudah Diverifikasi';
            }
            else if ($row->status == 3)
            {
              $bg_color   = 'bg-danger';
              $status     = 'Dikembalikan';
            }
            else if ($row->status == 4)
            {
              $bg_color   = 'bg-primary';
              $status     = 'Sudah Diajukan Ke PPABP';
            }
            else if ($row->status == 5)
            {
              $bg_color   = 'bg-success';
              $status     = 'Sudah Diproses Oleh PPABP';
            }
            else
            {
              $bg_color   = 'bg-secondary';
              $status     = 'Draft';
            }
            ?>
            <tr>
              <td align="center" width="1%"><?=$no++?>.</td>
              <td><?=$row->nip?></td>
              <td width="20%"><?=$row->nama?></td>
              <td><?=$row->jabatan?></td>
              <td><?=$row->pangkat_golongan?></td>
              <td><?=tanggal2($row->tmt_terakhir)?></td>
              <td><?=$row->masa_kerja_terakhir?></td>
              <td align="center" class="<?=$bg_color?> fw800"><?=$status?></td>
              <td align="center">
                <?php
                if ($row->status == 0 || $row->status == 1 || $row->status == 2 || $row->status == 3 || $row->status == 4)
                {
                  echo $row->catatan;
                }
                else
                {
                  echo "-";
                }
                ?>
              </td>
            </tr>
            <?php
          }
          ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<script type="text/javascript">
	$(document).ready(function () {
		$("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"pageLength": 10,
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
			// 'colvis',
			// 'copyHtml5',
			// 'csvHtml5',
			// 'excelHtml5',
			// 'print'
			],
		});
	});
</script>

<table id="dt-list" class="table table-bordered table-sm fs14">
  <thead>
    <tr>
      <th align="center" width="1%">No</th>
      <th>Nomor Penugasan</th>
      <th>Judul</th>
      <th>ST Mulai</th>
      <th>ST Akhir</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $no = 1;
    foreach ($result as $row)
    {
      ?>
      <tr>
        <td align="center"><?=$no++?>.</td>
        <td><?=$row->nomor_st?></td>
        <td><?=$row->judul?></td>
        <td><?=tanggal2($row->start_date)?></td>
        <td><?=tanggal2($row->end_date)?></td>
        <td align="center" width="2%">
          <button type="button" class="btn btn-danger btn-sm add" id="<?=$row->id?>" title="Tambah Angka Kredit"><i class="fa fa-plus"></i></button>
        </td>
      </tr>
      <?php
    }
    ?>
  </tbody>
</table>
<script type="text/javascript">
	$(document).ready(function () {
		$("#dt-list").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
      "fixedHeader": true,
      "iDisplayLength": 50,
			"buttons": [
			'colvis',
			'copyHtml5',
			'csvHtml5',
			'excelHtml5',
			'print'
			],
		});
	});
</script>

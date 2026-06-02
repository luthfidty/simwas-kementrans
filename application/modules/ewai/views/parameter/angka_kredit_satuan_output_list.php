<table id="dt-satuan-output" class="table table-bordered table-sm fs14">
  <thead>
    <tr>
      <th align="center" width="1%">No</th>
      <th>Nama</th>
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
        <td><?=$row->nama?></td>
        <td align="center" width="2%">
          <button type="button" class="btn btn-warning btn-xs satuan-output-edit" id="<?=$row->id?>" title="Ubah Parameter Satuan Output"><i class="fa fa-pencil"></i></button>
          <button type="button" class="btn btn-danger btn-xs satuan-output-delete" id="<?=$row->id?>" title="Hapus Parameter Satuan Output"><i class="fa fa-trash"></i></button>
        </td>
      </tr>
      <?php
    }
    ?>
  </tbody>
</table>
<script type="text/javascript">
	$(document).ready(function () {
		$("#dt-satuan-output").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
      "fixedHeader": false,
      "iDisplayLength": 100,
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

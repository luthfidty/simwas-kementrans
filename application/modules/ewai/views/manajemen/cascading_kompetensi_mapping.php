<table class="table table-bordered table-sm mb-0" id="datatable-diklat">
	<thead class="table-light">
		<tr>
			<th>No</th>
			<th>Nama</th>
			<th>Kategori Kompetensi</th>
			<th>Judul Pelatihan</th>
			<th>Penyelenggara</th>
		</tr>
	</thead>
	<tbody>
		<?php
		$no_diklat = 1;
		foreach ($result as $row) 
		{
			?>
			<tr>
				<td width="1%" align="center"><?=$no_diklat++?>.</td>
				<td width="20%"><?=$row->nama_pegawai?></td>
				<td>
                    <?=form_dropdown('kompetensi_id',$list_kompetensi,set_value('kompetensi_id',isset($default['kompetensi_id']) ? $default['kompetensi_id'] : $row->kompetensi_id),'', "id='kompetensi_id:$row->id' class='form-control select2 mapping-kompetensi' style='width: 100%;'")?>
                </td>
				<td><?=$row->diklat?></td>
				<td><?=$row->penyelenggara?></td>
			</tr>
			<?php
		}
		?>
	</tbody>
</table>

<script type="text/javascript">
	$(document).ready(function(){
		$("#datatable-diklat").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"ordering": true,
			"fixedHeader": true,
			"paging":   false,
			"buttons": [
				'colvis',
				'copyHtml5',
				// 'csvHtml5',
				// 'excelHtml5',
				// 'pdfHtml5',
				// 'print'
				],
		});

		$('.select2').select2();

        $('.mapping-kompetensi').on('change', function(){
            var id = $(this).attr('id');
            var diklat_id       = id.split(':')[1];
            var kompetensi_id   = $(this).val();
            var kompetensi_nama = $(this).find('option:selected').text();
            if (kompetensi_id == '0') {
                showToast('Silahkan pilih kategori kompetensi', 'error');
            } else {
                $.ajax({
                    type: "POST",
                    url: '<?php echo site_url();?>ewai/manajemen/cascading_kompetensi_mapping_save',
                    data: {
                        diklat_id: diklat_id, 
                        kompetensi_id: kompetensi_id,
                        kompetensi_nama: kompetensi_nama
                    },
                    dataType: 'json',
                    success: function (dt) {
                        if (dt.status == 'success') {
                            // loadDataMapping();
                            showToast(dt.msg, dt.status);
                        }
                    }
                });
            }
        });
	});
</script>
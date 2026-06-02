<table id="dtEksternal" class="table table-bordered table-striped table-sm">
    <thead>
        <tr>
            <td>Foto</td>
            <td>NIP</td>
            <td>Nama Pegawai</td>
            <td>Satuan Kerja</td>
            <td>Jabatan</td>
            <td>Gol/Pangkat</td>
            <td>Email</td>
            <td>Internal</td>
            <td>Active</td>
            <td align="center">Aksi</td>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        foreach ($result as $row)
        {
            if ($row->foto == '0' || $row->foto == '') {
                $foto_user = base_url().'/assets/simwas-assets/dist/img/user_blank.png';
            } else {
                $foto_user = $row->foto;
            }
            ?>
            <tr>
                <td align="center"><img src="<?=$foto_user?>" class="img-circle-sm"></td>
                <td><?=$row->nip?></td>
                <td width="15%"><?=$row->nama?></td>
                <td><?=$row->satker_nama?></td>
                <td><?=$row->jabatan?></td>
                <td><?=$row->pangkat?> - <?=$row->golongan?></td>
                <td><?=$row->email?></td>
                <td align="center">
                    <div class="icheck-primary">
                        <!-- <input type="checkbox" id="internal-<?=$row->id?>" onclick="internalChecked('internal-<?=$row->id?>')" <?php if ($row->internal == 1) { echo 'checked'; } ?>>
                        <label for="internal-<?=$row->id?>"></label> -->
                        <div class="form-check form-check-primary mt-4" style="place-self: anchor-center;">
                            <input class="form-check-input" type="checkbox" id="internal-<?=$row->id?>" onclick="internalChecked('internal-<?=$row->id?>')" <?php if ($row->internal == 1) { echo 'checked'; } ?> />
                        </div> 
                    </div>
                </td>
                <td align="center">
                    <div class="custom-control custom-switch">
                        <!-- <input type="checkbox" class="custom-control-input" id="active-<?=$row->id?>" onclick="activeChecked('active-<?=$row->id?>')" <?php if ($row->active == 1) { echo 'checked'; } ?>>
                        <label class="custom-control-label" for="active-<?=$row->id?>">&nbsp;</label> -->
                        <div class="form-check form-switch mb-2" style="place-self: anchor-center;">
                            <input class="form-check-input" type="checkbox" id="active-<?=$row->id?>" onclick="activeChecked('active-<?=$row->id?>')" <?php if ($row->active == 1) { echo 'checked'; } ?> />
                        </div>
                    </div>
                </td>
                <td width="7%" align="center">
                    <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
                        <button type="button" class="btn btn-sm btn-primary edit-pegawai" id="<?=$row->id?>" title="Ubah Data Pegawai"><i class="fa fa-pencil"></i></button>
                        <?php
                        if ($this->auth->role_id() == 1) {
                            ?>
                            <button type="button" class="btn btn-sm btn-danger delete-pegawai" id="<?=$row->id?>" title="Hapus Data Pegawai"><i class="fa fa-trash-o"></i></button>
                            <?php
                        }
                        ?>
                    </div>
                </td>
            </tr>
            <?php
        }
        ?>
    </tbody>
</table>
<script type="text/javascript">
    function eksternalChecked(id) {
		var exId     = id.split('-');
		var checkBox = document.getElementById(id);
		if (checkBox.checked == true){
			setEksternal(exId[1], 1);
		} else {
			setEksternal(exId[1], 0);
		}
	}

    function setEksternal(id, internal) {
		var satker_id_internal = $('#satker_id_internal').val();
		var active_internal    = $('#active_internal').val();
		var satker_id_eksternal = $('#satker_id_eksternal').val();
		var active_eksternal    = $('#active_eksternal').val();

		var Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$.ajax({
			url: '<?php echo site_url(); ?>ewai/master/pegawai_internal/'+btoa(id)+'/'+btoa(internal),
			dataType: 'json',
			success: function (data) {
				if (data.status == 'success') 
				{
					Toast.fire({
						icon: data.status,
						title: data.msg
					});

                   	loadContent(1, satker_id_internal, active_internal);
					loadContent(0, satker_id_eksternal, active_eksternal);
				}
			}
		});
	}

	$(document).ready(function () {
		$("#dtEksternal").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"paging": false,
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
			'colvis',
			'copyHtml5',
			'print'
			],
		});
	});
</script>
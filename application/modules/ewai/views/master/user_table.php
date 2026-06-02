<table id="datatable" class="table table-bordered table-striped table-sm">
    <thead>
        <tr>
            <td align="center" width="1%">No</td>
            <td>Username</td>
            <td>Display Name</td>
            <td>Role</td>
            <!-- <td>Last Login</td> -->
            <td>Ubah Password</td>
            <td>Status</td>
            <td align="center">Aksi</td>
        </tr>
    </thead>
    <tbody>
        <?php
        $no = 1;
        foreach ($result as $row)
        {
            // $this->db->select("*", false);
            // $this->db->from("activities");
            // $this->db->where("deleted", 0);
            // $this->db->where("user_id", $row->id);
            // $this->db->where("module", "login");
            // $this->db->order_by("created_on","DESC");
            // $activity = $this->db->get()->row();
            ?>
            <tr>
                <td align="center"><?=$no++?>.</td>
                <td width="10%"><?=$row->username?></td>
                <td><?=$row->display_name?></td>
                <td><?=$row->role_name?></td>
                <!-- <td>
                    <?php
                    if ($activity) {
                        echo $activity->created_on;
                    } else {
                        echo '-';
                    }
                    ?>	
                </td> -->
                <td width="1%" align="center">
                    <?php
                    if ($row->password_reset == 1) {
                        echo '<i class="fa fa-check text-success"></i>';
                    } else {
                        echo '<i class="fa fa-times text-danger"></i>';
                    }
                    ?>
                </td>
                <td width="1%" align="center">
                    <?php
                    if ($row->active == 1) {
                        echo '<span class="badge bg-label-success">Active</span>';
                    } else {
                        echo '<span class="badge bg-label-danger">Non Active</span>';
                    }
                    ?>
                </td>
                <td width="8%" align="center">
                    <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
                        <a class="btn btn-default action-manage" id="<?=$row->id?>" title="Ubah Data Pegawai"><i class="fa fa-pencil"></i></a>
                        <a onclick="return confirm('Apakah anda yakin akan mereset akun tersebut?')" href="<?php echo site_url();?>profil/profil/reset_password/<?=base64_encode($row->id)?>" class="btn btn-default" title="Reset Password Pengguna"><i class="fa fa-refresh"></i></a>
                        <button class="btn btn-danger btn-sm action-delete" id="<?=$row->id?>" title="Hapus Data Pengguna"><i class="fa fa-trash"></i></button>
                        <!-- <a onclick="return confirm('Apakah anda yakin data tersebut akan dihapus?')" href="<?php echo site_url();?>ewai/master/user_delete/<?=base64_encode($row->id)?>" class="btn btn-danger btn-sm" title="Hapus Data Pengguna"><i class="fa fa-trash"></i></a> -->
                    </div>
                </td>
            </tr>
            <?php
        }
        ?>
    </tbody>
</table>

<script>
    $(document).ready(function() {
        $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"pageLength": 25,
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
				'colvis',
				'copyHtml5',
				'csvHtml5',
				'excelHtml5',
				'print'
			],
		});
    })
</script>
<div class="modal fade" id="form_modal">
    <div class="modal-dialog modal-lg">
        <div class="modal-content fs14 ffRoboto">
            <div class="modal-header">
                <h5 class="modal-title fs16 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <table class="table table-sm table-bordered mb-0">
                    <tr>
                        <td width="15%">NIP</td>
                        <td width="1%">:</td>
                        <td><?=$detail->nip?></td>
                    </tr>
                    <tr>
                        <td width="15%">Nama</td>
                        <td width="1%">:</td>
                        <td><?=$detail->nama?></td>
                    </tr>
                    <tr>
                        <td width="15%">Satuan Kerja</td>
                        <td width="1%">:</td>
                        <td><?=$detail->satker_name?></td>
                    </tr>
                    <tr>
                        <td width="15%">Nomor Telepon</td>
                        <td width="1%">:</td>
                        <td><?=$detail->no_telp?></td>
                    </tr>
                    <tr>
                        <td width="15%">Alamat Email</td>
                        <td width="1%">:</td>
                        <td><?=$detail->email?></td>
                    </tr>
                    <tr>
                        <td width="15%">Role / Peran</td>
                        <td width="1%">:</td>
                        <td><?=$detail->role_name?></td>
                    </tr>
                    <tr>
                        <td width="15%">Pelaksana</td>
                        <td width="1%">:</td>
                        <td><?php if ($detail->pelaksana != '') { echo $detail->pelaksana; } else { echo '-'; } ?></td>
                    </tr>
                    <tr>
                        <td width="15%">Username</td>
                        <td width="1%">:</td>
                        <td><?=$detail->username?></td>
                    </tr>
                    <tr>
                        <td width="15%">Password</td>
                        <td width="1%">:</td>
                        <td><?=$detail->password?></td>
                    </tr>
                    <tr>
                        <td width="15%">Template Email</td>
                        <td width="1%">:</td>
                        <td><?=$detail->template_email?></td>
                    </tr>
                    <tr>
                        <td width="15%">Status Akun</td>
                        <td width="1%">:</td>
                        <td>
                            <?php
                            if ($detail->status_akun == 1) {
                                echo '<span class="badge text-bg-success">Done</span>';
                            } else {
                                echo '<span class="badge text-bg-warning">Waiting</span>';
                            }
                            ?>
                        </td>
                    </tr>
                    <tr>
                        <td width="15%">Status Email</td>
                        <td width="1%">:</td>
                        <td>
                            <?php
                            if ($detail->status_email == 1) {
                                echo '<span class="badge text-bg-success">Done</span>';
                            } else {
                                echo '<span class="badge text-bg-warning">Waiting</span>';
                            }
                            ?>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>
<script type="text/javascript">
	$(document).ready(function () {
		$("#form_modal").modal('show');
    });
</script>
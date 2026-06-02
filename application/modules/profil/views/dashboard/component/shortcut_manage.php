<?php
function isChecked($permissionId, $permissionJson) {
    // Decode JSON menjadi array PHP
    $decodedPermissions = json_decode($permissionJson, true);

    // Looping pada array decoded JSON untuk mengecek permission_id
    foreach ($decodedPermissions as $permission) {
        if ($permission['permission_id'] == $permissionId) {
            return true; // Jika ditemukan, return true untuk checkbox checked
        }
    }
    return false; // Jika tidak ditemukan, return false
}
?>
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-manage-shortcut"'); ?>
<div class="modal fade" id="form-manage-shortcut-modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content ffRoboto fs14">
			<div class="modal-header">
				<h5 class="modal-title ffSystemUi fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body pb-0" style="overflow: auto;">
				<div class="row">
                    <?php
                    $this->db->select("menu_module.*");
                    $this->db->from("permissions");
                    $this->db->join("role_permissions", "role_permissions.permission_id = permissions.permission_id");
                    $this->db->join("menu_module", "menu_module.module_id = permissions.module_id AND menu_module.deleted = 0");
                    $this->db->where("role_id", $role_id);
                    $this->db->where("menu_module.name != 'profil'");
                    $this->db->group_by("menu_module.module_id");
                    $this->db->order_by("menu_module.order");
                    $module_menu = $this->db->get()->result();
                    foreach ($module_menu as $menu) {
                        if (strtolower($menu->name) == 'dashboard') {
                            $url = site_url().''.strtolower($menu->name).'/dashboard/tlhp_bpk';
                        } else {
                            $url = site_url().''.strtolower($menu->name);
                        }

                        if ($role_id == 20) {
                        } else {
                            $this->db->select('menu_type.*');
                            $this->db->from('permissions');
                            $this->db->join('role_permissions', 'role_permissions.permission_id = permissions.permission_id');
                            $this->db->join('menu_type', 'menu_type.type_id = permissions.type_id');
                            $this->db->where('permissions.type_id <> 0');
                            $this->db->where('role_id = '.$role_id);
                            $this->db->where('permissions.name LIKE "'.$menu->name.'%" AND permissions.status = "active"');
                            $this->db->group_by('permissions.type_id');
                            $this->db->order_by('menu_type.urutan');
                            $module_menu_kat = $this->db->get()->result();
                            ?>
                            <div class="col-sm-3">
                                <div class="card rounded-xl shadow-none border bt-reminder ffRoboto collapsed-card">
                                    <div class="card-header">
                                        <h5 class="fs16 mb-0 ffSystemUi fw600 card-title"><i class="<?php echo strtolower($menu->icon); ?> mr-2"></i><?php echo $menu->caption; ?></h5>
                                        <div class="card-tools">
                                            <button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i></button>
                                        </div>
                                    </div>
                                    <div class="card-body p-0" style="max-height: 500px;overflow: auto;">
                                        <ul class="todo-list ui-sortable" data-widget="todo-list" style="white-space: nowrap;overflow: hidden;text-overflow: ellipsis;">
                                            <?php
                                            foreach ($module_menu_kat as $menu_kat) {
                                                $this->db->select('*');
                                                $this->db->from('permissions');
                                                $this->db->join('role_permissions', 'role_permissions.permission_id = permissions.permission_id');
                                                $this->db->where('permissions.status', 'active');
                                                $this->db->where('role_id = '.$role_id);
                                                $this->db->where('name LIKE "'.$menu->name.'%" AND status = "active"');
                                                $this->db->where('permissions.type_id = '.$menu_kat->type_id);
                                                $this->db->order_by('permissions.urutan');
                                                $this->db->order_by('permissions.permission_id');
                                                $module_menu_sub = $this->db->get()->result();
                                                ?>
                                                <li>
                                                    <span class="text"><i class="fa fa-angle-right mr-2"></i><?=$menu_kat->caption?></span>
                                                </li>
                                                <?php
                                                foreach ($module_menu_sub as $menu_sub) {
                                                    $exCaption = explode('.', $menu_sub->description);
                                                    if ($exCaption[1] != '') {
                                                        $caption_menu = $exCaption[1];
                                                    } else {
                                                        $caption_menu = $menu_sub->description;
                                                    }
                                                    ?>
                                                    <li>
                                                        <div class="icheck-primary d-inline ml-2">
                                                            <input type="checkbox" value="<?=$menu_sub->permission_id?>" name="permission_id[]" id="permission-<?=$menu_sub->permission_id?>" <?=isChecked($menu_sub->permission_id, $detail->permission_id) ? 'checked' : ''; ?>>
                                                            <label for="permission-<?=$menu_sub->permission_id?>"></label>
                                                        </div>
                                                        <span class="text"><?=$caption_menu?></span>
                                                    </li>
                                                    <?php
                                                }
                                            }
                                            ?>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <?php 
                        }
                    } 
                    ?>
				</div>
			</div>
            <div class="modal-footer justify-content-between">
				<input type="hidden" name="id" value="<?=$detail->id?>">
				<input type="hidden" name="users_id" value="<?=$users_id?>">
				<input type="hidden" name="pegawai_id" value="<?=$pegawai_id?>">
				<div class="col-lg-12">
					<div class="form-group row mb-0">
						<div class="col-lg-12">
							<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-sm btn-block btn-primary form-manage-shortcut-save" name="submit" value="submit"><img class="dnone form-manage-shortcut-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan Shortcut <i class="fa fa-check"></i></button>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<?php echo form_close()?>

<script type="text/javascript">
	$(document).ready(function () {
		$("#form-manage-shortcut-modal").modal({
			show:true
		});

        const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

        $("#form-manage-shortcut").on("submit", function(e) {
			var form     = $('#form-manage-shortcut')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>profil/dashboard/shortcut_manage_save';
			$.ajax({
				type: "POST",
				dataType: 'json',
				enctype: 'multipart/form-data',
				url: send_url,
				data: data,
				processData: false,
				contentType: false,
				cache: false,
				beforeSend: function() {
					$('.form-manage-shortcut-loading').show(); 
					$('.form-manage-shortcut-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

					if (dt.status == 'success') {
						setTimeout(function() {
                            loadContentShortcut();
							$('#form-manage-shortcut-modal').modal('hide');
							$('.form-manage-shortcut-loading').hide(); 
							$('.form-manage-shortcut-save').prop('disabled', false);
						}, 200);
					} else {
						setTimeout(function(){ 
							$('.form-manage-shortcut-loading').hide(); 
							$('.form-manage-shortcut-save').prop('disabled', false);
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>
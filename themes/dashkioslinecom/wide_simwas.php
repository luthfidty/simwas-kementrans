<?php echo theme_view('header_simwas_wide');?>
<?php if (empty($hide_sidebar)) { echo theme_view('sidebar_simwas'); } ?>
<section class="content">
	<div class="container-fluid">
		<?php echo Template::message();?>
		<?php echo isset($content) ? $content : Template::content();?>
	</div>
</section>
<?php echo theme_view('footer_simwas');?>	

<?php
$this->db->select("*", false);
$this->db->from("users");
$this->db->where("id", $this->auth->user_id());
$this->db->where("password_reset", 0);
$alert_resetpass = $this->db->get()->row();

$this->db->select("*", false);
$this->db->from("z_manajemen_auditor");
$this->db->where("users_id", $this->auth->user_id());
$this->db->where("whatsapp_verifikasi", 0);
$this->db->where("internal", 1);
$alert_nomor_wa = $this->db->get()->row();
?>
<!-- Fungsi Reset Password -->
<div class="modal fade" id="reset_pass_modal">
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<?php echo form_open($this->uri->uri_string(), 'id="form-reset-password" class="form-horizontal form-validation" '); ?>
			<div class="modal-header">
				<h5 class="modal-title"><b>Reset Password SIMWAS</b></h5>
			</div>
			<div class="modal-body fs14 ffRoboto">
				<center>
					<img src="<?php echo base_url(); ?>uploads/content-password.jpg" alt="User Image" class="w-100">
				</center>
				<h4 class="fs14 text-center text-danger fw800"><i class="fa fa-warning mr-2"></i>Demi keamanan, mohon untuk dilakukan perubahan password pada kesempatan pertama</h4>
				<hr class="hr-dash">
				<div class="form-group row ffRoboto fs14 mb-0">
					<label class="col-sm-4 col-form-label">Password Baru</label>
					<div class="col-sm-8">
						<input type="password" class="form-control fs14" name="password_hash" value="" placeholder="Masukan password baru" autocomplete="off" required>
					</div>
				</div>
				<hr class="hr-dash">
				<div class="form-group row ffRoboto fs14 mb-0">
					<label class="col-sm-4 col-form-label">Konfirmasi Password</label>
					<div class="col-sm-8">
						<input type="password" class="form-control fs14" name="password_confirm" value="" placeholder="Masukan password konfirmasi" autocomplete="off" required>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<button type="submit" name="reset_pass" value="reset_pass" class="btn btn-success btn-block form-reset-password-save">Reset Password <img class="d-none form-reset-password-loading" src="<?php echo base_url(); ?>loading.gif"></button>
			</div>
			<?php echo form_close(); ?>
		</div>
	</div>
</div>

<div id="activator"></div>
<script>
	<?php
		if ($alert_resetpass) {
			?>
			$("#reset_pass_modal").modal({
			show:true,
			backdrop:'static'
			});
			<?php
		} else if ($alert_nomor_wa) {
			?>
			$.ajax({
				url: '<?php echo site_url();?>profil/profil/form_nomor_wa',
				dataType: 'html',
				success: function (data) {
					$('#activator').html(data);
				}
			});
			<?php
		}
	?>

	$("#form-reset-password").on("submit", function(e) {
		var form     = $('#form-reset-password')[0];
		var data     = new FormData(form);
		var send_url = '<?php echo site_url(); ?>profil/profil/save_reset_password';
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
				$('.form-reset-password-loading').show(); 
				$('.form-reset-password-save').attr('disabled','disabled');
			},
			success: function (data) {
				const Toast = Swal.mixin({
					toast: true,
					position: 'bottom-end',
					showConfirmButton: false,
					timer: 3000
				});

				Toast.fire({
					icon: data.status,
					title: data.msg
				});

				if (data.status == 'success') 
				{
					setTimeout(function() {
						location.reload();

						$('.form-reset-password-loading').hide(); 
						$('.form-reset-password-save').prop('disabled', false);;
					}, 200);
				}
				else
				{
					setTimeout(function(){ 
						$('.form-reset-password-loading').hide(); 
						$('.form-reset-password-save').prop('disabled', false);;
					}, 200);
				}
			}
		});
		e.preventDefault();
	});
</script>
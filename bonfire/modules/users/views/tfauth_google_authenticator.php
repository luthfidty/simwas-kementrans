<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-auth"'); ?>
<div class="text-left">
    <h4 class="fs14 ffRoboto fw800 mb-0 mb-1">Langkah 1 - Unduh Aplikasi Google Authenticator</h4>
    <span class="ffRoboto fs14 fw200">
        Cari dan unduh "Google Authenticator" di Google Play Store / App Store.<br>
    </span>

    <h4 class="fs14 ffRoboto fw800 mb-0 mb-1 mt-2">Langkah 2 - Pindai Kode QR</h4>
    <span class="ffRoboto fs14 fw200">
        Pindai kode QR yang ditampilkan di layar menggunakan aplikasi Google Authenticator.<br>
    </span>

    <center>
        <img src="<?=$qrCodeUrl?>" alt="QR Code" class="text-center w-50">
    </center>

    <h4 class="fs14 ffRoboto fw800 mb-0 mb-1 mt-2">Langkah 3 - Masukkan Kode OTP</h4>
    <span class="ffRoboto fs14 fw200">
        Setelah memindai, masukkan kode 6 digit yang muncul di aplikasi Google Authenticator ke kolom <strong>Kode OTP</strong> dibawah, lalu klik <strong>Verifikasi</strong>.
    </span>

    <div class="ffRoboto">
        <input type="text" name="code" value="" oninput="this.value = this.value.replace(/[^0-9]/g, '')" maxlength="6" class="form-control mt-3 fs14 fw800" placeholder="Kode OTP" autocomplete="off" required style="font-family: system-ui;"/>
        <button type="submit" class="btn btn-md btn-block fw800 rounded-lg btn-success form-auth-save mt-3" name="verifikasi" value="verifikasi"><img class="dnone form-auth-loading" src="<?php echo base_url(); ?>loading.gif"> Verifikasi</button>
        <br>
        <center>
            <div><span class="back cpointer text-primary fs14">Menggunakan metode lain?</span></div>
            <div><span class="need-help cpointer text-primary fs14">Butuh bantuan?</span></div>
        </center>
    </div>
</div>
<?php echo form_close()?>
<script type="text/javascript">
	$(document).ready(function(){
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$("#form-auth").on("submit", function(e) {
			var form     = $('#form-auth')[0];
			var data     = new FormData(form);
			var send_url = '<?php echo site_url(); ?>tfauth_google_authenticator_verification';
			data.append('users_id', '<?=$user->id?>');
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
					$('.form-auth-loading').show(); 
					$('.form-auth-save').attr('disabled','disabled');
				},
				success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

                    if (dt.status == 'success') {
						setTimeout(function() {
							$('.form-auth-loading').hide(); 
							$('.form-auth-save').prop('disabled', false);
							window.location.replace("<?=site_url()?>"+dt.redirect);
						}, 1000);
					} else {
						setTimeout(function(){ 
							$('.form-auth-loading').hide(); 
							$('.form-auth-save').prop('disabled', false);
						}, 200);
					}
				}
			});
			e.preventDefault();
		});
	});
</script>
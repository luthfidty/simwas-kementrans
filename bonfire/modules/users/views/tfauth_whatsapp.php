<?php
function formatPhoneNumber($phoneNumber) {
    // Mengonversi nomor yang dimulai dengan '08' menjadi '62'
    if (substr($phoneNumber, 0, 2) === '08') {
        $phoneNumber = '62' . substr($phoneNumber, 1);
    }

    // Pastikan nomor dimulai dengan '62' dan memiliki panjang minimal
    if (strlen($phoneNumber) < 10 || substr($phoneNumber, 0, 2) !== '62') {
        return 'Nomor tidak valid';
    }

    // Mengambil bagian awal dan akhir dari nomor
    // Ambil 4 karakter pertama dari nomor asli (termasuk angka 8 jika ada)
    $start = substr($phoneNumber, 0, 4); // Mengambil 4 karakter pertama
    $end = substr($phoneNumber, -3); // Mengambil 3 karakter terakhir

    // Menampilkan nomor dengan '*' di tengah
    return '+'.$start . '******' . $end;
}
?>
<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-auth"'); ?>
<?php
if ($result) {
    ?>
    <div class="fs14 ffRoboto text-left">
        <p class="mb-0">Ikuti langkah-langkah di bawah ini untuk memasukkan kode verifikasi yang dikirim melalui WhatsApp:</p>
        <ol class="pl-4">
            <li><strong>Periksa Pesan WhatsApp Anda:</strong> Cek pesan dari kami yang berisi kode 6 digit.</li>
            <li><strong>Buka Aplikasi Kami:</strong> Navigasikan ke halaman verifikasi di aplikasi kami.</li>
            <li><strong>Masukkan Kode Verifikasi:</strong> Ketikkan kode yang Anda terima di kolom yang tersedia.</li>
            <li><strong>Verifikasi Kode:</strong> Klik tombol <strong>Verifikasi</strong> untuk melanjutkan.</li>
            <li class="note"><strong>Tidak Menerima Kode?</strong> Jika kode belum Anda terima, periksa kembali nomor WhatsApp Anda atau minta pengiriman ulang.</li>
        </ol>
    </div>
    <h5 class="ffRoboto">
        Masukan kode verifikasi
    </h5>
    <h5 class="fs14 ffRoboto">
        Pesan whatsapp dengan kode verifikasi telah dikirim ke nomor <b><?=formatPhoneNumber($user->whatsapp)?></b>
    </h5>
    <div class="otp-container mt-3">
        <input type="text" class="otp-input" pattern="\d" maxlength="1">
        <input type="text" class="otp-input" pattern="\d" maxlength="1" disabled>
        <input type="text" class="otp-input" pattern="\d" maxlength="1" disabled>
        <input type="text" class="otp-input" pattern="\d" maxlength="1" disabled>
        <input type="text" class="otp-input" pattern="\d" maxlength="1" disabled>
        <input type="text" class="otp-input" pattern="\d" maxlength="1" disabled>
    </div>
    <div class="ffRoboto">
        <input type="hidden" id="verificationCode" name="code" placeholder="Masukan kode verifikasi" readonly>
        <button type="submit" class="btn btn-md btn-block fw800 rounded-lg btn-success form-auth-save mt-3" name="verifikasi" value="verifikasi"><img class="dnone form-auth-loading" src="<?php echo base_url(); ?>loading.gif"> Verifikasi</button>
        <br>
        <div class="fs14" id="timer">
            Waktu tersisa: <span id="countdown">60</span> detik
        </div>
    </div>
    <?php
} else {
    ?>
    <div class="alert alert-danger ffRoboto text-danger border-0" style="background:#ffe9ee;">
        <h4 class="mb-0 fs14">Mohon maaf nomor anda belum terdaftar di Sistem, silahkan hubungi kami disini</h4>
    </div>
    <div class="ffRoboto">
        <button type="button" class="btn btn-sm btn-block fw800 rounded-lg btn-default mt-3 mb-2 need-help"><i class="fa fa-lg fa-whatsapp mr-1 text-success"></i> Hubungi Kami</button>
    </div>
    <?php
}
?>
<div class="ffRoboto">
    <center>
        <div id="resend-container" class="dnone"><span class="cpointer fs14">Tidak menerima kode?</span> <span class="cpointer fs14 text-primary" id="resend-code">Kirim kembali kode verifikasi</span></div>
        <span class="back cpointer text-primary fs14">Menggunakan metode lain?</span>
        <div><span class="need-help cpointer text-primary fs14">Butuh bantuan?</span></div>
    </center>
</div>
<?php echo form_close()?>
<?php
if ($result) {
    ?>
    <script type="text/javascript">
        var otpInputs = document.querySelectorAll(".otp-input");

        function setupOtpInputListeners(inputs) {
            inputs.forEach(function (input, index) {
                input.addEventListener("paste", function (ev) {
                    var clip = ev.clipboardData.getData("text").trim();
                    if (!/^\d{6}$/.test(clip)) {
                        ev.preventDefault();
                        return;
                    }

                    var characters = clip.split("");
                    inputs.forEach(function (otpInput, i) {
                        otpInput.value = characters[i] || "";
                    });

                    enableNextBox(inputs[0], 0);
                    inputs[5].removeAttribute("disabled");
                    inputs[5].focus();
                    updateOTPValue(inputs);
                });

                input.addEventListener("input", function () {
                    var currentIndex = Array.from(inputs).indexOf(this);
                    var inputValue = this.value.trim();

                    if (!/^\d$/.test(inputValue)) {
                        this.value = "";
                        return;
                    }

                    if (inputValue && currentIndex < 5) {
                        inputs[currentIndex + 1].removeAttribute("disabled");
                        inputs[currentIndex + 1].focus();
                    }

                    if (currentIndex === 4 && inputValue) {
                        inputs[5].removeAttribute("disabled");
                        inputs[5].focus();
                    }

                    updateOTPValue(inputs);
                });

                input.addEventListener("keydown", function (ev) {
                    var currentIndex = Array.from(inputs).indexOf(this);

                    if (!this.value && ev.key === "Backspace" && currentIndex > 0) {
                        inputs[currentIndex - 1].focus();
                    }
                });
            });
        }

        function updateOTPValue(inputs) {
            var otpValue = "";
            inputs.forEach(function (input) {
                otpValue += input.value;
            });

            if (inputs === otpInputs) {
                document.getElementById("verificationCode").value = otpValue;
            }
        }

        function enableNextBox(currentInput, index) {
            var inputs = document.querySelectorAll(".otp-input");

            if (currentInput.value.trim() !== "" && index < inputs.length - 1) {
                inputs[index + 1].removeAttribute("disabled");
                inputs[index + 1].focus();
            }

            if (index === inputs.length - 1 && currentInput.value.trim() !== "") {
                document.getElementById("submitOtp").removeAttribute("disabled");
            }
        }

        // Setup listeners for OTP inputs
        setupOtpInputListeners(otpInputs);

        // Initial focus on first OTP input field
        otpInputs[0].focus();
    </script>
    <script type="text/javascript">
        var countdownTime = 60; // Durasi timer dalam detik
        var countdownDisplay = document.getElementById('countdown');
        var resendContainer = document.getElementById('resend-container');

        // Fungsi untuk memulai timer
        function startCountdown() {
            $('#timer').show();
            var countdownInterval = setInterval(function() {
                countdownTime--;
                countdownDisplay.textContent = countdownTime;

                // Jika timer mencapai 0, hentikan timer dan tampilkan link untuk mengirim ulang kode
                if (countdownTime <= 0) {
                    clearInterval(countdownInterval);
                    countdownDisplay.textContent = "0"; // Set countdown ke 0
                    resendContainer.style.display = "block"; // Tampilkan teks untuk mengirim ulang kode
                    $('#timer').hide();
                }
            }, 1000); // Update setiap 1 detik
        }

        // Mulai countdown saat halaman dimuat
        $(document).ready(function(){
            const Toast = Swal.mixin({
                toast: true,
                position: 'bottom-end',
                showConfirmButton: false,
                timer: 3000
            });
            
            <?php
            if ($result) {
                ?>
                startCountdown();
                <?php
            }
            ?>

            $("#form-auth").on("submit", function(e) {
                var form     = $('#form-auth')[0];
                var data     = new FormData(form);
                var send_url = '<?php echo site_url(); ?>tfauth_whatsapp_verification';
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

            $("#resend-code").on("click", function(e) {
                e.preventDefault(); // Mencegah tautan dari perilaku default
                $.ajax({
                    type: "POST",
                    url: '<?php echo site_url();?>tfauth_whatsapp_resend',
                    dataType: 'json',
                    data: {
                        id: '<?=$user->id?>',
                    },
                    beforeSend: function() {
                        countdownTime = 60; // Reset timer ke 60 detik
                        countdownDisplay.textContent = countdownTime; // Update tampilan countdown
                        resendContainer.style.display = "none"; // Sembunyikan tautan kirim ulang
                        startCountdown();
                    },
                    success: function(dt) {
                        Toast.fire({
                            icon: dt.status,
                            title: dt.msg
                        });
                    }
                });
            });
        });
    </script>
    <?php
}
?>
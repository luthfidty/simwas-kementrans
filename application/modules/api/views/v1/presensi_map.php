
<style>
    body {
        background-image: none !important;
    }
    .card {
        box-shadow:0 4px 24px 0 rgba(34, 41, 47, 0.1);
        border-radius:0.5rem
    }

    .otp-container, .email-otp-container {
        display: flex;
        justify-content: center;
        margin-top: 20px;
    }

    .otp-input, .email-otp-input {
        width: 40px;
        height: 40px;
        text-align: center;
        font-size: 18px;
        margin: 0 5px;
        border: 1px solid #ccc;
        border-radius: 4px;
        outline: none;
        transition: border-color 0.3s;
    }

    .otp-input:focus, .email-otp-input:focus {
        border-color: #007bff;
    }

    .email-otp {
        margin-top: 25px;
    }

    @media (min-width: 320px) and (max-width: 767px){
        .brand-image {
            width:30%;
            margin-bottom:10px;
        }
        .card {
            margin: 10px 10px;
        }
    }

    @media (min-width: 768px) and (max-width: 1024px){
        .brand-image {
            width:12%;
            margin-bottom:10px;
        }
        .card {
            margin: 10px 10px;
        }
    }

    @media (min-width: 1024px){
        .brand-image {
            width:12%;
            margin-bottom:10px;
        }
        .card {
            margin: 70px 10px;
        }
    }

    .brand-icon {
        width:35px;
    }

    .colorPrimary {
        color:#118eea;
    }

    .colorSecondary {
        color:#6889a6;
    }

    .btn-danger {
        color: #fff;
        background-color: #ff5c6c !important;
        border-color: #ff5c6c !important;
    }

    .btn-success {
        background-color: #63d252 !important;
        border-color: #63d252 !important;
        background-image:none;
    }

    .bg-green-light {
        background: #e2fee2 !important;
    }
    .bg-red-light {
        background: #ffe7e9 !important;
    }
    .via {
        cursor:pointer;
        text-align:left!important;
    }
    .via:hover {
        background: #f8f9fa!important;
    }
    .dnone {
        display:none;
    }
    .cpointer {
        cursor: pointer;
    }

    .divider-with-dots {
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 20px 0;
        position: relative;
    }

    .divider-with-dots::before,
        .divider-with-dots::after {
        content: '';
        flex: 1;
        height: 1px;
        background-color: #e0e0f0;
        margin: 0 10px;
    }

    .dot {
        width: 6px;
        height: 6px;
        background-color: #118eea;
        border-radius: 50%;
        margin: 0 2px;
    }

    .ffSystemUi {
        font-family: system-ui;
    }

    div:where(.swal2-container) div:where(.swal2-html-container) {
        padding-top: 0px !important;
    }

    .swal2-content {
        padding: 0.5rem 1rem 0;
        font-family: 'Roboto';
        font-size: 16px;
    }

    .switch {
        position: relative;
        display: inline-block;
        width: 50px;
        height: 24px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        cursor: pointer;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: #ccc;
        transition: 0.4s;
        border-radius: 50px;
    }

    .slider:before {
        content: "";
        position: absolute;
        height: 16px;
        width: 16px;
        border-radius: 50px;
        left: 4px;
        bottom: 4px;
        background-color: white;
        transition: 0.4s;
    }

    input:checked + .slider {
        background-color: #4CAF50;
    }

    input:checked + .slider:before {
        transform: translateX(26px);
    }

    .slider.round {
        border-radius: 50px;
    }

    .slider.round:before {
        border-radius: 50%;
    }
</style>
<style>
  #map-dhd {
    height: 300px;
    background: #f0f0f0;
    position: relative;
    overflow: hidden;
  }

  .shimmer {
    background: linear-gradient(
      to right,
      #eeeeee 0%,
      #dddddd 50%,
      #eeeeee 100%
    );
    background-size: 200% 100%;
    animation: shimmer 1.5s infinite;
  }

  @keyframes shimmer {
    0% { background-position: -200% 0; }
    100% { background-position: 200% 0; }
  }

  #map-dhd.map-error::after {
    content: "Gagal memuat peta lokasi";
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
    color: #777;
    font-weight: bold;
    font-size: 14px;
  }
</style>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<body class="hold-transition sidebar-mini layout-navbar-fixed" style="background-image:url('<?=base_url()?>uploads/image/simwas_konfirmasi.png') !important;background-size: cover;">
	<div class="wrapper">
        <section class="content">
	        <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-3 col-md-0 col-lg-3">
                    </div>
                    <div class="col-sm-6 col-md-12 col-lg-6">
                        <?=form_open($this->uri->uri_string(), 'id="form-daftar-hadir" class="form-horizontal form-validation" ');?>
                        <div class="card shadow-none border">
                            <div class="card-body text-center">
		                        <img src="<?php echo base_url(); ?>uploads/logo-kementrans.png" class="brand-image mt-3">
                                <br>
                                <div class="row">
                                    <div class="col-sm-4 align-self-center">
                                        <hr class="hr-dash my-2">
                                    </div>
                                    <div class="col-sm-4">
                                        <h3 class="fw800 ffSystemUi mb-0 colorPrimary">SIMWAS</h3>
                                    </div>
                                    <div class="col-sm-4 align-self-center">
                                        <hr class="hr-dash my-2">
                                    </div>
                                    <div class="col-sm-12">
                                        <h5 class="fs16 ffSystemUi fw200 mb-0 mt-3">DAFTAR HADIR</h5>
                                        <h5 class="fs16 ffSystemUi fw200 mb-3"><?=strtoupper(strtolower($detail->pelaksana))?></h5>
                                        <h5 class="fs16 ffSystemUi colorPrimary fw600 mb-3 mt-3">"<?=$detail->judul?>"</h5>
                                        <h5 class="fs16 ffSystemUi text-orange fw600 mb-1"><i class="fa fa-map-marker mr-1"></i><?=$detail->lokasi_detail?></h5>
                                        <h5 class="fs16 ffSystemUi text-orange fw400 mb-3"><i class="fa fa-calendar mr-1"></i><?=tanggal6($detail->tanggal_awal, $detail->tanggal_akhir)?></h5>
                                    </div>
                                    <?php
                                    if ($result_peserta) {
                                        ?>
                                        <div class="col-sm-12">
                                            <div class="divider-with-dots">
                                                <span class="dot"></span>
                                                <span class="dot"></span>
                                                <span class="dot"></span>
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="text-center">
                                                <button type="button" class="btn btn-outline-primary btn-sm px-4 fs14 ffRoboto open-partisipan">Lihat Partisipan Acara Ini</button>
                                            </div>
                                        </div>
                                        <?php
                                    }
                                    ?>
                                    <div class="col-sm-12">
                                        <div class="divider-with-dots">
                                            <span class="dot"></span>
                                            <span class="dot"></span>
                                            <span class="dot"></span>
                                        </div>
                                    </div>
                                    <div class="col-sm-12 text-left fs16 px-3">
                                        <div class="form-group row mb-3">
                                            <label class="col-sm-4">Presensi Hari Ke <b class="fcred">*</b></label>
                                            <div class="col-sm-8 ffRoboto">
                                                <?=form_dropdown('tanggal',$list_tanggal,set_value('tanggal',isset($default['tanggal']) ? $default['tanggal'] : ''),'', "id='tanggal_form' class='form-control form-control-sm select2' style='width: 100%;' required")?>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-3">
                                            <label class="col-sm-4">Kehadiran Sebagai <b class="fcred">*</b></label>
                                            <div class="col-sm-8 ffRoboto">
                                                <?=form_dropdown('peran',$list_peran,set_value('peran',isset($default['peran']) ? $default['peran'] : ''),'', "id='peran_form' class='form-control form-control-sm' style='width: 100%;' required disabled")?>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-3">
                                            <label class="col-sm-4">Nama <b class="fcred">*</b></label>
                                            <div class="col-sm-8 ffRoboto">
                                                <input type="text" name="nama" id="nama_form" class="form-control form-control-sm" value="" placeholder="Masukan nama.." required disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-3">
                                            <label class="col-sm-4">Jabatan <b class="fcred">*</b></label>
                                            <div class="col-sm-8 ffRoboto">
                                                <input type="text" name="jabatan" id="jabatan_form" class="form-control form-control-sm" value="" placeholder="Masukan jabatan.." required disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-3">
                                            <label class="col-sm-4">Satuan Kerja/Instansi/Umum <b class="fcred">*</b></label>
                                            <div class="col-sm-8 ffRoboto">
                                                <input type="text" name="organisasi" id="organisasi_form" class="form-control form-control-sm" value="" placeholder="Masukan Satuan Kerja/Instansi/Umum.." required disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-3">
                                            <label class="col-sm-4">Email <span class="text-gray fs14 fw200">(Optional)</span></label>
                                            <div class="col-sm-8 ffRoboto">
                                                <input type="email" name="email" id="email_form" class="form-control form-control-sm" value="" placeholder="Masukan email.." disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-3">
                                            <label class="col-sm-4">Nomor Telepon/HP <span class="text-gray fs14 fw200">(Optional)</span></label>
                                            <div class="col-sm-8 ffRoboto">
                                                <input type="number" name="no_telp" id="no_telp_form" class="form-control form-control-sm" value="" placeholder="08123xxxxxx" disabled>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-3">
                                            <label class="col-sm-4">Lokasi</label>
                                            <div class="col-sm-8 ffRoboto">
                                                <div id="map-dhd" style="height: 250px;"></div>
                                                <div id="statusLokasi" class="fs14"></div>
                                                <input type="hidden" id="latlng" name="latlng">
                                                <input type="hidden" id="latitude" name="latitude">
                                                <input type="hidden" id="longitude" name="longitude">
                                                <input type="hidden" id="alamat" name="alamat" class="form-control" readonly>
                                            </div>
                                        </div>
                                        <div class="form-group row mb-3">
                                            <label class="col-sm-4">Tanda Tangan Elektronik</label>
                                            <div class="col-sm-8">
                                                <div class="d-flex justify-content-between align-items-center ffRoboto" style="width: 250px;">
                                                    <button id="signature-request" class="btn btn-primary btn-sm rounded-top">Tanda Tangan Disini</button>
                                                    <a href="#" id="clear-signature" class="text-primary fs14">Hapus</a>
                                                </div>
                                                <canvas id="signature-pad" width="250" height="200" style="border: 2px solid #007bff; border-radius: 4px;"></canvas>
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="divider-with-dots">
                                                <span class="dot"></span>
                                                <span class="dot"></span>
                                                <span class="dot"></span>
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <div class="text-center">
                                                <button type="submit" name="submit" value="submit" id="daftar_hadir_submit" class="btn btn-primary btn-sm rounded-pill px-4 fs14 ffRoboto">Simpan Daftar Kehadiran<i class="fa fa-check ml-2"></i></button>
                                            </div>
                                        </div>
                                        <input type="hidden" name="daftar_hadir_id" id="daftar_hadir_id_form" value="<?=$daftar_hadir_id?>">
                                        <input type="hidden" name="pegawai_id" id="pegawai_id_form" value="0">
                                        <input type="hidden" name="ttd" id="signature_data">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?=form_close()?>
                    </div>
                    <div class="col-sm-3 col-md-0 col-lg-3">
                    </div>
                </div>
            </div>
        </section>
    </div>
</body>
<div id="activator"></div>
<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.1.5/dist/signature_pad.umd.min.js"></script>
<script>
  const canvas = document.getElementById('signature-pad');
  const signaturePad = new SignaturePad(canvas, {
    backgroundColor: 'transparent',
    penColor: '#0b3fab'
  });

  const inputHidden = document.getElementById('signature_data');

  document.getElementById('clear-signature').addEventListener('click', function(e) {
    e.preventDefault();
    signaturePad.clear();
    inputHidden.value = '';
  });

    $(document).on('submit', '#form-daftar-hadir', function(e) {
        if (signaturePad.isEmpty()) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Tanda Tangan Tidak Boleh Kosong',
                text: 'Silakan tanda tangan terlebih dahulu.'
            });
            return false;
        } else {
            // hanya isi input hidden saat submit
            const dataURL = signaturePad.toDataURL('image/png');
            inputHidden.value = dataURL;
        }
    });
</script>
<script type="text/javascript">
    $(document).ready(function () {
        $('.select2').select2();

        $(".open-partisipan").click(function () {
            var daftar_hadir_id = '<?=$daftar_hadir_id?>';
            $.ajax({
                url: '<?php echo site_url();?>api/v1/presensi_partisipan/'+btoa(daftar_hadir_id),
                dataType: 'html',
                beforeSend: function() {
                    $.blockUI({ css: {
                        border: 'none',
                        backgroundColor: '#000',
                        '-webkit-border-radius': '10px',
                        '-moz-border-radius': '10px',
                        opacity: .5,
                        color: '#fff'
                    } });
                },
                success: function (data) {
                    setTimeout(function(){
                        $.unblockUI();
                        $('#activator').html(data);
                    }, 500);
                }
            });
        });

        $("#tanggal_form").on("change", function(e) {
            var date = $(this).val();
            if (date != '') {
                $("#peran_form").attr("disabled", false);
                $("#nama_form").attr("disabled", false);
                $("#jabatan_form").attr("disabled", false);
                $("#organisasi_form").attr("disabled", false);
                $("#email_form").attr("disabled", false);
                $("#no_telp_form").attr("disabled", false);
            } else {
                $("#peran_form").attr("disabled", true);
                $("#nama_form").attr("disabled", true);
                $("#jabatan_form").attr("disabled", true);
                $("#organisasi_form").attr("disabled", true);
                $("#email_form").attr("disabled", true);
                $("#no_telp_form").attr("disabled", true);
            }
        });

        $("#nama_form").autocomplete({
			source: function(request, response) {
				$.ajax({
					url: "<?php echo site_url('/api/v1/get_data_pegawai_st') ?>",
					dataType: "json",
					data: {
						term: request.term,
                        internal_id: '<?=$detail->internal_id?>',
                        daftar_hadir_id: '<?=$daftar_hadir_id?>'
					},
					success: function(result) {
						response(result);
					}
				});
			},
			minLength: 3,
			select: function(event, ui) {
				var pegawai_id = ui.item.pegawai_id;
                if (pegawai_id == null) { pegawai_id = 0; }
                var nama       = ui.item.value;
				var jabatan    = ui.item.jabatan;
				var instansi   = ui.item.instansi;
				$("#pegawai_id_form").val(pegawai_id);
				$("#nama_form").val(nama);
				$("#jabatan_form").val(jabatan);
				$("#organisasi_form").val(instansi);
                $("#email_form").focus();
			}
		});
    });
</script>
<?php if ($this->session->flashdata('swal')): ?>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      Swal.fire({
        title: '<?= $this->session->flashdata("swal")["title"]; ?>',
        text: '<?= $this->session->flashdata("swal")["text"]; ?>',
        icon: '<?= $this->session->flashdata("swal")["icon"]; ?>',
        confirmButtonText: 'OK'
      });
    });
  </script>
<?php endif; ?>

<script src="https://unpkg.com/@googlemaps/js-api-loader@1.16.2/dist/index.min.js"></script>
<script>
  const loader = new google.maps.plugins.loader.Loader({
    apiKey: "AIzaSyCLbQYNEZyBa7rbufho4vnMxyM1f-UuvcE",
    version: "weekly",
    libraries: ["marker"],
    mapIds: ["4dcd47f807c917d1b1027f4a"]
  });

  loader.load().then(() => {
    const submitBtn = document.getElementById("daftar_hadir_submit");
    const statusText = document.getElementById("statusLokasi");

    function updateStatus(msg, isError = false) {
      statusText.textContent = msg;
      statusText.style.color = isError ? "red" : "green";
    }

    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(function (position) {
        const lat = position.coords.latitude;
        const lng = position.coords.longitude;

        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;
        document.getElementById('latlng').value = `${lat},${lng}`;

        const userLatLng = { lat, lng };

        const map = new google.maps.Map(document.getElementById("map-dhd"), {
          center: userLatLng,
          zoom: 16,
          mapId: "4dcd47f807c917d1b1027f4a",
          streetViewControl: false,
          fullscreenControl: false,
          mapTypeControl: false,
        });

        const { AdvancedMarkerElement } = google.maps.marker;

        new AdvancedMarkerElement({
          map,
          position: userLatLng,
          title: "Lokasi Anda"
        });

        fetch(`https://maps.googleapis.com/maps/api/geocode/json?latlng=${lat},${lng}&key=AIzaSyCLbQYNEZyBa7rbufho4vnMxyM1f-UuvcE`)
          .then(response => response.json())
          .then(data => {
            const alamatLengkap = data.results[0]?.formatted_address || "Alamat tidak ditemukan";
            document.getElementById('alamat').value = alamatLengkap;
            updateStatus("✅ " + alamatLengkap);
            submitBtn.disabled = false;
            const mapDiv = document.getElementById("map-dhd");
            mapDiv.classList.remove("shimmer", "map-error");
          })
          .catch(err => {
            updateStatus("⚠️ Gagal mendapatkan alamat.", true);
            console.error("Geocode Error:", err);
            submitBtn.disabled = true;
            const mapDiv = document.getElementById("map-dhd");
            mapDiv.classList.add("map-error", "shimmer");
          });
      }, function (error) {
        updateStatus("❌ Gagal mendapatkan lokasi. Izin tidak diberikan.", true);
        submitBtn.disabled = true;
        const mapDiv = document.getElementById("map-dhd");
        mapDiv.classList.add("map-error", "shimmer");
      }, {
        enableHighAccuracy: true,
        timeout: 10000,
        maximumAge: 0
      });
    } else {
      updateStatus("Browser Anda tidak mendukung Geolocation.", true);
    }
  });
</script>

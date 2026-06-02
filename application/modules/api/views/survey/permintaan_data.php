<style type="text/css">
	.papper {
		font-family: 'Roboto' !important;
		color: black;
		width: 18cm;
		/*min-height: 29.7cm;*/
		padding: 1.5cm !important;
		margin: 0px 0px 10px 0px;
		border: 1px #dadada solid;
        border-radius: 20px;
		background: white;
		font-size: 12pt;
		line-height: 24px;
		text-align: justify;
		box-shadow: 0 0 20px rgb(0 0 0 / 5%);
	}

	@media screen and (max-width: 700px) {
		.papper {
			width: 100% !important;
			padding: 30px !important;
		}

		.pdfContent {
			height: auto !important;
			width: auto !important;
		}
	}
</style>
<?php echo form_open($this->uri->uri_string(), 'id="form-permintaan-data" class="form-horizontal form-validation"'); ?>
<div class="col-lg-12" style="text-align: -webkit-center;padding: 20px;background: #f6f7f9;overflow: auto;">
	<div class="papper">
		<center>
			<h5 class="fw400" style="font-family: sans-serif;">Formulir Persetujuan Penggunaan Data Pribadi untuk Survey Kepuasan Auditee Inspektorat Jenderal Kementerian Komunikasi dan Digital Republik Indonesia</h5>
		</center>
		<hr class="hr-dash">
        <p class="fs14">
            Sebagai bagian dari peningkatan layanan Inspektorat Jenderal Kementerian Komunikasi dan Digital, kami meminta persetujuan Anda untuk memproses data pribadi (nama, jabatan, satuan kerja, nomor telepon, email) guna mengirimkan pengingat pengisian Survey Kepuasan. Baca informasi dibawah ini dengan saksama dan isi formulir dengan hati-hati.
        </p>
		<hr class="hr-dash">
        <h6 class="fw600 fs16">Dasar Hukum, Penggunaan Data, dan Hak Anda :</h6>
        <p class="fs14">
            Penggunaan data didasarkan pada persetujuan Anda sesuai Undang-Undang Nomor 27 Tahun 2022 tentang Perlindungan Data Pribadi. Data Pribadi Anda (nama, jabatan, satuan kerja, nomor telepon, email) hanya akan digunakan untuk pengingat pengisian Survey Kepuasan Auditee dan tidak untuk tujuan lain. Data disimpan hanya selama diperlukan untuk tujuan tersebut atau hingga pencabutan persetujuan, kecuali diwajibkan oleh hukum lain. Anda berhak mengetahui, mengakses, memperbaiki, atau mencabut persetujuan ini melalui +62xxx (WhatsApp Itjen xxx) atau itjen@mail.xxx.go.id
        </p>
		<hr class="hr-dash">
		
        <div class="row">
            <div class="col-sm-12 text-left">
                <div class="form-group row mb-3">
                    <label class="col-sm-4 fs14">Nama <b class="fcred">*</b></label>
                    <div class="col-sm-8">
                        <input type="text" name="nama" id="nama_form" class="form-control form-control-sm" value="" placeholder="Masukan nama.." required>
                    </div>
                </div>
                <div class="form-group row mb-3">
                    <label class="col-sm-4 fs14">Jabatan <b class="fcred">*</b></label>
                    <div class="col-sm-8">
                        <input type="text" name="jabatan" id="jabatan_form" class="form-control form-control-sm" value="" placeholder="Masukan jabatan.." required>
                    </div>
                </div>
                <div class="form-group row mb-3">
                    <label class="col-sm-4 fs14">Satuan Kerja <b class="fcred">*</b></label>
                    <div class="col-sm-8">
						<?=form_dropdown('satker_id',$list_satker,set_value('satker_id',isset($default['satker_id']) ? $default['satker_id'] : $satker_id),'', "id='satker_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
                    </div>
                </div>
                <div class="form-group row mb-3">
                    <label class="col-sm-4 fs14">Email <b class="fcred">*</b></label>
                    <div class="col-sm-8">
                        <input type="email" name="email" id="email_form" class="form-control form-control-sm" value="" placeholder="Masukan email.." required>
                    </div>
                </div>
                <div class="form-group row mb-3">
                    <label class="col-sm-4 fs14">Nomor Telepon/HP <b class="fcred">*</b></label>
                    <div class="col-sm-8">
                        <input type="number" name="no_telp" id="no_telp_form" class="form-control form-control-sm" value="" placeholder="08123xxxxxx" required>
                    </div>
                </div>
                <div class="form-group row mb-1">
                    <label class="col-sm-4 fs14">Tanda Tangan</label>
                    <div class="col-sm-8">
                        <div class="d-flex justify-content-between align-items-center ffRoboto" style="width: 250px;">
                            <button id="signature-request" class="btn btn-primary btn-sm rounded-top">Tanda Tangan Disini</button>
                            <a href="#" id="clear-signature" class="text-primary fs14">Hapus</a>
                        </div>
                        <canvas id="signature-pad" width="250" height="200" style="border: 2px solid #007bff; border-radius: 4px;"></canvas>
                    </div>
                </div>
                <input type="hidden" name="ttd" id="signature_data">
            </div>
        </div>

		<div class="row fs14 mt-2" id="submit-permintaan-data">
            <div class="col-sm-12 mb-3">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="agree_terms" name="agree_terms" required>
                    <label class="form-check-label fs14" for="agree_terms">
                        Saya telah membaca dan menyetujui <b>persetujuan penggunaan data pribadi</b> untuk keperluan pengingat survey kepuasan Auditee Inspektorat Jenderal Kementerian Komunikasi dan Digital, sesuai penjelasan di atas.
                    </label>
                </div>
            </div>
            <div class="col-sm-12">
                <button onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?');" type="submit" name="submit" value="submit" class="btn btn-sm btn-success btn-block">Submit Data</button>
            </div>
		</div>
	</div>
</div>
<?php echo form_close() ?>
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

    $(document).on('submit', '#form-permintaan-data', function(e) {
        if (!$('#agree_terms').is(':checked')) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Persetujuan Belum Dicentang',
                text: 'Anda harus menyetujui persetujuan penggunaan data pribadi sebelum submit.'
            });
            return false;
        }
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
    const submitBtn = document.getElementById("daftar_hadir_submit");

    $(document).ready(function () {
        $('.select2').select2();
    });
</script>

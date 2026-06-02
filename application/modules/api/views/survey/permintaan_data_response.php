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
<style>
@keyframes success-bounce {
    0%   { transform: scale(0.85); opacity: 0.6; }
    60%  { transform: scale(1.12); opacity: 1; }
    80%  { transform: scale(0.98); }
    100% { transform: scale(1); }
}
.success-anim {
    animation: success-bounce 1s cubic-bezier(.36,.07,.19,.97) infinite both;
    display: inline-block;
    transform-origin: center;
}
@keyframes svg-success-pulse {
  0%   { opacity: 0.7; transform: scale(0.95); }
  50%  { opacity: 1; transform: scale(1.08); }
  100% { opacity: 0.7; transform: scale(0.95); }
}
.svg-success-anim {
  animation: svg-success-pulse 1.2s infinite;
  display: inline-block;
}
</style>
<div class="col-lg-12" style="text-align: -webkit-center;padding: 20px;background: white;overflow: auto;">
	<div class="papper">
		<?php
		if (isset($status) && $status == 'success') {
		?>
		    <div class="d-flex flex-column align-items-center justify-content-center" style="min-height:300px;">
		        <div style="margin-bottom:10px;">
		            <svg class="svg-success-anim" width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
		                <circle cx="40" cy="40" r="36" fill="#A5D6A7" opacity="0.4"/>
		                <circle cx="40" cy="40" r="28" fill="#81C784"/>
		                <path d="M28 41.5L37 50L52 34" stroke="#fff" stroke-width="5" stroke-linecap="round" stroke-linejoin="round"/>
		            </svg>
		        </div>
                <br>
		        <div style="font-size:18px;font-weight:800;color:#222;margin-bottom:12px;text-align:center;">Terima kasih telah mendukung integritas Itjen xxx dengan mengisi formulir ini.</div>
		        <div style="font-size:16px;color:#444;margin-bottom:18px;max-width:500px;text-align:center;">
		            Untuk pertanyaan atau pencabutan persetujuan, hubungi
		            <a href="https://wa.me/xxx" target="_blank" style="color:#0b3fab;text-decoration:underline;font-weight:500;">
		                +62xxx
		            </a>
		            (WhatsApp Itjen xxx) atau <b>itjen@mail.xxx.go.id</b>.
		        </div>
                <br>
		        <a href="<?php echo site_url(); ?>/api/survey/permintaan_data_pdf/<?=base64_encode($id)?>" target="_blank" class="btn btn-primary" style="font-size:16px;padding:5px 32px;border-radius:8px;box-shadow:0 2px 8px rgba(11,63,171,0.08);font-weight:500;letter-spacing:0.5px;">
		            <i class="fa fa-file-pdf-o mr-2"></i> Download PDF
		        </a>
		    </div>
		<?php
		} else {
		?>
		    <div class="d-flex flex-column align-items-center justify-content-center" style="min-height:300px;">
		        <div style="margin-bottom:10px;">
		            <svg class="svg-success-anim" width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
		                <circle cx="40" cy="40" r="36" fill="#e74c3c" opacity="0.18"/>
		                <circle cx="40" cy="40" r="28" fill="#e74c3c"/>
		                <path d="M32 32 L48 48 M48 32 L32 48" stroke="#fff" stroke-width="5" stroke-linecap="round"/>
		            </svg>
		        </div>
				<br>
		        <div style="font-size:18px;font-weight:800;color:#222;margin-bottom:12px;">Terjadi kesalahan saat memproses data Anda.</div>
		        <div style="font-size:16px;color:#444;margin-bottom:18px;max-width:500px;text-align:center;">
		            Silakan ulangi proses atau hubungi
		            <a href="https://wa.me/xxx" target="_blank" style="color:#e74c3c;text-decoration:underline;font-weight:500;">
		                +62xxx
		            </a>
		            (WhatsApp Itjen xxx) untuk bantuan lebih lanjut.
		        </div>
				<br>
		        <a href="<?php echo site_url(); ?>/api/survey/permintaan_data" class="btn btn-danger" style="font-size:16px;padding:5px 32px;border-radius:8px;box-shadow:0 2px 8px rgba(231,76,60,0.08);font-weight:500;letter-spacing:0.5px;">
		            <i class="fa fa-refresh mr-2"></i> Ulangi Pengisian
		        </a>
		    </div>
		<?php
		}
		?>
	</div>
</div>
<script type="text/javascript">
    
</script>

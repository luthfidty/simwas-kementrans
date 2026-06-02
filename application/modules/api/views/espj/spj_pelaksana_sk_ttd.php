<style type="text/css">
    html {
        background : #454543;
    }
	.lha {
		font-family: Arial !important;
		width: 21cm;
		min-height: 29.7cm;
		padding: 1cm !important;
		margin: 0px 0px 10px 0px;
		border: 1px #dadada solid;
		background: white;
		font-size: 12pt;
		line-height: 24px;
		color: #000;
		text-align: justify;
		box-shadow: 0 0 20px rgb(0 0 0 / 20%);
	}
	.lha2 {
		font-family: Arial !important;
		width: 21cm;
		padding: 1cm !important;
		margin: 0px 0px 10px 0px;
		border: 1px #dadada solid;
		background: white;
		font-size: 12pt;
		line-height: 24px;
		color: #000;
		text-align: justify;
		box-shadow: 0 0 20px rgb(0 0 0 / 20%);
	}
	:-webkit-any(article,aside,nav,section) :-webkit-any(article,aside,nav,section) h1 {
		font-size: 1.17em;
		margin-block-start: 1em;
		margin-block-end: 1em;
	}
	.fs14 {
		font-size: 14px;
	}
	.fs13 {
		font-size: 13px;
	}
	.fs12 {
		font-size: 12px;
	}
	.fs10 {
		font-size: 10px;
	}
	.fs8 {
		font-size: 8px;
	}
	.fw800 {
		font-weight: 800;
	}
	.fw600 {
		font-weight: 600;
	}
	.fw400 {
		font-weight: 400;
	}
	.fw200 {
		font-weight: 200;
	}
	.mb-1 {
		margin-bottom: 1rem;
	}
	.mb-2 {
		margin-bottom: 2rem;
	}
	.ml-1 {
		margin-left: 1rem;
	}
	.ml-2 {
		margin-left: 2rem;
	}
	.mt-1 {
		margin-top: 1rem;
	}
	.mt-2 {
		margin-top: 2rem;
	}
	.mr-1 {
		margin-right: 1rem;
	}
	.mr-2 {
		margin-right: 2rem;
	}
	.fcwhite {
		color: white;
	}
	.table-bordered {
		border: 1px solid #000;
	}
	.table {
		width: 100%;
		margin-bottom: 1rem;
		color: #000;
		background-color: transparent;
	}
	table {
		display: table;
		border-collapse: collapse;
		box-sizing: border-box;
		text-indent: initial;
		border-spacing: 2px;
		border-color: black;
	}
	thead {
		display: table-header-group;
		vertical-align: middle;
		border-color: inherit;
	}
	tr {
		line-height: 1.5;
		display: table-row;
		vertical-align: inherit;
		border-color: inherit;
	}
	.table-bordered thead td, .table-bordered thead th {
		border-bottom-width: 1px;
	}
	.table-bordered td, .table-bordered th {
		border: 1px solid #000;
	}
	.table td, .table th {
		padding: .75rem;
		vertical-align: top;
	}
	.table-sm td, .table-sm th {
		padding: 2px;
	}
	td {
		padding: 0px;
		display: table-cell;
		vertical-align: inherit;
	}
	.tvalign {
		vertical-align: top !important;
	}
	th {
		display: table-cell;
		vertical-align: inherit;
		font-weight: bold;
		text-align: -internal-center;
	}
	dl, ol, ul {
		padding: 0px 0px 0px 25px;
		margin-top: 0;
		margin-bottom: 0rem;
	}
	li {
		padding-left: 5px;
	}
	p {
		margin-top: 0;
		margin-bottom: 0rem !important;
	}
	thead.report-header {
		display: table-header-group;
	}
	canvas {
		border: 2px dashed red;
	}
</style>
<div class="col-lg-12" style="text-align: -webkit-center;padding: 20px;background: #454543;overflow: auto;">
	<div class="lha2" style="font-size:10pt;border: 1px solid black;padding: 0.5cm !important;">
		<div style="border: 1px solid black;padding: 10px;">
			<table width="50%" style="float: right;padding: 10px;">
				<tr>
					<td width="6%">Tahun Anggaran</td>
					<td width="1%">:</td>
					<td width="10%"><b><?=$data['header']->tahun_anggaran?></b></td>
				</tr>
				<tr>
					<td width="6%">Nomor SK</td>
					<td width="1%">:</td>
					<td width="10%"><b><?=$data['master']->nomor?></b></td>
				</tr>
				<tr>
					<td width="6%">Mata Anggaran</td>
					<td width="1%">:</td>
					<td width="10%"><b><?php if ($data['header']->mak != '') { echo $data['header']->mak; } ?></b></td>
				</tr>
			</table>
			<br>
			<br>
			<br>
			<br>
			<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;padding: 10px;">
				<tr>
					<td colspan="7" align="center">
						<strong style="font-size: 14pt">KUITANSI / BUKTI PEMBAYARAN</strong>
						<br>
						<br>
					</td>
				</tr>
				<tr>
					<td valign="top" width="20%">Sudah Terima Dari</td>
					<td valign="top" align="center" valign="top" width="2%">:</td>
					<td valign="top" colspan="5">Kuasa Pengguna Anggaran</td>
				</tr>
				<tr>
					<td colspan="2">&nbsp;</td>
					<td valign="top" colspan="5">Inspektorat Jenderal Kementerian Komunikasi dan Informatika</td>
				</tr>
				<tr>
					<td valign="top" width="20%">Jumlah Uang</td>
					<td align="center" valign="top" width="2%">:</td>
					<td colspan="5"><b>Rp. <?=rupiah2($data['detail_pelaksana']->total_bersih * 1)?>.-</b></td>
				</tr>
				<tr>
					<td valign="top" width="20%">Terbilang</td>
					<td valign="top" align="center" valign="top" width="2%">:</td>
					<td valign="top" colspan="5"><i><?=terbilang($data['detail_pelaksana']->total_bersih * 1)?> Rupiah</i></td>
				</tr>
                <tr>
					<td valign="top" width="20%">Periode Pembayaran</td>
					<td valign="top" align="center" valign="top" width="2%">:</td>
					<td valign="top" colspan="5"><?=$data['bulan']?></td>
				</tr>
				<tr>
					<td valign="top" width="20%" class="tvalign">Untuk Pembayaran</td>
					<td valign="top" align="center" width="2%" class="tvalign">:</td>
					<td valign="top" colspan="5" class="tvalign">
						<?=$data['header']->uraian?> a.n. <?=$data['detail_pelaksana']->pegawai_nama?>, (<?=$data['detail_pelaksana']->sk_jabatan_nama?>, <?=$data['detail_pelaksana']->pegawai_instansi?>) NPWP: <?=$data['detail_pelaksana']->pegawai_npwp?>
						<br>
						<br>
						<br>
					</td>
				</tr>
				<tr>
					<td valign="top" width="20%">B r u t t o</td>
					<td valign="top" align="center" valign="top" width="2%">&nbsp;</td>
					<td valign="top" width="25%"><span style="margin-right: 40px;">Rp</span><span style="float:right;"><?=rupiah2($data['detail_pelaksana']->total_kotor)?></span></td>
					<td valign="top" colspan="2" width="21%">&nbsp;</td>
					<td>Jakarta,</td>
					<td width="1%">&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" width="20%"><u>PPh pasal 21</u></td>
					<td valign="top" align="center" valign="top" width="2%">&nbsp;</td>
					<td valign="top" style="border-bottom: 1px solid !important;"><span style="margin-right: 40px;">Rp</span><span style="float:right;"><?=rupiah2($data['detail_pelaksana']->total_pph21)?></span></td>
					<td valign="top" colspan="2" width="21%" style="padding-left: 10px;">(<?php if ($data['detail_pelaksana']->pegawai_golongan != '') { echo ' Gol. '.$data['detail_pelaksana']->pegawai_golongan.' '; } ?>Tarif <?=$data['detail_pelaksana']->tarif_pph21 * 1?>%)</td>
					<td>Penerima Uang</td>
					<td width="1%">&nbsp;</td>
				</tr>
				<tr style="line-height: 20px;vertical-align: top;">
					<td valign="top" width="20%">N e t t o</td>
					<td valign="top" align="center" valign="top" width="2%">&nbsp;</td>
					<td valign="top" width="25%"><span style="margin-right: 40px;">Rp</span><span style="float:right;"><?=rupiah2($data['detail_pelaksana']->total_bersih)?></span></td>
					<td valign="top" colspan="2" width="21%">&nbsp;</td>
					<td>
						<img src="<?=$data['signature_pelaksana']?>" style="width: 60%;">
					</td>
					<td width="1%">&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="5" width="85%">&nbsp;</td>
					<td><u><b><?=$data['detail_pelaksana']->pegawai_nama?></b></u></td>
					<td width="1%">&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="5" width="85%">&nbsp;</td>
					<td><b>NIP. <?=$data['detail_pelaksana']->pegawai_nip?></b></td>
					<td width="1%">&nbsp;</td>
				</tr>
			</table>
			<hr style="border-top: 0.1px solid black;margin: 0px;">
			<table width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;padding: 10px;">
				<tr>
					<td valign="top" colspan="3">Setuju dibebankan pada mata anggaran berkenaan,</td>
					<td width="1%">&nbsp;</td>
					<td width="1%">&nbsp;</td>
					<td width="31%">&nbsp;</td>
					<td width="1%">&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="3">a.n Kuasa Pengguna Anggaran</td>
					<td valign="top" colspan="2">&nbsp;</td>
					<td>Bendahara Pengeluaran,</td>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="3">Pejabat Pembuat Komitmen</td>
					<td valign="top">&nbsp;</td>
					<td valign="top">&nbsp;</td>
					<td valign="top">&nbsp;</td>
					<td valign="top">&nbsp;</td>
				</tr>
				<tr style="line-height: 20px;">
					<td>
						<img src="<?=$data['signature_ppk']?>" style="width: 12%;margin-left: 40px;">
					</td>
					<td colspan="4">&nbsp;</td>
					<td>
						<img src="<?=$data['signature_bendahara']?>" style="width: 12%;">
					</td>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="3"><u><b><?=$data['data_ppk']->nama?><?php if ($data['data_ppk']->gelar_belakang != '') { echo ', '.$data['data_ppk']->gelar_belakang; } ?></b></u></td>
					<td valign="top" colspan="2">&nbsp;</td>
					<td><u><b><?=$data['data_bendahara']->nama?><?php if ($data['data_bendahara']->gelar_belakang != '') { echo ', '.$data['data_bendahara']->gelar_belakang; } ?></b></u></td>
					<td>&nbsp;</td>
				</tr>
				<tr>
					<td valign="top" colspan="3"><b>NIP. <?=$data['data_ppk']->nip?></b></td>
					<td valign="top" colspan="2">&nbsp;</td>
					<td><b>NIP. <?=$data['data_bendahara']->nip?></b></td>
					<td>&nbsp;</td>
				</tr>
			</table>
		</div>
	</div>

	<?php
	if ($data['signature_pelaksana'] == null)
	{
		if ($data['detail_pelaksana']->ttd_pelaksana != null)
		{
			?>
			<div class="lha2 fs14">
				<form id="form-signature">
					<input type="hidden" name="ttd_img" value="<?=$data['detail_pelaksana']->ttd_pelaksana?>" id="ttd_img">
					<input type="hidden" class="form-control" id="sk_master_id" name="sk_master_id" value="<?=$data['sk_master_id']?>">
					<input type="hidden" class="form-control" id="spj_sk_id" name="spj_sk_id" value="<?=$data['spj_sk_id']?>">
					<input type="hidden" class="form-control" id="spj_sk_detail_id" name="spj_sk_detail_id" value="<?=$data['spj_sk_detail_id']?>">
					<div class="row">
						<label class="col-sm-12 col-form-label" style="text-align-last: center;">Tanda Tangan</label>
						<div class="col-sm-12" style="text-align-last: center;">
							<div class="signature-pad--body" style="text-align-last: center;">
								<img src="<?=$data['detail_pelaksana']->ttd_pelaksana?>" style="padding: 10px;margin-bottom: 10px;width: 30%;border: 2px dashed red;">
							</div>
						</div>
						<div class="col-sm-12">
							<div class="mb-2 fs14 p-2" style="display: flex;border: 1px dashed #ccc;border-radius: 5px;">
								<input type="checkbox" name="setuju" value="1" class="form-control mr-2" id="terms" required style="width: 15px;cursor: pointer;margin-top: -7px;"> Saya telah menyetujui dan bertanggungjawab atas tanda tangan diatas.
							</div>
						</div>
						<?php
						if ($this->auth->user_id()) {
							?>
							<div class="col-sm-4">
								<a href="<?=site_url().'espj'?>" class="btn btn-sm btn-danger btn-block">Cancel</a>
							</div>
							<div class="col-sm-4">
								<a target="_blank" href="<?=site_url().'espj/transaksi/pengajuan_sk_review/'.base64_encode($data['spj_sk_id'])?>" class="btn btn-sm btn-default btn-block">Rincian Pembayaran</a>
							</div>
							<div class="col-sm-4">
								<button type="button" id="save" class="btn btn-sm btn-success btn-block save" data-action="save" name="save" value="save">Bubuhi Tanda Tangan</button>
							</div>
							<?php
						} else {
							?>
							<div class="col-sm-6 pl-1">
								<a href="<?=site_url().'espj'?>" class="btn btn-sm btn-danger btn-block">Cancel</a>
							</div>
							<div class="col-sm-6 pr-2">
								<button type="button" id="save" class="btn btn-sm btn-success btn-block save" data-action="save" name="save" value="save">Bubuhi Tanda Tangan</button>
							</div>
							<?php
						}
						?>
					</div>
				</form>
			</div>
			<?php
		}
		else
		{
			?>
			<div class="lha2 fs14">
				<form id="form-signature">
					<input type="hidden" name="ttd_img" value="<?=$data['detail_pelaksana']->ttd_img?>" id="ttd_img">
                    <input type="hidden" class="form-control" id="sk_master_id" name="sk_master_id" value="<?=$data['sk_master_id']?>">
					<input type="hidden" class="form-control" id="spj_sk_id" name="spj_sk_id" value="<?=$data['spj_sk_id']?>">
					<input type="hidden" class="form-control" id="spj_sk_detail_id" name="spj_sk_detail_id" value="<?=$data['spj_sk_detail_id']?>">
					<div id="signature-pad" class="signature-pad">
						<div class="row">
							<label class="col-sm-12 col-form-label" style="text-align-last: center;"><?php if ($data['signature_pelaksana'] != null) { echo "Tanda Tangan"; } else { echo "Tanda Tangan Disini"; }?></label>
							<div class="col-sm-12" style="text-align-last: center;">
								<div class="signature-pad--body" style="text-align-last: center;">
									<canvas></canvas>
								</div>
								<div class="signature-pad--footer">
									<div class="signature-pad--actions">
										<div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="mb-2 fs14 p-2" style="display: flex;border: 1px dashed #ccc;border-radius: 5px;">
									<input type="checkbox" name="setuju" value="1" class="form-control mr-2" id="terms" required style="width: 15px;cursor: pointer;margin-top: -7px;"> Saya telah menyetujui dan bertanggungjawab atas tanda tangan diatas.
								</div>
							</div>
							<div class="col-lg-12">
								<div class="row">
									<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
										<button type="button" class="btn btn-sm btn-default clear" data-action="clear" style="width: 100%;">Clear</button>
									</div>
									<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
										<button type="button" class="btn btn-sm btn-default" data-action="undo" style="width: 100%;">Undo</button>
									</div>
									<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
										<button type="button" id="save" class="btn btn-sm btn-success save" data-action="save" name="save" value="save" style="width: 100%;">Save</button>
									</div>
								</div>
							</div>
						</div>
					</div>
				</form>
			</div>
			<?php
		}
	}
	else
	{
		if ($this->auth->user_id())
		{
			?>
			<div class="fs14" style="width: 21cm;">
				<a href="<?=site_url().'espj'?>" class="btn btn-sm btn-default" style="width: 100%;"><b>Kembali</b></a>
			</div>
			<?php
		}
	}
	?>
</div>
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/signature-pad/js/signature_pad.js"></script>
<script type="text/javascript">
	$(document).ready(function () {
		<?php
		if ($data['signature_pelaksana'] == null)
		{
			?>
			const Toast = Swal.mixin({
				toast: true,
				position: 'bottom-end',
				showConfirmButton: false,
				timer: 3000
			});

			<?php
			if ($data['detail_pelaksana']->ttd_pelaksana == null)
			{
				?>
				var terms             = document.getElementById("terms");
				var wrapper           = document.getElementById("signature-pad");
				var clearButton       = wrapper.querySelector("[data-action=clear]");
				var undoButton        = wrapper.querySelector("[data-action=undo]");
				var save              = wrapper.querySelector("[data-action=save]");
				var canvas            = wrapper.querySelector("canvas");

				var signaturePad      = new SignaturePad(canvas, {
					backgroundColor : null,
					penColor : "rgb(0, 0, 139)"
				});

				function resizeCanvas() {
					var ratio =  1;
					canvas.width = canvas.offsetWidth * ratio;
					canvas.height = canvas.offsetHeight * ratio;
					canvas.getContext("2d").scale(ratio, ratio);
					signaturePad.clear();
				}

				window.onresize = resizeCanvas;
				resizeCanvas();

				function download(dataURL, filename) {
					var blob = dataURLToBlob(dataURL);
					var url = window.URL.createObjectURL(blob);

					var a = document.createElement("a");
					a.style = "display: none";
					a.href = url;
					a.download = filename;

					document.body.appendChild(a);
					a.click();

					window.URL.revokeObjectURL(url);
				}

				function dataURLToBlob(dataURL) {
					var parts = dataURL.split(';base64,');
					var contentType = parts[0].split(":")[1];
					var raw = window.atob(parts[1]);
					var rawLength = raw.length;
					var uInt8Array = new Uint8Array(rawLength);

					for (var i = 0; i < rawLength; ++i) {
						uInt8Array[i] = raw.charCodeAt(i);
					}

					return new Blob([uInt8Array], { type: contentType });
				}

				clearButton.addEventListener("click", function (event) {
					signaturePad.clear();
				});

				undoButton.addEventListener("click", function (event) {
					var data = signaturePad.toData();

					if (data) {
						data.pop();
						signaturePad.fromData(data);
					}
				});
				<?php
			}
			?>

			save.addEventListener("click", function (event) {
				var confirmAction = confirm("Apakah anda yakin data sudah benar?");
				if (confirmAction)
				{
					<?php
					if ($data['detail_pelaksana']->ttd_pelaksana != null)
					{
						?>
						if (terms.checked)
						{
							var form = $('#form-signature')[0];
							var data = new FormData(form);
							$.ajax({
								type: "POST",
								dataType: 'json',
								enctype: 'multipart/form-data',
								url: "<?php echo site_url('/espj/transaksi/save_signature_pelaksana_sk') ?>",
								data: data,
								processData: false,
								contentType: false,
								cache: false,
								success: function (dt) {
									Toast.fire({
										icon: dt.status,
										title: dt.msg
									});
									if (dt.status == 'success')
									{
										setTimeout(function(){
											window.location.reload();
										}, 300);
									}
								}
							});
						}
						else
						{
							alert("Silahkan centang terlebih dahulu pada kolom syarat dan ketentuan");
						}
						<?php
					}
					else
					{
						?>
						if (signaturePad.isEmpty())
						{
							alert("Silahkan isi tanda tangan terlebih dahulu.");
						}
						else
						{
							if (terms.checked)
							{
								var dataURL = signaturePad.toDataURL();
								$("#ttd_img").val(dataURL);
								var form = $('#form-signature')[0];
								var data = new FormData(form);
								$.ajax({
									type: "POST",
									dataType: 'json',
									enctype: 'multipart/form-data',
									url: "<?php echo site_url('/espj/transaksi/save_signature_pelaksana_sk') ?>",
									data: data,
									processData: false,
									contentType: false,
									cache: false,
									success: function (dt) {
										Toast.fire({
											icon: dt.status,
											title: dt.msg
										});
										if (dt.status == 'success')
										{
											setTimeout(function(){
												window.location.reload();
											}, 300);
										}
									}
								});
							}
							else
							{
								alert("Silahkan centang terlebih dahulu pada kolom syarat dan ketentuan");
							}
						}
						<?php
					}
					?>
				}
			});
			<?php
		}
		?>
	});
</script>
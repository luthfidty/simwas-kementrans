<style type="text/css">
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
		vertical-align: initial;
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
<div class="col-lg-12" style="text-align: -webkit-center;padding: 20px;background: #454543;overflow: auto;min-height: 800px;">
	<div class="lha2 fs12" style="border: 1px solid black;padding: 0.5cm !important;">
		<div style="border: 1px solid black;padding: 10px;">
      <table width="45%" style="float: right;">
        <tr>
          <td width="5%">Tahun Anggaran</td>
          <td width="1%">:</td>
          <td width="10%"><b><?=$data['header']->tahun_anggaran?></b></td>
        </tr>
        <tr>
          <td width="5%">Nomor Bukti</td>
          <td width="1%">:</td>
          <td width="10%"><b><?=$data['header']->nomor_bukti?></b></td>
        </tr>
        <tr>
          <td width="5%">Akun</td>
          <td width="1%">:</td>
          <td width="10%"><b><?=$data['header']->akun?></b></td>
        </tr>
        <tr>
          <td width="5%">Kepada</td>
          <td width="1%">:</td>
          <td width="10%">
						<?php
						if ($data['header']->ttd_nama_penerima != null)
						{
							?>
							<b><?=$data['header']->ttd_nama_penerima?></b>
							<?php
						}
						else
						{
							?>
							<i class="fcgrey">Penerima Belum Dipilih</i>
							<?php
						}
						?>
					</td>
        </tr>
        <tr>
          <td width="5%">Satker</td>
          <td width="1%">:</td>
          <td width="10%"><b>664280 - INSPEKTORAT JENDERAL</b></td>
        </tr>
      </table>
      <br>
      <br>
      <br>
      <br>
      <br>
      <br>
      <table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
        <tr>
          <td colspan="6" align="center">
            <strong class="fs14">KUITANSI / BUKTI PEMBAYARAN<br><br></strong>
          </td>
        </tr>
        <tr>
          <td valign="top" width="20%">Sudah Terima Dari</td>
          <td valign="top" align="center" valign="top" width="2%">:</td>
          <td valign="top" colspan="4">Pejabat Pembuat Komitmen</td>
        </tr>
        <tr>
          <td colspan="2">&nbsp;</td>
          <td valign="top" colspan="4">Satker INSPEKTORAT JENDERAL</td>
        </tr>
        <tr>
          <td valign="top" width="20%">Jumlah Uang</td>
          <td align="center" valign="top" width="2%">:</td>
          <td colspan="4"><b>Rp. <?=rupiah2($data['jumlah_biaya']->total)?>.00</b></td>
        </tr>
        <tr>
          <td valign="top" width="20%">Terbilang</td>
          <td valign="top" align="center" valign="top" width="2%">:</td>
          <td valign="top" colspan="4"><i><?=terbilang($data['jumlah_biaya']->total * 1)?> Rupiah</i></td>
        </tr>
        <tr>
          <td valign="top" width="20%">Kuitansi Supplier</td>
          <td valign="top" align="center" valign="top" width="2%">:</td>
          <td valign="top" colspan="4"><?=$data['header']->nomor_kuitansi?></td>
        </tr>
        <tr>
          <td valign="top" width="20%" class="tvalign">Untuk Pembayaran</td>
          <td valign="top" align="center" width="2%" class="tvalign">:</td>
          <td valign="top" colspan="4" class="tvalign"><?=$data['header']->uraian?></td>
        </tr>
        <?php
        if ($data['header']->kategori == 2)
        {
          ?>
          <tr>
            <td colspan="6" align="center">
              <strong class="fs14"><br>RINCIAN BIAYA PAKET MEETING<br><br></strong>
            </td>
          </tr>
          <tr>
            <td colspan="6">
              <table class="table table-sm table-bordered" style="margin-bottom:0px !important;">
                <tr>
                  <td align="center" width="1%"><b>No.</b></td>
                  <td align="center"><b>RINCIAN</b></td>
                  <td align="center"><b>Jumlah</b></td>
                  <td align="center"><b>Hari</b></td>
                  <td align="center"><b>Total</b></td>
                  <td align="center"><b>KETERANGAN</b></td>
                </tr>
                <?php
                $ttotal = 0;
                if ($data['detail'])
                {
                  ?>
                  <?php
                  $no = 1;
                  foreach ($data['detail'] as $row)
                  {
                    if ($row->kategori == 1)
                    {
                      $kategori_spj = 'Fullboard';
                    }
                    else if ($row->kategori == 2)
                    {
                      $kategori_spj = 'Fullday';
                    }
                    else if ($row->kategori == 3)
                    {
                      $kategori_spj = 'Halfday';
                    }
                    else if ($row->kategori == 4)
                    {
                      $kategori_spj = 'Room Only';
                    }
                    else if ($row->kategori == 5)
                    {
                      $kategori_spj = 'Additional';
                    }
                    else
                    {
                      $kategori_spj = 'Non Perjadin';
                    }

                    $jumlah_biaya = ($row->kuantitas * 1) * ($row->harga * 1);
                    $total_biaya  = $jumlah_biaya * ($row->hari * 1);
                    $ttotal += $row->jumlah;
                    ?>
                    <tr>
                      <td align="center"><?=$no++?></td>
                      <td><span class="ml-1"><?=rupiah2($row->kuantitas)?></span> <span class="mr-1 ml-1">Pax</span> <span class="mr-1">x</span> <span class="mr-1">Rp</span> <?=rupiah2($row->harga)?></td>
                      <td width="15%"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah2($jumlah_biaya)?></span></td>
                      <td width="8%" align="center"><?=rupiah2($row->hari)?> Hari</td>
                      <td width="15%"><span style="float:right;"><?=rupiah2($row->jumlah)?></span><span style="float:left;">Rp</span></td>
                      <td width="18%" align="center"><?=ucwords(strtolower($kategori_spj))?> <?php if (trim($row->keterangan) != '') { echo "(".$row->keterangan.")"; } ?></td>
                    </tr>
                    <?php
                  }
                }
                ?>
                <tr>
                  <td>&nbsp;</td>
                  <td colspan="3">TOTAL :</td>
                  <td width="15%" style="font-weight:700;padding: 2px;"><span style="float:left;">Rp</span> <span style="float:right;"><?=rupiah2($ttotal)?></span></td>
                  <td width="18%" align="center">&nbsp;</td>
                </tr>
                <tr>
                  <td>&nbsp;</td>
                  <td colspan="5">Terbilang : <i><b><?=terbilang($ttotal)?> Rupiah</b></i></td>
                </tr>
              </table>
            </td>
          </tr>
          <?php
        }
        ?>
        <tr>
          <td rowspan="4" colspan="3" width="50%">
            <?php
            if ($data['header']->pajak_unsur == 1)
            {
              $data['jenis_pajak'] = json_decode($data['header']->pajak_jenis);
              ?>
              <br>
              <table style="width:100%">
                <tr>
                  <td valign="top" width="35%">B r u t t o</td>
                  <td valign="top" align="center" valign="top" width="2%">&nbsp;</td>
                  <td valign="top" width="40%"><span style="margin-right: 30px;">Rp</span><span style="float:right;"><?=rupiah2($data['jumlah_biaya']->total)?></span></td>
                  <td valign="top" colspan="2" width="30%">&nbsp;</td>
                </tr>
                <?php
                $no_pajak = 1;
                $tpajak   = 0;
                foreach ($data['jenis_pajak'] as $key => $value)
                {
                  $master_pajak = $this->spj_non_model->get_jenis_pajak($value->jenis_pajak_id);
                  $tpajak += $value->jenis_pajak_nominal * 1;
                  ?>
                  <tr>
                    <td valign="top" width="35%"><?=$master_pajak->nama?></td>
                    <td valign="top" align="center" valign="top" width="2%">&nbsp;</td>
                    <td valign="top"><span style="margin-right: 30px;">Rp</span><span style="float:right;"><?=rupiah2($value->jenis_pajak_nominal)?></span></td>
                    <td valign="top" colspan="2" width="30%" style="padding-left: 10px;">(Tarif <?=$value->jenis_pajak_tarif * 1?>%)</td>
                  </tr>
                  <?php
                  $no_pajak++;
                }
                ?>
                <tr>
                  <td valign="top" colspan="3"><hr class="my-0" style="border-top:1px solid #000 !important;border-bottom:none !important;"></td>
                  <td valign="top" colspan="2" width="30%">&nbsp;</td>
                </tr>
                <tr>
                  <td valign="top" width="35%" style="border-bottom:1px solid transparent;">N e t t o</td>
                  <td valign="top" align="center" valign="top" width="2%">&nbsp;</td>
                  <td valign="top"><span style="margin-right: 30px;">Rp</span><span style="float:right;"><?=rupiah2($data['jumlah_biaya']->total - $tpajak)?></span></td>
                  <td valign="top" colspan="2" width="30%">&nbsp;</td>
                </tr>
              </table>
              <br>
              <?php
            }
            ?>
          </td>
          <td align="center" colspan="3">
            <br>
            <span>KOTA JAKARTA PUSAT, <?=tanggal2($data['header']->created_on)?></span>
            <br>
            <span>PENERIMA UANG</span>
          </td>
        </tr>
        <tr style="line-height: 40px;">
          <td align="center" colspan="3">
            <?php
            if ($data['signature_pelaksana'])
            {
              ?>
              <img src="<?=$data['signature_pelaksana']?>" style="width: 35%;">
              <?php
            }
            else
            {
              if (!$data['header']->pajak_unsur == 1)
              {
                echo "<br>";
              }
            }
            ?>
          </td>
        </tr>
        <tr>
          <td align="center" colspan="3">
						<?php
						if ($data['header']->ttd_nama_penerima != null)
						{
							?>
							<b><?=$data['header']->ttd_nama_penerima?></b>
							<?php
						}
						else
						{
							?>
							<i class="fcgrey">Penerima Belum Dipilih</i>
							<?php
						}
						?>
					</td>
        </tr>
      </table>
      <hr style="border-top: 0.1px solid black;margin: 0px;">
      <table width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
        <tr>
          <td align="center" colspan="3" width="50%">a.n Kuasa Pengguna Anggaran</td>
          <td align="center" colspan="3">Lunas dibayar tanggal :</td>
        </tr>
        <tr>
          <td align="center" colspan="3" width="50%">Pejabat Pembuat Komitmen</td>
          <td align="center" colspan="3">Bendahara Pengeluaran</td>
        </tr>
        <tr style="line-height: 20px;">
          <td align="center" colspan="3" width="50%">
            <?php if (!$data['signature_ppk']) { echo "<br>"; } ?>
            <img src="<?=$data['signature_ppk']?>" style="width: 30%;margin-left: 30px;">
          </td>
          <td align="center" colspan="3">
            <img src="<?=$data['signature_data_bendahara']?>" style="width: 30%;">
          </td>
        </tr>
        <tr>
          <td align="center" colspan="3" width="50%"><u><b><?php if ($data['data_ppk']->gelar_depan != '') { echo strtoupper($data['data_ppk']->gelar_depan).' '; } ?><?=strtoupper($data['data_ppk']->nama)?><?php if ($data['data_ppk']->gelar_belakang != '') { echo ', '.strtoupper($data['data_ppk']->gelar_belakang); } ?></b></u></td>
          <td align="center" colspan="3"><u><b><?php if ($data['data_bendahara']->gelar_depan != '') { echo strtoupper($data['data_bendahara']->gelar_depan).' '; } ?><?=strtoupper($data['data_bendahara']->nama)?><?php if ($data['data_bendahara']->gelar_belakang != '') { echo ', '.strtoupper($data['data_bendahara']->gelar_belakang); } ?></b></u></td>
        </tr>
        <tr>
          <td align="center" colspan="3" width="50%"><b>NIP. <?=$data['data_ppk']->nip?></b></td>
          <td align="center" colspan="3"><b>NIP. <?=$data['data_bendahara']->nip?></b></td>
        </tr>
      </table>
      <hr style="border-top: 0.1px solid black;margin: 0px;">
      <table width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
        <tr>
          <td colspan="4">Barang/pekerjaan tersebut telah diterima/diselesaikan dengan lengkap dan</td>
        </tr>
        <tr>
          <td align="center" colspan="1">Pejabat yang bertanggung jawab</td>
          <td align="center" colspan="2">&nbsp;</td>
          <td width="60%"></td>
        </tr>
        <tr>
          <td align="center" colspan="1">Penerima Barang</td>
          <td align="center" colspan="2">&nbsp;</td>
          <td width="60%"></td>
        </tr>
      </table>
    </div>
	</div>

	<?php
	if ($data['signature_pelaksana'] == null)
	{
		?>
		<div class="lha2 fs14">
			<form id="form-signature">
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
							<div class="mb-2 fs16 p-2" style="display: flex;border: 1px dashed #ccc;border-radius: 5px;">
								<input type="checkbox" name="setuju" value="1" class="form-control mr-2" id="terms" required style="width: 15px;cursor: pointer;margin-top: -7px;"> Saya telah menyetujui dan bertanggungjawab atas tanda tangan diatas.
							</div>
						</div>
						<div class="col-lg-12">
							<div class="row">
                <input type="hidden" name="ttd_img" value="<?=$data['signature_pelaksana']?>" id="ttd_img">
								<input type="hidden" name="eksternal" value="true">
								<input type="hidden" class="form-control" id="spj_non_id" name="spj_non_id" value="<?=$data['spj_non_id']?>">
								<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
									<button type="button" class="btn btn-default clear" data-action="clear" style="width: 100%;">Clear</button>
								</div>
								<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
									<button type="button" class="btn btn-default" data-action="undo" style="width: 100%;">Undo</button>
								</div>
								<div class="col-xs-4 col-sm-4 col-md-4 col-lg-4">
									<button type="button" id="save" class="btn btn-success save" data-action="save" name="save" value="save" style="width: 100%;">Save</button>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php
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

			save.addEventListener("click", function (event) {
				var confirmAction = confirm("Apakah anda yakin data sudah benar?");
				if (confirmAction)
				{
					<?php
					if ($data['signature_pelaksana'] != null)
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
								url: "<?php echo site_url('/espj/transaksi/save_signature_nonperjadin_penerima') ?>",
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
									url: "<?php echo site_url('/espj/transaksi/save_signature_nonperjadin_penerima') ?>",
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

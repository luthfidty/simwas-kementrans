<script src="<?php echo base_url(); ?>assets/js/modernizr.js"></script>
<style type="text/css">

	div {
		margin-top:1em;
		margin-bottom:1em;
	}
	input {
		padding: .5em;
		margin: .5em;
	}
	select {
		padding: .5em;
		margin: .5em;
	}
</style>
<!-- <link rel="stylesheet" href="<?php echo base_url(); ?>assets/simwas-assets/plugins/signature-pad/css/signature-pad.css"> -->
<div class="wrapper">
	<div class="content-wrapper">
		<section class="content">
			<div class="container-fluid">
				<div class="row">
					<div class="col-12">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="card card-navy card-outline card-outline-tabs">
							<div class="card-body" style="padding: 10px;">
								<div class="tab-content" id="custom-tabs-four-tabContent">
									<div class="form-group row">
										<label class="col-sm-12 col-form-label">Tanda Tangan Disini</label>
										<div class="col-sm-12" style="margin: 0px;">
											<!-- <div id="content" style="margin: 0px;">
												<div id="signatureparent">
													<div id="signature" style="margin: 0px;"></div>
												</div>
												<div id="tools"></div>
												<div><p>Display Area:</p><div id="displayarea"></div></div>
											</div> -->
											<div id="signature-pad" class="signature-pad">
												<div class="signature-pad--body">
													<canvas></canvas>
												</div>
												<div class="signature-pad--footer">
													<div class="description">Sign above</div>

													<div class="signature-pad--actions">
														<div>
															<button type="button" class="button clear" data-action="clear">Clear</button>
															<button type="button" class="button" data-action="change-color">Change color</button>
															<button type="button" class="button" data-action="undo">Undo</button>

														</div>
														<div>
															<button type="button" class="button save" data-action="save-png">Save as PNG</button>
															<button type="button" class="button save" data-action="save-jpg">Save as JPG</button>
															<button type="button" class="button save" data-action="save-svg">Save as SVG</button>
														</div>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="form-group row">
										<div class="col-sm-6">
											<button type="button" class="btn btn-default" data-dismiss="modal" style="width: 100%;">Close</button>
										</div>
										<div class="col-sm-6">
											<input type="hidden" class="form-control" name="internal_id" value="<?=$internal_id?>">
											<input type="hidden" class="form-control" name="internal_auditor_id" value="<?=$internal_auditor_id?>">
											<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block bg-gradient-navy" name="submit" value="submit" style="width: 100%;"><i class="fa fa-check"></i> Simpan</button>
										</div>
									</div>
								</div>
							</div>
						</div>
						<?php echo form_close()?>
					</div>
				</div>
			</div>
		</section>
	</div>
</div>
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/signature-pad/js/signature_pad.js"></script>
<script type="text/javascript">
	var wrapper           = document.getElementById("signature-pad");
	var clearButton       = wrapper.querySelector("[data-action=clear]");
	var changeColorButton = wrapper.querySelector("[data-action=change-color]");
	var undoButton        = wrapper.querySelector("[data-action=undo]");
	var savePNGButton     = wrapper.querySelector("[data-action=save-png]");
	var saveJPGButton     = wrapper.querySelector("[data-action=save-jpg]");
	var saveSVGButton     = wrapper.querySelector("[data-action=save-svg]");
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

	changeColorButton.addEventListener("click", function (event) {
		var r = Math.round(Math.random() * 255);
		var g = Math.round(Math.random() * 255);
		var b = Math.round(Math.random() * 255);
		var color = "rgb(" + r + "," + g + "," + b +")";

		signaturePad.penColor = color;
	});

	savePNGButton.addEventListener("click", function (event) {
		if (signaturePad.isEmpty()) {
			alert("Please provide a signature first.");
		} else {
			var dataURL = signaturePad.toDataURL();
			console.log(dataURL);
			download(dataURL, "signature.png");
		}
	});

	saveJPGButton.addEventListener("click", function (event) {
		if (signaturePad.isEmpty()) {
			alert("Please provide a signature first.");
		} else {
			var dataURL = signaturePad.toDataURL("image/jpeg");
			download(dataURL, "signature.jpg");
		}
	});

	saveSVGButton.addEventListener("click", function (event) {
		if (signaturePad.isEmpty()) {
			alert("Please provide a signature first.");
		} else {
			var dataURL = signaturePad.toDataURL('image/svg+xml');
			download(dataURL, "signature.svg");
		}
	});
</script>
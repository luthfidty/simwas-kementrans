<style type="text/css">
	canvas {
		border: 1px dashed #ccc;
	}
</style>
<form id="form-signature">
	<div id="signature-pad" class="signature-pad">
		<div class="modal fade" id="form_modal">
			<div class="modal-dialog modal-md">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
					</div>
					<div class="modal-body p-2">
						<label class="col-sm-12 col-form-label" style="text-align-last: center;"><?php if ($spj_pelaksana->ttd_pelaksana != null) { echo "Tanda Tangan"; } else { echo "Tanda Tangan Disini"; }?></label>
						<div class="col-lg-12" style="text-align-last: center;">
							<?php
							if ($spj_pelaksana->ttd_pelaksana != null)
							{
								?>
								<img src="<?=$spj_pelaksana->ttd_pelaksana?>" style="width: 50%;">
								<?php
							}
							else
							{
								?>
								<div class="signature-pad--body" style="text-align-last: center;">
									<canvas></canvas>
								</div>
								<div class="signature-pad--footer">
									<div class="signature-pad--actions">
										<div>
										</div>
									</div>
								</div>
								<?php
							}
							?>

						</div>
						<div class="col-sm-12">
							<div class="mb-2 fs16 p-2" style="display: flex;border: 1px dashed #ccc;border-radius: 5px;">
								<input type="checkbox" name="setuju" value="1" class="form-control mr-2" id="terms" required style="width: 15px;cursor: pointer;margin-top: -7px;"> Saya telah menyetujui dan bertanggungjawab atas tanda tangan diatas.
							</div>
						</div>
					</div>
					<div class="modal-footer p-2 justify-content-between">
						<div class="col-lg-12">
							<div class="row">
								<input type="hidden" name="ttd_img" value="<?=$spj_pelaksana->ttd_pelaksana?>" id="ttd_img">
								<input type="hidden" class="form-control" id="internal_id" name="internal_id" value="<?=$internal_id?>">
								<input type="hidden" class="form-control" id="spj_panjer_id" name="spj_panjer_id" value="<?=$spj_panjer_id?>">
								<input type="hidden" class="form-control" id="spj_panjer_pelaksana_id" name="spj_panjer_pelaksana_id" value="<?=$spj_panjer_pelaksana_id?>">
								<?php
								if ($spj_pelaksana->ttd_pelaksana != null)
								{
									?>
									<div class="col-xs-12 col-md-6 col-lg-6 pl-1">
										<button type="button" class="btn btn-danger" data-dismiss="modal" style="width: 100%;">Cancel</button>
									</div>
									<div class="col-xs-12 col-md-6 col-lg-6 pr-2">
										<button type="button" id="save" class="btn btn-success save" data-action="save" name="save" value="save" style="width: 100%;">Bubuhi Tanda Tangan</button>
									</div>
									<?php
								}
								else
								{
									?>
									<div class="col-xs-12 col-md-3 col-lg-3 pl-1">
										<button type="button" class="btn btn-default clear" data-action="clear" style="width: 100%;">Clear</button>
									</div>
									<div class="col-xs-12 col-md-3 col-lg-3 pl-1">
										<button type="button" class="btn btn-default" data-action="undo" style="width: 100%;">Undo</button>
									</div>
									<div class="col-xs-12 col-md-3 col-lg-3 pl-1">
										<button type="button" class="btn btn-danger" data-dismiss="modal" style="width: 100%;">Cancel</button>
									</div>
									<div class="col-xs-12 col-md-3 col-lg-3 pr-2">
										<button type="button" id="save" class="btn btn-success save" data-action="save" name="save" value="save" style="width: 100%;">Save</button>
									</div>
									<?php
								}
								?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</form>
<?php
if ($spj_pelaksana->ttd_pelaksana == null)
{
	?>
	<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/signature-pad/js/signature_pad.js"></script>
	<?php
}
?>
<script type="text/javascript">
	$(document).ready(function () {
		$("#form_modal").modal({
			show:true,
			backdrop:'static'
		});

		$('#form_modal').on('shown.bs.modal',function(event){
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

			<?php
			if ($spj_pelaksana->ttd_pelaksana == null)
			{
				?>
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
				<?php
				if ($spj_pelaksana->ttd_pelaksana != null)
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
							url: "<?php echo site_url('/espj/transaksi/save_signature_pelaksana_panjer') ?>",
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
									$("#form_modal").modal('hide');
									setTimeout(function(){
                                        location.reload();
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
								url: "<?php echo site_url('/espj/transaksi/save_signature_pelaksana_panjer') ?>",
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
										$("#form_modal").modal('hide');
										setTimeout(function(){
                                            location.reload();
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
			});
		});
    });
</script>

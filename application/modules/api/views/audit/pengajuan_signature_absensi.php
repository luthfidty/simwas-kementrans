<style type="text/css">
	canvas {
		border: 2px dashed red;
	}
	.no-browser-support {
		font-size: 18px;
		display: none;
	}

	.map-overlay {
		max-width: 600px;
		height: 500px;
		margin: 0 auto;
		background-color: #e6e6e6;
		position: relative;
		border-radius: 2px;
	}

	.map_absensi {
		max-width: 550px;
		height: 500px;
		margin: 0 auto;
	}
</style>
<form id="form-signature">
	<div id="signature-pad" class="signature-pad">
		<div class="modal fade" id="form_modal">
			<div class="modal-dialog modal-lg">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
					</div>
					<div class="modal-body px-3 pb-3 pt-2">
						<div class="row">
							<div class="col-sm-12 mb-2 py-1 ffRoboto" style="text-align: -webkit-center;background: aliceblue;">
								<span class="fs16 fw800"><?=strtoupper($header->judul)?></span>
							</div>
							<div class="col-sm-6">
								<p class="no-browser-support">Sorry, the Geolocation API isn't supported in Your browser.</p>
								<div class="map-overlay">
									<div class="map_error" style="display: none;text-align: -webkit-center;padding-top: 130px;">
										<span class="fs18 fw400 fcgrey ffRoboto" style="font-size: 30px;"><i class="fa fa-exclamation-circle"></i></span> 
										<br>
										<span class="fs14 fw400 fcgrey ffRoboto">Lokasi tidak terdeteksi :(</span> 
										<br>
										<span class="fs14 fw400 fcgrey ffRoboto">silahkan refresh halaman dan nyalakan lokasi anda</span>
									</div>
									<div class="map_absensi"></div>
								</div>
							</div>
							<div class="col-sm-6 ffRoboto">
								<div class="row">
									<div class="col-sm-12">
										<div class="form-group mb-2">
											<label class="fs14">Nama</label>
											<input type="text" name="nama" id="nama" value="<?=$pelaksana_result->eksternal_nama?>" placeholder="Masukan nama anda" class="form-control form-control-sm" autocomplete="off" <?php if ($internal_auditor_id != '0') { echo 'readonly'; } ?>/>
										</div>
									</div>
									<div class="col-sm-12">
										<div class="form-group mb-2">
											<label class="fs14">Jabatan</label>
											<input type="text" name="jabatan" id="jabatan" value="<?=$pelaksana_result->eksternal_jabatan?>" placeholder="Masukan jabatan anda" class="form-control form-control-sm" autocomplete="off" <?php if ($internal_auditor_id != '0') { echo 'readonly'; } ?>/>
										</div>
									</div>
									<div class="col-sm-12">
										<div class="form-group mb-2">
											<label class="fs14">Satker / Instansi</label>
											<input type="text" name="satker_instansi" id="satker_instansi" value="<?=$pelaksana_result->eksternal_instansi?>" placeholder="Masukan Satuan Kerja / Instansi" class="form-control form-control-sm" autocomplete="off" <?php if ($internal_auditor_id != '0') { echo 'readonly'; } ?>/>
										</div>
									</div>
									<div class="col-sm-12">
										<div class="form-group mb-2">
											<label class="fs14">Lokasi</label>
											<textarea name="lokasi" id="lokasi" class="form-control form-control-sm" placeholder="Lokasi anda tidak terdeteksi" readonly/></textarea>
										</div>
									</div>
									<div class="col-sm-12">
										<label class="fs14"><?php if ($users->signature != null) { echo "Tanda Tangan"; } else { echo "Tanda Tangan Disini"; }?></label>
									</div>
									<div class="col-sm-12">
										<?php
										if ($users->signature != null) 
										{
											?>
											<img src="<?=$users->signature?>" style="width: 60%;border: 2px dashed red;">
											<?php
										}
										else 
										{
											?>
											<div class="signature-pad--body">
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
								</div>
							</div>
						</div>
					</div>
					<div class="modal-footer p-2 justify-content-between">
						<div class="col-lg-12">
							<div class="row">
								<input type="hidden" class="form-control" id="latitude" name="latitude" value="">
								<input type="hidden" class="form-control" id="longitude" name="longitude" value="">
								<input type="hidden" name="ttd_img" value="<?=$users->signature?>" id="ttd_img">
								<input type="hidden" class="form-control" id="internal_id" name="internal_id" value="<?=$internal_id?>">
								<input type="hidden" class="form-control" id="internal_auditor_id" name="internal_auditor_id" value="<?=$internal_auditor_id?>">
								<input type="hidden" class="form-control" id="tanggal" name="tanggal" value="<?=$tanggal?>">
								<?php
								if ($users->signature != null) 
								{
									?>
									<div class="col-xs-6 col-md-6 col-lg-6">
										<button type="button" class="btn btn-danger" data-dismiss="modal" style="width: 100%;">Cancel</button>
									</div>
									<div class="col-xs-6 col-md-6 col-lg-6">
										<button type="button" id="save" class="btn btn-success save" data-action="save" name="save" value="save" style="width: 100%;">Bubuhi Tanda Tangan</button>
									</div>
									<?php
								}
								else
								{
									?>
									<div class="col-xs-6 col-md-3 col-lg-3">
										<button type="button" class="btn btn-default clear" data-action="clear" style="width: 100%;">Clear</button>
									</div>
									<div class="col-xs-6 col-md-3 col-lg-3">
										<button type="button" class="btn btn-default" data-action="undo" style="width: 100%;">Undo</button>
									</div>
									<div class="col-xs-6 col-md-3 col-lg-3">
										<button type="button" class="btn btn-danger" data-dismiss="modal" style="width: 100%;">Cancel</button>
									</div>
									<div class="col-xs-6 col-md-3 col-lg-3">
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
if ($users->signature == null) 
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

			document.getElementById("nama").focus();

			var wrapper           = document.getElementById("signature-pad");
			var clearButton       = wrapper.querySelector("[data-action=clear]");
			var undoButton        = wrapper.querySelector("[data-action=undo]");
			var save              = wrapper.querySelector("[data-action=save]");
			var canvas            = wrapper.querySelector("canvas");

			<?php
			if ($users->signature == null) 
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
				if ($users->signature != null) 
				{
					?>
					var confirmAbsensi = confirm("Apakah anda yakin data sudah benar?");
					if (confirmAbsensi) 
					{
						var form = $('#form-signature')[0];
						var data = new FormData(form);
						$.ajax({
							type: "POST",
							dataType: 'json',
							enctype: 'multipart/form-data',
							url: "<?php echo site_url('/espj/transaksi/save_signature_absensi') ?>",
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
									openAbsensi('<?=$tanggal?>');
								}
							}
						});
					}
					<?php
				}
				else
				{
					?>
					var nama            = $("#nama").val();
					var jabatan         = $("#jabatan").val();
					var satker_instansi = $("#satker_instansi").val();
					if (nama == '') 
					{
						alert("Silahkan isi nama terlebih dahulu.");
						$("#nama").focus();
					}
					else if (jabatan == '') 
					{
						alert("Silahkan isi jabatan anda.");
						$("#jabatan").focus();
					}
					else if (satker_instansi == '') 
					{
						alert("Silahkan isi Satker / Instansi.");
						$("#satker_instansi").focus();
					}
					else
					{
						if (signaturePad.isEmpty()) 
						{
							alert("Silahkan isi tanda tangan.");
						} 
						else 
						{
							var confirmAbsensi = confirm("Apakah anda yakin data sudah benar?");
							if (confirmAbsensi) 
							{
								var dataURL = signaturePad.toDataURL();
								$("#ttd_img").val(dataURL);
								var form = $('#form-signature')[0];
								var data = new FormData(form);
								$.ajax({
									type: "POST",
									dataType: 'json',
									enctype: 'multipart/form-data',
									url: "<?php echo site_url('/espj/transaksi/save_signature_absensi') ?>",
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
											openAbsensi('<?=$tanggal?>');
										}
									}
								});
							}
						}
					}
					<?php
				}
				?>
			});

			getMyLocation();
		});
});

function getMyLocation() 
{
	if (!navigator.geolocation) {
		$('.no-browser-support').show();
	} else {
		navigator.geolocation.getCurrentPosition(function(position) {

			var lat = position.coords.latitude;
			var lng = position.coords.longitude;

			$('#latitude').val(lat);
			$('#longitude').val(lng);

			if (lat != '') 
			{
				$(".map_error").hide();
				$("#save").prop('disabled', false);
			}

			var map = new GMaps({
				el: '.map_absensi',
				lat: lat,
				lng: lng
			});

			map.addMarker({
				lat: lat,
				lng: lng
			});

			getReverseGeocodingData(lat, lng);
		});
	}

	var latitude = $("#latitude").val();
	if (latitude == '') 
	{
		$(".map_error").show();
		$("#save").prop('disabled', true);
	}
}

function getReverseGeocodingData(lat, lng) {
	var latlng = new google.maps.LatLng(lat, lng);
	var geocoder = new google.maps.Geocoder();
	geocoder.geocode({ 'latLng': latlng },  (results, status) =>{
		if (status !== google.maps.GeocoderStatus.OK) {
			alert(status);
		}
		if (status == google.maps.GeocoderStatus.OK) {
			var address = (results[0].formatted_address);
			if (address != '') 
			{
				$('#lokasi').val(address);
			}
		}
	});
}
</script>
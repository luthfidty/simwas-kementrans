<style type="text/css">
	html {
		background: #2f2e35;
	}
	.fcorange {
		color: #f96d01;
	}
	.bgorange {
		background: #f96d01;
	}
	.fcprimary {
		color: #0194f3;
	}
	.bgprimary {
		background: #0194f3;
	}
	.fcdarkblue {
		color: darkblue;
	}
	.box-border {
		font-family: 'Arial';
		position: initial !important;
		border: none;
		box-shadow: rgb(3 18 26 / 20%) 0px 1px 2px;
		margin-bottom: 15px;
		border-radius: 0px !important;
	}
	.content-list::-webkit-scrollbar {
		display: none;
	}
	.width-available {
		width: -webkit-fill-available;
	}
	.card-header-title {
		position: absolute;
		bottom: 8px;
	}
	.img-circle-sm {
		width: 30px;height: 30px;border-radius: 10px;
	}
	.tvalign {
		vertical-align: middle !important;
	}
	#map {
		width: 100%;
		height: 200px;
	}
	.gmnoprint {
		display: none;
	}
	.lha {
		font-family: Arial, Helvetica, sans-serif;
		width: 21cm;
		min-height: 29.7cm;
		padding: 1cm;
		margin: 0px 0px 10px 0px;
		border: 1px #dadada solid;
		background: white;
		font-size: 12pt;
		line-height: 24px;
		color: #000;
		text-align: justify;
		box-shadow: 0 0 20px rgb(0 0 0 / 20%);
	}
	
	.table tr {
		cursor: pointer;
	}

	.hiddenRow {
		padding: 0 0px !important;
		background-color: white;
		font-size: 14px;
		border: none !important;
	}
	.dnone {
		display: none;
	}
	.nav-tabs .nav-item.show .nav-link, .nav-tabs .nav-link.active {
		color: #fd7e14;
		font-weight: 800;
		border-top: 2px solid;
	}
	.card-primary.card-outline-tabs>.card-header a.active {
		color: #212529;
		border-top: 3px solid #212529;
		font-weight: 800;
	}

	.alert-success {
		-webkit-animation: success 1000ms infinite;
		-moz-animation: success 1000ms infinite;
		-o-animation: success 1000ms infinite;
		animation: success 1000ms infinite;
	}

	@-webkit-keyframes success {
		0% { background-color: #28a745; -webkit-box-shadow: 0 0 3px #28a745; }
		50% { background-color: #178831; -webkit-box-shadow: 0 0 20px #178831; }
		100% { background-color: #28a745; -webkit-box-shadow: 0 0 3px #28a745; }
	}

	@-moz-keyframes success {
		0% { background-color: #28a745; -moz-box-shadow: 0 0 3px #28a745; }
		50% { background-color: #178831; -moz-box-shadow: 0 0 20px #178831; }
		100% { background-color: #28a745; -moz-box-shadow: 0 0 3px #28a745; }
	}

	@-o-keyframes success {
		0% { background-color: #28a745; box-shadow: 0 0 3px #28a745; }
		50% { background-color: #178831; box-shadow: 0 0 20px #178831; }
		100% { background-color: #28a745; box-shadow: 0 0 3px #28a745; }
	}

	@keyframes success {
		0% { background-color: #28a745; box-shadow: 0 0 3px #28a745; }
		50% { background-color: #178831; box-shadow: 0 0 20px #178831; }
		100% { background-color: #28a745; box-shadow: 0 0 3px #28a745; }
	}
	tr[aria-expanded="true"]{
		background-color: #42DCA3;
		color: white;
		font-weight: 800;
	}
	p {
		margin-top: 0;
		margin-bottom: 0;
	}
	dl, ol, ul {
		padding-left: 1rem;
		margin-top: 0;
		margin-bottom: 0.5rem;
	}
	.square-indicator {
		width: 10px;
		height: 10px;
		display: inline-block;
	}
</style>
<?php
function tanggal_indo($tanggal, $cetak_hari = false){
	$hari = array ( 1 =>    'Senin',
		'Selasa',
		'Rabu',
		'Kamis',
		'Jumat',
		'Sabtu',
		'Minggu'
	);

	$bulan = array (1 =>   'Januari',
		'Februari',
		'Maret',
		'April',
		'Mei',
		'Juni',
		'Juli',
		'Agustus',
		'September',
		'Oktober',
		'November',
		'Desember'
	);
	$split    = explode('-', $tanggal);
	$tgl_indo = $split[2] . ' ' . $bulan[ (int)$split[1] ] . ' ' . $split[0];

	if ($cetak_hari) {
		$num = date('N', strtotime($tanggal));
		return $hari[$num] . ', ' . $tgl_indo;
	}
	return $tgl_indo;
}
?>
<div class="accordion" id="tanggal">
	<div class="card box-border mb-0">
		<div class="card-header" id="heading-tanggal" style="background: #2f2e35;padding: 13px;position: fixed;width: -webkit-fill-available;z-index: 1000;">
			<div class="row m-0">
				<div class="col-sm-10" style="align-self: center;">
					<button class="btn btn-link collapsed pd0 open-absensi fs14" id="<?=$detail->start_date?>" type="button" data-toggle="collapse" data-target="#collapse-tanggal" aria-expanded="true" aria-controls="collapse-tanggal" style="text-align: left;width: -webkit-fill-available;">
						<p class="m-0" style="color: white;">
							<img id="loading-tanggal" class="mb-1" src="<?php echo base_url(); ?>loading.gif" style="display: none;"> <b id="title">Daftar Hadir Hari <?=tanggal_indo(date('Y-m-d', strtotime($detail->start_date)), true);?></b>
						</p>
					</button>
				</div>
				<div class="col-sm-2" style="display: flex;">
					<button type="button" value="add" name="add" id="add" class="btn btn-default btn-sm mr-2" title="Tambah Peserta"><i class="fa fa-plus"></i></button>
					<input type="hidden" id="value_tanggal" value="<?=$detail->start_date?>">
					<select class="form-control form-control-sm" name="tanggal_kegiatan" id="tanggal_kegiatan">
						<?php
						for ($i=0; $i < COUNT($result_tanggal); $i++) 
						{
							?>
							<option value="<?=$result_tanggal[$i]?>"><?=tanggal_indo(date('Y-m-d', strtotime($result_tanggal[$i])), true);?></option>
							<?php 
						}
						?>
					</select>
				</div>
			</div>
		</div>

		<div id="collapse-tanggal" class="collapse show" aria-labelledby="heading-tanggal" data-parent="#tanggal">
			<div class="card-body" style="background: #525659;overflow: auto;padding-top: 85px;min-height: 800px;">
				<div id="content-absensi" style="text-align: -webkit-center;"></div>
			</div>
		</div>
	</div>
</div>
<div id="activator"></div>
<script src="https://maps.googleapis.com/maps/api/js?key=xxx&libraries=places"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gmaps.js/0.4.25/gmaps.min.js"></script>
<script type="text/javascript">
	$(document).ready(function () {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});
		
		$('body').on('click', '.open-absensi', function() {
			var tanggal = $(this).attr('id');
			openAbsensi(tanggal);
		});

		// TANDA TANGAN ABSENSI
		$('body').on('click', '.signature-absensi', function() {
			var internal_auditor_id = $(this).attr("id").split(":")[0];
			var tanggal_kegiatan    = $(this).attr("id").split(":")[1];
			$.ajax({
				url: '<?php echo site_url();?>api/audit/pengajuan_signature_absensi/<?=base64_encode($internal_id)?>/'+btoa(internal_auditor_id)+'/'+btoa(tanggal_kegiatan),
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

		$('body').on('click', '#add', function() {
			var internal_auditor_id = 0;
			var tanggal_kegiatan    = $('#value_tanggal').val();
			$.ajax({
				url: '<?php echo site_url();?>api/audit/pengajuan_signature_absensi/<?=base64_encode($internal_id)?>/'+btoa(internal_auditor_id)+'/'+btoa(tanggal_kegiatan),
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

		$('body').on('change', '#tanggal_kegiatan', function() {
			var selectedOptionText = $(this).children(':selected').text();
			$("#title").html("Daftar Hadir Hari "+selectedOptionText);
			openAbsensi(this.value);
		});

		openAbsensi('<?=$detail->start_date?>');
	});

	function openAbsensi(tanggal) 
	{
		$.ajax({
			url: '<?php echo site_url();?>espj/transaksi/daftar_absensi/<?=base64_encode($internal_id)?>/'+btoa(tanggal),
			dataType: 'html',
			beforeSend: function() {
				$('#loading-tanggal').show();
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
					$('#loading-tanggal').hide();
					$('#content-absensi').html(data);
					$('#value_tanggal').val(tanggal);
				}, 500);
			}
		});
	}
</script>
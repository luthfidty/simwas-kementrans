<style type="text/css">
	.ui-datepicker-calendar thead th {
		padding: 0.25rem 0;
		text-align: center;
		font-size: 0.75rem;
		font-weight: 400;
		color: #78909C;
	}
	.ui-state-disabled {
		color: #546e7a;
	}
	.ui-datepicker-calendar tbody td {
		width: 2.5rem;
		line-height: 2rem;
		text-align: center;
		padding: 0;
	}
	.ui-datepicker-calendar tbody td a {
		display: block;
		border-radius: 0.25rem;
		line-height: 2rem;
		transition: 0.3s all;
		color: #ffc107;
		font-weight: 700;
		font-size: 0.875rem;
		text-decoration: none;
	}
	.ui-datepicker-calendar tbody td a:hover {	
		background-color: #E0F2F1;
	}
	.ui-datepicker-calendar tbody td a.ui-state-active {
		background-color: #009688;
		color: white;
	}
	.ui-datepicker-header a.ui-corner-all {
		cursor: pointer;
		position: absolute;
		top: 0;
		width: 2rem;
		height: 2rem;
		margin: 0.5rem;
		border-radius: 0.25rem;
		transition: 0.3s all;
	}
	.ui-datepicker-header a.ui-corner-all:hover {
		background-color: #ECEFF1;
	}
	.ui-datepicker-header a.ui-datepicker-prev {	
		left: 0;	
		background: url("data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMyIgaGVpZ2h0PSIxMyIgdmlld0JveD0iMCAwIDEzIDEzIj48cGF0aCBmaWxsPSIjNDI0NzcwIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik03LjI4OCA2LjI5NkwzLjIwMiAyLjIxYS43MS43MSAwIDAgMSAuMDA3LS45OTljLjI4LS4yOC43MjUtLjI4Ljk5OS0uMDA3TDguODAzIDUuOGEuNjk1LjY5NSAwIDAgMSAuMjAyLjQ5Ni42OTUuNjk1IDAgMCAxLS4yMDIuNDk3bC00LjU5NSA0LjU5NWEuNzA0LjcwNCAwIDAgMS0xLS4wMDcuNzEuNzEgMCAwIDEtLjAwNi0uOTk5bDQuMDg2LTQuMDg2eiIvPjwvc3ZnPg==");
		background-repeat: no-repeat;
		background-size: 0.5rem;
		background-position: 50%;
		transform: rotate(180deg);
	}
	.ui-datepicker-header a.ui-datepicker-next {
		right: 0;
		background: url('data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIxMyIgaGVpZ2h0PSIxMyIgdmlld0JveD0iMCAwIDEzIDEzIj48cGF0aCBmaWxsPSIjNDI0NzcwIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiIGQ9Ik03LjI4OCA2LjI5NkwzLjIwMiAyLjIxYS43MS43MSAwIDAgMSAuMDA3LS45OTljLjI4LS4yOC43MjUtLjI4Ljk5OS0uMDA3TDguODAzIDUuOGEuNjk1LjY5NSAwIDAgMSAuMjAyLjQ5Ni42OTUuNjk1IDAgMCAxLS4yMDIuNDk3bC00LjU5NSA0LjU5NWEuNzA0LjcwNCAwIDAgMS0xLS4wMDcuNzEuNzEgMCAwIDEtLjAwNi0uOTk5bDQuMDg2LTQuMDg2eiIvPjwvc3ZnPg==');
		background-repeat: no-repeat;
		background-size: 10px;
		background-position: 50%;
	}
	.ui-datepicker-header a>span {
		display: none;
	}
	.ui-datepicker-title {
		text-align: center;
		line-height: 2rem;
		margin-bottom: 0.25rem;
		font-size: 0.875rem;
		font-weight: 500;
		padding-bottom: 0.25rem;
	}
	.ui-datepicker-week-col {
		color: #78909C;
		font-weight: 400;
		font-size: 0.75rem;
	}
	.ui-datepicker select.ui-datepicker-month, .ui-datepicker select.ui-datepicker-year {
		width: 39%;
	}
	#ui-datepicker-div {
		display: none;
		background-color: #fff;
		border: 1px solid #ccc;
		box-shadow: 0 0.125rem 0.5rem rgba(0,0,0,0.1);
		margin-top: 0.25rem;
		border-radius: 0.5rem;
		padding: 0.5rem;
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
	.table_risk {
		width: 100%;
		font-size: 8pt;
	}
	:-webkit-any(article,aside,nav,section) :-webkit-any(article,aside,nav,section) h1 {
		font-size: 1.17em;
		margin-block-start: 1em;
		margin-block-end: 1em;
	}
	.width_3_quarter {
		width: 95%;
		margin-right: 0;
	}
	.module {
		border: 1px solid #9BA0AF;
		width: 95%;
		margin: 3%;
		-webkit-border-radius: 5px;
		-moz-border-radius: 5px;
		border-radius: 5px;
		background: #ffffff;
	}
	.table_risk th {
		border: 1px #ccc solid;
		height: 34px;
		background: #F5F3BA;
	}
	th {
		display: table-cell;
		vertical-align: inherit;
		font-weight: bold;
		text-align: -internal-center;
	}
	dl, ol, ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}
	li {
		padding-left: 10px;
	}
	p {
		margin-top: 0;
		margin-bottom: 0rem !important;
	}
</style>
<?php
if($surat_tugas->status == 2 || $surat_tugas->status == 1)
{
	$spt_final = true;
}
else
{
	$spt_final = false;
}

if ($surat_tugas->tanggal == '') 
{
	$tanggal_spt = date('Y-m-d');
	$tanggal_ro  = date('Y-m-d');
}
else
{
	$tanggal_spt = $surat_tugas->tanggal;
	$tanggal_ro  = $surat_tugas->tanggal_ro;
}

$no_lampiran = 0;
?>
<div class="col-lg-12" style="text-align: -webkit-center;">
	<table align="center" width="100%" class="lha">
		<tr>
			<td style="display: initial;">
				<br>
				<br>
				<br>
				<table align="center" width="90%">
					<tr>
						<td colspan="7" align="center"><strong style="font-size: 12pt;">DAFTAR HADIR</strong></td>
					</tr>
					<tr>
						<td colspan="7" align="center"><strong style="font-size: 12pt;">Koordinasi Pembahasan Pengembangan Analisis Anggaran Serta Perancangan Anggaran Melalui Pemanfaatan SAKTI</strong></td>
					</tr>
					<tr>
						<td colspan="7" align="center">&nbsp;</td>
					</tr>
					<tr>
						<td width="5%">&nbsp;</td>
						<td valign="top" width="25%">HARI / TANGGAL</td>
						<td align="center" valign="top" width="1%">:</td>
						<td colspan="4">Kamis, 21 Januari 2021</td>
						<td width="5%">&nbsp;</td>
					</tr>
					<tr>
						<td width="5%">&nbsp;</td>
						<td valign="top" width="25%">WAKTU</td>
						<td align="center" valign="top" width="1%">:</td>
						<td colspan="4">09:00 - Selesai</td>
						<td width="5%">&nbsp;</td>
					</tr>
					<tr>
						<td width="5%">&nbsp;</td>
						<td valign="top" width="25%">TEMPAT</td>
						<td align="center" valign="top" width="1%">:</td>
						<td colspan="4">Avenzel Hotel and Convention Jl. Raya Krangan, RT 002/RW 016 Pondok Gede, Kec Jatisampurna Kota Bekasi, Jawa Barat</td>
						<td width="5%">&nbsp;</td>
					</tr>
				</table>
				<br>
				<?php
				if($auditor_result)
				{
					?>
					<table style="margin: 0px 20px 0px 60px;width: 85%;" border="1" cellspacing="0" cellpadding="0">
						<tbody>
							<tr style="line-height: 4;font-weight: 600;font-size: 12pt;background: #cacaca;">
								<td align="center" style="padding: 2px;">NO</td>
								<td align="center" style="padding: 2px;">NAMA</td>
								<td align="center" style="padding: 2px;">JABATAN</td>
								<td align="center" style="padding: 2px;">TANDA TANGAN</td>
							</tr>
							<?php
							$no=0;
							foreach ($auditor_result as $row_auditor) 
							{
								$no++;
								?>
								<tr>
									<td style="padding: 2px;" align="center"><?=$no?></td>
									<?php
									if ($row_auditor->kategori == 'EKSTERNAL') 
									{
										?>
										<td style="padding: 2px;" width="33%"><?=$row_auditor->eksternal_nama?></td>
										<td style="padding: 2px;" align="center" width="33%">
											<?=$row_auditor->eksternal_jabatan?> (<?=$row_auditor->eksternal_instansi?>)
										</td>
										<?php
									}
									else
									{
										?>
										<td style="padding: 2px;" width="33%"><?=$row_auditor->auditor_name?></td>
										<td style="padding: 2px;" align="center" width="33%"><?=$row_auditor->jabatan?></td>
										<?php
									}
									?>
									<td style="padding: 2px;" align="center" width="33%">
										<a href="#" id="sign-in-<?=$row_auditor->id?>">>> Sign In <<</a>
									</td>
								</tr>
								<script type="text/javascript">
									$(document).ready(function () {
										$('#sign-in-<?=$row_auditor->id?>').bind('click', function(e) {
											e.preventDefault();
											window.location.replace("<?php echo site_url();?>api/api/surat_tugas_absensi_modal/<?=base64_encode($internal_id)?>/<?=base64_encode($row_auditor->id)?>");
										});	
									});
								</script>
								<?php
							}
							?>
						</tbody>
					</table>
					<?php
				}
				?>
			</td>
		</tr>
	</table>
</div>
<div id="activator"></div>
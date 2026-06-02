<style type="text/css">
	.papper {
		font-family: 'Arial' !important;
		color: #364755e6;
		width: 21cm;
		padding: 1.5cm !important;
		margin: 0px 0px 10px 0px;
		border: 1px #dadada solid;
		background: white;
		font-size: 12pt;
		line-height: 24px;
		text-align: justify;
		box-shadow: 0 0 20px rgb(0 0 0 / 5%);
	}
	:-webkit-any(article,aside,nav,section) :-webkit-any(article,aside,nav,section) h1 {
		font-size: 1.17em;
		margin-block-start: 1em;
		margin-block-end: 1em;
	}
</style>
<div class="col-lg-12" style="text-align: -webkit-center;padding: 20px;overflow: auto;">
	<div class="papper">
		<center>
			<h3>
				<strong>
					<?php
					if ($status == 'success') 
					{
						?>
						<i class="fa fa-check-circle fcgreen"></i> Survey berhasil disimpan, terimakasih atas partisipasinya.
						<?php
					}
					else if ($status == 'error')
					{
						?>
						<i class="fa fa-times-circle fcred"></i> Survey gagal disimpan, silahkan dicoba kembali.
						<?php
					}
					else
					{
						?>
						<i class="fa fa-times-circle fcred"></i> Halaman survey tidak tersedia.
						<?php
					}
					?>
				</strong>
			</h3>
		</center>
	</div>

	<!-- <div class="fs14" style="width: 21cm;">
		<a class="btn btn-default btn-block" href="#" onclick="close_window();return false;">Tutup Halaman</a>
	</div> -->
</div>
<script type="text/javascript">
	function close_window() {
		window.close();
	}
</script>
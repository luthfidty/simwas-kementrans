<style type="text/css">
	.tvalign
	{
		vertical-align: middle !important;
	}
</style>
<?php
function statusPengembalianAset($tanggal_kembali) {
    $today = new DateTime(); // Tanggal hari ini
    $tanggalKembali = new DateTime($tanggal_kembali);

    // Hitung interval
    $interval = $tanggalKembali->diff($today);

    // Jika tanggal_kembali sama dengan hari ini
    if ($tanggalKembali->format('Y-m-d') == $today->format('Y-m-d')) {
        return '<span class="fw800 text-orange">Segera Kembalikan</span>';
    }

    // Jika tanggal_kembali sudah melewati hari ini
    if ($tanggalKembali < $today) {
        return '<span class="fw800 text-danger ffSystemUi">Melebihi Batas Waktu</span>';
    }

    // Jika tanggal_kembali lebih besar dari hari ini, tambahkan 1 hari pada hitungan
    if ($interval->y > 0) {
        return "{$interval->y} tahun, {$interval->m} bulan, " . ($interval->d + 1) . " hari lagi";
    } elseif ($interval->m > 0) {
        return "{$interval->m} bulan, " . ($interval->d + 1) . " hari lagi";
    } else {
        return ($interval->d + 1) . " hari lagi";
    }
}
?>
<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-filter"'); ?>
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-filter"></i> Filter</h3>
					</div>
					<div class="card-body fs14">
						<div class="row">
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tanggal Awal</label>
									<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
										<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control form-control-sm datetimepicker-input tanggal_awal" data-target="#tanggal_awal"/>
										<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tanggal Akhir</label>
									<div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
										<input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control form-control-sm datetimepicker-input tanggal_akhir" data-target="#tanggal_akhir"/>
										<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Satuan Kerja</label>
									<?=form_dropdown('pelaksana_id',$list_pelaksana,set_value('pelaksana_id',isset($default['pelaksana_id']) ? $default['pelaksana_id'] : $pelaksana_id),'', "id='pelaksana_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
                            <div class="col-sm-2">
								<div class="form-group">
									<label>Nama Pegawai</label>
									<?=form_dropdown('pegawai_id',$list_pegawai,set_value('pegawai_id',isset($default['pegawai_id']) ? $default['pegawai_id'] : $pegawai_id),'', "id='pegawai_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
                            <div class="col-sm-2">
								<div class="form-group">
									<label>Status Peminjaman</label>
									<?=form_dropdown('status_pengajuan',$list_status,set_value('status_pengajuan',isset($default['status_pengajuan']) ? $default['status_pengajuan'] : $status_pengajuan),'', "id='status_pengajuan' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Waktu Pengembalian</label>
									<?=form_dropdown('waktu_pengembalian',$list_waktu_pengembalian,set_value('waktu_pengembalian',isset($default['waktu_pengembalian']) ? $default['waktu_pengembalian'] : $waktu_pengembalian),'', "id='waktu_pengembalian' class='form-control form-control-sm select2 waktu_pengembalian' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<!-- <label>&nbsp;</label> -->
								<button type="submit" class="btn btn-default btn-sm" name="cari" value="cari" style="width:100%;">Search</button>
							</div>
						</div>
					</div>
				</div>
				<?php echo form_close()?>
			</div>
			<div class="col-sm-12">
				<div class="card">
					<div class="card-body" style="overflow: auto;">
						<center>
							<h5 class="fw800 fcwhite p-2" style="background: #323d90;font-family: 'Arial';"><?=$toolbar_title?> Per Tanggal <?=tanggal($tanggal_awal)?> s.d <?=tanggal($tanggal_akhir)?> <?php if ($result) { ?> 
								<!-- <button type="button" id="export-excel" class="btn btn-xs btn-default float-right"><i class="fa fa-file-excel-o"></i> Export Excel</button> <?php } ?> -->
								<button type="button" id="download-pdf" class="btn btn-xs btn-default float-right"><i class="fa fa-file-pdf-o"></i> Download Arsip Surat</button>
							</h5>
						</center>
						<table id="datatable" class="table table-bordered table-sm fs14">
							<thead class="fw800">
								<tr>
									<td align="center" class="tvalign" width="1%">No</td>
									<td align="center" class="tvalign">Nama</td>
									<td align="center" class="tvalign">NIP</td>
									<td align="center" class="tvalign">Jabatan</td>
									<td align="center" class="tvalign">Metode Peminjaman</td>
									<td align="center" class="tvalign">Nomor Surat</td>
									<td align="center" class="tvalign">Kode Barang</td>
									<td align="center" class="tvalign">NUP</td>
									<td align="center" class="tvalign">Nama Unit</td>
									<td align="center" class="tvalign">Merek</td>
									<td align="center" class="tvalign">Tanggal Peminjaman</td>
									<td align="center" class="tvalign">Tanggal Pengembalian</td>
									<td align="center" class="tvalign">Status Peminjaman</td>
									<td align="center" class="tvalign">Status Pengembalian</td>
								</tr>
							</thead>
							<tbody>
								<?php
                                $no = 1;
                                foreach ($result as $row) {
		                            if ($row->metode == 1) {
                                        $metode = 'Pemakaian';
                                    } else {
                                        $metode = 'Peminjaman';
                                    }

                                    $status = Modules::run('ebmn/ebmn/get_status_nolabel', $row->pengajuan_status);
                                    $aset   = Modules::run('ebmn/ebmn/get_aset', $row->aset_kategori, $row->aset_id);

                                    if ($row->pengembalian_id == null) {
                                        if ($row->pengajuan_status == '7') {
                                            $status_pengembalian = statusPengembalianAset($row->tanggal_pengembalian);
                                        } else {
                                            $status_pengembalian = '-';
                                        }
                                    } else {
                                        $status_pengembalian = 'Sudah Dikembalikan';
                                    }
                                    ?>
                                    <tr>
                                        <td align="center"><?=$no++?>.</td>
                                        <td><?=$row->pegawai_nama?></td>
                                        <td><?=$row->pegawai_nip?></td>
                                        <td><?=$row->pegawai_jabatan?></td>
                                        <td align="center"><?=$metode?></td>
                                        <td align="center"><?php if ($row->nomor == '') { echo '-'; } else { echo '<a class="ffSystemUi fw600 text-success" target="_blank" href="'.site_url().'ebmn/ebmn/surat_pengajuan_pdf/'.base64_encode($row->kode_pengajuan).'/'.base64_encode($row->pengajuan_status).'/'.base64_encode($row->nomor).'">'.$row->nomor.'</a>'; } ?></td>
                                        <td><?=$aset->kode_barang?></td>
                                        <td><?=$aset->nup?></td>
                                        <td><?=$aset->nama_barang?></td>
                                        <td><?=$aset->merk?></td>
                                        <td><?=tanggal2($row->tanggal_peminjaman)?></td>
                                        <td><?=tanggal2($row->tanggal_pengembalian)?></td>
                                        <td align="center"><?=$status?></td>
                                        <td align="center"><?=$status_pengembalian?></td>
                                    </tr>
                                    <?php
                                }
                                ?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		$("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"paging": false,
			"buttons": [
				'colvis',
				'copyHtml5',
				],
		});

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('.select2').select2();

		$('#export-excel').on('click', function() {
			var tanggal_awal       = $(".tanggal_awal").val();
			var tanggal_akhir      = $(".tanggal_akhir").val();
			var pelaksana_id       = $("#pelaksana_id").val();
			var pegawai_id         = $("#pegawai_id").val();
			var status_pengajuan   = $("#status_pengajuan").val();
			var waktu_pengembalian = $("#waktu_pengembalian").val();
			window.open("<?php echo site_url();?>ebmn/laporan/peminjaman_excel/"+btoa(tanggal_awal)+"/"+btoa(tanggal_akhir)+"/"+btoa(pelaksana_id)+"/"+btoa(pegawai_id)+"/"+btoa(status_pengajuan)+"/"+btoa(waktu_pengembalian), "_blank");
		});

		$('#download-pdf').on('click', function() {
			var tanggal_awal       = $(".tanggal_awal").val();
			var tanggal_akhir      = $(".tanggal_akhir").val();
			var pelaksana_id       = $("#pelaksana_id").val();
			var pegawai_id         = $("#pegawai_id").val();
			var status_pengajuan   = $("#status_pengajuan").val();
			var waktu_pengembalian = $("#waktu_pengembalian").val();
			window.open("<?php echo site_url();?>ebmn/laporan/peminjaman_download_surat/"+btoa(tanggal_awal)+"/"+btoa(tanggal_akhir)+"/"+btoa(pelaksana_id)+"/"+btoa(pegawai_id)+"/"+btoa(status_pengajuan)+"/"+btoa(waktu_pengembalian), "_blank");
		});
	});
</script>

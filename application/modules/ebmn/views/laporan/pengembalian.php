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
									<label>Status Pengembalian</label>
									<?=form_dropdown('status_pengajuan',$list_status,set_value('status_pengajuan',isset($default['status_pengajuan']) ? $default['status_pengajuan'] : $status_pengajuan),'', "id='status_pengajuan' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Perpanjangan</label>
									<?=form_dropdown('perpanjangan',$list_perpanjangan,set_value('perpanjangan',isset($default['perpanjangan']) ? $default['perpanjangan'] : $perpanjangan),'', "id='perpanjangan' class='form-control form-control-sm select2 perpanjangan' style='width: 100%;'")?>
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
								<!-- <button type="button" id="download-pdf" class="btn btn-xs btn-default float-right"><i class="fa fa-file-pdf-o"></i> Download Arsip Surat</button> -->
							</h5>
						</center>
						<table id="datatable" class="table table-bordered table-sm fs14">
							<thead class="fw800">
								<tr>
									<td align="center" class="tvalign" width="1%">No</td>
									<td align="center" class="tvalign">Nama</td>
									<td align="center" class="tvalign">NIP</td>
									<td align="center" class="tvalign">Jabatan</td>
									<td align="center" class="tvalign">Nomor Surat</td>
                                    <td align="center" class="tvalign">Metode</td>
									<td align="center" class="tvalign">Kode Barang</td>
									<td align="center" class="tvalign">NUP</td>
									<td align="center" class="tvalign">Nama Unit</td>
									<td align="center" class="tvalign">Merek</td>
									<td align="center" class="tvalign">Periode Peminjaman</td>
									<td align="center" class="tvalign">Tanggal Pengembalian</td>
									<td align="center" class="tvalign">Selisih Hari</td>
									<td align="center" class="tvalign">Status Peminjaman</td>
								</tr>
							</thead>
							<tbody>
								<?php
                                $no = 1;
                                foreach ($result as $row) {
                                    $status = Modules::run('ebmn/ebmn/get_status_nolabel', $row->pengajuan_status_pengembalian);
                                    $aset   = Modules::run('ebmn/ebmn/get_aset', $row->aset_kategori, $row->aset_id);
                                    ?>
                                    <tr>
                                        <td align="center"><?=$no++?>.</td>
                                        <td><?=$row->pegawai_nama?></td>
                                        <td><?=$row->pegawai_nip?></td>
                                        <td><?=$row->pegawai_jabatan?></td>
                                        <td align="center">
                                            <?php 
                                            if ($row->nomor_pengembalian == '') { 
                                                echo '-'; 
                                            } else { 
                                                echo '<a class="ffSystemUi fw600 text-success" target="_blank" href="'.site_url().'ebmn/ebmn/surat_pengembalian_pdf/'.base64_encode($row->kode_pengembalian).'">'.$row->nomor_pengembalian.'</a>'; 
                                            } 
                                            ?>
                                            <br>
                                            <button type="button" id="<?= $row->kode_pengembalian ?>" class="btn btn-xs btn-default sync-nomor-pengembalian">Sesuaikan</button>
                                        </td>
                                        <td align="center"><?php if ($row->perpanjangan_pengembalian == '1') { echo 'Perpanjangan'; } else { echo 'Pengembalian'; } ?></td>
                                        <td><?=$aset->kode_barang?></td>
                                        <td><?=$aset->nup?></td>
                                        <td><?=$aset->nama_barang?></td>
                                        <td><?=$aset->merk?></td>
                                        <td>
                                            <?php
                                            if ($row->tanggal_peminjaman == $row->tanggal_pengembalian) {
                                                echo tanggal2($row->tanggal_peminjaman);
                                            } else {
                                                echo tanggal2($row->tanggal_peminjaman).' s.d '.tanggal2($row->tanggal_pengembalian);
                                            }
                                            ?>
                                        </td>
                                        <td><?=tanggal2($row->tanggal_kembali)?></td>
                                        <td align="center">
                                            <?php
                                            $expected = !empty($row->tanggal_pengembalian) ? new DateTime($row->tanggal_pengembalian) : null;
                                            $actual   = !empty($row->tanggal_kembali) ? new DateTime($row->tanggal_kembali) : null;

                                            if (!$expected || !$actual) {
                                                echo '-';
                                            } else {
                                                // Samakan format tanggal tanpa waktu untuk perbandingan harian
                                                $expDate = $expected->format('Y-m-d');
                                                $actDate = $actual->format('Y-m-d');

                                                if ($expDate === $actDate) {
                                                    echo '<span class="fw800 text-success">Tepat Waktu</span>';
                                                } else {
                                                    $diff = $actual->diff($expected);
                                                    $days = $diff->days;

                                                    if ($actual > $expected) {
                                                        // Pengembalian lebih lambat dari seharusnya
                                                        echo '<span class="fw800 text-danger">+ ' . $days . ' hari</span>';
                                                    } else {
                                                        // Pengembalian lebih awal
                                                        echo '<span class="fw800 text-primary">- ' . $days . ' hari</span>';
                                                    }
                                                }
                                            }
                                            ?>
                                        </td>
                                        <td align="center"><?=$status?></td>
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

        $('.sync-nomor-pengembalian').on('click', function() {
            var kode_pengembalian = $(this).attr('id');
            $.ajax({
				url: '<?php echo site_url(); ?>ebmn/laporan/pengembalian_nomor/'+btoa(kode_pengembalian),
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

		$('#export-excel').on('click', function() {
			var tanggal_awal       = $(".tanggal_awal").val();
			var tanggal_akhir      = $(".tanggal_akhir").val();
			var pelaksana_id       = $("#pelaksana_id").val();
			var pegawai_id         = $("#pegawai_id").val();
			var status_pengajuan   = $("#status_pengajuan").val();
			var perpanjangan       = $("#perpanjangan").val();
			window.open("<?php echo site_url();?>ebmn/laporan/pengembalian_excel/"+btoa(tanggal_awal)+"/"+btoa(tanggal_akhir)+"/"+btoa(pelaksana_id)+"/"+btoa(pegawai_id)+"/"+btoa(status_pengajuan)+"/"+btoa(perpanjangan), "_blank");
		});

		$('#download-pdf').on('click', function() {
			var tanggal_awal       = $(".tanggal_awal").val();
			var tanggal_akhir      = $(".tanggal_akhir").val();
			var pelaksana_id       = $("#pelaksana_id").val();
			var pegawai_id         = $("#pegawai_id").val();
			var status_pengajuan   = $("#status_pengajuan").val();
			var perpanjangan       = $("#perpanjangan").val();
			window.open("<?php echo site_url();?>ebmn/laporan/pengembalian_download_surat/"+btoa(tanggal_awal)+"/"+btoa(tanggal_akhir)+"/"+btoa(pelaksana_id)+"/"+btoa(pegawai_id)+"/"+btoa(status_pengajuan)+"/"+btoa(perpanjangan), "_blank");
		});
	});
</script>

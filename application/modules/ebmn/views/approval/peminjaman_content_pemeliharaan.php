<?php
if ($result) 
{
	?>
	<div class="row">
		<div class="col-sm-3">
			<button type="button" class="btn btn-sm btn-default btn-block text-left mb-2 fs14">
				<div class="form-group mb-0 clearfix ml-1">
					<div class="icheck-primary d-inline">
						<input type="checkbox" class="cb-sort3" id="cb3:all" value="1">
						<label class="ellipsis" for="cb3:all">
							Validasi Keseluruhan
						</label>
					</div>
				</div>
			</button>
		</div>
		<div class="col-sm-9">
			<div class="space-validation3 d-none">
				<div class="row">
					<div class="col-sm-6">
						<input type="text" class="form-control form-control-sm keterangan-tambahan3" placeholder="Masukan keterangan tambahan jika ada"/>
					</div>
					<div class="col-sm-3">
						<button type="button" class="btn btn-sm btn-danger btn-block mb-2 fs14 action-tolak3">Tolak & Kembalikan</button>
					</div>
					<div class="col-sm-3">
						<button type="button" class="btn btn-sm btn-success btn-block mb-2 fs14 action-setuju3">Setujui</button>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php
	foreach ($result as $row) 
	{
		if ($row->metode == 1) 
		{
			$metode = 'Rumah Tangga';
		}
		else
		{
			$metode = 'Mandiri';
		}

		if ($row->nomor_peminjaman == '') {
			$ref_peminjaman = '-';
		} else {
			$ref_peminjaman = '<b class="fcgreen detail-surat-peminjaman" id="'.$row->kode_pengajuan_peminjaman.'">'.$row->nomor_peminjaman.'</b>';
		}

		$status        = Modules::run('ebmn/ebmn/get_status_pemeliharaan', $row->pengajuan_status);
		$aset          = Modules::run('ebmn/ebmn/get_aset', $row->aset_kategori, $row->aset_id);
		$aset_image    = $this->bmn_model->get_aset_image_list($row->aset_kategori, $row->aset_id);
		?>
		<div class="card card-border-hover mb-2" style="overflow:auto;">
			<div class="card-body p-2">
				<div class="row">
					<div class="col-sm-12 mb-0">
						<table class="table table-sm m-0">
							<tr class="fw800">
								<td class="tvalign tborder" align="center" width="1%"></td>
								<td class="tvalign tborder">Nama</td>
								<td class="tvalign tborder">NIP</td>
								<td class="tvalign tborder">Jabatan</td>
								<td class="tvalign tborder">Referensi Peminjaman</td>
								<td class="tvalign tborder" align="center">Metode Perbaikan</td>
							</tr>
							<tr>
								<td align="center">
									<div class="form-group mb-0 clearfix mt-1">
										<div class="icheck-primary d-inline">
											<input type="checkbox" class="cb-sort3" name="validasi[]" id="cb3:<?=$row->kode_pengajuan?>" value="1">
											<label class="ellipsis" for="cb3:<?=$row->kode_pengajuan?>">
												
											</label>
										</div>
									</div>
								</td>
								<td class="tvalign" width="25%"><img src="<?=base_url().'assets/simwas-assets/dist/img/user_blank.png'?>" class="img-circle-sm" title="<?=$row->pegawai_nama?>"> <b class="ml-2 fcgreen"><?=$row->pegawai_nama?></b></td>
								<td class="tvalign"><?=$row->pegawai_nip?></td>
								<td class="tvalign"><?=$row->pegawai_jabatan?></td>
								<td class="tvalign" align="center"><?=$ref_peminjaman?></td>
								<td class="tvalign" align="center"><span class="badge badge-primary fs12"><?=$metode?></span></td>
							</tr>
						</table>
					</div>
					<div class="col-sm-12 accordian-body" id="tr-<?=$row->id?>" data-parent="#verifikasi-content">
						<table class="table table-sm table-bordered m-0">
							<tr class="fcprimary fw800" style="background: aliceblue;">
								<td class="tvalign" colspan="10" align="center">Daftar Unit Yang Diajukan Pemeliharaan</td>
							</tr>
							<tr>
								<th>Gambar</th>
								<th>Kode</th>
								<th>NUP</th>
								<th>Nama Unit</th>
								<th>Merek</th>
								<th><?php if ($row->aset_kategori == 3) { echo 'No Polisi'; } else { echo 'Tahun Perolehan'; } ?></th>
								<th>Tanggal Pengajuan</th>
								<th>Tanggal Rencana Penyerahan</th>
								<th>Perkiraan Biaya</th>
								<th>Status</th>
							</tr>
							<tr>
								<td width="1%" class="tvalign open-detail" id="<?=$row->aset_id?>:<?=$row->aset_kategori?>" title="Klik untuk melihat sekilas" align="center">
									<?php
									if ($aset_image) {
										?>
										<img class="pic-1" src="<?php echo base_url().'uploads/lampiran/ebmn/master/'.$aset_image[0]->file_pendukung?>">
										<?php
									} else {
										?>
										<img class="pic-1" src="<?=base_url().'uploads/icon/noimage placeholder.png'?>">
										<?php
									}
									?>
								</td>
								<td width="3%" class="tvalign"><?=$aset->kode_barang?></td>
								<td width="2%" class="tvalign"><?=$aset->nup?></td>
								<td width="20%" class="tvalign"><?=$aset->nama_barang?></td>
								<td width="25%" class="tvalign"><?=$aset->merk?></td>
								<td width="10%" class="tvalign" align="center"><?php if ($row->aset_kategori == 3) { echo $aset->no_polisi; } else { echo date('Y', strtotime($aset->tanggal_perolehan)); } ?></td>
								<td width="10%" class="tvalign" align="center"><?=tanggal($row->tanggal_pengajuan)?></td>
								<td width="10%" class="tvalign" align="center"><?php if ($row->tanggal_penyerahan == '') { echo '-'; } else { echo tanggal($row->tanggal_penyerahan); } ?></td>
								<td width="10%" class="tvalign" align="center"><?php if ($row->perkiraan_biaya == '') { echo '-'; } else { echo $row->perkiraan_biaya; } ?></td>
								<td width="10%" class="tvalign" align="center"><?=$status?></td>
							</tr>
						</table>
						<div class="form-group row mb-0">
							<div class="col-sm-6">
								<div class="my-2 p-2" style="border: 1px dashed blue;background: #f6f6f6;">
									<label>Keterangan : </label>
									<?php if ($row->keterangan == '') {echo "-"; } else { echo $row->keterangan; }?>
								</div>
							</div>
							<div class="col-sm-6">
								<a class="btn btn-secondary btn-sm float-right my-2 fw800 proses-approval-pemeliharaan" id="<?=$row->kode_pengajuan?>" style="border-color: #f96d01;background: #f96d01;color: white;">Proses Persetujuan</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php
	}
}
else
{
	?>
	<div class="card card-shadow-none mb-1">
		<div class="card-body p-0">
			<div class="row">
				<div class="col-sm-12">
					<h5 class="fs14 p-3 m-0 fcred no_availaible"><i class="fa fa-info-circle"></i> Data pengajuan tidak tersedia</h5>
				</div>
			</div>
		</div>
	</div>
	<?php
}
?>
<script>
	$(document).ready(function () {
		$('body').on('click', '.detail-surat-peminjaman', function() {
			var kode_pengajuan = $(this).attr("id");
			var url = '<?=site_url()?>ebmn/ebmn/surat_pengajuan_pdf/'+btoa(kode_pengajuan)+'/'+btoa('ALL');
			window.open(url, '_blank');
		});
	});
</script>
<script>
	function toggleValidationSpace3() {
        // Periksa apakah ada checkbox (selain "cb:all") yang dicentang
        if ($('.cb-sort3:not(#cb3\\:all):checked').length > 0) {
            $('.space-validation3').removeClass('d-none');
        } else {
            $('.space-validation3').addClass('d-none');
        }
    }

    function getSelectedPengajuan3() {
        let selected = [];
        $('.cb-sort3:not(#cb3\\:all):checked').each(function () {
            selected.push($(this).attr('id').split(':')[1]); // Ambil kode_pengajuan dari id checkbox
        });
        return selected;
    }

	function processApproval3(action) {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		let selected = getSelectedPengajuan3();
        if (selected.length === 0) {
            alert('Tidak ada pengajuan yang dipilih!');
            return;
        }

		if (action == 'setuju') {
			var pengajuan_status = 7;
			var message = 'Apakah Anda yakin akan menyetujui pengajuan tersebut?';
		} else {
			var pengajuan_status = 6;
			var message = 'Apakah Anda yakin akan mengembalikan pengajuan tersebut?';
		}

		var keterangan_tambahan = $('.keterangan-tambahan3').val();
        if (confirm(message)) {
            $.ajax({
				url: '<?php echo site_url(); ?>ebmn/approval/verifikasi_pesanan_proses_pemeliharaan_save',
                type: 'POST',
				dataType: 'json',
                data: {
                    kode_pengajuan: selected,
                    pengajuan_status: pengajuan_status,
                    keterangan_tambahan: keterangan_tambahan,
                },
                success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

                    if (dt.status == 'success') {
						loadContentPemeliharaan();
					}
                },
                error: function () {
                    alert('Terjadi kesalahan, silakan coba lagi.');
                }
            });
        }
	}
	
	$(document).ready(function () {
		// Ketika "cb:all" di-check
		$('#cb3\\:all').change(function () {
			// Cek apakah checkbox "cb:all" dicentang
			const isChecked = $(this).prop('checked');
			// Semua checkbox "cb-sort3" disamakan statusnya
			$('.cb-sort3').prop('checked', isChecked);
			toggleValidationSpace3();
		});

		// Ketika salah satu "cb:kode_pengajuan" diubah
		$('.cb-sort3').change(function () {
			// Jika ada checkbox yang belum dicentang, maka "cb:all" di-uncheck
			if ($('.cb-sort3:not(#cb3\\:all):checked').length !== $('.cb-sort3:not(#cb3\\:all)').length) {
				$('#cb3\\:all').prop('checked', false);
			} 
			// Jika semua checkbox selain "cb:all" dicentang, maka "cb:all" di-check
			else {
				$('#cb3\\:all').prop('checked', true);
			}
			toggleValidationSpace3();
		});

		// Event klik tombol Setujui
		$('.action-setuju3').click(function () {
			processApproval3('setuju');
		});

		// Event klik tombol Tolak
		$('.action-tolak3').click(function () {
			processApproval3('tolak');
		});
	});
</script>
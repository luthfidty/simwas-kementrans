<?php
if ($result) 
{
	?>
	<div class="row">
		<div class="col-sm-3">
			<button type="button" class="btn btn-sm btn-default btn-block text-left mb-2 fs14">
				<div class="form-group mb-0 clearfix ml-1">
					<div class="icheck-primary d-inline">
						<input type="checkbox" class="cb-sort2" id="cb2:all" value="1">
						<label class="ellipsis" for="cb2:all">
							Validasi Keseluruhan
						</label>
					</div>
				</div>
			</button>
		</div>
		<div class="col-sm-9">
			<div class="space-validation2 d-none">
				<div class="row">
					<div class="col-sm-3">
						<button type="button" class="btn btn-sm btn-danger btn-block mb-2 fs14 action-tolak2">Tolak</button>
					</div>
					<div class="col-sm-3">
						<button type="button" class="btn btn-sm btn-success btn-block mb-2 fs14 action-setuju2">Setujui</button>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php
	foreach ($result as $row) 
	{
		$this->db->select("a.*, b.internal_id, b.aset_kategori, b.aset_id, b.tanggal_peminjaman, b.tanggal_pengembalian, a.tanggal as tanggal_penyerahan, b.pegawai_nip, b.pegawai_nama, b.pegawai_jabatan", false);
		$this->db->from("z_bmn_pengembalian a");
		$this->db->join("z_bmn_peminjaman b","a.peminjaman_id = b.id AND b.deleted = 0");
		$this->db->where("a.deleted", 0);
		$this->db->where("a.pengajuan_status", 5);
		$this->db->where("a.kode", $row->kode);
		$this->db->order_by("a.tanggal","ASC");
		$this->db->order_by("a.kode","DESC");
		$result_rinci = $this->db->get()->result();

		$metode = 'Pengembalian';
		?>
		<div class="card card-border-hover mb-2" style="overflow:auto;">
			<div class="card-body p-2">
				<div class="row">
					<div class="col-sm-12 mb-0">
						<table class="table table-sm m-0">
							<tr class="fw800">
								<td class="tvalign tborder" align="center" width="1%"></td>
								<td class="tvalign tborder">Peminjam</td>
								<td class="tvalign tborder">NIP Peminjam</td>
								<td class="tvalign tborder">Jabatan Peminjam</td>
								<td class="tvalign tborder" align="center">Metode</td>
								<td class="tvalign tborder" align="center">Jumlah Unit</td>
							</tr>
							<tr>
								<td align="center">
									<div class="form-group mb-0 clearfix mt-1">
										<div class="icheck-primary d-inline">
											<input type="checkbox" class="cb-sort2" name="validasi[]" id="cb2:<?=$row->kode?>" value="1">
											<label class="ellipsis" for="cb2:<?=$row->kode?>">
												
											</label>
										</div>
									</div>
								</td>
								<td class="tvalign" width="25%"><img src="<?=base_url().'assets/simwas-assets/dist/img/user_blank.png'?>" class="img-circle-sm" title="<?=$row->pegawai_nama?>"> <b class="ml-2 fcgreen"><?=$row->pegawai_nama?></b></td>
								<td class="tvalign"><?=$row->pegawai_nip?></td>
								<td class="tvalign"><?=$row->pegawai_jabatan?></td>
								<td class="tvalign" align="center"><span class="badge badge-success fs12"><?=$metode?></span></td>
								<td class="tvalign" align="center"><?=COUNT($result_rinci)?> Unit</td>
							</tr>
						</table>
					</div>
					<div class="col-sm-12 accordian-body">
						<table class="table table-sm table-bordered m-0">
							<tr class="fcprimary fw800" style="background: aliceblue;">
								<td class="tvalign" colspan="11" align="center">Daftar Unit Yang Dipinjam / Dipakai</td>
							</tr>
							<tr>
								<th>Gambar</th>
								<th>Kode</th>
								<th>NUP</th>
								<th>Nama Unit</th>
								<th>Merek</th>
								<th><?php if ($result_rinci[0]->aset_kategori == 3) { echo 'No Polisi'; } else { echo 'Tahun Perolehan'; } ?></th>
								<th>Tanggal Peminjaman</th>
								<th>Tanggal Pengembalian</th>
								<th>Tanggal Penyerahan</th>
								<th>Status</th>
								<th>Ref Surat Tugas</th>
							</tr>
							<?php
							foreach ($result_rinci as $row_rinci) 
							{
								$status        = Modules::run('ebmn/ebmn/get_status', $row_rinci->pengajuan_status);
								$aset          = Modules::run('ebmn/ebmn/get_aset', $row_rinci->aset_kategori, $row_rinci->aset_id);
								$aset_image    = $this->bmn_model->get_aset_image_list($row_rinci->aset_kategori, $row_rinci->aset_id);
								$cek_penugasan = $this->bmn_model->get_penugasan($row_rinci->internal_id);
								?>
								<tr>
									<td width="1%" class="tvalign open-detail" id="<?=$row_rinci->aset_id?>:<?=$row_rinci->aset_kategori?>" title="Klik untuk melihat sekilas" align="center">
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
									<td width="10%" class="tvalign" align="center"><?php if ($row_rinci->aset_kategori == 3) { echo $aset->no_polisi; } else { echo date('Y', strtotime($aset->tanggal_perolehan)); } ?></td>
									<td width="10%" class="tvalign" align="center"><?=tanggal($row_rinci->tanggal_peminjaman)?></td>
									<td width="10%" class="tvalign" align="center"><?=tanggal($row_rinci->tanggal_pengembalian)?></td>
									<td width="10%" class="tvalign" align="center"><?=tanggal($row_rinci->tanggal_penyerahan)?></td>
									<td width="10%" class="tvalign" align="center"><?=$status?></td>
									<td width="5%" class="tvalign" align="center">
										<?php 
										if ($cek_penugasan) {
											?>
											<button type="button" class="btn btn-sm btn-default open-st" title="Buka Surat Tugas" id="<?=$cek_penugasan->id?>"><i class="fa fa-search"></i></button>
											<?php
										} else {
											echo '-';
										}
										?>	
									</td>
								</tr>
								<?php
							}
							?>
						</table>
						<div class="form-group row mb-0">
							<div class="col-sm-12">
								<a class="btn btn-secondary btn-sm float-right my-2 fw800 proses-approval-pengembalian" type="button" value="approval" name="approval" id="<?=$row->kode?>" style="border-color: #f96d01;background: #f96d01;color: white;">Proses Persetujuan</a>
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
	function toggleValidationSpace2() {
        // Periksa apakah ada checkbox (selain "cb:all") yang dicentang
        if ($('.cb-sort2:not(#cb2\\:all):checked').length > 0) {
            $('.space-validation2').removeClass('d-none');
        } else {
            $('.space-validation2').addClass('d-none');
        }
    }

    function getSelectedPengajuan2() {
        let selected = [];
        $('.cb-sort2:not(#cb2\\:all):checked').each(function () {
            selected.push($(this).attr('id').split(':')[1]); // Ambil kode_pengajuan dari id checkbox
        });
        return selected;
    }

	function processApproval2(action) {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		let selected = getSelectedPengajuan2();
        if (selected.length === 0) {
            alert('Tidak ada pengajuan yang dipilih!');
            return;
        }

		if (action == 'setuju') {
			var pengajuan_status = 7;
			var message = 'Apakah Anda yakin akan menyetujui pengajuan tersebut?';
		} else {
			var pengajuan_status = 8;
			var message = 'Apakah Anda yakin akan menolak pengajuan tersebut?';
		}

        if (confirm(message)) {
            $.ajax({
				url: '<?php echo site_url(); ?>ebmn/approval/peminjaman_pesanan_pengembalian_save',
                type: 'POST',
				dataType: 'json',
                data: {
                    kode_pengajuan: selected,
                    pengajuan_status: pengajuan_status,
                },
                success: function (dt) {
					Toast.fire({
						icon: dt.status,
						title: dt.msg
					});

                    if (dt.status == 'success') {
						loadContentPengembalian();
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
		$('#cb2\\:all').change(function () {
			// Cek apakah checkbox "cb:all" dicentang
			const isChecked = $(this).prop('checked');
			// Semua checkbox "cb-sort2" disamakan statusnya
			$('.cb-sort2').prop('checked', isChecked);
			toggleValidationSpace2();
		});

		// Ketika salah satu "cb:kode_pengajuan" diubah
		$('.cb-sort2').change(function () {
			// Jika ada checkbox yang belum dicentang, maka "cb:all" di-uncheck
			if ($('.cb-sort2:not(#cb2\\:all):checked').length !== $('.cb-sort2:not(#cb2\\:all)').length) {
				$('#cb2\\:all').prop('checked', false);
			} 
			// Jika semua checkbox selain "cb:all" dicentang, maka "cb:all" di-check
			else {
				$('#cb2\\:all').prop('checked', true);
			}
			toggleValidationSpace2();
		});

		// Event klik tombol Setujui
		$('.action-setuju2').click(function () {
			processApproval2('setuju');
		});

		// Event klik tombol Tolak
		$('.action-tolak2').click(function () {
			processApproval2('tolak');
		});
	});
</script>
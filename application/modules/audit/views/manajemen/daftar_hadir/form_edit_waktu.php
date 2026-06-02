<?php echo form_open_multipart($this->uri->uri_string(), 'class="form-horizontal" id="form-edit-waktu"'); ?>
<div class="modal fade" id="form-presensi-modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-clock-o"></i> <?=$toolbar_title?></h5>
			</div>
			<div class="modal-body ffRoboto fs14 p-3" style="max-height: 80vh; overflow-y: auto;">
				<div class="alert alert-info mb-3">
					<i class="fa fa-info-circle mr-2"></i>
					<strong>Pegawai:</strong> <?=$pegawai_nama?>
				</div>

				<div class="table-responsive">
					<table class="table table-sm table-bordered">
						<thead class="bg-light">
							<tr>
								<th>Tanggal</th>
								<th>Check In</th>
								<th>Check Out</th>
							</tr>
						</thead>
						<tbody>
							<?php
							if ($presensi_list && count($presensi_list) > 0) {
								foreach ($presensi_list as $presensi) {
									$jam_checkin = !empty($presensi->jam_checkin) && $presensi->jam_checkin != '00:00:00' ? date('H:i', strtotime($presensi->jam_checkin)) : '';
									$jam_checkout = !empty($presensi->jam_checkout) && $presensi->jam_checkout != '00:00:00' ? date('H:i', strtotime($presensi->jam_checkout)) : '';
									$data_id = $presensi->id ? $presensi->id : 'new-' . $presensi->tanggal;
									$has_checkin = !empty($jam_checkin);
									$has_checkout = !empty($jam_checkout);
									?>
									<tr>
										<td><?=tanggal2($presensi->tanggal)?></td>
										<td>
											<input type="time" class="form-control form-control-sm jam_checkin" value="<?=$jam_checkin?>" data-id="<?=$data_id?>" data-real-id="<?=$presensi->id?>" data-tanggal="<?=$presensi->tanggal?>" data-type="checkin" data-has-checkin="<?=($has_checkin ? '1' : '0')?>" data-has-checkout="<?=($has_checkout ? '1' : '0')?>">
										</td>
										<td>
											<input type="time" class="form-control form-control-sm jam_checkout" value="<?=$jam_checkout?>" data-id="<?=$data_id?>" data-real-id="<?=$presensi->id?>" data-tanggal="<?=$presensi->tanggal?>" data-type="checkout" data-has-checkin="<?=($has_checkin ? '1' : '0')?>" data-has-checkout="<?=($has_checkout ? '1' : '0')?>">
										</td>
									</tr>
									<?php
								}
							} else {
								?>
								<tr>
									<td colspan="3" class="text-center text-muted">Tidak ada data presensi</td>
								</tr>
								<?php
							}
							?>
						</tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary simpan-semua-waktu"><i class="fa fa-save mr-2"></i>Simpan Semua</button>
			</div>
		</div>
	</div>
</div>
<?php echo form_close(); ?>

<script type="text/javascript">
	$(document).ready(function(){
		// Disable input berdasarkan kondisi checkin/checkout
		function updateInputStates() {
			$('table tbody tr').each(function() {
				var row = $(this);
				var checkinInput = row.find('.jam_checkin');
				var checkoutInput = row.find('.jam_checkout');
				var hasCheckin = parseInt(checkinInput.data('has-checkin')) === 1;
				var hasCheckout = parseInt(checkinInput.data('has-checkout')) === 1;

				// Jika belum ada checkin sama sekali
				if (!hasCheckin && !hasCheckout) {
					checkinInput.prop('disabled', true).css('background-color', '#e9ecef').css('cursor', 'not-allowed');
					checkoutInput.prop('disabled', true).css('background-color', '#e9ecef').css('cursor', 'not-allowed');
				}
				// Jika hanya ada checkin
				else if (hasCheckin && !hasCheckout) {
					checkinInput.prop('disabled', false).css('background-color', '');
					checkoutInput.prop('disabled', true).css('background-color', '#e9ecef').css('cursor', 'not-allowed');
				}
				// Jika sudah ada keduanya
				else if (hasCheckin && hasCheckout) {
					checkinInput.prop('disabled', false).css('background-color', '');
					checkoutInput.prop('disabled', false).css('background-color', '');
				}
			});
		}

		// Init state saat modal dibuka
		updateInputStates();

		$('.simpan-semua-waktu').on('click', function(e) {
			var allData = [];
			var completedUpdates = 0;
			var invalidRows = [];

			$('table tbody tr').each(function() {
				var row = $(this);
				var jam_checkin = row.find('.jam_checkin').val();
				var jam_checkout = row.find('.jam_checkout').val();
				var id = row.find('.jam_checkin').data('real-id');
				var tanggal = row.find('.jam_checkin').data('tanggal');
				var tanggal_display = row.find('td:first').text();
				var hasCheckin = parseInt(row.find('.jam_checkin').data('has-checkin')) === 1;
				var hasCheckout = parseInt(row.find('.jam_checkin').data('has-checkout')) === 1;

				// Skip jika tidak ada data checkin sama sekali
				if (!hasCheckin && !hasCheckout) {
					return;
				}

				// Jika hanya checkin yang ada
				if (hasCheckin && !hasCheckout) {
					// Hanya bisa edit checkin
					if (!jam_checkin) {
						invalidRows.push(tanggal_display + ' (checkin kosong)');
						return;
					}
					allData.push({
						id: id,
						tanggal: tanggal,
						jam_checkin: jam_checkin + ':00',
						jam_checkout: '00:00:00'
					});
				}
				// Jika sudah ada keduanya
				else if (hasCheckin && hasCheckout) {
					// Harus isi keduanya
					if (!jam_checkin || !jam_checkout) {
						invalidRows.push(tanggal_display + ' (checkin/checkout kosong)');
						return;
					}
					allData.push({
						id: id,
						tanggal: tanggal,
						jam_checkin: jam_checkin + ':00',
						jam_checkout: jam_checkout + ':00'
					});
				}
			});

			if (invalidRows.length > 0) {
				const Toast = Swal.mixin({
					toast: true,
					position: 'bottom-end',
					showConfirmButton: false,
					timer: 5000
				});

				Toast.fire({
					icon: 'warning',
					title: 'Data tidak lengkap: ' + invalidRows.join(', '),
					didOpen: (toast) => {
						toast.addEventListener('mouseenter', Swal.stopTimer)
						toast.addEventListener('mouseleave', Swal.resumeTimer)
					}
				});
			}

			var totalUpdates = allData.length;

			if (totalUpdates === 0) {
				return;
			}

			allData.forEach(function(data) {
				$.ajax({
					type: 'POST',
					url: '<?php echo site_url('audit/manajemen/presensi_edit_waktu_update') ?>',
					data: {
						id: data.id,
						tanggal: data.tanggal,
						daftar_hadir_id: '<?=$daftar_hadir_id?>',
						pegawai_nama: '<?=$pegawai_nama?>',
						jam_checkin: data.jam_checkin,
						jam_checkout: data.jam_checkout,
					},
					dataType: 'json',
					success: function (dt) {
						completedUpdates++;
						
						if (completedUpdates === totalUpdates) {
							const Toast = Swal.mixin({
								toast: true,
								position: 'bottom-end',
								showConfirmButton: false,
								timer: 3000
							});

							Toast.fire({
								icon: 'success',
								title: 'Jam berhasil diperbarui'
							});

							loadPresensi();
							$('#form-presensi-modal').modal('hide');
						}
					},
					error: function(response) {
						completedUpdates++;
						
						var errorMsg = 'Ada yang gagal diperbarui';
						if (response.responseJSON && response.responseJSON.msg) {
							errorMsg = response.responseJSON.msg;
						}

						const Toast = Swal.mixin({
							toast: true,
							position: 'bottom-end',
							showConfirmButton: false,
							timer: 3000
						});

						Toast.fire({
							icon: 'error',
							title: errorMsg
						});

						if (completedUpdates === totalUpdates) {
							loadPresensi();
						}
					}
				});
			});

			e.preventDefault();
		});

		$('#form-presensi-modal').modal('show');
	});
</script>

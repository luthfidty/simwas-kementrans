<table id="datatable-2" class="table table-bordered table-sm">
	<thead class="bg-aliceblue fw800">
		<tr>
			<td class="align-middle" align="center" rowspan="2" width="1%">No</td>
			<td class="align-middle" align="center" rowspan="2">LHP</td>
			<td class="align-middle" align="center" rowspan="2">Tahun</td>
			<td class="align-middle" align="center" rowspan="2">Unit Kerja</td>
			<td class="align-middle" align="center" rowspan="2" width="10%">Jumlah Temuan</td>
			<td class="align-middle" align="center" rowspan="2" width="10%">Jumlah Rekomendasi</td>
			<td class="align-middle" align="center" colspan="2">Progress TL</td>
			<td class="align-middle" align="center" colspan="2">Status Rekomendasi</td>
		</tr>
		<tr>
			<td class="align-middle" align="center" width="15%">% Rata Penyelesaian Renaksi (Menurut Satker)</td>
			<td class="align-middle" align="center" width="15%">% Rata Penyelesaian Renaksi (Menurut ITJEN)</td>
			<td class="align-middle" align="center" width="10%">Menurut ITJEN</td>
			<td class="align-middle" align="center" width="10%">Menurut BPK</td>
		</tr>
	</thead>
	<tbody>
		<?php
		if ($result) 
		{
			$no 	 	    = 1;
			$t_rekomendasi  = 0;
			$val_lhp 		= '';
			$val_unit_kerja = '';
			foreach ($result as $row) 
			{
				foreach ($status_rekomendasi as $key => $value) 
				{
					$temuan            = $this->audit_eksternal_model->get_penyelesaian_unit_kerja_temuan($row->id, $row->eselon_id, $key);
					$rekomendasi_itjen = $this->audit_eksternal_model->get_penyelesaian_unit_kerja_rekomendasi($row->id, $row->eselon_id, $key, 'status');
					$rekomendasi_bpk   = $this->audit_eksternal_model->get_penyelesaian_unit_kerja_rekomendasi($row->id, $row->eselon_id, $key, 'status_bpk');

					if (COUNT($rekomendasi_itjen) > 0) 
					{
						$t_rekomendasi += COUNT($rekomendasi_itjen);
						?>
						<tr>
							<td align="center" <?php if ($val_lhp == $row->lhp) { echo 'style="border-top: none;"'; } ?>>
								<?php if ($val_lhp != $row->lhp) { echo $no++; } ?>
							</td>
							<td <?php if ($val_lhp == $row->lhp) { echo 'style="border-top: none;"'; } ?>>
								<?php if ($val_lhp != $row->lhp) { echo $row->lhp; } ?>
							</td>
							<td align="center" <?php if ($val_lhp == $row->lhp) { echo 'style="border-top: none;"'; } ?>>
								<?php if ($val_lhp != $row->lhp) { echo $row->tahun_audit; } ?>
							</td>
							<td align="center" <?php if ($val_unit_kerja == $row->unit_kerja) { echo 'style="border-top: none;"'; } ?>>
								<?php if ($val_unit_kerja != $row->unit_kerja) { echo $row->unit_kerja; } ?>
							</td>
							<td align="center"><?=COUNT($temuan)?></td>
							<td align="center" class="<?php if (COUNT($rekomendasi_itjen) > 0) { echo 'open-detail-rekomendasi text-success fw800 cpointer'; } ?>" id="<?=$row->id?>:<?=$row->tahun_audit?>:<?=$row->eselon_id?>:<?=$key?>:status_itjen"><?=COUNT($rekomendasi_itjen)?></td>
							<td align="center"><?=rupiah(0)?>%</td>
							<td align="center"><?=rupiah(0)?>%</td>
							<td align="center" class="<?php if (COUNT($rekomendasi_itjen) > 0) { echo 'open-detail-rekomendasi fw800 cpointer'; } ?>" id="<?=$row->id?>:<?=$row->tahun_audit?>:<?=$row->eselon_id?>:<?=$key?>:status_itjen"><?=COUNT($rekomendasi_itjen)?> <?=$value?></td>
							<td align="center" class="<?php if (COUNT($rekomendasi_bpk) > 0) { echo 'open-detail-rekomendasi fw800 cpointer'; } ?>" id="<?=$row->id?>:<?=$row->tahun_audit?>:<?=$row->eselon_id?>:<?=$key?>:status_bpk"><?=COUNT($rekomendasi_bpk)?> <?=$value?></td>
						</tr>
						<?php
						$val_lhp 		= $row->lhp;
						$val_unit_kerja = $row->unit_kerja;
					}
				}
			}
		}
		else
		{
			?>
			<tr>
				<td colspan="9" align="center">No data available in table</td>
			</tr>
			<?php
		}
		?>
	</tbody>
	<tfoot>
		<tr class="bg-aliceblue fw800">
			<td colspan="5" align="center">Total</td>
			<td align="center"><?=$t_rekomendasi?></td>
			<td colspan="4">&nbsp;</td>
		</tr>
	</tfoot>
</table>
<script type="text/javascript">
	$(document).ready(function () {
		$("#datatable-2").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": false,
			"ordering": false,
			"buttons": [
				'colvis',
				'copyHtml5',
				// 'csvHtml5',
				// 'excelHtml5',
				// 'pdfHtml5',
				// 'print'
				],
		});
	});
</script>
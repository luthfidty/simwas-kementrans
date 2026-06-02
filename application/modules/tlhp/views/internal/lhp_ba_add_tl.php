<table class="table table-sm table-bordered" id="datatable-tl" style="width:125%;">
  <thead class="fcwhite" style="background: #323d90;">
    <tr>
      <td class="tvalign fw800" align="center" width="1%" rowspan="2">
        <input class="form-control big-checkbox cpointer" type="checkbox" id="checkAll">
      </td>
      <td class="tvalign fw800" align="center">TEMUAN</td>
      <td class="tvalign fw800" align="center" colspan="2">REKOMENDASI</td>
      <td class="tvalign fw800" align="center" colspan="6">TINDAK LANJUT</td>
    </tr>
    <tr>
      <td class="tvalign fw800" align="center" width="20%">URIAN RINGKASAN</td>
      <td class="tvalign fw800" align="center" width="20%">URIAN RINGKASAN</td>
      <td class="tvalign fw800" align="center" width="8%">NILAI</td>
      <td class="tvalign fw800" align="center" width="20%">URIAN</td>
      <td class="tvalign fw800" align="center" width="8%">SESUAI</td>
      <td class="tvalign fw800" align="center" width="8%">BELUM SESUAI / DALAM PROSES</td>
      <td class="tvalign fw800" align="center" width="8%">BELUM DITINDAKLANJUTI</td>
      <td class="tvalign fw800" align="center" width="8%">TIDAK DAPAT TL</td>
      <td class="tvalign fw800" align="center" width="8%">STATUS TL</td>
    </tr>
  </thead>
  <tbody>
    <?php
    $internal_tlhp_id = '';
    foreach ($result as $row)
    {
      if($row->status_tl == 1){
  			$status = "S";
  		}else if($row->status_tl == 2){
  			$status = "BS";
  		}else if($row->status_tl == 3){
  			$status = "BT";
  		}else if($row->status_tl == 4){
  			$status = "TT";
  		}else{
  			$status = "BT";
  		}
      ?>
      <?php
      if ($internal_tlhp_id != $row->internal_tlhp_id)
      {
        ?>
        <tr class="fw800" style="background: aliceblue;">
          <td colspan="10"><?=$row->nomor_lhp?> - <?=$row->judul_lhp?></td>
          <td class="dnone">&nbsp;</td>
          <td class="dnone">&nbsp;</td>
          <td class="dnone">&nbsp;</td>
          <td class="dnone">&nbsp;</td>
          <td class="dnone">&nbsp;</td>
          <td class="dnone">&nbsp;</td>
          <td class="dnone">&nbsp;</td>
          <td class="dnone">&nbsp;</td>
          <td class="dnone">&nbsp;</td>
        </tr>
        <?php
      }
      ?>
      <tr>
        <td align="center">
          <input class="form-control big-checkbox cpointer" name="internal_tlhp_tindaklanjut_id[]" value="<?=$row->id?>" type="checkbox">
        </td>
        <td><?=$row->judul_temuan?></td>
        <td><?=$row->rekomendasi_deskripsi?></td>
        <td align="right"><?=rupiah($row->nilai_rekomendasi)?></td>
        <td><?=$row->deskripsi?></td>
        <td align="right"><?=rupiah($row->sesuai)?></td>
        <td align="right"><?=rupiah($row->belum_sesuai)?></td>
        <td align="right"><?=rupiah($row->belum_tl)?></td>
        <td align="right"><?=rupiah($row->tidak_dapat_tl)?></td>
        <td align="center"><?=$status?></td>
      </tr>
      <?php
      $internal_tlhp_id = $row->internal_tlhp_id;
    }
    ?>
  </tbody>
</table>
<script type="text/javascript">
	$(document).ready(function () {
    $("#datatable-tl").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
      "pageLength": 5,
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"paging": true,
			"aaSorting": [],
			"ordering": false,
			"info": true,
			"buttons": [
			'colvis',
			'copyHtml5',
			],
		});

    $("#checkAll").click(function(){
        $('input:checkbox').not(this).prop('checked', this.checked);
    });
	});
</script>

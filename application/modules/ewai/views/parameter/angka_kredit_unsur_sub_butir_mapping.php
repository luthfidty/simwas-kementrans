<table id="dt-unsur-sub-butir-mapping" class="table table-bordered table-sm fs14 mt-3">
  <thead>
    <tr>
      <th rowspan="2">Unsur</th>
      <th rowspan="2">Sub Unsur</th>
      <th rowspan="2">Butir Kegiatan</th>
      <th rowspan="2">Satuan</th>
      <th rowspan="2">Angka Kredit</th>
      <th colspan="<?=COUNT($jabatan) + 1?>">Dilaksanakan Oleh</th>
    </tr>
    <tr>
      <th>Semua Jenjang</th>
      <?php
      foreach ($jabatan as $row_jabatan)
      {
        ?>
        <th><?=$row_jabatan->nama?></th>
        <?php
      }
      ?>
    </tr>
  </thead>
  <tbody>
    <?php
    $unsur_id = '';
    $unsur_sub_id = '';
    $header_butir = '';
    foreach ($result as $row)
    {
      $get_all_jenjang = $this->parameter_ak_unsur_sub_butir_mapping_model->get_mapping($row->id, '0');
      if ($row->header != '')
      {
        if ($header_butir != $row->header)
        {
          ?>
          <tr>
            <td width="15%"><?php if ($unsur_id != $row->unsur_id) { echo $row->unsur_nama; } else { echo ""; } ?></td>
            <td width="25%"><?php if ($unsur_sub_id != $row->unsur_sub_id) { echo $row->unsur_sub_nama; } else { echo ""; } ?></td>
            <td width="35%"><?=$row->header?></td>
            <td></td>
            <td></td>
            <td></td>
            <?php
            foreach ($jabatan as $row_jabatan)
            {
              ?>
              <td></td>
              <?php
            }
            ?>
          </tr>
          <?php
          $unsur_id = $row->unsur_id;
          $unsur_sub_id = $row->unsur_sub_id;
        }
      }
      ?>
      <tr>
        <td width="15%"><?php if ($unsur_id != $row->unsur_id) { echo $row->unsur_nama; } else { echo ""; } ?></td>
        <td width="25%"><?php if ($unsur_sub_id != $row->unsur_sub_id) { echo $row->unsur_sub_nama; } else { echo ""; } ?></td>
        <td width="35%"><div class="more"><?=$row->keterangan?></div></td>
        <td><?=$row->satuan_output?></td>
        <td><?=$row->angka_kredit * 1?></td>
        <td align="center">
          <div class="custom-control custom-checkbox">
            <input class="custom-control-input unsur-sub-butir-mapping-save" type="checkbox" id="<?=$row->unsur_id?>-<?=$row->unsur_sub_id?>-<?=$row->id?>-0" <?php if ($get_all_jenjang->jabatan_id == '0') { echo "checked"; } ?>>
            <label for="<?=$row->unsur_id?>-<?=$row->unsur_sub_id?>-<?=$row->id?>-0" class="custom-control-label cpointer" title="Semua Jenjang"></label>
          </div>
        </td>
        <?php
        foreach ($jabatan as $row_jabatan)
        {
          $get_mapping = $this->parameter_ak_unsur_sub_butir_mapping_model->get_mapping($row->id, $row_jabatan->id);
          ?>
          <td align="center">
            <div class="custom-control custom-checkbox">
              <input class="custom-control-input unsur-sub-butir-mapping-save check-all-<?=$row->id?>" type="checkbox" id="<?=$row->unsur_id?>-<?=$row->unsur_sub_id?>-<?=$row->id?>-<?=$row_jabatan->id?>" <?php if ($get_mapping->jabatan_id == $row_jabatan->id) { echo "checked"; } ?>>
              <label for="<?=$row->unsur_id?>-<?=$row->unsur_sub_id?>-<?=$row->id?>-<?=$row_jabatan->id?>" class="custom-control-label cpointer" title="<?=$row_jabatan->nama?>"></label>
            </div>
          </td>
          <?php
        }
        ?>
      </tr>
      <?php
      $unsur_id = $row->unsur_id;
      $unsur_sub_id = $row->unsur_sub_id;
      $header_butir = $row->header;
    }
    ?>
  </tbody>
</table>
<script type="text/javascript">
	$(document).ready(function () {
		// $("#dt-unsur-sub-butir-mapping").dataTable({
		// 	"dom": '<"dt-buttons"Bfli>rtp',
		// 	"responsive": false,
		// 	"autoWidth": false,
		// 	"fixedHeader": true,
    //   "iDisplayLength": 100,
    //   "ordering": false,
		// 	"buttons": [
		// 	// 'colvis',
		// 	'copyHtml5',
		// 	'csvHtml5',
		// 	'excelHtml5',
		// 	// 'print'
		// 	],
		// });

    // Configure/customize these variables.
    var showChar = 100;  // How many characters are shown by default
    var ellipsestext = "";
    var moretext = "Tampil Lebih Banyak";
    var lesstext = "Tampil Lebih Sedikit";

    $('.more').each(function() {
        var content = $(this).html();
        if(content.length > showChar) {
            var c = content.substr(0, showChar);
            var h = content.substr(showChar, content.length - showChar);
            var html = c + '<span class="moreellipses">' + ellipsestext+ '&nbsp;</span><span class="morecontent"><span class="isicontent">' + h + '</span><a href="" class="morelink">' + moretext + '</a></span>';
            $(this).html(html);
        }
    });

    $(".morelink").click(function(){
        if($(this).hasClass("less")) {
            $(this).removeClass("less");
            $(this).html(moretext);
        } else {
            $(this).addClass("less");
            $(this).html(lesstext);
        }
        $(this).parent().prev().toggle();
        $(this).parent().find('.isicontent').toggle();
        return false;
    });
	});
</script>

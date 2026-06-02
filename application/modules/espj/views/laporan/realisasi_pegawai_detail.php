<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content ffRoboto">
			<div class="modal-header">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?> <?php if ($result[0]->nama_pelaksana != '') { echo 'a.n. <b class="fcorange">'.$result[0]->nama_pelaksana.'</b>'; }?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="row">
					<div class="col-12">
            <table id="datatable2" class="table table-bordered table-striped table-sm fs14">
              <thead class="fw800">
                <tr>
                  <td class="tvalign" align="center" widtd="1%">No</td>
                  <td class="tvalign" align="center">Tugas</td>
                  <td class="tvalign" align="center">Pelaksana</td>
                  <td class="tvalign" align="center">Waktu</td>
                  <td class="tvalign" align="center">Lokasi</td>
                </tr>
              </thead>
              <tbody>
                <?php
                $no = 1;
                foreach ($result as $row)
                {
                  $lokasi = $this->spj_model->get_lokasi($row->id);
                  ?>
                  <tr>
                    <td align="center"><?=$no++?>.</td>
                    <td title="<?=$row->judul?>">
                      <b class="fcgreen"><?=$row->nomor_st?></b>
                      <br>
                      <?php
                      if (trim($row->judul) != '')
                      {
                        echo $row->judul;
                      }
                      else
                      {
                        echo $row->tugas;
                      }
                      ?>
                    </td>
                    <td><?=$row->pelaksana?></td>
                    <td>
                      <?php
                      if ($row->start_date == $row->end_date)
                      {
                        echo tanggal2($row->start_date);
                      }
                      else
                      {
                        echo tanggal2($row->start_date).' s.d '.tanggal2($row->end_date);
                      }
                      ?>
                    </td>
                    <td>
                      <?php
                      if ($lokasi)
                      {
                        foreach ($lokasi as $row_lokasi)
                        {
                          echo '<i class="ion-android-pin" style="color: orange"></i> '.$row_lokasi->provinsi_nama.', '.$row_lokasi->kota_nama.'<br>';
                        }
                      }
                      else
                      {
                        echo "-";
                      }
                      ?>
                    </td>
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
</div>
<script type="text/javascript">
	$(document).ready(function () {
		$("#form_modal").modal({
			show:true,
		});

    $("#datatable2").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
      "paging": false,
      "ordering": true,
			"buttons": [
			'colvis',
			// 'copyHtml5',
			// 'csvHtml5',
			// 'excelHtml5',
			// 'pdfHtml5',
			// 'print'
			],
		});
	});
</script>

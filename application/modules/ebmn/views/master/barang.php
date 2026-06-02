<section class="content ffRoboto">
	<div class="container-fluid">
		<div class="row">
      <div class="col-sm-3">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-filter"></i> Filter</h3>
					</div>
          <?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
					<div class="card-body">
						<div class="form-group row mb-2">
							<label class="col-sm-12 fs14">Kondisi Barang</label>
							<div class="col-sm-12">
								<?= str_replace(array("\r", "\n"), '', form_dropdown('kondisi', $list_kondisi, $kondisi, '', "class='form-control form-control-sm select2' style='width:100%;'")) ?>
							</div>
						</div>
            <div class="form-group row mb-2">
              <label class="col-sm-12 fs14">Merek Barang</label>
              <div class="col-sm-12">
                <?= str_replace(array("\r", "\n"), '', form_dropdown('merek', $list_merek, $merek, '', "class='form-control form-control-sm select2' style='width:100%;'")) ?>
              </div>
            </div>
            <div class="form-group row mb-2">
              <label class="col-sm-12 fs14">Tanggal Perolehan</label>
              <div class="col-sm-6">
                <div class="input-group date" id="tanggal_awal" data-target-input="nearest">
                  <input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control form-control-sm datetimepicker-input tanggal_awal" data-target="#tanggal_awal"/>
                  <div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
                    <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
                  </div>
                </div>
              </div>
              <div class="col-sm-6">
                <div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
                  <input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control form-control-sm datetimepicker-input tanggal_akhir" data-target="#tanggal_akhir"/>
                  <div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
                    <div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
                  </div>
                </div>
              </div>
            </div>
            <div class="form-group row mb-2">
              <label class="col-sm-12 fs14">Kategori Barang</label>
              <div class="col-sm-12">
                <?= str_replace(array("\r", "\n"), '', form_dropdown('kategori', $list_kategori, $kategori, '', "class='form-control form-control-sm select2' style='width:100%;'")) ?>
              </div>
            </div>
            <div class="form-group row mb-2">
              <label class="col-sm-12 fs14">Status Barang</label>
              <div class="col-sm-12">
                <?= str_replace(array("\r", "\n"), '', form_dropdown('status', $list_status, $status, '', "class='form-control form-control-sm select2' style='width:100%;'")) ?>
              </div>
            </div>
					</div>
					<div class="card-footer">
						<button type="submit" class="btn btn-primary btn-sm" name="cari" value="cari" style="width:100%;">Cari</button>
					</div>
          <?php echo form_close()?>
				</div>
			</div>
			<div class="col-sm-9">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-gear"></i> <?=$toolbar_title?></h3>
						<div class="card-tools">
							<button type="button" class="btn btn-success btn-sm action-tambah" title="Tambah Data Master Barang"><i class="fa fa-plus"></i> Tambah Baru</button>
						</div>
					</div>
					<div class="card-body">
						<table id="datatable" class="table table-bordered table-sm fs14">
							<thead>
								<tr>
									<th align="center" width="1%">No</th>
									<th>Kode</th>
									<th>NUP</th>
									<th>Nama</th>
									<th>Kondisi</th>
									<th>Merek</th>
                  <th>Tipe</th>
                  <th>Tanggal Perolehan</th>
                  <th>Kategori</th>
									<th>Status</th>
									<th>Aksi</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1;
								foreach ($result as $row)
								{
                  if ($row->kondisi == 'Baik')
                  {
                    $label_kondisi = '<span class="badge badge-success">'.$row->kondisi.'</span>';
                  }
                  else if ($row->kondisi == 'Rusak Berat')
                  {
                    $label_kondisi = '<span class="badge badge-danger">'.$row->kondisi.'</span>';
                  }
                  else
                  {
                    $label_kondisi = '-';
                  }

                  if ($row->kategori == 0)
                  {
                    $kategori = 'TIK';
                  }
                  else
                  {
                    $kategori = 'NON TIK';
                  }

                  if ($row->status == 1)
                  {
                    $label_status = '<span class="badge badge-success">Dipinjam</span>';
                  }
                  else if ($row->status == 2)
                  {
                    $label_status = '<span class="badge badge-warning">Perawatan</span>';
                  }
                  else
                  {
                    $label_status = '<span class="badge badge-secondary">Tersedia</span>';
                  }
									?>
									<tr>
										<td align="center"><?=$no++?>.</td>
										<td><?=$row->kode?></td>
										<td><?=$row->nup?></td>
                    <td><?=$row->nama?></td>
										<td align="center"><?=$label_kondisi?></td>
										<td><?=$row->merek?></td>
										<td><?=$row->tipe?></td>
										<td><?=tanggal($row->tanggal_perolehan)?></td>
                    <td align="center"><?=$kategori?></td>
                    <td align="center"><?=$label_status?></td>
										<td align="center" width="12%">
                      <button type="button" class="btn btn-default btn-xs action-foto" id="<?=$row->id?>" title="Manage Gambar"><i class="fa fa-camera"></i></button>
                      <button type="button" class="btn btn-default btn-xs action-detail" id="<?=$row->id?>" title="Detail Data Master"><i class="fa fa-search"></i></button>
											<button type="button" class="btn btn-default btn-xs action-ubah" id="<?=$row->id?>" title="Ubah Data Master"><i class="fa fa-pencil"></i></button>
											<a onclick="return confirm('Apakah anda yakin data tersebut akan dihapus?')" href="<?php echo site_url();?>ebmn/master/barang_delete/<?=base64_encode($row->id)?>" class="btn bg-gradient-danger btn-xs" title="Hapus Data Master"><i class="fa fa-trash"></i></a>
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
</section>
<div id="activator"></div>
<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
<script type="text/javascript">
	$(document).ready(function () {
		$("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
      "pageLength": 25,
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
			'colvis',
			'copyHtml5',
			'csvHtml5',
			'excelHtml5',
			'print'
			],
		});

		$('.select2').select2();

    $('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});

    $('#tanggal_akhir').datetimepicker({
      format: 'Y-MM-DD'
    });

		$('body').on('click', '.action-tambah', function() {
			barang_add();
		});

		$('body').on('click', '.action-foto', function() {
      var id = $(this).attr("id");
      barang_image(id);
    });

		$('body').on('click', '.action-ubah', function() {
      var id = $(this).attr("id");
      barang_add(id);
    });
	});

	function barang_add(id) {
		$.ajax({
			url: '<?php echo site_url();?>ebmn/master/barang_add/'+btoa(id),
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
	}

  function barang_image(id)
  {
    window.open("<?php echo site_url();?>ebmn/master/barang_image/"+btoa(id), "_blank");
  }
</script>

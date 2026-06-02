<input type="hidden" name="unsur_id" id="unsur_id" value="<?=$butir_kegiatan[0]->unsur_id?>">
<input type="hidden" name="unsur_sub_id" id="unsur_sub_id" value="<?=$butir_kegiatan[0]->unsur_sub_id?>">
<input type="hidden" name="unsur_sub_butir_id" id="unsur_sub_butir_id" value="<?=$butir_kegiatan[0]->id?>">
<input type="hidden" name="jabatan_id" value="<?=$jabatan_id?>">
<input type="hidden" name="posisi_id" value="<?=$posisi_id?>">
<input type="hidden" name="internal_id" value="<?=$internal_id?>">
<table class="table table-bordered table-sm fs14" id="tbFormulir">
  <thead class="fw800">
    <tr>
      <td align="center" colspan="3" style="background: aliceblue;">Formulir Penetapan Angka Kredit</td>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td width="30%">Jenis</td>
      <td width="1%">:</td>
      <td>
        <div class="row">
          <div class="col-sm-3">
            <?=form_dropdown('jenis',$list_jenis,set_value('jenis',isset($default['jenis']) ? $default['jenis'] : $detail->jenis),'', "id='jenis' class='form-control form-control-sm' style='width: 100%;'")?>
          </div>
        </div>
      </td>
    </tr>
    <tr>
      <td>Nomor Penugasan</td>
      <td>:</td>
      <td>
        <div class="row">
          <div class="col-sm-5">
            <input type="text" class="form-control form-control-sm" id="internal_id_nomor" name="internal_id_nomor" placeholder="Nomor Penugasan" value="<?=$result->nomor_st?>" required readonly>
          </div>
        </div>
      </td>
    </tr>
    <tr>
      <td>Tanggal Terbit Penugasan</td>
      <td>:</td>
      <td>
        <div class="row">
          <div class="col-sm-4">
            <div class="input-group date" id="tanggal_terbit" data-target-input="nearest">
              <input type="text" value="<?=$result->tanggal_terbit?>" name="tanggal_terbit" class="form-control form-control-sm datetimepicker-input tanggal_terbit" data-target="#tanggal_terbit" placeholder="Tanggal Terbit" readonly/>
              <div class="input-group-append" data-target="#tanggal_terbit" data-toggle="datetimepicker">
                <div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
              </div>
            </div>
          </div>
        </div>
      </td>
    </tr>
    <tr>
      <td>Tanggal Periode Penugasan</td>
      <td>:</td>
      <td>
        <div class="row">
          <div class="col-sm-4">
            <div class="input-group date" id="tanggal_periode_awal" data-target-input="nearest">
              <input type="text" value="<?=$result->start_date?>" name="tanggal_periode_awal" class="form-control form-control-sm datetimepicker-input tanggal_periode_awal" data-target="#tanggal_periode_awal" placeholder="Tanggal Awal" readonly/>
              <div class="input-group-append" data-target="#tanggal_periode_awal" data-toggle="datetimepicker">
                <div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
              </div>
            </div>
          </div>
          <div class="col-sm-1">
            <center class="mt-1">
              <span>s.d.</span>
            </center>
          </div>
          <div class="col-sm-4">
            <div class="input-group date" id="tanggal_periode_akhir" data-target-input="nearest">
              <input type="text" value="<?=$result->end_date?>" name="tanggal_periode_akhir" class="form-control form-control-sm datetimepicker-input tanggal_periode_akhir" data-target="#tanggal_periode_akhir" placeholder="Tanggal Akhir" readonly/>
              <div class="input-group-append" data-target="#tanggal_periode_akhir" data-toggle="datetimepicker">
                <div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
              </div>
            </div>
          </div>
        </div>
      </td>
    </tr>
    <tr>
      <td>Jumlah Jam</td>
      <td>:</td>
      <td>
        <div class="row">
          <div class="col-sm-5">
            <input type="number" class="form-control form-control-sm" id="jumlah_jam" name="jumlah_jam" placeholder="Jumlah Jam" value="0" required readonly style="text-align: right;">
          </div>
        </div>
      </td>
    </tr>
    <tr>
      <td>Jumlah HP (Hari Penugasan) Produktif</td>
      <td>:</td>
      <td>
        <div class="row">
          <div class="col-sm-5">
            <input type="number" class="form-control form-control-sm" id="jumlah_hari_produktif" name="jumlah_hari_produktif" placeholder="Jumlah Hari Produktif" value="0" required style="text-align: right;">
          </div>
        </div>
      </td>
    </tr>
    <tr>
      <td>Tanggal Realisasi</td>
      <td>:</td>
      <td>
        <div class="row">
          <div class="col-sm-5">
            <div id="datepicker" data-date=""></div>
            <input type="hidden" name="tanggal_realisasi[]" id="tanggal_realisasi">
          </div>
        </div>
      </td>
    </tr>
    <tr>
      <td>Jumlah Hari Realisasi</td>
      <td>:</td>
      <td>
        <div class="row">
          <div class="col-sm-4">
            <input type="number" class="form-control form-control-sm" id="jumlah_hari_realisasi" name="jumlah_hari_realisasi" placeholder="Jumlah Hari Realisasi" value="0" required readonly style="text-align: right;">
          </div>
        </div>
      </td>
    </tr>
    <tr>
      <td>Satuan Angka Kredit</td>
      <td>:</td>
      <td>
        <div class="row">
          <div class="col-sm-12">
            <input type="number" class="form-control form-control-sm" id="satuan_angka_kredit" name="satuan_angka_kredit" placeholder="Satuan Angka Kredit" value="<?=$butir_kegiatan[0]->angka_kredit * 1?>" required readonly style="text-align: right;">
          </div>
        </div>
      </td>
    </tr>
    <tr>
      <td>Angka Kredit</td>
      <td>:</td>
      <td>
        <div class="row">
          <div class="col-sm-2">
            <button type="button" class="btn btn-sm btn-block btn-info"><i class="fa fa-refresh"></i> Hitung AK</button>
          </div>
          <div class="col-sm-5">
            <input type="number" class="form-control form-control-sm" id="angka_kredit" name="angka_kredit" placeholder="Angka Kredit" value="0" required readonly style="text-align: right;">
          </div>
          <div class="col-sm-5">
            <div class="input-group input-group-sm">
              <input type="number" class="form-control form-control-sm" id="persentase" name="persentase" placeholder="Persentase" value="<?=$persentase * 1?>" required readonly style="text-align: right;">
        			<span class="input-group-append">
        				<button type="button" class="btn btn-default btn-flat fw800" style="background: #e9ecef;">%</button>
        			</span>
        		</div>
          </div>
        </div>
      </td>
    </tr>
    <tr>
      <td>Atasan Langsung</td>
      <td>:</td>
      <td>
        <div class="row">
          <div class="col-sm-6">
            <?=form_dropdown('atasan_langsung_nip',$list_atasan_langsung,set_value('atasan_langsung_nip',isset($default['atasan_langsung_nip']) ? $default['atasan_langsung_nip'] : $detail->atasan_langsung_nip),'', "id='atasan_langsung_nip' class='form-control form-control-sm select2' style='width: 100%;'")?>
          </div>
        </div>
      </td>
    </tr>
    <tr>
      <td>Peran Auditor</td>
      <td>:</td>
      <td>
        <div class="row">
          <div class="col-sm-5">
            <input type="text" class="form-control form-control-sm" id="peran_auditor" name="peran_auditor" placeholder="Peran Auditor" value="<?=$result->posisi_name?>" readonly>
            <input type="hidden" class="form-control form-control-sm" id="posisi_id" name="posisi_id" value="<?=$result->posisi_id?>">
          </div>
        </div>
      </td>
    </tr>
    <tr>
      <td>Uraian Kegiatan</td>
      <td>:</td>
      <td>
        <div class="row">
          <div class="col-sm-12">
            <textarea rows="3" class="form-control form-control-sm" id="uraian_kegiatan" name="uraian_kegiatan" placeholder="Uraian Kegiatan" required><?=$result->judul?></textarea>
          </div>
        </div>
      </td>
    </tr>
    <tr>
      <td>Catatan Tambahan</td>
      <td>:</td>
      <td>
        <div class="row">
          <div class="col-sm-12">
            <textarea rows="3" class="form-control form-control-sm" id="catatan" name="catatan" placeholder="Catatan Tambahan" required></textarea>
          </div>
        </div>
      </td>
    </tr>
  </tbody>
</table>
<script type="text/javascript">
	$(document).ready(function () {
    $('#form_modal').animate({
      scrollTop: $('#tbFormulir').offset().top
    }, 500);

    $('.select2').select2();

		$('#tanggal_terbit').datetimepicker({
			format: 'Y-MM-DD'
		});

    $('#tanggal_periode_awal').datetimepicker({
			format: 'Y-MM-DD'
		});

    $('#tanggal_periode_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

    // var data = ['<?=$pelaksana_list_tanggal?>'];
    // $('#tanggal_realisasi').datepicker({
    //   format: "yyyy-mm-dd",
    //   multidate: true,
    //   todayHighlight: true,
    //   startDate : start_date,
    //   endDate   : end_date,
    // });
    // $('#tanggal_realisasi').datepicker('setDates', data);

    // Fungsi
    $('#jenis').on('change', function() {
			var jenis = $(this).val();
		  if (jenis == 1) {
        $('#jumlah_jam').val(6.5);
      } else if (jenis == 2) {
        $('#jumlah_jam').val(3);
      } else {
        $('#jumlah_jam').val(0);
      }
		});

    var start_date = '<?=$result->start_date?>';
    var end_date = '<?=$result->end_date?>';
    $('#datepicker').datepicker({
      format: "yyyy-mm-dd",
      multidate: true,
      todayHighlight: true,
      startDate : start_date,
      endDate   : end_date,
    });

    $('#datepicker').on('changeDate', function() {
        $('#tanggal_realisasi').val(
            $('#datepicker').datepicker('getFormattedDate')
        );
        var dates = $("#datepicker").datepicker("getDates");
        $("#jumlah_hari_realisasi").val(dates.length);
    });

	});
</script>

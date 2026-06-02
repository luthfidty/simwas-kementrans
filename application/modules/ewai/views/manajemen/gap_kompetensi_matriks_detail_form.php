<input type="hidden" name="id" value="<?=$gap_kompetensi_id?>" />
<table class="table table-sm table-bordered border mb-0">
    <thead>
        <tr>
            <td align="center" class="text-dark align-middle">Jenjang pada Saat Asesmen<?=form_dropdown('jenjang_all[]',$list_jenjang,set_value('jenjang_all',isset($default['jenjang_all']) ? $default['jenjang_all'] : ''),'', "id='jenjang_all' class='form-control select2' style='width: 100%;'")?></td>
            <td align="center" class="text-dark align-middle" width="35%">Kesenjangan Kompetensi (Gap)</td>
            <td align="center" class="text-dark align-middle">Nilai Asesmen</td>
            <td align="center" class="text-dark align-middle" width="18%">Kategori Nilai Asesmen<?=form_dropdown('kategori_nilai_all[]',$list_kategori_nilai,set_value('kategori_nilai_all',isset($default['kategori_nilai_all']) ? $default['kategori_nilai_all'] : ''),'', "id='kategori_nilai_all' class='form-control' style='width: 100%;'")?></td>
            <td align="center" class="text-dark align-middle" width="18%">Prioritas Kesenjangan Kompetensi<?=form_dropdown('prioritas_all[]',$list_prioritas,set_value('prioritas_all',isset($default['prioritas_all']) ? $default['prioritas_all'] : ''),'', "id='prioritas_all' class='form-control' style='width: 100%;'")?></td>
        </tr>
    </thead>
    <tbody>
        <?php
        foreach ($kelompok as $row) {
            $subkelompok = $this->wai_subkelompok_kompetensi_model->get_list_by_kelompok_jabatan($row->id, $jabatan_id);
            $val = $this->wai_gap_kompetensi_detail_model->get_list_by_matriks($gap_kompetensi_id, $row->id, '0', 'TARGET');
            ?>
            <tr>
                <td class="text-dark" style="background:#fff3cc;"><input type="hidden" name="detail_id[]" value="<?=$val->id?>" /><?=form_dropdown('jenjang[]',$list_jenjang,set_value('jenjang',isset($default['jenjang']) ? $default['jenjang'] : $val->jenjang),'', "id='jenjang' class='form-control jenjang' style='width: 100%;' required")?></td>
                <td class="text-dark fw800" style="background:#fff3cc;"><?=$row->nama?><input type="hidden" name="kelompok_kompetensi_id[]" value="<?=$row->id?>" /><input type="hidden" name="subkelompok_kompetensi_id[]" value="0" /><input type="hidden" name="kategori[]" value="TARGET" /></td>
                <td class="text-dark" style="background:#fff3cc;"><input type="text" name="nilai[]" value="<?=$val->nilai * 1?>" placeholder="Nilai Asesmen" class="form-control" required/></td>
                <td class="text-dark" style="background:#fff3cc;"><?=form_dropdown('kategori_nilai[]',$list_kategori_nilai,set_value('kategori_nilai',isset($default['kategori_nilai']) ? $default['kategori_nilai'] : $val->kategori_nilai),'', "id='kategori_nilai' class='form-control kategori_nilai' style='width: 100%;'")?></td>
                <td class="text-dark" style="background:#fff3cc;"><?=form_dropdown('prioritas[]',$list_prioritas,set_value('prioritas',isset($default['prioritas']) ? $default['prioritas'] : $val->prioritas),'', "id='prioritas' class='form-control prioritas' style='width: 100%;'")?></td>
            </tr>
            <?php
            foreach ($subkelompok as $rowsub) {
                $valsub = $this->wai_gap_kompetensi_detail_model->get_list_by_matriks($gap_kompetensi_id, $row->id, $rowsub->id, 'REALISASI');
                ?>
                <tr>
                    <td class="text-dark"><input type="hidden" name="detail_id[]" value="<?=$valsub->id?>" /><?=form_dropdown('jenjang[]',$list_jenjang,set_value('jenjang',isset($default['jenjang']) ? $default['jenjang'] : $valsub->jenjang),'', "id='jenjang' class='form-control jenjang' style='width: 100%;' required")?></td>
                    <td class="text-dark"><?=$rowsub->nama?><input type="hidden" name="kelompok_kompetensi_id[]" value="<?=$row->id?>" /><input type="hidden" name="subkelompok_kompetensi_id[]" value="<?=$rowsub->id?>" /><input type="hidden" name="kategori[]" value="REALISASI" /></td>
                    <td class="text-dark"><input type="text" name="nilai[]" value="<?=$valsub->nilai * 1?>" placeholder="Nilai Asesmen" class="form-control" required/></td>
                    <td class="text-dark"><?=form_dropdown('kategori_nilai[]',$list_kategori_nilai,set_value('kategori_nilai',isset($default['kategori_nilai']) ? $default['kategori_nilai'] : $valsub->kategori_nilai),'', "id='kategori_nilai' class='form-control kategori_nilai' style='width: 100%;'")?></td>
                    <td class="text-dark"><?=form_dropdown('prioritas[]',$list_prioritas,set_value('prioritas',isset($default['prioritas']) ? $default['prioritas'] : $valsub->prioritas),'', "id='prioritas' class='form-control prioritas' style='width: 100%;'")?></td>
                </tr>
                <?php
            }
        }
        ?>
    </tbody>
</table>
<script type="text/javascript">
	$(document).ready(function(){
        $('#jenjang_all').on('change',function(){
            $('.jenjang').val($(this).val()).change();
        });
        $('#kategori_nilai_all').on('change',function(){
            $('.kategori_nilai').val($(this).val()).change();
        });
        $('#prioritas_all').on('change',function(){
            $('.prioritas').val($(this).val()).change();
        });
    });
</script>
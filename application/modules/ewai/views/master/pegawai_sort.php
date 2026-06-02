<div class="p-4">
    <div class="row">
        <div class="col-sm-12 mb-3">
            <button type="button" onclick="window.location.reload()" class="btn btn-outline-secondary btn-block float-right"><i class="fa fa-times me-2"></i> Batal</button>
            <button type="submit" name="simpan" value="simpan" class="btn btn-primary waves-effect waves-light btn-block float-right sort-pegawai-save me-3" onclick="return confirm('Apakah anda yakin data sudah benar?');"><img class="dnone form-mapping-peserta-loading" src="<?php echo base_url(); ?>loading.gif"> Simpan <i class="fa fa-check-circle ms-2"></i></button>
        </div>
    </div>
    
    <table id="pegawai-sort" class="table table-bordered table-striped table-sm fs14">
        <thead>
            <tr class="tb-header-bg">
                <td>Foto</td>
                <td>NIP</td>
                <td>Nama Pegawai</td>
                <td>Satuan Kerja</td>
                <td>Jabatan</td>
                <td>Pangkat</td>
                <td>Gol</td>
                <td>Email</td>
            </tr>
        </thead>
        <tbody>
            <?php
            $no = 1;
            foreach ($result as $row)
            {
                if ($row->foto == '0' || $row->foto == '') {
                    $foto_user = base_url().'/assets/simwas-assets/dist/img/user_blank.png';
                } else {
                    $foto_user = $row->foto;
                }
                ?>
                <tr data-id="<?=$row->id?>">
                    <td align="center"><img src="<?=$foto_user?>" class="img-circle-sm"></td>
                    <td><?=$row->nip?></td>
                    <td width="15%"><?=$row->nama?></td>
                    <td><?=$row->satker_nama?></td>
                    <td><?=$row->jabatan?></td>
                    <td><?=$row->pangkat?></td>
                    <td><?=$row->golongan?></td>
                    <td><?=$row->email?></td>
                </tr>
                <?php
            }
            ?>
        </tbody>
    </table>
</div>

<script>
    $(document).ready(function() {
        var sortedIDs = [];

        function updateSortedIDs() {
            sortedIDs = [];
            $("#pegawai-sort tbody tr").each(function(index) {
                var id = $(this).data("id");
                sortedIDs.push({ id: id, sort: index + 1 });
            });
        }

        updateSortedIDs();
    
        $("#pegawai-sort tbody").sortable({
            update: function(event, ui) {
                updateSortedIDs();
            }
        }).disableSelection();

        $(".sort-pegawai-save").on("click", function() {
            if (sortedIDs.length > 0) {
                $.ajax({
                    url: "<?= base_url('ewai/master/pegawai_sort_save') ?>",
                    method: "POST",
                    data: { sorted_data: sortedIDs },
                    dataType: 'json',
                    success: function(response) {
                        console.log(response);
                        if (response.status == 'success') {
                            showToast(response.status, response.msg);
                            window.location.reload();
                        }else{
                            alert('Urutan Data Pegawai gagal disimpan!');
                        }
                    }
                });
            }
        });
    });
</script>
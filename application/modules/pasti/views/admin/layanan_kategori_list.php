<div class="row">
    <div class="col-sm-12">
        <table class="table table-sm table-bordered ffRoboto mb-0" id="dataTablesKategori">
            <thead class="ffSystemUi fw600">
                <tr>
                    <td align="center" class="align-middle">
                        <h5 class="fw800 text-center text-white rounded mb-0" style="background: #0058b4;padding: 8px;font-family: sans-serif;"><?=$toolbar_title?></h5>
                    </td>
                </tr>
                <tr>
                    <td align="center" class="align-middle">
                        <input type="text" id="searchKategori" class="form-control form-control-sm" placeholder="Cari kategori atau subkategori...">
                    </td>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($result as $row) {
                    $kategori = $this->pasti_master_kategori_model->get_list($row->id);
                    ?>
                    <tr>
                        <td class="ffSystemUi fw600 fs16"><span class="align-middle"><i class="fa fa-google-wallet mr-2"></i>Layanan <?=$row->nama?></span> <button type="button" class="btn btn-success btn-sm ffRoboto float-right add-kategori" data-id="<?=$row->id?>" title="Tambah Kategori"><i class="fa fa-plus mr-2"></i>Kategori</button></td>
                    </tr>
                    <tr>
                        <td class="p-0" colspan="2">
                            <table class="table table-sm table-bordered ffRoboto mb-0">
                                <thead class="ffSystemUi fw600">
                                    <tr>
                                        <td class="align-middle" align="center" width="1%">No</td>
                                        <td class="align-middle" align="center">Nama Kategori / Sub Kategori</td>
                                        <td class="align-middle" align="center" width="1%">Approval</td>
                                        <td class="align-middle" align="center" width="17%" colspan="2">Aksi</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    if (!$kategori) {
                                        ?>
                                        <tr>
                                            <td align="center" class="align-middle" colspan="5"><i class="fa fa-info-circle"></i> Tidak ada kategori</td>
                                        </tr>
                                        <?php
                                    } else {
                                        $no_kategori = 1;
                                        foreach ($kategori as $row_kategori) {
                                            $subkategori = $this->pasti_master_kategori_sub_model->get_list($row_kategori->id);
                                            ?>
                                            <tr class="bg-aliceblue kategori">
                                                <td class="align-middle ffSystemUi fw600" align="center"><?=$no_kategori++?>.</td>
                                                <td class="align-middle ffSystemUi fw600" colspan="2"><?=$row_kategori->nama?></td>
                                                <td class="align-middle" align="center">
                                                    <button type="button" class="btn btn-primary btn-sm ffRoboto add-subkategori" data-id="<?=$row_kategori->id?>" title="Tambah Sub"><i class="fa fa-plus mr-2"></i>Sub Kategori</button>
                                                </td>
                                                <td class="align-middle" align="center">
                                                    <div class="btn-group">
                                                        <button type="button" class="btn btn-default btn-sm">Action</button>
                                                        <button type="button" class="btn btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown" aria-expanded="false"></button>
                                                            <span class="sr-only">Toggle Dropdown</span>
                                                        </button>
                                                        <div class="dropdown-menu" role="menu" style="">
                                                            <a class="dropdown-item fs14 edit-kategori" data-id="<?=$row->id?>:<?=$row_kategori->id?>"><i class="fa fa-pencil mr-2 text-warning"></i>Ubah Kategori</a>
                                                            <div class="dropdown-divider m-0"></div>
                                                            <a class="dropdown-item fs14 delete-kategori" data-id="<?=$row_kategori->id?>"><i class="fa fa-trash mr-2 text-danger"></i>Hapus Kategori</a>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                            <?php
                                            if ($subkategori) {
                                                foreach ($subkategori as $row_subkategori) {
                                                    ?>
                                                    <tr>
                                                        <td class="align-middle" align="center"></td>
                                                        <td class="align-middle">&nbsp;&nbsp;<i class="fa fa-angle-double-right mr-2"></i><?=$row_subkategori->nama?></td>
                                                        <td class="align-middle" align="center"><?php if ($row_subkategori->approval == 1) { ?><i class="fa fa-2x fa-check-circle text-success"></i> <?php } else { ?><i class="fa fa-2x fa-times-circle text-danger"></i> <?php } ?></td>
                                                        <td class="align-middle" align="center"></td>
                                                        <td class="align-middle" align="center">
                                                            <div class="btn-group">
                                                                <button type="button" class="btn btn-default btn-sm">Action</button>
                                                                <button type="button" class="btn btn-default btn-sm dropdown-toggle dropdown-icon" data-toggle="dropdown" aria-expanded="false"></button>
                                                                    <span class="sr-only">Toggle Dropdown</span>
                                                                </button>
                                                                <div class="dropdown-menu" role="menu" style="">
                                                                    <a class="dropdown-item fs14 edit-subkategori" data-id="<?=$row_kategori->id?>:<?=$row_subkategori->id?>"><i class="fa fa-pencil mr-2 text-warning"></i>Ubah Sub Kategori</a>
                                                                    <div class="dropdown-divider m-0"></div>
                                                                    <a class="dropdown-item fs14 delete-subkategori" data-id="<?=$row_subkategori->id?>"><i class="fa fa-trash mr-2 text-danger"></i>Hapus Sub Kategori</a>
                                                                </div>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                    <?php
                                                }
                                            }
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    <?php
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

<script type="text/javascript">
	$(document).ready(function () {
    $("#searchKategori").on("keyup", function () {
        var value = $(this).val().toLowerCase();

        $("#dataTablesKategori tbody > tr").each(function () {
            var kategoriRow = $(this);

            // Cek apakah ini adalah kategori utama
            if (kategoriRow.hasClass("kategori")) {
                var matchFound = false;

                // Cari subkategori dalam kategori ini
                kategoriRow.nextUntil(".kategori").each(function () {
                    var subRow = $(this);
                    var subText = subRow.text().toLowerCase();

                    if (subText.includes(value)) {
                        subRow.show();
                        matchFound = true; // Set bahwa ada yang cocok
                    } else {
                        subRow.hide();
                    }
                });

                // Jika ada subkategori yang cocok, tampilkan kategori induknya
                if (matchFound) {
                    kategoriRow.show();
                } else {
                    kategoriRow.hide();
                }
            }
        });
    });
});

</script>
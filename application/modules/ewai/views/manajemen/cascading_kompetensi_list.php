<style>
    .tree ul {
    padding-top: 20px; position: relative;
	
	transition: all 0.5s;
	-webkit-transition: all 0.5s;
	-moz-transition: all 0.5s;
}

.tree li {
	float: left; text-align: center;
	list-style-type: none;
	position: relative;
	padding: 20px 5px 0 5px;
	
	transition: all 0.5s;
	-webkit-transition: all 0.5s;
	-moz-transition: all 0.5s;
}

/*We will use ::before and ::after to draw the connectors*/

.tree li::before, .tree li::after{
	content: '';
	position: absolute; top: 0; right: 50%;
	border-top: 1px solid #ccc;
	width: 50%; height: 20px;
}
.tree li::after{
	right: auto; left: 50%;
	border-left: 1px solid #ccc;
}

/*We need to remove left-right connectors from elements without 
any siblings*/
.tree li:only-child::after, .tree li:only-child::before {
	display: none;
}

/*Remove space from the top of single children*/
.tree li:only-child{ padding-top: 0;}

/*Remove left connector from first child and 
right connector from last child*/
.tree li:first-child::before, .tree li:last-child::after{
	border: 0 none;
}
/*Adding back the vertical connector to the last nodes*/
.tree li:last-child::before{
	border-right: 1px solid #ccc;
	border-radius: 0 5px 0 0;
	-webkit-border-radius: 0 5px 0 0;
	-moz-border-radius: 0 5px 0 0;
}
.tree li:first-child::after{
	border-radius: 5px 0 0 0;
	-webkit-border-radius: 5px 0 0 0;
	-moz-border-radius: 5px 0 0 0;
}

/*Time to add downward connectors from parents*/
.tree ul ul::before{
	content: '';
	position: absolute; top: 0; left: 50%;
	border-left: 1px solid #ccc;
	width: 0; height: 20px;
}

.tree li a{
	border: 1px solid #ccc;
	padding: 5px 10px;
	text-decoration: none;
	color: white;
	font-family: arial, verdana, tahoma;
	font-size: 16px;
	display: inline-block;
	background: #fdb529;
	border-radius: 5px;
	-webkit-border-radius: 5px;
	-moz-border-radius: 5px;
	transition: all 0.5s;
	-webkit-transition: all 0.5s;
	-moz-transition: all 0.5s;
}

/*Time for some hover effects*/
/*We will apply the hover effect the the lineage of the element also*/
.tree li a:hover, .tree li a:hover+ul li a {
	background: #c8e4f8; color: #000; border: 1px solid #94a0b4;
}
/*Connector styles on hover*/
.tree li a:hover+ul li::after, 
.tree li a:hover+ul li::before, 
.tree li a:hover+ul::before, 
.tree li a:hover+ul ul::before{
	border-color:  #94a0b4;
}

.tree ul.vertical {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding-top: 20px;
  position: relative;
}

.tree ul.vertical li {
  float: none !important; /* penting: jangan horizontal */
  padding: 0px 5px 10px 5px;
}

.tree ul.vertical li::before,
.tree ul.vertical li::after {
  display: none !important; /* hilangkan garis horizontal antar sibling */
}

.tree ul.vertical::before {
  content: '';
  position: absolute;
  top: 0;
  left: 50%;
  border-left: 1px solid #ccc;
  height: 20px;
}

.children {
  background: white !important;
  color:#666 !important;
  width: 200px;
}

.parent {
    font-weight: 800;
    padding: 15px !important;
    min-width: 200px !important;
    border-radius: 20px !important;
}

.btn-aksi {
    display: inline-grid;
    vertical-align: top;
}
</style>
<div class="row">
    <div class="col-sm-12">
        <br>
        <br>
        <br>
        <br>
        <div class="tree" style="justify-items: center;width: max-content;">
            <ul>
                <li>
                    <a href="#" class="parent" style="background:#8c52ff !important;">RIWAYAT KOMPETENSI</a>
                    <ul>
                        <?php
                        $no = 1;
                        foreach ($result as $rowkategori)
                        {
                            $subkategori         = $this->wai_subkategori_kompetensi_model->get_subkategori_by_kategori($rowkategori->id);
                            $kompetensi_kategori = $this->wai_kompetensi_model->get_kompetensi($tahun, $rowkategori->id, 0, 0, 0);
                            ?>
                            <li>
                                <a href="#" class="parent">
                                    <?=$rowkategori->nama?>
                                    <br>
                                    <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
                                        <button type="button" class="btn btn-xs btn-secondary fs14 fw200 action-manage-kategori" id="<?=$rowkategori->id?>" title="Ubah Kategori"><i class="fa fa-pencil"></i></button>
                                        <button type="button" class="btn btn-xs btn-danger fs14 fw200 action-delete-kategori" id="<?=$rowkategori->id?>" title="Hapus Kategori"><i class="fa fa-trash"></i></button>
                                    </div>
                                </a>
                                <ul class="<?php if ($kompetensi_kategori) { echo "vertical"; } ?>">
                                    <?php
                                    if ($kompetensi_kategori) {
                                        foreach ($kompetensi_kategori as $rowkompetensikategori) {
                                            ?>
                                            <li>
                                                <a class="children" href="#"><?=$rowkompetensikategori->nama?></a>
                                                <div class="btn-aksi">
                                                    <button type="button" class="btn btn-xs btn-outline-secondary fs14 fw200 action-manage-kompetensi" id="<?=$rowkompetensikategori->id?>" title="Ubah Kompetensi"><i class="fa fa-pencil"></i></button>
                                                    <button type="button" class="btn btn-xs btn-danger fs14 fw200 action-delete-kompetensi" id="<?=$rowkompetensikategori->id?>" title="Hapus Kompetensi"><i class="fa fa-trash"></i></button>
                                                </div>
                                            </li>
                                            <?php
                                        }
                                    }
                                    ?>
                                    <?php
                                    foreach ($subkategori as $rowsubkategori)
                                    {
                                        $jenis = $this->wai_jenis_kompetensi_model->get_jenis_by_subkategori($rowsubkategori->id);
                                        $kompetensi_subkategori = $this->wai_kompetensi_model->get_kompetensi($tahun, $rowkategori->id, $rowsubkategori->id, 0, 0);
                                        ?>
                                        <li>
                                            <a href="#" class="parent">
                                                <?=$rowsubkategori->nama?>
                                                <br>
                                                <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
                                                    <button type="button" class="btn btn-xs btn-secondary fs14 fw200 action-manage-subkategori" id="<?=$rowsubkategori->id?>" title="Ubah Sub Kategori"><i class="fa fa-pencil"></i></button>
                                                    <button type="button" class="btn btn-xs btn-danger fs14 fw200 action-delete-subkategori" id="<?=$rowsubkategori->id?>" title="Hapus Sub Kategori"><i class="fa fa-trash"></i></button>
                                                </div>
                                            </a>
                                            <ul class="<?php if ($kompetensi_subkategori) { echo "vertical"; } ?>">
                                                <?php
                                                if ($kompetensi_subkategori) {
                                                    foreach ($kompetensi_subkategori as $rowkompetensisubkategori) {
                                                        ?>
                                                        <li>
                                                            <a class="children" href="#"><?=$rowkompetensisubkategori->nama?></a>
                                                            <div class="btn-aksi">
                                                                <button type="button" class="btn btn-xs btn-outline-secondary fs14 fw200 action-manage-kompetensi" id="<?=$rowkompetensisubkategori->id?>" title="Ubah Kompetensi"><i class="fa fa-pencil"></i></button>
                                                                <button type="button" class="btn btn-xs btn-danger fs14 fw200 action-delete-kompetensi" id="<?=$rowkompetensisubkategori->id?>" title="Hapus Kompetensi"><i class="fa fa-trash"></i></button>
                                                            </div>
                                                        </li>
                                                        <?php
                                                    }
                                                }
                                                ?>
                                                <?php
                                                foreach ($jenis as $rowjenis) {
                                                    $subjenis = $this->wai_subjenis_kompetensi_model->get_subjenis_by_jenis($rowjenis->id);
                                                    $kompetensi_jenis = $this->wai_kompetensi_model->get_kompetensi($tahun, $rowkategori->id, $rowsubkategori->id, $rowjenis->id, 0);
                                                    ?>
                                                    <li>
                                                        <a href="#" class="parent">
                                                            <?=$rowjenis->nama?>
                                                            <br>
                                                            <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
                                                                <button type="button" class="btn btn-xs btn-secondary fs14 fw200 action-manage-jenis" id="<?=$rowjenis->id?>" title="Ubah Jenis"><i class="fa fa-pencil"></i></button>
                                                                <button type="button" class="btn btn-xs btn-danger fs14 fw200 action-delete-jenis" id="<?=$rowjenis->id?>" title="Hapus Jenis"><i class="fa fa-trash"></i></button>
                                                            </div>
                                                        </a>
                                                        <ul class="<?php if ($kompetensi_jenis) { echo "vertical"; } ?>">
                                                            <?php
                                                            if ($kompetensi_jenis) {
                                                                foreach ($kompetensi_jenis as $rowkompetensijenis) {
                                                                    ?>
                                                                    <li>
                                                                        <a class="children" href="#"><?=$rowkompetensijenis->nama?></a>
                                                                        <div class="btn-aksi">
                                                                            <button type="button" class="btn btn-xs btn-outline-secondary fs14 fw200 action-manage-kompetensi" id="<?=$rowkompetensijenis->id?>" title="Ubah Kompetensi"><i class="fa fa-pencil"></i></button>
                                                                            <button type="button" class="btn btn-xs btn-danger fs14 fw200 action-delete-kompetensi" id="<?=$rowkompetensijenis->id?>" title="Hapus Kompetensi"><i class="fa fa-trash"></i></button>
                                                                        </div>
                                                                    </li>
                                                                    <?php
                                                                }
                                                            }
                                                            ?>
                                                            <?php
                                                            foreach ($subjenis as $rowsubjenis) {
                                                                $kompetensi_subjenis = $this->wai_kompetensi_model->get_kompetensi($tahun, $rowkategori->id, $rowsubkategori->id, $rowjenis->id, $rowsubjenis->id);
                                                                ?>
                                                                <li>
                                                                    <a href="#" class="parent">
                                                                        <?=$rowsubjenis->nama?>
                                                                        <br>
                                                                        <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
                                                                            <button type="button" class="btn btn-xs btn-secondary fs14 fw200 action-manage-subjenis" id="<?=$rowsubjenis->id?>" title="Ubah Sub Jenis"><i class="fa fa-pencil"></i></button>
                                                                            <button type="button" class="btn btn-xs btn-danger fs14 fw200 action-delete-subjenis" id="<?=$rowsubjenis->id?>" title="Hapus Sub Jenis"><i class="fa fa-trash"></i></button>
                                                                        </div>
                                                                    </a>
                                                                    <ul class="<?php if ($kompetensi_subjenis) { echo "vertical"; } ?>">
                                                                        <?php
                                                                        if ($kompetensi_subjenis) {
                                                                            foreach ($kompetensi_subjenis as $rowkompetensisubjenis) {
                                                                                ?>
                                                                                <li>
                                                                                    <a class="children" href="#"><?=$rowkompetensisubjenis->nama?></a>
                                                                                    <div class="btn-aksi">
                                                                                        <button type="button" class="btn btn-xs btn-outline-secondary fs14 fw200 action-manage-kompetensi" id="<?=$rowkompetensisubjenis->id?>" title="Ubah Kompetensi"><i class="fa fa-pencil"></i></button>
                                                                                        <button type="button" class="btn btn-xs btn-danger fs14 fw200 action-delete-kompetensi" id="<?=$rowkompetensisubjenis->id?>" title="Hapus Kompetensi"><i class="fa fa-trash"></i></button>
                                                                                    </div>
                                                                                </li>
                                                                                <?php
                                                                            }
                                                                        }
                                                                        ?>
                                                                    </ul>
                                                                </li>
                                                                <?php
                                                            }
                                                            ?>
                                                        </ul>
                                                    </li>
                                                    <?php
                                                }
                                                ?>
                                            </ul>
                                        </li>
                                        <?php
                                    }
                                    ?>
                                </ul>
                            </li>
                            <?php
                        }
                        ?>
                    </ul>
                </li>
            </ul>
        </div>

        <!-- <table class="table table-sm table-bordered table-hover" id="dataTablesCascading">
            <thead>
                <tr>
                    <td colspan="4" align="center">Cascading Kompetensi</td>
                    <td width="5%">Aksi</td>
                </tr>
            </thead>
            <tbody>
                <?php
                $no = 1;
                foreach ($result as $rowkategori)
                {
                    $subkategori         = $this->wai_subkategori_kompetensi_model->get_subkategori_by_kategori($rowkategori->id);
                    $kompetensi_kategori = $this->wai_kompetensi_model->get_kompetensi($tahun, $rowkategori->id, 0, 0, 0);
                    ?>
                    <tr>
                        <td><div class="card-body py-2 bg-warning text-white rounded text-center fw800"><?=$rowkategori->nama?></div></td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td align="right">
                            <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
                                <button type="button" class="btn btn-sm btn-outline-secondary fs14 fw200 action-manage-kategori" id="<?=$rowkategori->id?>" title="Ubah Kategori Kompetensi"><i class="fa fa-pencil"></i></button>
                                <button type="button" class="btn btn-sm btn-danger fs14 fw200 action-delete-kategori" id="<?=$rowkategori->id?>" title="Hapus Kategori Kompetensi"><i class="fa fa-trash"></i></button>
                            </div>
                        </td>
                    </tr>
                    <?php
                    foreach ($kompetensi_kategori as $rowkompetensikategori) {
                        ?>
                        <tr>
                            <td><div class="card-body py-2 bg-white border rounded text-center"><?=$rowkompetensikategori->nama?></div></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td align="right">
                                <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
                                    <button type="button" class="btn btn-sm btn-outline-secondary fs14 fw200 action-manage-kompetensi" id="<?=$rowkompetensikategori->id?>" title="Ubah Kompetensi"><i class="fa fa-pencil"></i></button>
                                    <button type="button" class="btn btn-sm btn-danger fs14 fw200 action-delete-kompetensi" id="<?=$rowkompetensikategori->id?>" title="Hapus Kompetensi"><i class="fa fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <?php
                    }
                    ?>
                    <?php
                    foreach ($subkategori as $rowsubkategori)
                    {
                        $jenis = $this->wai_jenis_kompetensi_model->get_jenis_by_subkategori($rowsubkategori->id);
                        $kompetensi_subkategori = $this->wai_kompetensi_model->get_kompetensi($tahun, $rowkategori->id, $rowsubkategori->id, 0, 0);
                        ?>
                        <tr>
                            <td></td>
                            <td><div class="card-body py-2 bg-warning text-white rounded text-center fw800"><?=$rowsubkategori->nama?></div></td>
                            <td></td>
                            <td></td>
                            <td align="right">
                                <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
                                    <button type="button" class="btn btn-sm btn-outline-secondary fs14 fw200 action-manage-subkategori" id="<?=$rowsubkategori->id?>" title="Ubah Sub Kategori Kompetensi"><i class="fa fa-pencil"></i></button>
                                    <button type="button" class="btn btn-sm btn-danger fs14 fw200 action-delete-subkategori" id="<?=$rowsubkategori->id?>" title="Hapus Sub Kategori Kompetensi"><i class="fa fa-trash"></i></button>
                                </div>
                            </td>
                        </tr>
                        <?php
                        foreach ($kompetensi_subkategori as $rowkompetensisubkategori) {
                            ?>
                            <tr>
                                <td></td>
                                <td><div class="card-body py-2 bg-white border rounded text-center"><?=$rowkompetensisubkategori->nama?></div></td>
                                <td></td>
                                <td></td>
                                <td align="right">
                                    <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
                                        <button type="button" class="btn btn-sm btn-outline-secondary fs14 fw200 action-manage-kompetensi" id="<?=$rowkompetensisubkategori->id?>" title="Ubah Kompetensi"><i class="fa fa-pencil"></i></button>
                                        <button type="button" class="btn btn-sm btn-danger fs14 fw200 action-delete-kompetensi" id="<?=$rowkompetensisubkategori->id?>" title="Hapus Kompetensi"><i class="fa fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                        <?php
                        foreach ($jenis as $rowjenis) {
                            $subjenis = $this->wai_subjenis_kompetensi_model->get_subjenis_by_jenis($rowjenis->id);
                            $kompetensi_jenis = $this->wai_kompetensi_model->get_kompetensi($tahun, $rowkategori->id, $rowsubkategori->id, $rowjenis->id, 0);
                            ?>
                            <tr>
                                <td></td>
                                <td></td>
                                <td><div class="card-body py-2 bg-warning text-white rounded text-center fw800"><?=$rowjenis->nama?></div></td>
                                <td></td>
                                <td align="right">
                                    <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
                                        <button type="button" class="btn btn-sm btn-outline-secondary fs14 fw200 action-manage-jenis" id="<?=$rowjenis->id?>" title="Ubah Jenis Kompetensi"><i class="fa fa-pencil"></i></button>
                                        <button type="button" class="btn btn-sm btn-danger fs14 fw200 action-delete-jenis" id="<?=$rowjenis->id?>" title="Hapus Jenis Kompetensi"><i class="fa fa-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            <?php
                            foreach ($kompetensi_jenis as $rowkompetensijenis) {
                                ?>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td><div class="card-body py-2 bg-white border rounded text-center"><?=$rowkompetensijenis->nama?></div></td>
                                    <td></td>
                                    <td align="right">
                                        <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
                                            <button type="button" class="btn btn-sm btn-outline-secondary fs14 fw200 action-manage-kompetensi" id="<?=$rowkompetensijenis->id?>" title="Ubah Kompetensi"><i class="fa fa-pencil"></i></button>
                                            <button type="button" class="btn btn-sm btn-danger fs14 fw200 action-delete-kompetensi" id="<?=$rowkompetensijenis->id?>" title="Hapus Kompetensi"><i class="fa fa-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <?php
                            }
                            ?>
                            <?php
                            foreach ($subjenis as $rowsubjenis) {
                                $kompetensi_subjenis = $this->wai_kompetensi_model->get_kompetensi($tahun, $rowkategori->id, $rowsubkategori->id, $rowjenis->id, $rowsubjenis->id);
                                ?>
                                <tr>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                    <td><div class="card-body py-2 bg-warning text-white rounded text-center fw800"><?=$rowsubjenis->nama?></div></td>
                                    <td align="right">
                                        <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
                                            <button type="button" class="btn btn-sm btn-outline-secondary fs14 fw200 action-manage-subjenis" id="<?=$rowsubjenis->id?>" title="Ubah Sub Jenis Kompetensi"><i class="fa fa-pencil"></i></button>
                                            <button type="button" class="btn btn-sm btn-danger fs14 fw200 action-delete-subjenis" id="<?=$rowsubjenis->id?>" title="Hapus Sub Jenis Kompetensi"><i class="fa fa-trash"></i></button>
                                        </div>
                                    </td>
                                </tr>
                                <?php
                                foreach ($kompetensi_subjenis as $rowkompetensisubjenis) {
                                    ?>
                                    <tr>
                                        <td></td>
                                        <td></td>
                                        <td></td>
                                        <td><div class="card-body py-2 bg-white border rounded text-center"><?=$rowkompetensisubjenis->nama?></div></td>
                                        <td align="right">
                                            <div class="btn-group" role="group" aria-label="Basic checkbox toggle button group">
                                                <button type="button" class="btn btn-sm btn-outline-secondary fs14 fw200 action-manage-kompetensi" id="<?=$rowkompetensisubjenis->id?>" title="Ubah Kompetensi"><i class="fa fa-pencil"></i></button>
                                                <button type="button" class="btn btn-sm btn-danger fs14 fw200 action-delete-kompetensi" id="<?=$rowkompetensisubjenis->id?>" title="Hapus Kompetensi"><i class="fa fa-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php
                                }
                                ?>
                                <?php
                            }
                        }
                    }
                }
                ?>
            </tbody>
        </table> -->
    </div>
</div>
<script type="text/javascript">
	$(document).ready(function () {
		// $("#dataTablesCascading").dataTable({
        //     "dom": '<"dt-buttons"Bfli>rtp',
		// 	"responsive": false,
		// 	"autoWidth": false,
		// 	"fixedHeader": false,
		// 	"paging":   false,
		// 	"ordering": false,
		// 	"searching": true,
		// 	"info": true,
        //     "buttons": [
        //         'colvis',
        //         'copyHtml5',
        //         // 'csvHtml5',
        //         // 'excelHtml5',
        //         // 'pdfHtml5',
        //         // 'print'
		// 	],
		// });
    });
</script>
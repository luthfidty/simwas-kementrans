<style>
    .content-header .container-fluid {
		display: none;
	}
    .content-header {
		display: none;
	}
    /* Rating */
    .rating {
    display: flex;
    width: 100%;
    justify-content: center;
    overflow: hidden;
    flex-direction: row-reverse;
    height: 150px;
    position: relative;
    }

    .item-attachment-label {
		padding: 0;
		line-height: 70px;
		width: 115px;
		height: 70px;
		text-align: -webkit-center;
		font-weight: 800;
		font-size: 20px;
		color: #5e6c84;
		background: rgba(9, 30, 66, .04);
		margin-right: 15px;
		font-family: sans-serif;
        border-radius: .75rem;
	}
    .products-list {
        border-radius: .75rem !important;
    }
    .products-list .product-info {
        margin-left: 130px;
    }
    .products-list .product-title {
        font-weight: 400;
    }
    .products-list>.item {
        background: transparent;
    }

    .rating-0 {
    filter: grayscale(100%);
    }

    .rating > input {
    display: none;
    }

    .rating > label {
    cursor: pointer;
    width: 40px;
    height: 40px;
    margin-top: auto;
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' width='126.729' height='126.73'%3e%3cpath fill='%23e3e3e3' d='M121.215 44.212l-34.899-3.3c-2.2-.2-4.101-1.6-5-3.7l-12.5-30.3c-2-5-9.101-5-11.101 0l-12.4 30.3c-.8 2.1-2.8 3.5-5 3.7l-34.9 3.3c-5.2.5-7.3 7-3.4 10.5l26.3 23.1c1.7 1.5 2.4 3.7 1.9 5.9l-7.9 32.399c-1.2 5.101 4.3 9.3 8.9 6.601l29.1-17.101c1.9-1.1 4.2-1.1 6.1 0l29.101 17.101c4.6 2.699 10.1-1.4 8.899-6.601l-7.8-32.399c-.5-2.2.2-4.4 1.9-5.9l26.3-23.1c3.8-3.5 1.6-10-3.6-10.5z'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: center;
    background-size: 76%;
    transition: 0.3s;
    }

    .rating > input:checked ~ label,
    .rating > input:checked ~ label ~ label {
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' width='126.729' height='126.73'%3e%3cpath fill='%23fcd93a' d='M121.215 44.212l-34.899-3.3c-2.2-.2-4.101-1.6-5-3.7l-12.5-30.3c-2-5-9.101-5-11.101 0l-12.4 30.3c-.8 2.1-2.8 3.5-5 3.7l-34.9 3.3c-5.2.5-7.3 7-3.4 10.5l26.3 23.1c1.7 1.5 2.4 3.7 1.9 5.9l-7.9 32.399c-1.2 5.101 4.3 9.3 8.9 6.601l29.1-17.101c1.9-1.1 4.2-1.1 6.1 0l29.101 17.101c4.6 2.699 10.1-1.4 8.899-6.601l-7.8-32.399c-.5-2.2.2-4.4 1.9-5.9l26.3-23.1c3.8-3.5 1.6-10-3.6-10.5z'/%3e%3c/svg%3e");
    }

    .rating > input:not(:checked) ~ label:hover,
    .rating > input:not(:checked) ~ label:hover ~ label {
    background-image: url("data:image/svg+xml;charset=UTF-8,%3csvg xmlns='http://www.w3.org/2000/svg' width='126.729' height='126.73'%3e%3cpath fill='%23d8b11e' d='M121.215 44.212l-34.899-3.3c-2.2-.2-4.101-1.6-5-3.7l-12.5-30.3c-2-5-9.101-5-11.101 0l-12.4 30.3c-.8 2.1-2.8 3.5-5 3.7l-34.9 3.3c-5.2.5-7.3 7-3.4 10.5l26.3 23.1c1.7 1.5 2.4 3.7 1.9 5.9l-7.9 32.399c-1.2 5.101 4.3 9.3 8.9 6.601l29.1-17.101c1.9-1.1 4.2-1.1 6.1 0l29.101 17.101c4.6 2.699 10.1-1.4 8.899-6.601l-7.8-32.399c-.5-2.2.2-4.4 1.9-5.9l26.3-23.1c3.8-3.5 1.6-10-3.6-10.5z'/%3e%3c/svg%3e");
    }

    .emoji-wrapper {
    width: 100%;
    text-align: center;
    height: 100px;
    overflow: hidden;
    position: absolute;
    top: 0;
    left: 0;
    }

    .emoji-wrapper:before,
    .emoji-wrapper:after {
    content: "";
    height: 15px;
    width: 100%;
    position: absolute;
    left: 0;
    z-index: 1;
    }

    .emoji-wrapper:before {
    top: 0;
    background: linear-gradient(to bottom, white 0%, white 35%, rgba(255, 255, 255, 0) 100%);
    }

    .emoji-wrapper:after {
    bottom: 0;
    background: linear-gradient(to top, white 0%, white 35%, rgba(255, 255, 255, 0) 100%);
    }

    .emoji {
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: 0.3s;
    }

    .emoji > svg {
    margin: 15px 0;
    width: 70px;
    height: 70px;
    flex-shrink: 0;
    }

    #rating-1:checked ~ .emoji-wrapper > .emoji {
    transform: translateY(-100px);
    }

    #rating-2:checked ~ .emoji-wrapper > .emoji {
    transform: translateY(-200px);
    }

    #rating-3:checked ~ .emoji-wrapper > .emoji {
    transform: translateY(-300px);
    }

    #rating-4:checked ~ .emoji-wrapper > .emoji {
    transform: translateY(-400px);
    }

    #rating-5:checked ~ .emoji-wrapper > .emoji {
    transform: translateY(-500px);
    }

    .feedback {
        max-width: 360px;
        background-color: #fff;
        width: 100%;
        padding: 30px;
        border-radius: 8px;
        display: flex;
        flex-direction: column;
        flex-wrap: wrap;
        align-items: center;
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05);
    }
</style>
<section class="content fs14 ffRoboto">
	<div class="container-fluid p-3">
        <div class="row">
            <div class="col-sm-3">
            </div>
            <div class="col-sm-6 text-center">
                <img class="mx-3" src="<?=base_url()?>assets/simwas-assets/dist/img/illustration-pasti-2.png" style="width: 80%;"></img>
                <br>
                <h6 class="ffSystemUi p-3 text-center fw200">
                    <span class="ffSystemUi fw800 h2">Perlu Solusi <b class="text-success">PASTI?</b></span><br>
                    Mulai dengan memilih kategori layanan Anda di bawah ini, lalu ajukan tiket untuk mendapatkan bantuan dari tim kami.
                </h6>
            </div>
            <div class="col-sm-3">
            </div>
            <div class="col-sm-2">
            </div>
            <div class="col-sm-8">
                <?php
                if ($result) {
                    foreach ($result as $row) {
                        $kategori = $this->pasti_master_kategori_model->get_list($row->id);
                        ?>
                        <h5 class="ffSystemUi fw600 mb-3"><i class="fa fa-google-wallet mr-2"></i>Layanan <?=$row->nama?></h5>
                        <?php 
                        echo '<div class="row">';
                        foreach ($kategori as $row_kategori) {
                            $subkategori = $this->pasti_master_kategori_sub_model->get_list($row_kategori->id);
                            ?>
                            <div class="col-12 col-sm-12 col-md-4 col-lg-4 mb-2">
                                <button type="button" class="btn btn-default btn-block bg-white ffSystemUi fw400 py-3 open-subkategori" data-id="<?=$row_kategori->id?>" style="min-height: 70px;">
                                    <span class="d-block"><?=$row_kategori->nama?></span>
                                    <div class="dnone mt-3" id="space-kategori-<?=$row_kategori->id?>">
                                        <?php
                                        foreach ($subkategori as $row_subkategori) {
                                            ?>
                                            <a class="btn btn-sm btn-default btn-block ffRoboto text-dark text-left p-2 open-formulir" data-id="<?=$row->id?>:<?=$row_kategori->id?>:<?=$row_subkategori->id?>">
                                                <i class="fa fa-angle-double-right mr-2"></i><?=$row_subkategori->nama?>
                                            </a>
                                            <?php
                                        }
                                        ?>
                                    </div>
                                </button>
                            </div>
                            <?php
                        }
                        echo '</div>';
                    }
                }
                ?>
            </div>
            <div class="col-sm-2">
            </div>
        </div>
    </div>
</section>
<script type="text/javascript">
    function loadFormRating(tiket_id) {
        $.ajax({
            type: 'POST',
            url: '<?php echo site_url();?>pasti/transaksi/tiket_rating_form',
			data: {
                tiket_id: tiket_id,
                pengaju_id: '<?=$pegawai->id?>'
            },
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

	$(document).ready(function () {
        $(".open-subkategori").click(function () {
            var id = $(this).data("id"); // Ambil ID kategori yang diklik
            var target = $("#space-kategori-" + id); // Target subkategori yang akan dibuka/tutup

            // Cek apakah subkategori sudah terbuka
            if (target.is(":visible")) {
                target.slideUp(); // Jika sudah terbuka, tutup
            } else {
                target.slideDown(); // Jika belum terbuka, buka
            }
        });

        $(".open-formulir").click(function (event) {
            event.stopPropagation(); // Mencegah klik dari memicu event parent
            var layanan_id       = $(this).data("id").split(":")[0];
            var kategori_id      = $(this).data("id").split(":")[1];
            var subkategori_id   = $(this).data("id").split(":")[2];
            window.open('<?=site_url()?>pasti/transaksi/formulir/'+btoa(layanan_id)+'/'+btoa(kategori_id)+'/'+btoa(subkategori_id), '_blank');
        });

        // Cek Rating
        <?php
        if ($cek_rating) {
            ?>
            loadFormRating('<?=$cek_rating[0]->id?>');
            <?php
        }
        ?>
    });
</script>
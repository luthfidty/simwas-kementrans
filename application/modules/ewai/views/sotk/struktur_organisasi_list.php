<style>
    .sotk-container {
        background: #a8d8ea;
        padding: 40px 20px;
        border-radius: 15px;
        margin-bottom: 30px;
    }

    .sotk-grid {
        display: flex;
        flex-direction: column;
        gap: 16px;
        width: 100%;
    }

    .sotk-row {
        display: flex;
        gap: 16px;
        justify-content: center;
    }

    .sotk-row-top .sotk-card {
        flex: 0 0 calc(50% - 8px);
        max-width: 400px;
    }

    .sotk-row-normal .sotk-card {
        flex: 1 1 0;
        max-width: 220px;
    }

    .sotk-card {
        background: white;
        border-radius: 15px;
        padding: 16px;
        text-align: left;
        cursor: pointer;
        transition: all 0.3s ease;
        border: 2px solid transparent;
        position: relative;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .sotk-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    .sotk-icon {
        width: 50px;
        height: 50px;
        background: #5b9fd6;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 22px;
        flex-shrink: 0;
    }

    .sotk-card-title {
        font-size: 14px;
        font-weight: 700;
        color: #2c2c8a;
        line-height: 1.3;
        flex: 1;
    }

    .sotk-button-group {
        display: flex;
        gap: 10px;
        justify-content: flex-start;
        margin-top: 20px;
    }

    @media (max-width: 768px) {
        .sotk-row-top .sotk-card {
            flex: 0 0 calc(50% - 8px);
        }

        .sotk-row-normal .sotk-card {
            flex: 0 0 calc(50% - 8px);
        }

        .sotk-row-normal {
            flex-wrap: wrap;
        }
    }

    @media (max-width: 480px) {
        .sotk-row-top .sotk-card,
        .sotk-row-normal .sotk-card {
            flex: 0 0 100%;
            max-width: none;
        }

        .sotk-row-top,
        .sotk-row-normal {
            flex-direction: column;
        }
    }
</style>

<div class="sotk-button-group" style="margin-bottom: 20px;">
    <?php
    if ($this->auth->role_id() == 1 || $this->auth->role_id() == 7 || $this->auth->role_id() == 29 || $this->auth->role_id() == 30) {
    ?>
        <button type="button" class="btn btn-primary waves-effect manage-sotk">
            <i class="fa fa-plus me-2"></i> Tambah SOTK
        </button>
    <?php } ?>
</div>

<div id="sotk-list-view" class="sotk-container">
    <div class="sotk-grid">
        <?php
        if ($result) {
            $top_cards    = array_slice($result, 0, 2);
            $other_cards  = array_slice($result, 2);

            echo '<div class="sotk-row sotk-row-top">';
            foreach ($top_cards as $row) {
                $active = ($row->id == $id) ? 'active' : '';
                ?>
                <div class="sotk-card <?=$active?>" id="card-<?=$row->id?>" onclick="selectSotk(<?=$row->id?>)">
                    <div class="sotk-icon"><i class="fa fa-users"></i></div>
                    <div class="sotk-card-title"><?=$row->nama?></div>
                </div>
                <?php
            }
            echo '</div>';

            $chunks = array_chunk($other_cards, 5);
            foreach ($chunks as $chunk) {
                echo '<div class="sotk-row sotk-row-normal">';
                foreach ($chunk as $row) {
                    $active = ($row->id == $id) ? 'active' : '';
                    ?>
                    <div class="sotk-card <?=$active?>" id="card-<?=$row->id?>" onclick="selectSotk(<?=$row->id?>)">
                        <div class="sotk-icon"><i class="fa fa-users"></i></div>
                        <div class="sotk-card-title"><?=$row->nama?></div>
                    </div>
                    <?php
                }
                echo '</div>';
            }
        }
        ?>
    </div>
</div>

<div id="sotk-detail-view" style="display: none;">
    <div style="margin-bottom: 20px;">
        <button type="button" class="btn btn-secondary waves-effect" onclick="backToList()">
            <i class="fa fa-arrow-left me-2"></i> Kembali
        </button>
    </div>
    <div id="load-detail"></div>
</div>

<script>
    function loadDetailStruktur(id) {
        $.ajax({
            type: "POST",
            url: "<?php echo site_url(); ?>ewai/sotk/struktur_organisasi_detail",
            data: { id: id },
            success: function(res) {
                $('#load-detail').html(res);
                $('#sotk-list-view').slideUp(300);
                $('#sotk-detail-view').slideDown(300);
            },
            error: function(xhr, status, error) {
                $('#load-detail').html('<div class="alert alert-danger">Error loading data: ' + error + '</div>');
            }
        });
    }

    function selectSotk(id) {
        $('.sotk-card').removeClass('active');
        $('#card-' + id).addClass('active');
        loadDetailStruktur(id);
    }

    function backToList() {
        $('#sotk-detail-view').slideUp(300);
        $('#sotk-list-view').slideDown(300);
    }
</script>
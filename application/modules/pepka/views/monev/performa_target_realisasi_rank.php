<div class="card mb-2 text-white ffSystemUi h4 fw800" style="background:#18324e;">
    <table class="table mb-0">
        <tr>
            <td class="border-0" align="center" width="33%">Unit Kerja Eselon I</td>
            <td class="border-0" align="center" width="33%">Avg Skor</td>
            <td class="border-0" align="center" width="33%">Standing</td>
        </tr>
    </table>
</div>
<?php
if ($data) {
    for ($i=0; $i < COUNT($data); $i++) { 
        $standing = $i + 1;

        if ($standing == '1') {
            $bg_card = '#a89177';
        } else if ($standing == '2') {
            $bg_card = '#d1bb9e';
        } else if ($standing == '3') {
            $bg_card = '#ead8c0';
        } else if ($standing == '4') {
            $bg_card = '#fff2e0';
        } else if ($standing == '5') {
            $bg_card = '#fef7e3';
        } else if ($standing == '6') {
            $bg_card = '#b7bbc4';
        } else if ($standing == '7' || $standing == '8') {
            $bg_card = '#d2d3d9';
        } else {
            $bg_card = '#d2d3d9';
        }
        ?>
        <div class="card mb-2 ffSystemUi h4 fw800" style="background:<?=$bg_card?>;">
            <table class="table mb-0">
                <tr>
                    <td class="border-0 align-middle" align="center" width="33%"><?=$data[$i]['unit_kerja']?></td>
                    <td class="border-0 align-middle" align="center" width="33%"><?=$data[$i]['skor']?></td>
                    <td class="border-0 align-middle" align="center" width="33%">
                        <?php
                        if ($standing == '1') {
                            ?>
                            <div class="quiz-medal">
                                <div class="quiz-medal__circle quiz-medal__circle--gold">
                                    <span><?=$standing?></span>
                                </div>
                                <div class="quiz-medal__ribbon quiz-medal__ribbon--left"></div>
                                <div class="quiz-medal__ribbon quiz-medal__ribbon--right"></div>
                            </div>
                            <?php
                        } else if ($standing == '2') {
                            ?>
                            <div class="quiz-medal">
                                <div class="quiz-medal__circle quiz-medal__circle--silver">
                                    <span><?=$standing?></span>
                                </div>
                                <div class="quiz-medal__ribbon quiz-medal__ribbon--left"></div>
                                <div class="quiz-medal__ribbon quiz-medal__ribbon--right"></div>
                            </div>
                            <?php
                        } else if ($standing == '3') {
                            ?>
                            <div class="quiz-medal">
                                <div class="quiz-medal__circle quiz-medal__circle--bronze">
                                    <span><?=$standing?></span>
                                </div>
                                <div class="quiz-medal__ribbon quiz-medal__ribbon--left"></div>
                                <div class="quiz-medal__ribbon quiz-medal__ribbon--right"></div>
                            </div>
                            <?php
                        } else {
                            ?>
                            <div class="quiz-medal">
                                <div class="quiz-medal__circle quiz-medal__circle--other">
                                    <span><?=$standing?></span>
                                </div>
                            </div>
                            <?php
                        }
                        ?>
                    </td>
                </tr>
            </table>
        </div>
        <?php
    }
}
?>
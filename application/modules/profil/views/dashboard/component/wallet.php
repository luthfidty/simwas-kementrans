<h3 class="ffSystemUi text-center fw800 mb-0">
    <span id="wallet-hide">
        <i class="fa fa-circle mr-2" style="font-size:18px;"></i>
        <i class="fa fa-circle mr-2" style="font-size:18px;"></i>
        <i class="fa fa-circle mr-2" style="font-size:18px;"></i>
        <i class="fa fa-circle mr-2" style="font-size:18px;"></i>
        <i class="fa fa-circle mr-2" style="font-size:18px;"></i>
        <i class="fa fa-circle mr-2" style="font-size:18px;"></i>
    </span>
    <span class="dnone" id="wallet-show" style="color:#ffeb3b;">Rp. <?=rupiah2($nominal_wallet->jumlah)?></span> 
    <i class="fa fa-eye ml-3 cpointer dnone" id="hide-money" title="Sembunyikan Wallet"></i><i class="fa fa-eye-slash ml-3 cpointer" id="show-money" title="Tampilkan Wallet"></i>
</h3>
<div id="wallet-component" class="dnone">
    <ul class="list-group list-group-unbordered ffRoboto fs14 mb-0 mt-3">
        <?php
        if ($bulan != '12') {
            ?>
            <li class="list-group-item bg-transparent py-2">
                <b>Proses Bayar</b> <a class="float-right">Rp. <?=rupiah2($belum_bayar->jumlah)?></a>
            </li>
            <?php
        }
        ?>
        <li class="list-group-item bg-transparent py-2">
            <b>Sudah Dibayar</b> <a class="float-right">Rp. <?=rupiah2($sudah_bayar->jumlah)?></a>
        </li>
    </ul>
    <hr class="hr-dash text-white my-0">
    <ul class="list-group list-group-unbordered ffRoboto fs14 mb-0 mt-0">
        <li class="list-group-item bg-transparent py-2">
            <b>Uang Harian</b> <a class="float-right">Rp. <?=rupiah2($uang_harian->jumlah)?></a>
        </li>
        <li class="list-group-item bg-transparent py-2">
            <b>Biaya Transportasi</b> <a class="float-right">Rp. <?=rupiah2($biaya_transportasi->jumlah)?></a>
        </li>
        <li class="list-group-item bg-transparent py-2">
            <b>Biaya Penginapan</b> <a class="float-right">Rp. <?=rupiah2($biaya_penginapan->jumlah)?></a>
        </li>
    </ul>
</div>

<script type="text/javascript">
    $(document).ready(function () {
        var value = $('#show-money-val').val();
        if (value == 1) {
            $('#wallet-show').show();
            $('#wallet-hide').hide();
            $('#show-money').hide();
            $('#hide-money').show();
            $('#wallet-component').slideDown();
        } else {
            $('#wallet-show').hide();
            $('#wallet-hide').show();
            $('#show-money').show();
            $('#hide-money').hide();
            $('#wallet-component').slideUp();
        }

        $('#show-money').on('click', function() {
            $('#wallet-show').show();
            $('#wallet-hide').hide();
            $('#show-money').hide();
            $('#hide-money').show();
            $('#wallet-component').slideDown();
            $('#show-money-val').val(1);
		});

        $('#hide-money').on('click', function() {
            $('#wallet-show').hide();
            $('#wallet-hide').show();
            $('#show-money').show();
            $('#hide-money').hide();
            $('#wallet-component').slideUp();
            $('#show-money-val').val(0);
		});
    });
</script>
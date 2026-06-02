<table class="table table-sm table-hover table-bordered mb-0">
    <thead style="background: #e9e9e9;">
        <tr>
            <th class="text-center" rowspan="2" style="vertical-align: middle;">Status</th>
            <th class="text-center" colspan="2">Perjadin</th>
            <th class="text-center" colspan="2">Paket Meeting</th>
            <th class="text-center" colspan="2">Narsum</th>
            <th class="text-center" colspan="2">Non Perjadin</th>
            <th class="text-center" colspan="2">Belanja Pegawai</th>
            <th class="text-center" colspan="2">Kontraktual</th>
            <th class="text-center" colspan="2">Honor SK</th>
            <th class="text-center bg-success" colspan="2">Total</th>
        </tr>
        <tr>
            <th class="text-center" width="1%">Jml</th>
            <th class="text-center" width="7%">Total</th>
            <th class="text-center" width="1%">Jml</th>
            <th class="text-center" width="7%">Total</th>
            <th class="text-center" width="1%">Jml</th>
            <th class="text-center" width="7%">Total</th>
            <th class="text-center" width="1%">Jml</th>
            <th class="text-center" width="7%">Total</th>
            <th class="text-center" width="1%">Jml</th>
            <th class="text-center" width="7%">Total</th>
            <th class="text-center" width="1%">Jml</th>
            <th class="text-center" width="7%">Total</th>
            <th class="text-center" width="1%">Jml</th>
            <th class="text-center" width="7%">Total</th>
            <th class="text-center bg-success" width="1%">Jml</th>
            <th class="text-center bg-success" width="7%">Total</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>Belum Terbit SPD</td>
            <td align="center">
                <span class="<?php if($perjadin_belum_terbit_spd->total_pengajuan > 0) { echo 'fw800 text-success open-belum-terbit-spd'; } ?>" data-id="0"><?=rupiah2($perjadin_belum_terbit_spd->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($perjadin_belum_terbit_spd->total_nominal > 0) { echo 'fw800 text-success open-belum-terbit-spd'; } ?>" data-id="0"><?=rupiah2($perjadin_belum_terbit_spd->total_nominal)?></span>
            </td>
            <td align="center">0</td>
            <td align="right">0</td>
            <td align="center">0</td>
            <td align="right">0</td>
            <td align="center">0</td>
            <td align="right">0</td>
            <td align="center">0</td>
            <td align="right">0</td>
            <td align="center">0</td>
            <td align="right">0</td>
            <td align="center">0</td>
            <td align="right">0</td>
            <?php
                $jml_total = $perjadin_belum_terbit_spd->total_pengajuan;
                $nominal_total = $perjadin_belum_terbit_spd->total_nominal;
            ?>
            <td align="center" class="fw800" style="background:#f6fff5;"><?=rupiah2($jml_total)?></td>
            <td align="right" class="fw800" style="background:#f6fff5;"><?=rupiah2($nominal_total)?></td>
        </tr>
        <tr>
            <td>Belum Buat SPJ</td>
            <td align="center">
                <span class="<?php if($perjadin_belum_buat_spj->total_pengajuan > 0) { echo 'fw800 text-success open-belum-buat-spj'; } ?>" data-id="1"><?=rupiah2($perjadin_belum_buat_spj->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($perjadin_belum_buat_spj->total_nominal > 0) { echo 'fw800 text-success open-belum-buat-spj'; } ?>" data-id="1"><?=rupiah2($perjadin_belum_buat_spj->total_nominal)?></span>
            </td>
            <td align="center">0</td>
            <td align="right">0</td>
            <td align="center">0</td>
            <td align="right">0</td>
            <td align="center">0</td>
            <td align="right">0</td>
            <td align="center">0</td>
            <td align="right">0</td>
            <td align="center">0</td>
            <td align="right">0</td>
            <td align="center">0</td>
            <td align="right">0</td>
            <?php
                $jml_total = $perjadin_belum_buat_spj->total_pengajuan;
                $nominal_total = $perjadin_belum_buat_spj->total_nominal;
            ?>
            <td align="center" class="fw800" style="background:#f6fff5;"><?=rupiah2($jml_total)?></td>
            <td align="right" class="fw800" style="background:#f6fff5;"><?=rupiah2($nominal_total)?></td>
        </tr>
        <tr>
            <td>Belum Diajukan</td>
            <td align="center">
                <span class="<?php if($perjadin_belum_diajukan->total_pengajuan > 0) { echo 'fw800 text-success open-perjadin'; } ?>" data-id="0"><?=rupiah2($perjadin_belum_diajukan->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($perjadin_belum_diajukan->total_nominal > 0) { echo 'fw800 text-success open-perjadin'; } ?>" data-id="0"><?=rupiah2($perjadin_belum_diajukan->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($paket_meeting_belum_diajukan->total_pengajuan > 0) { echo 'fw800 text-success open-paket-meeting'; } ?>" data-id="0"><?=rupiah2($paket_meeting_belum_diajukan->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($paket_meeting_belum_diajukan->total_nominal > 0) { echo 'fw800 text-success open-paket-meeting'; } ?>" data-id="0"><?=rupiah2($paket_meeting_belum_diajukan->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($narsum_belum_diajukan->total_pengajuan > 0) { echo 'fw800 text-success open-narsum'; } ?>" data-id="0"><?=rupiah2($narsum_belum_diajukan->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($narsum_belum_diajukan->total_nominal > 0) { echo 'fw800 text-success open-narsum'; } ?>" data-id="0"><?=rupiah2($narsum_belum_diajukan->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($nonperjadin_belum_diajukan->total_pengajuan > 0) { echo 'fw800 text-success open-nonperjadin'; } ?>" data-id="0"><?=rupiah2($nonperjadin_belum_diajukan->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($nonperjadin_belum_diajukan->total_nominal > 0) { echo 'fw800 text-success open-nonperjadin'; } ?>" data-id="0"><?=rupiah2($nonperjadin_belum_diajukan->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($belanja_pegawai_belum_diajukan->total_pengajuan > 0) { echo 'fw800 text-success open-belanja-pegawai'; } ?>" data-id="0"><?=rupiah2($belanja_pegawai_belum_diajukan->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($belanja_pegawai_belum_diajukan->total_nominal > 0) { echo 'fw800 text-success open-belanja-pegawai'; } ?>" data-id="0"><?=rupiah2($belanja_pegawai_belum_diajukan->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($kontraktual_belum_diajukan->total_pengajuan > 0) { echo 'fw800 text-success open-kontraktual'; } ?>" data-id="0"><?=rupiah2($kontraktual_belum_diajukan->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($kontraktual_belum_diajukan->total_nominal > 0) { echo 'fw800 text-success open-kontraktual'; } ?>" data-id="0"><?=rupiah2($kontraktual_belum_diajukan->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($sk_belum_diajukan->total_pengajuan > 0) { echo 'fw800 text-success open-sk'; } ?>" data-id="0"><?=rupiah2($sk_belum_diajukan->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($sk_belum_diajukan->total_nominal > 0) { echo 'fw800 text-success open-sk'; } ?>" data-id="0"><?=rupiah2($sk_belum_diajukan->total_nominal)?></span>
            </td>
            <?php
                $jml_total = $perjadin_belum_diajukan->total_pengajuan + $paket_meeting_belum_diajukan->total_pengajuan + $narsum_belum_diajukan->total_pengajuan + $nonperjadin_belum_diajukan->total_pengajuan + $belanja_pegawai_belum_diajukan->total_pengajuan + $kontraktual_belum_diajukan->total_pengajuan + $sk_belum_diajukan->total_pengajuan;
                $nominal_total = $perjadin_belum_diajukan->total_nominal + $paket_meeting_belum_diajukan->total_nominal + $narsum_belum_diajukan->total_nominal + $nonperjadin_belum_diajukan->total_nominal + $belanja_pegawai_belum_diajukan->total_nominal + $kontraktual_belum_diajukan->total_nominal + $sk_belum_diajukan->total_nominal;
            ?>
            <td align="center" class="fw800" style="background:#f6fff5;"><?=rupiah2($jml_total)?></td>
            <td align="right" class="fw800" style="background:#f6fff5;"><?=rupiah2($nominal_total)?></td>
        </tr>
        <tr>
            <td>Menunggu Persetujuan PPK</td>
            <td align="center">
                <span class="<?php if($perjadin_menunggu_ppk->total_pengajuan > 0) { echo 'fw800 text-success open-perjadin'; } ?>" data-id="1"><?=rupiah2($perjadin_menunggu_ppk->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($perjadin_menunggu_ppk->total_nominal > 0) { echo 'fw800 text-success open-perjadin'; } ?>" data-id="1"><?=rupiah2($perjadin_menunggu_ppk->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($paket_meeting_menunggu_ppk->total_pengajuan > 0) { echo 'fw800 text-success open-paket-meeting'; } ?>" data-id="1"><?=rupiah2($paket_meeting_menunggu_ppk->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($paket_meeting_menunggu_ppk->total_nominal > 0) { echo 'fw800 text-success open-paket-meeting'; } ?>" data-id="1"><?=rupiah2($paket_meeting_menunggu_ppk->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($narsum_menunggu_ppk->total_pengajuan > 0) { echo 'fw800 text-success open-narsum'; } ?>" data-id="1"><?=rupiah2($narsum_menunggu_ppk->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($narsum_menunggu_ppk->total_nominal > 0) { echo 'fw800 text-success open-narsum'; } ?>" data-id="1"><?=rupiah2($narsum_menunggu_ppk->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($nonperjadin_menunggu_ppk->total_pengajuan > 0) { echo 'fw800 text-success open-nonperjadin'; } ?>" data-id="1"><?=rupiah2($nonperjadin_menunggu_ppk->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($nonperjadin_menunggu_ppk->total_nominal > 0) { echo 'fw800 text-success open-nonperjadin'; } ?>" data-id="1"><?=rupiah2($nonperjadin_menunggu_ppk->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($belanja_pegawai_menunggu_ppk->total_pengajuan > 0) { echo 'fw800 text-success open-belanja-pegawai'; } ?>" data-id="1"><?=rupiah2($belanja_pegawai_menunggu_ppk->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($belanja_pegawai_menunggu_ppk->total_nominal > 0) { echo 'fw800 text-success open-belanja-pegawai'; } ?>" data-id="1"><?=rupiah2($belanja_pegawai_menunggu_ppk->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($kontraktual_menunggu_ppk->total_pengajuan > 0) { echo 'fw800 text-success open-kontraktual'; } ?>" data-id="1"><?=rupiah2($kontraktual_menunggu_ppk->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($kontraktual_menunggu_ppk->total_nominal > 0) { echo 'fw800 text-success open-kontraktual'; } ?>" data-id="1"><?=rupiah2($kontraktual_menunggu_ppk->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($sk_menunggu_ppk->total_pengajuan > 0) { echo 'fw800 text-success open-sk'; } ?>" data-id="1"><?=rupiah2($sk_menunggu_ppk->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($sk_menunggu_ppk->total_nominal > 0) { echo 'fw800 text-success open-sk'; } ?>" data-id="1"><?=rupiah2($sk_menunggu_ppk->total_nominal)?></span>
            </td>
            <?php
                $jml_total = $perjadin_menunggu_ppk->total_pengajuan + $paket_meeting_menunggu_ppk->total_pengajuan + $narsum_menunggu_ppk->total_pengajuan + $nonperjadin_menunggu_ppk->total_pengajuan + $belanja_pegawai_menunggu_ppk->total_pengajuan + $kontraktual_menunggu_ppk->total_pengajuan + $sk_menunggu_ppk->total_pengajuan;
                $nominal_total = $perjadin_menunggu_ppk->total_nominal + $paket_meeting_menunggu_ppk->total_nominal + $narsum_menunggu_ppk->total_nominal + $nonperjadin_menunggu_ppk->total_nominal + $belanja_pegawai_menunggu_ppk->total_nominal + $kontraktual_menunggu_ppk->total_nominal + $sk_menunggu_ppk->total_nominal;
            ?>
            <td align="center" class="fw800" style="background:#f6fff5;"><?=rupiah2($jml_total)?></td>
            <td align="right" class="fw800" style="background:#f6fff5;"><?=rupiah2($nominal_total)?></td>
        </tr>
        <tr>
            <td>Dikembalikan PPK</td>
            <td align="center">
                <span class="<?php if($perjadin_dikembalikan_ppk->total_pengajuan > 0) { echo 'fw800 text-success open-perjadin'; } ?>" data-id="4"><?=rupiah2($perjadin_dikembalikan_ppk->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($perjadin_dikembalikan_ppk->total_nominal > 0) { echo 'fw800 text-success open-perjadin'; } ?>" data-id="4"><?=rupiah2($perjadin_dikembalikan_ppk->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($paket_meeting_dikembalikan_ppk->total_pengajuan > 0) { echo 'fw800 text-success open-paket-meeting'; } ?>" data-id="4"><?=rupiah2($paket_meeting_dikembalikan_ppk->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($paket_meeting_dikembalikan_ppk->total_nominal > 0) { echo 'fw800 text-success open-paket-meeting'; } ?>" data-id="4"><?=rupiah2($paket_meeting_dikembalikan_ppk->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($narsum_dikembalikan_ppk->total_pengajuan > 0) { echo 'fw800 text-success open-narsum'; } ?>" data-id="4"><?=rupiah2($narsum_dikembalikan_ppk->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($narsum_dikembalikan_ppk->total_nominal > 0) { echo 'fw800 text-success open-narsum'; } ?>" data-id="4"><?=rupiah2($narsum_dikembalikan_ppk->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($nonperjadin_dikembalikan_ppk->total_pengajuan > 0) { echo 'fw800 text-success open-nonperjadin'; } ?>" data-id="4"><?=rupiah2($nonperjadin_dikembalikan_ppk->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($nonperjadin_dikembalikan_ppk->total_nominal > 0) { echo 'fw800 text-success open-nonperjadin'; } ?>" data-id="4"><?=rupiah2($nonperjadin_dikembalikan_ppk->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($belanja_pegawai_dikembalikan_ppk->total_pengajuan > 0) { echo 'fw800 text-success open-belanja-pegawai'; } ?>" data-id="4"><?=rupiah2($belanja_pegawai_dikembalikan_ppk->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($belanja_pegawai_dikembalikan_ppk->total_nominal > 0) { echo 'fw800 text-success open-belanja-pegawai'; } ?>" data-id="4"><?=rupiah2($belanja_pegawai_dikembalikan_ppk->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($kontraktual_dikembalikan_ppk->total_pengajuan > 0) { echo 'fw800 text-success open-kontraktual'; } ?>" data-id="4"><?=rupiah2($kontraktual_dikembalikan_ppk->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($kontraktual_dikembalikan_ppk->total_nominal > 0) { echo 'fw800 text-success open-kontraktual'; } ?>" data-id="4"><?=rupiah2($kontraktual_dikembalikan_ppk->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($sk_dikembalikan_ppk->total_pengajuan > 0) { echo 'fw800 text-success open-sk'; } ?>" data-id="4"><?=rupiah2($sk_dikembalikan_ppk->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($sk_dikembalikan_ppk->total_nominal > 0) { echo 'fw800 text-success open-sk'; } ?>" data-id="4" data-status="Dikembalikan PPK"><?=rupiah2($sk_dikembalikan_ppk->total_nominal)?></span>
            </td>
            <?php
                $jml_total = $perjadin_dikembalikan_ppk->total_pengajuan + $paket_meeting_dikembalikan_ppk->total_pengajuan + $narsum_dikembalikan_ppk->total_pengajuan + $nonperjadin_dikembalikan_ppk->total_pengajuan + $belanja_pegawai_dikembalikan_ppk->total_pengajuan + $kontraktual_dikembalikan_ppk->total_pengajuan + $sk_dikembalikan_ppk->total_pengajuan;
                $nominal_total = $perjadin_dikembalikan_ppk->total_nominal + $paket_meeting_dikembalikan_ppk->total_nominal + $narsum_dikembalikan_ppk->total_nominal + $nonperjadin_dikembalikan_ppk->total_nominal + $belanja_pegawai_dikembalikan_ppk->total_nominal + $kontraktual_dikembalikan_ppk->total_nominal + $sk_dikembalikan_ppk->total_nominal;
            ?>
            <td align="center" class="fw800" style="background:#f6fff5;"><?=rupiah2($jml_total)?></td>
            <td align="right" class="fw800" style="background:#f6fff5;"><?=rupiah2($nominal_total)?></td>
        </tr>
        <tr>
            <td>Diterima PPK</td>
            <td align="center">
                <span class="<?php if($perjadin_diterima_ppk->total_pengajuan > 0) { echo 'fw800 text-success open-perjadin'; } ?>" data-id="2"><?=rupiah2($perjadin_diterima_ppk->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($perjadin_diterima_ppk->total_nominal > 0) { echo 'fw800 text-success open-perjadin'; } ?>" data-id="2"><?=rupiah2($perjadin_diterima_ppk->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($paket_meeting_diterima_ppk->total_pengajuan > 0) { echo 'fw800 text-success open-paket-meeting'; } ?>" data-id="2"><?=rupiah2($paket_meeting_diterima_ppk->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($paket_meeting_diterima_ppk->total_nominal > 0) { echo 'fw800 text-success open-paket-meeting'; } ?>" data-id="2"><?=rupiah2($paket_meeting_diterima_ppk->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($narsum_diterima_ppk->total_pengajuan > 0) { echo 'fw800 text-success open-narsum'; } ?>" data-id="2"><?=rupiah2($narsum_diterima_ppk->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($narsum_diterima_ppk->total_nominal > 0) { echo 'fw800 text-success open-narsum'; } ?>" data-id="2"><?=rupiah2($narsum_diterima_ppk->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($nonperjadin_diterima_ppk->total_pengajuan > 0) { echo 'fw800 text-success open-nonperjadin'; } ?>" data-id="2"><?=rupiah2($nonperjadin_diterima_ppk->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($nonperjadin_diterima_ppk->total_nominal > 0) { echo 'fw800 text-success open-nonperjadin'; } ?>" data-id="2"><?=rupiah2($nonperjadin_diterima_ppk->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($belanja_pegawai_diterima_ppk->total_pengajuan > 0) { echo 'fw800 text-success open-belanja-pegawai'; } ?>" data-id="2"><?=rupiah2($belanja_pegawai_diterima_ppk->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($belanja_pegawai_diterima_ppk->total_nominal > 0) { echo 'fw800 text-success open-belanja-pegawai'; } ?>" data-id="2"><?=rupiah2($belanja_pegawai_diterima_ppk->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($kontraktual_diterima_ppk->total_pengajuan > 0) { echo 'fw800 text-success open-kontraktual'; } ?>" data-id="2"><?=rupiah2($kontraktual_diterima_ppk->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($kontraktual_diterima_ppk->total_nominal > 0) { echo 'fw800 text-success open-kontraktual'; } ?>" data-id="2"><?=rupiah2($kontraktual_diterima_ppk->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($sk_diterima_ppk->total_pengajuan > 0) { echo 'fw800 text-success open-sk'; } ?>" data-id="2"><?=rupiah2($sk_diterima_ppk->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($sk_diterima_ppk->total_nominal > 0) { echo 'fw800 text-success open-sk'; } ?>" data-id="2"><?=rupiah2($sk_diterima_ppk->total_nominal)?></span>
            </td>
            <?php
                $jml_total = $perjadin_diterima_ppk->total_pengajuan + $paket_meeting_diterima_ppk->total_pengajuan + $narsum_diterima_ppk->total_pengajuan + $nonperjadin_diterima_ppk->total_pengajuan + $belanja_pegawai_diterima_ppk->total_pengajuan + $kontraktual_diterima_ppk->total_pengajuan + $sk_diterima_ppk->total_pengajuan;
                $nominal_total = $perjadin_diterima_ppk->total_nominal + $paket_meeting_diterima_ppk->total_nominal + $narsum_diterima_ppk->total_nominal + $nonperjadin_diterima_ppk->total_nominal + $belanja_pegawai_diterima_ppk->total_nominal + $kontraktual_diterima_ppk->total_nominal + $sk_diterima_ppk->total_nominal;
            ?>
            <td align="center" class="fw800" style="background:#f6fff5;"><?=rupiah2($jml_total)?></td>
            <td align="right" class="fw800" style="background:#f6fff5;"><?=rupiah2($nominal_total)?></td>
        </tr>
        <tr>
            <td>Menunggu Persetujuan Bendahara</td>
            <td align="center">
                <span class="<?php if($perjadin_menunggu_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-perjadin'; } ?>" data-id="3"><?=rupiah2($perjadin_menunggu_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($perjadin_menunggu_bendahara->total_nominal > 0) { echo 'fw800 text-success open-perjadin'; } ?>" data-id="3"><?=rupiah2($perjadin_menunggu_bendahara->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($paket_meeting_menunggu_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-paket-meeting'; } ?>" data-id="3"><?=rupiah2($paket_meeting_menunggu_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($paket_meeting_menunggu_bendahara->total_nominal > 0) { echo 'fw800 text-success open-paket-meeting'; } ?>" data-id="3"><?=rupiah2($paket_meeting_menunggu_bendahara->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($narsum_menunggu_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-narsum'; } ?>" data-id="3"><?=rupiah2($narsum_menunggu_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($narsum_menunggu_bendahara->total_nominal > 0) { echo 'fw800 text-success open-narsum'; } ?>" data-id="3"><?=rupiah2($narsum_menunggu_bendahara->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($nonperjadin_menunggu_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-nonperjadin'; } ?>" data-id="3"><?=rupiah2($nonperjadin_menunggu_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($nonperjadin_menunggu_bendahara->total_nominal > 0) { echo 'fw800 text-success open-nonperjadin'; } ?>" data-id="3"><?=rupiah2($nonperjadin_menunggu_bendahara->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($belanja_pegawai_menunggu_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-belanja-pegawai'; } ?>" data-id="3"><?=rupiah2($belanja_pegawai_menunggu_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($belanja_pegawai_menunggu_bendahara->total_nominal > 0) { echo 'fw800 text-success open-belanja-pegawai'; } ?>" data-id="3"><?=rupiah2($belanja_pegawai_menunggu_bendahara->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($kontraktual_menunggu_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-kontraktual'; } ?>" data-id="3"><?=rupiah2($kontraktual_menunggu_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($kontraktual_menunggu_bendahara->total_nominal > 0) { echo 'fw800 text-success open-kontraktual'; } ?>" data-id="3"><?=rupiah2($kontraktual_menunggu_bendahara->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($sk_menunggu_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-sk'; } ?>" data-id="3"><?=rupiah2($sk_menunggu_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($sk_menunggu_bendahara->total_nominal > 0) { echo 'fw800 text-success open-sk'; } ?>" data-id="3"><?=rupiah2($sk_menunggu_bendahara->total_nominal)?></span>
            </td>
            <?php
                $jml_total = $perjadin_menunggu_bendahara->total_pengajuan + $paket_meeting_menunggu_bendahara->total_pengajuan + $narsum_menunggu_bendahara->total_pengajuan + $nonperjadin_menunggu_bendahara->total_pengajuan + $belanja_pegawai_menunggu_bendahara->total_pengajuan + $kontraktual_menunggu_bendahara->total_pengajuan + $sk_menunggu_bendahara->total_pengajuan;
                $nominal_total = $perjadin_menunggu_bendahara->total_nominal + $paket_meeting_menunggu_bendahara->total_nominal + $narsum_menunggu_bendahara->total_nominal + $nonperjadin_menunggu_bendahara->total_nominal + $belanja_pegawai_menunggu_bendahara->total_nominal + $kontraktual_menunggu_bendahara->total_nominal + $sk_menunggu_bendahara->total_nominal;
            ?>
            <td align="center" class="fw800" style="background:#f6fff5;"><?=rupiah2($jml_total)?></td>
            <td align="right" class="fw800" style="background:#f6fff5;"><?=rupiah2($nominal_total)?></td>
        </tr>
        <tr>
            <td>Dikembalikan Bendahara</td>
            <td align="center">
                <span class="<?php if($perjadin_dikembalikan_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-perjadin'; } ?>" data-id="7"><?=rupiah2($perjadin_dikembalikan_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($perjadin_dikembalikan_bendahara->total_nominal > 0) { echo 'fw800 text-success open-perjadin'; } ?>" data-id="7"><?=rupiah2($perjadin_dikembalikan_bendahara->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($paket_meeting_dikembalikan_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-paket-meeting'; } ?>" data-id="7"><?=rupiah2($paket_meeting_dikembalikan_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($paket_meeting_dikembalikan_bendahara->total_nominal > 0) { echo 'fw800 text-success open-paket-meeting'; } ?>" data-id="7"><?=rupiah2($paket_meeting_dikembalikan_bendahara->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($narsum_dikembalikan_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-narsum'; } ?>" data-id="7"><?=rupiah2($narsum_dikembalikan_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($narsum_dikembalikan_bendahara->total_nominal > 0) { echo 'fw800 text-success open-narsum'; } ?>" data-id="7"><?=rupiah2($narsum_dikembalikan_bendahara->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($nonperjadin_dikembalikan_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-nonperjadin'; } ?>" data-id="7"><?=rupiah2($nonperjadin_dikembalikan_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($nonperjadin_dikembalikan_bendahara->total_nominal > 0) { echo 'fw800 text-success open-nonperjadin'; } ?>" data-id="7"><?=rupiah2($nonperjadin_dikembalikan_bendahara->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($belanja_pegawai_dikembalikan_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-belanja-pegawai'; } ?>" data-id="7"><?=rupiah2($belanja_pegawai_dikembalikan_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($belanja_pegawai_dikembalikan_bendahara->total_nominal > 0) { echo 'fw800 text-success open-belanja-pegawai'; } ?>" data-id="7"><?=rupiah2($belanja_pegawai_dikembalikan_bendahara->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($kontraktual_dikembalikan_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-kontraktual'; } ?>" data-id="7"><?=rupiah2($kontraktual_dikembalikan_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($kontraktual_dikembalikan_bendahara->total_nominal > 0) { echo 'fw800 text-success open-kontraktual'; } ?>" data-id="7"><?=rupiah2($kontraktual_dikembalikan_bendahara->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($sk_dikembalikan_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-sk'; } ?>" data-id="7"><?=rupiah2($sk_dikembalikan_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($sk_dikembalikan_bendahara->total_nominal > 0) { echo 'fw800 text-success open-sk'; } ?>" data-id="7"><?=rupiah2($sk_dikembalikan_bendahara->total_nominal)?></span>
            </td>
            <?php
                $jml_total = $perjadin_dikembalikan_bendahara->total_pengajuan + $paket_meeting_dikembalikan_bendahara->total_pengajuan + $narsum_dikembalikan_bendahara->total_pengajuan + $nonperjadin_dikembalikan_bendahara->total_pengajuan + $belanja_pegawai_dikembalikan_bendahara->total_pengajuan + $kontraktual_dikembalikan_bendahara->total_pengajuan + $sk_dikembalikan_bendahara->total_pengajuan;
                $nominal_total = $perjadin_dikembalikan_bendahara->total_nominal + $paket_meeting_dikembalikan_bendahara->total_nominal + $narsum_dikembalikan_bendahara->total_nominal + $nonperjadin_dikembalikan_bendahara->total_nominal + $belanja_pegawai_dikembalikan_bendahara->total_nominal + $kontraktual_dikembalikan_bendahara->total_nominal + $sk_dikembalikan_bendahara->total_nominal;
            ?>
            <td align="center" class="fw800" style="background:#f6fff5;"><?=rupiah2($jml_total)?></td>
            <td align="right" class="fw800" style="background:#f6fff5;"><?=rupiah2($nominal_total)?></td>
        </tr>
        <tr>
            <td>Proses Pembayaran</td>
            <td align="center">
                <span class="<?php if($perjadin_diproses_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-perjadin'; } ?>" data-id="5"><?=rupiah2($perjadin_diproses_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($perjadin_diproses_bendahara->total_nominal > 0) { echo 'fw800 text-success open-perjadin'; } ?>" data-id="5"><?=rupiah2($perjadin_diproses_bendahara->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($paket_meeting_diproses_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-paket-meeting'; } ?>" data-id="5"><?=rupiah2($paket_meeting_diproses_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($paket_meeting_diproses_bendahara->total_nominal > 0) { echo 'fw800 text-success open-paket-meeting'; } ?>" data-id="5"><?=rupiah2($paket_meeting_diproses_bendahara->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($narsum_diproses_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-narsum'; } ?>" data-id="5"><?=rupiah2($narsum_diproses_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($narsum_diproses_bendahara->total_nominal > 0) { echo 'fw800 text-success open-narsum'; } ?>" data-id="5"><?=rupiah2($narsum_diproses_bendahara->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($nonperjadin_diproses_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-nonperjadin'; } ?>" data-id="5"><?=rupiah2($nonperjadin_diproses_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($nonperjadin_diproses_bendahara->total_nominal > 0) { echo 'fw800 text-success open-nonperjadin'; } ?>" data-id="5"><?=rupiah2($nonperjadin_diproses_bendahara->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($belanja_pegawai_diproses_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-belanja-pegawai'; } ?>" data-id="5"><?=rupiah2($belanja_pegawai_diproses_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($belanja_pegawai_diproses_bendahara->total_nominal > 0) { echo 'fw800 text-success open-belanja-pegawai'; } ?>" data-id="5"><?=rupiah2($belanja_pegawai_diproses_bendahara->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($kontraktual_diproses_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-kontraktual'; } ?>" data-id="5"><?=rupiah2($kontraktual_diproses_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($kontraktual_diproses_bendahara->total_nominal > 0) { echo 'fw800 text-success open-kontraktual'; } ?>" data-id="5"><?=rupiah2($kontraktual_diproses_bendahara->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($sk_diproses_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-sk'; } ?>" data-id="5"><?=rupiah2($sk_diproses_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($sk_diproses_bendahara->total_nominal > 0) { echo 'fw800 text-success open-sk'; } ?>" data-id="5"><?=rupiah2($sk_diproses_bendahara->total_nominal)?></span>
            </td>
            <?php
                $jml_total = $perjadin_diproses_bendahara->total_pengajuan + $paket_meeting_diproses_bendahara->total_pengajuan + $narsum_diproses_bendahara->total_pengajuan + $nonperjadin_diproses_bendahara->total_pengajuan + $belanja_pegawai_diproses_bendahara->total_pengajuan + $kontraktual_diproses_bendahara->total_pengajuan + $sk_diproses_bendahara->total_pengajuan;
                $nominal_total = $perjadin_diproses_bendahara->total_nominal + $paket_meeting_diproses_bendahara->total_nominal + $narsum_diproses_bendahara->total_nominal + $nonperjadin_diproses_bendahara->total_nominal + $belanja_pegawai_diproses_bendahara->total_nominal + $kontraktual_diproses_bendahara->total_nominal + $sk_diproses_bendahara->total_nominal;
            ?>
            <td align="center" class="fw800" style="background:#f6fff5;"><?=rupiah2($jml_total)?></td>
            <td align="right" class="fw800" style="background:#f6fff5;"><?=rupiah2($nominal_total)?></td>
        </tr>
        <tr>
            <td>Telah Dibayar</td>
            <td align="center">
                <span class="<?php if($perjadin_dibayar_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-perjadin'; } ?>" data-id="6"><?=rupiah2($perjadin_dibayar_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($perjadin_dibayar_bendahara->total_nominal > 0) { echo 'fw800 text-success open-perjadin'; } ?>" data-id="6"><?=rupiah2($perjadin_dibayar_bendahara->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($paket_meeting_dibayar_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-paket-meeting'; } ?>" data-id="6"><?=rupiah2($paket_meeting_dibayar_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($paket_meeting_dibayar_bendahara->total_nominal > 0) { echo 'fw800 text-success open-paket-meeting'; } ?>" data-id="6"><?=rupiah2($paket_meeting_dibayar_bendahara->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($narsum_dibayar_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-narsum'; } ?>" data-id="6"><?=rupiah2($narsum_dibayar_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($narsum_dibayar_bendahara->total_nominal > 0) { echo 'fw800 text-success open-narsum'; } ?>" data-id="6"><?=rupiah2($narsum_dibayar_bendahara->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($nonperjadin_dibayar_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-nonperjadin'; } ?>" data-id="6"><?=rupiah2($nonperjadin_dibayar_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($nonperjadin_dibayar_bendahara->total_nominal > 0) { echo 'fw800 text-success open-nonperjadin'; } ?>" data-id="6"><?=rupiah2($nonperjadin_dibayar_bendahara->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($belanja_pegawai_dibayar_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-belanja-pegawai'; } ?>" data-id="6"><?=rupiah2($belanja_pegawai_dibayar_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($belanja_pegawai_dibayar_bendahara->total_nominal > 0) { echo 'fw800 text-success open-belanja-pegawai'; } ?>" data-id="6"><?=rupiah2($belanja_pegawai_dibayar_bendahara->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($kontraktual_dibayar_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-kontraktual'; } ?>" data-id="6"><?=rupiah2($kontraktual_dibayar_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($kontraktual_dibayar_bendahara->total_nominal > 0) { echo 'fw800 text-success open-kontraktual'; } ?>" data-id="6"><?=rupiah2($kontraktual_dibayar_bendahara->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($sk_dibayar_bendahara->total_pengajuan > 0) { echo 'fw800 text-success open-sk'; } ?>" data-id="6"><?=rupiah2($sk_dibayar_bendahara->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($sk_dibayar_bendahara->total_nominal > 0) { echo 'fw800 text-success open-sk'; } ?>" data-id="6"><?=rupiah2($sk_dibayar_bendahara->total_nominal)?></span>
            </td>
            <?php
                $jml_total = $perjadin_dibayar_bendahara->total_pengajuan + $paket_meeting_dibayar_bendahara->total_pengajuan + $narsum_dibayar_bendahara->total_pengajuan + $nonperjadin_dibayar_bendahara->total_pengajuan + $belanja_pegawai_dibayar_bendahara->total_pengajuan + $kontraktual_dibayar_bendahara->total_pengajuan + $sk_dibayar_bendahara->total_pengajuan;
                $nominal_total = $perjadin_dibayar_bendahara->total_nominal + $paket_meeting_dibayar_bendahara->total_nominal + $narsum_dibayar_bendahara->total_nominal + $nonperjadin_dibayar_bendahara->total_nominal + $belanja_pegawai_dibayar_bendahara->total_nominal + $kontraktual_dibayar_bendahara->total_nominal + $sk_dibayar_bendahara->total_nominal;
            ?>
            <td align="center" class="fw800" style="background:#f6fff5;"><?=rupiah2($jml_total)?></td>
            <td align="right" class="fw800" style="background:#f6fff5;"><?=rupiah2($nominal_total)?></td>
        </tr>
        <tr>
            <td>SPP</td>
            <td align="center">
                <span class="<?php if($perjadin_spp->total_pengajuan > 0) { echo 'fw800 text-success open-spp-perjadin'; } ?>" data-id="spp"><?=rupiah2($perjadin_spp->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($perjadin_spp->total_nominal > 0) { echo 'fw800 text-success open-spp-perjadin'; } ?>" data-id="spp"><?=rupiah2($perjadin_spp->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($paket_meeting_spp->total_pengajuan > 0) { echo 'fw800 text-success open-spp-paket-meeting'; } ?>" data-id="spp"><?=rupiah2($paket_meeting_spp->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($paket_meeting_spp->total_nominal > 0) { echo 'fw800 text-success open-spp-paket-meeting'; } ?>" data-id="spp"><?=rupiah2($paket_meeting_spp->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($narsum_spp->total_pengajuan > 0) { echo 'fw800 text-success open-spp-narsum'; } ?>" data-id="spp"><?=rupiah2($narsum_spp->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($narsum_spp->total_nominal > 0) { echo 'fw800 text-success open-spp-narsum'; } ?>" data-id="spp"><?=rupiah2($narsum_spp->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($nonperjadin_spp->total_pengajuan > 0) { echo 'fw800 text-success open-spp-nonperjadin'; } ?>" data-id="spp"><?=rupiah2($nonperjadin_spp->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($nonperjadin_spp->total_nominal > 0) { echo 'fw800 text-success open-spp-nonperjadin'; } ?>" data-id="spp"><?=rupiah2($nonperjadin_spp->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($belanja_pegawai_spp->total_pengajuan > 0) { echo 'fw800 text-success open-spp-belanja-pegawai'; } ?>" data-id="spp"><?=rupiah2($belanja_pegawai_spp->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($belanja_pegawai_spp->total_nominal > 0) { echo 'fw800 text-success open-spp-belanja-pegawai'; } ?>" data-id="spp"><?=rupiah2($belanja_pegawai_spp->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($kontraktual_spp->total_pengajuan > 0) { echo 'fw800 text-success open-spp-kontraktual'; } ?>" data-id="spp"><?=rupiah2($kontraktual_spp->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($kontraktual_spp->total_nominal > 0) { echo 'fw800 text-success open-spp-kontraktual'; } ?>" data-id="spp"><?=rupiah2($kontraktual_spp->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($sk_spp->total_pengajuan > 0) { echo 'fw800 text-success open-spp-sk'; } ?>" data-id="spp"><?=rupiah2($sk_spp->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($sk_spp->total_nominal > 0) { echo 'fw800 text-success open-spp-sk'; } ?>" data-id="spp"><?=rupiah2($sk_spp->total_nominal)?></span>
            </td>
            <?php
                $jml_total = $perjadin_spp->total_pengajuan + $paket_meeting_spp->total_pengajuan + $narsum_spp->total_pengajuan + $nonperjadin_spp->total_pengajuan + $belanja_pegawai_spp->total_pengajuan + $kontraktual_spp->total_pengajuan + $sk_spp->total_pengajuan;
                $nominal_total = $perjadin_spp->total_nominal + $paket_meeting_spp->total_nominal + $narsum_spp->total_nominal + $nonperjadin_spp->total_nominal + $belanja_pegawai_spp->total_nominal + $kontraktual_spp->total_nominal + $sk_spp->total_nominal;
            ?>
            <td align="center" class="fw800" style="background:#f6fff5;"><?=rupiah2($jml_total)?></td>
            <td align="right" class="fw800" style="background:#f6fff5;"><?=rupiah2($nominal_total)?></td>
        </tr>
        <tr>
            <td>SPM</td>
            <td align="center">
                <span class="<?php if($perjadin_spm->total_pengajuan > 0) { echo 'fw800 text-success open-spm-perjadin'; } ?>" data-id="spm"><?=rupiah2($perjadin_spm->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($perjadin_spm->total_nominal > 0) { echo 'fw800 text-success open-spm-perjadin'; } ?>" data-id="spm"><?=rupiah2($perjadin_spm->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($paket_meeting_spm->total_pengajuan > 0) { echo 'fw800 text-success open-spm-paket-meeting'; } ?>" data-id="spm"><?=rupiah2($paket_meeting_spm->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($paket_meeting_spm->total_nominal > 0) { echo 'fw800 text-success open-spm-paket-meeting'; } ?>" data-id="spm"><?=rupiah2($paket_meeting_spm->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($narsum_spm->total_pengajuan > 0) { echo 'fw800 text-success open-spm-narsum'; } ?>" data-id="spm"><?=rupiah2($narsum_spm->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($narsum_spm->total_nominal > 0) { echo 'fw800 text-success open-spm-narsum'; } ?>" data-id="spm"><?=rupiah2($narsum_spm->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($nonperjadin_spm->total_pengajuan > 0) { echo 'fw800 text-success open-spm-nonperjadin'; } ?>" data-id="spm"><?=rupiah2($nonperjadin_spm->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($nonperjadin_spm->total_nominal > 0) { echo 'fw800 text-success open-spm-nonperjadin'; } ?>" data-id="spm"><?=rupiah2($nonperjadin_spm->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($belanja_pegawai_spm->total_pengajuan > 0) { echo 'fw800 text-success open-spm-belanja-pegawai'; } ?>" data-id="spm"><?=rupiah2($belanja_pegawai_spm->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($belanja_pegawai_spm->total_nominal > 0) { echo 'fw800 text-success open-spm-belanja-pegawai'; } ?>" data-id="spm"><?=rupiah2($belanja_pegawai_spm->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($kontraktual_spm->total_pengajuan > 0) { echo 'fw800 text-success open-spm-kontraktual'; } ?>" data-id="spm"><?=rupiah2($kontraktual_spm->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($kontraktual_spm->total_nominal > 0) { echo 'fw800 text-success open-spm-kontraktual'; } ?>" data-id="spm"><?=rupiah2($kontraktual_spm->total_nominal)?></span>
            </td>
            <td align="center">
                <span class="<?php if($sk_spm->total_pengajuan > 0) { echo 'fw800 text-success open-spm-sk'; } ?>" data-id="spm"><?=rupiah2($sk_spm->total_pengajuan)?></span>
            </td>
            <td align="right">
                <span class="<?php if($sk_spm->total_nominal > 0) { echo 'fw800 text-success open-spm-sk'; } ?>" data-id="spm"><?=rupiah2($sk_spm->total_nominal)?></span>
            </td>
            <?php
                $jml_total = $perjadin_spm->total_pengajuan + $paket_meeting_spm->total_pengajuan + $narsum_spm->total_pengajuan + $nonperjadin_spm->total_pengajuan + $belanja_pegawai_spm->total_pengajuan + $kontraktual_spm->total_pengajuan + $sk_spm->total_pengajuan;
                $nominal_total = $perjadin_spm->total_nominal + $paket_meeting_spm->total_nominal + $narsum_spm->total_nominal + $nonperjadin_spm->total_nominal + $belanja_pegawai_spm->total_nominal + $kontraktual_spm->total_nominal + $sk_spm->total_nominal;
            ?>
            <td align="center" class="fw800" style="background:#f6fff5;"><?=rupiah2($jml_total)?></td>
            <td align="right" class="fw800" style="background:#f6fff5;"><?=rupiah2($nominal_total)?></td>
        </tr>
    </tbody>
    <!-- <tfoot style="background: #e9e9e9;">
        <tr>
            <th class="text-center">Total</th>
            <td align="center"><?=rupiah2($perjadin_total['total_pengajuan'])?></td>
            <td align="right"><?=rupiah2($perjadin_total['total_nominal'])?></td>
            <td align="center"><?=rupiah2($paket_meeting_total['total_pengajuan'])?></td>
            <td align="right"><?=rupiah2($paket_meeting_total['total_nominal'])?></td>
            <td align="center"><?=rupiah2($narsum_total['total_pengajuan'])?></td>
            <td align="right"><?=rupiah2($narsum_total['total_nominal'])?></td>
            <td align="center"><?=rupiah2($nonperjadin_total['total_pengajuan'])?></td>
            <td align="right"><?=rupiah2($nonperjadin_total['total_nominal'])?></td>
            <td align="center"><?=rupiah2($belanja_pegawai_total['total_pengajuan'])?></td>
            <td align="right"><?=rupiah2($belanja_pegawai_total['total_nominal'])?></td>
            <td align="center"><?=rupiah2($kontraktual_total['total_pengajuan'])?></td>
            <td align="right"><?=rupiah2($kontraktual_total['total_nominal'])?></td>
            <td align="center"><?=rupiah2($sk_total['total_pengajuan'])?></td>
            <td align="right"><?=rupiah2($sk_total['total_nominal'])?></td>
        </tr>
    </tfoot> -->
</table>
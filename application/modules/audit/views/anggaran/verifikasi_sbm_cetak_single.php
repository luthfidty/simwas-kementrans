<style type="text/css">
	#page_break {
		page-break-after: always;
		font-family: Arial, Helvetica, sans-serif;
	}
	.lha {
		text-align: justify;
		font-family: Arial, Helvetica, sans-serif;
		font-size: 12pt;
	}
	:-webkit-any(article,aside,nav,section) :-webkit-any(article,aside,nav,section) h1 {
		font-size: 1.17em;
		margin-block-start: 1em;
		margin-block-end: 1em;
	}
	th {
		display: table-cell;
		vertical-align: inherit;
		font-weight: bold;
		text-align: -internal-center;
	}
	dl, ol, ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}
	li {
		padding-left: 5px;
		padding-left: 10px;
	}
	p {
		margin-top: 0;
		margin-bottom: 0rem !important;
	}
	thead.report-header {
		display: table-header-group;
	}
</style>
<?php
if($header->start_date == $header->end_date)
{
	$tanggal_perjadin = tanggal2($header->start_date);
}
else
{
	$tanggal_perjadin = tanggal2($header->start_date).' s.d '.tanggal2($header->end_date);
}
?>
<div id="page_break" class="lha">
	<table width="35%" style="float: right;">
		<tr>
			<td width="15%">Tahun Anggaran</td>
			<td width="1%">:</td>
			<td width="20%"><b><?=$header_spd->tahun_anggaran?></b></td>
		</tr>
		<tr>
			<td width="15%">Nomor Bukti</td>
			<td width="1%">:</td>
			<td width="20%"><b><?=$header_spd->nomor_bukti?></b></td>
		</tr>
		<tr>
			<td width="15%">MAK</td>
			<td width="1%">:</td>
			<td width="20%"><b><?=$header_spd->mak?></b></td>
		</tr>
	</table>
	<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
		<tr>
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr>
			<td colspan="7" align="center"><strong style="font-size: 16pt;">KUITANSI / BUKTI PEMBAYARAN</strong></td>
		</tr>
		<tr>
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" width="25%">Sudah Terima Dari</td>
			<td valign="top" align="center" valign="top" width="10%">:</td>
			<td valign="top" colspan="5">Kuasa Pengguna Anggaran</td>
		</tr>
		<tr>
			<td colspan="2">&nbsp;</td>
			<td valign="top" colspan="5">Inspektorat Jenderal Kementerian Komunikasi dan Informatika</td>
		</tr>
		<tr>
			<td valign="top" width="25%">Jumlah Uang</td>
			<td align="center" valign="top" width="10%">:</td>
			<td colspan="5"><b>Rp. <?=rupiah($result_anggaran->total)?>.-</b></td>
		</tr>
		<tr>
			<td valign="top" width="25%">Terbilang</td>
			<td valign="top" align="center" valign="top" width="10%">:</td>
			<td valign="top" colspan="5"><i><?=terbilang($result_anggaran->total * 1)?> Rupiah</i></td>
		</tr>
		<tr>
			<td valign="top" width="25%">Untuk Pembayaran</td>
			<td valign="top" align="center" valign="top" width="10%">:</td>
			<td valign="top" colspan="5">Biaya perjalanan dinas dalam rangka <?=$header_spd->keterangan?> a.n</td>
		</tr>
		<tr>
			<td valign="top" colspan="2">&nbsp;</td>
			<td valign="top" colspan="5"><?=$result->nama?></td>
		</tr>
		<tr>
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" colspan="5" style="width: 65%">&nbsp;</td>
			<td>Jakarta,</td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" colspan="5" style="width: 65%">&nbsp;</td>
			<td>Penerima Uang</td>
			<td>&nbsp;</td>
		</tr>
		<tr style="line-height: 40px;">
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" colspan="5" style="width: 65%">&nbsp;</td>
			<td><u><b><?=$result->nama?></b></u></td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" colspan="5" style="width: 65%">&nbsp;</td>
			<td><b>NIP. <?=$result->nip?></b></td>
			<td>&nbsp;</td>
		</tr>
	</table>
	<hr style="border-top: 1px solid black;margin: 0px;">
	<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
		<tr>
			<td valign="top" colspan="3">Setuju dibebankan pada mata anggaran berkenaan,</td>
			<td valign="top" colspan="2">&nbsp;</td>
			<td>Lunas dibayar tanggal :</td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" colspan="3">a.n Kuasa Pengguna Anggaran</td>
			<td valign="top" colspan="2">&nbsp;</td>
			<td>Bendahara Pengeluaran,</td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" colspan="3">Pejabat Pembuat Komitmen</td>
			<td valign="top" colspan="4">&nbsp;</td>
		</tr>
		<tr style="line-height: 30px;">
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" colspan="3"><u><b>Dwibayu Wicaksono, A.Md</b></u></td>
			<td valign="top" colspan="2">&nbsp;</td>
			<td><u><b>Dwi Purnomo, SE</b></u></td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" colspan="3"><b>NIP. 198710172009121001</b></td>
			<td valign="top" colspan="2">&nbsp;</td>
			<td><b>NIP. 199211182014031001</b></td>
			<td>&nbsp;</td>
		</tr>
	</table>
	<hr style="border-top: 1px solid black;margin: 0px;">
	<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
		<tr>
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr>
			<td colspan="7" align="center"><strong style="font-size: 16pt;">RINCIAN BIAYA PERJALANAN DINAS</strong></td>
		</tr>
		<tr>
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" width="25%">Lampiran SPD Nomor</td>
			<td valign="top" align="center" valign="top" width="10%">:</td>
			<td valign="top" colspan="5"><?=$header_spd->nomor_spd?>/<?=$header_spd->kode_spd?></td>
		</tr>
		<tr>
			<td valign="top" width="25%">Tanggal</td>
			<td valign="top" align="center" valign="top" width="10%">:</td>
			<td valign="top" colspan="5"><?=$tanggal_perjadin?></td>
		</tr>
		<tr>
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
	</table>
	<table border="1">
		<tr style="font-weight: 700;">
			<td align="center">No.</td>
			<td align="center">RINCIAN</td>
			<td align="center">JUMLAH</td>
			<td align="center">KETERANGAN</td>
		</tr>
		<?php
		$no_sbm = 'A';
		$tjumlah = 0;
		foreach ($master_sbm as $row_sbm) 
		{
			$this->db->select("a.*, b.kategori_id, b.bukti");
			$this->db->from("z_audit_internal_spd_detail a");
			$this->db->join("z_manajemen_sbu b","a.sbu_id = b.id","LEFT");
			$this->db->where("a.internal_spd_pegawai_id",$id);
			$this->db->where("b.kategori_id",$row_sbm->kategori_id);
			$this->db->where("a.deleted",0);
			$this->db->order_by("b.urutan");
			$detail_sbm = $this->db->get()->result();
			if ($detail_sbm) 
			{
				if ($row_sbm->kategori_id == 1) 
				{
					$kategori_sbm = "Biaya Transportasi";
				}
				else if ($row_sbm->kategori_id == 2) 
				{
					$kategori_sbm = "Uang Harian";
				}
				else if ($row_sbm->kategori_id == 3) 
				{
					$kategori_sbm = "Uang Representasi";
				}
				else if ($row_sbm->kategori_id == 4) 
				{
					$kategori_sbm = "Biaya Penginapan";
				}
				?>
				<tr style="font-weight: 700;">
					<td><?=$no_sbm?>.</td>
					<td><?=strtoupper($kategori_sbm)?></td>
					<td>&nbsp;</td>
					<td>&nbsp;</td>
				</tr>
				<?php
				$no_detail_sbm = 1;
				foreach ($detail_sbm as $row_sbm_detail) 
				{
					if ($row_sbm->kategori_id == 1) 
					{
						$rincian = 'Biaya transportasi dari Kementerian Komunikasi dan Informatika ke '.$detail->kota.' (PP)<br><br>';
						if ($row_sbm_detail->bukti == 1) 
						{
							$keterangan = '';
						}
						else
						{
							$keterangan = 'Surat Pernyataan';
						}
					}
					else
					{
						$rincian = $row_sbm_detail->jumlah_hari.' hari x '.rupiah($row_sbm_detail->nominal).'<br><br>';
						if ($row_sbm_detail->bukti == 1) 
						{
							$keterangan = '';
						}
						else
						{
							$keterangan = 'Surat Pernyataan';
						}
					}
					?>
					<tr>
						<td align="center" valign="top"><?=$no_detail_sbm?></td>
						<td><?=$rincian?></td>
						<td align="right" valign="top" width="20%">Rp. <?=rupiah($row_sbm_detail->total)?></td>
						<td valign="top" align="center"><?=$keterangan?></td>
					</tr>
					<?php
					$no_detail_sbm++;
					$tjumlah += $row_sbm_detail->total * 1;
				}
			}
			$no_sbm++;
		}
		?>
		<tr>
			<td>&nbsp;</td>
			<td>JUMLAH :</td>
			<td align="right"><b>Rp. <?=rupiah($tjumlah)?></b></td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td>&nbsp;</td>
			<td colspan="3">Terbilang : <i><b><?=terbilang($tjumlah)?> Rupiah</b></i></td>
		</tr>
	</table>
	<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
		<tr>
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" colspan="5" width="65%">&nbsp;</td>
			<td>Jakarta,</td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" colspan="3">Telah dibayar sejumlah</td>
			<td valign="top" colspan="2">&nbsp;</td>
			<td>Telah menerima uang sebesar :</td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" colspan="3">Rp. <?=rupiah($tjumlah)?></td>
			<td valign="top" colspan="2">&nbsp;</td>
			<td>Rp. <?=rupiah($tjumlah)?></td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" colspan="3"><b>Bendahara Pengeluaran</b></td>
			<td valign="top" colspan="2">&nbsp;</td>
			<td><b>Yang menerima</b></td>
			<td>&nbsp;</td>
		</tr>
		<tr style="line-height: 40px;">
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" colspan="3"><u><b>Dwi Purnomo, SE</b></u></td>
			<td valign="top" colspan="2">&nbsp;</td>
			<td><u><b><?=$result->nama?></b></u></td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" colspan="3"><b>NIP. 199211182014031001</b></td>
			<td valign="top" colspan="2">&nbsp;</td>
			<td><b>NIP. <?=$result->nip?></b></td>
			<td>&nbsp;</td>
		</tr>
	</table>
	<hr style="border-top: 1px solid black;margin: 0px;">
	<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
		<tr>
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr>
			<td colspan="7" align="center"><strong style="font-size: 16pt;">PERHITUNGAN SPD RAMPUNG</strong></td>
		</tr>
		<tr>
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr style="font-weight: 700;">
			<td valign="top" colspan="4" width="60%">Ditetapkan sejumlah</td>
			<td>Rp.</td>
			<td align="right"><?=rupiah($tjumlah)?></td>
			<td>&nbsp;</td>
		</tr>
		<tr style="font-weight: 700;">
			<td valign="top" colspan="4" width="60%">Yang telah dibayar semula</td>
			<td>Rp.</td>
			<td align="right">-</td>
			<td>&nbsp;</td>
		</tr>
		<tr style="font-weight: 700;">
			<td valign="top" colspan="4" width="60%">Sisa Kurang Bayar</td>
			<td>Rp.</td>
			<td align="right"><?=rupiah($tjumlah)?></td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr style="font-weight: 700;">
			<td valign="top" colspan="5" width="60%">&nbsp;</td>
			<td>Pejabat Pembuat Komitmen</td>
			<td>&nbsp;</td>
		</tr>
		<tr style="font-weight: 700;">
			<td valign="top" colspan="5" width="60%">&nbsp;</td>
			<td>INSPEKTORAT JENDERAL</td>
			<td>&nbsp;</td>
		</tr>
		<tr style="line-height: 40px;">
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr style="font-weight: 700;">
			<td valign="top" colspan="5" width="60%">&nbsp;</td>
			<td><u><b>Dwibayu Wicaksono, A.Md</b></u></td>
			<td>&nbsp;</td>
		</tr>
		<tr style="font-weight: 700;">
			<td valign="top" colspan="5" width="60%">&nbsp;</td>
			<td><b>NIP. 198710172009121001</b></td>
			<td>&nbsp;</td>
		</tr>
	</table>
</div>
<div id="page_break" class="lha">
	<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: center;">
		<tr>
			<td><b style="font-size: 22pt">KEMENTERIAN KOMUNIKASI DAN INFORMATIKA</b></td>
		</tr>
		<tr>
			<td><b style="font-size: 22pt">INSPEKTORAT JENDERAL</b></td>
		</tr>
		<tr>
			<td><b style="font-size: 16pt">Jalan Medan Merdeka Barat No. 9 Jakarta 10110</b></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
		</tr>
	</table>
	<hr style="border-top: 2px solid black;margin: 0px;">
	<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
		<tr>
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr>
			<td colspan="7" align="center"><strong style="font-size: 16pt;">DAFTAR PENGELUARAN RIIL</strong></td>
		</tr>
		<tr>
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr>
			<td colspan="7">Yang bertanda tangan di bawah ini :</td>
		</tr>
		<tr>
			<td>&nbsp;</td>
			<td colspan="2">Nama</td>
			<td width="1%">:</td>
			<td colspan="3"><?=$result->nama?></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
			<td colspan="2">NIP</td>
			<td width="1%">:</td>
			<td colspan="3"><?=$result->nip?></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
			<td colspan="2">Jabatan</td>
			<td width="1%">:</td>
			<td colspan="3"><?=$result->jabatan?></td>
		</tr>
		<tr>
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr>
			<td colspan="7">Berdasarkan Surat Perjalanan Dinas (SPD)</td>
		</tr>
		<tr>
			<td>&nbsp;</td>
			<td colspan="2">Nomor</td>
			<td width="1%">:</td>
			<td colspan="3"><?=$header_spd->nomor_spd?>/<?=$header_spd->kode_spd?></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
			<td colspan="2">Tanggal</td>
			<td width="1%">:</td>
			<td colspan="3"><?=$tanggal_perjadin?></td>
		</tr>
		<tr>
			<td colspan="7">dengan ini kami menyatakan dengan sesungguhnya bahwa :</td>
		</tr>
		<tr>
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr>
			<td valign="top">1.</td>
			<td valign="top" colspan="6">Biaya transport pegawai dan/atau biaya penginapan di bawah ini yang tidak dapat diperoleh bukti-bukti pengeluarannya, meliputi :</td>
		</tr>
		<tr>
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
	</table>
	<table align="center" border="1" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
		<tr style="font-weight: 700;">
			<td align="center">No.</td>
			<td align="center">URAIAN</td>
			<td align="center" width="20%">JUMLAH</td>
		</tr>
		<?php
		$this->db->select("a.*, b.kategori_id, b.bukti, b.nama as nama_sbm");
		$this->db->from("z_audit_internal_spd_detail a");
		$this->db->join("z_manajemen_sbu b","a.sbu_id = b.id","LEFT");
		$this->db->where("a.internal_spd_pegawai_id",$id);
		$this->db->where("b.bukti",0);
		$this->db->where("a.deleted",0);
		$this->db->order_by("b.urutan");
		$master_sbm_no_bukti = $this->db->get()->result();
		if ($master_sbm_no_bukti) 
		{
			$no_sbm = 1;
			$tsbmnobukti = 0;
			foreach ($master_sbm_no_bukti as $row_sbm_no_bukti) 
			{
				if ($row_sbm_no_bukti->kategori_id == 1) 
				{
					if ($row_sbm_no_bukti->bukti == 0) 
					{
						$uraian = 'Biaya transportasi dari Kementerian Komunikasi dan Informatika ke '.$detail->kota.' (PP)<br><br><br><br><br>';
					}
					else
					{
						$uraian = 'Biaya '.$row_sbm_no_bukti->nama_sbm;
					}
				}
				else
				{
					$uraian = 'Biaya '.$row_sbm_no_bukti->nama_sbm;
				}
				?>
				<tr>
					<td align="center" valign="top"><?=$no_sbm?></td>
					<td valign="top"><?=$uraian?></td>
					<td align="right" valign="top">Rp. <?=rupiah($row_sbm_no_bukti->total)?></td>
				</tr>
				<?php
				$no_sbm++;
				$tsbmnobukti += $row_sbm_no_bukti->total * 1;
			}
		}
		?>
		<tr style="font-weight: 700;">
			<td>&nbsp;</td>
			<td align="right">JUMLAH</td>
			<td align="right">Rp. <?=rupiah($tsbmnobukti)?></td>
		</tr>
	</table>
	<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
		<tr>
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr>
			<td valign="top">2.</td>
			<td valign="top" colspan="6">Jumlah uang tersebut pada angka 1 di atas benar-benar dikeluarkan untuk pelaksanaan perjalanan dinas dimaksud dan apabila di kemudian hari terdapat kelebihan atas pembayaran, kami bersedia menyetorkan kelebihan tersebut ke Kas Negara.</td>
		</tr>
		<tr>
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" colspan="7" style="padding-left: 40px;">Demikian pernyataan ini kami buat dengan sebenarnya, untuk dipergunakan sebagaimana mestinya.</td>
		</tr>
		<tr>
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
	</table>
	<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
		<tr>
			<td valign="top" colspan="5" style="width: 65%">&nbsp;</td>
			<td>Jakarta, <?=tanggal2($header_spd->tanggal_pengajuan)?></td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" colspan="7">Mengetahui/Menyetujui</td>
		</tr>
		<tr>
			<td valign="top" colspan="3">Pejabat Pembuat Komitmen,</td>
			<td valign="top" colspan="2">&nbsp;</td>
			<td>Pelaksana SPD,</td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" colspan="7">INSPEKTORAT JENDERAL</td>
		</tr>
		<tr style="line-height: 50px;">
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" colspan="3"><u><b>Dwibayu Wicaksono, A.Md</b></u></td>
			<td valign="top" colspan="2">&nbsp;</td>
			<td><u><b><?=$result->nama?></b></u></td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" colspan="3"><b>NIP. 198710172009121001</b></td>
			<td valign="top" colspan="2">&nbsp;</td>
			<td><b>NIP. <?=$result->nip?></b></td>
			<td>&nbsp;</td>
		</tr>
	</table>
</div>
<div id="page_break" class="lha">
	<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: center;">
		<tr>
			<td><b style="font-size: 22pt">KEMENTERIAN KOMUNIKASI DAN INFORMATIKA</b></td>
		</tr>
		<tr>
			<td><b style="font-size: 22pt">INSPEKTORAT JENDERAL</b></td>
		</tr>
		<tr>
			<td><b style="font-size: 16pt">Jalan Medan Merdeka Barat No. 9 Jakarta 10110</b></td>
		</tr>
		<tr>
			<td><i style="font-size: 14pt">Fax. 3861640  Jakarta 10110</i></td>
		</tr>
		<tr>
			<td>&nbsp;</td>
		</tr>
	</table>
	<hr style="border-top: 2px solid black;margin: 0px;">
	<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
		<tr>
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr>
			<td colspan="4">Kementerian Negara / Lembaga :</td>
			<td>Lembar ke</td>
			<td width="1%">:</td>
			<td>1</td>
		</tr>
		<tr>
			<td colspan="4">Kementerian Komunikasi dan Informatika RI</td>
			<td>Kode No.</td>
			<td width="1%">:</td>
			<td><?=$header_spd->kode_spd?></td>
		</tr>
		<tr>
			<td colspan="4">&nbsp;</td>
			<td>Nomor</td>
			<td width="1%">:</td>
			<td><?=$header_spd->nomor_spd?></td>
		</tr>
		<tr>
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr>
			<td colspan="7" align="center"><strong style="font-size: 16pt;"><u>SURAT PERJALANAN DINAS (SPD)</u></strong></td>
		</tr>
		<tr>
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
	</table>
	<table align="center" border="1" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
		<tr>
			<td align="center" valign="top">
				<br>
				1
				<br>
				<br>
			</td>
			<td valign="center" colspan="2" width="40%">
				<br>
				Pejabat Pembuat Komitmen
				<br>
				<br>
			</td>
			<td valign="center" colspan="2">
				<br>
				Dwibayu Wicaksono, A.Md
				<br>
				<br>
			</td>
		</tr>
		<tr>
			<td align="center" valign="top">
				<br>
				2
				<br>
				<br>
			</td>
			<td valign="center" colspan="2" width="40%">
				<br>
				Nama / NIP Pegawai yang melaksanakan perjalanan dinas
				<br>
				<br>
			</td>
			<td valign="center" colspan="2">
				<br>
				<?=$result->nama?> &nbsp;&nbsp; NIP. <?=$result->nip?>
				<br>
				<br>
			</td>
		</tr>
		<tr>
			<td align="center" valign="top">
				<br>
				3
				<br>
				<br>
			</td>
			<td valign="center" colspan="2" width="40%">
				<br>
				&nbsp;&nbsp; a. Pangkat dan golongan
				<br>
				&nbsp;&nbsp; b. Jabatan / Instansi
				<br>
				&nbsp;&nbsp; c. Tingkat Biaya Perjalanan Dinas
				<br>
				<br>
			</td>
			<td valign="center" colspan="2">
				<br>
				&nbsp;&nbsp; a. <?=$result->pangkat_golongan?>
				<br>
				&nbsp;&nbsp; b. <?=$result->jabatan?> / <?=$result->instansi?>
				<br>
				&nbsp;&nbsp; c. <?=$result->golongan_biaya?>
				<br>
				<br>
			</td>
		</tr>
		<tr>
			<td align="center" valign="top">
				<br>
				4
				<br>
				<br>
			</td>
			<td valign="center" colspan="2" width="40%">
				<br>
				Maksud Perjalanan Dinas
				<br>
				<br>
			</td>
			<td valign="center" colspan="2">
				<br>
				<?=$header_spd->keterangan?>
				<br>
				<br>
			</td>
		</tr>
		<tr>
			<td align="center" valign="top">
				<br>
				5
				<br>
				<br>
			</td>
			<td valign="center" colspan="2" width="40%">
				<br>
				Alat angkutan yang dipergunakan
				<br>
				<br>
			</td>
			<td valign="center" colspan="2">
				<br>
				<?=$header_spd->alat_angkut?>
				<br>
				<br>
			</td>
		</tr>
		<tr>
			<td align="center" valign="top">
				<br>
				6
				<br>
				<br>
			</td>
			<td valign="center" colspan="2" width="40%">
				<br>
				&nbsp;&nbsp; a. Tempat berangkat
				<br>
				&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; Tempat tujuan
				<br>
				<br>
			</td>
			<td valign="center" colspan="2">
				<br>
				Jakarta
				<br>
				<?=$detail->kota?>
				<br>
				<br>
			</td>
		</tr>
		<tr>
			<td align="center" valign="top">
				<br>
				7
				<br>
				<br>
			</td>
			<td valign="center" colspan="2" width="40%">
				<br>
				&nbsp;&nbsp; a. Lamanya perjalanan dinas
				<br>
				&nbsp;&nbsp; b. Tanggal berangkat
				<br>
				&nbsp;&nbsp; c. Tanggal harus kembali
				<br>
				<br>
			</td>
			<td valign="center" colspan="2">
				<?php
				$awal         = new DateTime($header->start_date);
				$akhir        = new DateTime($header->end_date);
				$interval     = $awal->diff($akhir);
				$jumlah_hari  = $interval->days + 1;
				?>
				<br>
				&nbsp;&nbsp; a. <?=$jumlah_hari?> Hari
				<br>
				&nbsp;&nbsp; b. <?=tanggal2($header->start_date)?>
				<br>
				&nbsp;&nbsp; c. <?=tanggal2($header->end_date)?>
				<br>
				<br>
			</td>
		</tr>
		<tr>
			<td align="center" valign="top">
				<br>
				8
				<br>
				<br>
			</td>
			<td align="center" valign="center">
				<br>
				Pengikut :
				<br>
				<br>
			</td>
			<td align="center" valign="center">
				<br>
				Nama
				<br>
				<br>
			</td>
			<td align="center" valign="center">
				<br>
				Tanggal Lahir
				<br>
				<br>
			</td>
			<td align="center" valign="center">
				<br>
				Keterangan
				<br>
				<br>
			</td>
		</tr>
		<tr>
			<td align="center" valign="center">
				<br>
				&nbsp;
				<br>
				<br>
			</td>
			<td valign="center">
				<br>
				&nbsp;&nbsp; 1
				<br>
				&nbsp;&nbsp; 2
				<br>
				&nbsp;&nbsp; 3
				<br>
				&nbsp;&nbsp; 4
				<br>
				&nbsp;&nbsp; 5
				<br>
				<br>
			</td>
			<td valign="center" align="center">
				<br>
				-
				<br>
				-
				<br>
				-
				<br>
				-
				<br>
				-
				<br>
				<br>
			</td>
			<td valign="center" align="center">
				<br>
				-
				<br>
				-
				<br>
				-
				<br>
				-
				<br>
				-
				<br>
				<br>
			</td>
			<td valign="center" align="center">
				<br>
				-
				<br>
				-
				<br>
				-
				<br>
				-
				<br>
				-
				<br>
				<br>
			</td>
		</tr>
		<tr>
			<td align="center" valign="top">
				<br>
				9
				<br>
				<br>
			</td>
			<td valign="center" colspan="2" width="40%">
				<br>
				Pembebanan Anggaran :
				<br>
				&nbsp;&nbsp; a. Instansi
				<br>
				&nbsp;&nbsp; b. Akun
				<br>
				<br>
			</td>
			<td valign="center" colspan="2">
				<br>
				<br>
				&nbsp;&nbsp; a. <?=$result->instansi?>
				<br>
				&nbsp;&nbsp; b. <?=$result->akun?>
				<br>
				<br>
			</td>
		</tr>
		<tr>
			<td align="center" valign="top">
				<br>
				10
				<br>
				<br>
			</td>
			<td valign="center" colspan="2" width="40%">
				<br>
				Keterangan lain-lain :
				<br>
				<br>
			</td>
			<td valign="center" colspan="2">
				<br>
				<?=$header_spd->keterangan_lain?>
				<br>
				<br>
			</td>
		</tr>
	</table>
	<table align="center" width="100%" style="margin: 0px 0px 0px 0px;text-align: justify;">
		<tr>
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" colspan="5" style="width: 65%">&nbsp;</td>
			<td>Dikeluarkan di : Jakarta</td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" colspan="5" style="width: 65%">&nbsp;</td>
			<td>Tanggal : <?=tanggal2($result->tanggal_verifikasi)?></td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" colspan="5" style="width: 65%">&nbsp;</td>
			<td>Pejabat Pembuat Komitmen</td>
			<td>&nbsp;</td>
		</tr>
		<tr style="line-height: 40px;">
			<td colspan="7" align="center">&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" colspan="5" style="width: 65%">&nbsp;</td>
			<td><u><b>Dwibayu Wicaksono, A.Md</b></u></td>
			<td>&nbsp;</td>
		</tr>
		<tr>
			<td valign="top" colspan="5" style="width: 65%">&nbsp;</td>
			<td><b>NIP.  198710172009121001</b></td>
			<td>&nbsp;</td>
		</tr>
	</table>
</div>

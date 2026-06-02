<style>
	/* Updated layout */
	body { font-family: Arial, sans-serif; background:#f5f7fb; margin:0; padding:0; }
	.wrapper { max-width:1180px; margin:16px auto; padding:0 12px; }
	.card { background:#fff; border:1px solid #e1e5ea; border-radius:8px; margin-bottom:14px; box-shadow:0 1px 3px rgba(0,0,0,.06); overflow:hidden; }
	.card-header { padding:12px 16px; border-bottom:1px solid #eef1f4; font-weight:600; font-size:14px; background:#fafbfc; }
	.card-body { padding:16px 18px; font-size:12px; line-height:1.5; }
	.badge { display:inline-block; padding:4px 10px; border-radius:16px; font-size:11px; font-weight:600; letter-spacing:.3px; }
	.badge-success { background:#e6f7ed; color:#1e7e34; border:1px solid #c5e8d0; }
	.badge-warning { background:#fff4e0; color:#a86a00; border:1px solid #f5d39a; }
	.table-min { width:100%; border-collapse:collapse; font-size:12px; }
	.table-min th, .table-min td { padding:6px 8px; border:1px solid #dfe3e8; text-align:left; }
	.table-min th { background:#f0f2f5; font-weight:600; }
	.info-grid { display:flex; flex-wrap:wrap; gap:32px; }
	.info-section { flex:1 1 320px; min-width:320px; }
	.value-pair { display:flex; margin:4px 0; }
	.value-label { color:#555; width:140px; flex:0 0 140px; }
	.value-pair b { color:#111; }
	.total-box { display:flex; justify-content:space-between; font-weight:600; background:#f7fafc; padding:8px 12px; border:1px solid #e2e8f0; border-radius:6px; margin-top:8px; }
	.signature-area { text-align:center; }
	.signature-pad--body { border:1px dashed #b7c2cc; border-radius:8px; background:#fff; padding:6px; position:relative; width:280px; max-width:100%; margin:0 auto; }
	.signature-pad--body canvas { width:100%!important; height:180px!important; display:block; touch-action:none; }
	/* @media (max-width:480px){ .signature-pad--body { width:220px; } .signature-pad--body canvas { height:140px!important; } } */
	.actions-grid { display:flex; gap:8px; margin-top:10px; flex-wrap:wrap; }
	.actions-grid button { flex:1 1 140px; }
	.btn { border:1px solid #d0d7de; background:#fff; padding:8px 12px; font-size:12px; border-radius:4px; cursor:pointer; display:inline-flex; align-items:center; justify-content:center; gap:4px; }
	.btn-success { background:#16a34a; color:#fff; border-color:#11863d; }
	.btn-outline { background:#fff; }
	.notice { font-size:11px; color:#555; margin-top:8px; }
	@media (max-width:720px){ .info-grid{gap:16px;} .info-section{min-width:100%;} .value-label{width:120px; flex:0 0 120px;} }
	.signature-badge {
		display: inline-flex;
		align-items: center;
		gap: 7px;
		background: rgba(22, 163, 74, 0.13);
		border-radius: 18px;
		padding: 7px 16px 7px 10px;
		font-size: 13px;
		font-weight: 600;
		color: #178a4c;
		box-shadow: 0 1px 4px rgba(22,163,74,0.07);
		border: 1px solid #c5e8d0;
		margin-top: 6px;
		margin-bottom: 2px;
		transition: box-shadow .2s;
	}
	.signature-badge:hover {
		box-shadow: 0 2px 8px rgba(22,163,74,0.13);
	}
	.signature-icon svg {
		display: block;
	}
	.alert-banner { display:flex; align-items:center; gap:10px; background: rgba(220,38,38,0.10); border:1px solid rgba(220,38,38,0.35); color:#991b1b; padding:10px 14px; border-radius:10px; margin-bottom:12px; font-size:13px; font-weight:600; box-shadow: 0 1px 4px rgba(220,38,38,0.08); }
	.alert-banner .dot { display:inline-flex; width:8px; height:8px; border-radius:50%; background:#dc2626; animation: pulseBlink 1.2s infinite; }
	@keyframes pulseBlink { 0%{opacity:.2} 50%{opacity:1} 100%{opacity:.2} }
	.purpose-text { font-size:13px; line-height:1.6; color:#1f2937; }
	@media (min-width: 320px) and (max-width: 767px) {
        .brand-image {
            width: 30%;
            margin-bottom: 10px;
        }
    }

    @media (min-width: 768px) and (max-width: 1024px) {
        .brand-image {
            width: 12%;
            margin-bottom: 10px;
        }
    }

    @media (min-width: 1024px) {
        .brand-image {
            width: 12%;
            margin-bottom: 10px;
        }
    }
	.toast-notify { position: fixed; left: 50%; bottom: 18px; transform: translateX(-50%); background: #111827; color: #fff; padding: 8px 14px; border-radius: 8px; font-size: 12px; box-shadow: 0 6px 18px rgba(0,0,0,.18); opacity: 0; pointer-events: none; transition: opacity .25s, transform .25s; z-index: 9999; }
	.toast-notify.show { opacity: 0.95; transform: translateX(-50%) translateY(-2px); }
	.toast-notify.success { background:#16a34a; }
	.toast-notify.error { background:#dc2626; }
	.toast-notify.warning { background:#a86a00; }
	.confirm-overlay { position:fixed; inset:0; background: rgba(0,0,0,.35); display:none; align-items:center; justify-content:center; z-index:9998; }
	.confirm-box { width: 92%; max-width: 360px; background:#fff; border-radius:10px; box-shadow:0 10px 30px rgba(0,0,0,.20); overflow:hidden; }
	.confirm-box .hdr { padding:10px 14px; font-weight:600; font-size:13px; background:#fafbfc; border-bottom:1px solid #eef1f4; }
	.confirm-box .bd { padding:14px; font-size:13px; color:#374151; }
	.confirm-box .ft { padding:10px; display:flex; gap:8px; justify-content:flex-end; border-top:1px solid #eef1f4; }
	.confirm-btn { border:1px solid #d0d7de; background:#fff; padding:8px 12px; font-size:12px; border-radius:6px; cursor:pointer; }
	.confirm-btn.primary { background:#2563eb; color:#fff; border-color:#1d56d3; }
</style>
<div id="toast" class="toast-notify" aria-live="polite" aria-atomic="true" role="status" style="display:none;"></div>
<div id="confirmOverlay" class="confirm-overlay" aria-modal="true" role="dialog" style="display:none;">
	<div class="confirm-box" role="document">
		<div class="hdr">Konfirmasi</div>
		<div class="bd" id="confirmMsg">Apakah anda yakin?</div>
		<div class="ft">
			<button type="button" class="confirm-btn" id="confirmCancel">Batal</button>
			<button type="button" class="confirm-btn primary" id="confirmOk">Ya, Lanjut</button>
		</div>
	</div>
</div>
<div class="wrapper">
	<div class="mb-2" style="display:flex; align-items:center; gap:6px; border-bottom:1px solid #eef1f4;">
		<img src="<?php echo base_url(); ?>uploads/logo-kementrans.png" class="brand-image" style="width:38px; height:38px; object-fit:contain; margin-bottom:0;">
		<div style="display:flex; flex-direction:column; justify-content:center;">
			<span style="font-size:16px; font-weight:700; color:#076bb4; letter-spacing:1px;line-height: 1;">SIMWAS</span>
			<span style="font-size:12px; color:#555; font-weight:500;">Sistem Informasi Manajemen Pengawasan</span>
		</div>
	</div>
	<div class="card">
		<div class="card-header">Data Umum Perjalanan Dinas</div>
		<div class="card-body">
			<div class="info-grid">
				<div class="info-section">
					<div class="value-pair"><span class="value-label">Tahun Anggaran</span><span>: <b><?= $data['header']->tahun_anggaran ?></b></span></div>
					<?php if ($data['header']->nomor_bukti != ''): ?><div class="value-pair"><span class="value-label">Nomor Bukti</span><span>: <b><?= $data['header']->nomor_bukti ?></b></span></div><?php endif; ?>
					<div class="value-pair"><span class="value-label">Nomor SPPD</span><span>: <b><?= !empty($data['detail']->nomor_spd) ? $data['detail']->nomor_spd : (!empty($data['header']->nomor_spj) ? $data['header']->nomor_spj : '-') ?></b></span></div>
					<?php if ($data['header']->mak != ''): ?><div class="value-pair"><span class="value-label">MAK</span><span>: <b><?php if ($data['header']->mak != '') { echo $data['header']->mak; } else { echo $data['detail']->usulan_mak; } ?></b></span></div><?php endif; ?>
				</div>
				<div class="info-section">
					<div class="value-pair"><span class="value-label">Nama Pegawai</span><span>: <?= $data['detail_pelaksana']->nama ?></span></div>
					<?php if ($data['detail_pelaksana']->nip != ''): ?><div class="value-pair"><span class="value-label">NIP</span><span>: <?= $data['detail_pelaksana']->nip ?? '-' ?></span></div><?php endif; ?>
					<?php if ($data['detail_pelaksana']->jabatan != ''): ?><div class="value-pair"><span class="value-label">Jabatan</span><span>: <?= $data['detail_pelaksana']->jabatan ?? '-' ?></span></div><?php endif; ?>
					<?php if ($data['detail_pelaksana']->instansi != ''): ?><div class="value-pair"><span class="value-label">Instansi</span><span>: <?= $data['detail_pelaksana']->instansi ?? '-' ?></span></div><?php endif; ?>
				</div>
				<div class="info-section">
					<div class="value-pair"><span class="value-label">Tujuan</span><span>: <?= $data['detail_pelaksana']->kabkota ?></span></div>
					<div class="value-pair"><span class="value-label">Start</span><span>: <?= tanggal2($data['start_date']) ?></span></div>
					<div class="value-pair"><span class="value-label">End</span><span>: <?= tanggal2($data['end_date']) ?></span></div>
					<div class="value-pair"><span class="value-label">Jumlah Hari</span><span>: <?= $data['jumlah_hari'] ?> Hari</span></div>
					<div class="value-pair"><span class="value-label">Alat Angkut</span><span>: <?= $data['detail_pelaksana']->angkutan ?></span></div>
					<div class="value-pair"><span class="value-label">Status TTD</span><span>: <?php if (!empty($data['signature_pelaksana'])) { echo '<span class="badge badge-success">Sudah ditandatangani</span>'; } else { echo '<span class="badge badge-warning">Belum ditandatangani</span>'; } ?></span></div>
				</div>
			</div>
		</div>
	</div>
	<?php $judul_kegiatan = !empty($data['header']->judul) ? $data['header']->judul : (!empty($data['detail']->judul) ? $data['detail']->judul : ''); ?>
	<div class="card">
		<div class="card-header">Informasi Pembayaran</div>
		<div class="card-body">
			<div class="purpose-text">Biaya perjalanan dinas dalam rangka <?= htmlspecialchars($judul_kegiatan) ?> a.n <?= htmlspecialchars($data['detail_pelaksana']->nama) ?></div>
		</div>
	</div>
	<?php if (empty($data['signature_pelaksana'])): ?>
	<div class="alert-banner">
		<div><span class="dot mr-1" aria-hidden="true"></span>Mohon cek terlebih dahulu rincian biaya perjalanan dinas, apabila terdapat pengeluaran yang belum tercatat, mohon untuk menambahkan terlebih dahulu sebelum ditandatangani.</div>
	</div>
	<?php endif; ?>
	<div class="card">
		<div class="card-header">Rincian Biaya Perjalanan Dinas</div>
		<div class="card-body">
			<table class="table-min">
				<thead><tr><th style="width:40px">No</th><th>Komponen</th><th style="width:95px">Jumlah (Rp)</th><th>Keterangan</th></tr></thead>
				<tbody>
					<?php $idx = 1; $grand = 0; ?>
					<?php if ($data['transportasi']) { foreach ($data['transportasi'] as $r){ $grand += $r->total; ?>
					<tr><td><?= $idx++ ?></td><td>Transportasi - <?= htmlspecialchars($r->rincian) ?></td><td style="text-align:right;"><?= rupiah2($r->total) ?></td><td><?= htmlspecialchars($r->keterangan) ?></td></tr>
					<?php }} ?>
					<?php if ($data['harian']) { foreach ($data['harian'] as $r){ $grand += $r->total; ?>
					<tr><td><?= $idx++ ?></td><td>Uang Harian (<?= rupiah2($r->jumlah_hari) ?> Hari x Rp <?= rupiah2($r->nominal) ?>)</td><td style="text-align:right;"><?= rupiah2($r->total) ?></td><td><?= ucwords(strtolower($r->kategori_spj)) ?><?= ($r->keterangan?' ('.htmlspecialchars($r->keterangan).')':'') ?></td></tr>
					<?php }} ?>
					<?php if ($data['penginapan']) { foreach ($data['penginapan'] as $r){ $grand += $r->total; ?>
					<tr><td><?= $idx++ ?></td><td>Penginapan (<?= rupiah2($r->jumlah_hari) ?> Malam x Rp <?= rupiah2($r->nominal) ?>)</td><td style="text-align:right;"><?= rupiah2($r->total) ?></td><td><?= htmlspecialchars($r->keterangan) ?></td></tr>
					<?php }} ?>
					<?php if ($data['representasi']) { foreach ($data['representasi'] as $r){ $grand += $r->total; ?>
					<tr><td><?= $idx++ ?></td><td>Uang Representasi (<?= rupiah2($r->jumlah_hari) ?> Hari x Rp <?= rupiah2($r->nominal) ?>)</td><td style="text-align:right;"><?= rupiah2($r->total) ?></td><td><?= htmlspecialchars($r->keterangan) ?></td></tr>
					<?php }} ?>
				</tbody>
			</table>
			<div class="total-box"><span>Total Pengajuan</span><span>Rp <?= rupiah2($grand) ?></span></div>
			<div class="notice">Terbilang: <i><?= terbilang($grand) ?> Rupiah</i></div>
		</div>
	</div>
	<?php // Daftar Pengeluaran Riil ?>
	<?php if ($data['riil']) { $triil=0; ?>
	<div class="card">
		<div class="card-header">Daftar Pengeluaran Riil</div>
		<div class="card-body">
			<table class="table-min">
				<thead><tr><th style="width:40px">No</th><th>Uraian</th><th style="width:140px">Jumlah (Rp)</th></tr></thead>
				<tbody>
					<?php $no=1; foreach ($data['riil'] as $r){ $triil += $r->total; ?>
					<tr><td><?= $no++ ?></td><td><?= htmlspecialchars($r->rincian) ?></td><td style="text-align:right;"><?= rupiah2($r->total) ?></td></tr>
					<?php } ?>
				</tbody>
			</table>
			<div class="total-box"><span>Total Riil</span><span>Rp <?= rupiah2($triil) ?></span></div>
		</div>
	</div>
	<?php } ?>
	<!-- Signature area refactor: allow external (no login) signing, auto use master signature if exists -->
	<div class="card">
		<div class="card-header">Tanda Tangan Pelaksana</div>
		<div class="card-body signature-area">
			<?php if (!empty($data['signature_pelaksana'])): ?>
				<div class="signature-badge">
					<span class="fas fa-signature"></span>
					<span class="signature-text">Dokumen telah ditandatangani</span>
				</div>
			<?php else: ?>
				<form id="form-signature">
					<input type="hidden" name="ttd_img" id="ttd_img" value="<?php if($data['detail_pelaksana']->signature){ echo $data['detail_pelaksana']->signature; } ?>">
					<input type="hidden" name="internal_id" value="<?= $data['internal_id'] ?>">
					<input type="hidden" name="spj_id" value="<?= $data['spj_id'] ?>">
					<input type="hidden" name="spj_pelaksana_id" value="<?= $data['spj_pelaksana_id'] ?>">
					<?php if(!$data['detail_pelaksana']->signature): ?>
						<div id="signature-wrapper">
							<div class="signature-pad--body"><canvas></canvas></div>
							<div class="actions-grid">
								<button type="button" class="btn btn-outline" id="clear">Clear</button>
								<button type="button" class="btn btn-outline" id="undo">Undo</button>
							</div>
							<div class="notice" id="canvasNotice" style="display:none;">Browser Anda tidak mendukung canvas / fitur diblokir. Silakan gunakan browser lain.</div>
						</div>
					<?php else: ?>
						<div class="signature-badge">
							<span class="fas fa-signature"></span>
							<span class="signature-text">Menggunakan tanda tangan tersimpan.</span>
						</div>
					<?php endif; ?>
					<div class="mb-2" style="margin-top:12px; text-align:left; font-size:11px;">
						<label style="display:flex; align-items:flex-start; gap:6px; margin-bottom:4px;">
							<input type="checkbox" name="setuju" value="1" id="terms" style="margin-top:3px;"> <span class="fw400">Saya menyetujui pernyataan berikut:</span>
						</label>
						<ul style="margin:0 0 4px 30px; padding:0; list-style:disc; line-height:1.4;">
							<li>Telah melaksanakan perjalanan dinas sesuai surat tugas.</li>
							<li>Bertanggung jawab atas kebenaran penggunaan biaya perjalanan dinas.</li>
							<li>Bertanggung jawab atas kebenaran bukti pertanggungjawaban biaya.</li>
							<li>Bersedia menerima sanksi apabila pernyataan tidak benar sesuai peraturan perundang-undangan.</li>
						</ul>
					</div>
					<div class="actions-grid" style="margin-top:6px;">
						<button type="button" class="btn btn-success" id="save">Bubuhi Tanda Tangan</button>
					</div>
				</form>
			<?php endif; ?>
		</div>
	</div>
</div>
<script src="<?php echo base_url(); ?>assets/simwas-assets/plugins/signature-pad/js/signature_pad.js"></script>
<script>
(function(){
	// helpers: toast & confirm overlay (works in in-app webviews)
	function notify(msg, type){
		var el = document.getElementById('toast'); if(!el) return;
		el.className = 'toast-notify ' + (type||'');
		el.textContent = msg; el.style.display='block';
		// force reflow
		void el.offsetWidth; el.classList.add('show');
		setTimeout(function(){ el.classList.remove('show'); setTimeout(function(){ el.style.display='none'; }, 250); }, 2000);
	}
	function confirmAsync(message){
		return new Promise(function(resolve){
			var ov = document.getElementById('confirmOverlay'); var msgEl = document.getElementById('confirmMsg');
			var okBtn = document.getElementById('confirmOk'); var cancelBtn = document.getElementById('confirmCancel');
			if(!ov || !okBtn || !cancelBtn){ resolve(true); return; }
			msgEl.textContent = message || 'Apakah anda yakin?';
			ov.style.display='flex';
			function cleanup(){ ov.style.display='none'; okBtn.removeEventListener('click', okHandler); cancelBtn.removeEventListener('click', cancelHandler); }
			function okHandler(){ cleanup(); resolve(true); }
			function cancelHandler(){ cleanup(); resolve(false); }
			okBtn.addEventListener('click', okHandler);
			cancelBtn.addEventListener('click', cancelHandler);
		});
	}
	const hiddenInput = document.getElementById('ttd_img');
	const preloaded = hiddenInput && hiddenInput.value.trim().length > 0;
	const wrapper = document.getElementById('signature-wrapper');
	const hasCanvasSupport = !!window.HTMLCanvasElement;
	let signaturePad = null;
	if (!preloaded && wrapper){
		const canvasEl = wrapper.querySelector('canvas');
		function init(){
			if(!hasCanvasSupport){ document.getElementById('canvasNotice').style.display='block'; wrapper.querySelector('.signature-pad--body').style.display='none'; return; }
			signaturePad = new SignaturePad(canvasEl,{ penColor:'#0047b3', backgroundColor:'rgba(0,0,0,0)'}); // changed pen color to blue
			resize();
			window.addEventListener('resize', resize);
		}
		function resize(){
			if(!hasCanvasSupport) return;
			const ratio = Math.max(window.devicePixelRatio || 1, 1);
			canvasEl.width = canvasEl.offsetWidth * ratio;
			canvasEl.height = 180 * ratio;
			canvasEl.getContext('2d').scale(ratio, ratio);
			signaturePad.clear();
		}
		init();
		const clearBtn = document.getElementById('clear');
		const undoBtn = document.getElementById('undo');
		if (clearBtn) clearBtn.addEventListener('click', ()=> signaturePad && signaturePad.clear());
		if (undoBtn) undoBtn.addEventListener('click', ()=>{ if(!signaturePad) return; const data = signaturePad.toData(); if(data.length){ data.pop(); signaturePad.fromData(data);} });
	}
	const saveBtn = document.getElementById('save');
	const terms = document.getElementById('terms');
	async function handleSave(){
		if(!terms){ notify('Elemen persetujuan tidak ditemukan','error'); return; }
		if(!terms.checked){ notify('Centang persetujuan terlebih dahulu','warning'); return; }
		if(!preloaded){
			if(!signaturePad || signaturePad.isEmpty()){ notify('Silakan bubuhkan tanda tangan terlebih dahulu','warning'); return; }
			hiddenInput.value = signaturePad.toDataURL();
		}
		var ok = await confirmAsync('Apakah anda yakin data sudah benar?');
		if(!ok) return;
		const form = document.getElementById('form-signature'); if(!form){ notify('Form tidak ditemukan','error'); return; }
		const fd = new FormData(form);
		try {
			const r = await fetch('<?= site_url('/espj/transaksi/save_signature_pelaksana') ?>',{ method:'POST', body:fd });
			const j = await r.json();
			notify(j.msg || 'Berhasil disimpan', j.status==='success' ? 'success' : 'error');
			if(j.status==='success'){ setTimeout(()=>location.reload(),800); }
		} catch(e){ notify('Gagal menyimpan. Coba lagi.','error'); }
	}
	if (saveBtn){ ['click','touchstart'].forEach(ev=> saveBtn.addEventListener(ev, function(e){ e.preventDefault(); handleSave(); })); }
})();
</script>

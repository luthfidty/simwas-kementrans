<style>
.tlrhp-mt-clean {
    max-width: 560px;
    margin: 40px auto;
    background: #ffffff;
    border: 1px solid #eef0f4;
    border-radius: 16px;
    padding: 36px 28px;
    text-align: center;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.03);
    font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
}
.tlrhp-mt-clean h4 {
    font-size: 19px;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 6px;
}
.tlrhp-mt-clean-sub {
    font-size: 13px;
    color: #64748b;
    margin-bottom: 18px;
}
.tlrhp-mt-clean-msg {
    font-size: 13.5px;
    color: #475569;
    line-height: 1.6;
    margin: 0 0 26px;
}
.tlrhp-mt-clean-actions {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 10px;
}
.tlrhp-mt-btn-light {
    padding: 9px 18px;
    border-radius: 8px;
    background: #f1f5f9;
    color: #334155 !important;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none !important;
}
.tlrhp-mt-btn-light:hover {
    background: #e2e8f0;
}
.tlrhp-mt-btn-dark {
    padding: 9px 20px;
    border-radius: 8px;
    background: #141b2d;
    color: #ffffff !important;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none !important;
}
.tlrhp-mt-btn-dark:hover {
    background: #131d6a;
}
</style>

<div class="tlrhp-mt-clean">
    <h4><?= htmlspecialchars($mt_judul, ENT_QUOTES, 'UTF-8') ?></h4>
    <div class="tlrhp-mt-clean-sub"><?= htmlspecialchars($mt_subjudul, ENT_QUOTES, 'UTF-8') ?></div>
    <p class="tlrhp-mt-clean-msg"><?= htmlspecialchars($mt_pesan, ENT_QUOTES, 'UTF-8') ?></p>
    <div class="tlrhp-mt-clean-actions">
        <a href="<?= site_url('tlhp') ?>" class="tlrhp-mt-btn-light">&larr; Kembali</a>
        <a href="<?= site_url('tlhp/tlhp/bpk') ?>" class="tlrhp-mt-btn-dark">Masuk BPK &rarr;</a>
    </div>
</div>
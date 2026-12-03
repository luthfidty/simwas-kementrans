<style>
.content-wrapper {
    background-color: #fafbfc !important;
}
.tlrhp-portal-wrap {
    min-height: calc(100vh - 145px);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 36px 16px 48px;
    font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
}

/* Header Tengah */
.tlrhp-portal-brand {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 18px;
    margin-bottom: 14px;
}
.tlrhp-portal-brand img {
    width: 62px;
    height: 62px;
    object-fit: contain;
}
.tlrhp-portal-divider {
    width: 1px;
    height: 48px;
    background-color: #e2e8f0;
}
.tlrhp-portal-brand-text {
    text-align: left;
}
.tlrhp-portal-brand-name {
    font-size: 26px;
    font-weight: 800;
    color: #131d6a;
    line-height: 1.05;
    letter-spacing: 0.4px;
}
.tlrhp-portal-brand-sub {
    font-size: 10px;
    font-weight: 700;
    color: #475569;
    text-transform: uppercase;
    letter-spacing: 0.35px;
    line-height: 1.35;
    margin-top: 4px;
}
.tlrhp-portal-unit {
    font-size: 13.5px;
    color: #64748b;
    margin: 0 0 32px;
    text-align: center;
}

/* Grid 2 Kartu */
.tlrhp-portal-grid {
    width: 100%;
    max-width: 820px;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 24px;
}
.tlrhp-portal-card {
    background: #ffffff;
    border: 1px solid #eef0f4;
    border-radius: 16px;
    padding: 36px 24px 32px;
    text-align: center;
    box-shadow: 0 2px 12px rgba(15, 23, 42, 0.03);
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: border-color 0.2s ease, box-shadow 0.2s ease;
}
.tlrhp-portal-card:hover {
    border-color: #dbe3ee;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
}

/* Kotak Logo di Tengah Kartu */
.tlrhp-portal-logo-box {
    width: 88px;
    height: 88px;
    border-radius: 16px;
    background: #f8f9fb;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 22px;
}
.tlrhp-portal-logo-box img {
    width: 54px;
    height: 54px;
    object-fit: contain;
}
.tlrhp-portal-logo-box i {
    font-size: 32px;
    color: #131d6a;
}

.tlrhp-portal-card-title {
    font-size: 17px;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 6px;
}
.tlrhp-portal-card-sub {
    font-size: 13px;
    color: #64748b;
    margin: 0 0 26px;
}

/* Tombol Aksi */
.tlrhp-portal-actions {
    margin-top: auto;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 10px;
}
.tlrhp-btn-active {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 112px;
    padding: 9px 22px;
    border-radius: 8px;
    background: #141b2d;
    color: #ffffff !important;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none !important;
    transition: background-color 0.18s ease;
}
.tlrhp-btn-active:hover {
    background: #131d6a;
    color: #ffffff !important;
}
.tlrhp-btn-muted {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 112px;
    padding: 9px 22px;
    border-radius: 8px;
    background: #f1f5f9;
    color: #64748b !important;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none !important;
    transition: background-color 0.18s ease, color 0.18s ease;
}
.tlrhp-btn-muted:hover {
    background: #e2e8f0;
    color: #334155 !important;
}

@media (max-width: 767.98px) {
    .tlrhp-portal-wrap {
        min-height: auto;
        padding: 24px 10px 36px;
    }
    .tlrhp-portal-grid {
        grid-template-columns: 1fr;
        max-width: 420px;
        gap: 16px;
    }
    .tlrhp-portal-brand {
        gap: 14px;
    }
    .tlrhp-portal-brand img {
        width: 52px;
        height: 52px;
    }
    .tlrhp-portal-brand-name {
        font-size: 23px;
    }
}
</style>

<div class="tlrhp-portal-wrap">
    <div class="tlrhp-portal-brand">
        <img src="<?= base_url('uploads/logo-kementrans.png') ?>" alt="Kementerian Transmigrasi">
        <div class="tlrhp-portal-divider"></div>
        <div class="tlrhp-portal-brand-text">
            <div class="tlrhp-portal-brand-name">TLRHP</div>
            <div class="tlrhp-portal-brand-sub">
                Tindak Lanjut Rekomendasi<br>Hasil Pengawasan
            </div>
        </div>
    </div>

    <p class="tlrhp-portal-unit">Inspektorat Jenderal Kementerian Transmigrasi</p>

    <div class="tlrhp-portal-grid">
        <!-- KOTAK 1: INTERNAL -->
        <div class="tlrhp-portal-card">
            <div class="tlrhp-portal-logo-box">
                <img src="<?= base_url('uploads/logo-kementrans.png') ?>" alt="Internal">
            </div>
            <h2 class="tlrhp-portal-card-title">Internal</h2>
            <p class="tlrhp-portal-card-sub">Inspektorat I &amp; Inspektorat II</p>
            <div class="tlrhp-portal-actions">
                <a href="<?= $internal_url ?>" class="tlrhp-btn-muted">Buka</a>
            </div>
        </div>

        <!-- KOTAK 2: EKSTERNAL -->
        <div class="tlrhp-portal-card">
            <div class="tlrhp-portal-logo-box">
                <i class="fas fa-landmark"></i>
            </div>
            <h2 class="tlrhp-portal-card-title">Eksternal</h2>
            <p class="tlrhp-portal-card-sub">BPK &amp; BPKP</p>
            <div class="tlrhp-portal-actions">
                <a href="<?= $bpk_url ?>" class="tlrhp-btn-active">BPK</a>
                <a href="<?= $bpkp_url ?>" class="tlrhp-btn-muted">BPKP</a>
            </div>
        </div>
    </div>
</div>
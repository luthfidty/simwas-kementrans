<style>
.content-wrapper {
    background-color: #fafbfc !important;
}
.param-portal-wrap {
    min-height: calc(100vh - 175px);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 36px 16px 48px;
    font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
}

/* Header Tengah */
.param-portal-brand {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 18px;
    margin-bottom: 14px;
}
.param-portal-brand img {
    width: 62px;
    height: 62px;
    object-fit: contain;
}
.param-portal-divider {
    width: 1px;
    height: 48px;
    background-color: #e2e8f0;
}
.param-portal-brand-text {
    text-align: left;
}
.param-portal-brand-name {
    font-size: 26px;
    font-weight: 800;
    color: #131d6a;
    line-height: 1.05;
    letter-spacing: 0.4px;
}
.param-portal-brand-sub {
    font-size: 10px;
    font-weight: 700;
    color: #475569;
    text-transform: uppercase;
    letter-spacing: 0.35px;
    line-height: 1.35;
    margin-top: 4px;
}
.param-portal-unit {
    font-size: 13.5px;
    color: #64748b;
    margin: 0 0 32px;
    text-align: center;
}

/* Grid 2 Kartu */
.param-portal-grid {
    width: 100%;
    max-width: 820px;
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 24px;
}
.param-portal-card {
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
.param-portal-card:hover {
    border-color: #dbe3ee;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.06);
}

/* Kotak Ikon */
.param-portal-icon-box {
    width: 88px;
    height: 88px;
    border-radius: 16px;
    background: #f8f9fb;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 22px;
}
.param-portal-icon-box i {
    font-size: 32px;
    color: #131d6a;
}

.param-portal-card-title {
    font-size: 17px;
    font-weight: 800;
    color: #0f172a;
    margin: 0 0 6px;
}
.param-portal-card-sub {
    font-size: 13px;
    color: #64748b;
    margin: 0 0 26px;
    line-height: 1.5;
}

/* Tombol Aksi */
.param-portal-actions {
    margin-top: auto;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-wrap: wrap;
    gap: 10px;
}
.param-btn-active {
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
.param-btn-active:hover {
    background: #131d6a;
    color: #ffffff !important;
}

@media (max-width: 767.98px) {
    .param-portal-wrap {
        min-height: auto;
        padding: 24px 10px 36px;
    }
    .param-portal-grid {
        grid-template-columns: 1fr;
        max-width: 420px;
        gap: 16px;
    }
    .param-portal-brand {
        gap: 14px;
    }
    .param-portal-brand img {
        width: 52px;
        height: 52px;
    }
    .param-portal-brand-name {
        font-size: 23px;
    }
}
</style>

<div class="param-portal-wrap">
    <div class="param-portal-brand">
        <img src="<?= base_url('uploads/logo-kementrans.png') ?>" alt="Kementerian Transmigrasi">
        <div class="param-portal-divider"></div>
        <div class="param-portal-brand-text">
            <div class="param-portal-brand-name">PARAMETER</div>
            <div class="param-portal-brand-sub">
                Pengaturan Data Master<br>&amp; Referensi Pengawasan
            </div>
        </div>
    </div>

    <p class="param-portal-unit">Inspektorat Jenderal Kementerian Transmigrasi</p>

    <div class="param-portal-grid">
        <!-- KOTAK 1: PARAMETER SATKER -->
        <div class="param-portal-card">
            <div class="param-portal-icon-box">
                <i class="fas fa-building"></i>
            </div>
            <h2 class="param-portal-card-title">Parameter Satker</h2>
            <p class="param-portal-card-sub">Provinsi &amp; Kabupaten / Kota</p>
            <div class="param-portal-actions">
                <a href="<?= site_url('parameter/satker/provinsi') ?>" class="param-btn-active">Buka</a>
            </div>
        </div>

        <!-- KOTAK 2: PARAMETER PENGAWASAN -->
        <div class="param-portal-card">
            <div class="param-portal-icon-box">
                <i class="fas fa-eye"></i>
            </div>
            <h2 class="param-portal-card-title">Parameter Pengawasan</h2>
            <p class="param-portal-card-sub">Tipe Pengawasan, Temuan, Penyebab &amp; Rekomendasi</p>
            <div class="param-portal-actions">
                <a href="<?= site_url('parameter/pengawasan/tipe_pengawasan') ?>" class="param-btn-active">Buka</a>
            </div>
        </div>
    </div>
</div>
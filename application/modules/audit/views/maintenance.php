<style type="text/css">
        html,
    body {
        background: #f4f6fb !important;
    }
    .main-sidebar,
    #sidebar-overlay,
    a[data-widget="pushmenu"] {
        display: none !important;
    }
    html body.sidebar-mini .main-header,
    html body.sidebar-mini .content-wrapper,
    html body.sidebar-mini .main-footer,
    html body.sidebar-mini.sidebar-collapse .main-header,
    html body.sidebar-mini.sidebar-collapse .content-wrapper,
    html body.sidebar-mini.sidebar-collapse .main-footer,
    html body:not(.sidebar-mini-md):not(.sidebar-mini-xs):not(.layout-top-nav) .main-header,
    html body:not(.sidebar-mini-md):not(.sidebar-mini-xs):not(.layout-top-nav) .content-wrapper,
    html body:not(.sidebar-mini-md):not(.sidebar-mini-xs):not(.layout-top-nav) .main-footer {
        margin-left: 0 !important;
        width: 100% !important;
    }
    .content-wrapper {
        background: #f4f6fb !important;
        min-height: calc(100vh - 65px) !important;
        padding-bottom: 64px !important;
        box-sizing: border-box !important;
    }

    .audit-mt-wrapper {
        width: 100%;
        min-height: calc(100vh - 130px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 32px 16px;
        box-sizing: border-box;
    }

    @media (min-width: 768px) {
        .main-footer {
            position: fixed !important;
            bottom: 0 !important;
            left: 0 !important;
            right: 0 !important;
            z-index: 1030 !important;
            background: #ffffff !important;
        }
    }

    .audit-mt-card {
        max-width: 560px;
        width: 100%;
        margin: 0 auto;
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 10px 30px rgba(19, 29, 106, 0.08);
        padding: 40px 32px;
        text-align: center;
    }
    .audit-mt-icon {
        width: 82px;
        height: 82px;
        margin: 0 auto 20px;
        border-radius: 20px;
        background: linear-gradient(135deg, #131d6a 0%, #323d90 100%);
        color: #ffd967;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 36px;
        box-shadow: 0 8px 20px rgba(19, 29, 106, 0.2);
    }
    .audit-mt-badge {
        display: inline-block;
        background: #fef3c7;
        color: #92400e;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.6px;
        text-transform: uppercase;
        padding: 5px 14px;
        border-radius: 999px;
        margin-bottom: 14px;
    }
    .audit-mt-title {
        font-size: 24px;
        font-weight: 800;
        color: #131d6a;
        margin-bottom: 10px;
    }
    .audit-mt-desc {
        font-size: 14.5px;
        color: #64748b;
        line-height: 1.65;
        margin-bottom: 28px;
    }
    .audit-mt-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #131d6a;
        color: #ffffff !important;
        font-weight: 600;
        font-size: 14px;
        padding: 10px 22px;
        border-radius: 10px;
        text-decoration: none !important;
        transition: all 0.2s ease;
    }
    .audit-mt-btn:hover {
        background: #323d90;
        transform: translateY(-1px);
    }
</style>

<div class="audit-mt-wrapper">
    <div class="audit-mt-card">
        <div class="audit-mt-icon">
            <i class="fas fa-tools"></i>
        </div>
        <span class="audit-mt-badge">
            <i class="fas fa-clock mr-1"></i> Under Maintenance
        </span>
        <h2 class="audit-mt-title">Modul SIMWAS Audit Sedang Dalam Pemeliharaan</h2>
        <p class="audit-mt-desc">
            Saat ini modul <strong>SIMWAS Audit</strong> sedang dalam tahap penyempurnaan dan pemeliharaan sistem.
            Silakan gunakan modul SIMWAS lainnya atau kembali ke halaman utama.
        </p>
        <a href="<?= site_url('profil/dashboard') ?>" class="audit-mt-btn">
            <i class="fas fa-home"></i> Kembali ke Home
        </a>
    </div>
</div>

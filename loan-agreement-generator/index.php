<?php
declare(strict_types=1);
require_once __DIR__ . '/../includes/generator_auth.php';
waqt_require_generator_auth('Loan Agreement & KFS Generator');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="robots" content="noindex, nofollow, noarchive, nosnippet" />
  <meta name="googlebot" content="noindex, nofollow, noarchive, nosnippet, max-video-preview:0, max-image-preview:none" />
  <meta name="bingbot" content="noindex, nofollow, noarchive, nosnippet" />
  <title>Loan Agreement, KFS &amp; Annexures Generator | Waqt Finance</title>

  <link id="faviconLink" rel="icon" type="image/png" href="" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Devanagari:wght@400;600;700&family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

  <!-- jsPDF & AutoTable for instant English vector PDF download -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.8.2/jspdf.plugin.autotable.min.js"></script>

  <style>
    :root {
      --primary: #18529c;
      --primary-dark: #0f3a73;
      --primary-soft: #eff6ff;
      --accent: #dc2626;
      --navy: #0c1a30;
      --success: #16a34a;
      --bg: #edf2f7;
      --card: #ffffff;
      --text: #0f172a;
      --muted: #64748b;
      --border: #cbd5e1;
      --border-light: #e2e8f0;
      --shadow: 0 12px 32px rgba(15, 23, 42, 0.09);
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Plus Jakarta Sans', 'Noto Sans Devanagari', system-ui, -apple-system, sans-serif;
      background: var(--bg);
      color: var(--text);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    .topbar {
      position: sticky;
      top: 0;
      z-index: 50;
      background: linear-gradient(90deg, #0c1a30 0%, #12294d 100%);
      color: #ffffff;
      padding: 11px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      box-shadow: 0 4px 20px rgba(12, 26, 48, 0.28);
      border-bottom: 2px solid rgba(255, 255, 255, 0.08);
      flex-wrap: wrap;
    }

    .brand { display: flex; align-items: center; gap: 12px; }

    .brand-logo-wrap {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      background: #ffffff;
      padding: 2px;
      display: grid;
      place-items: center;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.25);
      flex-shrink: 0;
    }

    .brand-logo-wrap img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      border-radius: 50%;
    }

    .brand h1 {
      font-family: 'Outfit', 'Plus Jakarta Sans', sans-serif;
      font-size: 17px;
      font-weight: 700;
      line-height: 1.2;
      letter-spacing: -0.2px;
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .brand-tag {
      font-size: 10px;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.6px;
      background: rgba(220, 38, 38, 0.9);
      color: #ffffff;
      padding: 2px 7px;
      border-radius: 999px;
    }

    .brand p { font-size: 11.5px; color: #94a3b8; margin-top: 2px; }

    .topbar-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }

    .btn {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      border: none;
      border-radius: 9px;
      padding: 9px 15px;
      font-family: inherit;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.16s ease;
      text-decoration: none;
      white-space: nowrap;
    }

    .btn-outline {
      background: rgba(255, 255, 255, 0.1);
      color: #e2e8f0;
      border: 1px solid rgba(255, 255, 255, 0.18);
    }
    .btn-outline:hover { background: rgba(255, 255, 255, 0.2); }

    .btn-primary {
      background: #2563eb;
      color: #ffffff;
      box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
    }
    .btn-primary:hover { background: #1d4ed8; transform: translateY(-1px); }

    .btn-success {
      background: #16a34a;
      color: #ffffff;
      box-shadow: 0 4px 14px rgba(22, 163, 74, 0.3);
    }
    .btn-success:hover { background: #15803d; transform: translateY(-1px); }

    .mobile-tabs {
      display: none;
      background: #ffffff;
      border-bottom: 1px solid var(--border);
      padding: 8px 16px;
      gap: 8px;
    }

    .mobile-tab {
      flex: 1;
      padding: 9px;
      border: 1px solid var(--border);
      background: #f8fafc;
      border-radius: 8px;
      font-family: inherit;
      font-size: 13px;
      font-weight: 600;
      color: var(--muted);
      cursor: pointer;
    }

    .mobile-tab.active { background: var(--primary); color: #ffffff; border-color: var(--primary); }

    .workspace {
      display: grid;
      grid-template-columns: 455px minmax(0, 1fr);
      gap: 24px;
      padding: 20px 24px;
      max-width: 1700px;
      width: 100%;
      margin: 0 auto;
      align-items: start;
    }

    .form-panel {
      display: flex;
      flex-direction: column;
      gap: 14px;
      position: sticky;
      top: 76px;
      max-height: calc(100vh - 96px);
      overflow-y: auto;
      padding: 2px 6px 10px 2px;
    }

    .form-panel::-webkit-scrollbar { width: 6px; }
    .form-panel::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 999px; }

    .summary-strip {
      background: linear-gradient(135deg, #0c1a30 0%, #18529c 100%);
      color: #ffffff;
      border-radius: 14px;
      padding: 13px 15px;
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 8px;
      box-shadow: 0 8px 20px rgba(24, 82, 156, 0.22);
      flex-shrink: 0;
    }

    .summary-item {
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(255, 255, 255, 0.12);
      border-radius: 10px;
      padding: 8px 10px;
    }

    .summary-label { font-size: 11px; color: #cbd5e1; display: block; margin-bottom: 2px; }
    .summary-val { font-size: 14px; font-weight: 700; color: #ffffff; }

    .drafts-bar {
      background: var(--card);
      border: 1px solid var(--border-light);
      border-radius: 12px;
      padding: 10px 12px;
      display: flex;
      align-items: center;
      gap: 8px;
      box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
      flex-shrink: 0;
    }

    .drafts-bar select {
      flex: 1;
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 7px 10px;
      font-family: inherit;
      font-size: 12.5px;
      background: #f8fafc;
      color: var(--text);
    }

    .btn-mini {
      border: 1px solid var(--border);
      background: #f8fafc;
      color: var(--text);
      border-radius: 8px;
      padding: 7px 10px;
      font-family: inherit;
      font-size: 12px;
      font-weight: 600;
      cursor: pointer;
    }
    .btn-mini:hover { background: #e2e8f0; }

    .form-card {
      background: var(--card);
      border: 1px solid var(--border-light);
      border-radius: 14px;
      overflow: hidden;
      box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
      flex-shrink: 0;
    }

    .card-header {
      padding: 12px 16px;
      background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
      border-bottom: 1px solid var(--border-light);
      display: flex;
      align-items: center;
      justify-content: space-between;
      cursor: pointer;
      user-select: none;
    }

    .card-header-title {
      display: flex;
      align-items: center;
      gap: 9px;
      font-size: 13.5px;
      font-weight: 700;
      color: var(--navy);
    }

    .step-badge {
      width: 22px;
      height: 22px;
      border-radius: 7px;
      background: var(--primary);
      color: #ffffff;
      font-size: 11px;
      font-weight: 800;
      display: grid;
      place-items: center;
      flex-shrink: 0;
    }

    .card-chevron { color: var(--muted); font-size: 12px; transition: transform 0.2s ease; }
    .form-card.collapsed .card-chevron { transform: rotate(-90deg); }
    .form-card.collapsed .card-body { display: none; }

    .card-body {
      padding: 14px 16px;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 11px;
    }

    .field { display: flex; flex-direction: column; gap: 5px; }
    .field.full { grid-column: 1 / -1; }

    .field label {
      font-size: 11.5px;
      font-weight: 600;
      color: #475569;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 6px;
    }

    .label-action {
      font-size: 11px;
      font-weight: 600;
      color: var(--primary);
      background: var(--primary-soft);
      border: 1px solid #bfdbfe;
      border-radius: 5px;
      padding: 1px 6px;
      cursor: pointer;
    }
    .label-action:hover { background: #dbeafe; }

    .field input,
    .field select,
    .field textarea {
      width: 100%;
      border: 1px solid var(--border);
      border-radius: 8px;
      padding: 8px 10px;
      font-family: inherit;
      font-size: 13px;
      color: var(--text);
      background: #f8fafc;
      transition: all 0.15s ease;
    }

    .field input:focus,
    .field select:focus,
    .field textarea:focus {
      outline: none;
      background: #ffffff;
      border-color: var(--primary);
      box-shadow: 0 0 0 3px rgba(24, 82, 156, 0.12);
    }

    .field .hint { font-size: 10.5px; color: var(--muted); }

    .toggle-row {
      grid-column: 1 / -1;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 7px 10px;
      background: #f8fafc;
      border: 1px solid var(--border-light);
      border-radius: 8px;
      font-size: 12.5px;
      font-weight: 600;
      color: var(--navy);
    }

    .toggle-row input[type="checkbox"] {
      width: 17px;
      height: 17px;
      accent-color: var(--primary);
      cursor: pointer;
    }

    /* Preview Panel */
    .preview-panel {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 14px;
      min-width: 0;
    }

    .preview-toolbar {
      width: 100%;
      max-width: 210mm;
      background: #ffffff;
      border: 1px solid var(--border-light);
      border-radius: 12px;
      padding: 10px 16px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 12px;
      flex-wrap: wrap;
      font-size: 12.5px;
      color: var(--muted);
      box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    }
    .preview-toolbar strong { color: var(--text); }

    .letter-wrapper {
      width: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 18px;
    }

    .letter-document {
      width: 210mm;
      max-width: 100%;
      font-family: Arial, 'Noto Sans Devanagari', Helvetica, sans-serif;
      color: #000000;
      font-size: 9.8pt;
      line-height: 1.42;
    }

    .letter-page {
      position: relative;
      overflow: hidden;
      background: #ffffff;
      padding: 14mm 16mm 22mm 16mm;
      box-shadow: var(--shadow);
      border: 1px solid #d1d5db;
      margin-bottom: 18px;
    }

    .letter-page > *:not(.doc-watermark) { position: relative; z-index: 1; }

    .doc-watermark {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      width: 280px;
      height: 280px;
      object-fit: contain;
      opacity: 0.045;
      pointer-events: none;
      user-select: none;
      z-index: 0;
    }

    .doc-letterhead {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      padding-bottom: 11px;
      margin-bottom: 13px;
      border-bottom: 1.8px solid #18529c;
    }

    .lh-brand { display: flex; align-items: center; gap: 13px; flex: 1; min-width: 0; }
    .lh-brand img { width: 62px; height: 62px; object-fit: contain; border-radius: 50%; flex-shrink: 0; }

    .lh-brand-name {
      font-size: 13.5pt;
      font-weight: 800;
      color: #18529c;
      letter-spacing: 0.3px;
      line-height: 1.18;
    }

    .lh-brand-sub {
      font-size: 7.7pt;
      color: #475569;
      font-weight: 500;
      letter-spacing: 0.1px;
      line-height: 1.32;
      margin-top: 2.5px;
    }

    .lh-right {
      text-align: right;
      font-size: 8.2pt;
      color: #334155;
      line-height: 1.5;
      flex-shrink: 0;
    }
    .lh-right strong { color: #0f172a; }

    .doc-title {
      text-align: center;
      font-size: 15pt;
      font-weight: 800;
      color: #0c1a30;
      margin: 4px 0 11px;
      letter-spacing: 0.7px;
      text-transform: uppercase;
      text-decoration: underline;
      text-underline-offset: 4px;
    }

    .doc-subtitle {
      text-align: center;
      font-size: 11.5pt;
      font-weight: 700;
      color: #0c1a30;
      margin: 12px 0 8px;
      text-transform: uppercase;
      text-decoration: underline;
      text-underline-offset: 3px;
    }

    .doc-p {
      margin-bottom: 7px;
      font-size: 9.5pt;
      line-height: 1.44;
      color: #0f172a;
      text-align: justify;
    }

    .doc-hi {
      display: block;
      margin-top: 2px;
      margin-bottom: 7px;
      font-size: 9.1pt;
      line-height: 1.48;
      color: #1e293b;
      font-family: 'Noto Sans Devanagari', Arial, sans-serif;
    }

    .doc-section-title {
      font-size: 10.4pt;
      font-weight: 800;
      color: #0c1a30;
      margin: 12px 0 5px;
      text-transform: uppercase;
    }

    .doc-section-title .doc-hi {
      text-transform: none;
      font-weight: 700;
      font-size: 9.5pt;
      margin: 1px 0 3px;
    }

    .doc-clause-row {
      margin-bottom: 7px;
      font-size: 9.4pt;
      line-height: 1.42;
      text-align: justify;
    }

    .doc-clause-row strong.clause-num {
      color: #0c1a30;
      margin-right: 4px;
    }

    .doc-def-item {
      margin-bottom: 7.5px;
      font-size: 9.35pt;
      line-height: 1.42;
      text-align: justify;
    }

    .doc-sublist {
      margin: 4px 0 6px 18px;
      list-style: none;
    }

    .doc-sublist li {
      margin-bottom: 5px;
      font-size: 9.3pt;
      line-height: 1.42;
      text-align: justify;
    }

    .doc-table {
      width: 100%;
      border-collapse: collapse;
      margin: 8px 0 11px;
      font-size: 8.9pt;
    }

    .doc-table th,
    .doc-table td {
      border: 1px solid #475569;
      padding: 4.5px 7px;
      vertical-align: top;
      text-align: left;
    }

    .doc-table thead th {
      background: #e8f0fe;
      color: #0c1a30;
      font-weight: 700;
    }

    .doc-table.kv-table td:first-child {
      width: 34%;
      font-weight: 700;
      background: #f8fafc;
    }

    .schedule-table th,
    .schedule-table td {
      text-align: right;
      font-size: 8.5pt;
      padding: 3.6px 6px;
    }
    .schedule-table th:first-child,
    .schedule-table td:first-child,
    .schedule-table th:nth-child(2),
    .schedule-table td:nth-child(2) { text-align: left; }

    .schedule-table thead th {
      background: #18529c;
      color: #ffffff;
      font-weight: 700;
    }

    .schedule-table tbody tr:nth-child(even) { background: #f8fafc; }

    .stamp-box {
      display: inline-block;
      border: 1.5px dashed #475569;
      padding: 12px 18px;
      margin: 8px 0;
      font-size: 8.8pt;
      font-weight: 600;
      color: #334155;
      background: #f8fafc;
    }

    .grievance-box {
      background: #f8fafc;
      border: 1px solid #cbd5e1;
      border-left: 3.5px solid #18529c;
      border-radius: 4px;
      padding: 8px 11px;
      margin: 7px 0 10px;
      font-size: 9.1pt;
      line-height: 1.48;
    }

    .doc-page-footer {
      margin-top: 18px;
      padding-top: 6px;
      border-top: 1px solid #e2e8f0;
      display: flex;
      justify-content: space-between;
      font-size: 7.8pt;
      color: #64748b;
    }

    .upload-dropzone {
      grid-column: 1 / -1;
      border: 1.5px dashed #93c5fd;
      background: #eff6ff;
      border-radius: 10px;
      padding: 12px;
      text-align: center;
      cursor: pointer;
      transition: all 0.16s ease;
      font-size: 12.5px;
      color: #1e3a8a;
    }
    .upload-dropzone:hover { background: #dbeafe; border-color: #2563eb; }
    .upload-dropzone i { font-size: 18px; margin-bottom: 4px; display: block; color: #18529c; }

    .uploaded-list {
      grid-column: 1 / -1;
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .uploaded-item {
      display: grid;
      grid-template-columns: 52px minmax(0, 1fr) auto;
      gap: 8px;
      align-items: center;
      background: #f8fafc;
      border: 1px solid var(--border-light);
      border-radius: 8px;
      padding: 6px 8px;
    }

    .uploaded-item img {
      width: 52px;
      height: 52px;
      object-fit: cover;
      border-radius: 6px;
      border: 1px solid #cbd5e1;
      background: #ffffff;
    }

    .photo-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 12px;
      margin-top: 8px;
    }

    .photo-card {
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      padding: 8px;
      background: #fafafa;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 6px;
      break-inside: avoid;
      page-break-inside: avoid;
    }

    .photo-card img {
      width: 100%;
      height: 82mm;
      object-fit: contain;
      background: #ffffff;
      border: 1px solid #e2e8f0;
      border-radius: 4px;
    }

    .photo-caption {
      font-size: 8.8pt;
      font-weight: 700;
      color: #0c1a30;
      text-align: center;
    }

    .page-break { page-break-after: always; break-after: page; }

    .toast {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background: #0f172a;
      color: #ffffff;
      padding: 11px 16px;
      border-radius: 10px;
      font-size: 13px;
      font-weight: 500;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.25);
      opacity: 0;
      transform: translateY(12px);
      pointer-events: none;
      transition: all 0.22s ease;
      z-index: 99;
      max-width: 420px;
    }
    .toast.show { opacity: 1; transform: translateY(0); }

    @media (max-width: 1150px) {
      .workspace { grid-template-columns: 1fr; }
      .form-panel { position: static; max-height: none; overflow-y: visible; padding: 0; }
      .mobile-tabs { display: flex; }
      .workspace.show-preview .form-panel { display: none; }
      .workspace.show-form .preview-panel { display: none; }
    }

    @media (max-width: 600px) {
      .card-body { grid-template-columns: 1fr; }
      .topbar { padding: 10px 14px; }
      .workspace { padding: 12px; }
      .letter-page { padding: 10px 12px; }
    }

    @media print {
      @page { size: A4 portrait; margin: 12mm 14mm 22mm 14mm; }
      body { background: #ffffff !important; }
      .topbar, .mobile-tabs, .form-panel, .preview-toolbar, .toast { display: none !important; }
      .workspace { display: block !important; padding: 0 !important; margin: 0 !important; max-width: none !important; }
      .preview-panel, .letter-wrapper { display: block !important; width: 100% !important; gap: 0 !important; }
      .letter-document { width: 100% !important; max-width: none !important; }
      .letter-page { box-shadow: none !important; border: none !important; padding: 0 !important; margin: 0 !important; overflow: visible !important; }
      .doc-table tr { break-inside: avoid; page-break-inside: avoid; }
      .schedule-table thead { display: table-header-group; }
    }
  </style>
</head>
<body>
  <header class="topbar">
    <div class="brand">
      <div class="brand-logo-wrap">
        <img id="topbarLogoImg" src="" alt="Waqt Finance Logo" />
      </div>
      <div>
        <h1>WAQT FINANCE <span class="brand-tag">Loan Agreement</span></h1>
        <p>Live editor &mdash; generate Loan Agreement, Schedule, KFS, APR, Repayment Schedule &amp; Annexures</p>
      </div>
    </div>

    <div class="topbar-actions">
      <button type="button" class="btn btn-outline" id="btnResetSample">
        <i class="fa-solid fa-rotate-left"></i> Sample Data
      </button>
      <button type="button" class="btn btn-outline" id="btnClearForm">
        <i class="fa-solid fa-eraser"></i> Clear
      </button>
      <button type="button" class="btn btn-success" id="btnPrint">
        <i class="fa-solid fa-print"></i> Print / Save PDF
      </button>
      <button type="button" class="btn btn-primary" id="btnDownloadPdf">
        <i class="fa-solid fa-file-arrow-down"></i> Download PDF
      </button>
      <?= waqt_generator_lock_button_html('btn btn-outline') ?>
    </div>
  </header>

  <div class="mobile-tabs">
    <button type="button" class="mobile-tab active" id="tabForm">1. Edit Details</button>
    <button type="button" class="mobile-tab" id="tabPreview">2. Live Preview</button>
  </div>

  <main class="workspace show-form" id="workspace">
    <!-- LEFT: INPUT FORM -->
    <aside class="form-panel">
      <div class="summary-strip">
        <div class="summary-item">
          <span class="summary-label">Installment</span>
          <span class="summary-val" id="sumEmi">Rs. 1,295.89</span>
        </div>
        <div class="summary-item">
          <span class="summary-label">Net Disbursed</span>
          <span class="summary-val" id="sumNet">Rs. 2,82,300</span>
        </div>
        <div class="summary-item">
          <span class="summary-label">Total Payable</span>
          <span class="summary-val" id="sumPayable">Rs. 3,88,767.12</span>
        </div>
      </div>

      <div class="drafts-bar">
        <select id="savedDraftsSelect">
          <option value="">-- Saved Agreements (0) --</option>
        </select>
        <button type="button" class="btn-mini" id="btnSaveDraft" title="Save agreement locally">
          <i class="fa-solid fa-bookmark"></i> Save
        </button>
        <button type="button" class="btn-mini" id="btnDeleteDraft" title="Delete selected saved agreement">
          <i class="fa-solid fa-trash"></i>
        </button>
      </div>

      <!-- 1. Agreement, Borrower, Co-Applicant & Business -->
      <div class="form-card">
        <div class="card-header" onclick="toggleCard(this)">
          <div class="card-header-title">
            <span class="step-badge">1</span>
            <span>Borrower, Co-Applicant &amp; Agreement</span>
          </div>
          <i class="fa-solid fa-chevron-down card-chevron"></i>
        </div>
        <div class="card-body">
          <div class="field full">
            <label for="languageMode">Document Language Mode</label>
            <select id="languageMode">
              <option value="bilingual" selected>Bilingual (English + Hindi) &mdash; Print / Save PDF</option>
              <option value="english">English Only &mdash; Instant Vector PDF &amp; Print</option>
            </select>
          </div>
          <div class="field">
            <label for="agreementDate">
              <span>Execution Date</span>
              <button type="button" class="label-action" id="btnTodayDate">Today</button>
            </label>
            <input type="text" id="agreementDate" value="-" placeholder="DD/MM/YYYY or -" />
          </div>
          <div class="field">
            <label for="executionPlace">Place of Execution</label>
            <input type="text" id="executionPlace" value="Jaipur, Rajasthan" placeholder="e.g. Jaipur, Rajasthan" />
          </div>
          <div class="field full">
            <label for="loanAppNo">
              <span>Loan Application / Account No.</span>
              <button type="button" class="label-action" id="btnGenAppNo">Generate</button>
            </label>
            <input type="text" id="loanAppNo" value="" placeholder="Enter Loan Application Number (optional)" />
          </div>
          <div class="field full">
            <label for="applicantName">Borrower / Applicant Name</label>
            <input type="text" id="applicantName" value="Anikesh Kumar" placeholder="e.g. Anikesh Kumar" />
          </div>
          <div class="field full">
            <label for="applicantAddress">Borrower Address</label>
            <input type="text" id="applicantAddress" value="Naya nagar Ward no-13 Supaul Bihar - 852131" placeholder="Enter full residential address" />
          </div>
          <div class="field full">
            <label for="registeredMobile">Registered Mobile Number</label>
            <input type="text" id="registeredMobile" value="" placeholder="e.g. +91 98XXXXXXXX (optional)" maxlength="15" />
          </div>
          <div class="field">
            <label for="applicantPan">Borrower PAN Number</label>
            <input type="text" id="applicantPan" value="" placeholder="e.g. ABCDE1234F (optional)" maxlength="10" style="text-transform:uppercase;" />
          </div>
          <div class="field">
            <label for="applicantAadhaar">Borrower Aadhaar Number</label>
            <input type="text" id="applicantAadhaar" value="" placeholder="e.g. XXXX XXXX 1234 (optional)" maxlength="14" />
          </div>
          <div class="field full">
            <label for="coApplicantName">Co-Borrower 1 / Co-Applicant Name</label>
            <input type="text" id="coApplicantName" value="" placeholder="Enter Co-Borrower Name (optional)" />
          </div>
          <div class="field full">
            <label for="coApplicantAddress">Co-Borrower Address</label>
            <input type="text" id="coApplicantAddress" value="" placeholder="Enter Co-Borrower Address (optional)" />
          </div>
          <div class="field">
            <label for="coApplicantPan">Co-Borrower PAN Number</label>
            <input type="text" id="coApplicantPan" value="" placeholder="e.g. FGHIJ5678K (optional)" maxlength="10" style="text-transform:uppercase;" />
          </div>
          <div class="field">
            <label for="coApplicantAadhaar">Co-Borrower Aadhaar Number</label>
            <input type="text" id="coApplicantAadhaar" value="" placeholder="e.g. XXXX XXXX 5678 (optional)" maxlength="14" />
          </div>
          <div class="field">
            <label for="coBorrower2Name">Co-Borrower 2 (optional)</label>
            <input type="text" id="coBorrower2Name" value="" placeholder="Optional" />
          </div>
          <div class="field">
            <label for="coBorrower3Name">Co-Borrower 3 (optional)</label>
            <input type="text" id="coBorrower3Name" value="" placeholder="Optional" />
          </div>
          <div class="field full">
            <label for="businessName">Business / Firm Name</label>
            <input type="text" id="businessName" value="" placeholder="Enter Business / Shop Name (optional)" />
          </div>
          <div class="field full">
            <label for="businessAddress">Business / Office Address</label>
            <input type="text" id="businessAddress" value="" placeholder="Enter Business / Office Address (optional)" />
          </div>
          <div class="field">
            <label for="productName">Product / Type of Loan</label>
            <input type="text" id="productName" value="Merchant Cash Advance" />
          </div>
          <div class="field">
            <label for="nbfcName">Lender / NBFC Name</label>
            <input type="text" id="nbfcName" value="WAQT Finance Private Limited" />
          </div>
        </div>
      </div>

      <!-- 2. Loan Terms, Disbursal & Schedule -->
      <div class="form-card">
        <div class="card-header" onclick="toggleCard(this)">
          <div class="card-header-title">
            <span class="step-badge">2</span>
            <span>Loan Amount, Flat Interest &amp; Schedule</span>
          </div>
          <i class="fa-solid fa-chevron-down card-chevron"></i>
        </div>
        <div class="card-body">
          <div class="field">
            <label for="loanAmount">Loan Amount (Rs.)</label>
            <input type="number" id="loanAmount" value="300000" min="1" step="1" />
          </div>
          <div class="field">
            <label for="interestRate">Rate of Interest (% / Year)</label>
            <input type="number" id="interestRate" value="36" min="0" step="0.01" />
          </div>
          <div class="field">
            <label for="tenureValue">Tenure</label>
            <input type="number" id="tenureValue" value="300" min="1" step="1" />
          </div>
          <div class="field">
            <label for="tenureUnit">Tenure Unit</label>
            <select id="tenureUnit">
              <option value="DAYS" selected>DAYS</option>
              <option value="WEEKS">WEEKS</option>
              <option value="MONTHS">MONTHS</option>
            </select>
          </div>
          <div class="field">
            <label for="repaymentFreq">Repayment Frequency</label>
            <select id="repaymentFreq">
              <option value="Daily" selected>Daily</option>
              <option value="Weekly">Weekly</option>
              <option value="Monthly">Monthly</option>
            </select>
          </div>
          <div class="field">
            <label for="numInstallments">
              <span>No. of Installments</span>
              <button type="button" class="label-action" id="btnSyncInstallments">Sync</button>
            </label>
            <input type="number" id="numInstallments" value="300" min="1" step="1" />
          </div>
          <div class="field">
            <label for="firstInstallmentDate">First Installment Date</label>
            <input type="date" id="firstInstallmentDate" value="2026-08-10" />
          </div>
          <div class="field">
            <label for="disbursalDate">
              <span>Disbursement Date</span>
              <button type="button" class="label-action" id="btnTodayDisb">Today</button>
            </label>
            <input type="text" id="disbursalDate" value="-" placeholder="- or DD/MM/YYYY" />
          </div>
          <div class="field full">
            <label for="disbursalMode">Cheque / RTGS / NEFT / UTR Ref. No.</label>
            <input type="text" id="disbursalMode" value="-" placeholder="- or UTR / Reference Number" />
          </div>
        </div>
      </div>

      <!-- 3. Disbursement Bank Details -->
      <div class="form-card">
        <div class="card-header" onclick="toggleCard(this)">
          <div class="card-header-title">
            <span class="step-badge">3</span>
            <span>Disbursement Bank Details</span>
          </div>
          <i class="fa-solid fa-chevron-down card-chevron"></i>
        </div>
        <div class="card-body">
          <div class="field full">
            <label for="bankAccountHolder">
              <span>Account Holder / Payee Name</span>
              <button type="button" class="label-action" id="btnSameAsApplicant">Same as Borrower</button>
            </label>
            <input type="text" id="bankAccountHolder" value="" placeholder="Enter Account Holder Name (optional)" />
          </div>
          <div class="field">
            <label for="bankName">Bank Name</label>
            <input type="text" id="bankName" value="" placeholder="e.g. State Bank of India" />
          </div>
          <div class="field">
            <label for="bankAccountNumber">Account Number</label>
            <input type="text" id="bankAccountNumber" value="" placeholder="Enter Account Number" />
          </div>
          <div class="field">
            <label for="bankIfsc">IFSC Code</label>
            <input type="text" id="bankIfsc" value="" placeholder="e.g. SBIN0001234" maxlength="11" style="text-transform:uppercase;" />
          </div>
          <div class="field">
            <label for="bankBranch">Branch Name</label>
            <input type="text" id="bankBranch" value="" placeholder="e.g. Jaipur Main" />
          </div>
        </div>
      </div>

      <!-- 4. Fees, KFS & Contingent Charges -->
      <div class="form-card">
        <div class="card-header" onclick="toggleCard(this)">
          <div class="card-header-title">
            <span class="step-badge">4</span>
            <span>Fees, KFS &amp; Contingent Charges</span>
          </div>
          <i class="fa-solid fa-chevron-down card-chevron"></i>
        </div>
        <div class="card-body">
          <div class="field">
            <label for="pfPercent">Processing Fee (%)</label>
            <input type="number" id="pfPercent" value="5" min="0" step="0.01" />
          </div>
          <div class="field">
            <label for="processingFee">Processing Fee (Rs.)</label>
            <input type="number" id="processingFee" value="15000" min="0" step="0.01" />
          </div>
          <div class="field">
            <label for="gstPercent">GST (Fixed 18% on PF)</label>
            <input type="number" id="gstPercent" value="18" readonly tabindex="-1" style="background:#e2e8f0; color:#475569; cursor:not-allowed;" />
          </div>
          <div class="field">
            <label for="gstAmount">GST Charges @ 18% (Rs.)</label>
            <input type="number" id="gstAmount" value="2700" readonly tabindex="-1" style="background:#e2e8f0; color:#475569; cursor:not-allowed;" />
          </div>
          <div class="field">
            <label for="insuranceCharges">Insurance Charges (ii)</label>
            <input type="text" id="insuranceCharges" value="-" placeholder="- or amount" />
          </div>
          <div class="field">
            <label for="stampPaperCharges">Stamp Paper Charges (iii)</label>
            <input type="text" id="stampPaperCharges" value="-" placeholder="- or amount" />
          </div>
          <div class="field">
            <label for="otherUpfront">Other Up-front Charges</label>
            <input type="text" id="otherUpfront" value="-" placeholder="- or amount" />
          </div>
          <div class="field">
            <label for="otherThirdPartyCharges">Payable to 3rd Party (B)</label>
            <input type="text" id="otherThirdPartyCharges" value="-" placeholder="- or amount" />
          </div>

          <div class="field full">
            <label for="interestCalcMode">
              <span>Interest Calculation Mode</span>
              <button type="button" class="label-action" id="btnRecalcKfs">Auto-Calc All</button>
            </label>
            <select id="interestCalcMode">
              <option value="flat" selected>Flat Interest Calculation (Amount &times; Rate% &times; Days / 365)</option>
              <option value="schedule">Reducing Balance Schedule</option>
              <option value="manual">Manual Entry</option>
            </select>
          </div>

          <div class="field">
            <label for="totalInterestCharge">Total Interest (Rs.)</label>
            <input type="number" id="totalInterestCharge" value="88767.12" min="0" step="0.01" />
          </div>
          <div class="field">
            <label for="netDisbursedAmount">Net Disbursed (Rs.)</label>
            <input type="number" id="netDisbursedAmount" value="282300" step="0.01" />
          </div>
          <div class="field">
            <label for="totalPayableAmount">Total Payable (Rs.)</label>
            <input type="number" id="totalPayableAmount" value="388767.12" step="0.01" />
          </div>
          <div class="field">
            <label for="kfsInstallmentAmount">Installment / EPI (Rs.)</label>
            <input type="number" id="kfsInstallmentAmount" value="1295.89" step="0.01" />
          </div>
          <div class="field">
            <label for="aprValue">
              <span>APR % (Item 9)</span>
              <button type="button" class="label-action" id="btnCalcApr">Calc IRR</button>
            </label>
            <input type="text" id="aprValue" value="-" placeholder="- or e.g. 72.15%" />
          </div>
          <div class="field">
            <label for="coolingOff">Cooling Off Period</label>
            <input type="text" id="coolingOff" value="3 Days" />
          </div>
          <div class="field">
            <label for="penalDelayedCharge">Penal Charge (Delayed)</label>
            <input type="text" id="penalDelayedCharge" value="0.5% Per Day" />
          </div>
          <div class="field">
            <label for="otherPenalCharge">Other Penal Charge</label>
            <input type="text" id="otherPenalCharge" value="3% on overdue amount (principal o/s + interest o/s)" />
          </div>
          <div class="field">
            <label for="foreclosureCharge">Foreclosure Charge</label>
            <input type="text" id="foreclosureCharge" value="4% + GST" />
          </div>
          <div class="field">
            <label for="switchingCharge">Switching Charges</label>
            <input type="text" id="switchingCharge" value="NA" />
          </div>
          <div class="field">
            <label for="otherContingentCharge">Other Contingent Charges</label>
            <input type="text" id="otherContingentCharge" value="Rs. 125 Bounce Charge" />
          </div>
          <div class="field">
            <label for="transferSecuritisation">Transfer / Securitisation</label>
            <select id="transferSecuritisation">
              <option value="No" selected>No</option>
              <option value="Yes">Yes</option>
            </select>
          </div>
        </div>
      </div>

      <!-- 5. Waqt Finance Offices, Jurisdiction & Annexures -->
      <div class="form-card">
        <div class="card-header" onclick="toggleCard(this)">
          <div class="card-header-title">
            <span class="step-badge">5</span>
            <span>Waqt Finance Offices, Jurisdiction &amp; Witness</span>
          </div>
          <i class="fa-solid fa-chevron-down card-chevron"></i>
        </div>
        <div class="card-body">
          <div class="field full">
            <label for="brandTitle">Letterhead Brand Title</label>
            <input type="text" id="brandTitle" value="WAQT FINANCE PRIVATE LIMITED" />
          </div>
          <div class="field full">
            <label for="companyName">Company / Lender &amp; LSP Name</label>
            <input type="text" id="companyName" value="WAQT Finance Private Limited" />
          </div>
          <div class="field full">
            <label for="companyAddress">Corporate Office Address</label>
            <input type="text" id="companyAddress" value="BSI Business Park, Sector 63, Noida, UP - 201301" />
          </div>
          <div class="field full">
            <label for="registeredAddress">Registered Office Address (Rajasthan)</label>
            <input type="text" id="registeredAddress" value="15K-5 Jyoti Nagar Housing Board Colony, Sahakar Marg, Jaipur, Rajasthan - 302005" />
          </div>
          <div class="field">
            <label for="companyEmail">Support Email</label>
            <input type="email" id="companyEmail" value="customercare@waqtfinance.com" />
          </div>
          <div class="field">
            <label for="supportPhone">Support Phone</label>
            <input type="text" id="supportPhone" value="+91 92170 86610" />
          </div>
          <div class="field">
            <label for="jurisdictionState">Legal Jurisdiction State</label>
            <input type="text" id="jurisdictionState" value="Rajasthan" />
          </div>
          <div class="field">
            <label for="arbitrationCity">Seat of Arbitration / Courts</label>
            <input type="text" id="arbitrationCity" value="Jaipur, Rajasthan" />
          </div>
          <div class="field">
            <label for="grievanceOfficerName">Grievance Officer Name</label>
            <input type="text" id="grievanceOfficerName" value="Sanjay Kumar" />
          </div>
          <div class="field">
            <label for="grievanceOfficerPhone">Grievance Officer Phone</label>
            <input type="text" id="grievanceOfficerPhone" value="+91 95602 60240" />
          </div>
          <div class="field full">
            <label for="grievanceOfficerEmail">Grievance Officer Email</label>
            <input type="email" id="grievanceOfficerEmail" value="customercare@waqtfinance.com" />
          </div>
          <div class="field full">
            <label for="grievanceOfficerAddress">Grievance Officer Address</label>
            <input type="text" id="grievanceOfficerAddress" value="15K-5 Jyoti Nagar Housing Board Colony, Sahakar Marg, Jaipur, Rajasthan 302005" />
          </div>
          <div class="field">
            <label for="witnessName">Witness Name (Promissory Note)</label>
            <input type="text" id="witnessName" value="" placeholder="Optional" />
          </div>
          <div class="field">
            <label for="witnessAddress">Witness Address</label>
            <input type="text" id="witnessAddress" value="" placeholder="Optional" />
          </div>
          <div class="field">
            <label for="vernacularEmployeeName">Employee Name (Vernacular Decl.)</label>
            <input type="text" id="vernacularEmployeeName" value="" placeholder="Optional" />
          </div>
          <div class="field">
            <label for="vernacularLanguage">Explained Language</label>
            <input type="text" id="vernacularLanguage" value="" placeholder="e.g. Hindi" />
          </div>
          <div class="field full">
            <label for="vernacularEmployeeAddress">Employee Address / Branch</label>
            <input type="text" id="vernacularEmployeeAddress" value="" placeholder="Optional" />
          </div>

          <div class="toggle-row">
            <span>Include Waqt Finance Letterhead &amp; Logo</span>
            <input type="checkbox" id="showLogoToggle" checked />
          </div>
          <div class="toggle-row">
            <span>Include Subtle Center Watermark</span>
            <input type="checkbox" id="showWatermarkToggle" checked />
          </div>
        </div>
      </div>

      <!-- 6. Upload Shop / Premises Images -->
      <div class="form-card">
        <div class="card-header" onclick="toggleCard(this)">
          <div class="card-header-title">
            <span class="step-badge">6</span>
            <span>Shop / Premises Images (Last Page)</span>
          </div>
          <i class="fa-solid fa-chevron-down card-chevron"></i>
        </div>
        <div class="card-body">
          <div class="field full">
            <label for="imagesSectionTitle">
              <span>Last Page Heading</span>
              <button type="button" class="label-action" id="btnClearImages">Clear Photos</button>
            </label>
            <input type="text" id="imagesSectionTitle" value="SHOP / BUSINESS PREMISES PHOTOGRAPHS" />
          </div>
          <label class="upload-dropzone" for="shopImagesInput">
            <i class="fa-solid fa-cloud-arrow-up"></i>
            <strong>Click to Upload Shop / Business Images</strong>
            <div style="font-size:11px; color:#475569; margin-top:2px;">Multiple JPG / PNG photos supported &mdash; shown on the last page</div>
          </label>
          <input type="file" id="shopImagesInput" accept="image/*" multiple style="display:none;" />
          <div class="uploaded-list" id="uploadedImagesList"></div>
        </div>
      </div>
    </aside>

    <!-- RIGHT: LIVE PREVIEW -->
    <section class="preview-panel" aria-label="Live Loan Agreement Preview">
      <div class="preview-toolbar">
        <div>
          <strong>Live Loan Agreement Preview</strong> &bull;
          <span id="previewMeta">300 installments (Daily) &bull; Flat Interest &bull; A4 Format</span>
        </div>
        <div>
          Use <strong>Print / Save PDF</strong> for Bilingual (Hindi+English) PDF or <strong>Download PDF</strong> for instant English PDF
        </div>
      </div>

      <div class="letter-wrapper">
        <div class="letter-document" id="letterPreview"></div>
      </div>
    </section>
  </main>

  <div class="toast" id="toast"></div>

  <script>
    const LOGO_DATA_URI = 'data:image/png;base64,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';
    const FIXED_GST_PERCENT = 18;
    const DRAFTS_KEY = 'waqt_loan_agreement_drafts_v1';

    const SAMPLE_DATA = {
      languageMode: 'bilingual',
      agreementDate: '-',
      executionPlace: 'Jaipur, Rajasthan',
      loanAppNo: '',
      applicantName: 'Anikesh Kumar',
      applicantAddress: 'Naya nagar Ward no-13 Supaul Bihar - 852131',
      registeredMobile: '',
      applicantPan: '',
      applicantAadhaar: '',
      coApplicantName: '',
      coApplicantAddress: '',
      coApplicantPan: '',
      coApplicantAadhaar: '',
      coBorrower2Name: '',
      coBorrower3Name: '',
      businessName: '',
      businessAddress: '',
      productName: 'Merchant Cash Advance',
      nbfcName: 'WAQT Finance Private Limited',
      loanAmount: 300000,
      interestRate: 36,
      tenureValue: 300,
      tenureUnit: 'DAYS',
      repaymentFreq: 'Daily',
      numInstallments: 300,
      firstInstallmentDate: '2026-08-10',
      disbursalDate: '-',
      disbursalMode: '-',
      bankAccountHolder: '',
      bankName: '',
      bankAccountNumber: '',
      bankIfsc: '',
      bankBranch: '',
      pfPercent: 5,
      processingFee: 15000,
      gstPercent: FIXED_GST_PERCENT,
      gstAmount: 2700,
      insuranceCharges: '-',
      stampPaperCharges: '-',
      otherUpfront: '-',
      otherThirdPartyCharges: '-',
      interestCalcMode: 'flat',
      totalInterestCharge: 88767.12,
      netDisbursedAmount: 282300,
      totalPayableAmount: 388767.12,
      kfsInstallmentAmount: 1295.89,
      aprValue: '-',
      coolingOff: '3 Days',
      penalDelayedCharge: '0.5% Per Day',
      otherPenalCharge: '3% on overdue amount (principal o/s + interest o/s)',
      foreclosureCharge: '4% + GST',
      switchingCharge: 'NA',
      otherContingentCharge: 'Rs. 125 Bounce Charge',
      transferSecuritisation: 'No',
      brandTitle: 'WAQT FINANCE PRIVATE LIMITED',
      companyName: 'WAQT Finance Private Limited',
      companyAddress: 'BSI Business Park, Sector 63, Noida, UP - 201301',
      registeredAddress: '15K-5 Jyoti Nagar Housing Board Colony, Sahakar Marg, Jaipur, Rajasthan - 302005',
      companyEmail: 'customercare@waqtfinance.com',
      supportPhone: '+91 92170 86610',
      jurisdictionState: 'Rajasthan',
      arbitrationCity: 'Jaipur, Rajasthan',
      grievanceOfficerName: 'Sanjay Kumar',
      grievanceOfficerPhone: '+91 95602 60240',
      grievanceOfficerEmail: 'customercare@waqtfinance.com',
      grievanceOfficerAddress: '15K-5 Jyoti Nagar Housing Board Colony, Sahakar Marg, Jaipur, Rajasthan 302005',
      witnessName: '',
      witnessAddress: '',
      vernacularEmployeeName: '',
      vernacularLanguage: '',
      vernacularEmployeeAddress: '',
      imagesSectionTitle: 'SHOP / BUSINESS PREMISES PHOTOGRAPHS',
      showLogoToggle: true,
      showWatermarkToggle: true
    };

    let uploadedImages = [];

    let manualKfsOverrides = {
      totalInterestCharge: false,
      netDisbursedAmount: false,
      totalPayableAmount: false,
      kfsInstallmentAmount: false
    };

    let autoSyncInstallments = true;

    const $ = (id) => document.getElementById(id);

    function esc(str) {
      return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
    }

    function round2(n) {
      return Math.round((Number(n) + Number.EPSILON) * 100) / 100;
    }

    function trimNum(n) {
      return Number(Number(n).toFixed(2)).toString();
    }

    function fmtMoney(n) {
      return Number(round2(n)).toLocaleString('en-IN', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
    }

    function parseMoneyField(val) {
      const cleaned = String(val ?? '').replace(/[^0-9.\-]/g, '');
      const num = parseFloat(cleaned);
      return Number.isFinite(num) ? num : 0;
    }

    function numberToIndianWords(num) {
      const nVal = Math.max(0, round2(Number(num) || 0));
      const whole = Math.floor(nVal);
      const paise = Math.round((nVal - whole) * 100);
      if (whole === 0 && paise === 0) return 'Zero';

      const ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten',
        'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
      const tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];

      function twoDigits(n) {
        if (n < 20) return ones[n];
        return tens[Math.floor(n / 10)] + (n % 10 ? ' ' + ones[n % 10] : '');
      }

      function threeDigits(n) {
        if (n < 100) return twoDigits(n);
        const h = Math.floor(n / 100);
        const rem = n % 100;
        return ones[h] + ' Hundred' + (rem ? ' ' + twoDigits(rem) : '');
      }

      let res = '';
      let rem = whole;
      const crore = Math.floor(rem / 10000000);
      rem %= 10000000;
      const lakh = Math.floor(rem / 100000);
      rem %= 100000;
      const thousand = Math.floor(rem / 1000);
      rem %= 1000;

      if (crore) res += threeDigits(crore) + ' Crore ';
      if (lakh) res += twoDigits(lakh) + ' Lakh ';
      if (thousand) res += twoDigits(thousand) + ' Thousand ';
      if (rem) res += threeDigits(rem);
      res = res.trim() || 'Zero';
      if (paise > 0) {
        res += ' and ' + twoDigits(paise) + ' Paise';
      }
      return res;
    }

    function formatDisplayDateDDMMYYYY(isoDate) {
      if (!isoDate || !/^\d{4}-\d{2}-\d{2}$/.test(isoDate)) return isoDate || '-';
      const [y, m, d] = isoDate.split('-');
      return `${d}/${m}/${y}`;
    }

    function addPeriod(isoDate, index, freq) {
      if (!isoDate || !/^\d{4}-\d{2}-\d{2}$/.test(isoDate)) {
        return `Installment ${index + 1}`;
      }
      const [y, m, d] = isoDate.split('-').map(Number);
      const dt = new Date(Date.UTC(y, m - 1, d));
      if (freq === 'Weekly') {
        dt.setUTCDate(dt.getUTCDate() + index * 7);
      } else if (freq === 'Monthly') {
        dt.setUTCMonth(dt.getUTCMonth() + index);
      } else {
        dt.setUTCDate(dt.getUTCDate() + index);
      }
      const yy = dt.getUTCFullYear();
      const mm = String(dt.getUTCMonth() + 1).padStart(2, '0');
      const dd = String(dt.getUTCDate()).padStart(2, '0');
      return `${yy}-${mm}-${dd}`;
    }

    function getPeriodsPerYear(freq) {
      if (freq === 'Weekly') return 52;
      if (freq === 'Monthly') return 12;
      return 365;
    }

    function getTotalDays(tenureVal, tenureUnit) {
      if (tenureUnit === 'WEEKS') return tenureVal * 7;
      if (tenureUnit === 'MONTHS') return tenureVal * 30;
      return tenureVal;
    }

    function solveEquivalentPeriodicRate(principal, emi, n) {
      if (principal <= 0 || emi <= 0 || n <= 1 || emi * n <= principal) return 0;
      let low = 0;
      let high = 5;
      for (let iter = 0; iter < 100; iter++) {
        const mid = (low + high) / 2;
        const pv = mid === 0 ? emi * n : emi * ((1 - Math.pow(1 + mid, -n)) / mid);
        if (pv > principal) low = mid;
        else high = mid;
      }
      return (low + high) / 2;
    }

    function buildAmortizationRows(params, P, r, emi2, n, targetInterestTotal) {
      const rows = [];
      let bal = P;
      let scheduleInterestSum = 0;

      for (let i = 1; i <= n; i++) {
        const dateStr = addPeriod(params.firstInstallmentDate, i - 1, params.repaymentFreq);
        let prin = 0;
        let intr = 0;
        if (i === n) {
          prin = round2(bal);
          intr = targetInterestTotal !== null
            ? round2(Math.max(0, targetInterestTotal - scheduleInterestSum))
            : round2(Math.max(0, emi2 - prin));
          bal = 0;
        } else {
          intr = round2(bal * r);
          prin = round2(emi2 - intr);
          if (prin > bal) prin = round2(bal);
          if (prin < 0) prin = 0;
          bal = round2(Math.max(0, bal - prin));
        }
        const rowInst = round2(prin + intr);
        scheduleInterestSum = round2(scheduleInterestSum + intr);
        rows.push({
          no: i,
          date: dateStr,
          outstanding: trimNum(bal),
          principal: trimNum(prin),
          interest: trimNum(intr),
          installment: trimNum(rowInst)
        });
      }

      return { rows, scheduleInterestSum };
    }

    function computeSchedule(params) {
      const P = Math.max(0, Number(params.loanAmount) || 0);
      const annualRate = Math.max(0, Number(params.interestRate) || 0);
      const n = Math.max(1, Math.min(2000, parseInt(params.numInstallments, 10) || 1));
      const periodsPerYear = getPeriodsPerYear(params.repaymentFreq);

      if (params.interestCalcMode !== 'schedule') {
        const totalDays = getTotalDays(params.tenureValue, params.tenureUnit);
        const totalInterestFlat =
          params.interestCalcMode === 'manual' && Number.isFinite(Number(params.totalInterestCharge))
            ? round2(Math.max(0, Number(params.totalInterestCharge)))
            : round2(P * (annualRate / 100) * (totalDays / 365));
        const totalPayableFlat = round2(P + totalInterestFlat);
        const exactEmi = P > 0 ? totalPayableFlat / n : 0;
        const emi2 = round2(exactEmi);
        const rEq = solveEquivalentPeriodicRate(P, exactEmi, n);
        const equivalentReducingRate = round2(rEq * periodsPerYear * 100);
        const built = buildAmortizationRows(params, P, rEq, emi2, n, totalInterestFlat);

        return {
          exactEmi,
          emi2,
          scheduleInterestSum: totalInterestFlat,
          equivalentReducingRate,
          rows: built.rows
        };
      }

      const r = (annualRate / 100) / periodsPerYear;
      let exactEmi = 0;
      if (P > 0) {
        if (r === 0) {
          exactEmi = P / n;
        } else {
          const factor = Math.pow(1 + r, n);
          exactEmi = (P * r * factor) / (factor - 1);
        }
      }
      const emi2 = round2(exactEmi);
      const built = buildAmortizationRows(params, P, r, emi2, n, null);

      return {
        exactEmi,
        emi2,
        scheduleInterestSum: built.scheduleInterestSum,
        equivalentReducingRate: round2(annualRate),
        rows: built.rows
      };
    }

    function calculateIrrApr(netDisbursed, emi, n, periodsPerYear) {
      if (netDisbursed <= 0 || emi <= 0 || n <= 0 || emi * n <= netDisbursed) return 0;
      let low = 0.000001;
      let high = 1.0;
      for (let iter = 0; iter < 80; iter++) {
        const mid = (low + high) / 2;
        let pv = 0;
        for (let i = 1; i <= n; i++) {
          pv += emi / Math.pow(1 + mid, i);
        }
        if (pv > netDisbursed) low = mid;
        else high = mid;
      }
      return round2(((low + high) / 2) * periodsPerYear * 100);
    }

    function readFormData() {
      const pfAmt = parseFloat($('processingFee').value) || 0;
      const fixedGstAmt = round2((pfAmt * FIXED_GST_PERCENT) / 100);
      return {
        languageMode: $('languageMode').value || 'bilingual',
        agreementDate: $('agreementDate').value.trim() || '-',
        executionPlace: $('executionPlace').value.trim() || 'Jaipur, Rajasthan',
        loanAppNo: $('loanAppNo').value.trim(),
        applicantName: $('applicantName').value.trim(),
        applicantAddress: $('applicantAddress').value.trim() || '-',
        registeredMobile: $('registeredMobile').value.trim(),
        applicantPan: $('applicantPan').value.trim().toUpperCase(),
        applicantAadhaar: $('applicantAadhaar').value.trim(),
        coApplicantName: $('coApplicantName').value.trim(),
        coApplicantAddress: $('coApplicantAddress').value.trim(),
        coApplicantPan: $('coApplicantPan').value.trim().toUpperCase(),
        coApplicantAadhaar: $('coApplicantAadhaar').value.trim(),
        coBorrower2Name: $('coBorrower2Name').value.trim(),
        coBorrower3Name: $('coBorrower3Name').value.trim(),
        businessName: $('businessName').value.trim(),
        businessAddress: $('businessAddress').value.trim(),
        productName: $('productName').value.trim(),
        nbfcName: $('nbfcName').value.trim(),
        loanAmount: parseFloat($('loanAmount').value) || 0,
        interestRate: parseFloat($('interestRate').value) || 0,
        tenureValue: parseInt($('tenureValue').value, 10) || 1,
        tenureUnit: $('tenureUnit').value,
        repaymentFreq: $('repaymentFreq').value,
        numInstallments: parseInt($('numInstallments').value, 10) || 1,
        firstInstallmentDate: $('firstInstallmentDate').value,
        disbursalDate: $('disbursalDate').value.trim() || '-',
        disbursalMode: $('disbursalMode').value.trim() || '-',
        bankAccountHolder: $('bankAccountHolder').value.trim(),
        bankName: $('bankName').value.trim(),
        bankAccountNumber: $('bankAccountNumber').value.trim(),
        bankIfsc: $('bankIfsc').value.trim().toUpperCase(),
        bankBranch: $('bankBranch').value.trim(),
        pfPercent: parseFloat($('pfPercent').value) || 0,
        processingFee: pfAmt,
        gstPercent: FIXED_GST_PERCENT,
        gstAmount: fixedGstAmt,
        insuranceCharges: $('insuranceCharges').value.trim() || '-',
        stampPaperCharges: $('stampPaperCharges').value.trim() || '-',
        otherUpfront: $('otherUpfront').value.trim() || '-',
        otherThirdPartyCharges: $('otherThirdPartyCharges').value.trim() || '-',
        interestCalcMode: $('interestCalcMode').value,
        totalInterestCharge: parseFloat($('totalInterestCharge').value) || 0,
        netDisbursedAmount: parseFloat($('netDisbursedAmount').value) || 0,
        totalPayableAmount: parseFloat($('totalPayableAmount').value) || 0,
        kfsInstallmentAmount: parseFloat($('kfsInstallmentAmount').value) || 0,
        aprValue: $('aprValue').value.trim() || '-',
        coolingOff: $('coolingOff').value.trim() || '-',
        penalDelayedCharge: $('penalDelayedCharge').value.trim() || '-',
        otherPenalCharge: $('otherPenalCharge').value.trim() || '-',
        foreclosureCharge: $('foreclosureCharge').value.trim() || '-',
        switchingCharge: $('switchingCharge').value.trim() || '-',
        otherContingentCharge: $('otherContingentCharge').value.trim() || '-',
        transferSecuritisation: $('transferSecuritisation').value || 'No',
        brandTitle: $('brandTitle').value.trim() || 'WAQT FINANCE PRIVATE LIMITED',
        companyName: $('companyName').value.trim(),
        companyAddress: $('companyAddress').value.trim(),
        registeredAddress: $('registeredAddress').value.trim(),
        companyEmail: $('companyEmail').value.trim(),
        supportPhone: $('supportPhone').value.trim(),
        jurisdictionState: $('jurisdictionState').value.trim() || 'Rajasthan',
        arbitrationCity: $('arbitrationCity').value.trim() || 'Jaipur, Rajasthan',
        grievanceOfficerName: $('grievanceOfficerName').value.trim(),
        grievanceOfficerPhone: $('grievanceOfficerPhone').value.trim(),
        grievanceOfficerEmail: $('grievanceOfficerEmail').value.trim(),
        grievanceOfficerAddress: $('grievanceOfficerAddress').value.trim(),
        witnessName: $('witnessName').value.trim(),
        witnessAddress: $('witnessAddress').value.trim(),
        vernacularEmployeeName: $('vernacularEmployeeName').value.trim(),
        vernacularLanguage: $('vernacularLanguage').value.trim(),
        vernacularEmployeeAddress: $('vernacularEmployeeAddress').value.trim(),
        imagesSectionTitle: $('imagesSectionTitle').value.trim() || 'SHOP / BUSINESS PREMISES PHOTOGRAPHS',
        showLogoToggle: $('showLogoToggle').checked,
        showWatermarkToggle: $('showWatermarkToggle').checked
      };
    }

    function syncDerivedFields(sourceId) {
      const loanAmount = parseFloat($('loanAmount').value) || 0;
      const tenureVal = parseInt($('tenureValue').value, 10) || 1;
      $('gstPercent').value = FIXED_GST_PERCENT;

      if (autoSyncInstallments && (sourceId === 'tenureValue' || sourceId === 'tenureUnit' || sourceId === 'repaymentFreq')) {
        if (sourceId === 'tenureValue') {
          $('numInstallments').value = tenureVal;
        }
      }

      if (sourceId === 'loanAmount' || sourceId === 'pfPercent') {
        const pfPct = parseFloat($('pfPercent').value) || 0;
        const pfAmt = round2((loanAmount * pfPct) / 100);
        $('processingFee').value = trimNum(pfAmt);
        $('gstAmount').value = trimNum(round2((pfAmt * FIXED_GST_PERCENT) / 100));
      } else if (sourceId === 'processingFee') {
        const pfAmt = parseFloat($('processingFee').value) || 0;
        if (loanAmount > 0) {
          $('pfPercent').value = trimNum(round2((pfAmt / loanAmount) * 100));
        }
        $('gstAmount').value = trimNum(round2((pfAmt * FIXED_GST_PERCENT) / 100));
      } else {
        const pfAmt = parseFloat($('processingFee').value) || 0;
        $('gstAmount').value = trimNum(round2((pfAmt * FIXED_GST_PERCENT) / 100));
      }

      const data = readFormData();
      const schedule = computeSchedule(data);

      if (['loanAmount', 'interestRate', 'tenureValue', 'tenureUnit', 'repaymentFreq', 'numInstallments', 'interestCalcMode'].includes(sourceId)) {
        if ($('interestCalcMode').value !== 'manual') {
          manualKfsOverrides.totalInterestCharge = false;
        }
        manualKfsOverrides.netDisbursedAmount = false;
        manualKfsOverrides.totalPayableAmount = false;
        manualKfsOverrides.kfsInstallmentAmount = false;
      }

      const mode = $('interestCalcMode').value;
      if (mode !== 'manual' && !manualKfsOverrides.totalInterestCharge) {
        let calcInt = 0;
        if (mode === 'flat') {
          const totalDays = getTotalDays(data.tenureValue, data.tenureUnit);
          calcInt = round2(data.loanAmount * (data.interestRate / 100) * (totalDays / 365));
        } else {
          calcInt = schedule.scheduleInterestSum;
        }
        $('totalInterestCharge').value = trimNum(calcInt);
      }

      const currentInterest = parseFloat($('totalInterestCharge').value) || 0;
      const pf = parseFloat($('processingFee').value) || 0;
      const gst = parseFloat($('gstAmount').value) || 0;
      const ins = parseMoneyField($('insuranceCharges').value);
      const stamp = parseMoneyField($('stampPaperCharges').value);
      const otherUpfront = parseMoneyField($('otherUpfront').value);
      const thirdParty = parseMoneyField($('otherThirdPartyCharges').value);

      if (!manualKfsOverrides.netDisbursedAmount) {
        const net = round2(data.loanAmount - pf - gst - ins - stamp - otherUpfront - thirdParty);
        $('netDisbursedAmount').value = trimNum(net);
      }

      if (!manualKfsOverrides.totalPayableAmount) {
        const totalPaid = round2(data.loanAmount + currentInterest + otherUpfront);
        $('totalPayableAmount').value = trimNum(totalPaid);
      }

      if (!manualKfsOverrides.kfsInstallmentAmount) {
        const updatedData = readFormData();
        const updatedSchedule = mode === 'manual' ? computeSchedule(updatedData) : schedule;
        $('kfsInstallmentAmount').value = trimNum(updatedSchedule.emi2);
      }
    }

    function buildKycSummary(pan, aadhaar) {
      const parts = [];
      if (pan) parts.push(`PAN: ${pan}`);
      if (aadhaar) parts.push(`Aadhaar: ${aadhaar}`);
      return parts.join(' | ');
    }

    function buildCoBorrowerSummary(d) {
      const names = [];
      if (d.coApplicantName) names.push(d.coApplicantName);
      if (d.coBorrower2Name) names.push(d.coBorrower2Name);
      if (d.coBorrower3Name) names.push(d.coBorrower3Name);
      const kyc = buildKycSummary(d.coApplicantPan, d.coApplicantAadhaar);
      if (!names.length && !kyc) return '-';
      return names.join(', ') + (kyc ? ` (${kyc})` : '');
    }

    function buildBankRows(d) {
      const rows = [];
      if (d.bankAccountHolder) rows.push(['Account Holder Name', d.bankAccountHolder]);
      if (d.bankName) rows.push(['Bank Name', d.bankName]);
      if (d.bankAccountNumber) rows.push(['Account Number', d.bankAccountNumber]);
      if (d.bankIfsc) rows.push(['IFSC Code', d.bankIfsc]);
      if (d.bankBranch) rows.push(['Branch Name', d.bankBranch]);
      return rows;
    }

    function buildAgreementContent(d, sched) {
      const lender = d.companyName || 'WAQT Finance Private Limited';
      const lenderShort = 'WFPL';
      const borrower = d.applicantName || '______________________';
      const borrowerAddr = d.applicantAddress || '-';
      const appKyc = buildKycSummary(d.applicantPan, d.applicantAadhaar);
      const coBorrowerDisplay = buildCoBorrowerSummary(d);
      const loanAmtWords = numberToIndianWords(d.loanAmount);
      const netAmtWords = numberToIndianWords(d.netDisbursedAmount);
      const totalPfWithGst = round2(d.processingFee + d.gstAmount);
      const totalFeesToRE = round2(
        totalPfWithGst +
        parseMoneyField(d.insuranceCharges) +
        parseMoneyField(d.stampPaperCharges) +
        parseMoneyField(d.otherUpfront)
      );
      const calcModeLabel = d.interestCalcMode !== 'schedule' ? 'Fixed / Flat' : 'Fixed / Reducing';

      const agreementBlocks = [
        { type: 'title', en: 'LOAN AGREEMENT' },
        {
          type: 'p',
          en: `This Loan Agreement (hereinafter referred to as "Agreement") executed at ${d.executionPlace} on ${d.agreementDate} as mentioned in the Schedule (as more particularly defined hereinafter):`
        },
        {
          type: 'p',
          en: `${lender}, a company incorporated under the Companies Act, 2013 and having its registered office at ${d.registeredAddress} and corporate office at ${d.companyAddress} (hereinafter referred to as the "Lender" or "${lenderShort}", which expression shall unless repugnant to the context or meaning thereof mean and include its successors and permitted assigns) of the One Part;`
        },
        { type: 'centerBold', en: 'And' },
        {
          type: 'p',
          en: `The Borrower described as stated in the Schedule hereinafter referred to as the "Borrower" (which term shall, unless it be repugnant to the context or meaning thereof, be deemed to mean and include in case of (a) an individual, his/her/their heirs, legal representatives, executors, administrators and permitted assigns, (b) a proprietorship firm, the proprietor(s) (both in his/her personal capacity and as proprietor(s) of the concern) and his/her/their heirs, legal representatives, executors, administrators, permitted assigns and successors of the concern, (c) a company, its successors and permitted assigns, (d) a limited liability partnership, its successors and permitted assigns, and (e) a partnership firm, each of the partners and survivor(s) of them and the partners from time to time (both in their personal capacity and as partners of the firm) and their respective heirs, legal representatives, executors, administrators, permitted assigns and successors of the firm, (f) an HUF, its Karta/manager, coparceners, members, successors and permitted assigns, (g) a trust, trustees, successors and permitted assigns) of the SECOND PART; AND`
        },
        {
          type: 'p',
          en: `The Borrower and the Lender are hereinafter individually referred to as a 'Party' and collectively as the 'Parties.'`
        },
        { type: 'section', en: 'WHEREAS:' },
        {
          type: 'clause',
          num: '1.',
          en: 'Lender is inter-alia engaged in the business of providing loans/credit facilities to various customers.',
          hi: 'ऋणदाता अन्य बातों के साथ-साथ विभिन्न ग्राहकों को ऋण/क्रेडिट सुविधाएँ प्रदान करने के व्यवसाय में संलग्न है।'
        },
        {
          type: 'clause',
          num: '2.',
          en: 'The Borrower has approached the Lender through the Lending Service Provider\'s platform to request the credit facility, the Lender has agreed to provide the facility to the Borrower based on its lending policy and credit parameters for eligibility, and pursuant to the sanction letter ("Sanction Letter") issued to the Borrower, Lender has agreed to provide a credit facility to the Borrower.',
          hi: 'उधारकर्ता ने सेवा प्रदाता के प्लेटफॉर्म के माध्यम से ऋणदाता से ऋण सुविधा का अनुरोध किया है, ऋणदाता ने अपनी उधारी नीति और पात्रता के लिए क्रेडिट मानदंडों के आधार पर उधारकर्ता को सुविधा प्रदान करने के लिए सहमति दी है, और उधारकर्ता को जारी किए गए स्वीकृति पत्र ("स्वीकृति पत्र") के अनुसार ऋणदाता ने उधारकर्ता को ऋण सुविधा प्रदान करने पर सहमति दी है।'
        },
        {
          type: 'clause',
          num: '3.',
          en: 'Relying on the representation made by the borrower, Lender has agreed to provide the loan sought to the borrower, upon the terms and conditions stipulated hereinafter.',
          hi: 'उधारकर्ता द्वारा किए गए अभ्यावेदन पर भरोसा करते हुए, ऋणदाता ने यहाँ निर्धारित शर्तों और नियमों के अनुसार उधारकर्ता को माँगा गया ऋण प्रदान करने के लिए सहमति दी है।'
        },
        {
          type: 'clause',
          num: '4.',
          en: 'Lender has agreed to directly disburse the Loan/ Advance, according to the request made by the Borrower, to the bank account of the Borrower.',
          hi: 'उधारकर्ता द्वारा किए गए अनुरोध के अनुसार, ऋणदाता ने सीधे उधारकर्ता के बैंक खाते में ऋण/अग्रिम वितरित करने पर सहमति व्यक्त की है।'
        },
        { type: 'section', en: 'IT IS HEREBY AGREED BY AND BETWEEN THE PARTIES AS FOLLOWS:' },
        { type: 'section', en: '1. DEFINITIONS' },
        { type: 'p', en: 'In this Agreement, unless the context otherwise requires, the following words and expressions shall bear the meanings ascribed to them below:' },
        ...[
          [
            '"Account" means the account held by the borrower(s) with a scheduled commercial bank where the borrower(s) carries out his/her monetary transactions including issuing postdated cheque(s) and/or ECS(s) and/or standing instructions (SI), as more particularly defined hereinunder.',
            '"खाता" का अर्थ है उधारकर्ता द्वारा एक अनुसूचित वाणिज्यिक बैंक में रखा गया खाता जहाँ उधारकर्ता अपने मौद्रिक लेन-देन करता है, जिसमें पोस्ट-डेटेड चेक जारी करना और/या ईसीएस और/या स्थायी निर्देश (एसआई) शामिल हैं।'
          ],
          [
            '"Agreement" shall mean this agreement and any amendment/s, addition/s made thereto from time to time by the Parties hereto and shall include any writing related thereto.',
            '"समझौता" का अर्थ इस अनुबंध और इसमें समय-समय पर पक्षों द्वारा किए गए किसी भी संशोधन/परिवर्धन से होगा और इसमें इससे संबंधित कोई भी लिखित दस्तावेज़ शामिल होगा।'
          ],
          [
            '"Applicable Law" shall mean any law, by-law, statute, constitution, regulation, notification, circular, ordinance, requirement, treaty, court order, decree, judgement, direction, guideline, announcement, policy or other binding action or requirement of an Authority.',
            '"लागू कानून" का अर्थ किसी भी कानून, उप-कानून, अधिनियम, संविधान, विनियम, अधिसूचना, परिपत्र, अध्यादेश, आवश्यकता, संधि, न्यायालय के आदेश, डिक्री, निर्णय, निर्देश, दिशानिर्देश, नीति या किसी प्राधिकरण की अन्य बाध्यकारी कार्रवाई से है।'
          ],
          [
            '"Application Form"/ "Loan Application" shall mean as the context may permit or require, the credit facility application form submitted by the borrower(s) to the lender for applying for and availing of the loan, together with the preliminary credit facility application form and other information, particulars, clarifications and declarations furnished from time to time in connection with the loan.',
            '"आवेदन पत्र" / "ऋण आवेदन" का अर्थ उधारकर्ता द्वारा ऋण प्राप्त करने के लिए ऋणदाता को प्रस्तुत किए गए क्रेडिट सुविधा आवेदन पत्र तथा संबंधित अन्य जानकारी, विवरण, स्पष्टीकरण और घोषणाओं से होगा।'
          ],
          [
            '"Borrower/Applicant" means the person named as such in the schedule attached hereto and includes Co-Borrower/ Co-Borrowers/Co-Applicant(s).',
            '"उधारकर्ता / आवेदक" का अर्थ संलग्न अनुसूची में नामित व्यक्ति से है और इसमें सह-उधारकर्ता / सह-आवेदक शामिल हैं।'
          ],
          [
            '"Borrower\'s Dues" means and includes the outstanding principal amount of the loan, interest on the loan, all other interest, fees, costs, charges, expenses, stamp duty (including registration and filing charges and taxes of any description whatsoever) and all other sums whatsoever payable by the borrowers to the lender in accordance with the loan terms and transaction documents.',
            '"उधारकर्ता की देनदारियाँ" का अर्थ ऋण की बकाया मूल राशि, ब्याज, सभी अन्य शुल्क, लागत, प्रभार, व्यय, स्टाम्प ड्यूटी, कर और ऋण की शर्तों के तहत उधारकर्ता द्वारा ऋणदाता को देय सभी अन्य राशियाँ हैं।'
          ],
          [
            '"Penal charges" shall mean charges levied by the lender from the due date till payment on happening of any default as set out in the Loan Agreement.',
            '"दंडात्मक शुल्क" का तात्पर्य उन शुल्कों से है जो ऋणदाता द्वारा देय तिथि से लेकर भुगतान तक किसी भी चूक (डिफ़ॉल्ट) की स्थिति में ऋण अनुबंध में उल्लिखित शर्तों के अनुसार लगाए जाएँगे।'
          ],
          [
            '"Due Date" shall mean the date(s) on which any amount in respect of the borrower\'s Dues including the principal amounts of the loan, interest and/or any other monies, fall due as specified in the Repayment Schedule and Key Fact Statement.',
            '"देय तिथि" का अर्थ वह तिथि(याँ) हैं जिन पर ऋण की मूल राशि, ब्याज और/या अन्य देय धनराशि पुनर्भुगतान अनुसूची और प्रमुख तथ्य विवरण (KFS) के अनुसार देय होती है।'
          ],
          [
            '"Electronic Clearing System" hereinafter referred to as "ECS", shall be deemed to include transfer of funds electronically, either through a message for transfer of funds sent electronically or through electronic file/cheque or any debit clearing service notified by Reserve Bank of India, participation in which has been consented to in writing by the borrower for facilitating payment of EMIs.',
            '"इलेक्ट्रॉनिक क्लियरिंग सिस्टम" (ECS) में ईएमआई के भुगतान हेतु भारतीय रिज़र्व बैंक द्वारा अधिसूचित किसी भी इलेक्ट्रॉनिक फंड ट्रांसफर, e-NACH या डेबिट क्लियरिंग सेवा के माध्यम से धन का हस्तांतरण शामिल माना जाएगा।'
          ],
          [
            '"Guarantee" shall mean the irrevocable and unconditional guarantee in favor of the lender issued or to be issued by the Guarantor in form and manner satisfactory to the lender to secure the obligations of the borrower under this agreement.',
            '"गारंटी" का अर्थ उधारकर्ता के दायित्वों को सुरक्षित करने के लिए गारंटर द्वारा ऋणदाता के पक्ष में जारी की गई अपरिवर्तनीय और बिना शर्त गारंटी से होगा।'
          ],
          [
            `"Lending Service Provider (LSP)" shall mean ${lender}.`,
            `"उधारी सेवा प्रदाता (LSP)" का अर्थ ${lender} होगा।`
          ],
          [
            `"Lending Service Provider's platform" shall mean ${lender}'s platform/digital channel through which the borrower has requested credit facility from the Lender.`,
            `"उधारी सेवा प्रदाता का प्लेटफॉर्म" का अर्थ ${lender} का प्लेटफॉर्म/डिजिटल माध्यम है, जिसके द्वारा उधारकर्ता ने ऋण सुविधा का अनुरोध किया है।`
          ],
          [
            '"Loan" shall mean all/any amounts disbursed by the lender to the borrower for the purpose as defined hereinafter with or without security and includes principal amount, interest, additional interest, penal charges, and any other amount due and payable by the borrower/s to the lender as per the terms and conditions of this agreement.',
            '"ऋण" का अर्थ ऋणदाता द्वारा उधारकर्ता को वितरित की गई किसी भी राशि से है जिसमें मूलधन, ब्याज, अतिरिक्त ब्याज, दंडात्मक शुल्क और इस समझौते के तहत देय अन्य सभी राशियाँ शामिल हैं।'
          ],
          [
            '"Outstanding Amounts" mean the amount of Loan/Advance, interest and all other amounts, charges and costs payable in connection with the Loan/Advance.',
            '"बकाया राशि" का अर्थ ऋण/अग्रिम, ब्याज और इससे संबंधित सभी अन्य शुल्क और लागत जो चुकाने योग्य हैं, से है।'
          ],
          [
            '"Person" shall include Individual, partnership firm, company, association of persons, proprietary concern.',
            '"व्यक्ति" में व्यक्ति, साझेदारी फर्म, कंपनी, व्यक्तियों का संघ और स्वामित्व संबंधी उद्यम शामिल होंगे।'
          ],
          [
            '"Post Dated Cheque (PDC)" shall mean the cheque issued and signed by the borrower, or his representative or co-borrower bearing a date subsequent to the date of disbursal of the loan, in favor of the lender for repayment of the loan along with the accrued interest and charges.',
            '"पोस्ट-डेटेड चेक (PDC)" का अर्थ ऋण वितरण के बाद की तिथि का वह चेक है जो उधारकर्ता या सह-उधारकर्ता द्वारा ऋण के ब्याज व शुल्कों सहित पुनर्भुगतान के लिए ऋणदाता के पक्ष में जारी किया गया है।'
          ],
          [
            '"Prepayment" shall mean premature repayment of the loan or part thereof, before the due date/dates, which the borrower shall be entitled to make in accordance with the terms and conditions laid down by the lender.',
            '"पूर्वभुगतान" का अर्थ देय तिथि से पहले ऋण या उसके किसी भाग का समय-पूर्व भुगतान है, जिसे उधारकर्ता ऋणदाता की शर्तों के अनुसार कर सकता है।'
          ],
          [
            '"Repayment" shall mean the repayment of the principal amount of the loan, interest thereon, commitment and other charges, premium, fees or other dues payable under this agreement to the lender.',
            '"पुनर्भुगतान" का अर्थ ऋण की मूल राशि, उस पर ब्याज, शुल्क, प्रीमियम और इस समझौते के तहत ऋणदाता को देय अन्य राशियों की अदायगी है।'
          ],
          [
            '"Sanction Letter" shall mean the letter issued by the lender sanctioning the loan with the relevant particulars as mentioned in the letter, and to be read along with this agreement and shall be treated as part and parcel of this agreement.',
            '"स्वीकृति पत्र" का अर्थ ऋणदाता द्वारा ऋण स्वीकृत करने हेतु जारी किए गए पत्र से है, जिसे इस समझौते के साथ पढ़ा जाएगा और इस समझौते का अभिन्न अंग माना जाएगा।'
          ],
          [
            '"Schedule/ Schedules" shall mean and include the schedule/ Schedules attached hereto and forming an integral part of the Loan Agreement.',
            '"अनुसूची" का अर्थ इसके साथ संलग्न अनुसूची से है जो इस ऋण समझौते का अभिन्न अंग है।'
          ],
          [
            '"Security" shall mean any security interest as may be created or agreed to be created by the borrower in favor of the lender whether by way of hypothecation, mortgage, lien, charge or assignment with intention to secure the obligations of the borrower under the Agreement.',
            '"सुरक्षा / प्रतिभूति" का अर्थ उधारकर्ता द्वारा ऋणदाता के पक्ष में बनाए गए किसी भी बंधक, ग्रहणाधिकार, प्रभार या असाइनमेंट से है।'
          ],
          [
            '"Transaction Documents" shall mean and include all writings and other documents executed or entered into by the borrowers or any other person in relation to the loan and each such transaction document as amended from time to time.',
            '"लेन-देन के दस्तावेज़" में ऋण के संबंध में उधारकर्ता द्वारा निष्पादित सभी लेखन और अन्य दस्तावेज़ शामिल होंगे।'
          ]
        ].map(([en, hi]) => ({ type: 'def', en, hi })),
        {
          type: 'p',
          en: 'If not defined in this Agreement, the capitalised terms used in this Agreement shall have the same meaning as ascribed to such terms in the Sanction Letter or in any other additional documents executed inter-se between the Parties.',
          hi: 'यदि इस समझौते में परिभाषित नहीं किया गया है, तो इस समझौते में उपयोग किए गए शब्दों का वही अर्थ होगा जो स्वीकृति पत्र या पक्षों के बीच निष्पादित अन्य दस्तावेज़ों में दिया गया है।'
        },

        { type: 'section', en: '2. INTERPRETATION', hi: '2. व्याख्या' },
        { type: 'p', en: 'In this Agreement, unless the context otherwise requires:' },
        {
          type: 'clause', num: '2.1.',
          en: 'Any expression not defined in this agreement but defined in the General Clauses Act, 1897 shall have the meaning thereof.',
          hi: 'इस समझौते में परिभाषित नहीं की गई कोई भी अभिव्यक्ति, जो सामान्य धारा अधिनियम, 1897 में परिभाषित है, का वही अर्थ होगा।'
        },
        {
          type: 'clause', num: '2.2.',
          en: 'Reference to the masculine gender includes feminine gender and reference to singular includes plural and vice versa.',
          hi: 'पुल्लिंग के संदर्भ में स्त्रीलिंग और एकवचन के संदर्भ में बहुवचन शामिल माना जाएगा तथा इसका विपरीत भी लागू होगा।'
        },
        {
          type: 'clause', num: '2.3.',
          en: 'The pronouns "he", "she", "it" and their cognate variations are used as interchangeable and should be interpreted in accordance with context.',
          hi: 'सर्वनाम "वह", "यह" और उनके संबंधित रूप संदर्भ के अनुसार परस्पर परिवर्तनीय माने जाएंगे।'
        },
        {
          type: 'clause', num: '2.4.',
          en: 'References to the word "include" or "including" shall be construed without limitation.',
          hi: '"शामिल" या "सम्मिलित" शब्द का अर्थ बिना किसी सीमा के समझा जाएगा।'
        },
        {
          type: 'clause', num: '2.5.',
          en: 'Reference to any party to this Agreement or any other agreement or deed or other instrument shall include in case of individual his/her heirs, executors, administrator and permitted assign, in case of company its successors or permitted assigns and in case of partnership firm the partner(s) from time to time of the firm, the survivor(s) of them and the heirs, executors, administrators, legal representative and successor of the partners.',
          hi: 'इस समझौते के किसी भी पक्ष के संदर्भ में व्यक्ति के मामले में उसके उत्तराधिकारी/निष्पादक, कंपनी के मामले में उसके उत्तराधिकारी/अनुमत समनुदेशिती और साझेदारी फर्म के मामले में उसके साझेदार व उनके उत्तराधिकारी शामिल होंगे।'
        },
        {
          type: 'clause', num: '2.6.',
          en: 'Headings to clauses are for convenience only and shall not form part of the operative provisions of the Loan Agreement and shall not be taken into consideration in its interpretation or construction.',
          hi: 'धाराओं के शीर्षक केवल सुविधा के लिए हैं और इन्हें इस अनुबंध के प्रावधानों की व्याख्या का आधार नहीं माना जाएगा।'
        },
        {
          type: 'clause', num: '2.7.',
          en: 'In all cases where consent is required to be given by any Party, it shall be construed to mean consent in writing.',
          hi: 'जहाँ भी किसी पक्ष की सहमति आवश्यक हो, उसका अर्थ लिखित सहमति से समझा जाएगा।'
        },
        {
          type: 'clause', num: '2.8.',
          en: 'All references to "debit and credit card" shall include all transactions undertaken by the Borrower through the EDC terminal and all such other modes of payment between the customer and the Borrower as may be agreed to be brought within the purview of the Loan Agreement between the Lender and the Borrower.',
          hi: '"डेबिट और क्रेडिट कार्ड" के सभी संदर्भों में उधारकर्ता द्वारा EDC टर्मिनल एवं अन्य स्वीकृत भुगतान माध्यमों से किए गए लेन-देन शामिल होंगे।'
        },

        { type: 'section', en: '3. TAXES ON THE FACILITY AND/ OR THE INTEREST', hi: '3. सुविधा और/या ब्याज पर कर' },
        {
          type: 'clause', num: '3.1.',
          en: 'Unless specifically provided for otherwise in the Loan Agreement, the Borrower shall pay and bear the costs for all such present and future Taxes including interest tax, stamp duty, and all other charges on the transaction envisaged under the Loan Agreement, during the Tenure of the Facility.',
          hi: 'जब तक कि इस समझौते में अन्यथा न कहा गया हो, उधारकर्ता सुविधा की अवधि के दौरान सभी वर्तमान और भविष्य के करों (ब्याज कर, स्टाम्प ड्यूटी और अन्य शुल्क सहित) का भुगतान स्वयं करेगा।'
        },
        {
          type: 'clause', num: '3.2.',
          en: 'All payments to be made by the Borrower and/or the Guarantor (if any) to the Lender under the Transaction Documents shall be made free and clear of and without any Tax Deduction. The responsibility for payment of Tax Deduction shall be solely that of the Borrower in accordance with Clauses 3.4 and 3.5 of the agreement.',
          hi: 'उधारकर्ता और/या गारंटर द्वारा ऋणदाता को किए जाने वाले सभी भुगतान बिना किसी कर कटौती के किए जाएंगे। कर कटौती के भुगतान की जिम्मेदारी पूरी तरह से उधारकर्ता की होगी।'
        },
        {
          type: 'clause', num: '3.3.',
          en: 'The Lender shall not be held responsible or liable in any manner whatsoever for the payment of Taxes of the Borrower. The Borrower also agrees to reimburse the Lender for any and all costs and charges as may be incurred by the Lender from time to time for paying the taxes on behalf of the Borrower, if any.',
          hi: 'उधारकर्ता के करों के भुगतान के लिए ऋणदाता किसी भी प्रकार से जिम्मेदार नहीं होगा। यदि ऋणदाता उधारकर्ता की ओर से कोई कर चुकाता है, तो उधारकर्ता उसकी प्रतिपूर्ति करेगा।'
        },
        {
          type: 'clause', num: '3.4.',
          en: 'The Lender will provide the Borrower with a statement depicting the interest and other charges for the month on request. The amounts stated in the statement shall be final and shall not be objected to by the Borrower. The Borrower shall deposit any applicable Tax Deduction to the concerned authority and furnish proof of filing and original TDS certificate (verified via Form 26AS) to the Lender.',
          hi: 'अनुरोध पर ऋणदाता माह के ब्याज और शुल्कों का विवरण प्रदान करेगा। यदि कोई टीडीएस लागू हो तो उधारकर्ता समय पर जमा कर उसका प्रमाण पत्र (फॉर्म 26AS सहित) ऋणदाता को देगा।'
        },
        {
          type: 'clause', num: '3.5.',
          en: 'Upon receipt of the credit and the documents as stated in Clause 3.4 above, the Lender will reimburse/credit the Tax Deduction amounts to the Borrower for each quarter upon being satisfied that the Tax Deduction has been made appropriately.',
          hi: 'धारा 3.4 में उल्लिखित दस्तावेजों और क्रेडिट की प्राप्ति पर संतुष्ट होने पर, ऋणदाता प्रत्येक तिमाही में टीडीएस राशि की प्रतिपूर्ति/क्रेडिट उधारकर्ता को करेगा।'
        },

        { type: 'section', en: '4. REPRESENTATIONS & WARRANTIES', hi: '4. अभ्यावेदन और वारंटियाँ' },
        { type: 'clause', num: '4.1.', en: 'Each Party represents and warrants that:', hi: 'प्रत्येक पक्ष यह घोषित करता है और आश्वासन देता है कि:' },
        {
          type: 'sublist',
          items: [
            { en: 'a) it has full power and authority to execute, deliver and perform its obligations under this Agreement.', hi: 'इस अनुबंध के तहत अपने दायित्वों को निष्पादित और पूरा करने का उसके पास पूर्ण अधिकार है।' },
            { en: 'b) this Agreement constitutes its legal, valid and binding obligation, enforceable in accordance with its terms; and', hi: 'यह अनुबंध उसका वैध और बाध्यकारी दायित्व है जिसे इसकी शर्तों के अनुसार लागू किया जा सकता है; और' },
            { en: 'c) the execution, delivery and performance of its obligations under this Agreement does not and will not contravene any laws, court order, regulation, agreement, licence or authorisation binding upon it or any of its assets.', hi: 'इस समझौते के तहत दायित्वों का पालन किसी भी कानून, न्यायालय के आदेश, नियम, लाइसेंस या किसी अन्य अनुबंध का उल्लंघन नहीं करता है।' }
          ]
        },
        { type: 'clause', num: '4.2.', en: 'The Borrower further represents that:', hi: 'उधारकर्ता आगे यह अभ्यावेदन करता है कि:' },
        {
          type: 'sublist',
          items: [
            { en: 'a) it shall do all such things as may be necessary to maintain the legal validity of this Agreement;', hi: 'वह इस समझौते की कानूनी वैधता बनाए रखने के लिए सभी आवश्यक कार्य करेगा;' },
            { en: 'b) it shall not, without the prior written approval of the Lender, enter into any arrangement with any person, which may affect the rights of the Lender under this Agreement;', hi: 'वह ऋणदाता की पूर्व लिखित स्वीकृति के बिना किसी व्यक्ति के साथ ऐसी कोई व्यवस्था नहीं करेगा जिससे ऋणदाता के अधिकार प्रभावित हों;' },
            { en: 'c) there is no civil, criminal or administrative action, suit, demand, claim, hearing, proceeding or investigation pending or threatened against the Borrower which affects the rights of the Lender under this Agreement;', hi: 'उधारकर्ता के विरुद्ध कोई भी दीवानी, आपराधिक या प्रशासनिक कार्यवाही लंबित नहीं है जो ऋणदाता के अधिकारों को प्रभावित करे;' },
            { en: 'd) the execution of this Agreement and the drawing of the Loan/Advance and giving of any security hereunder do not violate any existing document or agreement;', hi: 'इस समझौते का निष्पादन और ऋण की निकासी किसी भी मौजूदा दस्तावेज़ या अनुबंध का उल्लंघन नहीं करती है;' },
            { en: 'e) there are no events of default or material adverse changes which would affect the Loan/Advance or the conditions of the Borrower;', hi: 'ऐसी कोई चूक या प्रतिकूल परिवर्तन नहीं है जो ऋण या उधारकर्ता की स्थिति को प्रभावित करे;' },
            { en: 'f) shall not repay or service any other loans and advances before the repayment of this credit facility and any other dues to the Lender, together with interest and applicable charges;', hi: 'इस ऋण सुविधा और सभी देय ब्याज/शुल्कों की चुकौती से पहले अन्य ऋणों की सेवा नहीं करेगा;' },
            { en: 'g) shall not sell or transfer pledged/secured assets or registered device till all dues are clear.', hi: 'सभी बकाया पूरी तरह चुकता होने तक किसी भी प्रतिभूति/संपत्ति का विक्रय या हस्तांतरण नहीं करेगा।' }
          ]
        },

        { type: 'section', en: '5. LIABILITY TO BE JOINT AND SEVERAL', hi: '5. संयुक्त और व्यक्तिगत देयता' },
        {
          type: 'p',
          en: 'Notwithstanding anything stated herein, the liability of the Borrowers to repay the Loan along with the Outstanding thereon and to fulfil their respective obligations under the Loan Agreement shall be joint and several. Any act done by either of the Co-Borrowers (if any) would be construed as an act of the Borrower and the Borrower would be held liable for such acts under the terms of the Loan Agreement and vice versa. Moreover, any act, including instructions issued for any disbursement of the Loan, of any one of the Borrowers would be construed as an act on behalf of all the Borrowers, thereby making them jointly and severally liable for their acts under the Loan Agreement.',
          hi: 'उधारकर्ताओं और सह-उधारकर्ताओं (यदि कोई हों) की ऋण और उस पर बकाया सभी राशियों को चुकाने की जिम्मेदारी संयुक्त और पृथक (Joint and Several) होगी। किसी एक सह-उधारकर्ता द्वारा किया गया कोई भी कार्य सभी उधारकर्ताओं की ओर से किया गया कार्य माना जाएगा।'
        },

        { type: 'section', en: '6. DISBURSEMENT OF THE FACILITY', hi: '6. सुविधा का वितरण' },
        {
          type: 'clause', num: '6.1.',
          en: 'The Borrower shall indicate the manner of disbursement of Loan by the Lender as desired by him. However, the Lender shall have the sole discretion to determine the manner of disbursement to the borrower as contemplated under this Agreement.',
          hi: 'उधारकर्ता ऋण वितरण के इच्छित माध्यम का संकेत देगा, तथापि वितरण के तरीके का अंतिम निर्णय ऋणदाता के पूर्ण विवेक पर होगा।'
        },
        {
          type: 'clause', num: '6.2.',
          en: 'All disbursements to be made by the Lender to the Borrower in terms of this Agreement shall be NEFT/RTGS/IMPS or any other accepted modes of transfer of funds permitted under Applicable Law, at the sole discretion of the Lender.',
          hi: 'इस समझौते के तहत सभी वितरण NEFT/RTGS/IMPS या लागू कानून के तहत स्वीकृत किसी अन्य इलेक्ट्रॉनिक माध्यम से ऋणदाता के विवेकानुसार किए जाएंगे।'
        },
        {
          type: 'clause', num: '6.3.',
          en: 'The Borrower herein agrees that the date of disbursement shall be the date on which the Lender effects credit to the Borrower\'s bank account directly through NEFT/RTGS as the case may be, irrespective of the date of realization of the Loan Amount ("Disbursement Date").',
          hi: 'वितरण की तिथि वह तिथि मानी जाएगी जिस दिन ऋणदाता उधारकर्ता के बैंक खाते में सीधे NEFT/RTGS के माध्यम से राशि क्रेडिट करता है ("वितरण तिथि")।'
        },

        { type: 'section', en: '7. REPAYMENT', hi: '7. पुनर्भुगतान' },
        {
          type: 'clause', num: '7.1.',
          en: 'The Borrower shall pay the Lender all Instalments on Due Dates and charges as and when due, without any delay or default. The Borrower acknowledges that strict compliance with the repayment schedule is an essential condition for grant of the Loan and that time is the essence of this Contract.',
          hi: 'उधारकर्ता सभी किश्तों और शुल्कों का भुगतान देय तिथियों पर बिना किसी देरी या चूक के करेगा। समय इस अनुबंध का मूल आधार है।'
        },
        {
          type: 'clause', num: '7.2.',
          en: 'The Repayment shall be made by the Borrower in Installments as per the terms set out in the Repayment Schedule without prejudice to the right of the Lender to demand the entire Loan along with interest and dues on default or recompute installments in case of clerical/computational error, or terminate the Loan Agreement if deemed fit.',
          hi: 'पुनर्भुगतान अनुसूची के अनुसार किश्तों में किया जाएगा। चूक की स्थिति में संपूर्ण बकाया मांगने या गणना त्रुटि होने पर किश्तों की पुनर्गणना करने का अधिकार ऋणदाता के पास सुरक्षित रहेगा।'
        },
        {
          type: 'clause', num: '7.3.',
          en: 'All amounts payable by the Borrower to the Lender shall be paid without any deductions on or before the Due Dates.',
          hi: 'उधारकर्ता द्वारा देय सभी राशियाँ बिना किसी कटौती के नियत तिथियों को या उससे पहले चुकाई जाएंगी।'
        },
        {
          type: 'clause', num: '7.4.',
          en: `The Borrower confirms having perused, understood and agreed to the Lender's method of calculating the Installments (${d.interestCalcMode !== 'schedule' ? `Flat-rate annualized interest basis amortized on an equivalent reducing-balance ROI of ${trimNum(sched.equivalentReducingRate)}% p.a. nominal` : 'Reducing balance basis'}) as also the division thereof into principal and interest.`,
          hi: 'उधारकर्ता पुष्टि करता है कि उसने किश्तों की गणना करने और उन्हें मूलधन व ब्याज में विभाजित करने के तरीके को पढ़कर, समझकर सहमति दे दी है।'
        },
        {
          type: 'clause', num: '7.5.',
          en: 'If the Due Date falls on a day which is a holiday, the payment is to be made on the immediately preceding working day.',
          hi: 'यदि देय तिथि किसी अवकाश के दिन पड़ती है, तो भुगतान ठीक पूर्ववर्ती कार्य दिवस पर किया जाना चाहिए।'
        },
        {
          type: 'clause', num: '7.6.',
          en: 'Any advance payments made by the Borrower prior to the due dates shall be credited to the Borrower loan account and adjusted against installments only on the Due Dates without any rebate in interest.',
          hi: 'देय तिथि से पहले किया गया कोई भी अग्रिम भुगतान उधारकर्ता के ऋण खाते में जमा किया जाएगा और नियत तिथियों पर ही समायोजित होगा, जिस पर ब्याज में कोई छूट देय नहीं होगी।'
        },
        {
          type: 'clause', num: '7.7.',
          en: 'In the event of any default by the Borrower, including non-payment of any instalment of principal, interest, fees or other dues, Post-Dated Cheques (PDCs) provided by the Borrower may be presented by the Lender at any time without prior notice. As per the guidelines of the Reserve Bank of India (Non-Banking Financial Companies – Miscellaneous) Directions, 2025, where electronic debit facilities are available, the Borrower shall execute an e-NACH / ECS mandate in favour of the Lender for automatic debit of EMIs and other dues payable under this Agreement.',
          hi: 'किसी भी डिफ़ॉल्ट की स्थिति में, ऋणदाता उधारकर्ता द्वारा दिए गए पोस्ट-डेटेड चेक (PDC) बिना पूर्व सूचना के भुगतान हेतु प्रस्तुत कर सकता है। भारतीय रिज़र्व बैंक के दिशानिर्देशों के अनुसार उधारकर्ता ईएमआई के स्वचालित डेबिट हेतु ऋणदाता के पक्ष में e-NACH / ECS मैंडेट निष्पादित करेगा।'
        },

        { type: 'section', en: '8. ASSIGNMENT', hi: '8. असाइनमेंट (हस्तांतरण)' },
        {
          type: 'p',
          en: 'The Borrower shall not be entitled to assign or transfer any rights or obligations under this Agreement without the prior written consent of the Lender. The Lender, however, shall be entitled to assign any and all rights and obligations under this Agreement to any other person, under intimation to the Borrower.',
          hi: 'उधारकर्ता ऋणदाता की पूर्व लिखित सहमति के बिना इस समझौते के तहत किसी भी अधिकार या दायित्व को हस्तांतरित नहीं कर सकेगा। तथापि, ऋणदाता उधारकर्ता को सूचित करते हुए अपने अधिकार और दायित्व किसी अन्य व्यक्ति को सौंपने का हकदार होगा।'
        },

        { type: 'section', en: '9. INDEMNITY', hi: '9. क्षतिपूर्ति (इंडेम्निटी)' },
        {
          type: 'clause', num: '9.1.',
          en: 'The Lender or any person authorised by the Lender shall have the authority to act upon and enforce the provisions of this Agreement in accordance with the provisions contained herein.',
          hi: 'ऋणदाता या उसके द्वारा अधिकृत कोई भी व्यक्ति इस अनुबंध के प्रावधानों को लागू करने का अधिकार रखता है।'
        },
        {
          type: 'clause', num: '9.2.',
          en: 'The Borrower shall keep the Lender indemnified and hold harmless the Lender, its nominees and assigns, officers, consultants and service providers from any and all losses, liabilities, claims, demands, fines, penalties, costs and legal expenses incurred due to any breach of representations, warranties, covenants or obligations under this Agreement.',
          hi: 'उधारकर्ता इस समझौते के किसी भी उल्लंघन से उत्पन्न होने वाली सभी हानियों, दावों, जुर्माने और कानूनी खर्चों के विरुद्ध ऋणदाता व उसके अधिकारियों को पूर्णतः क्षतिपूरित रखेगा।'
        },

        { type: 'section', en: '10. SEVERABILITY', hi: '10. विभाजनशीलता' },
        {
          type: 'p',
          en: 'If any provision of this Agreement is rendered void, illegal or unenforceable under any law, the validity, legality and enforceability of the remaining provisions shall not in any way be affected or impaired, and the Parties shall endeavor to agree upon a valid replacement provision.',
          hi: 'यदि इस समझौते का कोई प्रावधान किसी कानून के तहत अमान्य या अप्रवर्तनीय हो जाता है, तो शेष प्रावधानों की वैधता और प्रवर्तनीयता पर कोई प्रभाव नहीं पड़ेगा।'
        },

        { type: 'section', en: '11. GOVERNING LAW AND ARBITRATION', hi: '11. शासी कानून और मध्यस्थता' },
        {
          type: 'clause', num: '11.1.',
          en: `This Agreement shall be governed by and construed in accordance with the laws of India, and subject to the arbitration clause below, the courts in ${d.arbitrationCity} (${d.jurisdictionState}) shall have exclusive jurisdiction over this Agreement and any issues or claims arising from this Agreement.`,
          hi: `यह समझौता भारत के कानूनों के अनुसार शासित होगा और मध्यस्थता खंड के अधीन ${d.arbitrationCity} (${d.jurisdictionState}) के न्यायालयों को इस समझौते पर विशेष अधिकार क्षेत्र प्राप्त होगा।`
        },
        {
          type: 'clause', num: '11.2.',
          en: 'All disputes or claims arising out of or in connection with this Agreement shall be resolved through arbitration conducted in accordance with the Arbitration and Conciliation Act, 1996 by a sole arbitrator mutually appointed by the Parties.',
          hi: 'इस समझौते से उत्पन्न सभी विवाद भारत के मध्यस्थता और सुलह अधिनियम, 1996 के अनुसार आपसी सहमति से नियुक्त एकल मध्यस्थ द्वारा सुलझाए जाएंगे।'
        },
        {
          type: 'clause', num: '11.3.',
          en: `The seat of arbitration shall be at ${d.arbitrationCity}, India, and the arbitration proceedings shall be conducted in the English language.`,
          hi: `मध्यस्थता का स्थान ${d.arbitrationCity}, भारत होगा और कार्यवाही अंग्रेजी भाषा में आयोजित की जाएगी।`
        },
        {
          type: 'clause', num: '11.4.',
          en: 'The decision of the arbitrator shall be final and binding to the fullest extent permitted by applicable law.',
          hi: 'मध्यस्थ का निर्णय लागू कानून द्वारा अनुमत अधिकतम सीमा तक अंतिम और बाध्यकारी होगा।'
        },
        {
          type: 'clause', num: '11.5.',
          en: 'Except as otherwise determined by the arbitrator, each Party shall pay its own counsel fees and the fees and expenses of the arbitrator shall be shared equally by the Parties.',
          hi: 'जब तक मध्यस्थ अन्यथा निर्धारित न करे, प्रत्येक पक्ष अपने वकील का खर्च स्वयं वहन करेगा तथा मध्यस्थ की फीस दोनों पक्षों द्वारा समान रूप से साझा की जाएगी।'
        },

        { type: 'section', en: '12. TERM AND TERMINATION', hi: '12. अवधि और समाप्ति' },
        {
          type: 'clause', num: '12.1.',
          en: 'This Agreement shall become effective from the Effective Date and continue until repayment of all amounts under the Loan/Advance or earlier termination on account of default or breach by the Borrower, upon which the Lender may demand immediate repayment of all outstanding dues.',
          hi: 'यह अनुबंध प्रभावी तिथि से लागू होगा और ऋण की संपूर्ण चुकौती तक या डिफ़ॉल्ट के कारण पूर्व समाप्ति तक प्रभावी रहेगा।'
        },
        {
          type: 'clause', num: '12.2.',
          en: 'The termination of this Agreement in any manner shall not affect the rights or liabilities of either Party accrued up to the date of termination or arising on account of default by the Borrower.',
          hi: 'इस समझौते की समाप्ति किसी भी पक्ष के पूर्व अर्जित अधिकारों या दायित्वों को प्रभावित नहीं करेगी।'
        },

        { type: 'section', en: '13. NOTICES', hi: '13. सूचनाएँ' },
        {
          type: 'p',
          en: 'All notices, requests, demands and other communications under this Agreement shall be in writing and sent by electronic mail, courier service with confirmation of receipt, or speed post addressed to the ordinary mailing address of the Parties.',
          hi: 'इस समझौते के तहत सभी नोटिस और सूचनाएँ लिखित रूप में ईमेल, कूरियर या स्पीड पोस्ट द्वारा पक्षों के सामान्य पते पर भेजी जाएंगी।'
        },

        { type: 'section', en: '14. COUNTERPARTS', hi: '14. प्रतिपक्ष (काउंटरपार्ट्स)' },
        {
          type: 'p',
          en: 'This Agreement may be executed in any number of counterparts, each of which will be deemed an original, but all of which together will constitute one and the same instrument.',
          hi: 'यह अनुबंध किसी भी संख्या में प्रतियों में निष्पादित किया जा सकता है, और सभी मिलकर एक ही दस्तावेज़ का गठन करेंगे।'
        },

        { type: 'section', en: '15. MISCELLANEOUS', hi: '15. विविध' },
        {
          type: 'clause', num: '15.1.',
          en: 'Disclosure: In case of default in repayment under this Agreement or the Sanction Letter, the Lender shall have an unqualified right to disclose the Borrower details to credit information agencies (such as CIBIL) and/or other authorized agencies.',
          hi: 'प्रकटीकरण: पुनर्भुगतान में चूक की स्थिति में ऋणदाता को उधारकर्ता का विवरण क्रेडिट सूचना एजेंसियों और अधिकृत निकायों को प्रकट करने का पूर्ण अधिकार होगा।'
        },
        {
          type: 'clause', num: '15.2.',
          en: 'Entire Understanding: This Agreement, the Sanction Letter and any other terms specified by the Lender constitute the entire understanding between the Parties in relation to the Loan/Advance.',
          hi: 'संपूर्ण समझौता: यह अनुबंध, स्वीकृति पत्र और ऋणदाता द्वारा निर्दिष्ट अन्य शर्तें ऋण के संबंध में संपूर्ण समझौते का गठन करती हैं।'
        },
        {
          type: 'clause', num: '15.3.',
          en: 'Withdrawal of Consent: The Borrower may withdraw consents granted in the Consent and Declaration form by submitting a written application specifying clear reasons to the Lender, acceptance of which shall be at the Lender\'s sole discretion.',
          hi: 'सहमति की वापसी: उधारकर्ता लिखित आवेदन देकर सहमति वापस लेने का अनुरोध कर सकता है, जिसकी स्वीकृति ऋणदाता के पूर्ण विवेक पर निर्भर होगी।'
        },

        { type: 'section', en: '16. GRIEVANCE REDRESSAL MECHANISM', hi: '16. शिकायत निवारण तंत्र' },
        {
          type: 'p',
          en: 'The Lender provides a dedicated grievance redressal mechanism to handle, address and resolve the borrower\'s complaints. Below are the details of the Nodal Grievance Redressal Officer:',
          hi: 'ऋणदाता उधारकर्ता की शिकायतों के निवारण हेतु एक नोडल शिकायत निवारण अधिकारी प्रदान करता है जिसका विवरण नीचे दिया गया है:'
        },
        {
          type: 'grievanceBox',
          lines: [
            `Grievance Redressal Officer of the Lender & LSP (${lender}):`,
            `Name: ${d.grievanceOfficerName}`,
            `Address: ${d.grievanceOfficerAddress}`,
            `Contact: ${d.grievanceOfficerPhone}`,
            `Email: ${d.grievanceOfficerEmail}`
          ]
        },

        { type: 'section', en: '17. COLLECTION AND RECOVERY AGENT', hi: '17. संग्रहण और वसूली एजेंट' },
        {
          type: 'p',
          en: `${lender} (or its duly authorised collection and recovery representatives/LSP agents) is authorised to approach the borrower to recover outstanding dues in accordance with applicable RBI fair practices guidelines.`,
          hi: `${lender} (और इसके अधिकृत प्रतिनिधि) बकाया राशि की वसूली के लिए लागू आरबीआई दिशानिर्देशों के अनुरूप उधारकर्ता से संपर्क करने हेतु अधिकृत हैं।`
        },

        { type: 'section', en: '18. SPECIAL MENTION ACCOUNTS ("SMA") & NON PERFORMING ASSETS ("NPA")', hi: '18. विशेष उल्लेख खाते ("SMA") और गैर-निष्पादित परिसंपत्तियाँ ("NPA")' },
        {
          type: 'p',
          en: 'The borrower loan account shall be downgraded to SMA classification as provided below if the borrower fails to pay any EMI by the "Due Date" or any amount wholly or partly overdue. Classification is done at the borrower level across all loan accounts with the highest overdue days.',
          hi: 'यदि उधारकर्ता देय तिथि तक कोई ईएमआई या बकाया राशि चुकाने में विफल रहता है, तो ऋण खाते को नीचे दिए गए अनुसार SMA/NPA के रूप में वर्गीकृत किया जाएगा।'
        },
        { type: 'p', en: '(i) Basis for classification of loans:' },
        {
          type: 'table',
          head: ['SMA Sub-categories', 'Basis for classification - Principal or interest payment or any other amount wholly or partly overdue'],
          body: [
            ['SMA-0', 'Upto 30 days.'],
            ['SMA-1', 'More than 30 days and up to 60 days.'],
            ['SMA-2', 'More than 60 days and up to 90 days.'],
            ['NPA', 'More than 90 days in respect of term loan.']
          ]
        },
        {
          type: 'p',
          en: '(ii) Illustration for Classification of borrowers account as SMA/NPA: If the due date of a loan account is March 31, 2023 and full dues are not received before day-end process, the date of overdue shall be March 31, 2023 (SMA-0 from March 31, 2023 till April 29, 2023; SMA-1 on April 30, 2023; SMA-2 on May 30, 2023; NPA on June 29, 2023).',
          hi: 'उदाहरण: यदि देय तिथि 31 मार्च 2023 है और बकाया प्राप्त नहीं होता है, तो 31 मार्च 2023 से SMA-0, 30 अप्रैल 2023 से SMA-1, 30 मई 2023 से SMA-2 तथा 29 जून 2023 से खाता NPA वर्गीकृत होगा।'
        },
        {
          type: 'table',
          head: ['Event', 'Due / Overdue Window', 'Classification Date', 'Classification'],
          body: [
            ['Date on which Account became Overdue / SMA-0', 'March 31, 2023', 'March 31, 2023', 'SMA-0'],
            ['SMA-1 Classification', 'Until May 30, 2023', 'April 30, 2023', 'SMA-1'],
            ['SMA-2 Classification Date', 'Until June 29, 2023', 'May 30, 2023', 'SMA-2'],
            ['NPA Classification Date', 'June 29, 2023', 'June 29, 2023', 'NPA']
          ]
        },
        {
          type: 'p',
          en: '(iii) Impact on the credit score: With the classification of loan accounts with SMA/NPA being reported to Credit Information Companies, the credit score of the borrower and guarantor, if any, shall be adversely impacted.',
          hi: 'क्रेडिट स्कोर पर प्रभाव: SMA/NPA वर्गीकरण की रिपोर्ट क्रेडिट ब्यूरो को किए जाने से उधारकर्ता और गारंटर का क्रेडिट स्कोर नकारात्मक रूप से प्रभावित हो सकता है।'
        },
        {
          type: 'p',
          en: '(iv) Upgradation of NPA accounts to Standard Accounts: SMA/NPA shall only be upgraded to standard account if payment of all past and current arrears of interest and principal (EMI) and any other overdue amount is made in full.',
          hi: 'NPA खातों का अपग्रेडेशन: पिछली और वर्तमान सभी बकाया मूलधन, ब्याज व अन्य राशियों का पूर्ण भुगतान करने पर ही खाता मानक (Standard) श्रेणी में अपग्रेड होगा।'
        },
        {
          type: 'p',
          en: 'In witness whereof, the Parties have entered into this Agreement the day and year first above written.',
          hi: 'इसकी साक्षी में पक्षकारों ने उपरोक्त तिथि व वर्ष को इस अनुबंध पर हस्ताक्षर कर इसे निष्पादित किया है।'
        }
      ];

      const scheduleTableRows = [
        ['1.', 'Disbursement Date', d.disbursalDate || '-'],
        ['2.', 'Borrower', borrower + (appKyc ? ` (${appKyc})` : '')],
        ['3.', 'Borrower Address', borrowerAddr],
        ['4.', 'Co-Borrower(s)', coBorrowerDisplay],
        ['5.', 'Co-Borrower Address', d.coApplicantAddress || '-']
      ];
      if (d.businessName) scheduleTableRows.push(['6.', 'Business / Firm Name', d.businessName]);
      if (d.businessAddress) scheduleTableRows.push([d.businessName ? '7.' : '6.', 'Business Address', d.businessAddress]);

      const bankRows = buildBankRows(d);

      const kfsPart1Rows = [
        ['1', 'Loan Product / Account No. & Type of loan', `${d.loanAppNo ? d.loanAppNo + ' / ' : ''}${d.productName}`],
        ['2', 'Sanctioned Loan amount (in Rs.)', `Rs. ${fmtMoney(d.loanAmount)}`],
        ['3', 'Disbursal Schedule: (i) Disbursement stage / (ii) Relevant Clause', '100% Upfront (Clause 6)'],
        ['4', 'Loan Term (year/months/days)', `${d.tenureValue} (${d.tenureUnit})`],
        ['5', `Instalment details (${d.repaymentFreq})`, `EPIs: ${d.numInstallments} | Amount per EPI: Rs. ${fmtMoney(d.kfsInstallmentAmount)} | First Installment: ${formatDisplayDateDDMMYYYY(d.firstInstallmentDate)}`],
        ['6', 'Interest rate (%) and type (fixed or floating or hybrid)', `${trimNum(d.interestRate)}% PER YEAR (${calcModeLabel})`],
        ['7-8(i)', 'Processing Fees Payable to Lender (A) [incl. 18% GST]', `PF: Rs. ${fmtMoney(d.processingFee)} + GST (18%): Rs. ${fmtMoney(d.gstAmount)} = Rs. ${fmtMoney(totalPfWithGst)} | 3rd Party (B): ${d.otherThirdPartyCharges}`],
        ['8(ii)', 'Insurance Charges (Payable to Lender / 3rd Party)', `${d.insuranceCharges} / -`],
        ['8(iii)', 'Stamp Paper / Other Up-front Charges', `Stamp: ${d.stampPaperCharges} | Other: ${d.otherUpfront}`],
        ['9', 'Annual Percentage Rate (APR) (%)', d.aprValue || '-'],
        ['10(i)', 'Penal charges, in case of delayed payment', d.penalDelayedCharge],
        ['10(ii)', 'Other Penal charges, if any', d.otherPenalCharge],
        ['10(iii)', 'Foreclosure charges, if applicable', d.foreclosureCharge],
        ['10(iv)', 'Charges for switching from floating to fixed rate and vice versa', d.switchingCharge],
        ['10(v)', 'Any other charges (Bounce / Contingent)', d.otherContingentCharge]
      ];

      const kfsPart2Rows = [
        ['1.', 'Clause of Loan agreement relating to engagement of recovery agents', 'Clause 17'],
        ['2.', 'Clause of Loan agreement which details grievance redressal mechanism', 'Clause 16'],
        ['3.', 'Phone number, email & address of Nodal Grievance Redressal Officer', `${lender} - ${d.grievanceOfficerName} | Phone: ${d.grievanceOfficerPhone} | Email: ${d.grievanceOfficerEmail} | ${d.grievanceOfficerAddress}`],
        ['4.', 'Whether the loan is, or in future maybe, subject to transfer to other REs or securitisation (Yes/No)', d.transferSecuritisation],
        ['5(i)', 'Cooling off/look-up period during which borrower shall not be charged penalty on prepayment', d.coolingOff],
        ['5(ii)', 'Details of LSP acting as recovery agent and authorized to approach the borrower', lender]
      ];

      const aprRows = [
        ['1.', 'Sanctioned Loan amount (in Rupees)', `Rs. ${fmtMoney(d.loanAmount)}`],
        ['2.', 'Loan Term (in years/ months/ days)', `${d.tenureValue} (${d.tenureUnit})`],
        ['a)', 'No. of instalments for payment of principal, in case of non-equated periodic loans', '-'],
        ['b)', 'Type of EPI/EMI, Amount of each EPI/EMI (in Rupees) and nos. of EPIs/EMIs', `${d.repaymentFreq} / Rs. ${fmtMoney(d.kfsInstallmentAmount)} / ${d.numInstallments} EPIs`],
        ['c)', 'No. of instalments for payment of capitalised interest, if any', '-'],
        ['d)', 'Commencement of repayments, post sanction', formatDisplayDateDDMMYYYY(d.firstInstallmentDate)],
        ['3.', 'Interest rate type', calcModeLabel],
        ['4.', 'Rate of Interest', `${trimNum(d.interestRate)}% Per Year`],
        ['5.', 'Total Interest Amount to be charged during the entire tenor of the loan (in Rupees)', `Rs. ${fmtMoney(d.totalInterestCharge)}`],
        ['6.', 'Fee/ Charges payable (in Rupees) [PF + 18% GST + Upfront]', `Rs. ${fmtMoney(totalFeesToRE)}`],
        ['A', 'Payable to the RE / Lender', `Rs. ${fmtMoney(totalFeesToRE)}`],
        ['B', 'Payable to third-party routed through RE', d.otherThirdPartyCharges],
        ['7.', 'Net disbursed amount (1 - 6) (in Rupees)', `Rs. ${fmtMoney(d.netDisbursedAmount)}`],
        ['8.', 'Total amount to be paid by the borrower (Principal + Interest) (in Rupees)', `Rs. ${fmtMoney(d.totalPayableAmount)}`],
        ['9.', 'Annual Percentage Rate - Effective annualized interest rate (in percentage)', d.aprValue || '-'],
        ['10.', 'Schedule of disbursement as per terms and conditions', '100% upfront'],
        ['11.', 'Due date of payment of instalment and interest', 'As per Repayment Schedule']
      ];

      const payeeBankSummary = [
        d.bankAccountHolder || borrower,
        [d.bankName, d.bankAccountNumber ? `A/c: ${d.bankAccountNumber}` : '', d.bankIfsc ? `IFSC: ${d.bankIfsc}` : '', d.bankBranch].filter(Boolean).join(' / ') || 'Designated Bank Account'
      ];

      const annexSections = [
        {
          id: 'promissory',
          title: 'PROMISSORY NOTE',
          blocks: [
            { type: 'p', en: `Date: ${d.agreementDate}   |   Place: ${d.executionPlace}` },
            { type: 'p', en: `To,\n${lender} (the "Payee")` },
            {
              type: 'p',
              en: `ON DEMAND and ON OCCURRENCE OF AN EVENT OF DEFAULT as per the Loan Agreement/ Sanction Letter/ any writing by and between the parties, I/We (${borrower}${d.coApplicantName ? ', ' + d.coApplicantName : ''}, the "Borrowers acting Jointly and severally") unconditionally promise to pay the Payee at its office located at ${d.registeredAddress} (or corporate office at ${d.companyAddress}) or at such other place as Payee may designate, the principal sum of Rs. ${fmtMoney(d.loanAmount)}/- (Rupees ${loanAmtWords} Only) with interest at ${trimNum(d.interestRate)}% per annum (${calcModeLabel}), from the date hereof through and including the dates of payment for value received.`,
              hi: `मांग पर और ऋण अनुबंध/स्वीकृति पत्र के तहत किसी भी डिफ़ॉल्ट की घटना होने पर, मैं/हम बिना शर्त ${lender} को उसके कार्यालय (${d.registeredAddress}) या उसके द्वारा निर्दिष्ट किसी अन्य स्थान पर रु. ${fmtMoney(d.loanAmount)}/- (रुपये ${loanAmtWords} केवल) की मूल राशि ब्याज सहित मूल्य प्राप्त होने के बदले भुगतान करने का वचन देते हैं।`
            },
            {
              type: 'p',
              en: 'The Borrower does hereby acknowledge that time is of the essence hereof, and unconditionally promises that for any principal and interest sum due under this Note, if not received by Payee on demand, the Maker shall pay applicable penal charges as stated in the Sanction Letter and/or KFS until realisation. Presentment for payment and noting and protest of the note are hereby unconditionally and irrevocably waived.',
              hi: 'उधारकर्ता स्वीकार करता है कि समय इस प्रॉमिसरी नोट का महत्वपूर्ण तत्व है, और मांग पर भुगतान न करने की स्थिति में वसूली होने तक स्वीकृति पत्र/KFS के अनुसार दंडात्मक शुल्क का भुगतान करेगा।'
            },
            { type: 'stamp', en: 'Affix Revenue Stamp & Sign Across the Stamp' },
            {
              type: 'p',
              en: `Director / Partner / Proprietor / Borrower: ${borrower}\nWitness Signature: _____________________   |   Witness Name: ${d.witnessName || '_____________________'}\nResidential Address: ${d.witnessAddress || '_____________________________________________'}`
            }
          ]
        },
        {
          id: 'disbRequest',
          title: 'DISBURSEMENT REQUEST LETTER',
          blocks: [
            { type: 'p', en: `Date: ${d.agreementDate}` },
            { type: 'p', en: `To,\nThe Manager,\n${lender}` },
            { type: 'p', en: 'Sir,\nSubject: Disbursement Request Letter from the Borrower' },
            {
              type: 'p',
              en: `Pursuant to the Loan Agreement dated ${d.agreementDate} executed between ${lender} and Borrower, I/we have received sanction letter for the Loan amount of Rs. ${fmtMoney(d.loanAmount)}/- (Rupees ${loanAmtWords} Only) from ${lender}${d.loanAppNo ? ` vide Loan Application Number ${d.loanAppNo}` : ''}. After agreed deductions (Processing Fee, 18% GST, etc.), the net disbursable amount is Rs. ${fmtMoney(d.netDisbursedAmount)}/- (Rupees ${netAmtWords} Only).`,
              hi: `ऋण समझौते दिनांक ${d.agreementDate} के अनुसार मुझे/हमें ${lender} से${d.loanAppNo ? ` ऋण आवेदन संख्या ${d.loanAppNo} के माध्यम से` : ''} रु. ${fmtMoney(d.loanAmount)}/- की स्वीकृति प्राप्त हुई है, जिसकी शुद्ध वितरणीय राशि रु. ${fmtMoney(d.netDisbursedAmount)}/- (रुपये ${netAmtWords} केवल) है।`
            },
            {
              type: 'p',
              en: 'I confirm that I have complied with the terms of the Loan Agreement including the conditions precedent set out therein. I hereby request you to remit the proceeds of the disbursement into the bank account mentioned below:',
              hi: 'मैं पुष्टि करता हूँ कि मैंने ऋण अनुबंध की सभी शर्तों का पालन किया है और अनुरोध करता हूँ कि वितरण राशि नीचे दिए गए बैंक खाते में स्थानांतरित करें:'
            },
            {
              type: 'table',
              head: ['Name of Payee', 'Bank Name, Account Number & IFSC', 'Net Disbursed Amount (Rs.)'],
              body: [[payeeBankSummary[0], payeeBankSummary[1], `Rs. ${fmtMoney(d.netDisbursedAmount)}`]]
            },
            { type: 'p', en: `Thanking you,\nYours Faithfully, (${borrower})` }
          ]
        },
        {
          id: 'disbAck',
          title: 'DISBURSEMENT ACKNOWLEDGEMENT LETTER',
          blocks: [
            { type: 'p', en: `Date: ${d.disbursalDate || d.agreementDate}` },
            { type: 'p', en: `To,\nThe Manager,\n${lender}` },
            { type: 'p', en: 'Subject: Acknowledgement of Disbursement for Loan / Facility Sanctioned' },
            {
              type: 'p',
              en: `I/We hereby confirm that we have received the Disbursement of an amount of Rs. ${fmtMoney(d.netDisbursedAmount)}/- (Rupees ${netAmtWords} Only), in respect of the loan/facility sanctioned by ${lender} to me/us vide the Loan Agreement dated ${d.agreementDate}, through Cheque / RTGS / NEFT Ref. No. ${d.disbursalMode || '-'} on ${d.disbursalDate || '-'}.`,
              hi: `मैं/हम पुष्टि करते हैं कि हमें ${lender} द्वारा ऋण अनुबंध दिनांक ${d.agreementDate} के संदर्भ में रु. ${fmtMoney(d.netDisbursedAmount)}/- (रुपये ${netAmtWords} केवल) की वितरण राशि चेक/RTGS/NEFT क्रमांक ${d.disbursalMode || '-'} द्वारा दिनांक ${d.disbursalDate || '-'} को प्राप्त हुई है।`
            },
            { type: 'p', en: `Place: ${d.executionPlace}\nYours Faithfully,\nName: ${borrower}   |   Signature: _________________________` }
          ]
        },
        {
          id: 'vernacular',
          title: 'DECLARATION FOR THUMB IMPRESSION / SIGNING IN VERNACULAR LANGUAGE',
          blocks: [
            { type: 'p', en: `(This declaration must be signed by the authorised employee/representative of ${lender} if signed in vernacular language or via thumb impression)` },
            {
              type: 'p',
              en: `This is to certify that I have read out the contents of the Loan Agreement being entered into with ${lender} to Mr./Ms. ${borrower} ("Borrower"/"Borrower Representative") and he/she has understood the same.`,
              hi: `यह प्रमाणित करने के लिए है कि मैंने ${lender} के साथ किए जा रहे ऋण अनुबंध की सामग्री को श्री/श्रीमती ${borrower} को पढ़कर सुनाया है और उन्होंने इसे भली-भाँति समझ लिया है।`
            },
            {
              type: 'p',
              en: `Further, I hereby certify that Mr./Ms. ${borrower} has affixed his/her thumb impression (left hand/right hand) or has signed in vernacular language (${d.vernacularLanguage || '_________'}) in my presence after I have explained the contents to him/her.`,
              hi: `इसके अलावा, मैं प्रमाणित करता/करती हूँ कि श्री/श्रीमती ${borrower} ने मेरे समक्ष सामग्री समझाए जाने के बाद अपना अंगूठा निशान/स्थानीय भाषा (${d.vernacularLanguage || '_________'}) में हस्ताक्षर किया है।`
            },
            {
              type: 'p',
              en: `Name of Employee: ${d.vernacularEmployeeName || '______________________'}   |   Branch / Address: ${d.vernacularEmployeeAddress || '______________________'}\nSignature of Employee: ______________________\nName of Borrower: ${borrower}\nI confirm that the terms and conditions contained in the Loan Agreement to be entered into with ${lender} have been explained by ${d.vernacularEmployeeName || '________________'} in ${d.vernacularLanguage || '__________'} language. I have understood and agree to all terms and conditions.\nBorrower Signature / Thumb Impression: ______________________   |   Date: ${d.agreementDate}`
            }
          ]
        },
        {
          id: 'endUse',
          title: 'END USE UNDERTAKING',
          blocks: [
            { type: 'p', en: `Date: ${d.agreementDate}` },
            { type: 'p', en: `To,\n${lender}` },
            {
              type: 'p',
              en: `In respect of the facility amounting to Rs. ${fmtMoney(d.loanAmount)}/- (Rupees ${loanAmtWords} Only) granted by ${lender} to us, I/We, ${borrower}, having office/residing at ${d.businessAddress || borrowerAddr} ("Borrower") hereby undertake, agree and confirm:`,
              hi: `सुविधा के संबंध में जिसकी राशि रु. ${fmtMoney(d.loanAmount)}/- (रुपये ${loanAmtWords} केवल) ${lender} द्वारा हमें प्रदान की गई है, मैं/हम ${borrower} (पता: ${d.businessAddress || borrowerAddr}) एतद्द्वारा वचन देते हैं और पुष्टि करते हैं:`
            },
            {
              type: 'clause', num: '1.',
              en: `We hereby confirm that a facility of Rs. ${fmtMoney(d.loanAmount)}/- (Rupees ${loanAmtWords} Only) has been granted to us by ${lender} under the Loan Agreement dated ${d.agreementDate}.`,
              hi: `हम पुष्टि करते हैं कि हमें ${lender} द्वारा दिनांक ${d.agreementDate} के ऋण समझौते के तहत रु. ${fmtMoney(d.loanAmount)}/- की ऋण सुविधा प्रदान की गई है।`
            },
            {
              type: 'clause', num: '2.',
              en: `As a pre-condition for availing the aforesaid facility, we undertake to use the funds received from ${lender} strictly for the legitimate business/personal purpose specified in the Loan Agreement and submit evidence of fund usage upon request.`,
              hi: `हम वचन देते हैं कि प्राप्त धन का उपयोग केवल ऋण अनुबंध में निर्दिष्ट वैध उद्देश्य के लिए करेंगे और मांग पर इसके उपयोग के प्रमाण प्रस्तुत करेंगे।`
            },
            {
              type: 'clause', num: '3.',
              en: `We further undertake, agree and affirm that any failure to comply with the undertaking provided hereinabove shall be considered an "Event of Default" under the Loan Agreement.`,
              hi: 'हम सहमत हैं कि उपरोक्त वचन का पालन करने में विफलता को ऋण समझौते के तहत "डिफ़ॉल्ट की घटना" माना जाएगा।'
            },
            {
              type: 'clause', num: '4.',
              en: `We hereby indemnify and keep indemnified ${lender} against all civil/criminal proceedings, claims, expenses and liabilities arising hereunder, and undertake to execute such further deeds or declarations as required by ${lender} from time to time.`,
              hi: `हम इस वचन के कारण उत्पन्न होने वाले सभी दावों, खर्चों और दायित्वों के विरुद्ध ${lender} को क्षतिपूरित रखने का वचन देते हैं।`
            },
            { type: 'p', en: `Yours faithfully,\nSignature of Borrower: ______________________   (${borrower})` }
          ]
        },
        {
          id: 'consent',
          title: 'CONSENT AND SELF DECLARATION',
          blocks: [
            { type: 'p', en: `Date: ${d.agreementDate}` },
            {
              type: 'clause', num: '1.',
              en: 'I/We hereby declare that all the particulars, information and details provided by me/us are true, correct, complete and up-to-date in all respects and that I/we have not withheld any information whatsoever.',
              hi: 'मैं/हम घोषणा करते हैं कि मेरे/हमारे द्वारा प्रदान किए गए सभी विवरण और जानकारी पूर्णतः सत्य, सही और अद्यतन हैं।'
            },
            {
              type: 'clause', num: '2.',
              en: 'I/We hereby confirm that no insolvency proceedings or suits for recovery or criminal proceedings are pending against me/us and I/we have never been adjudicated insolvent by any court or authority.',
              hi: 'मैं/हम पुष्टि करते हैं कि मेरे/हमारे विरुद्ध कोई दिवालियापन या आपराधिक कार्यवाही लंबित नहीं है।'
            },
            {
              type: 'clause', num: '3.',
              en: `I/We hereby authorise ${lender} ("Lender") or its associates/affiliates in respect of this Loan Agreement to obtain, verify, exchange or share information regarding my/our office/residence with my/our Banker, Credit Bureaus (CIBIL/CRIF/Equifax/Experian), RBI or any authorized third party till required.`,
              hi: `मैं/हम ${lender} को इस ऋण अनुबंध के संबंध में बैंकर, क्रेडिट ब्यूरो, आरबीआई या अधिकृत तृतीय पक्षों के साथ जानकारी सत्यापित और साझा करने हेतु अधिकृत करते हैं।`
            },
            {
              type: 'clause', num: '4.',
              en: 'I/We hereby authorise Lender\'s employees/agents to access my/our premises during normal office hours for verification, investigation and post-disbursement scrutiny.',
              hi: 'मैं/हम सामान्य कार्यालय समय के दौरान सत्यापन एवं जांच हेतु ऋणदाता के अधिकृत प्रतिनिधियों को हमारे परिसर में आने की अनुमति देते हैं।'
            },
            {
              type: 'clause', num: '5.',
              en: 'I/We hereby authorise Lender to approach my/our existing bankers or prospective lenders for relevant credit assessment information.',
              hi: 'मैं/हम ऋणदाता को ऋण मूल्यांकन हेतु हमारे मौजूदा बैंकरों से प्रासंगिक जानकारी प्राप्त करने के लिए अधिकृत करते हैं।'
            },
            {
              type: 'clause', num: '6.',
              en: 'I/We hereby provide consent to receive account alerts, repayment reminders and service communications via telephone, mobile, SMS, WhatsApp or Email.',
              hi: 'मैं/हम फोन, मोबाइल, एसएमएस या ईमेल के माध्यम से खाता सूचनाएँ और सेवा संचार प्राप्त करने की सहमति देते हैं।'
            },
            {
              type: 'clause', num: '7.',
              en: 'I/We hereby authorise Lender to market/sell/promote/endorse any other product or service beneficial to me/us.',
              hi: 'मैं/हम ऋणदाता को मेरे/हमारे लिए लाभकारी किसी अन्य उत्पाद या सेवा के विपणन/प्रचार/समर्थन के लिए अधिकृत करते हैं।'
            },
            {
              type: 'clause', num: '8.',
              en: 'I/We hereby authorise Lender to purge the documents submitted by me/us, if the case is not disbursed/approved for whatever reason within 3 months of application.',
              hi: 'यदि आवेदन के 3 महीने के भीतर किसी भी कारण से ऋण वितरित/अनुमोदित नहीं होता है, तो मैं/हम ऋणदाता को प्रस्तुत दस्तावेजों को निस्तारित करने हेतु अधिकृत करते हैं।'
            },
            {
              type: 'clause', num: '9.',
              en: 'I/We hereby provide my/our consent to avail information on products and services of other Companies and authorise to cross sell other company\'s product and services.',
              hi: 'मैं/हम अन्य कंपनियों के उत्पादों और सेवाओं की जानकारी प्राप्त करने हेतु सहमति देते हैं।'
            },
            {
              type: 'clause', num: '10.',
              en: 'I/We hereby authorise Lender\'s authorised person(s)/Agency to visit my/our residence & business premises for verification, which includes taking photographs.',
              hi: 'मैं/हम सत्यापन हेतु मेरे/हमारे निवास और व्यावसायिक परिसर में जाने (जिसमें फोटोग्राफ लेना शामिल है) के लिए ऋणदाता के अधिकृत व्यक्ति/एजेंसी को अधिकृत करते हैं।'
            },
            {
              type: 'clause', num: '11.',
              en: 'I/We hereby agree to give my/our express consent to Lender to disclose all the information and data furnished by me/us and/or to receive information from Central KYC Registry/third parties including but not limited to vendors, outsourcing agencies, business correspondents for analysing, processing, report generation, storing, record keeping or to various credit information companies/credit bureaus e.g. Credit Information Bureau (India) Limited (CIBIL), or to information utilities under the Insolvency and Bankruptcy Code 2016 through physical or SMS or email or any other mode; in case I am not registered on the CKYC portal, I provide consent to the Lender to get me registered on the portal.',
              hi: 'मैं/हम CKYC पोर्टल, क्रेडिट सूचना कंपनियों (CIBIL आदि) और IBC 2016 के तहत सूचना उपयोगिताओं को डेटा साझा करने एवं CKYC पंजीकरण हेतु स्पष्ट सहमति देते हैं।'
            }
          ]
        },
        {
          id: 'repaymentConsent',
          title: 'LOAN REPAYMENT & RECOVERY CONSENT',
          titleHi: 'ऋण भुगतान एवं रिकवरी सहमति पत्र',
          blocks: [
            { type: 'p', en: `Company Name: ${lender}` },
            {
              type: 'section',
              en: '1. Home & Office Visit',
              hi: '1. घर और ऑफिस पर विजिट'
            },
            {
              type: 'p',
              en: `If I fail to pay my loan EMI or outstanding amount on time, authorised employees or recovery representatives of ${lender} may visit my registered residential or office address without prior intimation to discuss the pending payment.`,
              hi: `यदि मैं अपने लोन की EMI या बकाया राशि समय पर जमा नहीं करता/करती हूँ, तो ${lender} के अधिकृत कर्मचारी या रिकवरी प्रतिनिधि मेरे द्वारा दिए गए घर के पते या ऑफिस के पते पर भुगतान के संबंध में बात करने के लिए बिना पहले से सूचना दिए आ सकते हैं।`
            },
            {
              type: 'section',
              en: '2. Phone Calls',
              hi: '2. फोन कॉल'
            },
            {
              type: 'p',
              en: 'I agree that the company may call or message me without prior intimation regarding my loan EMI, outstanding amount and repayment follow-ups.',
              hi: 'मैं सहमति देता/देती हूँ कि कंपनी मुझे लोन की EMI, बकाया भुगतान और रिकवरी के संबंध में बिना पहले से सूचना दिए फोन कॉल या मैसेज कर सकती है।'
            },
            {
              type: 'section',
              en: '3. Contacting References',
              hi: '3. रेफरेंस नंबर पर संपर्क'
            },
            {
              type: 'p',
              en: 'If the company is unable to contact me, it may contact the reference numbers provided by me to request assistance in reaching me or ask me to contact the company.',
              hi: 'यदि कंपनी मुझसे संपर्क नहीं कर पाती है, तो वह मेरे द्वारा दिए गए रेफरेंस नंबरों पर संपर्क करके मुझसे बात करवाने या मुझे कंपनी से संपर्क करने का अनुरोध कर सकती है।'
            },
            {
              type: 'section',
              en: '4. My Responsibility',
              hi: '4. मेरी जिम्मेदारी'
            },
            {
              type: 'p',
              en: 'I understand that timely repayment of my loan EMI is my responsibility. In case of delayed payment, the company may initiate recovery procedures as per applicable rules.',
              hi: 'मैं समझता/समझती हूँ कि लोन की EMI समय पर जमा करना मेरी जिम्मेदारी है। भुगतान में देरी होने पर कंपनी नियमानुसार रिकवरी की प्रक्रिया कर सकती है।'
            },
            {
              type: 'section',
              en: '5. Declaration',
              hi: '5. सहमति'
            },
            {
              type: 'p',
              en: 'I have read and understood all the above points. I voluntarily accept and agree to this consent.',
              hi: 'मैंने ऊपर दी गई सभी बातें पढ़ और समझ ली हैं। मैं अपनी इच्छा से इस सहमति पत्र को स्वीकार करता/करती हूँ।'
            }
          ]
        }
      ];

      return { agreementBlocks, scheduleTableRows, bankRows, kfsPart1Rows, kfsPart2Rows, aprRows, annexSections };
    }

    function renderBlocksHtml(blocks, isBilingual) {
      return blocks.map((b) => {
        const hiHtml = isBilingual && b.hi ? `<span class="doc-hi">${esc(b.hi).replace(/\n/g, '<br/>')}</span>` : '';
        if (b.type === 'title') {
          return `<div class="doc-title">${esc(b.en)}</div>`;
        }
        if (b.type === 'subtitle') {
          return `<div class="doc-subtitle">${esc(b.en)}</div>`;
        }
        if (b.type === 'centerBold') {
          return `<p class="doc-p" style="text-align:center; font-weight:700;">${esc(b.en)}</p>`;
        }
        if (b.type === 'section') {
          return `<div class="doc-section-title">${esc(b.en)}${hiHtml}</div>`;
        }
        if (b.type === 'p') {
          return `<div class="doc-p">${esc(b.en).replace(/\n/g, '<br/>')}${hiHtml}</div>`;
        }
        if (b.type === 'clause') {
          return `<div class="doc-clause-row"><strong class="clause-num">${esc(b.num)}</strong> ${esc(b.en)}${hiHtml}</div>`;
        }
        if (b.type === 'def') {
          return `<div class="doc-def-item">${esc(b.en)}${hiHtml}</div>`;
        }
        if (b.type === 'sublist') {
          return `<ul class="doc-sublist">${b.items.map((it) => `<li>${esc(it.en)}${isBilingual && it.hi ? `<span class="doc-hi">${esc(it.hi)}</span>` : ''}</li>`).join('')}</ul>`;
        }
        if (b.type === 'grievanceBox') {
          return `<div class="grievance-box">${b.lines.map((l, idx) => idx === 0 ? `<strong>${esc(l)}</strong>` : esc(l)).join('<br/>')}</div>`;
        }
        if (b.type === 'stamp') {
          return `<div class="stamp-box">${esc(b.en)}</div>`;
        }
        if (b.type === 'table') {
          return `
            <table class="doc-table">
              <thead><tr>${b.head.map((h) => `<th>${esc(h)}</th>`).join('')}</tr></thead>
              <tbody>${b.body.map((row) => `<tr>${row.map((c) => `<td>${esc(c)}</td>`).join('')}</tr>`).join('')}</tbody>
            </table>
          `;
        }
        return '';
      }).join('');
    }

    function renderPreview() {
      const d = readFormData();
      const sched = computeSchedule(d);
      const isBilingual = d.languageMode === 'bilingual';
      const content = buildAgreementContent(d, sched);

      $('sumEmi').textContent = `Rs. ${fmtMoney(sched.emi2)}`;
      $('sumNet').textContent = `Rs. ${fmtMoney(d.netDisbursedAmount)}`;
      $('sumPayable').textContent = `Rs. ${fmtMoney(d.totalPayableAmount)}`;
      $('previewMeta').textContent = `${sched.rows.length} installments (${d.repaymentFreq}) • ${d.interestCalcMode !== 'schedule' ? `Flat Interest (Eq. Reducing ${sched.equivalentReducingRate}% p.a.)` : 'Reducing'} • A4 Format`;

      const watermarkHtml = d.showWatermarkToggle
        ? `<img class="doc-watermark" src="${LOGO_DATA_URI}" alt="" />`
        : '';

      const regAddrHtml = d.registeredAddress
        ? `<div><strong>Registered Office:</strong> ${esc(d.registeredAddress)}</div>`
        : '';

      const letterheadHtml = d.showLogoToggle
        ? `
          <div class="doc-letterhead">
            <div class="lh-brand">
              <img src="${LOGO_DATA_URI}" alt="Waqt Finance Logo" />
              <div>
                <div class="lh-brand-name">${esc(d.brandTitle)}</div>
                <div class="lh-brand-sub">
                  <div><strong>Corporate Office:</strong> ${esc(d.companyAddress)}</div>
                  ${regAddrHtml}
                </div>
              </div>
            </div>
            <div class="lh-right">
              <div><strong>Phone:</strong> ${esc(d.supportPhone)}</div>
              <div><strong>Email:</strong> ${esc(d.companyEmail)}</div>
            </div>
          </div>
        `
        : '';

      const scheduleRowsHtml = sched.rows.map((r) => `
        <tr>
          <td>${r.no}</td>
          <td>${esc(r.date)}</td>
          <td>${esc(r.outstanding)}</td>
          <td>${esc(r.principal)}</td>
          <td>${esc(r.interest)}</td>
          <td>${esc(r.installment)}</td>
        </tr>
      `).join('');

      const bankTableHtml = content.bankRows.length
        ? `
          <div class="doc-section-title">DISBURSEMENT BANK DETAILS</div>
          <table class="doc-table kv-table">
            <tbody>${content.bankRows.map(([k, v]) => `<tr><td>${esc(k)}</td><td>${esc(v)}</td></tr>`).join('')}</tbody>
          </table>
        `
        : '';

      const hasImagesPage = uploadedImages.length > 0;

      const annexHtml = content.annexSections.map((sec, idx) => `
        <div class="letter-page ${(idx < content.annexSections.length - 1 || hasImagesPage) ? 'page-break' : ''}">
          ${watermarkHtml}
          <div class="doc-title" style="font-size:13.5pt;">${esc(sec.title)}</div>
          ${isBilingual && sec.titleHi ? `<div class="doc-hi" style="text-align:center; font-size:10.5pt; font-weight:700; margin-top:-5px; margin-bottom:10px;">${esc(sec.titleHi)}</div>` : ''}
          ${renderBlocksHtml(sec.blocks, isBilingual)}
          <div class="doc-page-footer">
            <span>${esc(d.companyName)} &bull; ${esc(sec.title)}</span>
            <span></span>
          </div>
        </div>
      `).join('');

      const imagesPageHtml = hasImagesPage
        ? `
          <div class="letter-page">
            ${watermarkHtml}
            <div class="doc-title" style="font-size:13.5pt;">${esc(d.imagesSectionTitle)}</div>
            <div class="doc-p">
              <strong>Borrower:</strong> ${esc(d.applicantName || '-')}${d.businessName ? ` &nbsp;|&nbsp; <strong>Business:</strong> ${esc(d.businessName)}` : ''}${d.businessAddress ? `<br/><strong>Premises Address:</strong> ${esc(d.businessAddress)}` : ''}
            </div>
            <div class="photo-grid">
              ${uploadedImages.map((img, i) => `
                <div class="photo-card">
                  <img src="${esc(img.dataUrl)}" alt="${esc(img.caption || ('Photo ' + (i + 1)))}" />
                  <div class="photo-caption">${i + 1}. ${esc(img.caption || ('Shop / Premises Photo ' + (i + 1)))}</div>
                </div>
              `).join('')}
            </div>
            <div class="doc-page-footer">
              <span>${esc(d.companyName)} &bull; ${esc(d.imagesSectionTitle)}</span>
              <span></span>
            </div>
          </div>
        `
        : '';

      const html = `
        <div class="letter-page page-break">
          ${watermarkHtml}
          ${letterheadHtml}
          ${renderBlocksHtml(content.agreementBlocks, isBilingual)}
          <div class="doc-page-footer">
            <span>${esc(d.companyName)} &bull; Loan Agreement</span>
            <span></span>
          </div>
        </div>

        <div class="letter-page page-break">
          ${watermarkHtml}
          <div class="doc-title">SCHEDULE &amp; KEY FACT STATEMENT</div>
          <div class="doc-subtitle">SCHEDULE</div>
          <table class="doc-table">
            <thead><tr><th style="width:8%;">No.</th><th style="width:32%;">Particulars</th><th>Details</th></tr></thead>
            <tbody>${content.scheduleTableRows.map((r) => `<tr><td>${esc(r[0])}</td><td><strong>${esc(r[1])}</strong></td><td>${esc(r[2])}</td></tr>`).join('')}</tbody>
          </table>
          ${bankTableHtml}

          <div class="doc-subtitle">Key Fact Statement &mdash; PART 1</div>
          <table class="doc-table">
            <thead><tr><th style="width:10%;">Sr.no.</th><th style="width:45%;">Parameter</th><th>Details</th></tr></thead>
            <tbody>${content.kfsPart1Rows.map((r) => `<tr><td><strong>${esc(r[0])}</strong></td><td>${esc(r[1])}</td><td>${esc(r[2])}</td></tr>`).join('')}</tbody>
          </table>

          <div class="doc-subtitle">Key Fact Statement &mdash; PART 2</div>
          <table class="doc-table">
            <thead><tr><th style="width:10%;">Sr.no.</th><th style="width:45%;">Parameter</th><th>Details</th></tr></thead>
            <tbody>${content.kfsPart2Rows.map((r) => `<tr><td><strong>${esc(r[0])}</strong></td><td>${esc(r[1])}</td><td>${esc(r[2])}</td></tr>`).join('')}</tbody>
          </table>
          <div class="doc-page-footer">
            <span>${esc(d.companyName)} &bull; Schedule &amp; Key Fact Statement</span>
            <span></span>
          </div>
        </div>

        <div class="letter-page page-break">
          ${watermarkHtml}
          <div class="doc-title">REPAYMENT SCHEDULE</div>
          <table class="doc-table schedule-table">
            <thead>
              <tr>
                <th>Inst. No.</th>
                <th>Installment Date</th>
                <th>Principal O/S (Rs.)</th>
                <th>Principal (Rs.)</th>
                <th>Interest (Rs.)</th>
                <th>Installment Amount (Rs.)</th>
              </tr>
            </thead>
            <tbody>${scheduleRowsHtml}</tbody>
          </table>
          <div class="doc-p">
            <strong>Note:</strong> All the aforesaid fees and charges are exclusive of applicable taxes, duties, levies, surcharges and cess as may be applicable from time to time. All charges not mentioned hereinabove shall be referred from the Sanction Letter. Sanction Letter shall be treated as part and parcel of this Agreement.
          </div>
          <div class="doc-page-footer">
            <span>${esc(d.companyName)} &bull; Repayment Schedule</span>
            <span></span>
          </div>
        </div>

        <div class="letter-page page-break">
          ${watermarkHtml}
          <div class="doc-title">COMPUTATION OF APR</div>
          <table class="doc-table">
            <thead><tr><th style="width:10%;">Sr.no.</th><th style="width:52%;">Parameter</th><th>Details</th></tr></thead>
            <tbody>${content.aprRows.map((r) => `<tr><td><strong>${esc(r[0])}</strong></td><td>${esc(r[1])}</td><td>${esc(r[2])}</td></tr>`).join('')}</tbody>
          </table>
          <div class="doc-page-footer">
            <span>${esc(d.companyName)} &bull; Computation of APR</span>
            <span></span>
          </div>
        </div>

        ${annexHtml}
        ${imagesPageHtml}
      `;

      $('letterPreview').innerHTML = html;
    }

    function downloadVectorPdf() {
      if (!window.jspdf || !window.jspdf.jsPDF) {
        showToast('PDF library offline — opening Print / Save as PDF instead.');
        window.print();
        return;
      }

      const d = readFormData();
      const sched = computeSchedule(d);
      const content = buildAgreementContent(d, sched);
      const { jsPDF } = window.jspdf;
      const doc = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
      const pageW = doc.internal.pageSize.getWidth();
      const pageH = doc.internal.pageSize.getHeight();
      const marginL = 14;
      const marginR = 14;
      const contentW = pageW - marginL - marginR;
      let y = 14;

      function drawWatermarkOnCurrentPage() {
        if (!d.showWatermarkToggle) return;
        try {
          doc.saveGraphicsState();
          doc.setGState(new doc.GState({ opacity: 0.045 }));
          doc.addImage(LOGO_DATA_URI, 'PNG', (pageW - 96) / 2, (pageH - 96) / 2, 96, 96);
          doc.restoreGraphicsState();
        } catch (e) {}
      }

      function addNewPage() {
        doc.addPage();
        drawWatermarkOnCurrentPage();
        y = 14;
      }

      function ensureSpace(neededMm) {
        if (y + neededMm > pageH - 22) {
          addNewPage();
        }
      }

      function writeWrapped(text, x, lineH, fontSize, bold = false, maxW = contentW, align = 'left') {
        doc.setFont('helvetica', bold ? 'bold' : 'normal');
        doc.setFontSize(fontSize);
        const paras = String(text).split('\n');
        for (const para of paras) {
          const lines = doc.splitTextToSize(para, maxW);
          for (const line of lines) {
            ensureSpace(lineH);
            doc.text(line, align === 'center' ? pageW / 2 : x, y, align === 'center' ? { align: 'center' } : undefined);
            y += lineH;
          }
        }
      }

      function renderTablePdf(head, body, colStyles = {}) {
        doc.autoTable({
          startY: y,
          margin: { top: 14, bottom: 22, left: marginL, right: marginR },
          theme: 'grid',
          rowPageBreak: 'avoid',
          didDrawPage: (hookData) => {
            if (hookData.pageNumber > 1) drawWatermarkOnCurrentPage();
          },
          styles: {
            font: 'helvetica',
            fontSize: 8.2,
            textColor: [15, 23, 42],
            lineColor: [71, 85, 105],
            lineWidth: 0.25,
            fillColor: false,
            cellPadding: { top: 1.2, right: 2.2, bottom: 1.2, left: 2.2 }
          },
          headStyles: {
            fillColor: [232, 240, 254],
            textColor: [12, 26, 48],
            fontStyle: 'bold',
            lineColor: [71, 85, 105],
            lineWidth: 0.25
          },
          columnStyles: colStyles,
          head: head ? [head] : undefined,
          body
        });
        y = doc.lastAutoTable.finalY + 4.0;
      }

      function renderBlocksPdf(blocks) {
        for (const b of blocks) {
          doc.setTextColor(15, 23, 42);
          if (b.type === 'title') {
            ensureSpace(10);
            doc.setTextColor(12, 26, 48);
            writeWrapped(b.en, pageW / 2, 5.5, 13.5, true, contentW, 'center');
            y += 2;
          } else if (b.type === 'subtitle') {
            ensureSpace(9);
            doc.setTextColor(12, 26, 48);
            writeWrapped(b.en, pageW / 2, 5.0, 11.0, true, contentW, 'center');
            y += 1.5;
          } else if (b.type === 'centerBold') {
            writeWrapped(b.en, pageW / 2, 4.2, 9.2, true, contentW, 'center');
            y += 1.2;
          } else if (b.type === 'section') {
            ensureSpace(8);
            y += 1.5;
            doc.setTextColor(12, 26, 48);
            writeWrapped(b.en, marginL, 4.3, 9.8, true);
            y += 1;
          } else if (b.type === 'p' || b.type === 'def') {
            writeWrapped(b.en, marginL, 3.85, 8.8, false);
            y += 1.4;
          } else if (b.type === 'clause') {
            writeWrapped(`${b.num} ${b.en}`, marginL, 3.85, 8.8, false);
            y += 1.2;
          } else if (b.type === 'sublist') {
            for (const it of b.items) {
              writeWrapped(it.en, marginL + 4, 3.8, 8.6, false, contentW - 4);
              y += 0.8;
            }
            y += 1;
          } else if (b.type === 'grievanceBox') {
            ensureSpace(22);
            doc.setFillColor(248, 250, 252);
            doc.setDrawColor(203, 213, 225);
            const lines = b.lines.flatMap((l) => doc.splitTextToSize(l, contentW - 8));
            const bh = lines.length * 4.0 + 4;
            doc.rect(marginL, y, contentW, bh, 'FD');
            y += 4;
            for (const l of lines) {
              doc.setFont('helvetica', 'normal');
              doc.setFontSize(8.5);
              doc.text(l, marginL + 3.5, y);
              y += 4.0;
            }
            y += 3;
          } else if (b.type === 'stamp') {
            ensureSpace(14);
            doc.setDrawColor(71, 85, 105);
            doc.rect(marginL, y, 68, 11);
            doc.setFont('helvetica', 'bold');
            doc.setFontSize(8.0);
            doc.text(b.en, marginL + 3, y + 6.8);
            y += 14;
          } else if (b.type === 'table') {
            renderTablePdf(b.head, b.body);
          }
        }
      }

      // Page 1 Letterhead
      drawWatermarkOnCurrentPage();
      if (d.showLogoToggle) {
        try { doc.addImage(LOGO_DATA_URI, 'PNG', marginL, 9.5, 16.5, 16.5); } catch (e) {}
        doc.setFont('helvetica', 'bold');
        doc.setFontSize(13.2);
        doc.setTextColor(24, 82, 156);
        doc.text(d.brandTitle, marginL + 19.5, 14.8);
        doc.setFont('helvetica', 'normal');
        doc.setFontSize(7.5);
        doc.setTextColor(71, 85, 105);
        let addrY = 19.3;
        for (const l of doc.splitTextToSize(`Corporate Office: ${d.companyAddress}`, 104)) {
          doc.text(l, marginL + 19.5, addrY);
          addrY += 3.5;
        }
        if (d.registeredAddress) {
          for (const l of doc.splitTextToSize(`Registered Office: ${d.registeredAddress}`, 104)) {
            doc.text(l, marginL + 19.5, addrY);
            addrY += 3.5;
          }
        }
        doc.setFontSize(8.0);
        doc.setTextColor(51, 65, 85);
        doc.text(`Phone: ${d.supportPhone}`, pageW - marginR, 14.8, { align: 'right' });
        doc.text(`Email: ${d.companyEmail}`, pageW - marginR, 19.5, { align: 'right' });
        const dividerY = Math.max(28.0, addrY + 1.2);
        doc.setDrawColor(24, 82, 156);
        doc.setLineWidth(0.55);
        doc.line(marginL, dividerY, pageW - marginR, dividerY);
        y = dividerY + 5.8;
      }

      renderBlocksPdf(content.agreementBlocks);

      // Schedule & KFS Page
      addNewPage();
      doc.setTextColor(12, 26, 48);
      writeWrapped('SCHEDULE & KEY FACT STATEMENT', pageW / 2, 5.5, 13.5, true, contentW, 'center');
      y += 2;
      writeWrapped('SCHEDULE', pageW / 2, 5.0, 10.8, true, contentW, 'center');
      renderTablePdf(['No.', 'Particulars', 'Details'], content.scheduleTableRows, {
        0: { cellWidth: contentW * 0.09, halign: 'center', fontStyle: 'bold' },
        1: { cellWidth: contentW * 0.31, fontStyle: 'bold', fillColor: [248, 250, 252] },
        2: { cellWidth: contentW * 0.60 }
      });

      if (content.bankRows.length) {
        ensureSpace(14);
        writeWrapped('DISBURSEMENT BANK DETAILS', marginL, 4.5, 9.8, true);
        renderTablePdf(null, content.bankRows, {
          0: { cellWidth: contentW * 0.34, fontStyle: 'bold', fillColor: [248, 250, 252] },
          1: { cellWidth: contentW * 0.66 }
        });
      }

      ensureSpace(16);
      writeWrapped('Key Fact Statement - PART 1', pageW / 2, 5.0, 10.8, true, contentW, 'center');
      renderTablePdf(['Sr.no.', 'Parameter', 'Details'], content.kfsPart1Rows, {
        0: { cellWidth: contentW * 0.10, halign: 'center', fontStyle: 'bold' },
        1: { cellWidth: contentW * 0.45 },
        2: { cellWidth: contentW * 0.45 }
      });

      ensureSpace(16);
      writeWrapped('Key Fact Statement - PART 2', pageW / 2, 5.0, 10.8, true, contentW, 'center');
      renderTablePdf(['Sr.no.', 'Parameter', 'Details'], content.kfsPart2Rows, {
        0: { cellWidth: contentW * 0.10, halign: 'center', fontStyle: 'bold' },
        1: { cellWidth: contentW * 0.45 },
        2: { cellWidth: contentW * 0.45 }
      });

      // Repayment Schedule Page
      addNewPage();
      doc.setTextColor(12, 26, 48);
      writeWrapped('REPAYMENT SCHEDULE', pageW / 2, 5.5, 13.0, true, contentW, 'center');
      y += 1.5;
      doc.autoTable({
        startY: y,
        margin: { top: 14, bottom: 22, left: marginL, right: marginR },
        theme: 'grid',
        showHead: 'everyPage',
        didDrawPage: (hookData) => {
          if (hookData.pageNumber > 1) drawWatermarkOnCurrentPage();
        },
        styles: {
          font: 'helvetica',
          fontSize: 8.1,
          textColor: [15, 23, 42],
          lineColor: [100, 116, 139],
          lineWidth: 0.22,
          fillColor: false,
          cellPadding: { top: 0.9, right: 2.0, bottom: 0.9, left: 2.0 }
        },
        alternateRowStyles: { fillColor: [248, 250, 252] },
        headStyles: { fillColor: [24, 82, 156], textColor: [255, 255, 255], fontStyle: 'bold' },
        columnStyles: {
          0: { halign: 'center' },
          1: { halign: 'left' },
          2: { halign: 'right' },
          3: { halign: 'right' },
          4: { halign: 'right' },
          5: { halign: 'right' }
        },
        head: [['Inst. No.', 'Installment Date', 'Principal O/S (Rs.)', 'Principal (Rs.)', 'Interest (Rs.)', 'Installment Amount (Rs.)']],
        body: sched.rows.map((r) => [String(r.no), r.date, r.outstanding, r.principal, r.interest, r.installment])
      });
      y = doc.lastAutoTable.finalY + 4;
      writeWrapped(
        'Note: All the aforesaid fees and charges are exclusive of applicable taxes, duties, levies, surcharges and cess as may be applicable from time to time. All charges not mentioned hereinabove shall be referred from the Sanction Letter. Sanction Letter shall be treated as part and parcel of this Agreement.',
        marginL, 3.8, 8.5, false
      );

      // Computation of APR Page
      addNewPage();
      doc.setTextColor(12, 26, 48);
      writeWrapped('COMPUTATION OF APR', pageW / 2, 5.5, 13.0, true, contentW, 'center');
      y += 2;
      renderTablePdf(['Sr.no.', 'Parameter', 'Details'], content.aprRows, {
        0: { cellWidth: contentW * 0.10, halign: 'center', fontStyle: 'bold' },
        1: { cellWidth: contentW * 0.52 },
        2: { cellWidth: contentW * 0.38 }
      });

      // Annexures
      for (const sec of content.annexSections) {
        addNewPage();
        doc.setTextColor(12, 26, 48);
        writeWrapped(sec.title, pageW / 2, 5.5, 12.8, true, contentW, 'center');
        y += 2;
        renderBlocksPdf(sec.blocks);
      }

      // Last Page: Shop / Premises Photographs (if uploaded)
      if (uploadedImages.length > 0) {
        addNewPage();
        doc.setTextColor(12, 26, 48);
        writeWrapped(d.imagesSectionTitle || 'SHOP / BUSINESS PREMISES PHOTOGRAPHS', pageW / 2, 5.5, 12.8, true, contentW, 'center');
        y += 2;
        doc.setTextColor(15, 23, 42);
        const subInfo = `Borrower: ${d.applicantName || '-'}${d.businessName ? ' | Business: ' + d.businessName : ''}${d.businessAddress ? '\nPremises Address: ' + d.businessAddress : ''}`;
        writeWrapped(subInfo, marginL, 4.0, 8.8, false);
        y += 3;

        const gap = 6;
        const cellW = (contentW - gap) / 2;
        const imgBoxH = 78;
        const cardH = imgBoxH + 12;

        for (let i = 0; i < uploadedImages.length; i += 2) {
          if (y + cardH > pageH - 22) {
            addNewPage();
          }
          for (let col = 0; col < 2 && i + col < uploadedImages.length; col++) {
            const img = uploadedImages[i + col];
            const cx = marginL + col * (cellW + gap);
            doc.setDrawColor(203, 213, 225);
            doc.setFillColor(250, 250, 250);
            doc.rect(cx, y, cellW, cardH, 'FD');

            const pad = 2.5;
            const maxW = cellW - pad * 2;
            const maxH = imgBoxH - pad * 2;
            const iw = Number(img.width) || 4;
            const ih = Number(img.height) || 3;
            const ratio = Math.min(maxW / iw, maxH / ih);
            const drawW = iw * ratio;
            const drawH = ih * ratio;
            const ix = cx + (cellW - drawW) / 2;
            const iy = y + pad + (maxH - drawH) / 2;

            try {
              const fmt = img.dataUrl.startsWith('data:image/png') ? 'PNG' : 'JPEG';
              doc.addImage(img.dataUrl, fmt, ix, iy, drawW, drawH);
            } catch (e) {}

            const cap = `${i + col + 1}. ${img.caption || ('Shop / Premises Photo ' + (i + col + 1))}`;
            doc.setFont('helvetica', 'bold');
            doc.setFontSize(8.2);
            doc.setTextColor(12, 26, 48);
            const capLines = doc.splitTextToSize(cap, cellW - 6);
            doc.text(capLines.slice(0, 2), cx + cellW / 2, y + imgBoxH + 4.5, { align: 'center' });
          }
          y += cardH + 5;
        }
      }

      // Page footers on every page
      const totalPages = doc.internal.getNumberOfPages();
      for (let p = 1; p <= totalPages; p++) {
        doc.setPage(p);
        doc.setDrawColor(226, 232, 240);
        doc.setLineWidth(0.25);
        doc.line(marginL, pageH - 11.5, pageW - marginR, pageH - 11.5);
        doc.setFont('helvetica', 'normal');
        doc.setFontSize(7.5);
        doc.setTextColor(100, 116, 139);
        doc.text(`${d.companyName} | Loan Agreement`, marginL, pageH - 7.5);
        doc.text(`Page ${p} of ${totalPages}`, pageW - marginR, pageH - 7.5, { align: 'right' });
      }

      const safeName = (d.applicantName || 'Borrower').replace(/[^a-z0-9]+/gi, '_').replace(/^_|_$/g, '');
      const safeApp = (d.loanAppNo || 'Loan').replace(/[^a-z0-9]+/gi, '_').replace(/^_|_$/g, '');
      doc.save(`Loan_Agreement_${safeName}_${safeApp}.pdf`);
      showToast(
        d.languageMode === 'bilingual'
          ? 'English Vector PDF downloaded! (Bilingual Hindi+English PDF ke liye Print / Save PDF use karein)'
          : 'Loan Agreement PDF downloaded!'
      );
    }

    function renderUploadedImagesList() {
      const list = $('uploadedImagesList');
      if (!list) return;
      if (!uploadedImages.length) {
        list.innerHTML = '<div style="font-size:11.5px; color:#64748b; text-align:center; padding:4px;">No images uploaded yet.</div>';
        return;
      }
      list.innerHTML = uploadedImages.map((img, idx) => `
        <div class="uploaded-item">
          <img src="${esc(img.dataUrl)}" alt="Photo ${idx + 1}" />
          <input type="text" value="${esc(img.caption)}" placeholder="Photo caption (e.g. Shop Front)" data-img-caption-idx="${idx}" />
          <button type="button" class="btn-mini" data-img-remove-idx="${idx}" title="Remove photo" style="color:#dc2626;">&times;</button>
        </div>
      `).join('');

      list.querySelectorAll('input[data-img-caption-idx]').forEach((inp) => {
        inp.addEventListener('input', (e) => {
          const i = Number(e.target.getAttribute('data-img-caption-idx'));
          if (uploadedImages[i]) {
            uploadedImages[i].caption = e.target.value;
            renderPreview();
          }
        });
      });

      list.querySelectorAll('button[data-img-remove-idx]').forEach((btn) => {
        btn.addEventListener('click', (e) => {
          const i = Number(e.target.getAttribute('data-img-remove-idx'));
          uploadedImages.splice(i, 1);
          renderUploadedImagesList();
          renderPreview();
        });
      });
    }

    function compressImageFile(file, indexOffset) {
      return new Promise((resolve) => {
        const reader = new FileReader();
        reader.onload = () => {
          const rawUrl = reader.result;
          const img = new Image();
          img.onload = () => {
            const maxDim = 1200;
            let w = img.naturalWidth || 800;
            let h = img.naturalHeight || 600;
            if (w > maxDim || h > maxDim) {
              const s = maxDim / Math.max(w, h);
              w = Math.round(w * s);
              h = Math.round(h * s);
            }
            let outUrl = rawUrl;
            try {
              const canvas = document.createElement('canvas');
              canvas.width = w;
              canvas.height = h;
              const ctx = canvas.getContext('2d');
              ctx.fillStyle = '#ffffff';
              ctx.fillRect(0, 0, w, h);
              ctx.drawImage(img, 0, 0, w, h);
              outUrl = canvas.toDataURL('image/jpeg', 0.85);
            } catch (e) {}
            const baseName = String(file.name || '').replace(/\.[^.]+$/, '').replace(/[_-]+/g, ' ').trim();
            resolve({
              caption: baseName || `Shop / Premises Photo ${indexOffset + 1}`,
              dataUrl: outUrl,
              width: w,
              height: h
            });
          };
          img.onerror = () => resolve(null);
          img.src = rawUrl;
        };
        reader.onerror = () => resolve(null);
        reader.readAsDataURL(file);
      });
    }

    function applyFormData(data, keepOverrides = false) {
      const merged = { ...SAMPLE_DATA, ...data, gstPercent: FIXED_GST_PERCENT };
      for (const [k, v] of Object.entries(merged)) {
        const el = $(k);
        if (!el) continue;
        if (el.type === 'checkbox') el.checked = Boolean(v);
        else el.value = v;
      }
      if (Array.isArray(data.uploadedImages)) {
        uploadedImages = data.uploadedImages.map((x) => ({ ...x }));
      }
      renderUploadedImagesList();
      const pfAmt = parseFloat($('processingFee').value) || 0;
      $('gstPercent').value = FIXED_GST_PERCENT;
      $('gstAmount').value = trimNum(round2((pfAmt * FIXED_GST_PERCENT) / 100));
      if (!keepOverrides) {
        manualKfsOverrides = {
          totalInterestCharge: false,
          netDisbursedAmount: false,
          totalPayableAmount: false,
          kfsInstallmentAmount: false
        };
      }
      renderPreview();
    }

    function toggleCard(headerEl) {
      headerEl.closest('.form-card').classList.toggle('collapsed');
    }

    function showToast(msg) {
      const t = $('toast');
      t.textContent = msg;
      t.classList.add('show');
      clearTimeout(t._timer);
      t._timer = setTimeout(() => t.classList.remove('show'), 3200);
    }

    function getDrafts() {
      try {
        return JSON.parse(localStorage.getItem(DRAFTS_KEY) || '[]');
      } catch {
        return [];
      }
    }

    function refreshDraftSelect() {
      const drafts = getDrafts();
      const sel = $('savedDraftsSelect');
      sel.innerHTML = `<option value="">-- Saved Agreements (${drafts.length}) --</option>` +
        drafts.map((d, idx) => `<option value="${idx}">${esc(d.applicantName || 'Unnamed')} — ${esc(d.loanAppNo || 'No ID')} (Rs.${esc(d.loanAmount)})</option>`).join('');
    }

    // Bind live input listeners
    Object.keys(SAMPLE_DATA).forEach((id) => {
      const el = $(id);
      if (!el) return;
      const evt = (el.type === 'checkbox' || el.tagName === 'SELECT') ? 'change' : 'input';
      el.addEventListener(evt, () => {
        if (id === 'totalInterestCharge') manualKfsOverrides.totalInterestCharge = true;
        if (id === 'netDisbursedAmount') manualKfsOverrides.netDisbursedAmount = true;
        if (id === 'totalPayableAmount') manualKfsOverrides.totalPayableAmount = true;
        if (id === 'kfsInstallmentAmount') manualKfsOverrides.kfsInstallmentAmount = true;
        if (id === 'interestCalcMode') manualKfsOverrides.totalInterestCharge = ($('interestCalcMode').value === 'manual');
        if (id === 'numInstallments') autoSyncInstallments = false;
        syncDerivedFields(id);
        renderPreview();
      });
    });

    function todayFormatted() {
      const now = new Date();
      return `${String(now.getDate()).padStart(2, '0')}/${String(now.getMonth() + 1).padStart(2, '0')}/${now.getFullYear()}`;
    }

    $('btnGenAppNo').addEventListener('click', () => {
      const rand = String(Math.floor(100000000000 + Math.random() * 900000000000));
      $('loanAppNo').value = rand;
      renderPreview();
      showToast(`Generated App No: ${rand}`);
    });

    $('btnTodayDate').addEventListener('click', () => {
      $('agreementDate').value = todayFormatted();
      renderPreview();
    });

    $('btnTodayDisb').addEventListener('click', () => {
      $('disbursalDate').value = todayFormatted();
      renderPreview();
    });

    $('btnSameAsApplicant').addEventListener('click', () => {
      const appName = $('applicantName').value.trim();
      $('bankAccountHolder').value = appName;
      renderPreview();
      showToast(appName ? 'Account holder set to Borrower Name.' : 'Enter Borrower Name first.');
    });

    $('btnSyncInstallments').addEventListener('click', () => {
      autoSyncInstallments = true;
      $('numInstallments').value = $('tenureValue').value;
      manualKfsOverrides.kfsInstallmentAmount = false;
      syncDerivedFields('tenureValue');
      renderPreview();
      showToast('Installments synced with Tenure.');
    });

    $('btnRecalcKfs').addEventListener('click', () => {
      manualKfsOverrides = {
        totalInterestCharge: false,
        netDisbursedAmount: false,
        totalPayableAmount: false,
        kfsInstallmentAmount: false
      };
      if ($('interestCalcMode').value === 'manual') $('interestCalcMode').value = 'flat';
      syncDerivedFields('loanAmount');
      renderPreview();
      showToast('KFS amounts recalculated.');
    });

    $('btnCalcApr').addEventListener('click', () => {
      const d = readFormData();
      const sched = computeSchedule(d);
      const apr = calculateIrrApr(d.netDisbursedAmount, sched.emi2, d.numInstallments, getPeriodsPerYear(d.repaymentFreq));
      $('aprValue').value = apr > 0 ? `${apr}%` : '-';
      renderPreview();
      showToast(apr > 0 ? `Calculated APR: ${apr}%` : 'Could not compute APR from current inputs.');
    });

    $('btnResetSample').addEventListener('click', () => {
      autoSyncInstallments = true;
      manualKfsOverrides = {
        totalInterestCharge: false,
        netDisbursedAmount: false,
        totalPayableAmount: false,
        kfsInstallmentAmount: false
      };
      applyFormData(SAMPLE_DATA, true);
      showToast('Restored sample Loan Agreement.');
    });

    $('btnClearForm').addEventListener('click', () => {
      [
        'applicantName', 'applicantAddress', 'registeredMobile', 'applicantPan', 'applicantAadhaar',
        'coApplicantName', 'coApplicantAddress', 'coApplicantPan', 'coApplicantAadhaar',
        'coBorrower2Name', 'coBorrower3Name', 'businessName', 'businessAddress', 'loanAppNo',
        'bankAccountHolder', 'bankName', 'bankAccountNumber', 'bankIfsc', 'bankBranch',
        'witnessName', 'witnessAddress', 'vernacularEmployeeName', 'vernacularLanguage', 'vernacularEmployeeAddress'
      ].forEach((id) => {
        if ($(id)) $(id).value = '';
      });
      uploadedImages = [];
      renderUploadedImagesList();
      $('agreementDate').value = '-';
      $('disbursalDate').value = '-';
      $('disbursalMode').value = '-';
      $('loanAmount').value = 300000;
      $('interestCalcMode').value = 'flat';
      manualKfsOverrides = {
        totalInterestCharge: false,
        netDisbursedAmount: false,
        totalPayableAmount: false,
        kfsInstallmentAmount: false
      };
      syncDerivedFields('loanAmount');
      renderPreview();
      showToast('Cleared borrower, bank & image details.');
    });

    $('shopImagesInput').addEventListener('change', async (e) => {
      const files = Array.from(e.target.files || []);
      if (!files.length) return;
      const startLen = uploadedImages.length;
      const items = await Promise.all(files.map((f, idx) => compressImageFile(f, startLen + idx)));
      const valid = items.filter(Boolean);
      uploadedImages.push(...valid);
      e.target.value = '';
      renderUploadedImagesList();
      renderPreview();
      if (valid.length) showToast(`Added ${valid.length} image(s) to last page.`);
    });

    $('btnClearImages').addEventListener('click', () => {
      uploadedImages = [];
      renderUploadedImagesList();
      renderPreview();
      showToast('Cleared uploaded images.');
    });

    $('btnPrint').addEventListener('click', () => window.print());
    $('btnDownloadPdf').addEventListener('click', downloadVectorPdf);

    $('btnSaveDraft').addEventListener('click', () => {
      const d = { ...readFormData(), uploadedImages: uploadedImages.slice(0, 12) };
      const drafts = getDrafts();
      const existingIdx = drafts.findIndex((x) => x.loanAppNo && x.loanAppNo === d.loanAppNo);
      if (existingIdx >= 0) drafts[existingIdx] = d;
      else drafts.unshift(d);
      try {
        localStorage.setItem(DRAFTS_KEY, JSON.stringify(drafts.slice(0, 30)));
        refreshDraftSelect();
        showToast('Agreement saved locally!');
      } catch {
        const dNoImgs = readFormData();
        const draftsLite = getDrafts();
        draftsLite.unshift(dNoImgs);
        try {
          localStorage.setItem(DRAFTS_KEY, JSON.stringify(draftsLite.slice(0, 15)));
          refreshDraftSelect();
          showToast('Agreement saved locally (photos skipped due to browser storage limit).');
        } catch {
          showToast('Could not save draft: browser storage full.');
        }
      }
    });

    $('savedDraftsSelect').addEventListener('change', (e) => {
      const idx = e.target.value;
      if (idx === '') return;
      const drafts = getDrafts();
      if (drafts[idx]) {
        manualKfsOverrides = {
          totalInterestCharge: true,
          netDisbursedAmount: true,
          totalPayableAmount: true,
          kfsInstallmentAmount: true
        };
        applyFormData(drafts[idx], true);
        showToast(`Loaded ${drafts[idx].applicantName || 'saved agreement'}`);
      }
    });

    $('btnDeleteDraft').addEventListener('click', () => {
      const sel = $('savedDraftsSelect');
      const idx = sel.value;
      if (idx === '') {
        showToast('Select a saved agreement first.');
        return;
      }
      const drafts = getDrafts();
      drafts.splice(Number(idx), 1);
      localStorage.setItem(DRAFTS_KEY, JSON.stringify(drafts));
      refreshDraftSelect();
      showToast('Saved agreement deleted.');
    });

    $('tabForm').addEventListener('click', () => {
      $('tabForm').classList.add('active');
      $('tabPreview').classList.remove('active');
      $('workspace').classList.add('show-form');
      $('workspace').classList.remove('show-preview');
    });

    $('tabPreview').addEventListener('click', () => {
      $('tabPreview').classList.add('active');
      $('tabForm').classList.remove('active');
      $('workspace').classList.add('show-preview');
      $('workspace').classList.remove('show-form');
    });

    if ($('topbarLogoImg')) $('topbarLogoImg').src = LOGO_DATA_URI;
    if ($('faviconLink')) $('faviconLink').href = LOGO_DATA_URI;
    refreshDraftSelect();
    applyFormData(SAMPLE_DATA, true);
  </script>
</body>
</html>

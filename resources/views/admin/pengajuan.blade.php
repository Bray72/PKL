@extends('layout.admin')

@section('title', 'Pengajuan ITSA - Portal ITSA')

@push('styles')
<style>
    /* ===== STATUS BADGES ===== */
    .badge-selesai     { background:#ecfdf5; color:#059669; border:1px solid #a7f3d0; }
    .badge-proses      { background:#fffbeb; color:#d97706; border:1px solid #fde68a; }
    .badge-validasi    { background:#eff6ff; color:#2563eb; border:1px solid #bfdbfe; }
    .badge-perbaikan   { background:#fff7ed; color:#ea580c; border:1px solid #fed7aa; }
    .badge-dijadwalkan { background:#f5f3ff; color:#7c3aed; border:1px solid #ddd6fe; }
    .badge-default     { background:#f8fafc; color:#475569; border:1px solid #e2e8f0; }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 3px 10px;
        border-radius: 20px;
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
    }
    .status-dot {
        width: 6px; height: 6px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    /* ===== FORM SECTION ===== */
    .form-section {
        background: #fff;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 4px rgba(0,0,0,.04);
        padding: 28px 32px 32px;
        margin-bottom: 24px;
        animation: slideDown .25s ease;
    }
    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-12px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px 24px;
    }
    @media (max-width: 700px) {
        .form-grid { grid-template-columns: 1fr; }
    }

    .form-group { display: flex; flex-direction: column; gap: 6px; }
    .form-group.full { grid-column: 1 / -1; }

    .form-label {
        font-size: 12.5px;
        font-weight: 700;
        color: #1e293b;
    }
    .form-label .req { color: #e11d48; margin-left: 2px; }

    .form-control {
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 13px;
        color: #1e293b;
        background: #f8fafc;
        transition: border-color .15s, box-shadow .15s;
        font-family: 'Plus Jakarta Sans', sans-serif;
        outline: none;
    }
    .form-control:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99,102,241,.12);
        background: #fff;
    }
    .form-control::placeholder { color: #94a3b8; }
    textarea.form-control { resize: vertical; min-height: 90px; }

    /* ===== BUTTONS ===== */
    .btn-primary {
        background: #16305a;
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 11px 24px;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        transition: background .15s, transform .1s;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .btn-primary:hover  { background: #1e3a6e; }
    .btn-primary:active { transform: scale(.97); }

    .btn-secondary {
        background: transparent;
        color: #64748b;
        border: none;
        border-radius: 10px;
        padding: 11px 20px;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        transition: background .15s;
        font-family: 'Plus Jakarta Sans', sans-serif;
        display: inline-block;
    }
    .btn-secondary:hover { background: #f1f5f9; color: #334155; }

    .btn-add {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        background: #16305a;
        color: #fff;
        border: none;
        border-radius: 11px;
        padding: 10px 20px;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        text-decoration: none;
        transition: background .15s, transform .1s;
        font-family: 'Plus Jakarta Sans', sans-serif;
    }
    .btn-add:hover { background: #1e3a6e; color:#fff; }
    .btn-add:active { transform: scale(.97); }

    /* ===== TABLE ===== */
    .table-wrap { overflow-x: auto; }

    .pengajuan-table {
        width: 100%; border-collapse: collapse; font-size: 12.5px;
    }
    .pengajuan-table thead tr {
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        color: #1b365d;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .05em;
    }
    .pengajuan-table thead th { padding: 13px 16px; white-space: nowrap; text-align: center; }
    .pengajuan-table tbody tr {
        border-bottom: 1px solid #f1f5f9;
        transition: background .12s;
    }
    .pengajuan-table tbody tr:last-child { border-bottom: none; }
    .pengajuan-table tbody tr:hover { background: #f8fafc; }
    .pengajuan-table td { padding: 13px 16px; color: #334155; vertical-align: middle; text-align: center; }
    .pengajuan-table tbody tr.ajuan-row td:nth-child(4) { text-align: left; }

    .pengajuan-table tbody tr.ajuan-row { cursor: pointer; }
    .ajuan-detail { display:none; background:#fbfdff; border-bottom:1px solid #e2e8f0; }
    .ajuan-detail.is-open { display:table-row; }
    .detail-grid {
        display:grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1.3fr) minmax(190px, 220px);
        gap:28px;
        padding:24px 28px;
        min-width:0;
    }
    .detail-grid > * { min-width:0; }
    .detail-title { margin:0 0 12px; color:#1e293b; font-size:12px; font-weight:800; text-transform:uppercase; letter-spacing:.05em; display:flex; align-items:center; gap:6px; }
    .detail-label { color:#64748b; font-size:11px; font-weight:600; text-transform:uppercase; letter-spacing:.03em; display:block; margin-bottom:4px; }
    .detail-value { color:#0f172a; font-size:14px; font-weight:700; margin-bottom:14px; line-height:1.4; word-break:break-word; }
    .detail-copy { color:#475569; font-size:13px; line-height:1.6; margin:0 0 12px; word-break:break-word; }
    .detail-actions { border-left:1px solid #e2e8f0; padding-left:24px; display:flex; flex-direction:column; gap:8px; }
    .detail-action { display:inline-flex; width:100%; align-items:center; justify-content:center; gap:8px; box-sizing:border-box; padding:10px 14px; border-radius:10px; text-decoration:none; font-size:12.5px; font-weight:700; transition:.15s; }
    .detail-action.primary { background:#16305a; color:#fff; border:none; }
    .detail-action.primary:hover { background:#12243e; color:#fff; }
    .detail-action.secondary { border:1.5px solid #e2e8f0; color:#334155; background:#fff; }
    .detail-action.secondary:hover { background:#f8fafc; border-color:#cbd5e1; }
    .detail-action.danger { border:1.5px solid #fecdd3; color:#dc2626; background:#fff; }
    .detail-action.danger:hover { background:#fef2f2; border-color:#fca5a5; }
    .detail-action.success { background:#0f766e; color:#fff; border:none; }
    .detail-action.success:hover { background:#0d655e; color:#fff; }
    .temuan-pill { display:inline-flex; min-width:28px; height:28px; align-items:center; justify-content:center; border-radius:10px; background:#f1f5f9; color:#344766; font-weight:800; text-align:center; }

    /* Card styling inside detail */
    .detail-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        box-shadow: 0 1px 2px rgba(0,0,0,.03);
    }
    .doc-link-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 12px;
        background: #f8fafc;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        text-decoration: none;
        transition: all .15s ease;
    }
    .doc-link-card:hover {
        background: #eff6ff;
        border-color: #93c5fd;
        transform: translateY(-1px);
    }
    .doc-link-card:hover .doc-link-title {
        color: #1d4ed8;
    }
    .doc-link-title {
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .doc-link-badge {
        font-size: 11px;
        font-weight: 700;
        color: #2563eb;
        background: #dbeafe;
        padding: 3px 8px;
        border-radius: 6px;
        white-space: nowrap;
        flex-shrink: 0;
    }

    /* Detail tetap muat di layar tanpa horizontal scroll. */
    .ajuan-detail > td { min-width:0; overflow:hidden; }
    .detail-card, .detail-actions, .detail-copy, .detail-value { min-width:0; }

    @media (max-width: 1100px) {
        .detail-grid { grid-template-columns: minmax(0, 1fr) minmax(0, 1fr); }
        .detail-actions {
            grid-column: 1 / -1;
            border-left: 0;
            border-top: 1px solid #e2e8f0;
            padding: 20px 0 0;
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            align-items: end;
        }
        .detail-actions .detail-title { grid-column: 1 / -1; }
    }

    @media (max-width: 700px) {
        .detail-grid { grid-template-columns: 1fr; padding:18px 14px; gap:14px; }
        .detail-actions {
            grid-column: auto;
            grid-template-columns: 1fr;
        }
        .detail-actions .detail-title { grid-column: auto; }
        .doc-link-card { align-items:flex-start; }
        .doc-link-title { white-space:normal; overflow-wrap:anywhere; }
    }

    /* Temuan Section in Detail */
    .detail-temuan-section {
        grid-column: 1 / -1;
        border-top: 1px dashed #cbd5e1;
        margin-top: 10px;
        padding-top: 20px;
    }
    .temuan-item {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px 16px;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
    }
    .badge-sev-kritis { background:#fff1f2; color:#e11d48; border:1px solid #fecdd3; }
    .badge-sev-tinggi { background:#fff7ed; color:#ea580c; border:1px solid #fed7aa; }
    .badge-sev-sedang { background:#fffbeb; color:#d97706; border:1px solid #fde68a; }
    .badge-sev-rendah { background:#ecfdf5; color:#059669; border:1px solid #a7f3d0; }
    @media(max-width:960px){ 
        .detail-grid { grid-template-columns: 1fr; gap: 20px; }
        .detail-actions { border-left: 0; padding-left: 0; border-top: 1px solid #e2e8f0; padding-top: 20px; }
        .pengajuan-table { min-width: 850px; }
    }

    .nomor-cell  { font-weight: 700; color: #1b365d; font-size: 11.5px; text-align:center; }
    .opd-name    { font-weight: 700; color: #1e293b; font-size: 12.5px; text-align:center; }
    .date-cell   { font-size: 12px; color: #475569; font-weight: 500; text-align:center; }
    .app-name    { font-weight: 600; color: #334155; text-align:center; }

    .detail-btn {
        background: none;
        border: none;
        color: #6366f1;
        font-weight: 700;
        font-size: 12.5px;
        cursor: pointer;
        padding: 0;
        font-family: 'Plus Jakarta Sans', sans-serif;
        transition: color .12s;
    }
    .detail-btn:hover { color: #4338ca; text-decoration: underline; }

    /* ===== SEARCH BAR ===== */
    .search-wrap { position: relative; width: 240px; }
    @media (max-width: 600px) { .search-wrap { width: 100%; } }
    .search-input {
        width: 100%;
        padding: 9px 14px 9px 36px;
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        font-size: 12.5px;
        background: #f8fafc;
        color: #1e293b;
        font-family: 'Plus Jakarta Sans', sans-serif;
        outline: none;
        transition: border-color .15s;
    }
    .search-input:focus { border-color: #6366f1; background: #fff; }
    .search-input::placeholder { color: #94a3b8; }
    .search-icon {
        position: absolute; left: 11px; top: 50%;
        transform: translateY(-50%);
        color: #94a3b8; pointer-events: none;
    }

    /* ===== ALERTS ===== */
    .alert-success {
        background: #ecfdf5;
        border: 1px solid #a7f3d0;
        color: #065f46;
        border-radius: 12px;
        padding: 12px 18px;
        font-size: 13px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 20px;
    }
    .alert-error {
        background: #fff1f2;
        border: 1px solid #fecdd3;
        color: #9f1239;
        border-radius: 12px;
        padding: 12px 18px;
        font-size: 13px;
        font-weight: 600;
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 18px;
    }

    /* ===== PAGINATION ===== */
    .pagination-wrap {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 14px 20px 16px;
        font-size: 12px;
        color: #64748b;
        flex-wrap: wrap;
        gap: 10px;
        border-top: 1px solid #f1f5f9;
    }
    .pagination-links { display: flex; gap: 4px; }
    .pagination-links a,
    .pagination-links span {
        padding: 5px 11px;
        border-radius: 8px;
        border: 1px solid #e2e8f0;
        color: #475569;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        transition: background .12s;
    }
    .pagination-links a:hover { background: #f1f5f9; }
    .pagination-links span.active-pg { background: #16305a; color: #fff; border-color: #16305a; }
    .pagination-links span.disabled-pg { color: #cbd5e1; cursor: default; }

    /* ===== EMPTY STATE ===== */
    .empty-state {
        text-align: center;
        padding: 48px 20px;
    }
    .empty-state p { font-size: 13.5px; color: #64748b; font-weight: 600; margin: 12px 0 4px; }
    .empty-state span { font-size: 12px; color: #94a3b8; }

    /* ===== INFO ROW ===== */
    .info-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #f0f9ff;
        border: 1px solid #bae6fd;
        color: #0369a1;
        border-radius: 8px;
        padding: 6px 14px;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 20px;
    }
</style>
@endpush

@section('content')
<div style="max-width: 1100px; margin: 0 auto;">

    {{-- ===== HEADER ===== --}}
    <div style="display:flex; align-items:flex-start; justify-content:space-between; gap:16px; margin-bottom:24px; flex-wrap:wrap;">
        <div>
            <h1 style="font-size:22px; font-weight:800; color:#1b365d; margin:0 0 4px;">Pengajuan ITSA</h1>
            <p style="font-size:13px; color:#64748b; margin:0;">Daftar semua pengajuan pengujian keamanan aplikasi</p>
        </div>

        {{-- Tombol toggle form --}}
        <a href="{{ $showForm ? route('admin.pengajuan.index') : route('admin.pengajuan.index', ['form' => 1]) }}"
           class="btn-add" id="btnTambah">
            @if($showForm)
                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                Tutup Form
            @else
                <svg width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/>
                </svg>
                 Tambah Pengajuan
            @endif
        </a>
    </div>

    {{-- ===== ALERT SUCCESS ===== --}}
    @if(session('success'))
    <div class="alert-success">
        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2"
                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        {{ session('success') }}
    </div>
    @endif

    {{-- ===== FORM TAMBAH PENGAJUAN ===== --}}
    @if($showForm || $errors->any())
    <div class="form-section" id="formSection">

        <div style="display:flex; align-items:center; gap:10px; margin-bottom:22px;">
            <div style="width:36px;height:36px;background:#eef2ff;border-radius:10px;display:flex;align-items:center;justify-content:center;">
                <svg width="18" height="18" fill="none" stroke="#6366f1" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div>
                <h2 style="font-size:15px; font-weight:800; color:#1b365d; margin:0;">Form Pengajuan ITSA Baru</h2>
                <p style="font-size:11.5px; color:#94a3b8; margin:0;">Isi data aplikasi yang akan diajukan untuk pengujian keamanan</p>
            </div>
        </div>

        {{-- Validation errors --}}
        @if($errors->any())
        <div class="alert-error">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="flex-shrink:0;margin-top:1px;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                @foreach($errors->all() as $err)
                    <div>• {{ $err }}</div>
                @endforeach
            </div>
        </div>
        @endif

        <form action="{{ route('admin.pengajuan.store') }}" method="POST" id="formPengajuan" enctype="multipart/form-data">
            @csrf

            <div class="form-grid">

                {{-- Nama Instansi / OPD --}}
                <div class="form-group">
                    <label class="form-label" for="nama_opd">
                        Nama Instansi / OPD <span class="req">*</span>
                    </label>
                    <input type="text"
                           id="nama_opd"
                           name="nama_opd"
                           class="form-control"
                           placeholder="Contoh: RS SOETOMO, Dinas Kesehatan..."
                           value="{{ old('nama_opd') }}"
                           required>
                    <span style="font-size:11px; color:#94a3b8;">Bisa diisi bebas. Tidak membuat user baru.</span>
                </div>

                {{-- Nama Aplikasi --}}
                <div class="form-group">
                    <label class="form-label" for="nama_aplikasi">
                        Nama Aplikasi <span class="req">*</span>
                    </label>
                    <input type="text"
                           id="nama_aplikasi"
                           name="nama_aplikasi"
                           class="form-control"
                           placeholder="Nama sistem/aplikasi yang diuji"
                           value="{{ old('nama_aplikasi') }}"
                           required>
                </div>

                {{-- Tujuan Assessment --}}
                <div class="form-group full">
                    <label class="form-label" for="tujuan_assessment">
                        Tujuan Assessment <span class="req">*</span>
                    </label>
                    <textarea id="tujuan_assessment"
                              name="tujuan_assessment"
                              class="form-control"
                              style="min-height:90px;"
                              placeholder="Contoh: Penetration Testing aplikasi sebelum go-live, Assessment keamanan rutin tahunan, Persiapan audit BPK..."
                              required>{{ old('tujuan_assessment') }}</textarea>
                </div>

                {{-- Tanggal Assessment --}}
                <div class="form-group">
                    <label class="form-label" for="tanggal_assessment">Tanggal Assessment</label>
                    <input type="date"
                           id="tanggal_assessment"
                           name="tanggal_assessment"
                           class="form-control"
                           value="{{ old('tanggal_assessment') }}">
                    <span style="font-size:11px; color:#94a3b8;" id="tanggal_assessment_help">Bisa diisi oleh admin ITSA setelah verifikasi</span>

                    {{-- Container Notifikasi Kuota Slot Assessment --}}
                    <div id="quotaFeedback" style="display:none; margin-top:8px; border-radius:10px; padding:10px 12px; font-size:12px; line-height:1.45;"></div>
                </div>

                {{-- Catatan --}}
                <div class="form-group">
                    <label class="form-label" for="catatan">Catatan Teknis</label>
                    <textarea id="catatan"
                              name="catatan"
                              class="form-control"
                              placeholder="Keterangan tambahan, informasi teknis, atau permintaan khusus...">{{ old('catatan') }}</textarea>
                </div>

                {{-- Upload Dokumen Pengajuan --}}
                <div class="form-group full">
                    <label class="form-label" for="dokumen">
                        Dokumen Pendukung / Surat Permohonan (Opsional)
                    </label>
                    <input type="file"
                           id="dokumen"
                           name="dokumen"
                           class="form-control"
                           accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.webp">
                    <div style="font-size:11.5px; color:#64748b; margin-top:4px;">
                        Format yang didukung: <strong>PDF, DOC, DOCX, XLS, XLSX, JPG, PNG, WEBP</strong> (Maks. 20MB)
                    </div>
                    @error('dokumen')
                        <small style="color:#e11d48;">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            {{-- Info nomor ajuan otomatis --}}
            <div class="info-pill" style="margin-top:18px; margin-bottom:0;">
                <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Nomor ajuan akan dibuat otomatis (format: ITSA-{{ date('Y') }}-XXX)
            </div>

            <div class="form-group">
                <label class="form-label">
                    Status <span class="req">*</span>
                </label>

                <select name="status" class="form-control" required>

                    <option value="Diajukan"
                        {{ old('status', 'Diajukan') == 'Diajukan' ? 'selected' : '' }}>
                        Diajukan
                    </option>

                    <option value="Proses Pengujian"
                        {{ old('status') == 'Proses Pengujian' ? 'selected' : '' }}>
                        Proses Pengujian
                    </option>

                    <option value="Dalam Perbaikan"
                        {{ old('status') == 'Dalam Perbaikan' ? 'selected' : '' }}>
                        Dalam Perbaikan
                    </option>

                    <option value="Selesai"
                        {{ old('status') == 'Selesai' ? 'selected' : '' }}>
                        Selesai
                    </option>

                </select>

                @error('status')
                    <small style="color:#e11d48;">
                        {{ $message }}
                    </small>
                @enderror
            </div>

            {{-- Actions --}}
            <div style="display:flex; align-items:center; gap:12px; margin-top:20px;">
                <button type="submit" class="btn-primary" id="btnSimpan">
                    Simpan Pengajuan
                </button>
                <a href="{{ route('admin.pengajuan.index') }}" class="btn-secondary">Batal</a>
            </div>

        </form>
    </div>
    @endif

    {{-- ===== TABEL DAFTAR PENGAJUAN ===== --}}
    <div style="background:#fff; border-radius:20px; border:1px solid #e2e8f0; box-shadow:0 1px 4px rgba(0,0,0,.04); overflow:hidden;">

        {{-- Table Header & Search --}}
        <div style="display:flex; align-items:center; justify-content:space-between; gap:16px; padding:20px 24px 16px; flex-wrap:wrap; border-bottom:1px solid #f1f5f9;">
            <div>
                <p style="font-size:14px; font-weight:800; color:#1b365d; margin:0 0 2px;">Daftar Pengajuan</p>
                <p style="font-size:12px; color:#94a3b8; margin:0;">Total <strong>{{ $totalAjuan }}</strong> pengajuan masuk</p>
            </div>
            <form method="GET" action="{{ route('admin.pengajuan.index') }}" class="search-wrap">
                <svg class="search-icon" width="15" height="15" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text"
                       name="search"
                       class="search-input"
                       placeholder="Cari pengajuan..."
                       value="{{ request('search') }}">
            </form>
        </div>

        {{-- Table --}}
        <div class="table-wrap">
            <table class="pengajuan-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>OPD</th>
                        <th>Nama Aplikasi/Sistem</th>
                        <th>Created By</th>
                        <th>Tanggal Masuk Pengajuan</th>
                        <th>Jumlah Temuan</th>
                        <th>Status</th>
                        <th style="text-align:center;"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ajuans as $ajuan)
                    <tr class="ajuan-row" data-detail="detail-{{ $ajuan->id }}" tabindex="0">
                        {{-- Nomor Ajuan --}}
                        <td>
                            <span class="nomor-cell">{{ $ajuan->nomor_ajuan }}</span>
                        </td>

                        {{-- OPD --}}
                        <td>
                            <div class="opd-name">
                                {{ $ajuan->nama_opd ?? ($ajuan->user->opd ?? ($ajuan->user->name ?? '-')) }}
                            </div>
                        </td>

                        {{-- Aplikasi --}}
                        <td>
                            <span class="app-name">{{ $ajuan->nama_aplikasi }}</span>
                        </td>

                        {{-- Created By --}}
                        <td>
                            <span>{{ $ajuan->user->name ?? '-' }}</span>
                        </td>

                        {{-- Tanggal Pengajuan --}}
                        <td>
                            <span class="date-cell">
                                @if($ajuan->tanggal_pengajuan)
                                    <span style="display:block;">{{ $ajuan->tanggal_pengajuan->format('d M') }}</span>
                                    <span style="display:block;">{{ $ajuan->tanggal_pengajuan->format('Y') }}</span>
                                @else - @endif
                            </span>
                        </td>
                        <td>
                            <span class="temuan-pill">{{ $ajuan->temuans->count() }}</span>
                        </td>

                        {{-- Status --}}
                        <td>
                            @php
                                $s = strtolower($ajuan->status ?? '');
                                if (str_contains($s, 'selesai')) {
                                    $cls = 'badge-selesai'; $dot = '#059669';
                                } elseif (str_contains($s, 'perbaikan') || str_contains($s, 'remediasi')) {
                                    $cls = 'badge-perbaikan'; $dot = '#ea580c';
                                } elseif (str_contains($s, 'dalam pengujian') || str_contains($s, 'dalam pengajuan') || str_contains($s, 'proses') || str_contains($s, 'ujipetik') || str_contains($s, 'diproses')) {
                                    $cls = 'badge-proses'; $dot = '#d97706';
                                } elseif (str_contains($s, 'diajukan') || str_contains($s, 'pengajuan') || str_contains($s, 'validasi') || str_contains($s, 'verifikasi') || str_contains($s, 'menunggu') || str_contains($s, 'pending')) {
                                    $cls = 'badge-validasi'; $dot = '#2563eb';
                                } elseif (str_contains($s, 'jadwal')) {
                                    $cls = 'badge-dijadwalkan'; $dot = '#7c3aed';
                                } else {
                                    $cls = 'badge-default'; $dot = '#64748b';
                                }
                            @endphp
                            <span class="status-badge {{ $cls }}">
                                <span class="status-dot" style="background:{{ $dot }};"></span>
                                {{ $ajuan->status }}
                            </span>
                        </td>
                        <td style="text-align:center; color:#8da1bd; font-size:18px;">⌄</td>
                    </tr>
                    <tr id="detail-{{ $ajuan->id }}" class="ajuan-detail">
                        <td colspan="8">
                            <div class="detail-grid">
                                {{-- Kolom 1: Informasi Aplikasi --}}
                                <div class="detail-card">
                                    <p class="detail-title">
                                        <svg width="15" height="15" fill="none" stroke="#2563eb" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                        Informasi Aplikasi
                                    </p>
                                    <span class="detail-label">Nama Aplikasi</span>
                                    <div class="detail-value">{{ $ajuan->nama_aplikasi }}</div>
                                    <span class="detail-label">Tujuan Assessment</span>
                                    <p class="detail-copy">{{ $ajuan->tujuan_assessment ?: 'Belum dicantumkan.' }}</p>
                                </div>

                                {{-- Kolom 2: Profil, Catatan & Dokumen --}}
                                <div class="detail-card">
                                    <p class="detail-title">
                                        <svg width="15" height="15" fill="none" stroke="#0f766e" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                        Catatan dan Tanggal assement
                                    </p>
                                    <p class="detail-copy" style="margin-bottom: 8px;">
                                        <strong>{{ $ajuan->nama_opd ?? ($ajuan->user->opd ?? ($ajuan->user->name ?? '-')) }}</strong>
                                        @if(!empty($ajuan->user->email))
                                            <span style="color:#94a3b8;">·</span> {{ $ajuan->user->email }}
                                        @endif
                                    </p>
                                    
                                    @if($ajuan->catatan)
                                        <span class="detail-label" style="margin-top:10px;">Catatan Teknis</span>
                                        <p class="detail-copy">{{ $ajuan->catatan }}</p>
                                    @endif

                                    @if($ajuan->tanggal_assessment)
                                        <div style="font-size:12px; color:#475569; margin-top:8px; padding:6px 10px; background:#f1f5f9; border-radius:6px; display:inline-block;">
                                            Tanggal Assessment: <strong style="color:#0f172a;">{{ $ajuan->tanggal_assessment->format('d M Y') }}</strong>
                                        </div>
                                    @endif

                                    @php
                                        $dokumenPengajuan = $ajuan->dokumens->whereNull('temuan_id');
                                    @endphp
                                    @if($dokumenPengajuan->isNotEmpty())
                                        <div style="margin-top: 14px; padding-top: 12px; border-top: 1px solid #e2e8f0;">
                                            <span class="detail-label" style="margin-bottom:8px;">Dokumen Pendukung:</span>
                                            <div style="display:flex; flex-direction:column; gap:8px;">
                                                @foreach($dokumenPengajuan as $doc)
                                                    <a href="{{ route('dokumen.download', $doc) }}" target="_blank" rel="noopener" class="doc-link-card">
                                                        <div style="display:flex; align-items:center; gap:8px; min-width:0;">
                                                            <svg width="16" height="16" fill="none" stroke="#2563eb" viewBox="0 0 24 24" style="flex-shrink:0;">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                            </svg>
                                                            <span class="doc-link-title" title="{{ $doc->nama_file }}">{{ $doc->nama_file }}</span>
                                                        </div>
                                                        <span class="doc-link-badge">Unduh</span>
                                                    </a>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endif
                                </div>

                                {{-- Kolom 3: Aksi Pengajuan --}}
                                <div class="detail-actions">
                                    <p class="detail-title" style="margin-bottom:4px;">Aksi Pengajuan</p>
                                    <a href="{{ route('admin.pengajuan.edit', $ajuan) }}" class="detail-action secondary">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                        </svg>
                                        Edit Pengajuan
                                    </a>
                                    <form action="{{ route('admin.pengajuan.destroy', $ajuan->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus pengajuan {{ $ajuan->nomor_ajuan }}?');" style="margin:0;">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="detail-action danger" style="cursor:pointer;">
                                            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            Hapus Pengajuan
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.temuan.index', ['form' => 1, 'ajuan_id' => $ajuan->id]) }}" class="detail-action success">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/>
                                        </svg>
                                        Tambah Temuan
                                    </a>
                                </div>

                                {{-- Daftar Temuan Pada Pengajuan Ini --}}
                                <div class="detail-temuan-section">
                                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                                        <p class="detail-title" style="margin:0;">Daftar Temuan Keamanan ({{ $ajuan->temuans->count() }})</p>
                                    </div>

                                    @forelse($ajuan->temuans as $tmn)
                                        @php
                                            $sevLower = strtolower($tmn->severity ?? 'sedang');
                                            $sevClass = match($sevLower) {
                                                'kritis' => 'badge-sev-kritis',
                                                'tinggi' => 'badge-sev-tinggi',
                                                'rendah' => 'badge-sev-rendah',
                                                default => 'badge-sev-sedang',
                                            };
                                        @endphp
                                        <div class="temuan-item">
                                            <div style="display:flex; align-items:center; gap:12px; min-width:0;">
                                                <span class="badge {{ $sevClass }}" style="font-size:10px; padding:3px 8px;">
                                                    {{ ucfirst($tmn->severity) }}
                                                </span>
                                                <div style="min-width:0;">
                                                    <div style="font-weight:700; color:#1e293b; font-size:13px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">
                                                        {{ $tmn->judul }}
                                                    </div>
                                                    <div style="font-size:11px; color:#64748b; margin-top:2px;">
                                                        Status: <strong>{{ $tmn->status ?? 'Menunggu Remediasi' }}</strong>
                                                        @if($tmn->created_at) · {{ $tmn->created_at->format('d M Y') }} @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div style="display:flex; align-items:center; gap:6px; flex-shrink:0;">
                                                @php
                                                    $dokumenTemuan = $tmn->dokumens
                                                        ->firstWhere('jenis_dokumen', 'bukti_pengujian')
                                                        ?? $tmn->dokumens->firstWhere('jenis_dokumen', 'bukti_perbaikan')
                                                        ?? $tmn->dokumens->first();
                                                @endphp
                                                @if($dokumenTemuan && $dokumenTemuan->path_file)
                                                    <a href="{{ $dokumenTemuan->file_url }}" target="_blank" rel="noopener" style="font-size:12px; font-weight:700; color:#2563eb; text-decoration:none; padding:5px 10px; border-radius:6px; background:#eff6ff; border:1px solid #bfdbfe; transition:.15s;">
                                                        Lihat File
                                                    </a>
                                                @endif
                                                <a href="{{ route('admin.temuan.edit', $tmn) }}" style="font-size:12px; font-weight:700; color:#008000; text-decoration:none; padding:5px 10px; border-radius:6px; background:#eff6ff; border:1px solid #bffec8; transition:.15s;">
                                                    Kelola
                                                </a>
                                                <form action="{{ route('admin.temuan.destroy', $tmn->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus temuan: {{ $tmn->judul }}?');" style="display:inline; margin:0;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" style="font-size:12px; font-weight:700; color:#dc2626; background:#fef2f2; border:1px solid #fecdd3; padding:5px 10px; border-radius:6px; cursor:pointer; transition:.15s;">
                                                        Hapus
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    @empty
                                        <div style="padding:16px; background:#f8fafc; border-radius:10px; border:1px solid #e2e8f0; text-align:center; color:#94a3b8; font-size:12px;">
                                            Belum ada temuan keamanan yang dicatat untuk pengajuan ini.
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <svg width="44" height="44" fill="none" stroke="#cbd5e1" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.3"
                                          d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                <p>Belum ada pengajuan</p>
                                <span>Klik <strong>+ Tambah Pengajuan</strong> untuk menambah data baru.</span>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if($ajuans->hasPages())
        <div class="pagination-wrap">
            <span>
                Menampilkan {{ $ajuans->firstItem() }}–{{ $ajuans->lastItem() }}
                dari {{ $ajuans->total() }} data
            </span>
            <div class="pagination-links">
                @if($ajuans->onFirstPage())
                    <span class="disabled-pg">&lsaquo;</span>
                @else
                    <a href="{{ $ajuans->previousPageUrl() }}">&lsaquo;</a>
                @endif

                @foreach($ajuans->getUrlRange(1, $ajuans->lastPage()) as $page => $url)
                    @if($page == $ajuans->currentPage())
                        <span class="active-pg">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}">{{ $page }}</a>
                    @endif
                @endforeach

                @if($ajuans->hasMorePages())
                    <a href="{{ $ajuans->nextPageUrl() }}">&rsaquo;</a>
                @else
                    <span class="disabled-pg">&rsaquo;</span>
                @endif
            </div>
        </div>
        @endif

    </div>

</div>
@endsection

@push('scripts')
<script>
    // Scroll ke form jika ada error validasi
    @if($errors->any())
        document.getElementById('formSection')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
    @endif

    // Loading state saat submit
    const form     = document.getElementById('formPengajuan');
    const btnSimpan = document.getElementById('btnSimpan');
    if (form && btnSimpan) {
        form.addEventListener('submit', function () {
            btnSimpan.textContent = 'Menyimpan...';
            btnSimpan.disabled = true;
        });
    }

    // Auto-submit search saat enter (sudah native), optionally auto on typing delay
    const searchInput = document.querySelector('.search-input');
    if (searchInput) {
        let timer;
        searchInput.addEventListener('input', function () {
            clearTimeout(timer);
            timer = setTimeout(() => this.closest('form').submit(), 600);
        });
    }

    // Buka/tutup detail pengajuan seperti accordion pada desain referensi.
    document.querySelectorAll('.ajuan-row').forEach(row => {
        const toggle = () => document.getElementById(row.dataset.detail)?.classList.toggle('is-open');
        row.addEventListener('click', toggle);
        row.addEventListener('keydown', event => {
            if (event.key === 'Enter' || event.key === ' ') { event.preventDefault(); toggle(); }
        });
        row.querySelectorAll('a, button, form').forEach(el => el.addEventListener('click', event => event.stopPropagation()));
    });

    // Pengecekan otomatis kuota slot assessment mingguan
    const tanggalAssessmentInput = document.getElementById('tanggal_assessment');
    const quotaFeedback = document.getElementById('quotaFeedback');

    function checkAssessmentQuota(dateVal) {
        if (!dateVal) {
            quotaFeedback.style.display = 'none';
            quotaFeedback.innerHTML = '';
            return;
        }

        quotaFeedback.style.display = 'block';
        quotaFeedback.style.background = '#f8fafc';
        quotaFeedback.style.border = '1px solid #e2e8f0';
        quotaFeedback.style.color = '#64748b';
        quotaFeedback.innerHTML = '<span style="display:inline-flex; align-items:center; gap:6px;">Memeriksa ketersediaan kuota slot mingguan...</span>';

        fetch(`{{ route('admin.pengajuan.check-quota') }}?date=${encodeURIComponent(dateVal)}`)
            .then(res => res.json())
            .then(data => {
                if (data.status !== 'success') {
                    quotaFeedback.style.display = 'none';
                    return;
                }

                if (data.is_full) {
                    let appList = '';
                    if (data.booked_apps && data.booked_apps.length > 0) {
                        appList = `<div style="margin-top:4px; font-size:11px; opacity:0.9;">Aplikasi terdaftar: <strong>${data.booked_apps.join(', ')}</strong></div>`;
                    }
                    quotaFeedback.style.display = 'block';
                    quotaFeedback.style.background = '#fef2f2';
                    quotaFeedback.style.border = '1.5px solid #fca5a5';
                    quotaFeedback.style.color = '#991b1b';
                    quotaFeedback.innerHTML = `
                        <div style="display:flex; align-items:flex-start; gap:8px;">
                            <span style="font-size:15px; line-height:1;">⚠️</span>
                            <div>
                                <div style="font-weight:700;">Minggu ini KUOTA SUDAH PENUH!</div>
                                <div style="font-size:11.5px; margin-top:2px;">
                                    Periode: <strong>${data.week_label}</strong> (${data.booked_count} dari ${data.max_quota} kuota terisi).
                                </div>
                                ${appList}
                                <div style="font-size:11px; margin-top:5px; color:#b91c1c;">
                                    *Silakan pilih tanggal di minggu lain jika ingin menghindari antrean slot assessment yang bentrok.
                                </div>
                            </div>
                        </div>
                    `;
                } else {
                    quotaFeedback.style.display = 'block';
                    quotaFeedback.style.background = '#f0fdf4';
                    quotaFeedback.style.border = '1.5px solid #86efac';
                    quotaFeedback.style.color = '#166534';
                    quotaFeedback.innerHTML = `
                        <div style="display:flex; align-items:center; gap:8px;">
                            <span style="font-size:14px; line-height:1;">✅</span>
                            <div>
                                <span style="font-weight:700;">Slot Kuota Tersedia:</span> 
                                Minggu <strong>${data.week_label}</strong> masih memiliki sisa <strong>${data.remaining_quota}</strong> slot assessment.
                            </div>
                        </div>
                    `;
                }
            })
            .catch(() => {
                quotaFeedback.style.display = 'none';
            });
    }

    if (tanggalAssessmentInput) {
        tanggalAssessmentInput.addEventListener('change', function () {
            checkAssessmentQuota(this.value);
        });

        // Trigger saat awal jika sudah terisi (misal setelah redirect validation error)
        if (tanggalAssessmentInput.value) {
            checkAssessmentQuota(tanggalAssessmentInput.value);
        }
    }
</script>
@endpush

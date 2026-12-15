@extends('layout.admin')

@section('title', 'Edit Pengajuan - Portal ITSA')

@push('styles')
<style>
    .edit-page {
        max-width: 900px;
        margin: 0 auto;
    }

    .page-title {
        font-size: 22px;
        font-weight: 800;
        color: #1b365d;
        margin-bottom: 5px;
    }

    .page-subtitle {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 24px;
    }

    .form-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 30px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 18px 24px;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    .full {
        grid-column: 1 / -1;
    }

    .form-label {
        font-size: 12.5px;
        font-weight: 700;
        color: #1e293b;
    }

    .form-control {
        border: 1.5px solid #e2e8f0;
        border-radius: 10px;
        padding: 10px 14px;
        font-size: 13px;
        background: #f8fafc;
        outline: none;
    }

    textarea.form-control {
        min-height: 100px;
        resize: vertical;
    }

    .btn-primary {
        background: #16305a;
        color: white;
        border: none;
        border-radius: 10px;
        padding: 11px 24px;
        font-weight: 700;
        cursor: pointer;
    }

    .btn-secondary {
        display: inline-block;
        padding: 11px 20px;
        border-radius: 10px;
        color: #64748b;
        text-decoration: none;
    }

    .error {
        color: #e11d48;
        font-size: 11px;
    }

    @media (max-width: 700px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .full {
            grid-column: auto;
        }
    }
</style>
@endpush


@section('content')

<div class="edit-page">

    <h1 class="page-title">
        Edit Pengajuan
    </h1>

    <p class="page-subtitle">
        Ubah data pengajuan {{ $ajuan->nomor_ajuan }}
    </p>


    <div class="form-card">

        <form
            method="POST"
            action="{{ route('admin.pengajuan.update', $ajuan) }}"
            enctype="multipart/form-data"
        >

            @csrf
            @method('PUT')


            <div class="form-grid">

                {{-- NOMOR AJUAN --}}
                <div class="form-group">

                    <label class="form-label">
                        Nomor Pengajuan
                    </label>

                    <input
                        type="text"
                        class="form-control"
                        value="{{ $ajuan->nomor_ajuan }}"
                        readonly
                    >

                </div>


                {{-- INSTANSI --}}
                <div class="form-group">

                    <label class="form-label">
                        OPD
                    </label>

                    <input type="text" name="nama_opd" class="form-control"
                           value="{{ old('nama_opd', $ajuan->nama_opd ?? ($ajuan->user->opd ?? $ajuan->user->name ?? '')) }}" required>
                    <small style="color:#94a3b8;">Nama instansi bisa diubah tanpa membuat user baru.</small>

                </div>


                {{-- NAMA APLIKASI --}}
                <div class="form-group full">

                    <label class="form-label">
                        Nama Aplikasi
                    </label>

                    <input
                        type="text"
                        name="nama_aplikasi"
                        class="form-control"
                        value="{{ old('nama_aplikasi', $ajuan->nama_aplikasi) }}"
                        required
                    >

                    @error('nama_aplikasi')
                        <small class="error">
                            {{ $message }}
                        </small>
                    @enderror

                </div>


                {{-- TUJUAN --}}
                <div class="form-group full">

                    <label class="form-label">
                        Tujuan Assessment
                    </label>

                    <textarea
                        name="tujuan_assessment"
                        class="form-control"
                        required
                    >{{ old('tujuan_assessment', $ajuan->tujuan_assessment) }}</textarea>

                    @error('tujuan_assessment')
                        <small class="error">
                            {{ $message }}
                        </small>
                    @enderror

                </div>


                {{-- TANGGAL ASSESSMENT --}}
                <div class="form-group">

                    <label class="form-label" for="edit_tanggal_assessment">
                        Tanggal Assessment
                    </label>

                    <input
                        type="date"
                        id="edit_tanggal_assessment"
                        name="tanggal_assessment"
                        class="form-control"
                        value="{{ old('tanggal_assessment', $ajuan->tanggal_assessment ? $ajuan->tanggal_assessment->format('Y-m-d') : '') }}"
                    >

                    {{-- Container Notifikasi Kuota Slot Assessment --}}
                    <div id="quotaFeedbackEdit" style="display:none; margin-top:8px; border-radius:10px; padding:10px 12px; font-size:12px; line-height:1.45;"></div>

                </div>


                {{-- STATUS --}}
                <div class="form-group">

                    <label class="form-label">
                        Status
                    </label>

                    <select
                        name="status"
                        class="form-control"
                        required
                    >

                        @foreach([
                            'Diajukan',
                            'Proses Pengujian',
                            'Dalam Perbaikan',
                            'Selesai'
                        ] as $status)

                            <option
                                value="{{ $status }}"
                                {{ old('status', $ajuan->status) == $status ? 'selected' : '' }}
                            >
                                {{ $status }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- CATATAN --}}
                <div class="form-group full">

                    <label class="form-label">
                        Catatan
                    </label>

                    <textarea
                        name="catatan"
                        class="form-control"
                    >{{ old('catatan', $ajuan->catatan) }}</textarea>

                </div>

                {{-- DOKUMEN PENDUKUNG / SURAT --}}
                <div class="form-group full">

                    <label class="form-label">
                        Dokumen Pendukung / Surat Permohonan (Opsional)
                    </label>

                    @php
                        $dokumenPengajuan = $ajuan->dokumens->whereNull('temuan_id');
                    @endphp

                    @if($dokumenPengajuan->isNotEmpty())
                        <div style="margin-bottom: 12px; padding: 12px 16px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
                            <span style="font-size: 11.5px; font-weight: 700; color: #64748b; display: block; margin-bottom: 8px; text-transform: uppercase;">
                                Dokumen Terlampir Saat Ini:
                            </span>
                            <div style="display: flex; flex-direction: column; gap: 6px;">
                                @foreach($dokumenPengajuan as $doc)
                                    <div style="display: flex; align-items: center; justify-content: space-between; background: #fff; padding: 8px 12px; border-radius: 8px; border: 1px solid #e2e8f0;">
                                        <div style="display: flex; align-items: center; gap: 8px; min-width: 0;">
                                            <svg width="16" height="16" fill="none" stroke="#2563eb" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                            </svg>
                                            <span style="font-size: 13px; font-weight: 600; color: #1e293b; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                {{ $doc->nama_file }}
                                            </span>
                                        </div>
                                        <a href="{{ route('dokumen.download', $doc) }}" target="_blank" style="font-size: 12px; font-weight: 700; color: #2563eb; text-decoration: none; padding: 4px 10px; background: #eff6ff; border-radius: 6px; border: 1px solid #bfdbfe;">
                                            Lihat File
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <input
                        type="file"
                        name="dokumen"
                        class="form-control"
                        accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png,.webp"
                    >

                    <span style="font-size:11.5px; color:#64748b; margin-top:4px; display:block;">
                        Format yang didukung: <strong>PDF, DOC, DOCX, XLS, XLSX, JPG, PNG, WEBP</strong> (Maks. 20MB). Upload file baru jika ingin menambah dokumen.
                    </span>

                    @error('dokumen')
                        <small class="error">
                            {{ $message }}
                        </small>
                    @enderror

                </div>

            </div>


            <div style="
                display:flex;
                gap:10px;
                margin-top:25px;
            ">

                <button
                    type="submit"
                    class="btn-primary"
                >
                    Simpan Perubahan
                </button>

                <a
                    href="{{ route('admin.pengajuan.index') }}"
                    class="btn-secondary"
                >
                    Batal
                </a>

            </div>

        </form>

    </div>

</div>

@endsection

@push('scripts')
<script>
    const editTanggalInput = document.getElementById('edit_tanggal_assessment');
    const quotaFeedbackEdit = document.getElementById('quotaFeedbackEdit');
    const currentAjuanId = {{ $ajuan->id }};

    function checkAssessmentQuotaEdit(dateVal) {
        if (!dateVal) {
            quotaFeedbackEdit.style.display = 'none';
            quotaFeedbackEdit.innerHTML = '';
            return;
        }

        quotaFeedbackEdit.style.display = 'block';
        quotaFeedbackEdit.style.background = '#f8fafc';
        quotaFeedbackEdit.style.border = '1px solid #e2e8f0';
        quotaFeedbackEdit.style.color = '#64748b';
        quotaFeedbackEdit.innerHTML = '<span style="display:inline-flex; align-items:center; gap:6px;">Memeriksa ketersediaan kuota slot mingguan...</span>';

        fetch(`{{ route('admin.pengajuan.check-quota') }}?date=${encodeURIComponent(dateVal)}&exclude_id=${currentAjuanId}`)
            .then(res => res.json())
            .then(data => {
                if (data.status !== 'success') {
                    quotaFeedbackEdit.style.display = 'none';
                    return;
                }

                if (data.is_full) {
                    let appList = '';
                    if (data.booked_apps && data.booked_apps.length > 0) {
                        appList = `<div style="margin-top:4px; font-size:11px; opacity:0.9;">Aplikasi terdaftar: <strong>${data.booked_apps.join(', ')}</strong></div>`;
                    }
                    quotaFeedbackEdit.style.display = 'block';
                    quotaFeedbackEdit.style.background = '#fef2f2';
                    quotaFeedbackEdit.style.border = '1.5px solid #fca5a5';
                    quotaFeedbackEdit.style.color = '#991b1b';
                    quotaFeedbackEdit.innerHTML = `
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
                    quotaFeedbackEdit.style.display = 'block';
                    quotaFeedbackEdit.style.background = '#f0fdf4';
                    quotaFeedbackEdit.style.border = '1.5px solid #86efac';
                    quotaFeedbackEdit.style.color = '#166534';
                    quotaFeedbackEdit.innerHTML = `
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
                quotaFeedbackEdit.style.display = 'none';
            });
    }

    if (editTanggalInput) {
        editTanggalInput.addEventListener('change', function () {
            checkAssessmentQuotaEdit(this.value);
        });

        if (editTanggalInput.value) {
            checkAssessmentQuotaEdit(editTanggalInput.value);
        }
    }
</script>
@endpush

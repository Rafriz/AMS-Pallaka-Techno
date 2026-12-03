<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <title>Buat Surat Keluar · EGS-AMS</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="dashboard-page outgoing-page">
    @include('partials.dashboard-sidebar')
    <div class="dashboard-main">
        <header class="dashboard-topbar outgoing-topbar">
            <button class="menu-toggle" type="button" aria-label="Buka navigasi" data-menu-toggle>☰</button>
            <div class="breadcrumb"><a href="{{ route('dashboard') }}">Surat Keluar</a><span>›</span><strong>Buat Surat Keluar</strong></div>
            <div class="topbar-actions">
                <label class="header-search"><span aria-hidden="true">⌕</span><input type="search" placeholder="Search" aria-label="Search"></label>
                <button class="icon-button notification-button" type="button" aria-label="Notifikasi">♟<span>2</span></button>
                <div class="user-menu"><span class="avatar">{{ mb_substr(auth()->user()->name, 0, 1) }}</span><span class="user-name">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="logout-button" type="submit">Keluar</button></form>
                </div>
            </div>
        </header>

        <main class="outgoing-content">
            <section class="outgoing-panel">
                <div class="form-title-row"><h1>Form Registrasi Surat Keluar</h1><a class="template-download" href="#template">Unduh Template</a></div>
                @if (session('status'))
                    <div class="notice-success">{{ session('status') }} <strong>{{ session('letter_number') }}</strong></div>
                @endif
                @if ($errors->any())
                    <div class="notice-error">Mohon periksa kembali data yang wajib diisi.</div>
                @endif

                <form action="{{ route('outgoing-letters.store') }}" method="POST" enctype="multipart/form-data" class="outgoing-form">
                    @csrf
                    <fieldset class="form-section">
                        <legend>1. Referensi Surat</legend>
                        <div class="form-grid two-columns">
                            <label class="form-field">Nama Referensi
                                <input type="text" name="reference_number" value="{{ old('reference_number') }}" placeholder="Contoh: REF/001/2025">
                                @error('reference_number')<small class="field-error">{{ $message }}</small>@enderror
                            </label>
                            <label class="form-field">Tanggal Surat Referensi
                                <input type="date" name="reference_date" value="{{ old('reference_date') }}">
                                @error('reference_date')<small class="field-error">{{ $message }}</small>@enderror
                            </label>
                        </div>
                    </fieldset>

                    <fieldset class="form-section">
                        <legend>2. Informasi Umum</legend>
                        <div class="form-grid general-grid">
                            <div class="field-stack">
                                <label class="form-field">Jenis Surat <em>*</em>
                                    <select name="category" required><option value="">Pilih jenis surat</option>@foreach (['Surat Dinas', 'Surat Keputusan', 'Surat Undangan', 'Surat Edaran', 'Surat Tugas', 'Surat Keterangan', 'Lainnya'] as $option)<option value="{{ $option }}" @selected(old('category') === $option)>{{ $option }}</option>@endforeach</select>
                                    @error('category')<small class="field-error">{{ $message }}</small>@enderror
                                </label>
                                <label class="form-field">Kode Kerahasiaan <em>*</em>
                                    <select name="confidentiality" required><option value="">Pilih kode kerahasiaan</option>@foreach (['Biasa', 'Terbatas', 'Rahasia', 'Sangat Rahasia'] as $option)<option value="{{ $option }}" @selected(old('confidentiality') === $option)>{{ $option }}</option>@endforeach</select>
                                    @error('confidentiality')<small class="field-error">{{ $message }}</small>@enderror
                                </label>
                                <label class="form-field">Tingkat Kepentingan <em>*</em>
                                    <select name="urgency" required><option value="">Pilih tingkat kepentingan</option>@foreach (['Biasa', 'Penting', 'Segera', 'Sangat Segera'] as $option)<option value="{{ $option }}" @selected(old('urgency') === $option)>{{ $option }}</option>@endforeach</select>
                                    @error('urgency')<small class="field-error">{{ $message }}</small>@enderror
                                </label>
                            </div>
                            <label class="form-field body-field">Perihal <em>*</em>
                                <textarea name="body" placeholder="Write text here..." required>{{ old('body') }}</textarea>
                                @error('body')<small class="field-error">{{ $message }}</small>@enderror
                            </label>
                        </div>
                        <div class="template-row"><strong>3. Isi Surat</strong><label class="radio-choice"><input type="radio" name="template_mode" value="editor" checked> Tulis Editor</label><label class="radio-choice"><input type="radio" name="template_mode" value="file"> Dari File</label></div>
                        <label class="form-field">Template
                            <select name="template"><option value="">Pilih Template</option>@foreach (['Surat Dinas', 'Surat Keputusan', 'Surat Undangan', 'Surat Edaran'] as $option)<option value="{{ $option }}" @selected(old('template') === $option)>{{ $option }}</option>@endforeach</select>
                        </label>
                    </fieldset>

                    <fieldset class="form-section">
                        <legend>Lampiran</legend>
                        <label class="upload-box"><strong>Uploaded file</strong><span class="upload-control"><span id="upload-filename">Tidak ada file dipilih</span><span class="upload-action">＋ Tambah file</span><input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx,.xls,.xlsx" data-file-name></span>
                            <small>Format yang didukung: PDF, JPG, JPEG, PNG, DOC, DOCX, XLS, XLSX. Maksimal ukuran file 10 MB.</small>
                            @error('attachment')<small class="field-error">{{ $message }}</small>@enderror
                        </label>
                    </fieldset>

                    <fieldset class="form-section">
                        <legend>4. Tujuan Utama</legend>
                        <div class="form-grid two-columns">
                            <label class="form-field">Unit/Bagian <em>*</em><select name="main_unit" required><option value="">Pilih unit/bagian</option>@foreach (['Direksi', 'Administrasi', 'Keuangan', 'Operasional', 'Sumber Daya Manusia', 'Teknologi Informasi'] as $option)<option value="{{ $option }}" @selected(old('main_unit') === $option)>{{ $option }}</option>@endforeach</select>@error('main_unit')<small class="field-error">{{ $message }}</small>@enderror</label>
                            <label class="form-field">Tujuan Utama <em>*</em><select name="main_recipient" required><option value="">Pilih tujuan utama</option>@foreach (['Direktur', 'Kepala Bagian', 'Manajer', 'Staf Administrasi'] as $option)<option value="{{ $option }}" @selected(old('main_recipient') === $option)>{{ $option }}</option>@endforeach</select>@error('main_recipient')<small class="field-error">{{ $message }}</small>@enderror</label>
                        </div>
                    </fieldset>

                    <fieldset class="form-section">
                        <legend>5. Tembusan</legend>
                        <div class="form-grid two-columns">
                            <label class="form-field">Unit/Bagian<select name="copy_unit"><option value="">Pilih unit/bagian</option>@foreach (['Direksi', 'Administrasi', 'Keuangan', 'Operasional', 'Sumber Daya Manusia', 'Teknologi Informasi'] as $option)<option value="{{ $option }}" @selected(old('copy_unit') === $option)>{{ $option }}</option>@endforeach</select></label>
                            <label class="form-field">Tembusan<select name="copy_recipient"><option value="">Pilih tembusan</option>@foreach (['Direktur', 'Kepala Bagian', 'Manajer', 'Staf Administrasi'] as $option)<option value="{{ $option }}" @selected(old('copy_recipient') === $option)>{{ $option }}</option>@endforeach</select></label>
                        </div>
                    </fieldset>

                    <fieldset class="form-section">
                        <legend>6. Verifikator</legend>
                        <div class="form-grid two-columns">
                            <label class="form-field">Verifikator <em>*</em><select name="verifier" required><option value="">Pilih verifikator</option>@foreach (['Kepala Bagian', 'Manajer', 'Direktur'] as $option)<option value="{{ $option }}" @selected(old('verifier') === $option)>{{ $option }}</option>@endforeach</select>@error('verifier')<small class="field-error">{{ $message }}</small>@enderror</label>
                            <label class="form-field">Penandatangan <em>*</em><select name="signatory" required><option value="">Pilih penandatangan</option>@foreach (['Direktur', 'Kepala Bagian', 'Manajer'] as $option)<option value="{{ $option }}" @selected(old('signatory') === $option)>{{ $option }}</option>@endforeach</select>@error('signatory')<small class="field-error">{{ $message }}</small>@enderror</label>
                        </div>
                        <div class="delivery-options"><span>Metode Pengiriman <em>*</em></span><label class="radio-choice"><input type="radio" name="delivery_method" value="electronic" @checked(old('delivery_method', 'electronic') === 'electronic')> Elektronik</label><label class="radio-choice"><input type="radio" name="delivery_method" value="courier" @checked(old('delivery_method') === 'courier')> Kurir</label><label class="radio-choice"><input type="radio" name="delivery_method" value="qr_code" @checked(old('delivery_method') === 'qr_code')> QR Code</label><label class="radio-choice"><input type="radio" name="delivery_method" value="physical" @checked(old('delivery_method') === 'physical')> Spesimen Gambar</label></div>
                        @error('delivery_method')<small class="field-error">{{ $message }}</small>@enderror
                    </fieldset>

                    <fieldset class="form-section">
                        <legend>7. Info Jadwal</legend>
                        <div class="form-grid two-columns">
                            <label class="form-field">Tanggal (Opsional)<input type="date" name="schedule_date" value="{{ old('schedule_date') }}"></label>
                            <label class="form-field">Waktu (Opsional)<input type="time" name="schedule_time" value="{{ old('schedule_time') }}"></label>
                        </div>
                        <p class="form-hint">Atur jadwal pengiriman surat, penerima akan menerima pemberitahuan sesuai jadwal yang dipilih.</p>
                    </fieldset>

                    <div class="form-actions"><button class="button-secondary" type="submit" name="action" value="draft">Buat Draft</button><button class="button-primary" type="submit" name="action" value="send">Kirim Surat</button></div>
                </form>
            </section>
            <footer class="page-footer">COPYRIGHT © {{ date('Y') }} <span>DESIGN BY</span> <strong>PALLAKA TECHNO</strong></footer>
        </main>
    </div>
</body>
</html>

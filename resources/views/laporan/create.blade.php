@extends('layouts.app')

@section('title', 'Ceritakan dengan caramu - Formulir Laporan Baru')

@section('content')

<!-- BREADCRUMB -->
<div class="breadcrumb-trail">
    <a href="{{ route('laporan.index') }}">Laporan saya</a>
    <span class="separator">/</span>
    <span class="current">Laporan baru</span>
</div>

<!-- PAGE HEADER -->
<div class="page-header">
    <h1 class="page-title">Ceritakan dengan caramu.</h1>
    <p class="page-subtitle">
        Kamu tidak perlu menceritakan semuanya sekaligus. Isi yang kamu ingat dan nyaman untuk dibagikan.
    </p>
</div>

<!-- EMERGENCY BANNER -->
<div class="banner-alert banner-rose">
    <svg class="banner-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
        <path d="M12 8v4M12 16h.01"/>
    </svg>
    <div class="banner-body">
        <div class="banner-title">Keselamatanmu lebih dahulu</div>
        <div class="banner-text">
            Jika kamu sedang dalam bahaya, utamakan berpindah ke tempat yang lebih aman bila memungkinkan. Formulir ini bukan layanan respons darurat.
        </div>
    </div>
</div>

@if ($errors->any())
    <div class="banner-alert banner-rose" style="margin-bottom: 20px;">
        <div class="banner-body">
            <div class="banner-title">Periksa kembali isian formulir:</div>
            <ul style="margin-left: 18px; margin-top: 6px; font-size: 12.5px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<!-- TWO COLUMN GRID -->
<div class="grid-content-side">

    <!-- LEFT COLUMN: FORM -->
    <div class="form-main-column">
        
        <form action="{{ route('laporan.review') }}"
              method="POST"
              enctype="multipart/form-data"
              id="formLaporan">
            @csrf

            <!-- User ID (Default fallback jika belum implementasi auth session) -->
            <input type="hidden" name="id_pengguna" id="id_pengguna" value="{{ old('id_pengguna', auth()->id() ?? 1) }}">

            <!-- SECTION 1: INFORMASI KEJADIAN -->
            <div class="card-box">
                <div class="form-section-head">
                    <h2 class="card-title">Informasi kejadian</h2>
                    <p class="card-desc">Tanda "wajib" menunjukkan informasi yang perlu diisi.</p>
                </div>

                <!-- JENIS KEKERASAN -->
                <div class="form-group">
                    <label class="form-label" for="jenis_kekerasan">
                        Jenis kekerasan <span class="badge-req">· wajib</span>
                    </label>
                    <select id="jenis_kekerasan" name="jenis_kekerasan" class="form-select" required>
                        <option value="" disabled {{ old('jenis_kekerasan') ? '' : 'selected' }}>Pilih jenis kekerasan</option>
                        <option value="Kekerasan psikis" {{ old('jenis_kekerasan') == 'Kekerasan psikis' ? 'selected' : '' }}>Kekerasan psikis</option>
                        <option value="Kekerasan fisik" {{ old('jenis_kekerasan') == 'Kekerasan fisik' ? 'selected' : '' }}>Kekerasan fisik</option>
                        <option value="Kekerasan seksual" {{ old('jenis_kekerasan') == 'Kekerasan seksual' ? 'selected' : '' }}>Kekerasan seksual</option>
                        <option value="Kekerasan ekonomi/finansial" {{ old('jenis_kekerasan') == 'Kekerasan ekonomi/finansial' ? 'selected' : '' }}>Kekerasan ekonomi/finansial</option>
                        <option value="Perundungan / Bullying" {{ old('jenis_kekerasan') == 'Perundungan / Bullying' ? 'selected' : '' }}>Perundungan / Bullying</option>
                        <option value="Kekerasan lainnya" {{ old('jenis_kekerasan') == 'Kekerasan lainnya' ? 'selected' : '' }}>Kekerasan lainnya</option>
                    </select>
                    <p class="form-helper">Pilih yang paling mendekati. Petugas dapat membantu mengklarifikasi.</p>
                </div>

                <!-- TANGGAL & PERKIRAAN WAKTU -->
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="tanggal_kejadian">
                            Tanggal kejadian <span class="badge-req">· wajib</span>
                        </label>
                        <input type="date"
                               id="tanggal_kejadian"
                               name="tanggal_kejadian"
                               class="form-control"
                               value="{{ old('tanggal_kejadian', date('Y-m-d')) }}"
                               required>
                        <p class="form-helper">Jika tanggal tidak pasti, pilih perkiraan terdekat dan jelaskan di kronologi.</p>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="perkiraan_waktu">
                            Perkiraan waktu <span class="badge-req">· opsional</span>
                        </label>
                        <input type="text"
                               id="perkiraan_waktu"
                               name="perkiraan_waktu"
                               class="form-control"
                               placeholder="Sekitar 19.00 WIB"
                               value="{{ old('perkiraan_waktu') }}">
                    </div>
                </div>

                <!-- PROVINSI & KABUPATEN/KOTA -->
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label" for="provinsi">
                            Provinsi <span class="badge-req">· wajib</span>
                        </label>
                        <select id="provinsi" name="provinsi" class="form-select" required>
                            <option value="" disabled {{ old('provinsi') ? '' : 'selected' }}>Pilih Provinsi</option>
                            <option value="Jawa Barat" {{ old('provinsi', 'Jawa Barat') == 'Jawa Barat' ? 'selected' : '' }}>Jawa Barat</option>
                            <option value="DKI Jakarta" {{ old('provinsi') == 'DKI Jakarta' ? 'selected' : '' }}>DKI Jakarta</option>
                            <option value="Banten" {{ old('provinsi') == 'Banten' ? 'selected' : '' }}>Banten</option>
                            <option value="Jawa Tengah" {{ old('provinsi') == 'Jawa Tengah' ? 'selected' : '' }}>Jawa Tengah</option>
                            <option value="DI Yogyakarta" {{ old('provinsi') == 'DI Yogyakarta' ? 'selected' : '' }}>DI Yogyakarta</option>
                            <option value="Jawa Timur" {{ old('provinsi') == 'Jawa Timur' ? 'selected' : '' }}>Jawa Timur</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="kabupaten_kota">
                            Kabupaten/kota <span class="badge-req">· wajib</span>
                        </label>
                        <select id="kabupaten_kota" name="kabupaten_kota" class="form-select" required>
                            <option value="Kota Bandung" selected>Kota Bandung</option>
                            <option value="Kabupaten Bandung">Kabupaten Bandung</option>
                            <option value="Kota Cimahi">Kota Cimahi</option>
                            <option value="Kota Bogor">Kota Bogor</option>
                            <option value="Kota Bekasi">Kota Bekasi</option>
                        </select>
                    </div>
                </div>

                <!-- LOKASI / PATOKAN KEJADIAN -->
                <div class="form-group">
                    <label class="form-label" for="lokasi_detail">
                        Lokasi kejadian <span class="badge-req">· wajib</span>
                    </label>
                    <input type="text"
                           id="lokasi_detail"
                           name="lokasi_detail"
                           class="form-control"
                           placeholder="Lokasi atau patokan yang kamu ingat"
                           value="{{ old('lokasi_detail', old('lokasi_kejadian')) }}"
                           required>
                    <!-- Input tersembunyi yang dikirim ke database untuk kolom lokasi_kejadian -->
                    <input type="hidden"
                           id="lokasi_kejadian"
                           name="lokasi_kejadian"
                           value="{{ old('lokasi_kejadian', 'Area permukiman di Kota Bandung, Kota Bandung, Jawa Barat') }}">
                    <p class="form-helper">Hindari mencantumkan alamat tempat amanmu saat ini.</p>
                </div>

                <!-- KRONOLOGI KEJADIAN -->
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" for="kronologi">
                        Kronologi kejadian <span class="badge-req">· wajib</span>
                    </label>
                    <textarea id="kronologi"
                              name="kronologi"
                              class="form-textarea"
                              placeholder="Tuliskan apa yang terjadi, sesuai yang kamu ingat. Kamu boleh berhenti sejenak kapan pun."
                              rows="5"
                              required>{{ old('kronologi') }}</textarea>
                    <p class="form-helper">Tidak ada cara bercerita yang salah. Minimal satu kalimat agar petugas memahami kebutuhanmu.</p>
                </div>
            </div>

            <!-- PERTANYAAN TAMBAHAN (JIKA ADA DARI DATABASE) -->
            @if(isset($pertanyaan) && $pertanyaan->count() > 0)
                <div class="card-box">
                    <div class="form-section-head">
                        <h2 class="card-title">Pertanyaan tambahan</h2>
                        <p class="card-desc">Pertanyaan berikut membantu pendamping memahami situasi lebih rinci.</p>
                    </div>

                    @foreach ($pertanyaan as $item)
                        <div class="form-group">
                            <label class="form-label">
                                {{ $item->teks_pertanyaan }}
                                @if ($item->wajib_diisi)
                                    <span class="badge-req">· wajib</span>
                                @else
                                    <span class="badge-req">· opsional</span>
                                @endif
                            </label>

                            @if ($item->tipe_isian == 'teks')
                                <input type="text"
                                       name="jawaban[{{ $item->id_pertanyaan }}]"
                                       class="form-control"
                                       value="{{ old('jawaban.' . $item->id_pertanyaan) }}"
                                       {{ $item->wajib_diisi ? 'required' : '' }}>

                            @elseif ($item->tipe_isian == 'paragraf')
                                <textarea name="jawaban[{{ $item->id_pertanyaan }}]"
                                          class="form-textarea"
                                          {{ $item->wajib_diisi ? 'required' : '' }}>{{ old('jawaban.' . $item->id_pertanyaan) }}</textarea>

                            @elseif ($item->tipe_isian == 'pilihan_ganda')
                                @foreach (explode(',', $item->pilihan_jawaban ?? '') as $pilihan)
                                    <label style="display: flex; align-items: center; gap: 8px; margin: 6px 0; font-size: 13px; font-weight: normal; cursor: pointer;">
                                        <input type="radio"
                                               name="jawaban[{{ $item->id_pertanyaan }}]"
                                               value="{{ trim($pilihan) }}"
                                               {{ old('jawaban.' . $item->id_pertanyaan) == trim($pilihan) ? 'checked' : '' }}
                                               {{ $item->wajib_diisi ? 'required' : '' }}>
                                        <span>{{ trim($pilihan) }}</span>
                                    </label>
                                @endforeach

                            @elseif ($item->tipe_isian == 'checkbox')
                                @foreach (explode(',', $item->pilihan_jawaban ?? '') as $pilihan)
                                    <label style="display: flex; align-items: center; gap: 8px; margin: 6px 0; font-size: 13px; font-weight: normal; cursor: pointer;">
                                        <input type="checkbox"
                                               name="jawaban[{{ $item->id_pertanyaan }}][]"
                                               value="{{ trim($pilihan) }}">
                                        <span>{{ trim($pilihan) }}</span>
                                    </label>
                                @endforeach

                            @elseif ($item->tipe_isian == 'tanggal')
                                <input type="date"
                                       name="jawaban[{{ $item->id_pertanyaan }}]"
                                       class="form-control"
                                       {{ $item->wajib_diisi ? 'required' : '' }}>

                            @elseif ($item->tipe_isian == 'angka')
                                <input type="number"
                                       name="jawaban[{{ $item->id_pertanyaan }}]"
                                       class="form-control"
                                       {{ $item->wajib_diisi ? 'required' : '' }}>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- SECTION 2: BUKTI PENDUKUNG -->
            <div class="card-box">
                <div class="form-section-head">
                    <h2 class="card-title">Bukti pendukung <span style="font-weight: normal; font-size: 13px; color: var(--text-muted);">· opsional</span></h2>
                    <p class="card-desc">Kamu tetap dapat mengirim laporan tanpa bukti. Unggah hanya jika aman dan kamu bersedia.</p>
                </div>

                <div class="upload-dropzone" id="uploadDropzone" onclick="document.getElementById('bukti').click();" style="cursor: pointer;">
                    <svg class="upload-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M4 14.899A7 7 0 1 1 15.71 8h1.79a4.5 4.5 0 0 1 2.5 8.242"/>
                        <path d="M12 12v9"/>
                        <path d="m16 16-4-4-4 4"/>
                    </svg>
                    <div class="upload-title">Pilih berkas atau tarik ke sini</div>
                    <div class="upload-subtitle">JPG, PNG, PDF, MP3 · maksimal 10 MB per berkas</div>
                    
                    <input type="file"
                           id="bukti"
                           name="bukti[]"
                           class="file-input-hidden"
                           multiple
                           accept="image/png,image/jpeg,image/jpg,.pdf,.mp3"
                           style="display: none;"
                           onclick="event.stopPropagation();">
                </div>

                <!-- Preview file yang dipilih -->
                <div class="file-preview-list" id="filePreviewList"></div>

                <p class="form-helper" style="margin-top: 12px;">
                    Hindari unggahan yang memuat identitas orang lain jika tidak diperlukan.
                </p>
            </div>

            <!-- SECTION 3: IDENTITAS DAN PERSETUJUAN -->
            <div class="card-box">
                <div class="form-section-head">
                    <h2 class="card-title">Identitas dan persetujuan</h2>
                </div>

                <!-- ANONIM STATUS -->
                <div class="anonymity-header">
                    <span class="anonymity-title">Kirim sebagai anonim</span>
                    <span class="anonymity-badge" id="anonymityBadge" data-active="true" title="Klik untuk mengubah status">Aktif</span>
                    <input type="hidden" name="is_anonim" id="is_anonim" value="1">
                </div>

                <!-- INFO CALLOUT APA ARTI ANONIM -->
                <div class="info-callout">
                    <svg class="info-callout-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        <circle cx="12" cy="11" r="3"/>
                    </svg>
                    <div>
                        <div class="info-callout-title">Apa arti anonim?</div>
                        <div class="info-callout-text">
                            Identitasmu disembunyikan pada detail laporan. Admin melihat ID laporan dan isi kejadian. Akun tetap digunakan untuk pembaruan; hindari menulis nama atau kontak di kronologi jika ingin tetap anonim.
                        </div>
                    </div>
                </div>

                <!-- CHECKBOX PERSETUJUAN -->
                <label class="checkbox-agree">
                    <input type="checkbox" id="persetujuan" name="persetujuan" required>
                    <span>Saya memahami informasi ini digunakan untuk meninjau dan menindaklanjuti laporan saya.</span>
                </label>

                <!-- ACTION BUTTONS -->
                <div class="form-actions-row">
                    <button type="submit" class="btn-primary-amk" id="btnLanjutKonfirmasi">
                        <span>Lanjut ke konfirmasi</span>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </button>

                    <button type="button" class="btn-secondary-amk" id="btnSimpanDraf">
                        <span>Simpan draf</span>
                    </button>
                </div>

                <div class="action-foot-note">
                    Periksa kembali sebelum mengirim. Draf belum ditinjau oleh petugas.
                </div>
            </div>

        </form>

    </div>

    <!-- RIGHT COLUMN: SIDEBAR CARDS -->
    <div class="form-side-column">

        <!-- CARD 1: PANDUAN KENDALI -->
        <div class="side-card">
            <h3 class="side-card-title">Kamu tetap memegang kendali</h3>
            <div class="step-checklist">
                <div class="step-item active">
                    <span class="step-num">01</span>
                    <span>Isi informasi kejadian</span>
                </div>
                <div class="step-item">
                    <span class="step-num">02</span>
                    <span>Pilih identitas laporan</span>
                </div>
                <div class="step-item">
                    <span class="step-num">03</span>
                    <span>Kirim dan pantau status</span>
                </div>
            </div>
        </div>

        <!-- CARD 2: TIDAK HARUS SEMPURNA -->
        <div class="side-card-banner banner-sage">
            <div class="side-card-banner-head">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <polyline points="9 12 11 14 15 10"/>
                </svg>
                <span>Tidak harus sempurna</span>
            </div>
            <p>
                Jika ada bagian yang sulit ditulis, ambil jeda. Kamu dapat menyimpan draf dan melanjutkan saat siap.
            </p>
        </div>

        <!-- CARD 3: SETELAH MENGIRIM -->
        <div class="side-card">
            <h3 class="side-card-title">Setelah mengirim</h3>
            <p style="font-size: 12.5px; color: var(--text-muted); line-height: 1.5;">
                Kamu menerima nomor laporan. Petugas meninjau informasi, lalu memperbarui status dan catatan di akunmu.
            </p>
            <a href="#" class="side-card-link">
                <span>Butuh pendampingan?</span>
                <span>→</span>
            </a>
        </div>

    </div>

</div>

<!-- MODAL DIALOG KONFIRMASI KIRIM (FIGMA U04) -->
<div class="modal-overlay" id="modalKirimLaporan">
    <div class="modal-box">
        <button type="button" class="modal-close-btn" data-modal-close>✕</button>
        <h3 class="modal-title">Kirim laporan sekarang?</h3>
        <p class="modal-desc">
            Kamu akan mengirim ringkasan ini sebagai anonim, tanpa lampiran. Setelah dikirim, nomor laporan dan riwayat penanganan akan tersedia.
        </p>

        <div class="modal-summary-box">
            <div style="margin-bottom: 6px;">
                <span class="stat-pill pill-amber" style="padding: 2px 8px; font-size: 11px;">Belum dikirim</span>
            </div>
            <div style="font-size: 12.5px; color: var(--text-main); margin-top: 6px;">
                <strong>Jenis:</strong> <span id="modalPreviewJenis">Kekerasan psikis</span> <br>
                <strong>Wilayah:</strong> <span id="modalPreviewWilayah">Kota Bandung</span> <br>
                <strong>Identitas:</strong> <span id="modalPreviewAnonim">Anonim</span>
            </div>
        </div>

        <div class="modal-actions">
            <button type="button" class="btn-secondary-amk" data-modal-close>
                Kembali
            </button>
            <button type="button" class="btn-primary-amk" id="btnSubmitFinal">
                Ya, kirim laporan
            </button>
        </div>
    </div>
</div>

@endsection

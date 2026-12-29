@extends('layouts.pengguna')

@section('title', 'Ceritakan dengan caramu - Formulir Laporan Baru')

@push('styles')
    @include('laporan._styles')
@endpush

@php
    // kelas Tailwind yang dipakai berulang di halaman ini
    $card   = 'bg-white border border-amk-line rounded-[14px] px-6 py-[22px] mb-5 shadow-card';
    $label  = 'block text-[13px] font-semibold text-amk-ink mb-1.5';
    $req    = 'text-[11.5px] font-medium text-amk-light';
    $helper = 'text-[11.5px] text-amk-light mt-[5px] leading-snug';
    $option = 'flex items-center gap-2 my-1.5 text-[13px] font-normal cursor-pointer';
@endphp

@section('content')
<div class="laporan-shell">

<!-- BREADCRUMB -->
<div class="flex items-center gap-2 text-xs text-amk-light mb-3">
    <a href="{{ route('laporan.index') }}" class="text-amk-muted hover:text-amk-primary">Laporan saya</a>
    <span class="text-[#cdbfd2]">/</span>
    <span class="text-amk-primary font-semibold">Laporan baru</span>
</div>

<!-- PAGE HEADER -->
<div class="mb-[22px]">
    <h1 class="text-2xl font-extrabold text-amk-ink tracking-tight mb-1">Ceritakan dengan caramu.</h1>
    <p class="text-[13.5px] text-amk-muted leading-normal">
        Kamu tidak perlu menceritakan semuanya sekaligus. Isi yang kamu ingat dan nyaman untuk dibagikan.
    </p>
</div>

<!-- EMERGENCY BANNER -->
<div class="flex items-start gap-3 px-4 py-3 rounded-[10px] mb-5 bg-amk-roseBg border border-amk-roseBorder text-amk-roseText">
    <svg class="w-[18px] h-[18px] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
        <path d="M12 8v4M12 16h.01"/>
    </svg>
    <div class="flex-1">
        <div class="text-[13px] font-bold mb-0.5">Keselamatanmu lebih dahulu</div>
        <div class="text-[12.5px] leading-normal">
            Jika kamu sedang dalam bahaya, utamakan berpindah ke tempat yang lebih aman bila memungkinkan. Formulir ini bukan layanan respons darurat.
        </div>
    </div>
</div>

@if ($errors->any())
    <div class="flex items-start gap-3 px-4 py-3 rounded-[10px] mb-5 bg-amk-roseBg border border-amk-roseBorder text-amk-roseText">
        <div class="flex-1">
            <div class="text-[13px] font-bold mb-0.5">Periksa kembali isian formulir:</div>
            <ul class="ml-[18px] mt-1.5 text-[12.5px] list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<!-- TWO COLUMN GRID (1 kolom di HP/tablet, 2 kolom di laptop) -->
<div class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_310px] gap-6 items-start">

    <!-- LEFT COLUMN: FORM -->
    <div>

        <form action="{{ route('laporan.review') }}"
              method="POST"
              enctype="multipart/form-data"
              id="formLaporan">
            @csrf

            <!-- User ID (Default fallback jika belum implementasi auth session) -->
            <input type="hidden" name="id_pengguna" id="id_pengguna" value="{{ old('id_pengguna', auth()->id() ?? 1) }}">

            <!-- SECTION 1: INFORMASI KEJADIAN -->
            <div class="{{ $card }}">
                <div class="mb-[18px]">
                    <h2 class="text-[15px] font-bold text-amk-ink mb-[3px]">Informasi kejadian</h2>
                    <p class="text-[12.5px] text-amk-muted">Tanda "wajib" menunjukkan informasi yang perlu diisi.</p>
                </div>

                <!-- JENIS KEKERASAN -->
                <div class="mb-[18px]">
                    <label class="{{ $label }}" for="jenis_kekerasan">
                        Jenis kekerasan <span class="{{ $req }}">· wajib</span>
                    </label>
                    <select id="jenis_kekerasan" name="jenis_kekerasan" class="amk-input" required>
                        <option value="" disabled {{ old('jenis_kekerasan') ? '' : 'selected' }}>Pilih jenis kekerasan</option>
                        <option value="Kekerasan psikis" {{ old('jenis_kekerasan') == 'Kekerasan psikis' ? 'selected' : '' }}>Kekerasan psikis</option>
                        <option value="Kekerasan fisik" {{ old('jenis_kekerasan') == 'Kekerasan fisik' ? 'selected' : '' }}>Kekerasan fisik</option>
                        <option value="Kekerasan seksual" {{ old('jenis_kekerasan') == 'Kekerasan seksual' ? 'selected' : '' }}>Kekerasan seksual</option>
                        <option value="Kekerasan ekonomi/finansial" {{ old('jenis_kekerasan') == 'Kekerasan ekonomi/finansial' ? 'selected' : '' }}>Kekerasan ekonomi/finansial</option>
                        <option value="Perundungan / Bullying" {{ old('jenis_kekerasan') == 'Perundungan / Bullying' ? 'selected' : '' }}>Perundungan / Bullying</option>
                        <option value="Kekerasan lainnya" {{ old('jenis_kekerasan') == 'Kekerasan lainnya' ? 'selected' : '' }}>Kekerasan lainnya</option>
                    </select>
                    <p class="{{ $helper }}">Pilih yang paling mendekati. Petugas dapat membantu mengklarifikasi.</p>
                </div>

                <!-- TANGGAL & PERKIRAAN WAKTU -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-[18px]">
                    <div>
                        <label class="{{ $label }}" for="tanggal_kejadian">
                            Tanggal kejadian <span class="{{ $req }}">· wajib</span>
                        </label>
                        <input type="date"
                               id="tanggal_kejadian"
                               name="tanggal_kejadian"
                               class="amk-input"
                               value="{{ old('tanggal_kejadian', date('Y-m-d')) }}"
                               required>
                        <p class="{{ $helper }}">Jika tanggal tidak pasti, pilih perkiraan terdekat dan jelaskan di kronologi.</p>
                    </div>

                    <div>
                        <label class="{{ $label }}" for="perkiraan_waktu">
                            Perkiraan waktu <span class="{{ $req }}">· opsional</span>
                        </label>
                        <input type="text"
                               id="perkiraan_waktu"
                               name="perkiraan_waktu"
                               class="amk-input"
                               placeholder="Sekitar 19.00 WIB"
                               value="{{ old('perkiraan_waktu') }}">
                    </div>
                </div>

                <!-- PROVINSI & KABUPATEN/KOTA -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-[18px]">
                    <div>
                        <label class="{{ $label }}" for="provinsi">
                            Provinsi <span class="{{ $req }}">· wajib</span>
                        </label>
                        <select id="provinsi" name="provinsi" class="amk-input" required>
                            <option value="" disabled {{ old('provinsi') ? '' : 'selected' }}>Pilih Provinsi</option>
                            <option value="Jawa Barat" {{ old('provinsi', 'Jawa Barat') == 'Jawa Barat' ? 'selected' : '' }}>Jawa Barat</option>
                            <option value="DKI Jakarta" {{ old('provinsi') == 'DKI Jakarta' ? 'selected' : '' }}>DKI Jakarta</option>
                            <option value="Banten" {{ old('provinsi') == 'Banten' ? 'selected' : '' }}>Banten</option>
                            <option value="Jawa Tengah" {{ old('provinsi') == 'Jawa Tengah' ? 'selected' : '' }}>Jawa Tengah</option>
                            <option value="DI Yogyakarta" {{ old('provinsi') == 'DI Yogyakarta' ? 'selected' : '' }}>DI Yogyakarta</option>
                            <option value="Jawa Timur" {{ old('provinsi') == 'Jawa Timur' ? 'selected' : '' }}>Jawa Timur</option>
                        </select>
                    </div>

                    <div>
                        <label class="{{ $label }}" for="kabupaten_kota">
                            Kabupaten/kota <span class="{{ $req }}">· wajib</span>
                        </label>
                        <select id="kabupaten_kota" name="kabupaten_kota" class="amk-input" required>
                            <option value="Kota Bandung" selected>Kota Bandung</option>
                            <option value="Kabupaten Bandung">Kabupaten Bandung</option>
                            <option value="Kota Cimahi">Kota Cimahi</option>
                            <option value="Kota Bogor">Kota Bogor</option>
                            <option value="Kota Bekasi">Kota Bekasi</option>
                        </select>
                    </div>
                </div>

                <!-- LOKASI / PATOKAN KEJADIAN -->
                <div class="mb-[18px]">
                    <label class="{{ $label }}" for="lokasi_detail">
                        Lokasi kejadian <span class="{{ $req }}">· wajib</span>
                    </label>
                    <input type="text"
                           id="lokasi_detail"
                           name="lokasi_detail"
                           class="amk-input"
                           placeholder="Lokasi atau patokan yang kamu ingat"
                           value="{{ old('lokasi_detail', old('lokasi_kejadian')) }}"
                           required>
                    <!-- Input tersembunyi yang dikirim ke database untuk kolom lokasi_kejadian -->
                    <input type="hidden"
                           id="lokasi_kejadian"
                           name="lokasi_kejadian"
                           value="{{ old('lokasi_kejadian', 'Area permukiman di Kota Bandung, Kota Bandung, Jawa Barat') }}">
                    <p class="{{ $helper }}">Hindari mencantumkan alamat tempat amanmu saat ini.</p>
                </div>

                <!-- KRONOLOGI KEJADIAN -->
                <div>
                    <label class="{{ $label }}" for="kronologi">
                        Kronologi kejadian <span class="{{ $req }}">· wajib</span>
                    </label>
                    <textarea id="kronologi"
                              name="kronologi"
                              class="amk-input resize-y min-h-[100px]"
                              placeholder="Tuliskan apa yang terjadi, sesuai yang kamu ingat. Kamu boleh berhenti sejenak kapan pun."
                              rows="5"
                              required>{{ old('kronologi') }}</textarea>
                    <p class="{{ $helper }}">Tidak ada cara bercerita yang salah. Minimal satu kalimat agar petugas memahami kebutuhanmu.</p>
                </div>
            </div>

            <!-- PERTANYAAN TAMBAHAN (JIKA ADA DARI DATABASE) -->
            @if(isset($pertanyaan) && $pertanyaan->count() > 0)
                <div class="{{ $card }}">
                    <div class="mb-[18px]">
                        <h2 class="text-[15px] font-bold text-amk-ink mb-[3px]">Pertanyaan tambahan</h2>
                        <p class="text-[12.5px] text-amk-muted">Pertanyaan berikut membantu pendamping memahami situasi lebih rinci.</p>
                    </div>

                    @foreach ($pertanyaan as $item)
                        <div class="mb-[18px] last:mb-0">
                            <label class="{{ $label }}">
                                {{ $item->teks_pertanyaan }}
                                @if ($item->wajib_diisi)
                                    <span class="{{ $req }}">· wajib</span>
                                @else
                                    <span class="{{ $req }}">· opsional</span>
                                @endif
                            </label>

                            @if ($item->tipe_isian == 'teks')
                                <input type="text"
                                       name="jawaban[{{ $item->id_pertanyaan }}]"
                                       class="amk-input"
                                       value="{{ old('jawaban.' . $item->id_pertanyaan) }}"
                                       {{ $item->wajib_diisi ? 'required' : '' }}>

                            @elseif ($item->tipe_isian == 'paragraf')
                                <textarea name="jawaban[{{ $item->id_pertanyaan }}]"
                                          class="amk-input resize-y min-h-[100px]"
                                          {{ $item->wajib_diisi ? 'required' : '' }}>{{ old('jawaban.' . $item->id_pertanyaan) }}</textarea>

                            @elseif ($item->tipe_isian == 'pilihan_ganda')
                                @php
                                    $opsiDecoded = json_decode($item->pilihan_jawaban ?? '', true);
                                    $opsiList = is_array($opsiDecoded) ? $opsiDecoded : explode(',', $item->pilihan_jawaban ?? '');
                                @endphp
                                @foreach ($opsiList as $pilihan)
                                    <label class="{{ $option }}">
                                        <input type="radio"
                                               class="accent-amk-primary"
                                               name="jawaban[{{ $item->id_pertanyaan }}]"
                                               value="{{ trim($pilihan) }}"
                                               {{ old('jawaban.' . $item->id_pertanyaan) == trim($pilihan) ? 'checked' : '' }}
                                               {{ $item->wajib_diisi ? 'required' : '' }}>
                                        <span>{{ trim($pilihan) }}</span>
                                    </label>
                                @endforeach

                            @elseif ($item->tipe_isian == 'checkbox')
                                @php
                                    $opsiDecoded = json_decode($item->pilihan_jawaban ?? '', true);
                                    $opsiList = is_array($opsiDecoded) ? $opsiDecoded : explode(',', $item->pilihan_jawaban ?? '');
                                @endphp
                                @foreach ($opsiList as $pilihan)
                                    <label class="{{ $option }}">
                                        <input type="checkbox"
                                               class="accent-amk-primary"
                                               name="jawaban[{{ $item->id_pertanyaan }}][]"
                                               value="{{ trim($pilihan) }}">
                                        <span>{{ trim($pilihan) }}</span>
                                    </label>
                                @endforeach

                            @elseif ($item->tipe_isian == 'tanggal')
                                <input type="date"
                                       name="jawaban[{{ $item->id_pertanyaan }}]"
                                       class="amk-input"
                                       {{ $item->wajib_diisi ? 'required' : '' }}>

                            @elseif ($item->tipe_isian == 'angka')
                                <input type="number"
                                       name="jawaban[{{ $item->id_pertanyaan }}]"
                                       class="amk-input"
                                       {{ $item->wajib_diisi ? 'required' : '' }}>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif

            <!-- SECTION 2: BUKTI PENDUKUNG -->
            <div class="{{ $card }}">
                <div class="mb-[18px]">
                    <h2 class="text-[15px] font-bold text-amk-ink mb-[3px]">Bukti pendukung <span class="font-normal text-[13px] text-amk-muted">· opsional</span></h2>
                    <p class="text-[12.5px] text-amk-muted">Kamu tetap dapat mengirim laporan tanpa bukti. Unggah hanya jika aman dan kamu bersedia.</p>
                </div>

                <div id="uploadDropzone"
                     class="relative border-[1.8px] border-dashed border-[#cfbad7] rounded-[10px] px-[18px] py-[26px] text-center cursor-pointer bg-[#faf7fc] transition hover:border-amk-primary hover:bg-[#f4ebf8] [&.dragover]:border-amk-primary [&.dragover]:bg-[#f4ebf8]">
                    <svg class="w-8 h-8 text-[#7b4a92] mx-auto mb-2 block pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M4 14.899A7 7 0 1 1 15.71 8h1.79a4.5 4.5 0 0 1 2.5 8.242"/>
                        <path d="M12 12v9"/>
                        <path d="m16 16-4-4-4 4"/>
                    </svg>
                    <div class="text-[13.5px] font-semibold text-amk-ink mb-[3px] pointer-events-none">Pilih berkas atau foto dari perangkat</div>
                    <div class="text-xs text-amk-light pointer-events-none">JPG, PNG, WEBP, HEIC, PDF, MP3 · maksimal 10 MB per berkas</div>

                    <input type="file"
                           id="bukti"
                           name="bukti[]"
                           multiple
                           accept="image/*,application/pdf,audio/mpeg,.jpg,.jpeg,.png,.webp,.heic,.heif,.pdf,.mp3"
                           style="position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:pointer;z-index:2;">
                </div>

                <!-- Preview file yang dipilih -->
                <div class="mt-3 flex flex-col gap-1.5" id="filePreviewList"></div>

                <p class="{{ $helper }} !mt-3">
                    Hindari unggahan yang memuat identitas orang lain jika tidak diperlukan.
                </p>
            </div>

            <!-- SECTION 3: IDENTITAS DAN PERSETUJUAN -->
            <div class="{{ $card }}">
                <div class="mb-[18px]">
                    <h2 class="text-[15px] font-bold text-amk-ink mb-[3px]">Identitas dan persetujuan</h2>
                </div>

                <!-- ANONIM STATUS (warna badge diubah oleh laporan.js saat diklik) -->
                <div class="flex justify-between items-center mb-3">
                    <span class="text-[13.5px] font-semibold text-amk-ink">Kirim sebagai anonim</span>
                    <span id="anonymityBadge" data-active="true" title="Klik untuk mengubah status"
                          class="inline-block px-[11px] py-[3px] text-[11.5px] font-bold rounded-full border border-amk-sageBorder bg-amk-sageBg text-amk-sageText cursor-pointer select-none transition">Aktif</span>
                    <input type="hidden" name="is_anonim" id="is_anonim" value="1">
                </div>

                <!-- INFO CALLOUT APA ARTI ANONIM -->
                <div class="flex gap-3 px-3.5 py-3 bg-amk-soft border border-[#ebdfef] rounded-[10px] mb-[18px]">
                    <svg class="w-[18px] h-[18px] text-amk-primary shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        <circle cx="12" cy="11" r="3"/>
                    </svg>
                    <div>
                        <div class="text-[12.5px] font-bold text-amk-primary mb-0.5">Apa arti anonim?</div>
                        <div class="text-xs text-amk-muted leading-normal">
                            Identitasmu disembunyikan pada detail laporan. Admin melihat ID laporan dan isi kejadian. Akun tetap digunakan untuk pembaruan; hindari menulis nama atau kontak di kronologi jika ingin tetap anonim.
                        </div>
                    </div>
                </div>

                <!-- CHECKBOX PERSETUJUAN -->
                <label class="flex items-start gap-2.5 text-[12.5px] text-amk-ink cursor-pointer mb-5 leading-[1.45]">
                    <input type="checkbox" id="persetujuan" name="persetujuan" class="mt-[3px] accent-amk-primary" required>
                    <span>Saya memahami informasi ini digunakan untuk meninjau dan menindaklanjuti laporan saya.</span>
                </label>

                <!-- ACTION BUTTONS -->
                <div class="flex flex-wrap items-center gap-2.5 mb-2.5">
                    <button type="submit" class="amk-btn-primary" id="btnLanjutKonfirmasi">
                        <span>Lanjut ke konfirmasi</span>
                        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <line x1="5" y1="12" x2="19" y2="12"></line>
                            <polyline points="12 5 19 12 12 19"></polyline>
                        </svg>
                    </button>

                    <button type="button" class="amk-btn-secondary" id="btnSimpanDraf">
                        <span>Simpan draf</span>
                    </button>
                </div>

                <div class="text-[11.5px] text-amk-light leading-snug">
                    Periksa kembali sebelum mengirim. Draf belum ditinjau oleh petugas.
                </div>
            </div>

        </form>

    </div>

    <!-- RIGHT COLUMN: SIDEBAR CARDS -->
    <div>

        <!-- CARD 1: PANDUAN KENDALI -->
        <div class="bg-white border border-amk-line rounded-[14px] px-5 py-[18px] mb-[18px] shadow-card">
            <h3 class="text-sm font-bold text-amk-ink mb-3">Kamu tetap memegang kendali</h3>
            <div class="flex flex-col gap-2.5">
                <div class="flex items-center gap-2.5 text-[12.5px] font-bold text-amk-primary">
                    <span class="w-[22px] h-[22px] rounded-full bg-amk-primary text-white text-[11px] font-bold inline-flex items-center justify-center">01</span>
                    <span>Isi informasi kejadian</span>
                </div>
                <div class="flex items-center gap-2.5 text-[12.5px] text-amk-muted">
                    <span class="w-[22px] h-[22px] rounded-full bg-[#f3ebf6] text-amk-primary text-[11px] font-bold inline-flex items-center justify-center">02</span>
                    <span>Pilih identitas laporan</span>
                </div>
                <div class="flex items-center gap-2.5 text-[12.5px] text-amk-muted">
                    <span class="w-[22px] h-[22px] rounded-full bg-[#f3ebf6] text-amk-primary text-[11px] font-bold inline-flex items-center justify-center">03</span>
                    <span>Kirim dan pantau status</span>
                </div>
            </div>
        </div>

        <!-- CARD 2: TIDAK HARUS SEMPURNA -->
        <div class="px-4 py-3.5 rounded-[10px] mb-[18px] bg-amk-sageBg border border-amk-sageBorder text-amk-sageText">
            <div class="flex items-center gap-2 text-[12.5px] font-bold mb-1">
                <svg class="w-[15px] h-[15px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    <polyline points="9 12 11 14 15 10"/>
                </svg>
                <span>Tidak harus sempurna</span>
            </div>
            <p class="text-xs leading-normal">
                Jika ada bagian yang sulit ditulis, ambil jeda. Kamu dapat menyimpan draf dan melanjutkan saat siap.
            </p>
        </div>

        <!-- CARD 3: SETELAH MENGIRIM -->
        <div class="bg-white border border-amk-line rounded-[14px] px-5 py-[18px] mb-[18px] shadow-card">
            <h3 class="text-sm font-bold text-amk-ink mb-3">Setelah mengirim</h3>
            <p class="text-[12.5px] text-amk-muted leading-normal">
                Kamu menerima nomor laporan. Petugas meninjau informasi, lalu memperbarui status dan catatan di akunmu.
            </p>
        </div>

    </div>

</div>

<!-- MODAL DIALOG KONFIRMASI KIRIM (FIGMA U04) -->
<div id="modalKirimLaporan" class="modal-overlay fixed inset-0 z-[9999] hidden [&.active]:flex items-center justify-center p-4 bg-[rgba(26,17,33,0.45)] backdrop-blur-[3px]">
    <div class="relative w-full max-w-[460px] bg-white rounded-[18px] px-7 py-[26px] shadow-modal">
        <button type="button" data-modal-close
                class="modal-close-btn absolute top-4 right-4 w-7 h-7 rounded-full border border-amk-line bg-[#faf7fb] text-amk-muted text-xs flex items-center justify-center hover:bg-[#f0e6f2]">✕</button>
        <h3 class="text-[17px] font-extrabold text-amk-ink mb-1.5">Kirim laporan sekarang?</h3>
        <p class="text-[12.5px] text-amk-muted leading-normal mb-4">
            Kamu akan mengirim ringkasan ini sebagai anonim, tanpa lampiran. Setelah dikirim, nomor laporan dan riwayat penanganan akan tersedia.
        </p>

        <div class="bg-[#faf7fb] border border-amk-line rounded-[10px] px-4 py-3.5 mb-5">
            <span class="inline-flex px-2 py-0.5 text-[11px] font-semibold rounded-full bg-amk-amberBg text-amk-amberText border border-amk-amberBorder">Belum dikirim</span>
            <div class="text-[12.5px] text-amk-ink mt-2 leading-relaxed">
                <strong>Jenis:</strong> <span id="modalPreviewJenis">Kekerasan psikis</span> <br>
                <strong>Wilayah:</strong> <span id="modalPreviewWilayah">Kota Bandung</span> <br>
                <strong>Identitas:</strong> <span id="modalPreviewAnonim">Anonim</span>
            </div>
        </div>

        <div class="flex justify-end gap-2.5">
            <button type="button" class="amk-btn-secondary" data-modal-close>
                Kembali
            </button>
            <button type="button" class="amk-btn-primary" id="btnSubmitFinal">
                Ya, kirim laporan
            </button>
        </div>
    </div>
</div>

</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/laporan.js') }}?v=3"></script>
@endpush

@php
    $memberStatus = $activeKeanggotaan->status_keanggotaan ?? null;
    $isMemberOrPending = in_array($memberStatus, ['aktif', 'menunggu'], true);
@endphp

<div id="detailDanPermohonan" class="komunitas-split">
    <!-- Kolom Kiri: Detail Komunitas & Banner Pendamping -->
    <div class="komunitas-detail-col">
        <section class="panel-card" aria-labelledby="detailNamaKomunitas">
            <h2 id="detailNamaKomunitas" class="panel-heading">
                {{ $activeKomunitas->nama_komunitas }}
            </h2>

            <span class="status-pill green">Terbuka untuk anggota baru</span>

            <p id="detailDeskripsiKomunitas" class="detail-lead-text">
                {{ $activeKomunitas->deskripsi ?: 'Ruang pertemuan bagi perempuan untuk saling mendengar tanpa menghakimi dan bertumbuh bersama.' }}
            </p>

            <div class="detail-info-list">
                <div class="detail-info-row">
                    <div class="detail-info-text">
                        <strong>Wilayah kegiatan</strong>
                        <span id="detailWilayahKomunitas">{{ $activeKomunitas->wilayah }} · Pertemuan daring dan luring</span>
                    </div>
                </div>

                <div class="detail-info-row">
                    <div class="detail-info-text">
                        <strong>Keanggotaan saat ini</strong>
                        <span id="detailAnggotaKomunitas">{{ $activeKomunitas->total_anggota ?? 0 }} anggota aktif · Terbuka untuk anggota baru</span>
                    </div>
                </div>

                <div class="detail-info-row">
                    <div class="detail-info-text">
                        <strong>Kontak koordinator</strong>
                        <span id="detailKontakKomunitas">{{ $activeKomunitas->kontak ?: 'Kirim pesan melalui kanal komunitas AMANKAN' }}</span>
                    </div>
                </div>
            </div>

            <h3 class="panel-heading">Kesepakatan ruang bersama</h3>
            <p class="detail-agreement-text">
                Jaga privasi cerita anggota lain, hindari membagikan tangkapan layar, dan hormati hak untuk tidak bercerita. Komunitas tidak menggantikan layanan profesional.
            </p>

            @if($showFullDetailLink)
                <div class="detail-action-row">
                    <a id="detailFullLink" href="{{ route('user.komunitas.show', $activeKomunitas->id_komunitas) }}" class="link-detail-full">
                        Buka halaman detail komunitas →
                    </a>
                </div>
            @endif
        </section>

        <!-- Informasi Pendamping -->
        <div class="companion-banner">
            <img src="{{ asset('assets/icons/heart-handshake-green.svg') }}" alt="" class="companion-banner-icon">
            <div class="companion-banner-body">
                <strong>Kamu boleh mulai dengan menyimak</strong>
                <p>Tidak ada kewajiban membagikan pengalaman pribadi. Pilih cara berpartisipasi yang terasa nyaman.</p>
            </div>
        </div>
    </div>

    <!-- Kolom Kanan: Form Ajukan Keanggotaan & Status Permintaan Saya -->
    <div class="komunitas-form-col">
        <!-- Panel Form Pengajuan -->
        <section class="panel-card" aria-labelledby="headingAjukanKeanggotaan">
            <h2 id="headingAjukanKeanggotaan" class="panel-heading">Ajukan keanggotaan</h2>

            <form id="formAjukanKeanggotaan"
                  class="membership-form"
                  method="POST"
                  action="{{ route('user.komunitas.join', $activeKomunitas->id_komunitas) }}">
                @csrf

                <div class="form-field">
                    <label for="namaPanggilan">Nama panggilan · wajib</label>
                    <input
                        id="namaPanggilan"
                        name="nama_panggilan"
                        type="text"
                        class="form-input"
                        value="{{ old('nama_panggilan', $pengguna->nama_pengguna ?? '') }}"
                        placeholder="Masukkan nama panggilanmu"
                        required
                    >
                    @if(isset($errors) && $errors->has('nama_panggilan'))
                        <span class="form-error">{{ $errors->first('nama_panggilan') }}</span>
                    @endif
                </div>

                <div class="form-field">
                    <label for="wilayahDomisili">Wilayah domisili · wajib</label>
                    <input
                        id="wilayahDomisili"
                        name="wilayah_domisili"
                        type="text"
                        class="form-input"
                        value="{{ old('wilayah_domisili', $activeKomunitas->wilayah) }}"
                        placeholder="Contoh: Kota Bandung"
                        required
                    >
                    @if(isset($errors) && $errors->has('wilayah_domisili'))
                        <span class="form-error">{{ $errors->first('wilayah_domisili') }}</span>
                    @endif
                </div>

                <div class="form-field">
                    <label for="alasanBergabung">Alasan bergabung · wajib</label>
                    <textarea
                        id="alasanBergabung"
                        name="alasan_bergabung"
                        class="form-textarea"
                        placeholder="Ceritakan minat atau harapanmu secara singkat."
                        required
                    >{{ old('alasan_bergabung') }}</textarea>
                    @if(isset($errors) && $errors->has('alasan_bergabung'))
                        <span class="form-error">{{ $errors->first('alasan_bergabung') }}</span>
                    @endif
                </div>

                <div class="form-field">
                    <label class="consent-check" for="setujuPrivasi">
                        <input
                            id="setujuPrivasi"
                            name="setuju_privasi"
                            type="checkbox"
                            class="consent-native"
                            value="1"
                            {{ old('setuju_privasi', true) ? 'checked' : '' }}
                        >
                        <span class="consent-box" aria-hidden="true">
                            <img src="{{ asset('assets/icons/check-white.svg') }}" alt="">
                        </span>
                        <span class="consent-text">
                            Saya bersedia menjaga privasi dan menghormati kesepakatan komunitas.
                        </span>
                    </label>
                    <span id="consentError" class="form-error" style="display: {{ (isset($errors) && $errors->has('setuju_privasi')) ? 'block' : 'none' }};">
                        @if(isset($errors) && $errors->has('setuju_privasi'))
                            {{ $errors->first('setuju_privasi') }}
                        @endif
                    </span>
                </div>

                <button
                    type="submit"
                    class="btn-primary-komunitas"
                    @if(!$showFullDetailLink && $isMemberOrPending) disabled @endif
                >
                    @if(!$showFullDetailLink && $memberStatus === 'aktif')
                        Sudah menjadi anggota aktif
                    @elseif(!$showFullDetailLink && $memberStatus === 'menunggu')
                        Permintaan sedang menunggu
                    @else
                        Ajukan bergabung
                    @endif
                </button>
            </form>
        </section>

        <!-- Panel Permintaan Saya -->
        <section class="panel-card" aria-labelledby="headingPermintaanSaya">
            <h2 id="headingPermintaanSaya" class="panel-heading">Permintaan saya</h2>

            @if($memberStatus === 'aktif')
                <span id="permintaanStatusBadge" class="status-pill green">Anggota aktif</span>
                <p id="permintaanKomunitasNama" class="request-community-name">{{ $activeKomunitas->nama_komunitas }}</p>
                <p id="permintaanStatusDesc" class="request-desc">
                    Kamu telah terdaftar sebagai anggota aktif. Ikuti agenda pertemuan sesuai kenyamananmu.
                </p>
            @elseif($memberStatus === 'menunggu')
                <span id="permintaanStatusBadge" class="status-pill amber">Menunggu persetujuan</span>
                <p id="permintaanKomunitasNama" class="request-community-name">{{ $activeKomunitas->nama_komunitas }}</p>
                <p id="permintaanStatusDesc" class="request-desc">
                    Permintaan bergabungmu telah diajukan. Koordinator akan meninjau kesesuaian dan kapasitas kelompok.
                </p>
            @else
                <span id="permintaanStatusBadge" class="status-pill purple">Belum diajukan</span>
                <p id="permintaanKomunitasNama" class="request-community-name">{{ $activeKomunitas->nama_komunitas }}</p>
                <p id="permintaanStatusDesc" class="request-desc">
                    Lengkapi formulir di atas untuk mengajukan permohonan bergabung ke komunitas ini.
                </p>
            @endif

            <p class="request-note">Kontak anggota tidak ditampilkan kepada publik.</p>
        </section>
    </div>
</div>

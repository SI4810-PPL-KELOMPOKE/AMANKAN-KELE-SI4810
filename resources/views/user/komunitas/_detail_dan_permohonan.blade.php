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
                    <a id="detailFullLink" href="{{ route('pengguna.komunitas.show', $activeKomunitas->id_komunitas) }}" class="link-detail-full">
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

    <!-- Kolom Kanan: Tombol Ajukan Keanggotaan & Status Permintaan Saya -->
    <div class="komunitas-form-col">
        <!-- Panel Ajukan Keanggotaan (Tombol Menuju Halaman Formulir) -->
        <section class="panel-card" aria-labelledby="headingAjukanKeanggotaan">
            <h2 id="headingAjukanKeanggotaan" class="panel-heading">Ajukan keanggotaan</h2>

            <p id="ajukanKomunitasDesc" class="request-desc">
                Tertarik bergabung dengan <strong>{{ $activeKomunitas->nama_komunitas }}</strong>? Lengkapi formulir minat dan kesepakatan ruang aman sebelum mengirim pengajuan.
            </p>

            @if(!$showFullDetailLink && $memberStatus === 'aktif')
                <button type="button" class="btn-primary-komunitas" disabled>
                    Sudah menjadi anggota aktif
                </button>
            @elseif(!$showFullDetailLink && $memberStatus === 'menunggu')
                <button type="button" class="btn-primary-komunitas" disabled>
                    Permintaan sedang menunggu
                </button>
            @else
                <a id="btnAjukanKeanggotaan"
                   href="{{ route('pengguna.komunitas.ajukan', $activeKomunitas->id_komunitas) }}"
                   class="btn-primary-komunitas">
                    Ajukan keanggotaan
                </a>
            @endif

            <p class="request-note">
                Status menunggu baru berlaku setelah formulir dikirim.
            </p>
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
            @elseif($memberStatus === 'ditolak')
                <span id="permintaanStatusBadge" class="status-pill rose">Pengajuan ditolak</span>
                <p id="permintaanKomunitasNama" class="request-community-name">{{ $activeKomunitas->nama_komunitas }}</p>
                <p id="permintaanStatusDesc" class="request-desc">
                    Pengajuan sebelumnya belum dapat diterima. Kamu dapat mengajukan kembali atau memilih komunitas lain.
                </p>
            @else
                <span id="permintaanStatusBadge" class="status-pill purple">Belum diajukan</span>
                <p id="permintaanKomunitasNama" class="request-community-name">{{ $activeKomunitas->nama_komunitas }}</p>
                <p id="permintaanStatusDesc" class="request-desc">
                    Klik tombol Ajukan keanggotaan di atas untuk mengisi formulir permohonan bergabung ke komunitas ini.
                </p>
            @endif

            <div class="detail-action-row">
                <a href="{{ route('pengguna.komunitas.saya') }}" class="link-detail-full">
                    Lihat semua komunitas saya →
                </a>
            </div>

            <p class="request-note">Kontak anggota tidak ditampilkan kepada publik.</p>
        </section>
    </div>
</div>

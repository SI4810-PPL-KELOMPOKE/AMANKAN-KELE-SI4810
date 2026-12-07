@php
    $memberStatus = $memberStatus ?? '';
    $isSelected = $isSelected ?? false;
@endphp

<article
    class="komunitas-card {{ $isSelected ? 'is-selected' : '' }}"
    data-id="{{ $item->id_komunitas }}"
    data-nama="{{ strtolower($item->nama_komunitas) }}"
    data-deskripsi="{{ strtolower($item->deskripsi ?? '') }}"
    data-wilayah="{{ strtolower($item->wilayah) }}"
    data-nama-display="{{ $item->nama_komunitas }}"
    data-deskripsi-display="{{ $item->deskripsi ?: 'Ruang dukungan sebaya untuk berbagi pengalaman dan bertumbuh bersama.' }}"
    data-wilayah-display="{{ $item->wilayah }}"
    data-kontak-display="{{ $item->kontak ?: 'Kirim pesan melalui kanal komunitas AMANKAN' }}"
    data-anggota="{{ $item->total_anggota ?? 0 }}"
    data-detail-url="{{ route('pengguna.komunitas.show', $item->id_komunitas) }}"
    data-ajukan-url="{{ route('pengguna.komunitas.ajukan', $item->id_komunitas) }}"
    data-join-url="{{ route('pengguna.komunitas.join', $item->id_komunitas) }}"
    data-member-status="{{ $memberStatus }}"
>
    <div class="komunitas-card-icon">
        <img src="{{ asset('assets/icons/users-community.svg') }}" alt="Ikon {{ $item->nama_komunitas }}">
    </div>

    @if($memberStatus === 'aktif')
        <span class="status-pill green">Anggota aktif</span>
    @elseif($memberStatus === 'menunggu')
        <span class="status-pill amber">Menunggu persetujuan</span>
    @else
        <span class="status-pill green">Komunitas aktif</span>
    @endif

    <h2 class="komunitas-card-title">{{ $item->nama_komunitas }}</h2>

    <p class="komunitas-card-region">{{ $item->wilayah }}</p>

    <p class="komunitas-card-desc">
        {{ $item->deskripsi ?: 'Lingkar dukungan sebaya untuk berbagi cerita dan bertumbuh bersama.' }}
    </p>

    <p class="komunitas-card-contact">
        Kontak: {{ $item->kontak ?: 'koordinator melalui AMANKAN' }}
    </p>

    <div class="komunitas-card-actions">
        <a href="{{ route('pengguna.komunitas.show', $item->id_komunitas) }}" class="btn-card-outline">
            Lihat komunitas
        </a>
    </div>
</article>

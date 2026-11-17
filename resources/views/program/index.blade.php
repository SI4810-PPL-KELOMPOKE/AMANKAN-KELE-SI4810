@extends('layouts.admin')

@section('title', 'Manajemen Program')

@push('styles')
    @vite([
        'resources/css/program.css', 
        'resources/js/program.js'
    ])
@endpush

@section('content')
<div class="p-9 flex flex-col gap-6">
    <!-- Pengantar & Breadcrumb -->
    <div class="flex flex-col gap-1.5">
        <span class="text-[12px] text-brand-muted">Admin / Daftar program / A04</span>
        <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-tight">Manajemen program</h1>
        <p class="text-[14px] text-brand-muted">Kelola kegiatan pemberdayaan, kuota, dan pantau keterlibatan peserta secara langsung.</p>
    </div>

    <!-- Ringkasan Aktivitas (4 Kartu Metrik) -->
    <div class="grid grid-cols-4 gap-4">
        <div class="card-hover bg-white border border-brand-border p-5 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-2">
            <span class="text-[13px] text-brand-muted">Program aktif</span>
            <span class="text-[30px] font-semibold text-brand-purple">{{ $totalAktif }}</span>
            <span class="text-[12px] text-brand-muted">Pendaftaran dibuka / berlangsung</span>
        </div>

        <div class="card-hover bg-white border border-brand-border p-5 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-2">
            <span class="text-[13px] text-brand-muted">Peserta diterima</span>
            <span class="text-[30px] font-semibold text-brand-purple">{{ $totalPeserta }}</span>
            <span class="text-[12px] text-brand-muted">Total terverifikasi di sistem</span>
        </div>

        <div class="card-hover bg-white border border-brand-border p-5 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-2">
            <span class="text-[13px] text-brand-muted">Menunggu keputusan</span>
            <span class="text-[30px] font-semibold text-brand-purple">{{ $totalMenunggu }}</span>
            <span class="text-[12px] text-brand-muted">Pendaftar belum diverifikasi</span>
        </div>

        <div class="card-hover bg-white border border-brand-border p-5 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-2">
            <span class="text-[13px] text-brand-muted">Program selesai</span>
            <span class="text-[30px] font-semibold text-brand-purple">{{ $totalSelesai }}</span>
            <span class="text-[12px] text-brand-muted">Kegiatan terlaksana</span>
        </div>
    </div>

    <!-- Panel Utama Daftar Program -->
    <div class="bg-white border border-brand-border p-6 rounded-[20px] shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)] flex flex-col gap-4">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Daftar program</h2>
                <p class="text-[12px] text-brand-muted">Kelola seluruh kegiatan, pantau status publikasi, dan verifikasi kuota.</p>
            </div>

            <a href="{{ route('admin.program.create') }}" class="inline-flex items-center gap-2 bg-brand-purple text-white text-[13px] font-semibold px-4 py-2.5 rounded-[10px] hover:opacity-90 transition-opacity">
                <span>+ Tambah program baru</span>
            </a>
        </div>

        <!-- Filter Status di Bawah Header Daftar Program -->
        <div class="status-filter-wrapper flex-wrap">
            <button type="button" class="filter-tab active" data-status="all">
                <span>Semua program</span>
                <span class="text-[11px] opacity-75">({{ $programs->total() }})</span>
            </button>
            <button type="button" class="filter-tab" data-status="akan_datang">
                <span>Akan datang</span>
            </button>
            <button type="button" class="filter-tab" data-status="draft">
                <span>Draf</span>
            </button>
            <button type="button" class="filter-tab" data-status="berlangsung">
                <span>Sedang berlangsung</span>
            </button>
            <button type="button" class="filter-tab" data-status="selesai">
                <span>Selesai</span>
            </button>
        </div>

        <!-- Kontrol Filter Pencarian & Periode Bulan -->
        <form method="GET" action="{{ route('admin.program.index') }}" class="flex items-center gap-3">
            <!-- Search Input Filter -->
            <div class="flex-1 bg-white border border-brand-border rounded-[8px] px-3.5 py-2.5 flex items-center input-focus">
                <span class="text-brand-muted mr-2 text-sm">🔍</span>
                <input type="text" id="searchProgramInput" name="q" value="{{ request('q') }}" placeholder="Ketik untuk mencari judul atau ID program..." class="w-full text-[13px] text-brand-dark focus:outline-none placeholder-brand-muted">
            </div>

            <!-- Dropdown Periode Bulan -->
            <div class="w-52 bg-white border border-brand-border rounded-[8px] px-3.5 py-2.5 relative input-focus">
                <select name="bulan" onchange="this.form.submit()" class="w-full text-[13px] text-brand-muted bg-transparent focus:outline-none appearance-none pr-6 cursor-pointer">
                    <option value="all" {{ request('bulan') == 'all' || !request('bulan') ? 'selected' : '' }}>Semua bulan </option>
                    @foreach($bulanList as $bln)
                        <option value="{{ $bln['value'] }}" {{ request('bulan') == $bln['value'] ? 'selected' : '' }}>
                            {{ $bln['label'] }}
                        </option>
                    @endforeach
                </select>
                <span class="absolute right-3.5 top-3 text-brand-muted pointer-events-none text-xs">⌄</span>
            </div>

            @if(request('q') || (request('bulan') && request('bulan') !== 'all') || (request('status') && request('status') !== 'all'))
                <a href="{{ route('admin.program.index') }}" class="text-[12px] text-brand-purple hover:underline px-2">Reset</a>
            @endif
        </form>

        <!-- Tabel Data Interaktif dengan Gambar Program -->
        <div class="program-table-wrapper">
            <table class="program-table">
                <thead>
                    <tr>
                        <th>Program & Gambar</th>
                        <th>Tanggal / Metode</th>
                        <th>Kuota</th>
                        <th>Diterima</th>
                        <th>Menunggu</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody id="programTableBody">
                    @forelse($programs as $prog)
                        @php
                            $diterima = $prog->diterima ?? 0;
                            $menunggu = $prog->menunggu ?? 0;
                            $sisa = max(0, $prog->kapasitas - $diterima);
                            $persen = $prog->kapasitas > 0
                                ? min(100, round(($diterima / $prog->kapasitas) * 100))
                                : 0;

                            $searchString = $prog->kode_program . " " . $prog->nama_program . " " . $prog->fasilitator . " " . $prog->jenis_program;
                        @endphp

                        <tr
                            data-search="{{ strtolower($searchString) }}"
                            data-status="{{ $prog->status_program }}"
                        >
                            <!-- Program & Gambar -->
                            <td>
                                <div class="program-info">
                                    <img
                                        src="{{ $prog->gambar_url }}"
                                        alt="{{ $prog->nama_program }}"
                                        class="program-thumb"
                                        loading="lazy"
                                    >

                                    <div class="program-info-content">
                                        <span class="program-id">
                                            {{ $prog->kode_program }}
                                        </span>

                                        <button
                                            type="button"
                                            onclick="openProgramDetail({{ $prog->id_program }})"
                                            class="program-name text-left hover:text-brand-purple hover:underline transition-colors"
                                            title="Klik untuk melihat detail program"
                                        >
                                            {{ $prog->nama_program }}
                                        </button>

                                        <span class="program-category">
                                            {{ $prog->jenis_program }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <!-- Tanggal & Metode -->
                            <td>
                                <div class="program-date">
                                    {{ \Carbon\Carbon::parse($prog->tanggal_mulai)->translatedFormat('d M Y') }}
                                </div>

                                <div class="program-method">
                                    {{ substr($prog->waktu_mulai ?? '09:00', 0, 5) }}–{{ substr($prog->waktu_selesai ?? '12:00', 0, 5) }}
                                    WIB · {{ ucfirst($prog->metode_program ?? 'Daring') }}
                                </div>
                            </td>

                            <!-- Kuota -->
                            <td>
                                <div class="program-quota">
                                    {{ $prog->kapasitas }}
                                    <small>(sisa {{ $sisa }})</small>
                                </div>

                                <div class="kuota-bar-track">
                                    <div
                                        class="kuota-bar-fill"
                                        style="width: {{ $persen }}%;"
                                    ></div>
                                </div>
                            </td>

                            <!-- Diterima -->
                            <td class="program-number">
                                {{ $diterima }}
                            </td>

                            <!-- Menunggu -->
                            <td class="program-number">
                                {{ $menunggu }}
                            </td>

                            <!-- Status -->
                            <td>
                                @if($prog->status_program === 'berlangsung')
                                    <span class="status-pill status-berlangsung">
                                        <span class="status-dot"></span>
                                        Berlangsung
                                    </span>
                                @elseif($prog->status_program === 'selesai')
                                    <span class="status-pill status-selesai">
                                        <span class="status-dot"></span>
                                        Selesai
                                    </span>
                                @elseif($prog->status_program === 'draft')
                                    <span class="status-pill status-draft">
                                        <span class="status-dot"></span>
                                        Draf
                                    </span>
                                @elseif($prog->status_program === 'dibatalkan')
                                    <span class="status-pill status-dibatalkan">
                                        <span class="status-dot"></span>
                                        Dibatalkan
                                    </span>
                                @else
                                    <span class="status-pill status-akan_datang">
                                        <span class="status-dot"></span>
                                        Akan datang
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td>
                                <div class="program-actions">
                                    <button
                                        type="button"
                                        onclick="openProgramDetail({{ $prog->id_program }})"
                                        class="action-detail px-2.5 py-1 text-[12px] font-medium text-brand-purple bg-brand-purpleLight hover:bg-brand-purple hover:text-white rounded-md transition-colors"
                                    >
                                        Detail
                                    </button>

                                    <a
                                        href="{{ route('admin.program.edit', $prog->id_program) }}"
                                        class="action-edit"
                                    >
                                        Edit <span>→</span>
                                    </a>

                                    <form
                                        action="{{ route('admin.program.destroy', $prog->id_program) }}"
                                        method="POST"
                                        onsubmit="return confirm('Apakah Anda yakin ingin menghapus program {{ addslashes($prog->nama_program) }}? Tindakan ini tidak dapat dibatalkan.')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="action-delete">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="empty-program">
                                Tidak ada data program yang sesuai dengan kriteria pencarian/filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Laravel -->
        @if($programs->hasPages())
        <div class="pt-4 border-t border-brand-border/60 flex items-center justify-between">
            <span class="text-[12px] text-brand-muted">
                Menampilkan {{ $programs->firstItem() ?? 0 }} - {{ $programs->lastItem() ?? 0 }} dari total {{ $programs->total() }} program
            </span>
            <div class="pagination-container">
                {{ $programs->links() }}
            </div>
        </div>
        @endif

    </div>
</div>

<!-- Modal Detail Program (A04 Quick View) -->
<div id="programDetailModal" class="fixed inset-0 bg-brand-dark/40 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-[24px] max-w-2xl w-full max-h-[90vh] overflow-y-auto shadow-2xl border border-brand-border flex flex-col">
        <!-- Modal Header -->
        <div class="p-6 border-b border-brand-border flex items-start justify-between bg-brand-bg/50">
            <div class="flex flex-col gap-1">
                <div class="flex items-center gap-2">
                    <span id="modalKode" class="text-xs font-semibold text-brand-purple bg-brand-purpleLight px-2.5 py-0.5 rounded-full">PG-001</span>
                    <span id="modalStatus" class="status-pill status-akan_datang"><span class="status-dot"></span>Akan datang</span>
                </div>
                <h3 id="modalNama" class="text-xl font-bold text-brand-purple mt-1 leading-snug">Nama Program</h3>
                <p id="modalJenisFasilitator" class="text-xs text-brand-muted">Pelatihan • Narasumber</p>
            </div>
            <button onclick="closeProgramDetail()" class="text-brand-muted hover:text-brand-dark text-xl p-1 rounded-lg hover:bg-white">✕</button>
        </div>

        <!-- Modal Body -->
        <div class="p-6 flex flex-col gap-5">
            <!-- Banner Preview -->
            <div class="w-full h-48 rounded-xl overflow-hidden bg-brand-purpleLight border border-brand-border">
                <img id="modalGambar" src="" alt="Banner Program" class="w-full h-full object-cover">
            </div>

            <!-- Stats Kuota Grid -->
            <div class="grid grid-cols-4 gap-3 bg-brand-bg p-4 rounded-xl border border-brand-border/60 text-center">
                <div>
                    <span class="text-[11px] text-brand-muted block">Kapasitas</span>
                    <span id="modalKapasitas" class="text-lg font-bold text-brand-purple">0</span>
                </div>
                <div>
                    <span class="text-[11px] text-brand-muted block">Diterima</span>
                    <span id="modalDiterima" class="text-lg font-bold text-brand-purple">0</span>
                </div>
                <div>
                    <span class="text-[11px] text-brand-muted block">Menunggu</span>
                    <span id="modalMenunggu" class="text-lg font-bold text-brand-purple">0</span>
                </div>
                <div>
                    <span class="text-[11px] text-brand-muted block">Sisa Tempat</span>
                    <span id="modalSisa" class="text-lg font-bold text-brand-green">0</span>
                </div>
            </div>

            <!-- Detail List -->
            <div class="grid grid-cols-2 gap-4 text-xs">
                <div>
                    <span class="text-brand-muted block font-medium">Jadwal Pelaksanaan</span>
                    <span id="modalJadwal" class="font-semibold text-brand-dark">Tanggal & Waktu</span>
                </div>
                <div>
                    <span class="text-brand-muted block font-medium">Metode & Lokasi/Platform</span>
                    <span id="modalLokasi" class="font-semibold text-brand-dark">Daring • Zoom</span>
                </div>
                <div class="col-span-2">
                    <span class="text-brand-muted block font-medium">Tenggat Pendaftaran</span>
                    <span id="modalTenggat" class="font-semibold text-brand-dark">-</span>
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="flex flex-col gap-1 text-xs">
                <span class="font-semibold text-brand-dark">Deskripsi Program</span>
                <p id="modalDeskripsi" class="text-brand-muted leading-relaxed whitespace-pre-line bg-brand-bg/40 p-3 rounded-lg border border-brand-border/40">-</p>
            </div>

            <!-- Syarat Peserta -->
            <div class="flex flex-col gap-1 text-xs">
                <span class="font-semibold text-brand-dark">Syarat & Ketentuan Peserta</span>
                <p id="modalSyarat" class="text-brand-muted leading-relaxed whitespace-pre-line bg-brand-bg/40 p-3 rounded-lg border border-brand-border/40">-</p>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="p-5 border-t border-brand-border flex items-center justify-end gap-3 bg-brand-bg/30">
            <button onclick="closeProgramDetail()" class="px-4 py-2 text-xs font-semibold text-brand-muted hover:text-brand-dark rounded-lg hover:bg-brand-bg transition-colors">
                Tutup
            </button>
            <a id="modalEditBtn" href="#" class="px-4 py-2 bg-brand-purple text-white text-xs font-semibold rounded-lg hover:opacity-90 transition-opacity">
                Edit Program & Kuota →
            </a>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // AJAX Quick Detail Program Modal
    function openProgramDetail(id) {
        const modal = document.getElementById('programDetailModal');
        if (!modal) return;

        fetch(`/admin/program/${id}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(res => {
            if (res.success && res.data) {
                const d = res.data;
                document.getElementById('modalKode').textContent = d.kode;
                document.getElementById('modalNama').textContent = d.nama;
                document.getElementById('modalJenisFasilitator').textContent = `${d.jenis} • Fasilitator: ${d.fasilitator}`;
                document.getElementById('modalGambar').src = d.gambar;
                document.getElementById('modalKapasitas').textContent = d.kapasitas;
                document.getElementById('modalDiterima').textContent = d.diterima;
                document.getElementById('modalMenunggu').textContent = d.menunggu;
                document.getElementById('modalSisa').textContent = d.sisa;
                document.getElementById('modalJadwal').textContent = `${d.tanggal} (${d.waktu})`;
                document.getElementById('modalLokasi').textContent = `${d.metode} • ${d.lokasi}`;
                document.getElementById('modalTenggat').textContent = d.tenggat;
                document.getElementById('modalDeskripsi').textContent = d.deskripsi;
                document.getElementById('modalSyarat').textContent = d.syarat;
                document.getElementById('modalEditBtn').href = d.edit_url;

                // Status Pill
                const statusEl = document.getElementById('modalStatus');
                statusEl.className = `status-pill status-${d.status}`;
                statusEl.innerHTML = `<span class="status-dot"></span> ${d.status.replace('_', ' ').toUpperCase()}`;

                modal.classList.remove('hidden');
            }
        })
        .catch(err => {
            console.error('Gagal mengambil data detail program', err);
        });
    }

    function closeProgramDetail() {
        const modal = document.getElementById('programDetailModal');
        if (modal) modal.classList.add('hidden');
    }

    // Close on backdrop click
    document.getElementById('programDetailModal')?.addEventListener('click', function(e) {
        if (e.target === this) closeProgramDetail();
    });
</script>
@endpush

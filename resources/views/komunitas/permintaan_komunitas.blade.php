@extends('layouts.admin')
@section('title', 'Permintaan Komunitas')
@section('content')

        <!-- PAGE BODY -->
        <div class="p-9 flex flex-col gap-[26px]"> 
              
        <div class="flex flex-col gap-1.5">
                <span class="text-[12px] text-brand-muted">Admin / Komunitas </span>
                <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-[1.25]">
                    Komunitas
                </h1>
                <p class="text-[14px] text-brand-muted leading-[1.55]">
                    Kelola ruang dukungan bersama, tanpa membuka identitas atau kontak anggota.
                </p>
            </div>

            <!-- Summary stats -->
            <div class="grid grid-cols-3 gap-4 mb-6">
                <div class="bg-white rounded-[12px] border border-brand-border px-5 py-4 flex flex-col gap-1">
                    <span class="text-[11px] text-brand-muted uppercase tracking-wider">Total Komunitas</span>
                    <span class="text-[26px] font-semibold text-brand-dark">{{ $komunitasList->count() }}</span>
                </div>
                <div class="bg-white rounded-[12px] border border-brand-border px-5 py-4 flex flex-col gap-1">
                    <span class="text-[11px] text-brand-muted uppercase tracking-wider">Total Permintaan Menunggu</span>
                    <span class="text-[26px] font-semibold text-brand-purple">{{ $komunitasList->sum('total_menunggu') }}</span>
                </div>
                <div class="bg-white rounded-[12px] border border-brand-border px-5 py-4 flex flex-col gap-1">
                    <span class="text-[11px] text-brand-muted uppercase tracking-wider">Total Anggota Aktif</span>
                    <span class="text-[26px] font-semibold text-brand-green">{{ $komunitasList->sum('total_anggota') }}</span>
                </div>
            </div>

            <!-- Daftar Komunitas -->
            @if($komunitasList->isEmpty())
                <div class="bg-white rounded-[16px] border border-brand-border p-12 text-center">
                    <img src="{{ asset('assets/icons/heart-handshake.svg') }}" class="w-12 h-12 mx-auto mb-4 opacity-30" alt="">
                    <p class="text-brand-muted text-[14px]">Belum ada komunitas yang terdaftar.</p>
                    <a href="{{ route('adminkomunitas.create') }}" class="mt-4 inline-block text-[13px] text-brand-purple font-medium hover:underline">
                        + Tambah Komunitas
                    </a>
                </div>
            @else
                <div id="listKomunitas" class="grid grid-cols-1 gap-3">
                    @foreach($komunitasList as $komunitas)
                        <a
                            href="{{ route('adminkomunitas.permintaan', $komunitas->id_komunitas) }}"
                            class="komunitas-card bg-white rounded-[14px] border border-brand-border px-6 py-5 flex items-center justify-between gap-4 hover:border-brand-purple hover:shadow-sm transition-all group"
                            data-nama="{{ strtolower($komunitas->nama_komunitas) }}"
                            data-wilayah="{{ strtolower($komunitas->wilayah) }}"
                        >
                            <!-- Info Komunitas -->
                            <div class="flex items-center gap-4 flex-1 min-w-0">
                                <!-- Icon / Avatar komunitas -->
                                <div class="w-11 h-11 rounded-full bg-brand-purpleLight flex items-center justify-center shrink-0 group-hover:bg-brand-purple transition-colors">
                                    <img src="{{ asset('assets/icons/heart-handshake.svg') }}" class="w-5 h-5 group-hover:brightness-0 group-hover:invert transition-all" alt="">
                                </div>

                                <div class="flex flex-col gap-0.5 min-w-0">
                                    <span class="text-[14px] font-semibold text-brand-dark group-hover:text-brand-purple truncate">
                                        {{ $komunitas->nama_komunitas }}
                                    </span>
                                    <div class="flex items-center gap-2 text-[12px] text-brand-muted">
                                        <span>{{ $komunitas->wilayah }}</span>
                                        <span class="w-1 h-1 rounded-full bg-brand-border inline-block"></span>
                                        <span class="{{ $komunitas->status_komunitas === 'aktif' ? 'text-brand-green' : 'text-brand-muted' }}">
                                            {{ ucfirst($komunitas->status_komunitas) }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Badge Stats -->
                            <div class="flex items-center gap-6 shrink-0">
                                <!-- Anggota aktif -->
                                <div class="flex flex-col items-center gap-0.5">
                                    <span class="text-[18px] font-semibold text-brand-green">{{ $komunitas->total_anggota }}</span>
                                    <span class="text-[11px] text-brand-muted">Anggota Aktif</span>
                                </div>

                                <!-- Permintaan menunggu -->
                                <div class="flex flex-col items-center gap-0.5">
                                    @if($komunitas->total_menunggu > 0)
                                        <span class="text-[18px] font-semibold text-brand-purple">{{ $komunitas->total_menunggu }}</span>
                                        <span class="text-[11px] text-brand-muted">Menunggu</span>
                                    @else
                                        <span class="text-[18px] font-semibold text-brand-muted/50">0</span>
                                        <span class="text-[11px] text-brand-muted/50">Menunggu</span>
                                    @endif
                                </div>

                                <!-- Badge menunggu (hanya jika ada) -->
                                @if($komunitas->total_menunggu > 0)
                                    <div class="bg-brand-purpleSoft rounded-full px-3 py-1 flex items-center gap-1.5">
                                        <span class="w-2 h-2 rounded-full bg-brand-purple inline-block"></span>
                                        <span class="text-[12px] font-medium text-brand-purple">
                                            {{ $komunitas->total_menunggu }} permintaan
                                        </span>
                                    </div>
                                @else
                                    <div class="bg-brand-bg rounded-full px-3 py-1 flex items-center gap-1.5">
                                        <span class="text-[12px] text-brand-muted/60">Tidak ada permintaan</span>
                                    </div>
                                @endif

                                <!-- Chevron -->
                                <img src="{{ asset('assets/icons/chevron-down.svg') }}" class="w-4 h-4 text-brand-muted -rotate-90 opacity-40 group-hover:opacity-100 group-hover:text-brand-purple transition-all" alt="">
                            </div>
                        </a>
                    @endforeach
                </div>

                <!-- Empty state setelah filter -->
                <div id="emptySearch" class="hidden text-center py-12">
                    <p class="text-brand-muted text-[14px]">Tidak ada komunitas yang cocok dengan pencarian.</p>
                </div>
            @endif
        </div>


    <script>
        // Filter komunitas berdasarkan nama / wilayah
        const searchInput = document.getElementById('searchKomunitas');
        const cards = document.querySelectorAll('.komunitas-card');
        const emptySearch = document.getElementById('emptySearch');

        if (searchInput) {
            searchInput.addEventListener('input', function () {
                const query = this.value.toLowerCase().trim();
                let visible = 0;
                cards.forEach(card => {
                    const nama = card.dataset.nama || '';
                    const wilayah = card.dataset.wilayah || '';
                    const match = nama.includes(query) || wilayah.includes(query);
                    card.style.display = match ? '' : 'none';
                    if (match) visible++;
                });
                if (emptySearch) {
                    emptySearch.classList.toggle('hidden', visible > 0 || query === '');
                }
            });
        }
    </script>
@endsection


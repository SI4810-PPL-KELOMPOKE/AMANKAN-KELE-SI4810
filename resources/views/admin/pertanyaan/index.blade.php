@extends('layouts.admin')

@section('title', 'Pengaturan Pertanyaan Laporan')

@section('content')
<div class="px-9 py-7 flex flex-col gap-6 relative">

    <!-- Header Halaman -->
    <div class="flex flex-col gap-1">
        <p class="text-[12px] text-brand-muted">Admin / Pengaturan pertanyaan / A02</p>
        <h1 class="text-[28px] font-bold text-brand-dark tracking-tight">Pengaturan pertanyaan laporan</h1>
        <p class="text-[13px] text-brand-muted">Atur formulir pelaporan tanpa mengurangi perlindungan privasi.</p>
    </div>

    <!-- Banner Aturan Privasi Terkunci -->
    <div class="bg-brand-greenLight border border-[#d6e4da] rounded-2xl px-5 py-4 flex items-start gap-3.5">
        <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="w-5 h-5 mt-0.5 shrink-0">
        <div class="flex flex-col gap-0.5">
            <p class="text-[13px] font-semibold text-brand-dark">Aturan privasi tidak dapat diubah</p>
            <p class="text-[12px] text-brand-muted">Bukti bersifat opsional. Pelapor dapat memilih anonim; identitas tidak ditampilkan kepada admin. Perubahan hanya berlaku pada formulir baru.</p>
        </div>
    </div>

    <!-- Kartu Struktur Formulir · Versi 3 (Sesuai Mockup A02) -->
    <div class="bg-white border border-brand-border rounded-2xl p-6 flex flex-col gap-5">
        <h2 class="text-[16px] font-bold text-brand-dark">Struktur formulir · Versi 3</h2>

        <div class="flex flex-wrap items-center gap-2.5">
            <span class="px-3.5 py-2 rounded-full bg-brand-draftLight text-brand-draft text-[11px] font-semibold">
                Draf perubahan
            </span>
            <a href="{{ route('admin.pertanyaan.create') }}" class="px-4 py-2 rounded-xl bg-brand-purple text-white text-[12px] font-semibold hover:opacity-95">
                + Tambah pertanyaan
            </a>
            <a href="{{ route('laporan.create') }}" target="_blank" class="px-4 py-2 rounded-xl border border-brand-border text-[12px] font-semibold text-brand-dark hover:bg-brand-bg">
                Pratinjau formulir
            </a>
            <button type="button" onclick="document.getElementById('modalPublikasi').classList.remove('hidden')" class="px-4 py-2 rounded-xl border border-brand-border text-[12px] font-semibold text-brand-dark hover:bg-brand-bg">
                Publikasikan
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-brand-bg text-[11px] font-semibold text-brand-muted border-b border-brand-border">
                        <th class="py-3 px-4 rounded-l-lg">Urutan</th>
                        <th class="py-3 px-4">Label pertanyaan</th>
                        <th class="py-3 px-4">Tipe jawaban</th>
                        <th class="py-3 px-4">Ketentuan</th>
                        <th class="py-3 px-4 rounded-r-lg">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-border text-[13px]">
                    @php
                        $fieldInti = [
                            ['urutan' => '01', 'label' => 'Jenis kekerasan', 'tipe' => 'Pilihan tunggal', 'ketentuan' => 'Wajib · Inti'],
                            ['urutan' => '02', 'label' => 'Tanggal kejadian', 'tipe' => 'Tanggal', 'ketentuan' => 'Wajib · Inti'],
                            ['urutan' => '03', 'label' => 'Lokasi / wilayah kejadian', 'tipe' => 'Pilihan wilayah', 'ketentuan' => 'Wajib · Inti'],
                            ['urutan' => '04', 'label' => 'Kronologi kejadian', 'tipe' => 'Teks panjang', 'ketentuan' => 'Wajib · Inti'],
                            ['urutan' => '05', 'label' => 'Bukti pendukung', 'tipe' => 'Unggah berkas', 'ketentuan' => 'Opsional · Inti'],
                            ['urutan' => '06', 'label' => 'Kirim sebagai anonim', 'tipe' => 'Pilihan privasi', 'ketentuan' => 'Terkunci · Inti'],
                        ];
                    @endphp
                    @foreach($fieldInti as $inti)
                        <tr class="hover:bg-brand-bg/40 transition-colors">
                            <td class="py-3.5 px-4 font-bold text-brand-dark">↕ {{ $inti['urutan'] }}</td>
                            <td class="py-3.5 px-4 text-brand-dark font-medium">{{ $inti['label'] }}</td>
                            <td class="py-3.5 px-4 text-brand-dark">{{ $inti['tipe'] }}</td>
                            <td class="py-3.5 px-4">
                                <span class="px-3 py-1 rounded-full bg-brand-purpleLight text-brand-purple text-[11px] font-semibold">
                                    {{ $inti['ketentuan'] }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4">
                                <button type="button" onclick="bukaModalFieldTerkunci('{{ $inti['label'] }}')" class="font-semibold text-brand-muted hover:text-brand-purple flex items-center gap-1 group text-[13px]" title="Field inti terkunci oleh sistem">
                                    <span>Edit →</span>
                                    <svg class="w-3.5 h-3.5 text-brand-muted group-hover:text-brand-purple inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2" stroke-width="2"/>
                                        <path d="M7 11V7a5 5 0 0 1 10 0v4" stroke-width="2"/>
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @endforeach

                    @foreach($daftarPertanyaan as $q)
                        @php
                            $labelTipe = match($q->tipe_isian) {
                                'teks'          => 'Teks singkat',
                                'paragraf'      => 'Teks panjang',
                                'pilihan_ganda' => 'Pilihan tunggal',
                                'checkbox'      => 'Pilihan jamak',
                                'tanggal'       => 'Tanggal',
                                'angka'         => 'Angka',
                                default         => ucfirst($q->tipe_isian),
                            };
                            $nomorUrutTampil = 6 + $loop->iteration;
                        @endphp
                        <tr class="hover:bg-brand-bg/50 transition-colors">
                            <td class="py-4 px-4 font-bold text-brand-dark">↕ {{ str_pad($nomorUrutTampil, 2, '0', STR_PAD_LEFT) }}</td>
                            <td class="py-4 px-4 text-brand-dark font-medium">{{ $q->teks_pertanyaan }}</td>
                            <td class="py-4 px-4 text-brand-dark">{{ $labelTipe }}</td>
                            <td class="py-4 px-4">
                                <span class="px-3 py-1 rounded-full bg-brand-purpleLight text-brand-purple text-[11px] font-semibold">
                                    {{ $q->wajib_diisi ? 'Wajib diisi' : 'Opsional' }}
                                </span>
                            </td>
                            <td class="py-4 px-4">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('admin.pertanyaan.edit', $q->id_pertanyaan) }}" class="font-semibold text-brand-dark hover:text-brand-purple">
                                        Edit →
                                    </a>
                                    <form method="POST" action="{{ route('admin.pertanyaan.destroy', $q->id_pertanyaan) }}" onsubmit="return confirm('Hapus pertanyaan ini dari formulir?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-[12px] font-semibold text-red-600 hover:underline">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <p class="text-[11px] text-brand-muted">
            Gunakan kontrol ↕ untuk mengatur urutan. Pengubahan label atau penambahan pertanyaan berlaku untuk laporan baru.
        </p>
    </div>

    <!-- Panel Bawah: Pratinjau Formulir Pelapor & Status Publikasi -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
        <div class="bg-white border border-brand-border rounded-2xl p-6 flex flex-col gap-4">
            <h3 class="text-[16px] font-bold text-brand-dark">Pratinjau formulir pelapor</h3>

            <div class="flex flex-col gap-3">
                <div>
                    <label class="text-[12px] font-semibold text-brand-dark block mb-1">Jenis kekerasan · wajib</label>
                    <div class="h-10 px-3.5 rounded-xl border border-brand-border bg-brand-bg flex items-center text-[12px] text-brand-muted">
                        Pilih jenis kekerasan ⌄
                    </div>
                </div>

                <div>
                    <label class="text-[12px] font-semibold text-brand-dark block mb-1">Bukti pendukung · opsional</label>
                    <div class="h-10 px-3.5 rounded-xl border border-brand-border bg-brand-bg flex items-center text-[12px] text-brand-muted">
                        + Pilih berkas
                    </div>
                    <span class="text-[11px] text-brand-muted mt-1 block">Kamu tetap dapat melapor tanpa bukti.</span>
                </div>

                <div>
                    <label class="text-[12px] font-semibold text-brand-dark block mb-1">Kirim sebagai anonim</label>
                    <div class="h-10 px-3.5 rounded-xl border border-brand-border bg-brand-bg flex items-center justify-between text-[12px] text-brand-dark">
                        <span>✓ Ya, lindungi identitas saya</span>
                        <span class="text-[11px] text-brand-muted">Terkunci</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white border border-brand-border rounded-2xl p-6 flex flex-col gap-3">
            <h3 class="text-[16px] font-bold text-brand-dark">Status publikasi formulir</h3>
            <p class="text-[12px] text-brand-muted leading-relaxed">
                Perubahan struktur formulir hanya diterapkan pada laporan baru yang dikirim setelah dipublikasikan.
            </p>
            <div class="bg-brand-greenLight border border-[#d6e4da] rounded-xl p-4 mt-auto flex items-start gap-3">
                <img src="{{ asset('assets/icons/shield-check.svg') }}" alt="" class="w-4 h-4 mt-0.5 shrink-0">
                <div>
                    <p class="text-[12px] font-semibold text-brand-dark">Belum dipublikasikan</p>
                    <p class="text-[11px] text-brand-muted mt-0.5">Draf tersimpan hanya di pengelolaan admin. Klik tombol Publikasikan untuk mengaktifkan versi 3.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Publikasikan Pertanyaan Laporan (Sesuai Mockup A02) -->
    <div id="modalPublikasi" class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4 hidden">
        <div class="bg-white border border-brand-border rounded-2xl shadow-xl max-w-lg w-full p-6 flex flex-col gap-4">
            <div class="flex items-center justify-between">
                <h3 class="text-[17px] font-bold text-brand-dark">Publikasikan pertanyaan laporan?</h3>
                <button type="button" onclick="document.getElementById('modalPublikasi').classList.add('hidden')" class="text-brand-muted hover:text-brand-dark text-sm">✕</button>
            </div>

            <p class="text-[12px] text-brand-muted leading-relaxed">
                Versi 3 akan digunakan pada laporan baru setelah diterbitkan. Jawaban dan laporan yang sudah dikirim tidak berubah.
            </p>

            <div class="bg-brand-purpleLight/70 rounded-xl p-4 text-[12px] text-brand-dark leading-relaxed">
                6 field inti tetap tersedia. Bukti selalu opsional; pilihan anonim dan perlindungan identitas tidak dapat dinonaktifkan.
            </div>

            <p class="text-[11px] text-brand-muted leading-relaxed">
                Hasil setelah konfirmasi: versi 3 aktif dan perubahan dicatat atas nama Admin. Tidak mengirim isi laporan dalam notifikasi.
            </p>

            <div class="flex items-center gap-2.5 pt-1">
                <button type="button" onclick="document.getElementById('modalPublikasi').classList.add('hidden')" class="px-4 h-10 rounded-xl border border-brand-border text-[12px] font-semibold text-brand-dark hover:bg-brand-bg">
                    Batal
                </button>
                <button type="button" onclick="document.getElementById('modalPublikasi').classList.add('hidden')" class="px-5 h-10 rounded-xl bg-brand-purple text-white text-[12px] font-semibold hover:opacity-95">
                    Ya, publikasikan
                </button>
            </div>
        </div>
    </div>

    <!-- Modal Informasi Field Inti Terkunci (Pemberitahuan Bisnis & Keamanan) -->
    <div id="modalFieldTerkunci" class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4 hidden">
        <div class="bg-white border border-brand-border rounded-2xl shadow-xl max-w-md w-full p-6 flex flex-col gap-4">
            <div class="flex items-start gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-brand-purpleLight text-brand-purple flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2" stroke-width="2"/>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4" stroke-width="2"/>
                    </svg>
                </div>
                <div class="flex flex-col gap-0.5">
                    <h3 class="text-[16px] font-bold text-brand-dark">Field Inti Sistem Terkunci</h3>
                    <p id="labelFieldTerkunci" class="text-[12px] font-semibold text-brand-purple"></p>
                </div>
            </div>

            <div class="bg-brand-bg rounded-xl p-4 text-[12px] text-brand-dark leading-relaxed flex flex-col gap-2">
                <p>
                    Pertanyaan ini adalah <strong>field inti bawaan sistem AMANKAN</strong> yang terikat langsung dengan skema database utama laporan dan regulasi keamanan data.
                </p>
                <p class="text-[11px] text-brand-muted">
                    Sesuai spesifikasi sistem (Mockup A02): <em>"6 field inti tetap terkunci. Pilihan anonim dan perlindungan identitas tidak dapat dinonaktifkan."</em>
                </p>
            </div>

            <div class="flex justify-end pt-1">
                <button type="button" onclick="document.getElementById('modalFieldTerkunci').classList.add('hidden')" class="px-5 h-10 rounded-xl bg-brand-dark text-white text-[12px] font-semibold hover:opacity-90">
                    Saya Mengerti
                </button>
            </div>
        </div>
    </div>

    <script>
        function bukaModalFieldTerkunci(label) {
            document.getElementById('labelFieldTerkunci').innerText = 'Field: ' + label;
            document.getElementById('modalFieldTerkunci').classList.remove('hidden');
        }
    </script>

</div>
@endsection

@extends('layouts.admin')

@section('title', 'Profil Admin')

@section('content')
<div class="px-5 sm:px-9 py-7 flex flex-col gap-6">

    <!-- Header Halaman (Sesuai Mockup A22) -->
    <div class="flex flex-col gap-1">
        <p class="text-[12px] text-brand-muted">Admin / Profil / A22</p>
        <h1 class="text-[28px] font-bold text-brand-dark tracking-tight">Profil admin</h1>
        <p class="text-[13px] text-brand-muted">
            Kelola preferensi akun. Hak akses hanya dapat diubah oleh pengelola berwenang.
        </p>
    </div>

    <!-- Banner Hijau Keamanan Akun (Sesuai Mockup A22) -->
    <div class="bg-brand-greenLight border border-[#d6e4da] rounded-2xl px-5 py-4 flex items-start gap-3.5">
        <svg class="w-5 h-5 text-brand-green mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
        </svg>
        <div class="flex flex-col gap-0.5">
            <p class="text-[13px] font-semibold text-brand-dark">Perlindungan akun &amp; batas kewenangan</p>
            <p class="text-[12px] text-brand-muted">
                Kata sandi disimpan terenkripsi dengan bcrypt. Tidak ada fitur untuk menaikkan peran atau membuka akses sendiri.
            </p>
        </div>
    </div>

    <!-- Error Validasi Global -->
    @if($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-[13px]">
            <p class="font-semibold mb-1">Periksa kembali data yang dimasukkan:</p>
            <ul class="list-disc pl-5 space-y-0.5 text-[12px]">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if($errors->passwordUpdate->any())
        <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-[13px]">
            <p class="font-semibold mb-1">Gagal memperbarui kata sandi:</p>
            <ul class="list-disc pl-5 space-y-0.5 text-[12px]">
                @foreach($errors->passwordUpdate->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Grid Utama 2 Kolom (Sesuai Mockup A22) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

        <!-- KOLOM KIRI (2/3 Lebar): Informasi Akun, Notifikasi, & Simpan Preferensi -->
        <div class="lg:col-span-2 flex flex-col gap-6">
            <form method="POST" action="{{ route('admin.profil.update') }}" id="formProfilAdmin" class="flex flex-col gap-6">
                @csrf
                @method('PUT')

                <!-- Kartu 1: Informasi Akun -->
                <div class="bg-white border border-brand-border rounded-2xl p-6 flex flex-col gap-4">
                    <h2 class="text-[16px] font-bold text-brand-dark">Informasi akun</h2>

                    <!-- Nama / Alias Admin -->
                    <div class="flex flex-col gap-1.5">
                        <label for="nama_admin" class="text-[12px] font-semibold text-brand-dark">Alias / Nama admin</label>
                        <input type="text"
                               id="nama_admin"
                               name="nama_admin"
                               value="{{ old('nama_admin', $admin->nama_admin) }}"
                               required
                               maxlength="100"
                               class="h-11 px-4 rounded-xl border border-brand-border bg-white text-[13px] text-brand-dark focus:outline-none focus:border-brand-purple">
                        @error('nama_admin')
                            <span class="text-[11px] text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Email & Nomor HP -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1.5">
                            <label for="email" class="text-[12px] font-semibold text-brand-dark">Email akun</label>
                            <input type="email"
                                   id="email"
                                   name="email"
                                   value="{{ old('email', $admin->email) }}"
                                   required
                                   maxlength="100"
                                   class="h-11 px-4 rounded-xl border border-brand-border bg-white text-[13px] text-brand-dark focus:outline-none focus:border-brand-purple">
                            @error('email')
                                <span class="text-[11px] text-red-600">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="nomor_hp" class="text-[12px] font-semibold text-brand-dark">Nomor HP</label>
                            <input type="text"
                                   id="nomor_hp"
                                   name="nomor_hp"
                                   value="{{ old('nomor_hp', $admin->nomor_hp) }}"
                                   required
                                   maxlength="20"
                                   placeholder="08xxxxxxxxxx"
                                   class="h-11 px-4 rounded-xl border border-brand-border bg-white text-[13px] text-brand-dark focus:outline-none focus:border-brand-purple">
                            @error('nomor_hp')
                                <span class="text-[11px] text-red-600">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Peran & Lingkup Wilayah (Read-Only sesuai Mockup A22) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex flex-col gap-1.5">
                            <label class="text-[12px] font-semibold text-brand-dark">Peran · hanya baca</label>
                            <div class="h-11 px-4 rounded-xl border border-brand-border bg-brand-bg flex items-center justify-between text-[13px] text-brand-muted">
                                <span>Admin operasional</span>
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                            </div>
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label class="text-[12px] font-semibold text-brand-dark">Lingkup wilayah · hanya baca</label>
                            <div class="h-11 px-4 rounded-xl border border-brand-border bg-brand-bg flex items-center justify-between text-[13px] text-brand-muted">
                                <span>Jawa Barat</span>
                                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Scope Akses (Read-Only sesuai Mockup A22) -->
                    <div class="flex flex-col gap-1.5">
                        <label class="text-[12px] font-semibold text-brand-dark">Scope akses · hanya baca</label>
                        <div class="p-4 rounded-xl border border-brand-border bg-brand-bg flex items-start justify-between gap-3 text-[13px] text-brand-muted leading-relaxed">
                            <span>Verifikasi laporan, program, layanan, komunitas, pengaduan, artikel dan koordinasi jadwal.</span>
                            <svg class="w-4 h-4 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                        </div>
                        <p class="text-[11px] text-brand-muted">
                            Perubahan scope: ajukan kepada pengelola akses, bukan melalui profil.
                        </p>
                    </div>
                </div>

                <!-- Kartu 2: Notifikasi (Sesuai Mockup A22) -->
                <div class="bg-white border border-brand-border rounded-2xl p-6 flex flex-col gap-4">
                    <h2 class="text-[16px] font-bold text-brand-dark">Notifikasi</h2>

                    <div class="flex flex-col gap-3 text-[13px] text-brand-dark">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" checked class="w-4 h-4 rounded accent-brand-purple">
                            <span>Pembaruan antrean operasional melalui platform</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" checked class="w-4 h-4 rounded accent-brand-purple">
                            <span>Pengingat tugas dan agenda</span>
                        </label>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" checked class="w-4 h-4 rounded accent-brand-purple">
                            <span>Ringkasan email tanpa isi laporan atau pengaduan</span>
                        </label>
                    </div>

                    <div class="bg-brand-purpleLight/70 rounded-xl p-4 flex items-start gap-3">
                        <svg class="w-4 h-4 text-brand-purple mt-0.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="16" x2="12" y2="12"/>
                            <line x1="12" y1="8" x2="12.01" y2="8"/>
                        </svg>
                        <div class="flex flex-col gap-0.5">
                            <p class="text-[12px] font-semibold text-brand-dark">Pratinjau notifikasi</p>
                            <p class="text-[12px] text-brand-muted">
                                Ada pembaruan tugas di AMANKAN. Masuk ke platform untuk melihat status.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Kartu 3: Simpan Preferensi (Sesuai Mockup A22) -->
                <div class="bg-white border border-brand-border rounded-2xl p-6 flex flex-col gap-4">
                    <div>
                        <h2 class="text-[16px] font-bold text-brand-dark">Simpan preferensi</h2>
                        <p class="text-[12px] text-brand-muted mt-1">
                            Perubahan nama, email, dan kontak tidak mengubah role atau scope akses. Kata sandi diperbarui secara terpisah.
                        </p>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <button type="submit" class="px-5 h-10 rounded-xl bg-brand-purple text-white text-[13px] font-semibold hover:opacity-95 transition">
                            Simpan profil
                        </button>
                        <button type="reset" class="px-5 h-10 rounded-xl border border-brand-border bg-white text-[13px] font-semibold text-brand-dark hover:bg-brand-bg transition">
                            Batal
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- KOLOM KANAN (1/3 Lebar): Keamanan Akun (Ubah Kata Sandi) & Batas Kewenangan -->
        <div class="flex flex-col gap-6">

            <!-- Kartu Keamanan Akun -->
            <div class="bg-white border border-brand-border rounded-2xl p-6 flex flex-col gap-4">
                <h2 class="text-[16px] font-bold text-brand-dark">Keamanan akun</h2>

                <div class="flex flex-col gap-2.5 pb-3 border-b border-brand-border">
                    <div>
                        <p class="text-[11px] text-brand-muted">Enkripsi kredensial</p>
                        <p class="text-[13px] font-semibold text-brand-dark">Aktif · bcrypt hashing</p>
                    </div>
                    <div>
                        <p class="text-[11px] text-brand-muted">ID Admin</p>
                        <p class="text-[13px] font-semibold text-brand-dark">ADM-{{ str_pad($admin->id_admin, 4, '0', STR_PAD_LEFT) }}</p>
                    </div>
                </div>

                <!-- Form Ubah Kata Sandi -->
                <form method="POST" action="{{ route('admin.profil.updatePassword') }}" class="flex flex-col gap-3.5">
                    @csrf
                    @method('PUT')

                    <div class="flex flex-col gap-1.5">
                        <label for="kata_sandi_lama" class="text-[12px] font-semibold text-brand-dark">Kata sandi saat ini</label>
                        <input type="password"
                               id="kata_sandi_lama"
                               name="kata_sandi_lama"
                               required
                               placeholder="Masukkan kata sandi saat ini"
                               class="h-11 px-4 rounded-xl border border-brand-border bg-white text-[13px] text-brand-dark focus:outline-none focus:border-brand-purple">
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="kata_sandi_baru" class="text-[12px] font-semibold text-brand-dark">Kata sandi baru</label>
                        <input type="password"
                               id="kata_sandi_baru"
                               name="kata_sandi_baru"
                               required
                               minlength="8"
                               placeholder="Minimal 8 karakter"
                               class="h-11 px-4 rounded-xl border border-brand-border bg-white text-[13px] text-brand-dark focus:outline-none focus:border-brand-purple">
                        <span class="text-[11px] text-brand-muted">Minimal 8 karakter; jangan gunakan data pribadi.</span>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="kata_sandi_baru_confirmation" class="text-[12px] font-semibold text-brand-dark">Konfirmasi kata sandi baru</label>
                        <input type="password"
                               id="kata_sandi_baru_confirmation"
                               name="kata_sandi_baru_confirmation"
                               required
                               minlength="8"
                               placeholder="Ulangi kata sandi baru"
                               class="h-11 px-4 rounded-xl border border-brand-border bg-white text-[13px] text-brand-dark focus:outline-none focus:border-brand-purple">
                    </div>

                    <button type="submit" class="mt-1 px-5 h-10 rounded-xl bg-brand-purple text-white text-[13px] font-semibold hover:opacity-95 transition">
                        Perbarui kata sandi
                    </button>
                </form>
            </div>

            <!-- Kartu Batas Kewenangan (Sesuai Mockup A22) -->
            <div class="bg-white border border-brand-border rounded-2xl p-6 flex flex-col gap-3">
                <h2 class="text-[16px] font-bold text-brand-dark">Batas kewenangan</h2>
                <p class="text-[12px] text-brand-muted leading-relaxed">
                    Admin tidak dapat membaca catatan klinis psikolog atau jurnal pribadi pengguna.
                </p>
                <p class="text-[12px] text-brand-muted leading-relaxed">
                    Identitas pelapor anonim tetap tersembunyi, termasuk saat membuka histori laporan.
                </p>
            </div>

        </div>
    </div>

</div>
@endsection

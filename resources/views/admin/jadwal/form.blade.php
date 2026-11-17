@extends('layouts.admin')

@php
    $ubah = (bool) $jadwal;
    $kartu = 'bg-white border border-brand-border rounded-[20px] p-6 shadow-[0px_6px_24px_0px_rgba(73,54,83,0.04)]';
    $input = 'h-[46px] w-full px-3.5 rounded-[8px] border bg-white text-[14px] focus:outline-none focus:border-brand-purple';
    $nilai = fn ($kolom, $bawaan = '') => old($kolom, $bawaan);
    $tanggalAwalForm = $ubah ? \Carbon\Carbon::parse($jadwal->tanggal_konsultasi)->toDateString() : ($tanggalAwal ?: '');
@endphp

@section('title', $ubah ? 'Ubah Jadwal Konsultasi' : 'Tambah Jadwal Konsultasi')

@section('content')
<form method="POST" action="{{ $ubah ? route('admin.jadwal.update', $jadwal->id_jadwal) : route('admin.jadwal.store') }}" class="p-9 flex flex-col gap-6" novalidate>
    @csrf
    @if($ubah) @method('PUT') @endif

    <div class="flex flex-col gap-1.5">
        <span class="text-[12px] text-brand-muted">
            <a href="{{ route('admin.jadwal.index') }}" class="hover:underline">Admin / Jadwal konsultasi</a> / {{ $ubah ? 'Ubah' : 'Tambah' }}
        </span>
        <h1 class="text-[30px] font-semibold text-brand-purple tracking-[-0.6px] leading-tight">{{ $ubah ? 'Ubah jadwal konsultasi' : 'Tambah jadwal konsultasi' }}</h1>
        <p class="text-[14px] text-brand-muted">Atur tanggal, waktu, kapasitas, dan psikolog yang bertugas. Sistem memeriksa bentrok waktu sebelum menyimpan.</p>
    </div>

    @if($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm" role="alert">
            <div class="font-semibold mb-1">Harap periksa isian formulir:</div>
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="flex flex-col lg:flex-row gap-6 items-start">
        <div class="flex-1 flex flex-col gap-6 min-w-0 w-full">
            <section class="{{ $kartu }} flex flex-col gap-4">
                <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Penugasan psikolog</h2>
                <label class="flex flex-col gap-1.5">
                    <span class="text-[13px] font-semibold">Psikolog penanggung jawab · wajib</span>
                    <select name="id_psikolog" class="{{ $input }} {{ $errors->has('id_psikolog') ? 'border-red-400' : 'border-brand-border' }}">
                        <option value="">Pilih psikolog</option>
                        @foreach($psikologs as $p)
                            <option value="{{ $p->id_psikolog }}" @selected((string) $nilai('id_psikolog', $jadwal->id_psikolog ?? '') === (string) $p->id_psikolog)>
                                {{ $p->nama_psikolog }} · {{ $p->spesialisasi }}
                            </option>
                        @endforeach
                    </select>
                    @if($ubah && $jumlahAktif > 0)
                        <span class="text-[12px] text-brand-muted">Jadwal ini sudah memiliki {{ $jumlahAktif }} permintaan aktif, jadi psikolog tidak dapat diganti.</span>
                    @endif
                </label>
            </section>

            <section class="{{ $kartu }} flex flex-col gap-4">
                <h2 class="text-[19px] font-semibold text-brand-purple tracking-[-0.6px]">Waktu dan kapasitas</h2>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <label class="flex flex-col gap-1.5">
                        <span class="text-[13px] font-semibold">Tanggal konsultasi · wajib</span>
                        <input type="date" name="tanggal_konsultasi" value="{{ $nilai('tanggal_konsultasi', $tanggalAwalForm) }}"
                               class="{{ $input }} {{ $errors->has('tanggal_konsultasi') ? 'border-red-400' : 'border-brand-border' }}">
                    </label>
                    <label class="flex flex-col gap-1.5">
                        <span class="text-[13px] font-semibold">Waktu mulai · wajib</span>
                        <input type="time" name="waktu_mulai" value="{{ $nilai('waktu_mulai', $ubah ? substr($jadwal->waktu_mulai, 0, 5) : '') }}"
                               class="{{ $input }} {{ $errors->has('waktu_mulai') ? 'border-red-400' : 'border-brand-border' }}">
                    </label>
                    <label class="flex flex-col gap-1.5">
                        <span class="text-[13px] font-semibold">Waktu selesai · wajib</span>
                        <input type="time" name="waktu_selesai" value="{{ $nilai('waktu_selesai', $ubah ? substr($jadwal->waktu_selesai, 0, 5) : '') }}"
                               class="{{ $input }} {{ $errors->has('waktu_selesai') ? 'border-red-400' : 'border-brand-border' }}">
                    </label>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <label class="flex flex-col gap-1.5">
                        <span class="text-[13px] font-semibold">Kapasitas (orang) · wajib</span>
                        <input type="number" name="kapasitas" min="1" max="20" value="{{ $nilai('kapasitas', $jadwal->kapasitas ?? 1) }}"
                               class="{{ $input }} {{ $errors->has('kapasitas') ? 'border-red-400' : 'border-brand-border' }}">
                        <span class="text-[12px] text-brand-muted">Konsultasi individu biasanya berkapasitas 1.</span>
                    </label>
                    <label class="flex flex-col gap-1.5">
                        <span class="text-[13px] font-semibold">Status jadwal · wajib</span>
                        <select name="status_jadwal" class="{{ $input }} {{ $errors->has('status_jadwal') ? 'border-red-400' : 'border-brand-border' }}">
                            @foreach(\App\Http\Controllers\Admin\JadwalKonsultasiController::STATUS as $kode => $label)
                                <option value="{{ $kode }}" @selected($nilai('status_jadwal', $jadwal->status_jadwal ?? 'tersedia') === $kode)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </label>
                </div>
            </section>

            <div class="flex flex-wrap gap-3">
                <button type="submit" class="h-[44px] px-5 rounded-[12px] bg-brand-purple text-white text-[13px] font-semibold hover:opacity-90">
                    {{ $ubah ? 'Simpan perubahan' : 'Simpan jadwal' }}
                </button>
                <a href="{{ route('admin.jadwal.index', $ubah ? ['pekan' => $tanggalAwalForm, 'hari' => $tanggalAwalForm] : []) }}"
                   class="h-[44px] px-5 inline-flex items-center rounded-[12px] border border-brand-border bg-white text-[13px] font-semibold">Batal</a>
            </div>
        </div>

        <aside class="w-full lg:w-[320px] shrink-0 flex flex-col gap-6">
            <section class="{{ $kartu }} flex flex-col gap-3">
                <h2 class="text-[17px] font-semibold text-brand-purple">Aturan jadwal</h2>
                <ul class="text-[13px] text-brand-muted list-disc pl-4 space-y-2 leading-[1.55]">
                    <li>Waktu selesai harus setelah waktu mulai.</li>
                    <li>Satu psikolog tidak boleh punya dua jadwal yang waktunya beririsan di hari yang sama.</li>
                    <li>Jadwal baru tidak boleh di tanggal yang sudah lewat.</li>
                    <li>Jika kuota sudah terisi, status otomatis menjadi Penuh.</li>
                </ul>
            </section>
            @if($ubah)
                <section class="{{ $kartu }} flex flex-col gap-2">
                    <h2 class="text-[17px] font-semibold text-brand-purple">Permintaan pada jadwal ini</h2>
                    <p class="text-[28px] font-semibold text-brand-purple">{{ $jumlahAktif }} / {{ $jadwal->kapasitas }}</p>
                    <p class="text-[12px] text-brand-muted">Permintaan aktif (menunggu dan terkonfirmasi). Isi permintaan dan catatan klinis tidak ditampilkan di ruang admin.</p>
                </section>
            @endif
        </aside>
    </div>
</form>
@endsection

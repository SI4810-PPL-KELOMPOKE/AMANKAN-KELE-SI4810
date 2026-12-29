@extends('layouts.pengguna')

@section('title', 'Ulasan Program')

@push('styles')
<style>
    .ulasan-page {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .ulasan-breadcrumb {
        font-size: 12px;
        color: #756c78;
        margin-bottom: 6px;
    }

    .ulasan-title {
        font-size: 26px;
        font-weight: 700;
        color: #342c38;
        margin: 0 0 6px;
        letter-spacing: -0.02em;
    }

    .ulasan-subtitle {
        font-size: 14px;
        color: #756c78;
        margin: 0;
    }

    .ulasan-banner {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        background: #edf3ef;
        border: 1px solid #d5e4da;
        border-radius: 12px;
        padding: 14px 18px;
        color: #342c38;
    }

    .ulasan-banner-icon {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
        color: #456754;
        margin-top: 2px;
    }

    .ulasan-banner strong {
        display: block;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 2px;
    }

    .ulasan-banner p {
        margin: 0;
        font-size: 12.5px;
        color: #55645b;
        line-height: 1.5;
    }

    .ulasan-alert-success {
        background: #edf3ef;
        border: 1px solid #bfd7c7;
        color: #2f523d;
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 13px;
        font-weight: 500;
    }

    .ulasan-alert-error {
        background: #fdf0f1;
        border: 1px solid #f2c6cb;
        color: #8f2d38;
        border-radius: 10px;
        padding: 12px 16px;
        font-size: 13px;
    }

    .ulasan-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.65fr) minmax(280px, 1fr);
        gap: 20px;
        align-items: start;
    }

    .ulasan-col {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .ulasan-card {
        background: #ffffff;
        border: 1px solid #e7e0e7;
        border-radius: 16px;
        padding: 24px;
    }

    .ulasan-card-title {
        font-size: 16px;
        font-weight: 700;
        color: #342c38;
        margin: 0 0 14px;
    }

    .ulasan-status-pill {
        display: inline-flex;
        align-items: center;
        padding: 4px 12px;
        border-radius: 999px;
        background: #edf3ef;
        color: #456754;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .ulasan-program-name {
        font-size: 20px;
        font-weight: 700;
        color: #342c38;
        margin: 0 0 6px;
    }

    .ulasan-program-meta {
        font-size: 13px;
        color: #756c78;
        margin: 0 0 20px;
    }

    .ulasan-label {
        display: block;
        font-size: 13px;
        font-weight: 600;
        color: #342c38;
        margin-bottom: 10px;
    }

    .star-picker {
        display: flex;
        gap: 14px;
        align-items: flex-start;
        margin-bottom: 8px;
    }

    .star-btn {
        background: none;
        border: none;
        padding: 0;
        cursor: pointer;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 4px;
        color: #756c78;
        font-size: 12px;
        transition: transform 0.15s ease;
    }

    .star-btn:hover {
        transform: translateY(-2px);
    }

    .star-btn svg {
        width: 28px;
        height: 28px;
        stroke: #493653;
        fill: transparent;
        stroke-width: 1.7;
        transition: fill 0.15s ease, stroke 0.15s ease;
    }

    .star-btn.is-active svg {
        fill: #493653;
        stroke: #493653;
    }

    .star-caption {
        font-size: 13px;
        color: #756c78;
        margin-bottom: 18px;
    }

    .ulasan-textarea {
        width: 100%;
        min-height: 112px;
        border: 1px solid #e7e0e7;
        border-radius: 12px;
        padding: 14px;
        font-family: inherit;
        font-size: 13.5px;
        color: #342c38;
        resize: vertical;
        box-sizing: border-box;
        background: #ffffff;
    }

    .ulasan-textarea:focus {
        outline: none;
        border-color: #493653;
        box-shadow: 0 0 0 3px rgba(73, 54, 83, 0.1);
    }

    .ulasan-helper {
        font-size: 12px;
        color: #756c78;
        margin: 8px 0 16px;
    }

    .ulasan-check {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        color: #342c38;
        cursor: pointer;
        margin-bottom: 20px;
    }

    .ulasan-check input {
        width: 16px;
        height: 16px;
        accent-color: #493653;
    }

    .ulasan-submit-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #493653;
        color: #ffffff;
        border: none;
        border-radius: 12px;
        padding: 11px 22px;
        font-size: 13.5px;
        font-weight: 600;
        cursor: pointer;
        transition: opacity 0.15s ease;
    }

    .ulasan-submit-btn:hover {
        opacity: 0.92;
    }

    .ulasan-history-item {
        padding-top: 4px;
    }

    .ulasan-history-item + .ulasan-history-item {
        margin-top: 18px;
        padding-top: 18px;
        border-top: 1px solid #f0eaf0;
    }

    .ulasan-history-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 10px;
    }

    .ulasan-history-title {
        font-size: 14.5px;
        font-weight: 600;
        color: #342c38;
        margin: 0 0 3px;
    }

    .ulasan-history-sub {
        font-size: 12.5px;
        color: #756c78;
        margin: 0;
    }

    .ulasan-done-pill {
        background: #edf3ef;
        color: #456754;
        font-size: 11.5px;
        font-weight: 600;
        padding: 4px 11px;
        border-radius: 999px;
        flex-shrink: 0;
    }

    .ulasan-stars-static {
        display: flex;
        gap: 4px;
        margin-bottom: 10px;
    }

    .ulasan-stars-static svg {
        width: 15px;
        height: 15px;
        stroke: #493653;
        fill: transparent;
    }

    .ulasan-stars-static svg.filled {
        fill: #493653;
    }

    .ulasan-history-body {
        font-size: 13.5px;
        color: #342c38;
        line-height: 1.6;
        margin: 0 0 10px;
    }

    .ulasan-history-footer {
        font-size: 12px;
        color: #756c78;
        margin: 0;
    }

    .other-program-item + .other-program-item {
        margin-top: 18px;
        padding-top: 18px;
        border-top: 1px solid #f0eaf0;
    }

    .other-program-name {
        font-size: 14px;
        font-weight: 600;
        color: #342c38;
        margin: 0 0 3px;
    }

    .other-program-meta {
        font-size: 12.5px;
        color: #756c78;
        margin: 0 0 10px;
    }

    .other-program-pill {
        display: inline-block;
        background: #f5f2f5;
        color: #756c78;
        font-size: 11.5px;
        font-weight: 500;
        padding: 4px 11px;
        border-radius: 999px;
        margin-bottom: 10px;
    }

    .other-program-note {
        font-size: 12.5px;
        color: #756c78;
        line-height: 1.55;
        margin: 0;
    }

    .meaningful-card p {
        font-size: 13px;
        color: #756c78;
        line-height: 1.6;
        margin: 0 0 12px;
    }

    .meaningful-card p:last-child {
        margin-bottom: 0;
    }

    @media (max-width: 960px) {
        .ulasan-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@section('content')
<div class="ulasan-page">
    <section>
        <div class="ulasan-breadcrumb">Pemberdayaan / Ulasan program</div>
        <h1 class="ulasan-title">Pengalamanmu membantu kami belajar.</h1>
        <p class="ulasan-subtitle">Bagikan masukan untuk program yang telah kamu ikuti. Tidak ada jawaban yang harus terasa sempurna.</p>
    </section>

    <div class="ulasan-banner">
        <svg class="ulasan-banner-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
            <path d="m9 12 2 2 4-4"/>
        </svg>
        <div>
            <strong>Ulasan setelah mengikuti kegiatan</strong>
            <p>Ulasan tersedia untuk peserta dengan kehadiran tercatat. Masukanmu membantu memperbaiki kegiatan, bukan menilai perjalanan pribadimu.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="ulasan-alert-success" role="status">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="ulasan-alert-error" role="alert">{{ $errors->first() }}</div>
    @endif

    <div class="ulasan-grid">
        <div class="ulasan-col">
            {{-- Kartu Form Tulis Ulasan Program --}}
            <section class="ulasan-card">
                <h2 class="ulasan-card-title">Tulis ulasan program</h2>

                @if($eligiblePrograms->count() > 1)
                    <div style="margin-bottom: 14px;">
                        <label for="pilihProgramSelect" style="font-size: 12px; color: #756c78; display: block; margin-bottom: 6px;">Pilih program yang ingin diulas:</label>
                        <select id="pilihProgramSelect" onchange="window.location='{{ route('pengguna.ulasan.index') }}?program=' + this.value"
                                style="width: 100%; padding: 8px 12px; border: 1px solid #e7e0e7; border-radius: 10px; font-size: 13px; color: #342c38;">
                            @foreach($eligiblePrograms as $prog)
                                <option value="{{ $prog->id_program }}" {{ $prog->id_program === $activeProgram->id_program ? 'selected' : '' }}>
                                    {{ $prog->nama_program }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <span class="ulasan-status-pill">Selesai · Kehadiran: Hadir</span>
                <h3 class="ulasan-program-name">{{ $activeProgram->nama_program }}</h3>
                <p class="ulasan-program-meta">{{ $activeProgram->tanggal_label }} · {{ $activeProgram->metode_label }} · {{ $activeProgram->kode }}</p>

                <form action="{{ route('pengguna.ulasan.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="id_program" value="{{ $activeProgram->id_program }}">
                    <input type="hidden" name="nama_program" value="{{ $activeProgram->nama_program }}">
                    <input type="hidden" name="nilai_ulasan" id="nilaiUlasanInput" value="{{ old('nilai_ulasan', 4) }}">

                    <label class="ulasan-label">Penilaian kegiatan · wajib</label>
                    <div class="star-picker" id="starPicker" role="radiogroup" aria-label="Penilaian kegiatan">
                        @for($i = 1; $i <= 5; $i++)
                            <button type="button" class="star-btn" data-rating="{{ $i }}" aria-label="{{ $i }} dari 5">
                                <svg viewBox="0 0 24 24">
                                    <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3Z"/>
                                </svg>
                                <span>{{ $i }}</span>
                            </button>
                        @endfor
                    </div>
                    <div class="star-caption" id="starCaption">4 dari 5 · Bermanfaat</div>

                    <label for="komentarUlasan" class="ulasan-label">Komentar · wajib</label>
                    <textarea id="komentarUlasan"
                              name="komentar"
                              class="ulasan-textarea"
                              placeholder="Materinya membantu saya mulai menyusun anggaran. Akan lebih nyaman jika tersedia lebih banyak waktu untuk latihan."
                              required>{{ old('komentar') }}</textarea>
                    <p class="ulasan-helper">Ceritakan hal yang membantu dan yang bisa ditingkatkan. Hindari mencantumkan identitas pribadi.</p>

                    <label class="ulasan-check">
                        <input type="checkbox" name="tampilkan_nama_panggilan" value="1" checked>
                        <span>Tampilkan dengan nama panggilan saja.</span>
                    </label>

                    <div>
                        <button type="submit" class="ulasan-submit-btn">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="m22 2-7 20-4-9-9-4Z"/>
                                <path d="M22 2 11 13"/>
                            </svg>
                            <span>Kirim ulasan</span>
                        </button>
                    </div>
                </form>
            </section>

            {{-- Kartu Riwayat Ulasan Saya --}}
            <section class="ulasan-card">
                <h2 class="ulasan-card-title">Riwayat ulasan saya</h2>

                @foreach($riwayatUlasan as $ulasan)
                    <article class="ulasan-history-item">
                        <div class="ulasan-history-head">
                            <div>
                                <h3 class="ulasan-history-title">{{ $ulasan->nama_program }}</h3>
                                <p class="ulasan-history-sub">{{ $ulasan->tanggal_label }} · Kehadiran: Hadir</p>
                            </div>
                            <span class="ulasan-done-pill">Selesai</span>
                        </div>

                        <div class="ulasan-stars-static" aria-label="Rating {{ $ulasan->nilai_ulasan }} dari 5">
                            @for($s = 1; $s <= 5; $s++)
                                <svg viewBox="0 0 24 24" class="{{ $s <= $ulasan->nilai_ulasan ? 'filled' : '' }}">
                                    <path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3Z"/>
                                </svg>
                            @endfor
                        </div>

                        <p class="ulasan-history-body">{{ $ulasan->komentar }}</p>
                        <p class="ulasan-history-footer">{{ $ulasan->pengirim_label }}</p>
                    </article>
                @endforeach
            </section>
        </div>

        <aside class="ulasan-col">
            {{-- Kartu Program Lain yang Kamu Ikuti --}}
            <section class="ulasan-card">
                <h2 class="ulasan-card-title">Program lain yang kamu ikuti</h2>

                @foreach($otherPrograms as $other)
                    <div class="other-program-item">
                        <h3 class="other-program-name">{{ $other->nama_program }}</h3>
                        <p class="other-program-meta">{{ $other->tanggal_label }} · {{ $other->status_label }}</p>
                        @if(!empty($other->badge))
                            <span class="other-program-pill">{{ $other->badge }}</span>
                        @endif
                        <p class="other-program-note">{{ $other->catatan }}</p>
                    </div>
                @endforeach
            </section>

            {{-- Kartu Masukan yang Bermakna --}}
            <section class="ulasan-card meaningful-card">
                <h2 class="ulasan-card-title">Masukan yang bermakna</h2>
                <p>Apa yang paling membantumu? Apakah cara penyampaian mudah dipahami? Apa yang bisa kami lakukan agar kegiatan berikutnya lebih inklusif?</p>
                <p>Untuk menyampaikan keluhan layanan, gunakan Pusat bantuan agar dapat ditindaklanjuti.</p>
            </section>
        </aside>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const ratingLabels = {
        1: 'Kurang membantu',
        2: 'Cukup membantu',
        3: 'Baik',
        4: 'Bermanfaat',
        5: 'Sangat bermanfaat'
    };
    const hiddenInput = document.getElementById('nilaiUlasanInput');
    const captionEl = document.getElementById('starCaption');
    const buttons = Array.from(document.querySelectorAll('#starPicker .star-btn'));

    function renderStars(val) {
        const score = Math.min(5, Math.max(1, Number(val) || 4));
        if (hiddenInput) hiddenInput.value = score;
        if (captionEl) captionEl.textContent = `${score} dari 5 · ${ratingLabels[score]}`;
        buttons.forEach((btn) => {
            const r = Number(btn.getAttribute('data-rating'));
            btn.classList.toggle('is-active', r <= score);
        });
    }

    buttons.forEach((btn) => {
        btn.addEventListener('click', function () {
            renderStars(this.getAttribute('data-rating'));
        });
    });

    renderStars(hiddenInput ? hiddenInput.value : 4);
});
</script>
@endsection


@php
    $isEdit = isset($target);
    $judulVal = old('judul_target', $isEdit ? $target->judul_target : '');
    $langkahVal = old('deskripsi_target', $isEdit ? $target->deskripsi_target : '');
    $tenggatVal = old('tenggat_target', $isEdit && $target->tenggat_target ? $target->tenggat_target->format('Y-m-d') : '');
    $satuanVal = old('satuan', $isEdit ? ($target->satuan ?: 'Hari') : 'Hari');
    $totalVal = old('total_langkah', $isEdit ? $target->total_langkah : 7);
    $progresVal = old('progres_saat_ini', $isEdit ? $target->progres_saat_ini : 0);
@endphp

<section class="target-panel" aria-labelledby="headingRencanaLangkah">
    <div>
        <h2 id="headingRencanaLangkah" class="target-panel-heading">Rencana langkah kecil</h2>
        <p class="target-helper" style="margin-top: 6px;">
            Sesuaikan rencana target pribadi dengan kebutuhan dan ritmemu.
        </p>
    </div>

    <div class="target-field">
        <label for="judulTarget">Nama target *</label>
        <input
            id="judulTarget"
            name="judul_target"
            type="text"
            class="target-input {{ (isset($errors) && $errors->has('judul_target')) ? 'is-invalid' : '' }}"
            value="{{ $judulVal }}"
            placeholder="Menulis 5 menit sehari"
            maxlength="150"
            required
        >
        @if(isset($errors) && $errors->has('judul_target'))
            <p class="target-error-text">{{ $errors->first('judul_target') }}</p>
        @endif
    </div>

    <div class="target-field">
        <label for="deskripsiTarget">Langkah kecil *</label>
        <input
            id="deskripsiTarget"
            name="deskripsi_target"
            type="text"
            class="target-input {{ (isset($errors) && $errors->has('deskripsi_target')) ? 'is-invalid' : '' }}"
            value="{{ $langkahVal }}"
            placeholder="Menulis satu hal yang kurasakan"
            required
        >
        @if(isset($errors) && $errors->has('deskripsi_target'))
            <p class="target-error-text">{{ $errors->first('deskripsi_target') }}</p>
        @endif
    </div>

    <div class="target-field">
        <label for="tenggatTarget">Tenggat · opsional</label>
        <input
            id="tenggatTarget"
            name="tenggat_target"
            type="date"
            class="target-input {{ (isset($errors) && $errors->has('tenggat_target')) ? 'is-invalid' : '' }}"
            value="{{ $tenggatVal }}"
        >
        @if(isset($errors) && $errors->has('tenggat_target'))
            <p class="target-error-text">{{ $errors->first('tenggat_target') }}</p>
        @endif
    </div>

    <div class="target-field">
        <label for="satuanTarget">Satuan *</label>
        <div class="target-select-wrap">
            <select id="satuanTarget" name="satuan" class="target-select" required>
                @foreach($satuanOptions as $opt)
                    <option value="{{ $opt }}" {{ $satuanVal === $opt ? 'selected' : '' }}>{{ $opt }}</option>
                @endforeach
            </select>
            <img src="{{ asset('assets/icons/chevron-down.svg') }}" alt="" class="target-select-chevron">
        </div>
    </div>

    <div class="target-field">
        <label for="totalLangkah">Total langkah *</label>
        <input
            id="totalLangkah"
            name="total_langkah"
            type="number"
            min="1"
            class="target-input {{ (isset($errors) && $errors->has('total_langkah')) ? 'is-invalid' : '' }}"
            value="{{ $totalVal }}"
            required
        >
        @if(isset($errors) && $errors->has('total_langkah'))
            <p class="target-error-text">{{ $errors->first('total_langkah') }}</p>
        @endif
    </div>

    <div class="target-field">
        <label for="progresSaatIni">Progres saat ini *</label>
        <input
            id="progresSaatIni"
            name="progres_saat_ini"
            type="number"
            min="0"
            class="target-input {{ (isset($errors) && $errors->has('progres_saat_ini')) ? 'is-invalid' : '' }}"
            value="{{ $progresVal }}"
            required
        >
        @if(isset($errors) && $errors->has('progres_saat_ini'))
            <p class="target-error-text">{{ $errors->first('progres_saat_ini') }}</p>
        @endif
        <p id="liveProgresError" class="target-error-text" style="display: none;">
            Progres harus berada di antara 0 dan total langkah.
        </p>
    </div>

    <div class="target-progress-summary">
        <strong id="liveTargetProgressSummary">
            {{ $progresVal }} dari {{ $totalVal }} {{ strtolower($satuanVal) }} · {{ min(100, (int) round(((int) $progresVal / max(1, (int) $totalVal)) * 100)) }}%
        </strong>
        <p class="target-helper">
            Progres harus berada di antara 0 dan total langkah. Kamu dapat menyesuaikan target dengan kebutuhanmu.
        </p>
    </div>
</section>

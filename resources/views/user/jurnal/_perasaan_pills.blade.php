<div class="jurnal-field">
    <label>Perasaan · opsional</label>
    <div class="perasaan-pills-wrap">
        @foreach($perasaanOptions as $opt)
            @php
                $tone = match($opt) {
                    'Cemas' => 'rose',
                    'Belum tahu' => 'green',
                    default => 'purple',
                };
                $optId = 'perasaan_' . \Illuminate\Support\Str::slug($opt, '_');
            @endphp
            <label class="perasaan-pill-option" for="{{ $optId }}" data-tone="{{ $tone }}">
                <input
                    id="{{ $optId }}"
                    type="radio"
                    name="perasaan"
                    value="{{ $opt }}"
                    class="perasaan-pill-radio"
                    {{ $selectedPerasaan === $opt ? 'checked' : '' }}
                >
                <span class="perasaan-pill-label">
                    <span class="dot" aria-hidden="true"></span>
                    <span>{{ $opt }}</span>
                </span>
            </label>
        @endforeach
    </div>
</div>

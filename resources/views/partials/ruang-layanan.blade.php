{{-- Layout admin sudah memuat Tailwind. --}}
@unless(request()->routeIs('admin.*'))
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        theme: {
            extend: {
                colors: {
                    brand: {
                        purple: '#493653',
                        purpleLight: '#f0eaf3',
                        purpleSoft: '#f8ebed',
                        dark: '#342c38',
                        muted: '#756c78',
                        border: '#e7e0e7',
                        bg: '#faf8f6',
                        green: '#456754',
                        greenLight: '#edf3ef',
                        draft: '#98601f',
                        draftLight: '#f8f0e2'
                    }
                },
                fontFamily: {
                    sans: ['Inter', 'sans-serif'],
                }
            }
        }
    }
</script>
@endunless
<style type="text/tailwindcss">
    @layer components {
        .ruang { @apply mx-auto w-full max-w-[1260px] space-y-6 pb-9 text-[13px] leading-relaxed text-brand-dark break-words; }
        .ruang h1 { @apply mt-1 mb-2 text-[28px] md:text-[30px] font-semibold tracking-tight text-brand-purple leading-tight; }
        .ruang h2 { @apply text-[19px] leading-snug tracking-tight font-semibold text-brand-purple; }
        .ruang h3 { @apply font-semibold text-brand-purple text-base; }
        .ruang p { @apply text-brand-muted; }
        .ruang label, .ruang dt { @apply block min-w-0 font-semibold; }
        .ruang [hidden] { display: none !important; }
        .ruang dd { @apply mt-1 text-brand-muted; }
        .ruang-panel { @apply min-w-0 rounded-[20px] border border-brand-border bg-white p-5 md:p-6 shadow-[0_6px_24px_rgba(65,42,72,0.045)]; }
        .ruang-utama, .ruang-tombol { @apply inline-flex items-center justify-center gap-2 px-5 py-3 text-[13px] font-semibold rounded-xl border transition-colors cursor-pointer; }
        .ruang-utama { @apply border-brand-purple bg-brand-purple text-white hover:bg-brand-dark; }
        .ruang-tombol { @apply border-brand-border bg-white text-brand-purple hover:bg-brand-purpleLight; }
        .ruang-input { @apply block w-full min-w-0 mt-1.5 rounded-lg border border-brand-border bg-white p-3 text-sm font-normal text-brand-dark focus:outline-none focus:ring-2 focus:ring-brand-purple; }
        .ruang-tag { @apply inline-flex rounded-full px-2.5 py-1 text-[11px] font-semibold leading-snug; }
        .ruang-info { @apply flex items-start gap-3 rounded-xl p-5; }
        .ruang-table { @apply w-full text-left text-[13px]; }
        .ruang-table th { @apply px-3 py-3 text-xs font-semibold first:rounded-l-lg last:rounded-r-lg; }
        .ruang-table td { @apply p-3 py-5 border-b border-brand-border; }
    }
</style>

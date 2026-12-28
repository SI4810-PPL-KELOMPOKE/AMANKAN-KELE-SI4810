<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        corePlugins: {
            preflight: false,
        },
        theme: {
            extend: {
                colors: {
                    amk: {
                        primary: '#493653',
                        primaryHover: '#3a2a43',
                        brand: '#493653',
                        accent: '#b57588',
                        ink: '#342c38',
                        muted: '#756c78',
                        light: '#8c8194',
                        line: '#e7e0e7',
                        input: '#ded3e3',
                        body: '#faf8f6',
                        soft: '#faf8f6',
                        purpleBg: '#f0eaf3',
                        purpleBorder: '#e4d2ee',
                        roseBg: '#fdf1f3',
                        roseBorder: '#f8d5db',
                        roseText: '#9a1e36',
                        sageBg: '#edf3ef',
                        sageBorder: '#d6e4da',
                        sageText: '#456754',
                        amberBg: '#fef7e8',
                        amberBorder: '#fde2b4',
                        amberText: '#8d5c07',
                    }
                },
                fontFamily: {
                    sans: ['Inter', 'sans-serif'],
                },
                boxShadow: {
                    card: '0 1px 3px rgba(31,24,38,0.04), 0 3px 8px rgba(31,24,38,0.02)',
                    modal: '0 18px 42px rgba(31,24,38,0.16)',
                }
            }
        }
    }
</script>
<style type="text/tailwindcss">
    .laporan-shell *,
    .laporan-shell ::before,
    .laporan-shell ::after {
        box-sizing: border-box;
        border-width: 0;
        border-style: solid;
        border-color: #e7e0e7;
    }
    .laporan-shell h1,
    .laporan-shell h2,
    .laporan-shell h3,
    .laporan-shell p {
        margin: 0;
    }
    @layer components {
        .amk-input {
            @apply w-full rounded-[10px] border border-amk-input bg-white px-[13px] py-[9px] text-[13.5px] text-amk-ink outline-none transition focus:border-amk-primary focus:ring-[3px] focus:ring-amk-primary/10;
        }
        .amk-btn-primary {
            @apply inline-flex items-center justify-center gap-[7px] rounded-[10px] border border-amk-primary bg-amk-primary px-5 py-[9px] text-[13.5px] font-semibold text-white transition hover:border-amk-primaryHover hover:bg-amk-primaryHover active:scale-[0.99] cursor-pointer;
        }
        .amk-btn-secondary {
            @apply inline-flex items-center justify-center gap-[7px] rounded-[10px] border border-amk-input bg-white px-[18px] py-[9px] text-[13.5px] font-semibold text-[#463b4f] transition hover:border-[#cdbecf] hover:bg-[#fbf7fd] hover:text-amk-ink cursor-pointer;
        }
    }
</style>

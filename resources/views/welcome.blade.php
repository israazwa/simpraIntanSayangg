<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIMPRA — Platform Pembelajaran Biomedis & VR</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .reveal-element {
            opacity: 0;
            transform: translateY(40px);
            transition: opacity 1.2s cubic-bezier(0.16, 1, 0.3, 1), transform 1.2s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }

        .reveal-element.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        #hero-inner-wrapper {
            will-change: transform, opacity;
            transition: transform 0.1s ease-out, opacity 0.1s ease-out;
        }

        .btn-loading {
            pointer-events: none !important;
            opacity: 0.8 !important;
            cursor: wait !important;
        }
    </style>
</head>

<body wire:poll.1s class="font-['Plus_Jakarta_Sans',sans-serif] bg-[#F8F5FF] text-[#1E1B4B] antialiased selection:bg-[#8B5CF6]/20 selection:text-[#7C3AED] overflow-x-hidden">

    <header class="w-full h-20 bg-white/90 border-b-2 border-[#D9CEEE] fixed top-0 inset-x-0 z-50 backdrop-blur-md shadow-xs"
            x-data="{ 
                activeTab: 'beranda',
                pillStyle: { left: '0px', width: '0px', opacity: 0 },
                updatePill() {
                    const activeEl = this.$refs['tab_' + this.activeTab];
                    if (activeEl && activeEl.offsetWidth > 0) {
                        this.pillStyle = {
                            left: activeEl.offsetLeft + 'px',
                            width: activeEl.offsetWidth + 'px',
                            opacity: 1
                        };
                    } else {
                        this.pillStyle = { left: '0px', width: '0px', opacity: 0 };
                    }
                },
                scrollToTop() {
                    this.activeTab = 'beranda';
                    this.updatePill();
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                },
                scrollToSection(id) {
                    this.activeTab = id;
                    this.updatePill();
                    const target = document.getElementById(id);
                    if (target) {
                        const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - 75;
                        window.scrollTo({ top: targetPosition, behavior: 'smooth' });
                    }
                },
                initHeaderNav() {
                    const safeUpdate = () => {
                        requestAnimationFrame(() => this.updatePill());
                    };

                    safeUpdate();
                    setTimeout(safeUpdate, 100);
                    setTimeout(safeUpdate, 300);

                    if (window.ResizeObserver && this.$refs.navContainer) {
                        const ro = new ResizeObserver(() => safeUpdate());
                        ro.observe(this.$refs.navContainer);
                    }

                    const updateActiveSection = () => {
                        const scrollY = window.scrollY;
                        if (scrollY < 200) {
                            if (this.activeTab !== 'beranda') {
                                this.activeTab = 'beranda';
                                safeUpdate();
                            }
                            return;
                        }

                        const sections = ['fitur', 'alur'];
                        const scrollPosition = scrollY + 150;

                        for (let i = sections.length - 1; i >= 0; i--) {
                            const section = document.getElementById(sections[i]);
                            if (section) {
                                const sectionTop = section.offsetTop;
                                if (scrollPosition >= sectionTop) {
                                    if (this.activeTab !== sections[i]) {
                                        this.activeTab = sections[i];
                                        safeUpdate();
                                    }
                                    break;
                                }
                            }
                        }
                    };

                    window.addEventListener('scroll', updateActiveSection, { passive: true });
                    window.addEventListener('resize', safeUpdate, { passive: true });
                    updateActiveSection();
                }
            }"
            x-init="initHeaderNav()">
        <div class="max-w-[1440px] h-full mx-auto px-6 sm:px-12 lg:px-16 flex justify-between items-center">
            
            <button type="button" @click="scrollToTop()" class="flex items-center gap-3 group text-left cursor-pointer">
                <img src="{{ asset('logo.png') }}" 
                 alt="SIMPRA Logo" 
                 class="w-10 h-10 rounded-lg object-cover shadow-xs" />
                <span class="text-[#1E1B4B] text-2xl font-black tracking-tight">SIMPRA</span>
            </button>

            {{-- <nav x-ref="navContainer" class="hidden md:flex items-center bg-[#EDE4FF] border border-[#C4B5FD] p-1.5 rounded-full relative shadow-inner">
                
                <button type="button" 
                        x-ref="tab_beranda"
                        @click="scrollToTop()"
                        class="px-5 py-2 text-xs font-bold rounded-full transition-colors duration-300 relative z-10 block cursor-pointer"
                        :class="activeTab === 'beranda' ? 'text-[#5B21B6]' : 'text-[#374151] hover:text-[#6D28D9]'">
                    Beranda
                </button>

                <button type="button" 
                        x-ref="tab_fitur"
                        @click="scrollToSection('fitur')"
                        class="px-5 py-2 text-xs font-bold rounded-full transition-colors duration-300 relative z-10 block cursor-pointer"
                        :class="activeTab === 'fitur' ? 'text-[#5B21B6]' : 'text-[#374151] hover:text-[#6D28D9]'">
                    Fitur Utama
                </button>

                <button type="button" 
                        x-ref="tab_alur"
                        @click="scrollToSection('alur')"
                        class="px-5 py-2 text-xs font-bold rounded-full transition-colors duration-300 relative z-10 block cursor-pointer"
                        :class="activeTab === 'alur' ? 'text-[#5B21B6]' : 'text-[#374151] hover:text-[#6D28D9]'">
                    Alur Kerja
                </button>
                
                <div class="absolute top-1.5 bottom-1.5 bg-white rounded-full shadow-md transition-all duration-300 ease-out z-0 border border-[#DDD6FE]"
                     :style="pillStyle"
                     x-cloak>
                </div>
            </nav> --}}

            <a href="{{ route('login') }}" 
               onclick="setButtonLoading(this, 'Memuat...')"
               class="px-3 py-2 sm:px-5 sm:py-2.5 bg-[#7C3AED] hover:bg-[#6D28D9] active:bg-[#5B21B6] text-white text-[11px] sm:text-xs font-extrabold rounded-xl transition-all shadow-md hover:shadow-lg flex items-center gap-1.5 sm:gap-2 border border-[#6D28D9] whitespace-nowrap">
                <span class="btn-text">MASUK <span class="hidden sm:inline">PORTAL</span></span>
                <svg class="btn-icon w-3.5 h-3.5 sm:w-4 sm:h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>

        </div>
    </header>

    <main class="relative z-10 pt-20">
        
        <section class="w-full bg-[#F8F5FF] py-8 sm:py-12 lg:py-20 border-b border-[#E8E2F0] sticky top-20 z-0 min-h-[calc(100vh-80px)] flex items-center overflow-hidden" id="beranda">
            
            <div id="hero-dark-overlay" class="absolute inset-0 bg-[#0F0C29] opacity-0 z-10 pointer-events-none transition-opacity duration-75"></div>

            <div id="hero-inner-wrapper" class="max-w-[1440px] w-full mx-auto px-6 sm:px-12 lg:px-16 grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-8 items-center relative z-0">
                
                <div class="lg:col-span-6 flex flex-col items-start text-left space-y-6 reveal-element">
                    
                    <h1 class="text-3xl sm:text-5xl lg:text-5xl xl:text-6xl font-extrabold text-[#1E1B4B] leading-[1.12] tracking-tight">
                        Belajar, Berlatih, dan Evaluasi <br class="hidden xl:inline"/>
                        <span class="text-[#8B5CF6]">Dalam Satu Platform</span>
                    </h1>

                    <p class="text-[#625D78] text-base sm:text-lg font-normal leading-relaxed max-w-xl">
                        SIMPRA membantu mahasiswa mempelajari materi anatomi, berlatih praktikum VR 3D secara imersif, dan memantau hasil evaluasi progres belajar secara terstruktur dan fleksibel.
                    </p>

                    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4 pt-2 w-full sm:w-auto">
                        <a href="{{ route('login') }}" 
                           onclick="setButtonLoading(this, 'Mengarahkan...')"
                           class="px-8 py-4 bg-[#8B5CF6] hover:bg-[#7C3AED] text-white text-sm font-bold rounded-xl transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                            <span class="btn-text">MULAI SEKARANG</span>
                            <svg class="btn-icon w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                        <button type="button" 
                                onclick="const alurEl = document.getElementById('alur'); if(alurEl) window.scrollTo({ top: alurEl.getBoundingClientRect().top + window.pageYOffset - 75, behavior: 'smooth' });"
                                class="px-8 py-4 bg-white hover:bg-[#F6F2FF] text-[#4B4566] hover:text-[#8B5CF6] text-sm font-bold rounded-xl border border-[#CFC7DE] hover:border-[#8B5CF6] transition-all flex items-center justify-center gap-2 cursor-pointer">
                            <span class="btn-text">PELAJARI ALUR</span>
                        </button>
                    </div>
                </div>

                <div class="lg:col-span-6 flex justify-center items-center relative reveal-element" style="transition-delay: 200ms;">
                    <div class="absolute w-56 h-56 sm:w-80 sm:h-80 lg:w-96 lg:h-96 bg-[#8B5CF6]/15 rounded-full blur-3xl -z-10"></div>
                    <div class="relative w-full max-w-[240px] sm:max-w-xs lg:max-w-lg p-2 sm:p-6 flex items-center justify-center group transition-all duration-300">
                        <img src="{{ asset('logo.png') }}" 
                            onerror="this.onerror=null; this.src='{{ asset('default.png') }}';" 
                            alt="SIMPRA Logo" 
                            class="w-full h-auto max-h-[220px] sm:max-h-[300px] lg:max-h-[380px] object-contain transition-transform duration-300">
                    </div>
                </div>

            </div>
        </section>

        <div class="relative z-20 bg-white shadow-[0_-20px_40px_rgba(30,27,75,0.08)] rounded-t-[32px] sm:rounded-t-[48px]">

            <section class="w-full py-20 rounded-t-[32px] sm:rounded-t-[48px]" id="fitur">
                <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16">
                    
                    <div class="flex flex-col items-center text-center space-y-3 mb-14 reveal-element">
                        <span class="inline-flex px-3.5 py-1.5 bg-[#F1EAFF] text-[#7C3AED] rounded-full text-xs font-bold border border-[#7C3AED]/10">
                            FITUR UTAMA
                        </span>
                        <h2 class="text-2xl sm:text-4xl font-extrabold text-[#1E1B4B] tracking-tight">
                            Semua yang Dibutuhkan untuk Proses Pembelajaran
                        </h2>
                        <p class="max-w-xl text-[#6B6680] text-sm sm:text-base">
                            SIMPRA menggabungkan materi, pembelajaran imersif, evaluasi, dan pengelolaan kelas dalam satu alur.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        
                        <div class="md:col-span-2 p-8 rounded-2xl bg-[#F8F5FF] border border-[#E8E2F0] hover:border-[#8B5CF6] transition-all duration-200 group flex flex-col justify-between shadow-xs reveal-element">
                            <div class="space-y-4">
                                <div class="w-12 h-12 rounded-xl bg-[#ECFDF5] flex justify-center items-center text-[#22C55E]">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                </div>
                                <h3 class="text-2xl font-bold text-[#1E1B4B]">VR Learning</h3>
                                <p class="text-[#6B6680] text-sm leading-relaxed max-w-md">
                                    Pelajari prosedur medis dan anatomi melalui pengalaman virtual 3D yang interaktif tanpa risiko.
                                </p>
                            </div>
                            <div class="mt-8 p-3.5 rounded-xl bg-white border border-[#E8E2F0] text-xs font-mono text-[#6B6680] flex items-center justify-between">
                                <span>WONDERLAND 3D Engine</span>
                                <span class="text-[#22C55E] font-bold">VR Mode</span>
                            </div>
                        </div>

                        <div class="p-8 rounded-2xl bg-[#F8F5FF] border border-[#E8E2F0] hover:border-[#8B5CF6] transition-all duration-200 space-y-4 shadow-xs reveal-element" style="transition-delay: 200ms;">
                            <div class="w-12 h-12 rounded-xl bg-[#F1EAFF] flex justify-center items-center text-[#8B5CF6]">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                            </div>
                            <h3 class="text-xl font-bold text-[#1E1B4B]">Materi Terstruktur</h3>
                            <p class="text-[#6B6680] text-sm leading-relaxed">
                                Akses materi pembelajaran yang tersusun per topik dan mudah dipelajari kembali kapan saja.
                            </p>
                        </div>

                        <div class="p-8 rounded-2xl bg-[#F8F5FF] border border-[#E8E2F0] hover:border-[#8B5CF6] transition-all duration-200 space-y-4 shadow-xs reveal-element">
                            <div class="w-12 h-12 rounded-xl bg-[#FFF7ED] flex justify-center items-center text-[#F59E0B]">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                            </div>
                            <h3 class="text-xl font-bold text-[#1E1B4B]">Evaluasi & Nilai</h3>
                            <p class="text-[#6B6680] text-sm leading-relaxed">
                                Pantau hasil pre-test, post-test, latihan, dan perkembangan belajar secara ringkas.
                            </p>
                        </div>

                        <div class="md:col-span-2 p-8 rounded-2xl bg-[#F8F5FF] border border-[#E8E2F0] hover:border-[#8B5CF6] transition-all duration-200 space-y-4 shadow-xs reveal-element" style="transition-delay: 200ms;">
                            <div class="w-12 h-12 rounded-xl bg-[#EFF6FF] flex justify-center items-center text-[#3B82F6]">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                            </div>
                            <h3 class="text-xl font-bold text-[#1E1B4B]">AI Chatbot</h3>
                            <p class="text-[#6B6680] text-sm leading-relaxed max-w-xl">
                                Dapatkan bantuan belajar cepat melalui chatbot pendamping yang selalu siap di dalam platform.
                            </p>
                        </div>

                    </div>

                </div>
            </section>

            <section class="w-full py-20 bg-[#F8F5FF] border-t border-[#E8E2F0]" id="alur">
                <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16">
                    
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                        
                        <div class="space-y-4 reveal-element">
                            <span class="inline-flex px-3.5 py-1.5 bg-[#F1EAFF] text-[#7C3AED] rounded-full text-xs font-bold border border-[#7C3AED]/10">
                                ALUR SEDERHANA
                            </span>
                            <h2 class="text-2xl sm:text-4xl font-extrabold text-[#1E1B4B] leading-tight">
                                Dari Login hingga Pembelajaran dalam Beberapa Langkah
                            </h2>
                            <p class="text-[#6B6680] text-sm sm:text-base leading-relaxed">
                                Mahasiswa masuk ke kelas menggunakan kode yang diberikan instruktur, lalu mengakses seluruh fitur belajar dari dashboard.
                            </p>
                        </div>

                        <div class="space-y-3.5">
                            
                            <div class="p-5 rounded-xl bg-white border border-[#E8E2F0] hover:border-[#8B5CF6] transition-all flex items-start gap-4 shadow-xs reveal-element">
                                <div class="w-10 h-10 rounded-xl bg-[#8B5CF6] text-white font-mono font-bold flex items-center justify-center shrink-0">
                                    01
                                </div>
                                <div class="space-y-0.5">
                                    <h4 class="text-base font-bold text-[#2D2840]">Login</h4>
                                    <p class="text-[#6B6680] text-xs sm:text-sm">Masuk menggunakan akun resmi SIMPRA atau Google OAuth.</p>
                                </div>
                            </div>

                            <div class="p-5 rounded-xl bg-white border border-[#E8E2F0] hover:border-[#8B5CF6] transition-all flex items-start gap-4 shadow-xs reveal-element" style="transition-delay: 200ms;">
                                <div class="w-10 h-10 rounded-xl bg-[#8B5CF6] text-white font-mono font-bold flex items-center justify-center shrink-0">
                                    02
                                </div>
                                <div class="space-y-0.5">
                                    <h4 class="text-base font-bold text-[#2D2840]">Gabung Kelas</h4>
                                    <p class="text-[#6B6680] text-xs sm:text-sm">Masukkan kode unik kelas dari pengajar atau masuk sebagai Guest.</p>
                                </div>
                            </div>

                            <div class="p-5 rounded-xl bg-white border border-[#E8E2F0] hover:border-[#8B5CF6] transition-all flex items-start gap-4 shadow-xs reveal-element" style="transition-delay: 400ms;">
                                <div class="w-10 h-10 rounded-xl bg-[#8B5CF6] text-white font-mono font-bold flex items-center justify-center shrink-0">
                                    03
                                </div>
                                <div class="space-y-0.5">
                                    <h4 class="text-base font-bold text-[#2D2840]">Mulai Belajar</h4>
                                    <p class="text-[#6B6680] text-xs sm:text-sm">Akses materi, VR learning, evaluasi, dan chatbot pendamping.</p>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>
            </section>

            <section class="w-full py-16 px-6 sm:px-12 lg:px-16 bg-white border-t border-[#E8E2F0]">
                <div class="max-w-[1248px] mx-auto rounded-3xl p-8 sm:p-14 bg-[#8B5CF6] text-center space-y-5 shadow-lg reveal-element">
                    <h2 class="text-2xl sm:text-4xl font-extrabold text-white">
                        Siap Memulai Pembelajaran dengan SIMPRA?
                    </h2>
                    <p class="max-w-2xl mx-auto text-[#EEE8FF] text-sm sm:text-base">
                        Masuk ke akun Anda dan mulai pengalaman belajar yang lebih terstruktur dan interaktif.
                    </p>
                    <div class="pt-2">
                        <a href="{{ route('login') }}" 
                           onclick="setButtonLoading(this, 'Mengarahkan...')"
                           class="inline-flex px-8 py-3.5 bg-white hover:bg-[#F6F2FF] text-[#7C3AED] text-sm font-bold rounded-xl transition-all shadow-md hover:-translate-y-0.5 items-center justify-center gap-2">
                            <span class="btn-text">MASUK KE SIMPRA</span>
                            <svg class="btn-icon w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </a>
                    </div>
                </div>
            </section>

            <footer class="w-full bg-[#F8F5FF] border-t border-[#E8E2F0] py-8">
                <div class="max-w-[1440px] mx-auto px-6 sm:px-12 lg:px-16 flex flex-col sm:flex-row justify-between items-center gap-4 text-xs text-[#7D778E]">
                    <p>© {{ date('Y') }} SIMPRA. Platform pembelajaran biomedis.</p>
                    <div class="flex items-center gap-3 text-[#5F5875]">
                        <button type="button" onclick="const f = document.getElementById('fitur'); if(f) window.scrollTo({ top: f.getBoundingClientRect().top + window.pageYOffset - 75, behavior: 'smooth' });" class="hover:text-[#8B5CF6] transition cursor-pointer">Fitur Utama</button>
                        <span>•</span>
                        <button type="button" onclick="const a = document.getElementById('alur'); if(a) window.scrollTo({ top: a.getBoundingClientRect().top + window.pageYOffset - 75, behavior: 'smooth' });" class="hover:text-[#8B5CF6] transition cursor-pointer">Alur Kerja</button>
                    </div>
                </div>
            </footer>

        </div>

    </main>

    <script>
        function setButtonLoading(btnEl, loadingText = 'Memuat...', autoResetMs = null) {
            if (!btnEl || btnEl.classList.contains('btn-loading')) return;

            btnEl.classList.add('btn-loading');

            const textSpan = btnEl.querySelector('.btn-text');
            const iconSvg = btnEl.querySelector('.btn-icon');

            if (textSpan) {
                textSpan.dataset.originalText = textSpan.innerHTML;
                textSpan.innerText = loadingText;
            }

            if (iconSvg) {
                iconSvg.dataset.originalSvg = iconSvg.outerHTML;
                iconSvg.outerHTML = `<svg class="btn-icon animate-spin w-4 h-4 shrink-0" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>`;
            }

            if (autoResetMs) {
                setTimeout(() => {
                    btnEl.classList.remove('btn-loading');
                    if (textSpan && textSpan.dataset.originalText) {
                        textSpan.innerHTML = textSpan.dataset.originalText;
                    }
                    const currentSpinner = btnEl.querySelector('.btn-icon');
                    if (currentSpinner && iconSvg && iconSvg.dataset.originalSvg) {
                        currentSpinner.outerHTML = iconSvg.dataset.originalSvg;
                    }
                }, autoResetMs);
            }
        }

        function initApp() {
            const observerOptions = {
                root: null,
                rootMargin: '0px 0px -40px 0px',
                threshold: 0.1
            };

            const scrollObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, observerOptions);

            const elements = document.querySelectorAll('.reveal-element');
            elements.forEach(el => {
                const rect = el.getBoundingClientRect();
                if (rect.top < window.innerHeight && rect.bottom >= 0) {
                    el.classList.add('is-visible');
                } else {
                    scrollObserver.observe(el);
                }
            });

            const heroInner = document.getElementById('hero-inner-wrapper');
            const heroDarkOverlay = document.getElementById('hero-dark-overlay');
            const maxScrollHeight = 600;

            function handleHeroParallax() {
                const scrollY = window.scrollY;

                if (scrollY <= maxScrollHeight) {
                    const progress = scrollY / maxScrollHeight;
                    const scale = 1 - (progress * 0.08);
                    const darkOpacity = progress * 0.75;
                    const contentOpacity = 1 - (progress * 0.7);

                    if (heroInner) {
                        heroInner.style.transform = `scale(${scale})`;
                        heroInner.style.opacity = contentOpacity;
                    }
                    if (heroDarkOverlay) {
                        heroDarkOverlay.style.opacity = darkOpacity;
                    }
                }
            }

            window.removeEventListener('scroll', handleHeroParallax);
            window.addEventListener('scroll', handleHeroParallax, { passive: true });
            handleHeroParallax();
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initApp);
        } else {
            initApp();
        }

        document.addEventListener('livewire:navigated', initApp);
    </script>

</body>
</html>
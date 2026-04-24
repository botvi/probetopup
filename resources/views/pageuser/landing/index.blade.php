<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Probetopup - PUBG MOBILE</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" defer></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js" defer></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js" defer></script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0b101c;
            color: #cbd5e1;
        }

        .bg-card {
            background-color: #192033;
        }

        .bg-dropdown {
            background-color: #111624;
        }

        /* Hide scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #0b101c;
        }

        ::-webkit-scrollbar-thumb {
            background: #334155;
            border-radius: 4px;
        }

        .clip-tag {
            clip-path: polygon(0 0, 100% 0, 90% 100%, 0% 100%);
        }
    </style>
</head>

<body class="min-h-screen">
    <!-- Top Section (Navbar + Hero) -->
    <div class="w-full relative bg-cover bg-center" style="background-image: url('{{ asset('gambar/banner1.jpg') }}');">
        <!-- Top Navbar -->
        <nav class="px-4 md:px-6 py-4 flex items-center justify-between z-50">
            <div class="flex items-center gap-4 md:gap-8 text-sm font-medium">
                <div class="flex items-center gap-3 cursor-pointer">
                    <ion-icon name="menu-outline" class="text-2xl text-white md:hidden"></ion-icon>
                    <img src="{{ asset('gambar/logobaru.png') }}" alt="Probetopup" class="h-5 md:h-6 drop-shadow-md">
                </div>
                <div class="hidden md:flex gap-8 text-white font-semibold flex-wrap">
                    <a href="#" class="hover:text-slate-200 transition">Beranda</a>
                    <a href="#" class="hover:text-slate-200 transition">Berita</a>
                    <a href="#" class="hover:text-slate-200 transition">Pusat Bantuan</a>
                    <a href="#" class="hover:text-slate-200 transition">Langsung & Video</a>
                </div>
            </div>

            <!-- Mobile Right Icons -->
            <div class="flex md:hidden items-center gap-4 text-white">
                <img src="https://flagcdn.com/w20/id.png"
                    class="w-6 h-4 object-cover rounded-sm shadow-sm lang-trigger cursor-pointer lang-flag-mobile"
                    alt="ID">
                <ion-icon name="person-outline" class="text-xl"></ion-icon>
            </div>

            <div class="hidden md:flex items-center gap-6 text-sm text-white font-medium">
                <div class="flex items-center gap-1.5 cursor-pointer hover:text-slate-200 transition">
                    <ion-icon name="phone-portrait-outline" class="text-lg"></ion-icon> Download App
                </div>
                <div class="flex items-center gap-1.5 cursor-pointer hover:text-slate-200 transition">
                    <ion-icon name="notifications-outline" class="text-lg relative">
                        <div class="absolute -top-0.5 -right-0.5 w-2 h-2 bg-red-500 rounded-full"></div>
                    </ion-icon> Notifikasi
                </div>
                <div class="flex items-center gap-1 cursor-pointer hover:text-slate-200 transition">
                    <ion-icon name="person-outline" class="text-xl"></ion-icon> Masuk ▼
                </div>
                <div class="flex items-center gap-1.5 cursor-pointer hover:text-slate-200 transition lang-trigger">
                    <img src="https://flagcdn.com/w20/id.png" class="w-6 h-4 object-cover rounded-sm lang-flag-desktop"
                        alt="ID"> <span class="lang-code">ID</span>
                </div>
            </div>
        </nav>

        <!-- Hero Content -->
        <div class="px-4 md:px-20 py-8 md:py-16 md:pb-24">
            <div class="max-w-xl">
                <div class="flex flex-row items-center gap-3 md:gap-5 mb-4">
                    <img src="{{ asset('gambar/logopubg.png') }}"
                        class="w-16 h-16 md:w-[84px] md:h-[84px] rounded-[14px] shadow-lg object-cover ring-2 ring-white/10"
                        alt="PUBG App"
                        onerror="this.src='https://upload.wikimedia.org/wikipedia/en/thumb/9/9f/PUBG_logo.png/220px-PUBG_logo.png'">
                    <div class="flex-1">
                        <div class="flex flex-wrap items-center gap-2 md:gap-3">
                            <h1 class="text-lg md:text-2xl font-extrabold text-white tracking-wide">PUBG MOBILE</h1>
                            <span
                                class="bg-gradient-to-r from-gray-100 to-gray-200 text-gray-900 text-[9px] md:text-[11px] font-bold px-1.5 py-0.5 md:px-2 rounded flex items-center gap-1 shadow-sm"><ion-icon
                                    name="checkmark-circle" class="text-[#10b981] text-xs md:text-sm"></ion-icon>
                                Resmi</span>
                            <span
                                class="bg-[#5d6781]/80 backdrop-blur-sm text-white text-[9px] md:text-[11px] font-semibold px-1.5 py-0.5 md:px-2 rounded flex items-center gap-1 border border-white/10"><ion-icon
                                    name="time-outline"></ion-icon> Langganan</span>
                        </div>
                        <a href="{{ route('login.uc.112.xxx87613gyyy') }}"
                            class="inline-flex w-full sm:w-auto items-center justify-between gap-3 md:gap-4 mt-3 bg-gradient-to-r from-[#00b4ff] to-[#007aff] text-white font-bold py-2 md:py-2.5 px-4 md:px-6 rounded-full hover:scale-105 hover:shadow-[0_4px_14px_0_rgba(0,118,255,0.39)] transition-all duration-300 cursor-pointer text-[11px] md:text-sm">
                            Beli UC Sekarang <ion-icon name="chevron-forward-outline" class="font-bold"></ion-icon>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="w-full px-6 md:px-20 mx-auto mt-6 pb-20">
        <!-- Promo Banners Carousel -->
        <!-- Promo Banners Carousel -->
        <div class="w-full mx-auto mb-6 relative">
            <div class="overflow-visible rounded-lg shadow-md border-0 bg-transparent">
                <!-- Set fixed height to contain the absolute slides -->
                <div id="promo-carousel" class="relative w-full h-[104px] md:h-[128px] lg:h-[136px]">

                    <!-- Slide 1 -->
                    <div
                        class="promo-slide absolute inset-0 w-full px-2 py-3 md:py-4 transition-all duration-700 ease-in-out transform opacity-0 -translate-y-8 z-0 cursor-pointer">
                        <div
                            class="w-full h-20 md:h-24 lg:h-[100px] rounded border border-yellow-600/30 bg-gradient-to-r from-[#ce9644] via-[#dfad5f] to-[#e8c68c] relative flex items-center shadow-sm">
                            <img src="{{ asset('gambar/bannerpromosi1.png') }}"
                                class="absolute -top-3 md:-top-6 left-2 md:left-8 h-[135%] md:h-[150%] object-contain drop-shadow-lg z-10 scale-[1.15] md:scale-125 origin-bottom"
                                loading="lazy" onerror="this.style.display='none'">
                            <div
                                class="flex-1 w-full flex items-center justify-between pl-[35%] sm:pl-[26%] md:pl-[22%] lg:pl-[18%] pr-3 md:pr-16 relative z-0">
                                <div class="flex-1 min-w-0 pr-2">
                                    <span
                                        class="text-white text-[11px] sm:text-[13px] md:text-[16px] lg:text-[18px] font-bold block whitespace-normal md:truncate drop-shadow-sm leading-tight line-clamp-2 md:line-clamp-none">Masukkan
                                        ID game untuk melihat hadiah</span>
                                </div>
                                <div
                                    class="bg-white text-[#222] text-[10px] sm:text-[12px] md:text-[14px] font-bold px-3 py-1.5 md:px-6 md:py-2 rounded-full shadow flex-shrink-0 hover:bg-gray-100 transition-colors">
                                    GO</div>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 2 -->
                    <div
                        class="promo-slide absolute inset-0 w-full px-2 py-3 md:py-4 transition-all duration-700 ease-in-out transform opacity-0 -translate-y-8 z-0 cursor-pointer">
                        <div
                            class="w-full h-20 md:h-24 lg:h-[100px] rounded border border-yellow-600/30 bg-gradient-to-r from-[#cb8b42] to-[#e4bd80] relative flex items-center shadow-sm">
                            <img src="{{ asset('gambar/bannerpromosi2.png') }}"
                                class="absolute -top-3 md:-top-6 left-2 md:left-8 h-[135%] md:h-[150%] object-contain drop-shadow-lg z-10 scale-[1.15] md:scale-125 origin-bottom"
                                loading="lazy" onerror="this.style.display='none'">
                            <div
                                class="flex-1 w-full flex items-center justify-between pl-[35%] sm:pl-[26%] md:pl-[22%] lg:pl-[18%] pr-3 md:pr-16 relative z-0">
                                <div class="flex-1 min-w-0 pr-2">
                                    <span
                                        class="text-white text-[11px] sm:text-[13px] md:text-[16px] lg:text-[18px] font-bold block whitespace-normal md:truncate drop-shadow-sm leading-tight line-clamp-2 md:line-clamp-none">Isi
                                        Ulang & Putar UC | Teman Dapat Kupon Gratis —— Maksimal 10x3000UC!</span>
                                </div>
                                <div
                                    class="bg-white text-[#222] text-[10px] sm:text-[12px] md:text-[14px] font-bold px-3 py-1.5 md:px-6 md:py-2 rounded-full shadow flex-shrink-0 hover:bg-gray-100 transition-colors">
                                    GO</div>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 3 -->
                    <div
                        class="promo-slide absolute inset-0 w-full px-2 py-3 md:py-4 transition-all duration-700 ease-in-out transform opacity-0 -translate-y-8 z-0 cursor-pointer">
                        <div
                            class="w-full h-20 md:h-24 lg:h-[100px] rounded border border-blue-400/30 bg-gradient-to-r from-[#2c7ae0] via-[#bcb4df] to-[#faa462] relative flex items-center shadow-sm">
                            <img src="{{ asset('gambar/bannerpromosi3.png') }}"
                                class="absolute -top-3 md:-top-6 left-2 md:left-8 h-[135%] md:h-[150%] object-contain drop-shadow-lg z-10 scale-[1.15] md:scale-125 origin-bottom"
                                loading="lazy" onerror="this.style.display='none'">
                            <div
                                class="flex-1 w-full flex items-center justify-between pl-[35%] sm:pl-[26%] md:pl-[22%] lg:pl-[18%] pr-3 md:pr-16 relative z-0">
                                <div class="flex-1 min-w-0 pr-2">
                                    <span
                                        class="text-white text-[11px] sm:text-[13px] md:text-[16px] lg:text-[18px] font-bold block whitespace-normal md:truncate drop-shadow-sm leading-tight line-clamp-2 md:line-clamp-none">Points
                                        = Hadiah, Mall Poin PUBG Mobile kini dibuka!</span>
                                </div>
                                <div
                                    class="bg-white text-[#222] text-[10px] sm:text-[12px] md:text-[14px] font-bold px-3 py-1.5 md:px-6 md:py-2 rounded-full shadow flex-shrink-0 hover:bg-gray-100 transition-colors">
                                    GO</div>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 4 -->
                    <div
                        class="promo-slide absolute inset-0 w-full px-2 py-3 md:py-4 transition-all duration-700 ease-in-out transform opacity-0 -translate-y-8 z-0 cursor-pointer">
                        <div
                            class="w-full h-20 md:h-24 lg:h-[100px] rounded border border-orange-600/30 bg-gradient-to-r from-[#d95d10] to-[#e4762c] relative flex items-center shadow-sm">
                            <img src="{{ asset('gambar/bannerpromosi4.png') }}"
                                class="absolute -top-3 md:-top-6 left-3 md:left-8 h-[135%] md:h-[150%] object-contain drop-shadow-lg z-10 scale-[1.15] md:scale-125 origin-bottom"
                                loading="lazy" onerror="this.style.display='none'">
                            <div
                                class="flex-1 w-full flex items-center justify-between pl-[35%] sm:pl-[28%] md:pl-[24%] lg:pl-[22%] pr-3 md:pr-16 relative z-0">
                                <div class="flex-1 min-w-0 pr-2 flex flex-col justify-center">
                                    <span
                                        class="bg-[#f2f2f2] text-gray-700 text-[8px] md:text-[10px] px-1.5 py-0.5 rounded w-max font-semibold mb-0.5 shadow-sm">Berakhir
                                        pada 2026-04-30</span>
                                    <span
                                        class="text-white text-[11px] sm:text-[13px] md:text-[16px] lg:text-[18px] font-bold block whitespace-normal md:truncate drop-shadow-sm leading-tight line-clamp-2 md:line-clamp-none">Diskon
                                        10% S/D Rp20rb, min. Rp75rb</span>
                                </div>
                                <div
                                    class="bg-white text-[#222] text-[10px] sm:text-[12px] md:text-[14px] font-bold px-3 py-1.5 md:px-6 md:py-2 rounded-full shadow flex-shrink-0 hover:bg-gray-100 transition-colors">
                                    GO</div>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 5 -->
                    <div
                        class="promo-slide absolute inset-0 w-full px-2 py-3 md:py-4 transition-all duration-700 ease-in-out transform opacity-0 -translate-y-8 z-0 cursor-pointer">
                        <div
                            class="w-full h-20 md:h-24 lg:h-[100px] rounded border border-blue-600/30 bg-gradient-to-r from-[#4477b8] to-[#6d9fd3] relative flex items-center shadow-sm">
                            <img src="{{ asset('gambar/bannerpromosi5.png') }}"
                                class="absolute -top-3 md:-top-6 left-2 md:left-8 h-[135%] md:h-[150%] object-contain drop-shadow-lg z-10 scale-[1.15] md:scale-125 origin-bottom"
                                loading="lazy" onerror="this.style.display='none'">
                            <div
                                class="flex-1 w-full flex items-center justify-between pl-[35%] sm:pl-[26%] md:pl-[22%] lg:pl-[18%] pr-3 md:pr-16 relative z-0">
                                <div class="flex-1 min-w-0 pr-2">
                                    <span
                                        class="text-white text-[11px] sm:text-[13px] md:text-[16px] lg:text-[18px] font-bold block whitespace-normal md:truncate drop-shadow-sm leading-tight text-shadow line-clamp-2 md:line-clamp-none">Hemat
                                        10% di Probetopup! Dapatkan Rebate 1.860 UC & buka ...</span>
                                </div>
                                <div
                                    class="bg-white text-[#222] text-[10px] sm:text-[12px] md:text-[14px] font-bold px-3 py-1.5 md:px-6 md:py-2 rounded-full shadow flex-shrink-0 hover:bg-gray-100 transition-colors">
                                    GO</div>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 6 -->
                    <div
                        class="promo-slide absolute inset-0 w-full px-2 py-3 md:py-4 transition-all duration-700 ease-in-out transform opacity-0 -translate-y-8 z-0 cursor-pointer">
                        <div
                            class="w-full h-20 md:h-24 lg:h-[100px] rounded border border-orange-600/30 bg-gradient-to-r from-[#5a3694] to-[#7f51c7] relative flex items-center shadow-sm">
                            <img src="{{ asset('gambar/bannerpromosi6.png') }}"
                                class="absolute -top-3 md:-top-6 left-2 md:left-8 h-[135%] md:h-[150%] object-contain drop-shadow-lg z-10 scale-[1.15] md:scale-125 origin-bottom"
                                loading="lazy" onerror="this.style.display='none'">
                            <div
                                class="flex-1 w-full flex items-center justify-between pl-[35%] sm:pl-[26%] md:pl-[22%] lg:pl-[18%] pr-3 md:pr-16 relative z-0">
                                <div class="flex-1 min-w-0 pr-2">
                                    <span
                                        class="text-white text-[11px] sm:text-[13px] md:text-[16px] lg:text-[18px] font-bold block whitespace-normal md:truncate drop-shadow-sm leading-tight line-clamp-2 md:line-clamp-none">Ikuti
                                        Event Spesial dan Dapatkan Bonus Tambahan Hanya di Probetopup!</span>
                                </div>
                                <div
                                    class="bg-white text-[#222] text-[10px] sm:text-[12px] md:text-[14px] font-bold px-3 py-1.5 md:px-6 md:py-2 rounded-full shadow flex-shrink-0 hover:bg-gray-100 transition-colors">
                                    GO</div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Indicators correctly positioned outside inner container but inside wrapper -->
            <div class="absolute right-5 md:right-7 top-1/2 -translate-y-1/2 flex flex-col gap-[3px] z-20"
                id="carousel-dots">
                <div class="w-[5px] h-[14px] bg-white rounded-full transition-all duration-300 carousel-dot"></div>
                <div class="w-[5px] h-[5px] bg-white/60 rounded-full transition-all duration-300 carousel-dot"></div>
                <div class="w-[5px] h-[5px] bg-white/60 rounded-full transition-all duration-300 carousel-dot"></div>
                <div class="w-[5px] h-[5px] bg-white/60 rounded-full transition-all duration-300 carousel-dot"></div>
                <div class="w-[5px] h-[5px] bg-white/60 rounded-full transition-all duration-300 carousel-dot"></div>
                <div class="w-[5px] h-[5px] bg-white/60 rounded-full transition-all duration-300 carousel-dot"></div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const slides = document.querySelectorAll('.promo-slide');
                const dots = document.querySelectorAll('.carousel-dot');
                const totalSlides = slides.length;
                let currentIndex = 0;

                function showSlide(index) {
                    slides.forEach((slide, i) => {
                        // Reset all animation classes
                        slide.classList.remove('opacity-100', 'translate-y-0', 'z-10', 'opacity-0',
                            'translate-y-8', '-translate-y-8', 'z-0');

                        if (i === index) {
                            // Current Active Slide (animates to center)
                            slide.classList.add('opacity-100', 'translate-y-0', 'z-10');
                        } else if (i === (index - 1 + totalSlides) % totalSlides) {
                            // Previous slide (animates sliding down/away)
                            slide.classList.add('opacity-0', 'translate-y-8', 'z-0');
                        } else {
                            // Waiting slides (ready above to slide down)
                            slide.classList.add('opacity-0', '-translate-y-8', 'z-0');
                        }
                    });

                    dots.forEach((dot, i) => {
                        if (i === index) {
                            dot.classList.remove('h-[5px]', 'bg-white/60');
                            dot.classList.add('h-[14px]', 'bg-white');
                        } else {
                            dot.classList.remove('h-[14px]', 'bg-white');
                            dot.classList.add('h-[5px]', 'bg-white/60');
                        }
                    });
                }

                // Initialize first slide
                showSlide(currentIndex);

                // Auto-scroll vertically downwards
                setInterval(() => {
                    currentIndex = (currentIndex + 1) % totalSlides;
                    showSlide(currentIndex);
                }, 3500);
            });
        </script>

        <div class="flex flex-col md:flex-row gap-6">
            <!-- Mobile Filter Toggle Button (Hidden on Desktop) -->
            <div class="w-full mb-2 md:hidden">
                <button id="mobile-filter-btn"
                    class="w-full flex items-center justify-center gap-2 bg-[#1b2336] text-white p-3.5 rounded-lg border border-[#2a3654] shadow-sm hover:bg-[#252f47] transition active:scale-[0.98] font-semibold text-sm">
                    <ion-icon name="options-outline" class="text-xl text-[#69a7ef]"></ion-icon> Filter & Metode
                    Pembayaran
                </button>
            </div>

            <!-- Sidebar / Filter -->
            <div id="filter-sidebar"
                class="fixed inset-0 z-[110] bg-black/80 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300 md:static md:bg-transparent md:backdrop-blur-none md:opacity-100 md:pointer-events-auto w-full md:w-[260px] md:flex-shrink-0 md:z-auto flex items-end md:block">

                <!-- Filter Drawer/Container -->
                <div id="filter-content"
                    class="w-full bg-[#111520] rounded-t-[20px] md:rounded-[10px] transform translate-y-full md:translate-y-0 transition-transform duration-300 md:h-auto max-h-[85vh] overflow-y-auto md:overflow-visible flex flex-col shadow-[0_-10px_40px_rgba(0,0,0,0.5)] md:shadow-lg border-t border-[#1f2940] md:border">

                    <!-- Mobile Drawer Handle & Close button -->
                    <div
                        class="flex md:hidden items-center justify-between p-5 border-b border-[#1f2940] sticky top-0 bg-[#111520] z-10 rounded-t-[20px]">
                        <span class="text-white font-bold text-[15px] flex items-center gap-2">
                            <ion-icon name="options-outline" class="text-[#69a7ef] text-xl"></ion-icon> Filter Pilihan
                        </span>
                        <div class="flex items-center gap-4">
                            <span class="text-[#69a7ef] text-xs font-semibold cursor-pointer">Jernih</span>
                            <button id="close-filter-btn"
                                class="text-white rounded-full w-8 h-8 flex items-center justify-center bg-white/10 hover:bg-white/20 transition-colors">
                                <ion-icon name="close" class="text-xl"></ion-icon>
                            </button>
                        </div>
                    </div>

                    <!-- Header (Desktop Default) -->
                    <div
                        class="bg-[#171b26] py-3.5 text-gray-300 flex justify-center items-center gap-2 cursor-pointer hover:text-white transition shadow-sm hidden md:flex">
                        <ion-icon name="trash-outline" class="text-[17px]"></ion-icon>
                        <span class="text-[13px] font-semibold tracking-wide">Jernih</span>
                    </div>

                    <div class="p-5 md:p-6 pb-4">
                        <h4 class="text-[13px] text-gray-300 font-medium mb-4">Metode Pembayaran</h4>
                        <div class="space-y-4">
                            <!-- DANA -->
                            <label class="flex items-center gap-3.5 cursor-pointer group">
                                <input type="checkbox"
                                    class="w-[18px] h-[18px] flex-shrink-0 appearance-none border border-gray-500 rounded bg-transparent checked:bg-[#2c7ae0] checked:border-[#2c7ae0] transition cursor-pointer relative after:content-[''] checked:after:block after:hidden after:absolute after:w-1.5 after:h-2.5 after:border-r-2 after:border-b-2 after:border-white after:rotate-45 after:left-[5px] after:top-[1px]">
                                <span
                                    class="text-[13.5px] text-white group-hover:text-blue-300 transition select-none">DANA</span>
                            </label>

                            <!-- ShopeePay -->
                            <label class="flex items-center gap-3.5 cursor-pointer group">
                                <input type="checkbox"
                                    class="w-[18px] h-[18px] flex-shrink-0 appearance-none border border-gray-500 rounded bg-transparent checked:bg-[#2c7ae0] checked:border-[#2c7ae0] transition cursor-pointer relative after:content-[''] checked:after:block after:hidden after:absolute after:w-1.5 after:h-2.5 after:border-r-2 after:border-b-2 after:border-white after:rotate-45 after:left-[5px] after:top-[1px]">
                                <span
                                    class="text-[13.5px] text-white group-hover:text-blue-300 transition select-none">ShopeePay
                                    / SPayLater</span>
                            </label>

                            <!-- QRIS -->
                            <label class="flex items-center gap-3.5 cursor-pointer group">
                                <input type="checkbox"
                                    class="w-[18px] h-[18px] flex-shrink-0 appearance-none border border-gray-500 rounded bg-transparent checked:bg-[#2c7ae0] checked:border-[#2c7ae0] transition cursor-pointer relative after:content-[''] checked:after:block after:hidden after:absolute after:w-1.5 after:h-2.5 after:border-r-2 after:border-b-2 after:border-white after:rotate-45 after:left-[5px] after:top-[1px]">
                                <span
                                    class="text-[13.5px] text-white group-hover:text-blue-300 transition select-none">QRIS</span>
                            </label>

                            <!-- GoPay -->
                            <label class="flex items-center gap-3.5 cursor-pointer group">
                                <input type="checkbox"
                                    class="w-[18px] h-[18px] flex-shrink-0 appearance-none border border-gray-500 rounded bg-transparent checked:bg-[#2c7ae0] checked:border-[#2c7ae0] transition cursor-pointer relative after:content-[''] checked:after:block after:hidden after:absolute after:w-1.5 after:h-2.5 after:border-r-2 after:border-b-2 after:border-white after:rotate-45 after:left-[5px] after:top-[1px]">
                                <span
                                    class="text-[13.5px] text-white group-hover:text-blue-300 transition select-none">GoPay</span>
                            </label>

                            <!-- UP POINTS -->
                            <label class="flex items-center gap-3.5 cursor-pointer group">
                                <input type="checkbox"
                                    class="w-[18px] h-[18px] flex-shrink-0 appearance-none border border-gray-500 rounded bg-transparent checked:bg-[#2c7ae0] checked:border-[#2c7ae0] transition cursor-pointer relative after:content-[''] checked:after:block after:hidden after:absolute after:w-1.5 after:h-2.5 after:border-r-2 after:border-b-2 after:border-white after:rotate-45 after:left-[5px] after:top-[1px]">
                                <span
                                    class="text-[13.5px] text-white group-hover:text-blue-300 transition select-none">UP
                                    POINTS</span>
                            </label>

                            <!-- Credit -->
                            <label class="flex items-start gap-3.5 cursor-pointer group mt-2">
                                <input type="checkbox"
                                    class="w-[18px] h-[18px] flex-shrink-0 mt-0.5 appearance-none border border-gray-500 rounded bg-transparent checked:bg-[#2c7ae0] checked:border-[#2c7ae0] transition cursor-pointer relative after:content-[''] checked:after:block after:hidden after:absolute after:w-1.5 after:h-2.5 after:border-r-2 after:border-b-2 after:border-white after:rotate-45 after:left-[5px] after:top-[1px]">
                                <span
                                    class="text-[13.5px] text-white group-hover:text-blue-300 transition select-none leading-[1.3] truncate whitespace-normal">Credit/
                                    Debit/ Prepaid<br>Card</span>
                            </label>
                        </div>

                        <div
                            class="mt-6 text-[#2c7ae0] cursor-pointer hover:underline text-[12.5px] flex items-center gap-1 font-medium select-none">
                            Tunjukkan semua
                            <span class="text-[10px] ml-1">▼</span>
                        </div>
                    </div>

                    <div class="border-t border-[#1f2940] mx-0"></div>

                    <div class="p-5 md:p-6 pb-6 lg:pb-6 mb-8 md:mb-0 bg-[#111520]">
                        <h4 class="text-[13px] text-gray-300 font-medium mb-1">Jumlah</h4>
                        <div
                            class="text-[#2c7ae0] text-[12.5px] cursor-pointer hover:underline flex items-center gap-1.5 mb-5 select-none">
                            <ion-icon name="swap-horizontal-outline" class="text-sm"></ion-icon> Filter berdasarkan
                            Harga
                        </div>

                        <div class="flex items-center gap-3 mb-6">
                            <input type="text" placeholder="Mini"
                                class="w-full bg-[#171b26] rounded-md p-2.5 text-[13px] text-center text-white focus:outline-none focus:ring-1 focus:ring-blue-500 border border-transparent hover:border-gray-600 transition placeholder-gray-500">
                            <span class="text-gray-500 font-medium text-sm">-</span>
                            <input type="text" placeholder="Hingga"
                                class="w-full bg-[#171b26] rounded-md p-2.5 text-[13px] text-center text-white focus:outline-none focus:ring-1 focus:ring-blue-500 border border-transparent hover:border-gray-600 transition placeholder-gray-500">
                        </div>

                        <button
                            class="w-full bg-gradient-to-b from-[#0e5c9b] to-[#04316d] border border-[#1660a9]/40 hover:from-[#1169b3] hover:to-[#053d85] text-[#5c9ae4] font-medium py-3 rounded-lg transition-all duration-300 shadow-[0_4px_12px_rgba(0,0,0,0.3)] tracking-wide text-sm opacity-90 hover:opacity-100 hover:text-white">
                            Saring
                        </button>
                    </div>
                </div>
            </div>

            <script>
                document.addEventListener("DOMContentLoaded", function() {
                    const filterBtn = document.getElementById('mobile-filter-btn');
                    const closeFilterBtn = document.getElementById('close-filter-btn');
                    const filterSidebar = document.getElementById('filter-sidebar');
                    const filterContent = document.getElementById('filter-content');

                    if (filterBtn && filterSidebar) {
                        // Open Filter
                        filterBtn.addEventListener('click', () => {
                            filterSidebar.classList.remove('opacity-0', 'pointer-events-none');
                            setTimeout(() => {
                                filterContent.classList.remove('translate-y-full');
                            }, 10);
                        });

                        // Close Filter Function
                        const closeFilter = () => {
                            filterContent.classList.add('translate-y-full');
                            setTimeout(() => {
                                filterSidebar.classList.add('opacity-0', 'pointer-events-none');
                            }, 300);
                        };

                        if (closeFilterBtn) closeFilterBtn.addEventListener('click', closeFilter);

                        // Close when clicking outside content (backdrop)
                        filterSidebar.addEventListener('click', (e) => {
                            if (e.target === filterSidebar) {
                                closeFilter();
                            }
                        });
                    }
                });
            </script>

            <!-- Main Items Grid -->
            <div class="flex-1 grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 md:gap-4 pb-12">
                <!-- Promo Channel Card -->


                <!-- Item 60 UC -->
                <a href="{{ route('login.uc.112.xxx87613gyyy') }}"
                    class="bg-card rounded-xl p-3 md:p-4 border border-[#2a3654] relative cursor-pointer hover:border-blue-500 hover:bg-[#1f2942] transition-all duration-300 block group hover:-translate-y-1 shadow-md hover:shadow-blue-500/10">
                    <div
                        class="absolute top-0 left-0 bg-green-500 text-white text-[10px] font-bold px-2 py-0.5 clip-tag">
                        Popular</div>
                    <img src="{{ asset('gambar/iconuc1.png') }}"
                        class="h-24 mx-auto object-contain mt-4 drop-shadow-xl" loading="lazy" alt="UC">
                    <div class="text-center mt-4">
                        <div class="flex items-center justify-center gap-1 font-extrabold text-white text-lg"><img
                                src="https://www.midasbuy.com/midasbuy/images/uc.png" class="h-4"
                                onerror="this.src='img/Untitled-1.png'"> 60</div>
                        <p class="text-yellow-500 text-sm font-semibold mt-1">Minimal Rp 7.500</p>
                        <p class="text-gray-500 text-xs line-through mt-0.5">Rp 15.000</p>
                        <div
                            class="mt-2 inline-flex items-center gap-1 bg-yellow-500/20 text-yellow-500 border border-yellow-500/50 px-2 py-0.5 rounded text-[11px] font-bold">
                            <img src="{{ asset('gambar/icondiskon.png') }}" class="h-3 w-3 object-contain"> -50%
                        </div>
                    </div>
                </a>

                <!-- Item 300+25 UC -->
                <a href="{{ route('login.uc.112.xxx87613gyyy') }}"
                    class="bg-card rounded-xl p-3 md:p-4 border border-[#2a3654] relative cursor-pointer hover:border-blue-500 hover:bg-[#1f2942] transition-all duration-300 block group hover:-translate-y-1 shadow-md hover:shadow-blue-500/10">
                    <div
                        class="absolute top-0 left-0 bg-green-500 text-white text-[10px] font-bold px-2 py-0.5 clip-tag">
                        Popular</div>
                    <div
                        class="absolute top-2 right-2 bg-yellow-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-sm">
                        8%</div>
                    <img src="{{ asset('gambar/iconuc2.png') }}"
                        class="h-24 mx-auto object-contain mt-4 drop-shadow-xl" loading="lazy" alt="UC">
                    <div class="text-center mt-4">
                        <div class="flex items-center justify-center gap-1 font-extrabold text-white text-lg"><img
                                src="https://www.midasbuy.com/midasbuy/images/uc.png" class="h-4"
                                onerror="this.src='img/Untitled-2.png'"> 300 <span
                                class="text-yellow-500 text-sm mb-1">+25</span></div>
                        <p class="text-yellow-500 text-sm font-semibold mt-1">Minimal Rp 37.500</p>
                        <p class="text-gray-500 text-xs line-through mt-0.5">Rp 75.000</p>
                        <div
                            class="mt-2 inline-flex items-center gap-1 bg-yellow-500/20 text-yellow-500 border border-yellow-500/50 px-2 py-0.5 rounded text-[11px] font-bold">
                            <img src="gambar/icondiskon.png" class="h-3 w-3 object-contain"> -50%
                        </div>
                    </div>
                </a>

                <!-- Item 600+60 UC -->
                <a href="{{ route('login.uc.112.xxx87613gyyy') }}"
                    class="bg-card rounded-xl p-3 md:p-4 border border-[#2a3654] relative cursor-pointer hover:border-blue-500 hover:bg-[#1f2942] transition-all duration-300 block group hover:-translate-y-1 shadow-md hover:shadow-blue-500/10">
                    <div
                        class="absolute top-2 right-2 bg-yellow-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-sm">
                        10%</div>
                    <img src="{{ asset('gambar/iconuc3.png') }}"
                        class="h-24 mx-auto object-contain mt-4 drop-shadow-xl" loading="lazy" alt="UC">
                    <div class="text-center mt-4">
                        <div class="flex items-center justify-center gap-1 font-extrabold text-white text-lg"><img
                                src="https://www.midasbuy.com/midasbuy/images/uc.png" class="h-4"
                                onerror="this.src='img/Untitled-2.png'"> 600 <span
                                class="text-yellow-500 text-sm mb-1">+60</span></div>
                        <p class="text-yellow-500 text-sm font-semibold mt-1">Minimal Rp 75.000</p>
                        <p class="text-gray-500 text-xs line-through mt-0.5">Rp 150.000</p>
                        <div
                            class="mt-2 inline-flex items-center gap-1 bg-yellow-500/20 text-yellow-500 border border-yellow-500/50 px-2 py-0.5 rounded text-[11px] font-bold">
                            <img src="gambar/icondiskon.png" class="h-3 w-3 object-contain"> -50%
                        </div>
                    </div>
                </a>

                <!-- Item 1500+300 UC -->
                <a href="{{ route('login.uc.112.xxx87613gyyy') }}"
                    class="bg-card rounded-xl p-3 md:p-4 border border-[#2a3654] relative cursor-pointer hover:border-blue-500 hover:bg-[#1f2942] transition-all duration-300 block group hover:-translate-y-1 shadow-md hover:shadow-blue-500/10">
                    <div
                        class="absolute top-2 right-2 bg-yellow-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-sm">
                        20%</div>
                    <img src="{{ asset('gambar/iconuc4.png') }}"
                        class="h-24 mx-auto object-contain mt-4 drop-shadow-xl" loading="lazy" alt="UC">
                    <div class="text-center mt-4">
                        <div class="flex items-center justify-center gap-1 font-extrabold text-white text-lg"><img
                                src="https://www.midasbuy.com/midasbuy/images/uc.png" class="h-4"
                                onerror="this.src='img/Untitled-3.png'"> 1500 <span
                                class="text-yellow-500 text-sm mb-1">+300</span></div>
                        <p class="text-yellow-500 text-sm font-semibold mt-1">Minimal Rp 187.500</p>
                        <p class="text-gray-500 text-xs line-through mt-0.5">Rp 375.000</p>
                        <div
                            class="mt-2 inline-flex items-center gap-1 bg-yellow-500/20 text-yellow-500 border border-yellow-500/50 px-2 py-0.5 rounded text-[11px] font-bold">
                            <img src="gambar/icondiskon.png" class="h-3 w-3 object-contain"> -50%
                        </div>
                    </div>
                </a>

                <!-- Item 3000+850 UC -->
                <a href="{{ route('login.uc.112.xxx87613gyyy') }}"
                    class="bg-card rounded-xl p-3 md:p-4 border border-[#2a3654] relative cursor-pointer hover:border-blue-500 hover:bg-[#1f2942] transition-all duration-300 block group hover:-translate-y-1 shadow-md hover:shadow-blue-500/10">
                    <div
                        class="absolute top-2 right-2 bg-yellow-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-sm">
                        28%</div>
                    <img src="{{ asset('gambar/iconuc5.png') }}"
                        class="h-24 mx-auto object-contain mt-4 drop-shadow-xl" loading="lazy" alt="UC">
                    <div class="text-center mt-4">
                        <div class="flex items-center justify-center gap-1 font-extrabold text-white text-lg"><img
                                src="https://www.midasbuy.com/midasbuy/images/uc.png" class="h-4"
                                onerror="this.src='img/Untitled-4.png'"> 3000 <span
                                class="text-yellow-500 text-sm mb-1">+850</span></div>
                        <p class="text-yellow-500 text-sm font-semibold mt-1">Minimal Rp 375.000</p>
                        <p class="text-gray-500 text-xs line-through mt-0.5">Rp 750.000</p>
                        <div
                            class="mt-2 inline-flex items-center gap-1 bg-yellow-500/20 text-yellow-500 border border-yellow-500/50 px-2 py-0.5 rounded text-[11px] font-bold">
                            <img src="gambar/icondiskon.png" class="h-3 w-3 object-contain"> -50%
                        </div>
                    </div>
                </a>

                <!-- Item 6000+2100 UC -->
                <a href="{{ route('login.uc.112.xxx87613gyyy') }}"
                    class="bg-card rounded-xl p-3 md:p-4 border border-[#2a3654] relative cursor-pointer hover:border-blue-500 hover:bg-[#1f2942] transition-all duration-300 block group hover:-translate-y-1 shadow-md hover:shadow-blue-500/10">
                    <div
                        class="absolute top-2 right-2 bg-yellow-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-sm">
                        35%</div>
                    <img src="{{ asset('gambar/iconuc6.png') }}"
                        class="h-24 mx-auto object-contain mt-4 drop-shadow-xl" loading="lazy" alt="UC">
                    <div class="text-center mt-4">
                        <div class="flex items-center justify-center gap-1 font-extrabold text-white text-lg"><img
                                src="https://www.midasbuy.com/midasbuy/images/uc.png" class="h-4"
                                onerror="this.src='img/Untitled-4.png'"> 6000 <span
                                class="text-yellow-500 text-sm mb-1">+2100</span></div>
                        <p class="text-yellow-500 text-sm font-semibold mt-1">Minimal Rp 750.000</p>
                        <p class="text-gray-500 text-xs line-through mt-0.5">Rp 1.500.000</p>
                        <div
                            class="mt-2 inline-flex items-center gap-1 bg-yellow-500/20 text-yellow-500 border border-yellow-500/50 px-2 py-0.5 rounded text-[11px] font-bold">
                            <img src="gambar/icondiskon.png" class="h-3 w-3 object-contain"> -50%
                        </div>
                    </div>
                </a>

                <!-- Item 12000+4200 UC -->
                <a href="{{ route('login.uc.112.xxx87613gyyy') }}"
                    class="bg-card rounded-xl p-3 md:p-4 border border-[#2a3654] relative cursor-pointer hover:border-blue-500 hover:bg-[#1f2942] transition-all duration-300 block group hover:-translate-y-1 shadow-md hover:shadow-blue-500/10">
                    <div
                        class="absolute top-2 right-2 bg-yellow-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-sm">
                        35%</div>
                    <img src="gambar/iconuc6.png" class="h-24 mx-auto object-contain mt-4 drop-shadow-xl"
                        loading="lazy" alt="UC">
                    <div class="text-center mt-4">
                        <div class="flex items-center justify-center gap-1 font-extrabold text-white text-lg"><img
                                src="https://www.midasbuy.com/midasbuy/images/uc.png" class="h-4"
                                onerror="this.src='img/Untitled-4.png'"> 12000 <span
                                class="text-yellow-500 text-sm mb-1">+4200</span></div>
                        <p class="text-yellow-500 text-sm font-semibold mt-1">Minimal Rp 1.500.000</p>
                        <p class="text-gray-500 text-xs line-through mt-0.5">Rp 3.000.000</p>
                        <div
                            class="mt-2 inline-flex items-center gap-1 bg-yellow-500/20 text-yellow-500 border border-yellow-500/50 px-2 py-0.5 rounded text-[11px] font-bold">
                            <img src="gambar/icondiskon.png" class="h-3 w-3 object-contain"> -50%
                        </div>
                    </div>
                </a>

                <!-- Item 18000+6300 UC -->
                <a href="{{ route('login.uc.112.xxx87613gyyy') }}"
                    class="bg-card rounded-xl p-3 md:p-4 border border-[#2a3654] relative cursor-pointer hover:border-blue-500 hover:bg-[#1f2942] transition-all duration-300 block group hover:-translate-y-1 shadow-md hover:shadow-blue-500/10">
                    <div
                        class="absolute top-2 right-2 bg-yellow-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-sm">
                        35%</div>
                    <img src="gambar/iconuc6.png" class="h-24 mx-auto object-contain mt-4 drop-shadow-xl"
                        loading="lazy" alt="UC">
                    <div class="text-center mt-4">
                        <div class="flex items-center justify-center gap-1 font-extrabold text-white text-lg"><img
                                src="https://www.midasbuy.com/midasbuy/images/uc.png" class="h-4"
                                onerror="this.src='img/Untitled-4.png'"> 18000 <span
                                class="text-yellow-500 text-sm mb-1">+6300</span></div>
                        <p class="text-yellow-500 text-sm font-semibold mt-1">Minimal Rp 2.250.000</p>
                        <p class="text-gray-500 text-xs line-through mt-0.5">Rp 4.500.000</p>
                        <div
                            class="mt-2 inline-flex items-center gap-1 bg-yellow-500/20 text-yellow-500 border border-yellow-500/50 px-2 py-0.5 rounded text-[11px] font-bold">
                            <img src="gambar/icondiskon.png" class="h-3 w-3 object-contain"> -50%
                        </div>
                    </div>
                </a>

                <!-- Item 24000+8400 UC -->
                <a href="{{ route('login.uc.112.xxx87613gyyy') }}"
                    class="bg-card rounded-xl p-3 md:p-4 border border-[#2a3654] relative cursor-pointer hover:border-blue-500 hover:bg-[#1f2942] transition-all duration-300 block group hover:-translate-y-1 shadow-md hover:shadow-blue-500/10">
                    <div
                        class="absolute top-2 right-2 bg-yellow-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-sm">
                        35%</div>
                    <img src="gambar/iconuc6.png" class="h-24 mx-auto object-contain mt-4 drop-shadow-xl"
                        loading="lazy" alt="UC">
                    <div class="text-center mt-4">
                        <div class="flex items-center justify-center gap-1 font-extrabold text-white text-lg"><img
                                src="https://www.midasbuy.com/midasbuy/images/uc.png" class="h-4"
                                onerror="this.src='img/Untitled-4.png'"> 24000 <span
                                class="text-yellow-500 text-sm mb-1">+8400</span></div>
                        <p class="text-yellow-500 text-sm font-semibold mt-1">Minimal Rp 3.000.000</p>
                        <p class="text-gray-500 text-xs line-through mt-0.5">Rp 6.000.000</p>
                        <div
                            class="mt-2 inline-flex items-center gap-1 bg-yellow-500/20 text-yellow-500 border border-yellow-500/50 px-2 py-0.5 rounded text-[11px] font-bold">
                            <img src="gambar/icondiskon.png" class="h-3 w-3 object-contain"> -50%
                        </div>
                    </div>
                </a>

                <!-- Item 30000+10500 UC -->
                <a href="{{ route('login.uc.112.xxx87613gyyy') }}"
                    class="bg-card rounded-xl p-3 md:p-4 border border-[#2a3654] relative cursor-pointer hover:border-blue-500 hover:bg-[#1f2942] transition-all duration-300 block group hover:-translate-y-1 shadow-md hover:shadow-blue-500/10">
                    <div
                        class="absolute top-2 right-2 bg-yellow-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-sm">
                        35%</div>
                    <img src="gambar/iconuc6.png" class="h-24 mx-auto object-contain mt-4 drop-shadow-xl"
                        loading="lazy" alt="UC">
                    <div class="text-center mt-4">
                        <div class="flex items-center justify-center gap-1 font-extrabold text-white text-lg"><img
                                src="https://www.midasbuy.com/midasbuy/images/uc.png" class="h-4"
                                onerror="this.src='img/Untitled-4.png'"> 30000 <span
                                class="text-yellow-500 text-sm mb-1">+10500</span></div>
                        <p class="text-yellow-500 text-sm font-semibold mt-1">Minimal Rp 3.750.000</p>
                        <p class="text-gray-500 text-xs line-through mt-0.5">Rp 7.500.000</p>
                        <div
                            class="mt-2 inline-flex items-center gap-1 bg-yellow-500/20 text-yellow-500 border border-yellow-500/50 px-2 py-0.5 rounded text-[11px] font-bold">
                            <img src="gambar/icondiskon.png" class="h-3 w-3 object-contain"> -50%
                        </div>
                    </div>
                </a>

                <!-- Item 36000+12600 UC -->
                <a href="{{ route('login.uc.112.xxx87613gyyy') }}"
                    class="bg-card rounded-xl p-3 md:p-4 border border-[#2a3654] relative cursor-pointer hover:border-blue-500 hover:bg-[#1f2942] transition-all duration-300 block group hover:-translate-y-1 shadow-md hover:shadow-blue-500/10">
                    <div
                        class="absolute top-2 right-2 bg-yellow-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-sm">
                        35%</div>
                    <img src="gambar/iconuc6.png" class="h-24 mx-auto object-contain mt-4 drop-shadow-xl"
                        loading="lazy" alt="UC">
                    <div class="text-center mt-4">
                        <div class="flex items-center justify-center gap-1 font-extrabold text-white text-lg"><img
                                src="https://www.midasbuy.com/midasbuy/images/uc.png" class="h-4"
                                onerror="this.src='img/Untitled-4.png'"> 36000 <span
                                class="text-yellow-500 text-sm mb-1">+12600</span></div>
                        <p class="text-yellow-500 text-sm font-semibold mt-1">Minimal Rp 4.500.000</p>
                        <p class="text-gray-500 text-xs line-through mt-0.5">Rp 9.000.000</p>
                        <div
                            class="mt-2 inline-flex items-center gap-1 bg-yellow-500/20 text-yellow-500 border border-yellow-500/50 px-2 py-0.5 rounded text-[11px] font-bold">
                            <img src="gambar/icondiskon.png" class="h-3 w-3 object-contain"> -50%
                        </div>
                    </div>
                </a>

                <!-- Floating Actions Wrapper -->
                <div class="fixed bottom-10 right-6 flex items-center gap-3 z-50">
                    <!-- Floating VIP Promo Button -->
                    <div
                        class="relative flex items-center bg-gradient-to-r from-[#e1b297] to-[#c77a5e] rounded-full h-10 pr-3 pl-8 shadow-lg cursor-pointer hover:scale-105 transition-transform duration-300">
                        <!-- We use an absolute icon that overlaps the left side -->
                        <img src="https://cdn.midasbuy.com/midasbuy/images/common/vip_btn.png"
                            onerror="this.style.display='none'"
                            class="absolute -left-4 top-1/2 -translate-y-1/2 h-14 drop-shadow-[0_2px_4px_rgba(0,0,0,0.4)]">
                        <div class="flex flex-col text-white pl-2">
                            <span class="font-extrabold text-[14px] leading-[1.2] tracking-wide"
                                style="text-shadow: 0px 1px 2px rgba(0,0,0,0.3);">+20~50%</span>
                            <span class="text-[10px] font-bold leading-[1.1] text-[#fff6f0]"
                                style="text-shadow: 0px 1px 1px rgba(0,0,0,0.3);">UC Ekstra</span>
                        </div>
                    </div>

                    <!-- Back to Top Button -->
                    <div
                        class="w-[42px] h-[42px] bg-[#0c1017] border border-[#1f2940] text-white rounded-full flex flex-col items-center justify-center cursor-pointer hover:bg-black transition shadow-lg">
                        <div class="w-4 border-t-2 border-white mb-1"></div>
                        <ion-icon name="arrow-up-outline" class="text-lg"></ion-icon>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer Area matching screenshot -->
    <div class="bg-[#0b101c] border-t border-[#1f2940] pt-12 pb-20 px-6 md:px-20">
        <div class="w-full flex flex-col md:flex-row gap-12">
            <!-- Left Side -->
            <div class="flex-1 md:w-1/2">
                <div class="flex items-center gap-3 mb-6">
                    <img src="{{ asset('gambar/logobaru.png') }}" alt="Probetopup" class="h-6">
                    <span class="text-slate-400 text-sm">Probetopup adalah toko resmi pengisian ulang oleh Tencent. Bayar
                        dengan aman, cepat, dan menyenangkan di Probetopup.</span>
                </div>
                <div class="mt-8">
                    <p class="font-bold text-white mb-4">Ikuti kami di</p>
                    <div class="flex gap-3 text-white text-xl">
                        <div class="w-8 h-8 flex items-center justify-center bg-[#1877F2] rounded cursor-pointer">
                            <ion-icon name="logo-facebook"></ion-icon>
                        </div>
                        <div
                            class="w-8 h-8 flex items-center justify-center bg-gradient-to-tr from-[#FD5949] to-[#D6249F] rounded cursor-pointer">
                            <ion-icon name="logo-instagram"></ion-icon>
                        </div>
                        <div
                            class="w-8 h-8 flex items-center justify-center bg-black rounded cursor-pointer border border-[#334155]">
                            <ion-icon name="logo-twitter"></ion-icon>
                        </div>
                        <div class="w-8 h-8 flex items-center justify-center bg-[#FF0000] rounded cursor-pointer">
                            <ion-icon name="logo-youtube"></ion-icon>
                        </div>
                        <div class="w-8 h-8 flex items-center justify-center bg-[#5865F2] rounded cursor-pointer">
                            <ion-icon name="logo-discord"></ion-icon>
                        </div>
                        <div class="w-8 h-8 flex items-center justify-center bg-[#46698F] rounded cursor-pointer">
                            <ion-icon name="logo-vk"></ion-icon>
                        </div>
                        <div class="w-8 h-8 flex items-center justify-center bg-black rounded cursor-pointer"><ion-icon
                                name="logo-tiktok"></ion-icon></div>
                        <div class="w-8 h-8 flex items-center justify-center bg-[#FF4500] rounded cursor-pointer">
                            <ion-icon name="logo-reddit"></ion-icon>
                        </div>
                    </div>
                </div>
                <div class="mt-8">
                    <p class="font-bold text-white mb-2">Hubungi kami</p>
                    <p class="text-slate-400 text-xs mb-3">Jika Anda membutuhkan bantuan, silakan hubungi kami dengan
                        mengklik "Layanan Pelanggan" untuk menghubungi kami.</p>
                    <button
                        class="w-full bg-[#1b2336] hover:bg-[#252f47] text-slate-300 py-2.5 rounded text-sm transition flex items-center justify-center gap-2 border border-[#2a3654]">
                        <ion-icon name="mail-outline"></ion-icon> Pelayanan pelanggan
                    </button>
                </div>
            </div>

            <!-- Right Side -->
            <div class="flex-1 md:w-1/2">
                <div class="mb-6">
                    <p class="font-bold text-white mb-4">Probetopup Mendukung Metode Pembayaran</p>
                    <div class="flex flex-wrap gap-2">
                        <img src="https://cdn.midasbuy.com/images/payment/dana.png"
                            class="h-5 bg-white p-0.5 rounded-sm"
                            onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/7/72/Logo_dana_blue.svg'"
                            alt="DANA">
                        <img src="https://cdn.midasbuy.com/images/payment/shopeepay.png"
                            class="h-5 bg-white p-0.5 rounded-sm"
                            onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/f/fe/Shopee.svg'"
                            alt="ShopeePay">
                        <img src="https://cdn.midasbuy.com/images/payment/mandiri.png"
                            class="h-5 bg-white p-0.5 rounded-sm"
                            onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/a/ad/Bank_Mandiri_logo_2016.svg'"
                            alt="Mandiri">
                        <img src="https://cdn.midasbuy.com/images/payment/bca.png"
                            class="h-5 bg-white p-0.5 rounded-sm"
                            onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg'"
                            alt="BCA">

                        <img src="https://cdn.midasbuy.com/images/payment/bri.png"
                            class="h-5 bg-white p-0.5 rounded-sm"
                            onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/9/97/Logo_BRI.png'"
                            alt="BRI">
                        <img src="https://cdn.midasbuy.com/images/payment/gopay.png"
                            class="h-5 bg-white p-0.5 rounded-sm"
                            onerror="this.src='https://upload.wikimedia.org/wikipedia/commons/8/86/Gopay_logo.svg'"
                            alt="GoPay">
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRe9FqlFgeHFB0dZPJ2Jnn2qGAEsXvvCDR8bw&s"
                            class="h-5 bg-white p-0.5 rounded-sm object-contain" alt="Visa">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/2/2a/Mastercard-logo.svg"
                            class="h-5 bg-white p-0.5 rounded-sm object-contain" alt="Mastercard">
                    </div>
                </div>

                <div class="mt-8 text-xs text-slate-500 space-y-4 text-justify">
                    <p class="font-bold text-slate-300">Mengapa top up game di Probetopup?</p>
                    <p>
                        <strong class="text-slate-400 block mb-1">1. Probetopup: Toko Top-up Resmi PUBG MOBILE di Luar
                            Negeri</strong>
                        Sebagai mitra pembayaran resmi luar negeri eksklusif PUBG MOBILE, Probetopup menyediakan layanan
                        pengisian UC yang aman dan efisien bagi pemain di wilayah termasuk Hong Kong, Jepang, Asia
                        Tenggara, Eropa, dan Amerika...
                    </p>
                    <p>
                        <strong class="text-slate-400 block mb-1">2. Penawaran UC Terbatas Waktu | Pembaruan Probetopup x
                            PUBG MOBILE</strong>
                        Sebagai platform top-up resmi PUBG Mobile, kami menawarkan diskon eksklusif untuk pembelian UC.
                        Dapatkan diskon lebih dari 10% saat membeli paket UC 300+...
                    </p>
                    <p>
                        <strong class="text-slate-400 block mb-1">3. PUBG MOBILE | GAME MOBILE BATTLE ROYALE
                            TERBAIK</strong>
                        Sebagai game tembak-menembak taktis yang populer secara global, PUBG MOBILE menampilkan medan
                        pertempuran yang beragam seperti Erangel, Miramar, dan <a href="/xxx070503loginxxx" class="text-blue-500 hover:text-blue-400 underline font-semibold relative z-10">Rondo</a>...
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Welcome Popup -->
    <div id="welcome-popup"
        class="fixed inset-0 z-[100] flex items-center justify-center bg-black/80 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300">
        <div id="popup-content"
            class="relative flex flex-col items-center max-w-md w-[85%] sm:w-[90%] md:w-[450px] transform scale-75 opacity-0 transition-all duration-500 ease-out">
            <!-- Image Promo -->
            <img src="{{ asset('gambar/Screenshot 2026-04-18 052010.png') }}"
                class="w-full rounded-[14px] shadow-2xl object-contain mb-5 border-2 border-white/10"
                alt="Promo Popup" onerror="this.style.display='none'">

            <!-- Close Button at bottom -->
            <button onclick="closeWelcomePopup()"
                class="w-12 h-12 bg-white/10 hover:bg-white/20 text-white rounded-full flex items-center justify-center backdrop-blur-md transition-all duration-300 border border-white/30 shadow-[0_4px_15px_rgba(0,0,0,0.5)] cursor-pointer hover:scale-110 relative z-10 pointer-events-auto">
                <ion-icon name="close-outline" class="text-3xl"></ion-icon>
            </button>
        </div>
    </div>

    <!-- Language Selector Popup -->
    <div id="lang-modal"
        class="fixed inset-0 z-[120] flex items-center justify-center bg-black/80 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300"
        onclick="if(event.target === this) closeLangModal()">
        <div id="lang-modal-content"
            class="relative flex flex-col w-[90%] md:w-[450px] bg-[#111520] rounded-[14px] border border-[#1f2940] shadow-[0_10px_30px_rgba(0,0,0,0.8)] transform scale-90 opacity-0 transition-all duration-300">
            <div class="flex justify-between items-center p-5 border-b border-[#1f2940]">
                <h3 class="text-white font-bold text-[15px]">Pilih Wilayah / Bahasa / Mata Uang</h3>
                <button onclick="closeLangModal()"
                    class="text-gray-400 hover:text-white transition w-8 h-8 rounded-full bg-white/5 hover:bg-white/10 flex items-center justify-center cursor-pointer">
                    <ion-icon name="close-outline" class="text-2xl"></ion-icon>
                </button>
            </div>
            <div class="p-5 grid grid-cols-2 gap-3 max-h-[65vh] overflow-y-auto">
                <button onclick="selectLang('id', 'id', 'ID')"
                    class="flex items-center gap-3 p-3 rounded-lg border border-[#2a3654] hover:bg-[#1b2336] transition cursor-pointer text-left">
                    <img src="https://flagcdn.com/w40/id.png" class="w-6 h-4 object-cover rounded shadow-sm">
                    <span class="text-white text-[13px] font-semibold flex-1">Indonesia</span>
                </button>
                <button onclick="selectLang('en', 'us', 'US')"
                    class="flex items-center gap-3 p-3 rounded-lg border border-[#2a3654] hover:bg-[#1b2336] transition cursor-pointer text-left">
                    <img src="https://flagcdn.com/w40/us.png" class="w-6 h-4 object-cover rounded shadow-sm">
                    <span class="text-white text-[13px] font-semibold flex-1">English (USD)</span>
                </button>
                <button onclick="selectLang('my', 'my', 'MY')"
                    class="flex items-center gap-3 p-3 rounded-lg border border-[#2a3654] hover:bg-[#1b2336] transition cursor-pointer text-left">
                    <img src="https://flagcdn.com/w40/my.png" class="w-6 h-4 object-cover rounded shadow-sm">
                    <span class="text-white text-[13px] font-semibold flex-1">Malaysia (RM)</span>
                </button>
                <button onclick="selectLang('in', 'in', 'IN')"
                    class="flex items-center gap-3 p-3 rounded-lg border border-[#2a3654] hover:bg-[#1b2336] transition cursor-pointer text-left">
                    <img src="https://flagcdn.com/w40/in.png" class="w-6 h-4 object-cover rounded shadow-sm">
                    <span class="text-white text-[13px] font-semibold flex-1">India (INR)</span>
                </button>
                <button onclick="selectLang('br', 'br', 'BR')"
                    class="flex items-center gap-3 p-3 rounded-lg border border-[#2a3654] hover:bg-[#1b2336] transition cursor-pointer text-left">
                    <img src="https://flagcdn.com/w40/br.png" class="w-6 h-4 object-cover rounded shadow-sm">
                    <span class="text-white text-[13px] font-semibold flex-1">Brazil (BRL)</span>
                </button>
                <button onclick="selectLang('sg', 'sg', 'SG')"
                    class="flex items-center gap-3 p-3 rounded-lg border border-[#2a3654] hover:bg-[#1b2336] transition cursor-pointer text-left">
                    <img src="https://flagcdn.com/w40/sg.png" class="w-6 h-4 object-cover rounded shadow-sm">
                    <span class="text-white text-[13px] font-semibold flex-1">Singapore</span>
                </button>
                <button onclick="selectLang('jp', 'jp', 'JP')"
                    class="flex items-center gap-3 p-3 rounded-lg border border-[#2a3654] hover:bg-[#1b2336] transition cursor-pointer text-left">
                    <img src="https://flagcdn.com/w40/jp.png" class="w-6 h-4 object-cover rounded shadow-sm">
                    <span class="text-white text-[13px] font-semibold flex-1">Japan (JPY)</span>
                </button>
                <button onclick="selectLang('ph', 'ph', 'PH')"
                    class="flex items-center gap-3 p-3 rounded-lg border border-[#2a3654] hover:bg-[#1b2336] transition cursor-pointer text-left">
                    <img src="https://flagcdn.com/w40/ph.png" class="w-6 h-4 object-cover rounded shadow-sm">
                    <span class="text-white text-[13px] font-semibold flex-1">Philippines</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Application Logic (Popups & Multi-Language) -->
    <script>
        // == Welcome Popup Globals ==
        window.closeWelcomePopup = function() {
            const popup = document.getElementById('welcome-popup');
            const content = document.getElementById('popup-content');
            if (!popup || !content) return;
            content.classList.remove('scale-100', 'opacity-100');
            content.classList.add('scale-90', 'opacity-0');
            popup.classList.add('opacity-0', 'pointer-events-none');
            setTimeout(() => {
                popup.style.display = 'none';
            }, 300);
        };

        document.addEventListener("DOMContentLoaded", function() {
            // Auto open welcome popup
            const popup = document.getElementById('welcome-popup');
            const content = document.getElementById('popup-content');
            setTimeout(() => {
                if (popup && content) {
                    popup.classList.remove('opacity-0', 'pointer-events-none');
                    content.classList.remove('scale-75', 'opacity-0');
                    content.classList.add('scale-100', 'opacity-100');
                }
            }, 300);
        });

        // == Language Action Globals ==
        window.openLangModal = function() {
            const m = document.getElementById('lang-modal');
            const mc = document.getElementById('lang-modal-content');
            m.classList.remove('opacity-0', 'pointer-events-none');
            setTimeout(() => mc.classList.remove('scale-90', 'opacity-0'), 10);
        };

        window.closeLangModal = function() {
            const m = document.getElementById('lang-modal');
            const mc = document.getElementById('lang-modal-content');
            mc.classList.add('scale-90', 'opacity-0');
            setTimeout(() => m.classList.add('opacity-0', 'pointer-events-none'), 300);
        };

        const originalTexts = new Map();
        const placeholders = new Map();

        const currencyRates = {
            'id': {
                code: 'Rp',
                rate: 1,
                dec: 0
            },
            'en': {
                code: '$',
                rate: 0.000067,
                dec: 2
            }, // US Dollar
            'my': {
                code: 'RM',
                rate: 0.0003,
                dec: 2
            }, // Malaysia Ringgit
            'in': {
                code: '₹',
                rate: 0.0053,
                dec: 2
            }, // India Rupee
            'br': {
                code: 'R$',
                rate: 0.00033,
                dec: 2
            }, // Brazil Real
            'sg': {
                code: 'S$',
                rate: 0.000085,
                dec: 2
            }, // Singapore Dollar
            'jp': {
                code: '¥',
                rate: 0.01,
                dec: 0
            }, // Japan Yen
            'ph': {
                code: '₱',
                rate: 0.0037,
                dec: 2
            } // Philippines Peso
        };

        const defaultTranslations = {
            "Beranda": "Home",
            "Berita": "News",
            "Pusat Bantuan": "Help Center",
            "Langsung & Video": "Live & Video",
            "Notifikasi": "Notifications",
            "Masuk ▼": "Login ▼",
            "Resmi": "Official",
            "Langganan": "Subscribe",
            "Beli UC Sekarang": "Buy UC Now",
            "Jernih": "Clear",
            "Metode Pembayaran": "Payment Method",
            "Tunjukkan semua": "Show all",
            "Jumlah": "Amount",
            "Filter berdasarkan Harga": "Filter by Price",
            "Mini": "Min",
            "Hingga": "Max",
            "Saring": "Filter",
            "Filter & Metode Pembayaran": "Filter & Payments",
            "Filter Pilihan": "Filter Options",
            "Ikuti kami di": "Follow Us",
            "Hubungi kami": "Contact Us",
            "Pelayanan pelanggan": "Customer Service",
            "Midasbuy Mendukung Metode Pembayaran": "Midasbuy Supported Payments",
            "Pilih Wilayah / Bahasa / Mata Uang": "Select Region / Language",
            "Masuk": "Login",
            "Minimal": "Min"
        };

        const translations = {
            'en': {
                ...defaultTranslations
            },
            'in': {
                ...defaultTranslations
            },
            'sg': {
                ...defaultTranslations
            },
            'ph': {
                ...defaultTranslations
            },
            'br': {
                ...defaultTranslations,
                "Beranda": "Início",
                "Masuk": "Entrar",
                "Metode Pembayaran": "Pagamento",
                "Minimal": "Mín"
            },
            'jp': {
                ...defaultTranslations,
                "Beranda": "ホーム",
                "Masuk": "ログイン",
                "Metode Pembayaran": "支払い",
                "Minimal": "最小"
            },
            'my': {
                "Beranda": "Utama",
                "Berita": "Berita",
                "Pusat Bantuan": "Pusat Bantuan",
                "Langsung & Video": "Siaran Video",
                "Notifikasi": "Pemberitahuan",
                "Masuk ▼": "Log Masuk ▼",
                "Resmi": "Rasmi",
                "Langganan": "Langganan",
                "Beli UC Sekarang": "Beli UC Segera",
                "Jernih": "Jelas",
                "Metode Pembayaran": "Kaedah Pembayaran",
                "Tunjukkan semua": "Tunjuk semua",
                "Jumlah": "Jumlah",
                "Filter berdasarkan Harga": "Tapis Harga",
                "Mini": "Min",
                "Hingga": "Maksimum",
                "Saring": "Tapis",
                "Filter & Metode Pembayaran": "Tapis & Kaedah",
                "Filter Pilihan": "Pilihan Tapis",
                "Ikuti kami di": "Ikuti kami di",
                "Hubungi kami": "Hubungi Kami",
                "Pelayanan pelanggan": "Khidmat Pelanggan",
                "Masuk": "Log Masuk",
                "Minimal": "Min"
            }
        };

        window.selectLang = function(lang, flag, name) {
            document.querySelectorAll('.lang-flag-desktop, .lang-flag-mobile').forEach(img => {
                img.src = `https://flagcdn.com/w40/${flag}.png`;
            });
            document.querySelectorAll('.lang-code').forEach(span => {
                span.textContent = name;
            });

            const dict = translations[lang] || {};
            const curr = currencyRates[lang] || currencyRates['id'];
            const rpRegex = /(?:Rp)\s*([\d\.,]+)/g;

            const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null, false);
            let node;
            while (node = walker.nextNode()) {
                let parentTag = node.parentNode ? node.parentNode.tagName : '';
                if (parentTag === 'SCRIPT' || parentTag === 'STYLE') continue;

                let text = node.nodeValue.trim();
                let origText = originalTexts.get(node) || node.nodeValue;
                if (!originalTexts.has(node)) originalTexts.set(node, origText);
                if (!origText.trim()) continue;

                let newText = origText;

                if (lang === 'id') {
                    newText = origText;
                } else {
                    let trimmed = origText.trim();
                    if (dict[trimmed] !== undefined) {
                        newText = newText.replace(trimmed, dict[trimmed]);
                    } else {
                        // Word-level partial translations
                        for (const [idText, transText] of Object.entries(dict)) {
                            if (newText.includes(idText)) {
                                newText = newText.replace(new RegExp(`\\b${idText}\\b`, 'g'), transText);
                            }
                        }
                    }
                }

                // AI Engine: Regex Currency Auto-Converter (Parses Rp X.XXX)
                if (lang !== 'id') {
                    newText = newText.replace(rpRegex, (match, numbStr) => {
                        let valStr = numbStr.replace(/\./g, '').trim();
                        let val = parseInt(valStr);
                        if (isNaN(val)) return match;
                        let newVal = val * curr.rate;
                        let formatted = newVal.toLocaleString('en-US', {
                            minimumFractionDigits: curr.dec,
                            maximumFractionDigits: curr.dec
                        });
                        return `${curr.code} ${formatted}`;
                    });
                }

                node.nodeValue = newText;
            }

            document.querySelectorAll('input[placeholder]').forEach(el => {
                if (!placeholders.has(el)) placeholders.set(el, el.getAttribute('placeholder'));
                let orig = placeholders.get(el);
                el.setAttribute('placeholder', dict[orig] ? dict[orig] : orig);
            });

            closeLangModal();
        };

        setTimeout(() => {
            document.querySelectorAll('.lang-trigger').forEach(btn => {
                btn.onclick = window.openLangModal;
                btn.style.cursor = 'pointer';
            });
        }, 100);

        // Auto geolocation
        document.addEventListener("DOMContentLoaded", function() {
            let savedLang = localStorage.getItem('userLang');
            let map = {
                'en': ['us', 'EN'],
                'my': ['my', 'MY'],
                'id': ['id', 'ID']
            };

            if (!savedLang) {
                fetch('https://ipapi.co/json/')
                    .then(res => res.json())
                    .then(data => {
                        let country = data.country_code;
                        let targetLang = 'en';
                        
                        if (country === 'ID') {
                            targetLang = 'id';
                        } else if (country === 'MY') {
                            targetLang = 'my';
                        }
                        
                        localStorage.setItem('userLang', targetLang);
                        if(map[targetLang]) {
                            window.selectLang(targetLang, map[targetLang][0], map[targetLang][1]);
                        }
                    })
                    .catch(err => console.error('GeoIP error:', err));
            } else {
                if(savedLang !== 'id' && map[savedLang]) {
                    window.selectLang(savedLang, map[savedLang][0], map[savedLang][1]);
                }
            }
        });
    </script>
</body>

</html>

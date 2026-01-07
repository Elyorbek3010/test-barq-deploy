<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes gradient {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .gradient-animate {
            background-size: 200% 200%;
            animation: gradient 3s ease infinite;
        }

        .nav-link {
            position: relative;
            overflow: hidden;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 2px;
            background: #FBFCF6;
            transform: translateX(-100%);
            opacity: 0;
            /* qo‘shildi */
            transition: transform 0.3s ease, opacity 0.5s ease;
        }

        .nav-link:hover::before {
            transform: translateX(0);
            opacity: 1;
            /* hoverda ko‘rinadi */
        }

        .search-modal {
            backdrop-filter: blur(12px);
            animation: fadeIn 0.2s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .search-content {
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .dropdown-menu {
            animation: dropdownSlide 0.3s ease;
        }

        @keyframes dropdownSlide {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .glow-effect {
            box-shadow: 0 0 20px rgba(168, 85, 247, 0.3);
        }

        .result-item {
            transition: all 0.3s ease;
        }

        .result-item:hover {
            transform: translateX(8px);
        }

        .mobile-menu {
            animation: slideInRight 0.3s ease;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
            }

            to {
                transform: translateX(0);
            }
        }

        .arrow-rotate {
            transition: transform 0.3s ease;
        }

        .dropdown-open .arrow-rotate {
            transform: rotate(180deg);
        }

        /* Mobile menu backdrop */
        .mobile-backdrop {
            backdrop-filter: blur(8px);
        }
    </style>
</head>

<body class="bg-gray-900">

    <!-- Navbar -->
    <nav class="relative bg-gradient-to-r from-[#1a1819] via-[#1d1b1c] to-[#1a1819] border-b border-[#3a3739]/30">
        <div class="mini:container mini:mx-auto px-4 sm:px-6 lg:px-10 py-4 lg:py-6">
            <div class="flex items-center justify-between">
                <!-- Logo -->
                <div class="relative group cursor-pointer">
                    <div class="absolute -inset-2 bg-gradient-to-r from-purple-600 via-pink-600 to-blue-600 rounded-lg opacity-0 group-hover:opacity-20 blur-xl transition duration-500"></div>
                    <svg class="w-[70px] sm:w-[80px] lg:w-[100px] relative transition-transform duration-300 group-hover:scale-105" viewBox="0 0 1582 532" fill="#FBFCF6" xmlns="http://www.w3.org/2000/svg">
                        <path d="M284.015 0C360.7 0.000202799 422.865 54.5505 422.865 121.842V135.134C422.865 178.766 396.728 217.041 357.443 238.562C407.712 256.888 443.062 300.384 443.062 351.127V378.818C443.062 446.11 380.896 500.66 304.211 500.66H0V0H151.723L88.084 204.752L87.8604 205.47H141.505L101.393 302.178L101.075 302.943H151.477L73.7002 492.143L74.6514 492.691L151.475 393.058V399.863H267.604C292.701 399.863 313.047 382.011 313.047 359.988V348.911C313.047 326.889 292.701 309.036 267.604 309.036H216.26L272.368 236.269L273.056 235.377H216.939L247.164 181.644C273.185 181.168 294.112 162.512 294.112 139.564C294.112 116.318 272.637 97.4736 246.146 97.4736H227.22L279.616 0.262695L279.758 0H284.015Z" />
                        <path d="M450.505 500.33L576.276 126.898H663.747V208.157H633.469L550.397 500.33H450.505ZM524.001 418.553L545.222 349.974H723.786L745.007 418.553H524.001ZM718.61 500.33L635.28 208.157V126.898H692.731L818.503 500.33H718.61ZM854.216 500.33V126.898H1015.96C1046.15 126.898 1071.77 131.728 1092.82 141.39C1113.87 151.051 1129.91 165.112 1140.95 183.572C1152 202.033 1157.52 224.461 1157.52 250.857V251.375C1157.52 275.356 1151.74 296.922 1140.18 316.072C1128.62 335.223 1113.18 349.111 1093.85 357.737L1168.39 500.33H1061.51L997.585 371.712C997.067 371.712 996.377 371.712 995.515 371.712C994.825 371.712 994.048 371.712 993.186 371.712H949.191V500.33H854.216ZM949.191 302.874H1005.35C1022.26 302.874 1035.63 298.216 1045.46 288.899C1055.47 279.411 1060.47 266.816 1060.47 251.116V250.599C1060.47 234.899 1055.38 222.304 1045.2 212.815C1035.02 203.327 1021.57 198.582 1004.83 198.582H949.191V302.874ZM1379.04 507.059C1341.43 507.059 1308.82 499.209 1281.22 483.509C1253.61 467.809 1232.31 445.553 1217.3 416.741C1202.29 387.757 1194.78 353.424 1194.78 313.743V313.226C1194.78 273.545 1202.29 239.298 1217.3 210.486C1232.48 181.675 1253.87 159.419 1281.48 143.719C1309.08 128.019 1341.6 120.169 1379.04 120.169C1417 120.169 1449.78 128.019 1477.38 143.719C1504.98 159.419 1526.2 181.675 1541.04 210.486C1556.05 239.298 1563.56 273.545 1563.56 313.226V313.743C1563.56 353.424 1556.05 387.757 1541.04 416.741C1526.2 445.553 1504.98 467.809 1477.38 483.509C1449.95 499.209 1417.17 507.059 1379.04 507.059ZM1379.04 428.387C1397.33 428.387 1412.94 423.729 1425.88 414.412C1438.99 404.923 1449.09 391.639 1456.16 374.559C1463.23 357.306 1466.77 337.034 1466.77 313.743V313.226C1466.77 289.762 1463.15 269.49 1455.9 252.41C1448.83 235.33 1438.73 222.132 1425.62 212.815C1412.51 203.499 1396.98 198.841 1379.04 198.841C1361.61 198.841 1346.26 203.499 1332.98 212.815C1319.86 221.959 1309.68 235.071 1302.44 252.151C1295.36 269.232 1291.83 289.59 1291.83 313.226V313.743C1291.83 337.207 1295.36 357.565 1302.44 374.817C1309.68 391.898 1319.86 405.096 1332.98 414.412C1346.09 423.729 1361.44 428.387 1379.04 428.387ZM1468.32 531.644L1349.02 361.102H1434.94L1554.24 531.644H1468.32Z" />
                    </svg>
                </div>

                <!-- Desktop Navigation & Search -->
                <div class="hidden lg:flex items-center gap-8">
                    <ul class="flex items-center gap-8">
                        <!-- Products with Dropdown -->
                        <li class="relative group dropdown-open">
                            <button class="nav-link flex items-center gap-2 text-[#FBFCF6]/80 hover:text-[#FBFCF6] transition-all duration-300 font-medium py-2 group">
                                <span>{{ __('homepage.products') }}</span>
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" version="1.1" class="w-3 h-3 fill-[#FBFCF6] transition-transform duration-300 group-hover:-rotate-180" viewBox="0 0 256 256" xml:space="preserve">
                                    <g style="stroke: none; stroke-width: 0; stroke-dasharray: none; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill-rule: nonzero; opacity: 1;" transform="translate(1.4065934065934016 1.4065934065934016) scale(2.81 2.81)">
                                        <path d="M 90 24.25 c 0 -0.896 -0.342 -1.792 -1.025 -2.475 c -1.366 -1.367 -3.583 -1.367 -4.949 0 L 45 60.8 L 5.975 21.775 c -1.367 -1.367 -3.583 -1.367 -4.95 0 c -1.366 1.367 -1.366 3.583 0 4.95 l 41.5 41.5 c 1.366 1.367 3.583 1.367 4.949 0 l 41.5 -41.5 C 89.658 26.042 90 25.146 90 24.25 z" style="stroke: none; stroke-width: 1; stroke-dasharray: none; stroke-linecap: butt; stroke-linejoin: miter; stroke-miterlimit: 10; fill-rule: nonzero; opacity: 1;" transform=" matrix(1 0 0 1 0 0) " stroke-linecap="round" />
                                    </g>
                                </svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <div class="dropdown-menu absolute top-full left-0 mt-2 w-80 bg-gradient-to-br from-[#2a2829] to-[#1a1819] rounded-xl shadow-2xl border border-[#3a3739]/50 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 z-50">
                                <div class="p-4">
                                    <div class="grid grid-cols-2 gap-3">
                                        <a href="#" class="p-4 rounded-lg bg-[#3a3739]/20 hover:bg-[#3a3739]/40 border border-transparent hover:border-purple-500/30 transition-all duration-300 group/item">
                                            <div class="flex flex-col gap-2">
                                                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center group-hover/item:scale-110 transition-transform">
                                                    <svg class="w-6 h-6 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <h3 class="text-[#FBFCF6] font-medium text-sm">Electronics</h3>
                                                    <p class="text-[#FBFCF6]/50 text-xs mt-1">Phones & Gadgets</p>
                                                </div>
                                            </div>
                                        </a>

                                        <a href="#" class="p-4 rounded-lg bg-[#3a3739]/20 hover:bg-[#3a3739]/40 border border-transparent hover:border-blue-500/30 transition-all duration-300 group/item">
                                            <div class="flex flex-col gap-2">
                                                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-500/20 to-cyan-500/20 flex items-center justify-center group-hover/item:scale-110 transition-transform">
                                                    <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <h3 class="text-[#FBFCF6] font-medium text-sm">Computers</h3>
                                                    <p class="text-[#FBFCF6]/50 text-xs mt-1">Laptops & PCs</p>
                                                </div>
                                            </div>
                                        </a>

                                        <a href="#" class="p-4 rounded-lg bg-[#3a3739]/20 hover:bg-[#3a3739]/40 border border-transparent hover:border-green-500/30 transition-all duration-300 group/item">
                                            <div class="flex flex-col gap-2">
                                                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-green-500/20 to-emerald-500/20 flex items-center justify-center group-hover/item:scale-110 transition-transform">
                                                    <svg class="w-6 h-6 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <h3 class="text-[#FBFCF6] font-medium text-sm">Home & Living</h3>
                                                    <p class="text-[#FBFCF6]/50 text-xs mt-1">Furniture & Decor</p>
                                                </div>
                                            </div>
                                        </a>

                                        <a href="#" class="p-4 rounded-lg bg-[#3a3739]/20 hover:bg-[#3a3739]/40 border border-transparent hover:border-pink-500/30 transition-all duration-300 group/item">
                                            <div class="flex flex-col gap-2">
                                                <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-pink-500/20 to-rose-500/20 flex items-center justify-center group-hover/item:scale-110 transition-transform">
                                                    <svg class="w-6 h-6 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <h3 class="text-[#FBFCF6] font-medium text-sm">Fashion</h3>
                                                    <p class="text-[#FBFCF6]/50 text-xs mt-1">Clothing & Accessories</p>
                                                </div>
                                            </div>
                                        </a>
                                    </div>

                                    <div class="mt-4 pt-4 border-t border-[#3a3739]/30">
                                        <a href="#" class="flex items-center justify-between p-3 rounded-lg hover:bg-[#3a3739]/20 transition-colors group/view">
                                            <span class="text-[#FBFCF6]/80 text-sm font-medium">View All Products</span>
                                            <svg class="w-5 h-5 text-purple-400 group-hover/view:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </li>

                        <li>
                            <a href="" class="nav-link text-[#FBFCF6]/80 hover:text-[#FBFCF6] transition-all duration-300 font-medium py-2 block">
                            {{ __('homepage.news') }}
                            </a>
                        </li>
                        <li>
                            <a href="" class="nav-link text-[#FBFCF6]/80 hover:text-[#FBFCF6] transition-all duration-300 font-medium py-2 block">
                            {{ __('homepage.vacancies') }}
                            </a>
                        </li>
                        <li>
                            <a href="" class="nav-link text-[#FBFCF6]/80 hover:text-[#FBFCF6] transition-all duration-300 font-medium py-2 block">
                            {{ __('homepage.contact') }}
                            </a>
                        </li>
                        <li>
                            <a href="" class="nav-link text-[#FBFCF6]/80 hover:text-[#FBFCF6] transition-all duration-300 font-medium py-2 block">
                            {{ __('homepage.stores') }}
                            </a>
                        </li>
                    </ul>

                    <!-- Search Button -->
                    <button onclick="openSearch()" class="flex items-center gap-2 px-4 py-2 rounded-lg bg-[#3a3739]/30 hover:bg-[#3a3739]/50 border border-[#3a3739]/50 hover:border-purple-500/50 text-[#FBFCF6]/60 hover:text-[#FBFCF6] transition-all duration-300 group">
                        <svg class="w-4 h-4 group-hover:rotate-12 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                        <span class="text-sm hidden sm:inline">{{ __('homepage.search') }}</span>
                        <kbd class="hidden sm:inline-flex items-center gap-1 px-2 py-0.5 text-xs font-semibold bg-[#1a1819] rounded border border-[#3a3739]">
                            <span>⌃</span>
                            <span>K</span>
                        </kbd>
                    </button>
                </div>

                <!-- Mobile Menu Button -->
                <div class="flex lg:hidden items-center gap-3">
                    <button onclick="openSearch()" class="p-2 rounded-lg bg-[#3a3739]/30 hover:bg-[#3a3739]/50 border border-[#3a3739]/50 text-[#FBFCF6]/60 hover:text-[#FBFCF6] transition-all">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>
                    <button onclick="toggleMobileMenu()" class="p-2 rounded-lg bg-[#3a3739]/30 hover:bg-[#3a3739]/50 border border-[#3a3739]/50 text-[#FBFCF6] transition-all">
                        <svg id="menuIcon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                        <svg id="closeIcon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Animated bottom border -->
        <div class="absolute bottom-0 left-0 w-full h-px bg-gradient-to-r from-transparent via-[#FBFCF6] to-transparent opacity-50"></div>
    </nav>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="fixed inset-0 z-40 hidden lg:hidden">
        <div class="mobile-backdrop absolute inset-0 bg-black/60" onclick="toggleMobileMenu()"></div>
        <div class="mobile-menu absolute top-0 right-0 h-full w-80 max-w-[85vw] bg-gradient-to-br from-[#2a2829] to-[#1a1819] shadow-2xl border-l border-[#3a3739]/50 overflow-y-auto">
            <div class="p-6">
                <div class="flex items-center justify-between mb-8">
                    <h2 class="text-[#FBFCF6] text-xl font-bold">Menu</h2>
                    <button onclick="toggleMobileMenu()" class="p-2 rounded-lg hover:bg-[#3a3739]/30 transition-colors">
                        <svg class="w-6 h-6 text-[#FBFCF6]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <nav class="space-y-2">
                    <!-- Products Accordion -->
                    <div class="border-b border-[#3a3739]/30 pb-2">
                        <button onclick="toggleMobileDropdown()" class="w-full flex items-center justify-between p-3 rounded-lg hover:bg-[#3a3739]/20 transition-colors text-[#FBFCF6]">
                            <span class="font-medium">Products</span>
                            <svg id="mobileDropdownArrow" class="w-5 h-5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div id="mobileDropdown" class="hidden mt-2 ml-4 space-y-2">
                            <a href="#" class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#3a3739]/20 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-[#FBFCF6] text-sm font-medium">Electronics</h3>
                                    <p class="text-[#FBFCF6]/50 text-xs">Phones & Gadgets</p>
                                </div>
                            </a>
                            <a href="#" class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#3a3739]/20 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-blue-500/20 to-cyan-500/20 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-[#FBFCF6] text-sm font-medium">Computers</h3>
                                    <p class="text-[#FBFCF6]/50 text-xs">Laptops & PCs</p>
                                </div>
                            </a>
                            <a href="#" class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#3a3739]/20 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-green-500/20 to-emerald-500/20 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-[#FBFCF6] text-sm font-medium">Home & Living</h3>
                                    <p class="text-[#FBFCF6]/50 text-xs">Furniture & Decor</p>
                                </div>
                            </a>
                            <a href="#" class="flex items-center gap-3 p-3 rounded-lg hover:bg-[#3a3739]/20 transition-colors">
                                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-pink-500/20 to-rose-500/20 flex items-center justify-center">
                                    <svg class="w-5 h-5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-[#FBFCF6] text-sm font-medium">Fashion</h3>
                                    <p class="text-[#FBFCF6]/50 text-xs">Clothing & Accessories</p>
                                </div>
                            </a>
                        </div>
                    </div>

                    <a href="#" class="block p-3 rounded-lg hover:bg-[#3a3739]/20 transition-colors text-[#FBFCF6] font-medium">
                        News
                    </a>
                    <a href="#" class="block p-3 rounded-lg hover:bg-[#3a3739]/20 transition-colors text-[#FBFCF6] font-medium">
                        Vacancies
                    </a>
                    <a href="#" class="block p-3 rounded-lg hover:bg-[#3a3739]/20 transition-colors text-[#FBFCF6] font-medium">
                        Contact
                    </a>
                    <a href="#" class="block p-3 rounded-lg hover:bg-[#3a3739]/20 transition-colors text-[#FBFCF6] font-medium">
                        Stores
                    </a>
                </nav>
            </div>
        </div>
    </div>

    <div id="searchModal" class="search-modal fixed inset-0 z-50 hidden items-start justify-center pt-20 px-4 bg-black/60">
        <div class="search-content w-full max-w-2xl bg-gradient-to-br from-[#2a2829] to-[#1a1819] rounded-2xl shadow-2xl border border-[#3a3739]/50 overflow-hidden" onclick="event.stopPropagation()">
            <!-- Search Header -->
            <div class="flex items-center gap-3 px-6 py-4 border-b border-[#3a3739]/30">
                <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                <input
                    id="searchInput"
                    type="text"
                    placeholder="Search products, news, vacancies..."
                    class="flex-1 bg-transparent text-[#FBFCF6] placeholder-[#FBFCF6]/40 outline-none text-lg"
                    oninput="filterResults()" />
                <button onclick="closeSearch()" class="p-2 hover:bg-[#3a3739]/30 rounded-lg transition-colors">
                    <svg class="w-5 h-5 text-[#FBFCF6]/60" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Search Results -->
            <div class="p-6 max-h-[60vh] overflow-y-auto" id="searchResults">
                <div id="emptyState" class="text-center py-12">
                    <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gradient-to-br from-purple-500/20 to-pink-500/20 mb-4">
                        <svg class="w-8 h-8 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <p class="text-[#FBFCF6]/60 text-lg">Start typing to search...</p>
                    <p class="text-[#FBFCF6]/40 text-sm mt-2">Try searching for products, news, or vacancies</p>
                </div>

                <div id="resultsList" class="space-y-3 hidden">
                    <a href="#" class="result-item block p-4 rounded-lg bg-[#3a3739]/20 hover:bg-[#3a3739]/40 border border-transparent hover:border-purple-500/30 transition-all duration-300" data-name="products">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-purple-500/20 to-pink-500/20 flex items-center justify-center">
                                <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-[#FBFCF6] font-medium">Products</h3>
                                <p class="text-[#FBFCF6]/50 text-sm">Browse our product catalog</p>
                            </div>
                        </div>
                    </a>

                    <a href="#" class="result-item block p-4 rounded-lg bg-[#3a3739]/20 hover:bg-[#3a3739]/40 border border-transparent hover:border-purple-500/30 transition-all duration-300" data-name="news">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-500/20 to-cyan-500/20 flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-[#FBFCF6] font-medium">News</h3>
                                <p class="text-[#FBFCF6]/50 text-sm">Latest updates and announcements</p>
                            </div>
                        </div>
                    </a>

                    <a href="#" class="result-item block p-4 rounded-lg bg-[#3a3739]/20 hover:bg-[#3a3739]/40 border border-transparent hover:border-purple-500/30 transition-all duration-300" data-name="vacancies">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-green-500/20 to-emerald-500/20 flex items-center justify-center">
                                <svg class="w-5 h-5 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-[#FBFCF6] font-medium">Vacancies</h3>
                                <p class="text-[#FBFCF6]/50 text-sm">Join our team</p>
                            </div>
                        </div>
                    </a>

                    <a href="#" class="result-item block p-4 rounded-lg bg-[#3a3739]/20 hover:bg-[#3a3739]/40 border border-transparent hover:border-purple-500/30 transition-all duration-300" data-name="contact">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-orange-500/20 to-red-500/20 flex items-center justify-center">
                                <svg class="w-5 h-5 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-[#FBFCF6] font-medium">Contact</h3>
                                <p class="text-[#FBFCF6]/50 text-sm">Get in touch with us</p>
                            </div>
                        </div>
                    </a>

                    <a href="#" class="result-item block p-4 rounded-lg bg-[#3a3739]/20 hover:bg-[#3a3739]/40 border border-transparent hover:border-purple-500/30 transition-all duration-300" data-name="stores">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-pink-500/20 to-rose-500/20 flex items-center justify-center">
                                <svg class="w-5 h-5 text-pink-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-[#FBFCF6] font-medium">Stores</h3>
                                <p class="text-[#FBFCF6]/50 text-sm">Find stores near you</p>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Search Modal Functions
        function openSearch() {
            document.getElementById('searchModal').classList.remove('hidden');
            document.getElementById('searchModal').classList.add('flex');
            document.getElementById('searchInput').focus();
        }

        function closeSearch() {
            document.getElementById('searchModal').classList.add('hidden');
            document.getElementById('searchModal').classList.remove('flex');
            document.getElementById('searchInput').value = '';
            filterResults();
        }

        function filterResults() {
            const query = document.getElementById('searchInput').value.toLowerCase();
            const emptyState = document.getElementById('emptyState');
            const resultsList = document.getElementById('resultsList');
            const results = resultsList.querySelectorAll('.result-item');

            if (query === '') {
                emptyState.classList.remove('hidden');
                resultsList.classList.add('hidden');
                return;
            }

            emptyState.classList.add('hidden');
            resultsList.classList.remove('hidden');

            let visibleCount = 0;
            results.forEach(result => {
                const name = result.getAttribute('data-name').toLowerCase();
                if (name.includes(query)) {
                    result.style.display = 'block';
                    visibleCount++;
                } else {
                    result.style.display = 'none';
                }
            });

            if (visibleCount === 0) {
                emptyState.classList.remove('hidden');
                resultsList.classList.add('hidden');
                emptyState.innerHTML = `
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-gradient-to-br from-purple-500/20 to-pink-500/20 mb-4">
                    <svg class="w-8 h-8 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <p class="text-[#FBFCF6]/60 text-lg">No results found</p>
                <p class="text-[#FBFCF6]/40 text-sm mt-2">Try a different search term</p>
            `;
            }
        }

        // Keyboard Shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl+K or Cmd+K to open search
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                openSearch();
            }

            // Escape to close search
            if (e.key === 'Escape') {
                closeSearch();
            }
        });

        // Close modal when clicking outside
        document.getElementById('searchModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeSearch();
            }
        });


        function toggleMobileMenu() {
            const mobileMenu = document.getElementById('mobileMenu');
            const menuIcon = document.getElementById('menuIcon');
            const closeIcon = document.getElementById('closeIcon');

            // Menu holatini toggle qilish
            mobileMenu.classList.toggle('hidden');

            // Icon holatini toggle qilish
            menuIcon.classList.toggle('hidden');
            closeIcon.classList.toggle('hidden');
        }

        // Mobile dropdown (Products) toggle
        function toggleMobileDropdown() {
            const dropdown = document.getElementById('mobileDropdown');
            const arrow = document.getElementById('mobileDropdownArrow');

            dropdown.classList.toggle('hidden');
            arrow.classList.toggle('rotate-180'); // Tailwind rotate-180 bilan arrow tepaga qaraydi
        }
    </script>
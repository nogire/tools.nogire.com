<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : "Nogire | Professional Financial Suite"; ?></title>
    
    <!-- Meta SEO Essentials -->
    <meta name="description" content="<?php echo isset($page_description) ? $page_description : "Nogire offers clean, instant financial tools for freelancers and agencies."; ?>">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://tools.nogire.com/">

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="/N.WebIcon.png">

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            50: '#f0fdf4',
                            100: '#dcfce7',
                            200: '#bbf7d0',
                            400: '#4ade80',
                            500: '#22c55e',
                            600: '#16a34a',
                            700: '#15803d',
                            800: '#166534',
                            900: '#14532d',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .card-shadow {
            box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.05), 0 8px 10px -6px rgba(0, 0, 0, 0.02);
        }
        .card-shadow-hover:hover {
            box-shadow: 0 20px 35px -10px rgba(22, 163, 74, 0.12), 0 10px 15px -5px rgba(0, 0, 0, 0.04);
        }
    </style>

    <?php if (isset($custom_schema)) { echo $custom_schema; } ?>
</head>
<body class="font-sans text-slate-800 antialiased min-h-full flex flex-col justify-between bg-slate-50 selection:bg-brand-500 selection:text-white">

    <!-- Header Navigation -->
    <header class="bg-white/80 backdrop-blur-md border-b border-slate-200/80 sticky top-0 z-50 transition-all">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            
            <!-- Logo links strictly to nogire.com -->
            <a href="https://tools.nogire.com" class="flex items-center space-x-3 group">
                <img src="/N.WebIcon.png" alt="Nogire Logo" class="w-10 h-10 object-contain rounded-xl shadow-sm group-hover:scale-105 transition-transform" onerror="this.onerror=null; this.src='N.WebIcon.png';">
                <div class="flex items-center">
                    <span class="text-xl font-black tracking-tight text-slate-900">tools.nogire<span class="text-brand-600">.com</span></span>
                    <span class="hidden sm:inline-flex ml-3 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-brand-50 text-brand-700 border border-brand-200/60 uppercase tracking-wide">
                        Financial Suite
                    </span>
                </div>
            </a>
            
            <!-- Desktop Top-Right Navigation & Connect -->
            <div class="hidden lg:flex items-center">
                <!-- Tool Links Navigation Group -->
                <nav class="flex items-center space-x-1 bg-slate-100/80 p-1.5 rounded-xl text-xs font-semibold text-slate-600 border border-slate-200/60">
                    <!-- Invoice Payout -->
                    <a href="https://tools.nogire.com/invoice-payout" class="px-3.5 py-1.5 rounded-lg transition-all <?php echo (isset($current_page) && ($current_page === 'invoice' || $current_page === 'invoice-payout')) ? 'bg-white text-slate-900 shadow-[0_2px_8px_-2px_rgba(0,0,0,0.08),0_1px_3px_0_rgba(0,0,0,0.04)] border border-slate-200/80 font-bold' : 'hover:bg-white/60 hover:text-slate-900'; ?>">
                        Invoice Payout
                    </a>

                    <!-- Hourly Rate -->
                    <a href="https://tools.nogire.com/hourly-rate" class="px-3.5 py-1.5 rounded-lg transition-all <?php echo (isset($current_page) && ($current_page === 'hourly' || $current_page === 'hourly-rate')) ? 'bg-white text-slate-900 shadow-[0_2px_8px_-2px_rgba(0,0,0,0.08),0_1px_3px_0_rgba(0,0,0,0.04)] border border-slate-200/80 font-bold' : 'hover:bg-white/60 hover:text-slate-900'; ?>">
                        Hourly Rate
                    </a>

                    <!-- Project Estimator -->
                    <a href="https://tools.nogire.com/project-estimator" class="px-3.5 py-1.5 rounded-lg transition-all <?php echo (isset($current_page) && ($current_page === 'estimator' || $current_page === 'project-estimator')) ? 'bg-white text-slate-900 shadow-[0_2px_8px_-2px_rgba(0,0,0,0.08),0_1px_3px_0_rgba(0,0,0,0.04)] border border-slate-200/80 font-bold' : 'hover:bg-white/60 hover:text-slate-900'; ?>">
                        Project Estimator
                    </a>

                    <!-- FX & Tax Net -->
                    <a href="https://tools.nogire.com/fx-tax-calculator" class="px-3.5 py-1.5 rounded-lg transition-all <?php echo (isset($current_page) && ($current_page === 'fx' || $current_page === 'fx-tax')) ? 'bg-white text-slate-900 shadow-[0_2px_8px_-2px_rgba(0,0,0,0.08),0_1px_3px_0_rgba(0,0,0,0.04)] border border-slate-200/80 font-bold' : 'hover:bg-white/60 hover:text-slate-900'; ?>">
                        FX & Tax Net
                    </a>
                </nav>

                <!-- Visual Divider -->
                <div class="h-5 border-r border-slate-200 ml-5 mr-3"></div>

                <!-- Light & Premium Connect Button -->
                <a href="https://tools.nogire.com/connect" class="inline-flex items-center space-x-2 px-4 py-2 rounded-xl text-xs font-bold transition-all duration-200 group <?php echo (isset($current_page) && $current_page === 'connect') ? 'bg-emerald-600 text-white shadow-md border border-emerald-600' : 'text-emerald-800 bg-emerald-50 hover:bg-emerald-600 hover:text-white border border-emerald-200/80 hover:border-emerald-600 shadow-sm'; ?>">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 group-hover:bg-white <?php echo (isset($current_page) && $current_page === 'connect') ? 'bg-white' : 'animate-pulse'; ?>"></span>
                    <span>Connect</span>
                    <svg class="w-3.5 h-3.5 <?php echo (isset($current_page) && $current_page === 'connect') ? 'text-white' : 'text-emerald-600 group-hover:text-white'; ?> group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                    </svg>
                </a>
            </div>

            <!-- Mobile Top-Right Dropdown Selector -->
            <div class="lg:hidden flex items-center space-x-2">
                <select onchange="if (this.value) window.location.href = this.value;" class="bg-slate-100 text-xs font-bold rounded-xl px-3 py-2 border border-slate-200 text-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500">
                    <option value="" disabled <?php echo !isset($current_page) ? 'selected' : ''; ?>>Navigate...</option>
                    <option value="https://tools.nogire.com/invoice-payout" <?php echo (isset($current_page) && ($current_page === 'invoice' || $current_page === 'invoice-payout')) ? 'selected' : ''; ?>>Invoice Payout</option>
                    <option value="https://nogire.com/hourly-rate" <?php echo (isset($current_page) && ($current_page === 'hourly' || $current_page === 'hourly-rate')) ? 'selected' : ''; ?>>Hourly Rate</option>
                    <option value="https://tools.nogire.com/project-estimator" <?php echo (isset($current_page) && ($current_page === 'estimator' || $current_page === 'project-estimator')) ? 'selected' : ''; ?>>Project Estimator</option>
                    <option value="https://tools.nogire.com/fx-tax-calculator" <?php echo (isset($current_page) && ($current_page === 'fx' || $current_page === 'fx-tax')) ? 'selected' : ''; ?>>FX & Tax Net</option>
                    <option value="https://tools.nogire.com/connect" <?php echo (isset($current_page) && $current_page === 'connect') ? 'selected' : ''; ?>>Connect / Contact Us</option>
                </select>
            </div>
        </div>
    </header>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NIA - System Dashboard')</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        /* --- Core Theme & Typography --- */
        body {
            font-family: 'Outfit', sans-serif;
            /* Switched to a more modern, geometric font */
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #ecfdf5 100%);
            color: #0f172a;
            position: relative;
        }

        /* Ambient Background Sun/Water Glows */
        body::before {
            content: '';
            position: absolute;
            top: -10%;
            left: -10%;
            width: 50vw;
            height: 50vw;
            background: radial-gradient(circle, rgba(253, 250, 201, 0.6) 0%, rgba(255, 255, 255, 0) 70%);
            z-index: -1;
            animation: float 15s ease-in-out infinite alternate;
        }

        body::after {
            content: '';
            position: absolute;
            bottom: -20%;
            right: -10%;
            width: 60vw;
            height: 60vw;
            background: radial-gradient(circle, rgba(186, 230, 253, 0.5) 0%, rgba(209, 250, 229, 0.3) 50%, rgba(255, 255, 255, 0) 80%);
            z-index: -1;
            animation: float 20s ease-in-out infinite alternate-reverse;
        }

        /* --- Glassmorphism Utilities --- */
        .glass-panel {
            background: rgba(255, 255, 255, 0.65);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 8px 32px 0 rgba(14, 165, 233, 0.05);
        }

        .glass-sidebar {
            background: linear-gradient(180deg, rgba(240, 249, 255, 0.8) 0%, rgba(204, 251, 241, 0.7) 100%);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-right: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 4px 0 24px rgba(56, 189, 248, 0.1);
        }

        /* --- Global Scrollbar (Liquid Style) --- */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #bae6fd;
            border-radius: 20px;
            border: 2px solid transparent;
            background-clip: padding-box;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #7dd3fc;
            border: 0;
        }

        .hide-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .hide-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        /* --- Animations --- */
        @keyframes float {
            0% {
                transform: translateY(0px) scale(1);
            }

            50% {
                transform: translateY(-20px) scale(1.05);
            }

            100% {
                transform: translateY(0px) scale(1);
            }
        }

        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes waterRipple {
            0% {
                box-shadow: 0 0 0 0 rgba(56, 189, 248, 0.4);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(56, 189, 248, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(56, 189, 248, 0);
            }
        }

        .animate-fade-up {
            animation: fadeUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }

        .delay-100 {
            animation-delay: 100ms;
            opacity: 0;
        }

        .delay-200 {
            animation-delay: 200ms;
            opacity: 0;
        }

        /* --- Sidebar Nav Items --- */
        .nav-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            padding: 0.85rem 1.25rem;
            border-radius: 1rem;
            color: #475569;
            font-size: 0.95rem;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .nav-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transform: translateX(-100%);
            transition: transform 0.5s;
        }

        .nav-item:hover::before {
            transform: translateX(100%);
        }

        .nav-item:hover {
            background-color: rgba(255, 255, 255, 0.8);
            color: #0369a1;
            box-shadow: 0 4px 12px rgba(186, 230, 253, 0.4);
            transform: translateX(4px);
        }

        .nav-item.active {
            background: linear-gradient(135deg, #ffffff 0%, #f0f9ff 100%);
            color: #0284c7;
            font-weight: 700;
            border: 1px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 8px 16px rgba(56, 189, 248, 0.15);
        }

        .nav-item.active i {
            color: #0ea5e9;
            transform: scale(1.1);
        }

        .nav-item i {
            width: 1.5rem;
            text-align: center;
            font-size: 1.1rem;
            color: #94a3b8;
            transition: all 0.3s ease;
        }

        .nav-item:hover i {
            color: #0284c7;
        }

        /* --- Form Elements (Shared) --- */
        .field-label {
            display: block;
            font-size: 0.75rem;
            font-weight: 700;
            color: #0369a1;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 0.5rem;
        }

        .styled-input {
            width: 100%;
            height: 3.5rem;
            padding: 0 1.25rem;
            border: 2px solid transparent;
            border-radius: 1rem;
            background-color: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(4px);
            font-size: 0.95rem;
            font-weight: 500;
            color: #0f172a;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.02);
        }

        .styled-input:focus {
            background-color: #ffffff;
            border-color: #7dd3fc;
            box-shadow: 0 0 0 4px rgba(125, 211, 252, 0.2), inset 0 2px 4px rgba(0, 0, 0, 0.01);
            outline: none;
            transform: translateY(-2px);
        }

        /* Custom Dropdown Arrow */
        .select-wrapper {
            position: relative;
        }

        .select-arrow {
            position: absolute;
            right: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: #38bdf8;
            pointer-events: none;
            transition: transform 0.3s ease;
        }

        .select-wrapper:focus-within .select-arrow {
            transform: translateY(-50%) rotate(180deg);
        }
    </style>

    @stack('styles')
</head>

<body class="flex h-screen overflow-hidden">

    @auth
        <aside class="w-72 glass-sidebar flex flex-col z-20 flex-shrink-0 relative">

            <div class="h-24 flex items-center px-8 border-b border-white/40">
                <div class="flex items-center gap-4 group cursor-pointer">
                    <div
                        class="w-10 h-10 bg-gradient-to-br from-sky-400 to-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-sky-400/30 group-hover:animate-[waterRipple_1.5s_infinite]">
                        <i class="fa-solid fa-droplet text-white text-lg"></i>
                    </div>
                    <div>
                        <span class="block font-extrabold text-xl tracking-tight text-slate-800">Planning Unit</span>
                        <span class="block text-[10px] font-bold tracking-widest text-emerald-500 uppercase">Irrigation
                            Systems</span>
                    </div>
                </div>
            </div>

            <nav class="flex-1 px-5 py-8 space-y-3 overflow-y-auto hide-scrollbar">
                <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fa-solid fa-house"></i>
                    <span>Main Dashboard</span>
                </a>

                <div class="pt-4 pb-2">
                    <div class="h-px w-full bg-gradient-to-r from-transparent via-sky-200 to-transparent"></div>
                    <p class="text-[10px] font-extrabold text-sky-600/70 uppercase tracking-widest text-center mt-4 mb-2">
                        Teams</p>
                </div>

                @if(auth()->user()->role === 'fs')
                    <a href="{{ route('resolutions.index') }}"
                        class="nav-item {{ request()->routeIs('resolutions.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-map-location-dot"></i>
                        <span>Feasibility Study</span>
                    </a>
                @endif

                @if(auth()->user()->role === 'rp_wsis')
                    <a href="{{ route('rp_wsis.index') }}"
                        class="nav-item {{ request()->routeIs('rp_wsis.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-clipboard-check"></i>
                        <span>R&P WSIS Review</span>
                    </a>
                @endif

                @if(auth()->user()->role === 'row')
                    <a href="{{ route('row.index') }}" class="nav-item {{ request()->routeIs('row.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-road-barrier"></i>
                        <span>Right of Way</span>
                    </a>
                @endif

                @if(auth()->user()->role === 'programming')
                    <a href="{{ route('programming.index') }}"
                        class="nav-item {{ request()->routeIs('programming.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-laptop-code"></i>
                        <span>Programming Dept</span>
                    </a>
                @endif

                @if(auth()->user()->role === 'contracts')
                    <a href="{{ route('contracts.index') }}"
                        class="nav-item {{ request()->routeIs('contracts.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-file-signature"></i>
                        <span>Contract Mgmt</span>
                    </a>
                @endif

                @if(auth()->user()->role === 'pcr')
                    <a href="{{ route('pcr.index') }}" class="nav-item {{ request()->routeIs('pcr.*') ? 'active' : '' }}">
                        <i class="fa-solid fa-chart-pie"></i>
                        <span>Project Completion</span>
                    </a>
                @endif
            </nav>

            <div class="p-5 mt-auto border-t border-white/40 bg-white/20 backdrop-blur-md">
                <div
                    class="flex items-center gap-4 bg-white/60 p-3 rounded-2xl border border-white shadow-sm hover:bg-white/80 transition cursor-pointer">
                    <div
                        class="w-10 h-10 rounded-xl bg-gradient-to-tr from-amber-200 to-orange-300 flex items-center justify-center text-sm font-black text-orange-800 shadow-inner">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <div class="flex-1 overflow-hidden">
                        <p class="text-sm font-extrabold text-slate-800 truncate">{{ auth()->user()->name }}</p>
                        <p class="text-[10px] font-bold text-sky-600 uppercase tracking-wider">
                            {{ str_replace('_', ' ', auth()->user()->role) }} Team
                        </p>
                    </div>
                </div>
            </div>
        </aside>
    @endauth

    <div class="flex-1 flex flex-col min-w-0 z-10">

        <header
            class="h-24 glass-panel border-b border-white/60 flex items-center justify-between px-10 z-10 flex-shrink-0 sticky top-0">
            <div>
                <h1 class="text-2xl font-black text-slate-800 tracking-tight">@yield('header_title', 'Dashboard')</h1>
                <p class="text-sm font-medium text-slate-500 mt-1 flex items-center gap-2">
                    <i class="fa-solid fa-leaf text-emerald-400"></i>
                    @yield('header_subtitle', 'Welcome to the document routing system.')
                </p>
            </div>

            @auth
                <div class="flex items-center gap-4">
                    <button
                        class="w-10 h-10 rounded-full bg-white/50 border border-white text-sky-600 hover:bg-white hover:text-sky-700 hover:shadow-md transition flex items-center justify-center relative">
                        <i class="fa-regular fa-bell"></i>
                        <span class="absolute top-2 right-2.5 w-2 h-2 bg-rose-400 rounded-full animate-pulse"></span>
                    </button>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="group flex items-center gap-2 text-sm font-bold text-slate-600 hover:text-rose-600 bg-white/50 backdrop-blur-sm border border-white hover:border-rose-200 hover:bg-rose-50 px-5 py-2.5 rounded-full shadow-sm hover:shadow-md transition-all">
                            <i class="fa-solid fa-power-off group-hover:rotate-90 transition-transform duration-300"></i>
                            Logout
                        </button>
                    </form>
                </div>
            @endauth
        </header>

        <main class="flex-1 overflow-y-auto p-10 relative">
            <div class="max-w-7xl mx-auto">
                @yield('content')
            </div>
        </main>
    </div>

    @stack('scripts')
</body>

</html>
<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Admin - CV SATTVA')</title>

    {{-- TAILWIND --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- ALPINE --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- DATATABLES --}}
    <link rel="stylesheet"
        href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    {{-- CHART JS --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>


    {{-- =========================================================
        CSS ADMIN
    ========================================================== --}}
    <style>
        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            min-height: 100%;
        }

        body {
            background: #F7F3EE;
            font-family: Arial, Helvetica, sans-serif;
            overflow-x: hidden;
        }


        /* =====================================================
           LAYOUT
        ====================================================== */

        .admin-layout {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }


        /* =====================================================
           SIDEBAR
        ====================================================== */

        .sidebar {
            position: fixed;

            top: 0;
            left: 0;
            bottom: 0;

            width: 220px;
            height: 100vh;

            display: flex;
            flex-direction: column;

            background: #38251F;
            color: #FFFFFF;

            z-index: 9999;

            overflow: hidden;
        }


        /* =====================================================
           HEADER SIDEBAR
        ====================================================== */

        .sidebar-header {
            height: 82px;
            min-height: 82px;

            display: flex;
            align-items: center;

            padding: 0 22px;

            border-bottom: 1px solid rgba(255, 255, 255, 0.10);
        }

        .sidebar-logo-text {
            color: #FFFFFF;

            font-size: 21px;
            font-weight: 800;

            letter-spacing: -0.4px;

            white-space: nowrap;
        }


        /* =====================================================
           NAVIGATION
        ====================================================== */

        .sidebar-nav {
            flex: 1;

            min-height: 0;

            overflow-y: auto;
            overflow-x: hidden;

            padding: 12px 9px 10px;
        }


        /* =====================================================
           SCROLLBAR
        ====================================================== */

        .sidebar-nav::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-nav::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.18);
            border-radius: 10px;
        }


        /* =====================================================
           MENU
        ====================================================== */

        .sidebar-item {
            width: 100%;

            min-height: 40px;

            display: flex;
            align-items: center;

            gap: 11px;

            padding: 8px 13px;

            margin-bottom: 2px;

            border: none;
            border-radius: 7px;

            background: transparent;

            color: #D5CDCA;

            text-decoration: none;

            font-size: 13px;
            font-weight: 600;

            line-height: 1.35;

            cursor: pointer;

            transition:
                background 0.2s ease,
                color 0.2s ease;
        }

        .sidebar-item:hover {
            background: rgba(255, 255, 255, 0.07);
            color: #FFFFFF;
        }

        .sidebar-item.active {
            background: rgba(255, 255, 255, 0.08);
            color: #FFFFFF;
        }


        /* =====================================================
           ICON
        ====================================================== */

        .sidebar-icon {
            width: 18px;
            height: 18px;

            min-width: 18px;

            flex-shrink: 0;

            color: #D5CDCA;
        }

        .sidebar-item:hover .sidebar-icon {
            color: #FFFFFF;
        }


        /* =====================================================
           ARROW
        ====================================================== */

        .sidebar-arrow {
            width: 15px;
            height: 15px;

            min-width: 15px;

            flex-shrink: 0;

            color: #D5CDCA;

            transition: transform 0.25s ease;
        }


        /* =====================================================
           SUBMENU
        ====================================================== */

        .sidebar-submenu {
            margin: 0 0 3px 0;

            padding: 1px 0 3px 42px;

            overflow: hidden;
        }

        .sidebar-subitem {
            display: block;

            padding: 6px 9px;

            margin-bottom: 1px;

            border-radius: 6px;

            color: #BDB3AE;

            text-decoration: none;

            font-size: 11.5px;
            font-weight: 500;

            line-height: 1.4;

            transition:
                background 0.2s ease,
                color 0.2s ease;
        }

        .sidebar-subitem:hover {
            background: rgba(255, 255, 255, 0.07);
            color: #FFFFFF;
        }


        /* =====================================================
           FOOTER
        ====================================================== */

        .sidebar-footer {
            position: relative;

            flex-shrink: 0;

            width: 100%;

            padding: 9px 10px 10px;

            background: #38251F;

            border-top: 1px solid rgba(255, 255, 255, 0.10);
        }


        /* =====================================================
           USER WRAPPER
        ====================================================== */

        .sidebar-user-wrapper {
            position: relative;
            width: 100%;
        }


        /* =====================================================
           USER CARD
        ====================================================== */

        .sidebar-user {
            width: 100%;

            display: flex;
            align-items: center;

            gap: 8px;

            padding: 8px 9px;

            border: none;
            border-radius: 12px;

            background: #30221E;

            color: #FFFFFF;

            cursor: pointer;

            text-align: left;

            transition: background 0.2s ease;
        }

        .sidebar-user:hover {
            background: #442D26;
        }


        /* =====================================================
           AVATAR
        ====================================================== */

        .sidebar-user-avatar {
            width: 35px;
            height: 35px;

            min-width: 35px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: #FBB516;

            color: #FFFFFF;

            font-size: 16px;
            font-weight: 800;
        }


        /* =====================================================
           USER INFO
        ====================================================== */

        .sidebar-user-info {
            flex: 1;
            min-width: 0;
        }

        .sidebar-user-name {
            color: #FFFFFF;

            font-size: 13px;
            font-weight: 700;

            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sidebar-user-role {
            margin-top: 1px;

            color: #BDB3AE;

            font-size: 10.5px;
            font-weight: 500;
        }


        /* =====================================================
           USER ARROW
        ====================================================== */

        .sidebar-user-arrow {
            width: 14px;
            height: 14px;

            min-width: 14px;

            color: #BDB3AE;

            transition: transform 0.2s ease;
        }


        /* =====================================================
           LOGOUT MENU
        ====================================================== */

        .logout-menu {
            position: absolute;

            left: 0;
            right: 0;

            bottom: calc(100% + 6px);

            padding: 4px;

            border-radius: 8px;

            background: #FFFFFF;

            box-shadow:
                0 8px 24px rgba(0, 0, 0, 0.22);

            z-index: 10000;
        }


        .logout-button {
            width: 100%;

            display: flex;
            align-items: center;

            gap: 8px;

            padding: 8px 9px;

            border: none;
            border-radius: 6px;

            background: transparent;

            color: #7F1D1D;

            font-size: 12px;
            font-weight: 600;

            cursor: pointer;

            text-align: left;

            transition: background 0.2s ease;
        }

        .logout-button:hover {
            background: #FEF2F2;
        }

        .logout-button svg {
            width: 16px;
            height: 16px;

            flex-shrink: 0;
        }


        /* =====================================================
           MAIN CONTENT
        ====================================================== */

        .main-content {
            width: calc(100% - 220px);

            min-height: 100vh;

            margin-left: 220px;

            /*
                PERBAIKAN:
                Memberikan jarak antara sidebar
                dengan seluruh isi halaman.
            */
            padding: 32px;

            overflow-x: hidden;
        }


        /* =====================================================
           CHART
        ====================================================== */

        canvas {
            max-width: 100%;
        }


        /* =====================================================
           RESPONSIVE
        ====================================================== */

        @media (max-width: 900px) {

            .sidebar {
                width: 205px;
            }

            .main-content {
                width: calc(100% - 205px);
                margin-left: 205px;

                /*
                    Jarak konten pada layar tablet
                */
                padding: 24px;
            }

            .sidebar-header {
                padding: 0 18px;
            }

            .sidebar-logo-text {
                font-size: 20px;
            }

            .sidebar-item {
                font-size: 12px;
                padding-left: 10px;
                padding-right: 10px;
            }

            .sidebar-submenu {
                padding-left: 38px;
            }
        }


        @media (max-width: 650px) {

            .sidebar {
                width: 190px;
            }

            .main-content {
                width: calc(100% - 190px);
                margin-left: 190px;

                /*
                    Jarak konten pada layar kecil
                */
                padding: 16px;
            }

            .sidebar-logo-text {
                font-size: 18px;
            }

            .sidebar-item {
                font-size: 11.5px;
            }

            .sidebar-icon {
                width: 17px;
                height: 17px;
                min-width: 17px;
            }
        }
    </style>

</head>


<body>

    {{-- =========================================================
        ADMIN LAYOUT
    ========================================================== --}}

    <div class="admin-layout">


        {{-- =====================================================
            SIDEBAR
        ====================================================== --}}

        <aside class="sidebar">


            {{-- HEADER --}}

            <div class="sidebar-header">

                <span class="sidebar-logo-text">
                    CV SATTVA
                </span>

            </div>


            {{-- =================================================
                NAVIGATION
            ================================================== --}}

            <nav class="sidebar-nav">


                {{-- BERANDA --}}

                <a href="{{ route('admin.beranda') }}"
                    class="sidebar-item">

                    <svg
                        class="sidebar-icon"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6" />

                    </svg>

                    <span>
                        Beranda
                    </span>

                </a>



                {{-- PROFIL PERUSAHAAN --}}

                <div x-data="{ open: false }">

                    <button
                        type="button"
                        @click="open = !open"
                        class="sidebar-item">

                        <svg
                            class="sidebar-icon"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />

                        </svg>

                        <span class="flex-1 text-left">
                            PROFIL TENTANG
                        </span>

                        <svg
                            class="sidebar-arrow"
                            :class="{ 'rotate-180': open }"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div
                        x-show="open"
                        x-transition
                        class="sidebar-submenu">

                        <a
                            href="{{ route('admin.tentang.perusahaan.index') }}"
                            class="sidebar-subitem">
                            Perusahaan
                        </a>

                        <a
                            href="{{ route('admin.tentang.karyawan.index') }}"
                            class="sidebar-subitem">
                            Tim Kami
                        </a>

                        <a
                            href="{{ route('admin.tentang.penghargaan.index') }}"
                            class="sidebar-subitem">
                            Penghargaan
                        </a>
                    </div>
                </div>

                {{-- PROYEK --}}

                <div x-data="{ open: false }">
                    <button
                        type="button"
                        @click="open = !open"
                        class="sidebar-item">

                        <svg
                            class="sidebar-icon"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 00-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />

                        </svg>

                        <span class="flex-1 text-left">
                            PROYEK
                        </span>

                        <svg
                            class="sidebar-arrow"
                            :class="{ 'rotate-180': open }"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M19 9l-7 7-7-7" />

                        </svg>
                    </button>

                    <div
                        x-show="open"
                        x-transition
                        class="sidebar-submenu">

                        <a
                            href="{{ route('proyek.index') }}"
                            class="sidebar-subitem">
                            Manajemen Proyek
                        </a>

                        <a
                            href="{{ route('komen.index') }}"
                            class="sidebar-subitem">
                            Ulasan Proyek
                        </a>

                        <a
                            href="{{ route('admin.faqproyek.index') }}"
                            class="sidebar-subitem">
                            FAQ Proyek
                        </a>
                    </div>
                </div>


                {{-- KONTEN BERANDA USER--}}

                <div x-data="{ open: false }">

                    <button
                        type="button"
                        @click="open = !open"
                        class="sidebar-item">

                        <svg
                            class="sidebar-icon"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293 0.707V19a2 2 0 01-2 2z" />

                        </svg>

                        <span class="flex-1 text-left">
                            KONTEN BERANDA
                        </span>

                        <svg
                            class="sidebar-arrow"
                            :class="{ 'rotate-180': open }"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div
                        x-show="open"
                        x-transition
                        class="sidebar-submenu">

                        <a
                            href="{{ route('admin.berandas.index') }}"
                            class="sidebar-subitem">
                            Beranda User
                        </a>
                        <a
                            href="{{ route('admin.berandas.proseskerja.index') }}"
                            class="sidebar-subitem">
                            Proses Kerja
                        </a>

                        <a
                            href="{{ route('admin.berandas.faq.index') }}"
                            class="sidebar-subitem">
                            FAQ Beranda
                        </a>
                    </div>
                </div>


                {{-- KONTAK --}}

                <a
                    href="{{ route('kontak.index') }}"
                    class="sidebar-item">
                    <svg
                        class="sidebar-icon"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    <span>
                        KONTAK
                    </span>
                </a>

                {{-- PEMESANAN JASA --}}

                <a
                    href="{{ route('admin.order.index') }}"
                    class="sidebar-item">

                    <svg
                        class="sidebar-icon"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24">

                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />

                    </svg>

                    <span>
                        PEMESANAN JASA
                    </span>
                </a>
            </nav>

            {{-- =====================================================
                USER FOOTER
            ====================================================== --}}

            <div class="sidebar-footer">

                <div
                    class="sidebar-user-wrapper"
                    x-data="{ userOpen: false }">


                    {{-- USER BUTTON --}}

                    <button
                        type="button"
                        class="sidebar-user"
                        @click="userOpen = !userOpen">


                        <div class="sidebar-user-avatar">

                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}

                        </div>

                        <div class="sidebar-user-info">
                            <div class="sidebar-user-name">

                                {{ Auth::user()->name }}

                            </div>

                            <div class="sidebar-user-role">
                                Administrator
                            </div>
                        </div>

                        <svg
                            class="sidebar-user-arrow"
                            :class="{ 'rotate-180': userOpen }"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24">

                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M5 15l7-7 7 7" />

                        </svg>
                    </button>


                    {{-- =================================================
                        LOGOUT
                    ================================================== --}}
                    <div
                        x-show="userOpen"
                        x-transition
                        @click.outside="userOpen = false"
                        class="logout-menu">

                        <form
                            method="POST"
                            action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="logout-button">
                                <svg
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24">

                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>

                                <span>
                                    Logout
                                </span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>



        {{-- =====================================================
            MAIN CONTENT
        ====================================================== --}}

        <main class="main-content">

            @yield('content')

        </main>


    </div>


    {{-- =========================================================
        JAVASCRIPT
    ========================================================== --}}

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    @stack('scripts')

</body>

</html>
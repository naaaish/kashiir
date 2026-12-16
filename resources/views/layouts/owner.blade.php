<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <meta name="theme-color" content="#4A2E1B">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="apple-mobile-web-app-title" content="POS Ramesan">
    <link rel="apple-touch-icon" href="{{ asset('images/pwa/icon-192.png') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Rumah Makan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --coklat: #7a4a35;
            --coklat-tua: #5e3626;
            --coklat-muda: #f5e9e2;
            --krem: #fbf8f6;
            --latar: #e9e9f4;
            --putih: #ffffff;
            --teks: #2a2220;
            --teks-lembut: #8a7f7a;
            --garis: #efe7e2;
            --merah: #d9534f;
            --merah-muda: #fdeceb;
        }

        * {
            box-sizing: border-box;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
        }

        body {
            margin: 0;
            background: var(--latar);
            color: var(--teks);
            padding: 16px;
        }

        .ic {
            width: 1em;
            height: 1em;
            flex-shrink: 0;
            fill: currentColor;
        }

        .owner-layout {
            display: grid;
            grid-template-columns: 240px minmax(0, 1fr);
            gap: 16px;
            min-height: calc(100vh - 32px);
            max-width: 1500px;
            margin: 0 auto;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            background: var(--putih);
            border-radius: 20px;
            padding: 20px 14px;
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 16px;
            height: calc(100vh - 32px);
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 6px;
            margin-bottom: 26px;
        }

        .brand-logo {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: var(--coklat);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 20px;
            flex-shrink: 0;
        }

        .sidebar-brand h2 {
            margin: 0;
            font-size: 15px;
            font-weight: 600;
            line-height: 1.25;
        }

        .sidebar-brand span {
            font-size: 11px;
            color: var(--teks-lembut);
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 14px;
            border-radius: 14px;
            color: var(--teks-lembut);
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .sidebar-link .ic {
            font-size: 20px;
        }

        .sidebar-link:hover {
            background: var(--coklat-muda);
        }

        .sidebar-link.active {
            background: var(--coklat);
            color: #fff;
        }

        .sidebar-link:focus-visible,
        .btn-logout:focus-visible {
            outline: 2px solid var(--coklat);
            outline-offset: 2px;
        }

        .sidebar-profil {
            margin-top: auto;
            background: var(--krem);
            border: 1px solid var(--garis);
            border-radius: 16px;
            padding: 16px 14px 14px;
            text-align: center;
        }

        .avatar {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--coklat-muda);
            color: var(--coklat);
            font-weight: 700;
            font-size: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
        }

        .sidebar-profil .nama {
            font-size: 15px;
            font-weight: 600;
        }

        .sidebar-profil .peran {
            font-size: 11px;
            color: var(--teks-lembut);
            margin-bottom: 12px;
        }

        .btn-logout {
            width: 100%;
            border: none;
            background: transparent;
            color: var(--teks-lembut);
            border-radius: 10px;
            padding: 9px 0;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .btn-logout:hover {
            background: var(--merah-muda);
            color: var(--merah);
        }

        /* ===== KONTEN ===== */
        .owner-content {
            background: var(--putih);
            border-radius: 20px;
            padding: 24px 28px 30px;
            min-width: 0;
        }

        .owner-content h1 {
            margin: 0 0 20px;
            font-size: 22px;
            font-weight: 600;
        }

        .notif {
            display: flex;
            gap: 12px;
            align-items: flex-start;
            padding: 12px 16px;
            border-radius: 12px;
            margin-bottom: 14px;
            font-size: 13px;
            background: var(--coklat-muda);
            color: var(--coklat-tua);
        }

        .notif .ic {
            font-size: 18px;
            margin-top: 1px;
        }

        .notif ul {
            margin: 6px 0 0;
            padding-left: 18px;
        }

        .notif.error {
            background: var(--merah-muda);
            color: #a33a36;
        }

        .section-title {
            font-size: 13px;
            font-weight: 700;
            color: var(--coklat);
            margin-bottom: 12px;
            letter-spacing: 0.3px;
        }

        .panel-box {
            background: var(--krem);
            border: 1px solid var(--garis);
            border-radius: 16px;
        }

        .panel-box {
            padding: 18px 20px;
        }

        /* ===== JUDUL HALAMAN & TABEL (dipakai beberapa halaman) ===== */
        .judul-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px 16px;
            margin-bottom: 20px;
        }

        .judul-row h1 {
            margin: 0;
        }

        .tabel {
            padding: 6px 20px 14px;
        }

        .tabel-scroll {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th {
            text-align: left;
            font-size: 11px;
            font-weight: 500;
            color: var(--teks-lembut);
            padding: 12px 10px 8px;
            white-space: nowrap;
        }

        td {
            padding: 10px;
            border-top: 1px dashed #ddd2cb;
            vertical-align: middle;
        }

        td.kosong {
            text-align: center;
            color: var(--teks-lembut);
            padding: 36px 0;
        }

        /* ===== RESPONSIF ===== */
        @media (max-width: 800px) {
            body {
                padding: 8px;
            }

            .owner-layout {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .sidebar {
                position: static;
                height: auto;
                flex-direction: row;
                align-items: center;
                flex-wrap: wrap;
                gap: 12px;
                padding: 12px;
            }

            .sidebar-brand {
                margin-bottom: 0;
            }

            .sidebar-nav {
                flex-direction: row;
                flex: 1;
            }

            .sidebar-profil {
                margin-top: 0;
                display: flex;
                align-items: center;
                padding: 4px 8px;
                border: none;
                background: transparent;
            }

            .sidebar-profil .avatar,
            .sidebar-profil .peran,
            .sidebar-profil .nama {
                display: none;
            }

            .btn-logout {
                width: auto;
                padding: 8px 12px;
            }

            .owner-content {
                padding: 20px 16px 26px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body>

    {{-- Sprite ikon (Phosphor Icons, MIT). Tanpa npm/CDN. --}}
    <svg xmlns="http://www.w3.org/2000/svg" style="display:none" aria-hidden="true">
        <symbol id="bowl-food" viewBox="0 0 256 256"><path d="M224,104h-8.37a88,88,0,0,0-175.26,0H32a8,8,0,0,0-8,8,104.35,104.35,0,0,0,56,92.28V208a16,16,0,0,0,16,16h64a16,16,0,0,0,16-16v-3.72A104.35,104.35,0,0,0,232,112,8,8,0,0,0,224,104Zm-24.46,0H148.12a71.84,71.84,0,0,1,41.27-29.57A71.45,71.45,0,0,1,199.54,104ZM173.48,56.23q2.75,2.25,5.27,4.75a87.92,87.92,0,0,0-49.15,43H100.1A72.26,72.26,0,0,1,168,56C169.83,56,171.66,56.09,173.48,56.23ZM128,40a71.87,71.87,0,0,1,19,2.57A88.36,88.36,0,0,0,83.33,104H56.46A72.08,72.08,0,0,1,128,40Zm36.66,152A8,8,0,0,0,160,199.3V208H96v-8.7A8,8,0,0,0,91.34,192a88.29,88.29,0,0,1-51-72H215.63A88.29,88.29,0,0,1,164.66,192Z"/></symbol>
        <symbol id="chart-line-up" viewBox="0 0 256 256"><path d="M232,208a8,8,0,0,1-8,8H32a8,8,0,0,1-8-8V48a8,8,0,0,1,16,0V156.69l50.34-50.35a8,8,0,0,1,11.32,0L128,132.69,180.69,80H160a8,8,0,0,1,0-16h40a8,8,0,0,1,8,8v40a8,8,0,0,1-16,0V91.31l-58.34,58.35a8,8,0,0,1-11.32,0L96,123.31l-56,56V200H224A8,8,0,0,1,232,208Z"/></symbol>
        <symbol id="coffee" viewBox="0 0 256 256"><path d="M80,56V24a8,8,0,0,1,16,0V56a8,8,0,0,1-16,0Zm40,8a8,8,0,0,0,8-8V24a8,8,0,0,0-16,0V56A8,8,0,0,0,120,64Zm32,0a8,8,0,0,0,8-8V24a8,8,0,0,0-16,0V56A8,8,0,0,0,152,64Zm96,56v8a40,40,0,0,1-37.51,39.91,96.59,96.59,0,0,1-27,40.09H208a8,8,0,0,1,0,16H32a8,8,0,0,1,0-16H56.54A96.3,96.3,0,0,1,24,136V88a8,8,0,0,1,8-8H208A40,40,0,0,1,248,120ZM200,96H40v40a80.27,80.27,0,0,0,45.12,72h69.76A80.27,80.27,0,0,0,200,136Zm32,24a24,24,0,0,0-16-22.62V136a95.78,95.78,0,0,1-1.2,15A24,24,0,0,0,232,128Z"/></symbol>
        <symbol id="coins" viewBox="0 0 256 256"><path d="M184,89.57V84c0-25.08-37.83-44-88-44S8,58.92,8,84v40c0,20.89,26.25,37.49,64,42.46V172c0,25.08,37.83,44,88,44s88-18.92,88-44V132C248,111.3,222.58,94.68,184,89.57ZM232,132c0,13.22-30.79,28-72,28-3.73,0-7.43-.13-11.08-.37C170.49,151.77,184,139,184,124V105.74C213.87,110.19,232,122.27,232,132ZM72,150.25V126.46A183.74,183.74,0,0,0,96,128a183.74,183.74,0,0,0,24-1.54v23.79A163,163,0,0,1,96,152,163,163,0,0,1,72,150.25Zm96-40.32V124c0,8.39-12.41,17.4-32,22.87V123.5C148.91,120.37,159.84,115.71,168,109.93ZM96,56c41.21,0,72,14.78,72,28s-30.79,28-72,28S24,97.22,24,84,54.79,56,96,56ZM24,124V109.93c8.16,5.78,19.09,10.44,32,13.57v23.37C36.41,141.4,24,132.39,24,124Zm64,48v-4.17c2.63.1,5.29.17,8,.17,3.88,0,7.67-.13,11.39-.35A121.92,121.92,0,0,0,120,171.41v23.46C100.41,189.4,88,180.39,88,172Zm48,26.25V174.4a179.48,179.48,0,0,0,24,1.6,183.74,183.74,0,0,0,24-1.54v23.79a165.45,165.45,0,0,1-48,0Zm64-3.38V171.5c12.91-3.13,23.84-7.79,32-13.57V172C232,180.39,219.59,189.4,200,194.87Z"/></symbol>
        <symbol id="cooking-pot" viewBox="0 0 256 256"><path d="M88,48V16a8,8,0,0,1,16,0V48a8,8,0,0,1-16,0Zm40,8a8,8,0,0,0,8-8V16a8,8,0,0,0-16,0V48A8,8,0,0,0,128,56Zm32,0a8,8,0,0,0,8-8V16a8,8,0,0,0-16,0V48A8,8,0,0,0,160,56Zm92.8,46.4L224,124v60a32,32,0,0,1-32,32H64a32,32,0,0,1-32-32V124L3.2,102.4a8,8,0,0,1,9.6-12.8L32,104V80a8,8,0,0,1,8-8H216a8,8,0,0,1,8,8v24l19.2-14.4a8,8,0,0,1,9.6,12.8ZM208,88H48v96a16,16,0,0,0,16,16H192a16,16,0,0,0,16-16Z"/></symbol>
        <symbol id="download-simple" viewBox="0 0 256 256"><path d="M224,144v64a8,8,0,0,1-8,8H40a8,8,0,0,1-8-8V144a8,8,0,0,1,16,0v56H208V144a8,8,0,0,1,16,0Zm-101.66,5.66a8,8,0,0,0,11.32,0l40-40a8,8,0,0,0-11.32-11.32L136,124.69V32a8,8,0,0,0-16,0v92.69L93.66,98.34a8,8,0,0,0-11.32,11.32Z"/></symbol>
        <symbol id="fork-knife" viewBox="0 0 256 256"><path d="M72,88V40a8,8,0,0,1,16,0V88a8,8,0,0,1-16,0ZM216,40V224a8,8,0,0,1-16,0V176H152a8,8,0,0,1-8-8,268.75,268.75,0,0,1,7.22-56.88c9.78-40.49,28.32-67.63,53.63-78.47A8,8,0,0,1,216,40ZM200,53.9c-32.17,24.57-38.47,84.42-39.7,106.1H200ZM119.89,38.69a8,8,0,1,0-15.78,2.63L112,88.63a32,32,0,0,1-64,0l7.88-47.31a8,8,0,1,0-15.78-2.63l-8,48A8.17,8.17,0,0,0,32,88a48.07,48.07,0,0,0,40,47.32V224a8,8,0,0,0,16,0V135.32A48.07,48.07,0,0,0,128,88a8.17,8.17,0,0,0-.11-1.31Z"/></symbol>
        <symbol id="image" viewBox="0 0 256 256"><path d="M216,40H40A16,16,0,0,0,24,56V200a16,16,0,0,0,16,16H216a16,16,0,0,0,16-16V56A16,16,0,0,0,216,40Zm0,16V158.75l-26.07-26.06a16,16,0,0,0-22.63,0l-20,20-44-44a16,16,0,0,0-22.62,0L40,149.37V56ZM40,172l52-52,80,80H40Zm176,28H194.63l-36-36,20-20L216,181.38V200ZM144,100a12,12,0,1,1,12,12A12,12,0,0,1,144,100Z"/></symbol>
        <symbol id="info" viewBox="0 0 256 256"><path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm16-40a8,8,0,0,1-8,8,16,16,0,0,1-16-16V128a8,8,0,0,1,0-16,16,16,0,0,1,16,16v40A8,8,0,0,1,144,176ZM112,84a12,12,0,1,1,12,12A12,12,0,0,1,112,84Z"/></symbol>
        <symbol id="magnifying-glass" viewBox="0 0 256 256"><path d="M229.66,218.34l-50.07-50.06a88.11,88.11,0,1,0-11.31,11.31l50.06,50.07a8,8,0,0,0,11.32-11.32ZM40,112a72,72,0,1,1,72,72A72.08,72.08,0,0,1,40,112Z"/></symbol>
        <symbol id="pencil-simple" viewBox="0 0 256 256"><path d="M227.31,73.37,182.63,28.68a16,16,0,0,0-22.63,0L36.69,152A15.86,15.86,0,0,0,32,163.31V208a16,16,0,0,0,16,16H92.69A15.86,15.86,0,0,0,104,219.31L227.31,96a16,16,0,0,0,0-22.63ZM92.69,208H48V163.31l88-88L180.69,120ZM192,108.68,147.31,64l24-24L216,84.68Z"/></symbol>
        <symbol id="plus" viewBox="0 0 256 256"><path d="M224,128a8,8,0,0,1-8,8H136v80a8,8,0,0,1-16,0V136H40a8,8,0,0,1,0-16h80V40a8,8,0,0,1,16,0v80h80A8,8,0,0,1,224,128Z"/></symbol>
        <symbol id="receipt" viewBox="0 0 256 256"><path d="M72,104a8,8,0,0,1,8-8h96a8,8,0,0,1,0,16H80A8,8,0,0,1,72,104Zm8,40h96a8,8,0,0,0,0-16H80a8,8,0,0,0,0,16ZM232,56V208a8,8,0,0,1-11.58,7.15L192,200.94l-28.42,14.21a8,8,0,0,1-7.16,0L128,200.94,99.58,215.15a8,8,0,0,1-7.16,0L64,200.94,35.58,215.15A8,8,0,0,1,24,208V56A16,16,0,0,1,40,40H216A16,16,0,0,1,232,56Zm-16,0H40V195.06l20.42-10.22a8,8,0,0,1,7.16,0L96,199.06l28.42-14.22a8,8,0,0,1,7.16,0L160,199.06l28.42-14.22a8,8,0,0,1,7.16,0L216,195.06Z"/></symbol>
        <symbol id="shopping-bag" viewBox="0 0 256 256"><path d="M216,40H40A16,16,0,0,0,24,56V200a16,16,0,0,0,16,16H216a16,16,0,0,0,16-16V56A16,16,0,0,0,216,40Zm0,160H40V56H216V200ZM176,88a48,48,0,0,1-96,0,8,8,0,0,1,16,0,32,32,0,0,0,64,0,8,8,0,0,1,16,0Z"/></symbol>
        <symbol id="sign-out" viewBox="0 0 256 256"><path d="M120,216a8,8,0,0,1-8,8H48a8,8,0,0,1-8-8V40a8,8,0,0,1,8-8h64a8,8,0,0,1,0,16H56V208h56A8,8,0,0,1,120,216Zm109.66-93.66-40-40a8,8,0,0,0-11.32,11.32L204.69,120H112a8,8,0,0,0,0,16h92.69l-26.35,26.34a8,8,0,0,0,11.32,11.32l40-40A8,8,0,0,0,229.66,122.34Z"/></symbol>
        <symbol id="squares-four" viewBox="0 0 256 256"><path d="M104,40H56A16,16,0,0,0,40,56v48a16,16,0,0,0,16,16h48a16,16,0,0,0,16-16V56A16,16,0,0,0,104,40Zm0,64H56V56h48v48Zm96-64H152a16,16,0,0,0-16,16v48a16,16,0,0,0,16,16h48a16,16,0,0,0,16-16V56A16,16,0,0,0,200,40Zm0,64H152V56h48v48Zm-96,32H56a16,16,0,0,0-16,16v48a16,16,0,0,0,16,16h48a16,16,0,0,0,16-16V152A16,16,0,0,0,104,136Zm0,64H56V152h48v48Zm96-64H152a16,16,0,0,0-16,16v48a16,16,0,0,0,16,16h48a16,16,0,0,0,16-16V152A16,16,0,0,0,200,136Zm0,64H152V152h48v48Z"/></symbol>
        <symbol id="trash" viewBox="0 0 256 256"><path d="M216,48H176V40a24,24,0,0,0-24-24H104A24,24,0,0,0,80,40v8H40a8,8,0,0,0,0,16h8V208a16,16,0,0,0,16,16H192a16,16,0,0,0,16-16V64h8a8,8,0,0,0,0-16ZM96,40a8,8,0,0,1,8-8h48a8,8,0,0,1,8,8v8H96Zm96,168H64V64H192ZM112,104v64a8,8,0,0,1-16,0V104a8,8,0,0,1,16,0Zm48,0v64a8,8,0,0,1-16,0V104a8,8,0,0,1,16,0Z"/></symbol>
        <symbol id="warning-circle" viewBox="0 0 256 256"><path d="M128,24A104,104,0,1,0,232,128,104.11,104.11,0,0,0,128,24Zm0,192a88,88,0,1,1,88-88A88.1,88.1,0,0,1,128,216Zm-8-80V80a8,8,0,0,1,16,0v56a8,8,0,0,1-16,0Zm20,36a12,12,0,1,1-12-12A12,12,0,0,1,140,172Z"/></symbol>
        <symbol id="x" viewBox="0 0 256 256"><path d="M205.66,194.34a8,8,0,0,1-11.32,11.32L128,139.31,61.66,205.66a8,8,0,0,1-11.32-11.32L116.69,128,50.34,61.66A8,8,0,0,1,61.66,50.34L128,116.69l66.34-66.35a8,8,0,0,1,11.32,11.32L139.31,128Z"/></symbol>
    </svg>

    <div id="offline-notice" style="
        display: none;
        background: #D36237;
        color: white;
        padding: 12px;
        text-align: center;
        border-radius: 10px;
        margin-bottom: 12px;
    ">
        Koneksi internet terputus.
        Transaksi tidak dapat dilakukan.
    </div>

    <div class="owner-layout">

        {{-- SIDEBAR --}}
        <aside class="sidebar">

            <div class="sidebar-brand">
                <div class="brand-logo">R</div>
                <div>
                    <h2>Rumah Makan</h2>
                    <span>Dashboard Owner</span>
                </div>
            </div>

            <nav class="sidebar-nav">
                <a href="{{ route('owner.dashboard') }}"
                   class="sidebar-link {{ request()->routeIs('owner.dashboard') ? 'active' : '' }}">
                    <svg class="ic"><use href="#squares-four"/></svg>
                    Dashboard
                </a>

                <a href="{{ route('owner.prediksi.index') }}"
                   class="sidebar-link {{ request()->routeIs('owner.prediksi.*') ? 'active' : '' }}">
                    <svg class="ic"><use href="#chart-line-up"/></svg>
                    Prediksi Menu
                </a>

                <a href="{{ route('owner.menu.index') }}"
                   class="sidebar-link {{ request()->routeIs('owner.menu.*') ? 'active' : '' }}">
                    <svg class="ic"><use href="#fork-knife"/></svg>
                    Kelola Menu
                </a>
            </nav>

            <div class="sidebar-profil">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'Owner', 0, 1)) }}</div>
                <div class="nama">{{ auth()->user()->name ?? 'Owner' }}</div>
                <div class="peran">Owner</div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout">
                        <svg class="ic"><use href="#sign-out"/></svg>
                        Logout
                    </button>
                </form>
            </div>

        </aside>

        {{-- KONTEN --}}
        <main class="owner-content">

            @yield('header')

        {{-- NOTIFIKASI --}}
        {{-- Halaman prediksi menampilkan pesan info/sukses di view-nya sendiri --}}
        @unless (request()->routeIs('owner.prediksi.*'))
            @if (session('success') || session('info'))
                <div class="notif">
                    <svg class="ic"><use href="#info"/></svg>
                    <div>{{ session('success') ?? session('info') }}</div>
                </div>
            @endif
        @endunless

            @if ($errors->any())
                <div class="notif error">
                    <svg class="ic"><use href="#warning-circle"/></svg>
                    <div>
                        <strong>@yield('judul-error', 'Terjadi kesalahan:')</strong>
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="notif error" role="alert">
                    <svg class="ic"><use href="#warning-circle"/></svg>
                    <div>{{ session('error') }}</div>
                </div>
            @endif

            @yield('content')

        </main>

    </div>

@stack('scripts')

<script>
    // Registrasi Service Worker
    if ('serviceWorker' in navigator) {
        window.addEventListener('load', function () {
            navigator.serviceWorker.register('/sw.js')
                .then(function (registration) {
                    console.log('Service Worker aktif:', registration.scope);
                })
                .catch(function (error) {
                    console.error('Service Worker gagal:', error);
                });
        });
    }

    // Pemberitahuan koneksi internet
    const offlineNotice = document.getElementById('offline-notice');

    function updateConnectionStatus() {
        if (!navigator.onLine) {
            offlineNotice.style.display = 'block';
        } else {
            offlineNotice.style.display = 'none';
        }
    }

    window.addEventListener('online', updateConnectionStatus);
    window.addEventListener('offline', updateConnectionStatus);

    updateConnectionStatus();
</script>

</body>
</html>
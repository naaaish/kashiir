<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <meta name="theme-color" content="#4A2E1B">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="POS Ramesan">
    <link rel="apple-touch-icon"
      href="{{ asset('images/pwa/icon-192.png') }}">
    <title>Home Kasir - Warung Makan Ramesan</title>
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
            --hijau: #3f8f63;
        }

        * {
            box-sizing: border-box;
            font-family: 'Poppins', 'Segoe UI', sans-serif;
        }

        html, body {
            height: 100%;
        }

        body {
            margin: 0;
            background: var(--latar);
            color: var(--teks);
            padding: 16px;
        }

        .app {
            display: grid;
            grid-template-columns: 110px minmax(0, 1fr) 350px;
            gap: 16px;
            height: calc(100vh - 32px);
            max-width: 1500px;
            margin: 0 auto;
        }

        /* ===== SIDEBAR KATEGORI ===== */
        .sidebar {
            background: var(--putih);
            border-radius: 20px;
            padding: 18px 10px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            overflow-y: auto;
        }

        .brand {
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
            margin-bottom: 14px;
            flex-shrink: 0;
        }

        .side-label {
            font-size: 11px;
            color: var(--teks-lembut);
            margin: 4px 0 6px;
        }

        .kat-item {
            width: 100%;
            border: none;
            background: transparent;
            border-radius: 14px;
            padding: 12px 4px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            color: var(--teks-lembut);
            font-size: 11px;
            font-weight: 500;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .kat-item .ikon {
            font-size: 22px;
            line-height: 1;
        }

        .kat-item:hover {
            background: var(--coklat-muda);
        }

        .kat-item:focus-visible,
        .btn-logout:focus-visible,
        .btn-tambah:focus-visible,
        .btn-konfirmasi:focus-visible,
        .btn-bayar:focus-visible {
            outline: 2px solid var(--coklat);
            outline-offset: 2px;
        }

        .kat-item.active {
            background: var(--coklat);
            color: #fff;
        }

        .sidebar-spacer {
            flex: 1;
        }

        .btn-logout {
            width: 100%;
            border: none;
            background: transparent;
            border-radius: 14px;
            padding: 12px 4px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            color: var(--teks-lembut);
            font-size: 11px;
            font-weight: 500;
        }

        .btn-logout:hover {
            background: #fdeceb;
            color: var(--merah);
        }

        .btn-logout .ikon {
            font-size: 20px;
            line-height: 1;
        }

        /* ===== TENGAH: KATALOG ===== */
        .catalog {
            background: var(--putih);
            border-radius: 20px;
            padding: 22px 24px;
            display: flex;
            flex-direction: column;
            min-width: 0;
            overflow: hidden;
        }

        .catalog-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 18px;
        }

        .catalog-head h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 600;
        }

        .catalog-head .sub {
            margin: 2px 0 0;
            font-size: 12px;
            color: var(--teks-lembut);
        }

        .search-bar {
            display: flex;
            align-items: center;
            background: var(--krem);
            border: 1px solid var(--garis);
            border-radius: 12px;
            padding: 10px 14px;
            width: 300px;
            max-width: 100%;
        }

        .ic {
            width: 1em;
            height: 1em;
            flex-shrink: 0;
            fill: currentColor;
        }

        .search-bar .ic {
            font-size: 18px;
            color: var(--teks-lembut);
        }

        .search-bar input {
            border: none;
            background: transparent;
            outline: none;
            width: 100%;
            font-size: 13px;
            margin-left: 8px;
            color: var(--teks);
        }

        .hasil-info {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: var(--teks-lembut);
            margin-bottom: 12px;
        }

        .hasil-info strong {
            font-size: 16px;
            color: var(--teks);
            font-weight: 600;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 14px;
            overflow-y: auto;
            padding: 2px 4px 4px 0;
            align-content: start;
            flex: 1;
        }

        .menu-card {
            border: 1px solid var(--garis);
            border-radius: 16px;
            background: var(--putih);
            padding: 14px;
            display: flex;
            gap: 14px;
            transition: box-shadow 0.15s ease, border-color 0.15s ease;
        }

        .menu-card:hover {
            border-color: #e2d3ca;
            box-shadow: 0 8px 22px rgba(122, 74, 53, 0.1);
        }

        .menu-card .thumb img,
        .item-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .menu-card .thumb {
            overflow: hidden;
            color: var(--coklat);
            width: 84px;
            height: 84px;
            border-radius: 12px;
            background: var(--coklat-muda);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            flex-shrink: 0;
        }

        .menu-card .info {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .menu-card .kategori-label {
            font-size: 11px;
            color: var(--teks-lembut);
            text-transform: capitalize;
        }

        .menu-card .nama {
            font-size: 14px;
            font-weight: 600;
            margin: 2px 0 4px;
            line-height: 1.3;
        }

        .menu-card .harga {
            font-size: 14px;
            font-weight: 600;
            color: var(--coklat);
            margin-bottom: 10px;
        }

        .btn-tambah {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            margin-top: auto;
            border: none;
            background: var(--coklat);
            color: #fff;
            padding: 8px 0;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-tambah:hover {
            background: var(--coklat-tua);
        }

        .btn-tambah:active {
            transform: scale(0.98);
        }

        .kosong {
            grid-column: 1 / -1;
            text-align: center;
            color: var(--teks-lembut);
            font-size: 13px;
            padding: 40px 0;
        }

        /* ===== KANAN: KASIR + BILLS ===== */
        .right {
            display: flex;
            flex-direction: column;
            gap: 16px;
            min-height: 0;
        }

        .kasir-card {
            background: var(--putih);
            border-radius: 20px;
            padding: 14px 18px;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .avatar {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--coklat-muda);
            color: var(--coklat);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 18px;
        }

        .kasir-card .peran {
            font-size: 11px;
            color: var(--teks-lembut);
        }

        .kasir-card .nama-kasir {
            font-size: 15px;
            font-weight: 600;
        }

        .struk-panel {
            background: var(--putih);
            border-radius: 20px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            flex: 1;
            min-height: 0;
        }

        .struk-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 4px;
        }

        .struk-header h2 {
            margin: 0;
            font-size: 18px;
            font-weight: 600;
        }

        #tanggal-waktu {
            font-size: 11px;
            color: var(--teks-lembut);
            margin: 4px 0 0;
            text-align: right;
        }

        .alamat {
            font-size: 11px;
            color: var(--teks-lembut);
            margin: 0 0 14px;
            line-height: 1.5;
            padding-bottom: 12px;
            border-bottom: 1px dashed #ddd2cb;
        }

        #daftar-pesanan {
            flex: 1;
            min-height: 100px;
            overflow-y: auto;
        }

        .item-pesanan {
            display: flex;
            gap: 12px;
            align-items: center;
            padding: 10px 0;
        }

        .item-thumb {
            overflow: hidden;
            color: var(--coklat);
            width: 46px;
            height: 46px;
            border-radius: 10px;
            background: var(--coklat-muda);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .item-tengah {
            flex: 1;
            min-width: 0;
        }

        .item-pesanan .nama-item {
            font-size: 13px;
            font-weight: 500;
        }

        .qty-control {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 6px;
        }

        .qty-control button {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            width: 22px;
            height: 22px;
            border: 1px solid var(--garis);
            background: var(--krem);
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            line-height: 1;
            color: var(--coklat);
        }

        .qty-control button:hover {
            background: var(--coklat-muda);
        }

        .qty-control span {
            font-size: 13px;
            min-width: 14px;
            text-align: center;
            font-weight: 600;
        }

        .item-pesanan .kanan {
            text-align: right;
        }

        .item-harga {
            font-size: 13px;
            font-weight: 600;
            margin-top: 4px;
        }

        .hapus-link {
            display: inline-flex;
            align-items: center;
            gap: 3px;
            color: var(--merah);
            font-size: 11px;
            font-weight: 500;
            cursor: pointer;
            background: none;
            border: none;
            padding: 0;
        }

        .hapus-link:hover {
            text-decoration: underline;
        }

        .empty-cart {
            text-align: center;
            color: var(--teks-lembut);
            font-size: 12px;
            padding: 36px 0;
        }

        .ringkasan {
            border-top: 1px dashed #ddd2cb;
            margin-top: 10px;
            padding-top: 12px;
            font-size: 13px;
        }

        .ringkasan-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 6px;
            color: var(--teks-lembut);
        }

        .ringkasan-row span:last-child {
            color: var(--teks);
        }

        .ringkasan-row.total {
            font-weight: 700;
            font-size: 16px;
            color: var(--teks);
            margin-top: 8px;
        }

        .bayar-title {
            font-size: 13px;
            font-weight: 600;
            margin: 14px 0 8px;
        }

        .bayar-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 10px;
        }

        .bayar-row .input-wrap {
            flex: 1;
            display: flex;
            align-items: center;
            border: 1px solid var(--garis);
            background: var(--krem);
            border-radius: 10px;
            padding: 0 10px;
        }

        .bayar-row .prefix {
            font-size: 13px;
            color: var(--teks-lembut);
        }

        .bayar-row input {
            flex: 1;
            padding: 10px 6px;
            border: none;
            background: transparent;
            font-size: 13px;
            outline: none;
            min-width: 0;
        }

        .bayar-row .input-wrap:focus-within {
            border-color: var(--coklat);
        }

        .btn-konfirmasi {
            border: none;
            background: var(--coklat-muda);
            color: var(--coklat);
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
        }

        .btn-konfirmasi:hover {
            background: #ecd9cd;
        }

        .btn-bayar {
            margin-top: 12px;
            width: 100%;
            padding: 13px 0;
            border: none;
            border-radius: 12px;
            background: var(--coklat);
            color: #fff;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
        }

        .btn-bayar:disabled {
            background: #c9bdb7;
            cursor: not-allowed;
        }

        .btn-bayar:not(:disabled):hover {
            background: var(--coklat-tua);
        }

        .metode-row { 
            display: flex; gap: 8px; margin-bottom: 10px; 
        }

        .btn-metode {
            flex: 1; padding: 10px 0; border: 1px solid var(--garis);
            background: var(--krem); color: var(--coklat);
            border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer;
        }
        
        .btn-metode:hover { background: var(--coklat-muda); }
        .btn-metode.active { background: var(--coklat); color: #fff; border-color: var(--coklat); }
        .btn-metode:focus-visible { outline: 2px solid var(--coklat); outline-offset: 2px; }
        .bayar-row.qris .input-wrap { display: none; }
        .bayar-row.qris .btn-konfirmasi { flex: 1; }

        /* ===== RESPONSIF ===== */
        @media (max-width: 1100px) {
            .app {
                grid-template-columns: 96px minmax(0, 1fr);
                height: auto;
            }

            .right {
                grid-column: 1 / -1;
            }

            .sidebar {
                position: sticky;
                top: 16px;
                max-height: calc(100vh - 32px);
            }

            .catalog {
                max-height: none;
            }

            .menu-grid {
                max-height: 60vh;
            }
        }

        @media (max-width: 640px) {
            body {
                padding: 8px;
            }

            .app {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .sidebar {
                position: static;
                flex-direction: row;
                overflow-x: auto;
                padding: 10px;
                max-height: none;
            }

            .brand, .side-label, .sidebar-spacer {
                display: none;
            }

            .kat-item, .btn-logout {
                width: auto;
                min-width: 72px;
            }

            .catalog-head {
                flex-direction: column;
                align-items: stretch;
            }

            .search-bar {
                width: 100%;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                transition: none !important;
            }
        }

        .swal2-popup {
            border-radius: 20px !important;
            padding: 28px !important;
            font-family: 'Poppins', 'Segoe UI', sans-serif !important;
        }

        .swal2-title {
            color: #5e3626 !important;
            font-size: 21px !important;
            font-weight: 600 !important;
        }

        .swal2-html-container {
            color: #8a7f7a !important;
            font-size: 13px !important;
        }

        .swal2-icon.swal2-success {
            border-color: #7a4a35 !important;
            color: #7a4a35 !important;
        }

        .swal2-icon.swal2-success [class^='swal2-success-line'] {
            background-color: #7a4a35 !important;
        }

        .swal2-confirm {
            border-radius: 10px !important;
            padding: 11px 25px !important;
            font-size: 13px !important;
            font-weight: 600 !important;
        }
    </style>
</head>
<body>

    {{-- Sprite ikon (Phosphor Icons, MIT). Tidak butuh npm/CDN. --}}
    <svg xmlns="http://www.w3.org/2000/svg" style="display:none" aria-hidden="true">
    <symbol id="r-squares-four" viewBox="0 0 256 256" fill="currentColor"><path d="M104,40H56A16,16,0,0,0,40,56v48a16,16,0,0,0,16,16h48a16,16,0,0,0,16-16V56A16,16,0,0,0,104,40Zm0,64H56V56h48v48Zm96-64H152a16,16,0,0,0-16,16v48a16,16,0,0,0,16,16h48a16,16,0,0,0,16-16V56A16,16,0,0,0,200,40Zm0,64H152V56h48v48Zm-96,32H56a16,16,0,0,0-16,16v48a16,16,0,0,0,16,16h48a16,16,0,0,0,16-16V152A16,16,0,0,0,104,136Zm0,64H56V152h48v48Zm96-64H152a16,16,0,0,0-16,16v48a16,16,0,0,0,16,16h48a16,16,0,0,0,16-16V152A16,16,0,0,0,200,136Zm0,64H152V152h48v48Z"/></symbol>
    <symbol id="d-squares-four" viewBox="0 0 256 256" fill="currentColor"><path d="M112,56v48a8,8,0,0,1-8,8H56a8,8,0,0,1-8-8V56a8,8,0,0,1,8-8h48A8,8,0,0,1,112,56Zm88-8H152a8,8,0,0,0-8,8v48a8,8,0,0,0,8,8h48a8,8,0,0,0,8-8V56A8,8,0,0,0,200,48Zm-96,96H56a8,8,0,0,0-8,8v48a8,8,0,0,0,8,8h48a8,8,0,0,0,8-8V152A8,8,0,0,0,104,144Zm96,0H152a8,8,0,0,0-8,8v48a8,8,0,0,0,8,8h48a8,8,0,0,0,8-8V152A8,8,0,0,0,200,144Z" opacity="0.2"/><path d="M200,136H152a16,16,0,0,0-16,16v48a16,16,0,0,0,16,16h48a16,16,0,0,0,16-16V152A16,16,0,0,0,200,136Zm0,64H152V152h48v48ZM104,40H56A16,16,0,0,0,40,56v48a16,16,0,0,0,16,16h48a16,16,0,0,0,16-16V56A16,16,0,0,0,104,40Zm0,64H56V56h48v48Zm96-64H152a16,16,0,0,0-16,16v48a16,16,0,0,0,16,16h48a16,16,0,0,0,16-16V56A16,16,0,0,0,200,40Zm0,64H152V56h48v48Zm-96,32H56a16,16,0,0,0-16,16v48a16,16,0,0,0,16,16h48a16,16,0,0,0,16-16V152A16,16,0,0,0,104,136Zm0,64H56V152h48v48Z"/></symbol>
    <symbol id="r-bowl-food" viewBox="0 0 256 256" fill="currentColor"><path d="M224,104h-8.37a88,88,0,0,0-175.26,0H32a8,8,0,0,0-8,8,104.35,104.35,0,0,0,56,92.28V208a16,16,0,0,0,16,16h64a16,16,0,0,0,16-16v-3.72A104.35,104.35,0,0,0,232,112,8,8,0,0,0,224,104Zm-24.46,0H148.12a71.84,71.84,0,0,1,41.27-29.57A71.45,71.45,0,0,1,199.54,104ZM173.48,56.23q2.75,2.25,5.27,4.75a87.92,87.92,0,0,0-49.15,43H100.1A72.26,72.26,0,0,1,168,56C169.83,56,171.66,56.09,173.48,56.23ZM128,40a71.87,71.87,0,0,1,19,2.57A88.36,88.36,0,0,0,83.33,104H56.46A72.08,72.08,0,0,1,128,40Zm36.66,152A8,8,0,0,0,160,199.3V208H96v-8.7A8,8,0,0,0,91.34,192a88.29,88.29,0,0,1-51-72H215.63A88.29,88.29,0,0,1,164.66,192Z"/></symbol>
    <symbol id="d-bowl-food" viewBox="0 0 256 256" fill="currentColor"><path d="M224,112a96,96,0,0,1-56,87.3V208a8,8,0,0,1-8,8H96a8,8,0,0,1-8-8v-8.7A96,96,0,0,1,32,112Z" opacity="0.2"/><path d="M224,104h-8.37a88,88,0,0,0-175.26,0H32a8,8,0,0,0-8,8,104.35,104.35,0,0,0,56,92.28V208a16,16,0,0,0,16,16h64a16,16,0,0,0,16-16v-3.72A104.35,104.35,0,0,0,232,112,8,8,0,0,0,224,104ZM173.48,56.23q2.75,2.25,5.27,4.75a87.92,87.92,0,0,0-49.15,43H100.1A72.26,72.26,0,0,1,168,56C169.83,56,171.66,56.09,173.48,56.23Zm15.91,18.2A71.45,71.45,0,0,1,199.54,104H148.12A71.84,71.84,0,0,1,189.39,74.43ZM128,40a71.87,71.87,0,0,1,19,2.57A88.36,88.36,0,0,0,83.33,104H56.46A72.08,72.08,0,0,1,128,40Zm36.66,152A8,8,0,0,0,160,199.3V208H96v-8.7A8,8,0,0,0,91.34,192a88.29,88.29,0,0,1-51-72H215.63A88.29,88.29,0,0,1,164.66,192Z"/></symbol>
    <symbol id="r-cooking-pot" viewBox="0 0 256 256" fill="currentColor"><path d="M88,48V16a8,8,0,0,1,16,0V48a8,8,0,0,1-16,0Zm40,8a8,8,0,0,0,8-8V16a8,8,0,0,0-16,0V48A8,8,0,0,0,128,56Zm32,0a8,8,0,0,0,8-8V16a8,8,0,0,0-16,0V48A8,8,0,0,0,160,56Zm92.8,46.4L224,124v60a32,32,0,0,1-32,32H64a32,32,0,0,1-32-32V124L3.2,102.4a8,8,0,0,1,9.6-12.8L32,104V80a8,8,0,0,1,8-8H216a8,8,0,0,1,8,8v24l19.2-14.4a8,8,0,0,1,9.6,12.8ZM208,88H48v96a16,16,0,0,0,16,16H192a16,16,0,0,0,16-16Z"/></symbol>
    <symbol id="d-cooking-pot" viewBox="0 0 256 256" fill="currentColor"><path d="M216,80V184a24,24,0,0,1-24,24H64a24,24,0,0,1-24-24V80Z" opacity="0.2"/><path d="M88,48V16a8,8,0,0,1,16,0V48a8,8,0,0,1-16,0Zm40,8a8,8,0,0,0,8-8V16a8,8,0,0,0-16,0V48A8,8,0,0,0,128,56Zm32,0a8,8,0,0,0,8-8V16a8,8,0,0,0-16,0V48A8,8,0,0,0,160,56Zm92.8,46.4L224,124v60a32,32,0,0,1-32,32H64a32,32,0,0,1-32-32V124L3.2,102.4a8,8,0,0,1,9.6-12.8L32,104V80a8,8,0,0,1,8-8H216a8,8,0,0,1,8,8v24l19.2-14.4a8,8,0,0,1,9.6,12.8ZM208,88H48v96a16,16,0,0,0,16,16H192a16,16,0,0,0,16-16Z"/></symbol>
    <symbol id="r-coffee" viewBox="0 0 256 256" fill="currentColor"><path d="M80,56V24a8,8,0,0,1,16,0V56a8,8,0,0,1-16,0Zm40,8a8,8,0,0,0,8-8V24a8,8,0,0,0-16,0V56A8,8,0,0,0,120,64Zm32,0a8,8,0,0,0,8-8V24a8,8,0,0,0-16,0V56A8,8,0,0,0,152,64Zm96,56v8a40,40,0,0,1-37.51,39.91,96.59,96.59,0,0,1-27,40.09H208a8,8,0,0,1,0,16H32a8,8,0,0,1,0-16H56.54A96.3,96.3,0,0,1,24,136V88a8,8,0,0,1,8-8H208A40,40,0,0,1,248,120ZM200,96H40v40a80.27,80.27,0,0,0,45.12,72h69.76A80.27,80.27,0,0,0,200,136Zm32,24a24,24,0,0,0-16-22.62V136a95.78,95.78,0,0,1-1.2,15A24,24,0,0,0,232,128Z"/></symbol>
    <symbol id="d-coffee" viewBox="0 0 256 256" fill="currentColor"><path d="M208,88v48a88,88,0,0,1-51.3,80H83.3A88,88,0,0,1,32,136V88Z" opacity="0.2"/><path d="M80,56V24a8,8,0,0,1,16,0V56a8,8,0,0,1-16,0Zm40,8a8,8,0,0,0,8-8V24a8,8,0,0,0-16,0V56A8,8,0,0,0,120,64Zm32,0a8,8,0,0,0,8-8V24a8,8,0,0,0-16,0V56A8,8,0,0,0,152,64Zm96,56v8a40,40,0,0,1-37.51,39.91,96.59,96.59,0,0,1-27,40.09H208a8,8,0,0,1,0,16H32a8,8,0,0,1,0-16H56.54A96.3,96.3,0,0,1,24,136V88a8,8,0,0,1,8-8H208A40,40,0,0,1,248,120ZM200,96H40v40a80.27,80.27,0,0,0,45.12,72h69.76A80.27,80.27,0,0,0,200,136Zm32,24a24,24,0,0,0-16-22.62V136a95.78,95.78,0,0,1-1.2,15A24,24,0,0,0,232,128Z"/></symbol>
    <symbol id="r-sign-out" viewBox="0 0 256 256" fill="currentColor"><path d="M120,216a8,8,0,0,1-8,8H48a8,8,0,0,1-8-8V40a8,8,0,0,1,8-8h64a8,8,0,0,1,0,16H56V208h56A8,8,0,0,1,120,216Zm109.66-93.66-40-40a8,8,0,0,0-11.32,11.32L204.69,120H112a8,8,0,0,0,0,16h92.69l-26.35,26.34a8,8,0,0,0,11.32,11.32l40-40A8,8,0,0,0,229.66,122.34Z"/></symbol>
    <symbol id="d-sign-out" viewBox="0 0 256 256" fill="currentColor"><path d="M224,56V200a16,16,0,0,1-16,16H48V40H208A16,16,0,0,1,224,56Z" opacity="0.2"/><path d="M120,216a8,8,0,0,1-8,8H48a8,8,0,0,1-8-8V40a8,8,0,0,1,8-8h64a8,8,0,0,1,0,16H56V208h56A8,8,0,0,1,120,216Zm109.66-93.66-40-40a8,8,0,0,0-11.32,11.32L204.69,120H112a8,8,0,0,0,0,16h92.69l-26.35,26.34a8,8,0,0,0,11.32,11.32l40-40A8,8,0,0,0,229.66,122.34Z"/></symbol>
    <symbol id="r-magnifying-glass" viewBox="0 0 256 256" fill="currentColor"><path d="M229.66,218.34l-50.07-50.06a88.11,88.11,0,1,0-11.31,11.31l50.06,50.07a8,8,0,0,0,11.32-11.32ZM40,112a72,72,0,1,1,72,72A72.08,72.08,0,0,1,40,112Z"/></symbol>
    <symbol id="d-magnifying-glass" viewBox="0 0 256 256" fill="currentColor"><path d="M192,112a80,80,0,1,1-80-80A80,80,0,0,1,192,112Z" opacity="0.2"/><path d="M229.66,218.34,179.6,168.28a88.21,88.21,0,1,0-11.32,11.31l50.06,50.07a8,8,0,0,0,11.32-11.32ZM40,112a72,72,0,1,1,72,72A72.08,72.08,0,0,1,40,112Z"/></symbol>
    <symbol id="r-plus" viewBox="0 0 256 256" fill="currentColor"><path d="M224,128a8,8,0,0,1-8,8H136v80a8,8,0,0,1-16,0V136H40a8,8,0,0,1,0-16h80V40a8,8,0,0,1,16,0v80h80A8,8,0,0,1,224,128Z"/></symbol>
    <symbol id="d-plus" viewBox="0 0 256 256" fill="currentColor"><path d="M216,56V200a16,16,0,0,1-16,16H56a16,16,0,0,1-16-16V56A16,16,0,0,1,56,40H200A16,16,0,0,1,216,56Z" opacity="0.2"/><path d="M224,128a8,8,0,0,1-8,8H136v80a8,8,0,0,1-16,0V136H40a8,8,0,0,1,0-16h80V40a8,8,0,0,1,16,0v80h80A8,8,0,0,1,224,128Z"/></symbol>
    <symbol id="r-minus" viewBox="0 0 256 256" fill="currentColor"><path d="M224,128a8,8,0,0,1-8,8H40a8,8,0,0,1,0-16H216A8,8,0,0,1,224,128Z"/></symbol>
    <symbol id="d-minus" viewBox="0 0 256 256" fill="currentColor"><path d="M216,56V200a16,16,0,0,1-16,16H56a16,16,0,0,1-16-16V56A16,16,0,0,1,56,40H200A16,16,0,0,1,216,56Z" opacity="0.2"/><path d="M224,128a8,8,0,0,1-8,8H40a8,8,0,0,1,0-16H216A8,8,0,0,1,224,128Z"/></symbol>
    <symbol id="r-trash" viewBox="0 0 256 256" fill="currentColor"><path d="M216,48H176V40a24,24,0,0,0-24-24H104A24,24,0,0,0,80,40v8H40a8,8,0,0,0,0,16h8V208a16,16,0,0,0,16,16H192a16,16,0,0,0,16-16V64h8a8,8,0,0,0,0-16ZM96,40a8,8,0,0,1,8-8h48a8,8,0,0,1,8,8v8H96Zm96,168H64V64H192ZM112,104v64a8,8,0,0,1-16,0V104a8,8,0,0,1,16,0Zm48,0v64a8,8,0,0,1-16,0V104a8,8,0,0,1,16,0Z"/></symbol>
    <symbol id="d-trash" viewBox="0 0 256 256" fill="currentColor"><path d="M200,56V208a8,8,0,0,1-8,8H64a8,8,0,0,1-8-8V56Z" opacity="0.2"/><path d="M216,48H176V40a24,24,0,0,0-24-24H104A24,24,0,0,0,80,40v8H40a8,8,0,0,0,0,16h8V208a16,16,0,0,0,16,16H192a16,16,0,0,0,16-16V64h8a8,8,0,0,0,0-16ZM96,40a8,8,0,0,1,8-8h48a8,8,0,0,1,8,8v8H96Zm96,168H64V64H192ZM112,104v64a8,8,0,0,1-16,0V104a8,8,0,0,1,16,0Zm48,0v64a8,8,0,0,1-16,0V104a8,8,0,0,1,16,0Z"/></symbol>
    <symbol id="r-fork-knife" viewBox="0 0 256 256" fill="currentColor"><path d="M72,88V40a8,8,0,0,1,16,0V88a8,8,0,0,1-16,0ZM216,40V224a8,8,0,0,1-16,0V176H152a8,8,0,0,1-8-8,268.75,268.75,0,0,1,7.22-56.88c9.78-40.49,28.32-67.63,53.63-78.47A8,8,0,0,1,216,40ZM200,53.9c-32.17,24.57-38.47,84.42-39.7,106.1H200ZM119.89,38.69a8,8,0,1,0-15.78,2.63L112,88.63a32,32,0,0,1-64,0l7.88-47.31a8,8,0,1,0-15.78-2.63l-8,48A8.17,8.17,0,0,0,32,88a48.07,48.07,0,0,0,40,47.32V224a8,8,0,0,0,16,0V135.32A48.07,48.07,0,0,0,128,88a8.17,8.17,0,0,0-.11-1.31Z"/></symbol>
    <symbol id="d-fork-knife" viewBox="0 0 256 256" fill="currentColor"><path d="M208,40V168H152S152,64,208,40Z" opacity="0.2"/><path d="M72,88V40a8,8,0,0,1,16,0V88a8,8,0,0,1-16,0ZM216,40V224a8,8,0,0,1-16,0V176H152a8,8,0,0,1-8-8,268.75,268.75,0,0,1,7.22-56.88c9.78-40.49,28.32-67.63,53.63-78.47A8,8,0,0,1,216,40ZM200,53.9c-32.17,24.57-38.47,84.42-39.7,106.1H200ZM119.89,38.69a8,8,0,1,0-15.78,2.63L112,88.63a32,32,0,0,1-64,0l7.88-47.31a8,8,0,1,0-15.78-2.63l-8,48A8.17,8.17,0,0,0,32,88a48.07,48.07,0,0,0,40,47.32V224a8,8,0,0,0,16,0V135.32A48.07,48.07,0,0,0,128,88a8.17,8.17,0,0,0-.11-1.31Z"/></symbol>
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

    <div class="app">

        {{-- ===== SIDEBAR KATEGORI ===== --}}
        <aside class="sidebar">
            <div class="brand">R</div>
            <div class="side-label">Kategori</div>

            <button type="button" class="kat-item active" data-kategori="semua">
                <svg class="ic ikon"><use href="#r-squares-four"/></svg>Semua
            </button>
            <button type="button" class="kat-item" data-kategori="nasi">
                <svg class="ic ikon"><use href="#r-bowl-food"/></svg>Nasi
            </button>
            <button type="button" class="kat-item" data-kategori="lauk">
                <svg class="ic ikon"><use href="#r-cooking-pot"/></svg>Lauk
            </button>
            <button type="button" class="kat-item" data-kategori="minuman">
                <svg class="ic ikon"><use href="#r-coffee"/></svg>Minuman
            </button>

            <div class="sidebar-spacer"></div>

            <form method="POST" action="{{ route('logout') }}" style="width:100%">
                @csrf
                <button type="submit" class="btn-logout">
                    <svg class="ic ikon"><use href="#r-sign-out"/></svg>Logout
                </button>
            </form>
        </aside>

        {{-- ===== KATALOG MENU ===== --}}
        <main class="catalog">
            <div class="catalog-head">
                <div>
                    <h1>Pilih Menu</h1>
                    <p class="sub">Ketuk tambah untuk memasukkan ke pesanan</p>
                </div>
                <div class="search-bar">
                    <svg class="ic"><use href="#r-magnifying-glass"/></svg>
                    <input type="text" id="search-menu" placeholder="Cari menu">
                </div>
            </div>

            <div class="hasil-info">
                <strong id="judul-kategori">Semua Menu</strong>
                <span id="jumlah-hasil"></span>
            </div>

            <div class="menu-grid" id="menu-grid">
                @php
                    // Ganti $menus dengan data dari controller, contoh dummy di bawah ini
                    $menus = $menus ?? collect([
                        ['id' => 'M1', 'nama' => 'Nasi Putih', 'kategori' => 'nasi', 'harga' => 5000],
                        ['id' => 'M2', 'nama' => 'Nasi Uduk', 'kategori' => 'nasi', 'harga' => 7000],
                        ['id' => 'M3', 'nama' => 'Ayam Goreng', 'kategori' => 'lauk', 'harga' => 12000],
                        ['id' => 'M4', 'nama' => 'Tempe Orek', 'kategori' => 'lauk', 'harga' => 5000],
                        ['id' => 'M5', 'nama' => 'Tahu Goreng', 'kategori' => 'lauk', 'harga' => 4000],
                        ['id' => 'M6', 'nama' => 'Sayur Asem', 'kategori' => 'lauk', 'harga' => 6000],
                        ['id' => 'M7', 'nama' => 'Es Teh Manis', 'kategori' => 'minuman', 'harga' => 4000],
                        ['id' => 'M8', 'nama' => 'Es Jeruk', 'kategori' => 'minuman', 'harga' => 5000],
                        ['id' => 'M9', 'nama' => 'Teh Hangat', 'kategori' => 'minuman', 'harga' => 3000],
                        ['id' => 'M10', 'nama' => 'Ikan Goreng', 'kategori' => 'lauk', 'harga' => 13000],
                    ]);

                    $ikonKategori = ['nasi' => 'bowl-food', 'lauk' => 'cooking-pot', 'minuman' => 'coffee'];
                @endphp

                @foreach ($menus as $menu)
                    @php
                        $ikon = $ikonKategori[$menu['kategori']] ?? 'fork-knife';
                        $gambar = !empty($menu['gambar']) ? asset('storage/' . $menu['gambar']) : '';
                    @endphp
                    <div class="menu-card"
                         data-nama="{{ strtolower($menu['nama']) }}"
                         data-kategori="{{ $menu['kategori'] }}">
                        <div class="thumb">
                            @if ($gambar)
                                <img src="{{ $gambar }}" alt="{{ $menu['nama'] }}">
                            @else
                                <svg class="ic"><use href="#d-{{ $ikon }}"/></svg>
                            @endif
                        </div>
                        <div class="info">
                            <div class="kategori-label">{{ $menu['kategori'] }}</div>
                            <div class="nama">{{ $menu['nama'] }}</div>
                            <div class="harga">Rp{{ number_format($menu['harga'], 0, ',', '.') }}</div>
                            {{-- ID STRING: id dibungkus kutip agar M17 tidak dibaca sebagai variabel JS --}}
                            <button type="button" class="btn-tambah"
                                    onclick="tambahPesanan('{{ $menu['id'] }}', '{{ addslashes($menu['nama']) }}', {{ $menu['harga'] }}, '{{ $ikon }}', '{{ $gambar }}')">
                                <svg class="ic"><use href="#r-plus"/></svg> Tambah
                            </button>
                        </div>
                    </div>
                @endforeach

                <div class="kosong" id="menu-kosong" style="display:none">Menu tidak ditemukan</div>
            </div>
        </main>

        {{-- ===== KANAN: KASIR + STRUK ===== --}}
        <section class="right">
            <div class="kasir-card">
                <div class="avatar">{{ strtoupper(substr(auth()->user()->name ?? 'Kasir A', 0, 1)) }}</div>
                <div>
                    <div class="peran">Kasir</div>
                    <div class="nama-kasir">{{ auth()->user()->name ?? 'Kasir A' }}</div>
                </div>
            </div>

            <div class="struk-panel">
                <div class="struk-header">
                    <h2>Pesanan</h2>
                    <p id="tanggal-waktu"></p>
                </div>
                <p class="alamat">
                    Warung Makan Ramesan<br>
                    Jl. Kalisapu Kec. Gunung Jati, Kabupaten Cirebon, Jawa Barat, 45151
                </p>

                <div id="daftar-pesanan">
                    <div class="empty-cart" id="empty-cart-msg">Belum ada pesanan</div>
                </div>

                <div class="ringkasan">
                    <div class="ringkasan-row">
                        <span>Subtotal</span>
                        <span id="subtotal">Rp0</span>
                    </div>
                    <div class="ringkasan-row total">
                        <span>Total</span>
                        <span id="total">Rp0</span>
                    </div>

                    <div class="bayar-title">Metode Pembayaran</div>
                    <div class="metode-row">
                        <button type="button" class="btn-metode" data-metode="tunai" onclick="pilihMetode('tunai')">Tunai</button>
                        <button type="button" class="btn-metode" data-metode="qris" onclick="pilihMetode('qris')">QRIS</button>
                    </div>

                    <div class="bayar-row" id="bayar-row" style="display:none">
                        <div class="input-wrap">
                            <span class="prefix">Rp</span>
                            <input type="text" id="uang-diterima" placeholder="Uang diterima" inputmode="numeric">
                        </div>
                        <button type="button" class="btn-konfirmasi" onclick="hitungKembalian()">Konfirmasi</button>
                    </div>

                    <div class="ringkasan-row">
                        <span>Kembalian</span>
                        <span id="kembalian">Rp0</span>
                    </div>

                    <button
                        type="button"
                        class="btn-bayar"
                        id="btn-bayar"
                        data-store-url="{{ route('kasir.transaksi.store') }}"
                        disabled
                        onclick="bayarDanCetak()"
                    >
                        Bayar & Cetak Struk
                    </button>
                </div>
            </div>
        </section>

    </div>

    <script>
        // ===== Jam & tanggal struk =====
        function updateTanggalWaktu() {
            const now = new Date();
            const tgl = now.toLocaleDateString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric' });
            const jam = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            document.getElementById('tanggal-waktu').innerHTML = `${tgl}<br>${jam} WIB`;
        }
        updateTanggalWaktu();
        setInterval(updateTanggalWaktu, 30000);

        // ===== Filter kategori (sidebar) =====
        const namaKategori = {
            semua: 'Semua Menu',
            nasi: 'Nasi',
            lauk: 'Lauk',
            minuman: 'Minuman'
        };

        document.querySelectorAll('.kat-item').forEach(item => {
            item.addEventListener('click', () => {
                document.querySelectorAll('.kat-item').forEach(p => p.classList.remove('active'));
                item.classList.add('active');
                filterMenu();
            });
        });

        document.getElementById('search-menu').addEventListener('input', filterMenu);

        function filterMenu() {
            const kategoriAktif = document.querySelector('.kat-item.active').dataset.kategori;
            const keyword = document.getElementById('search-menu').value.toLowerCase().trim();
            let jumlah = 0;

            document.querySelectorAll('.menu-card').forEach(card => {
                const cocokKategori = kategoriAktif === 'semua' || card.dataset.kategori === kategoriAktif;
                const cocokNama = card.dataset.nama.includes(keyword);
                const tampil = cocokKategori && cocokNama;
                card.style.display = tampil ? 'flex' : 'none';
                if (tampil) jumlah++;
            });

            document.getElementById('judul-kategori').textContent = namaKategori[kategoriAktif] || 'Menu';
            document.getElementById('jumlah-hasil').textContent = jumlah + ' menu';
            document.getElementById('menu-kosong').style.display = jumlah === 0 ? 'block' : 'none';
        }
        filterMenu();

        // ===== Keranjang / Pesanan =====
        let pesanan = {}; // { id: { nama, harga, qty, ikon } }

        let metode = null; // 'tunai' | 'qris' | null

        function resetPembayaran() {
            document.getElementById('kembalian').textContent = 'Rp0';
            document.getElementById('btn-bayar').disabled = true;
        }

        function pilihMetode(m) {
            metode = m;
            document.querySelectorAll('.btn-metode').forEach(b =>
                b.classList.toggle('active', b.dataset.metode === m));

            const row = document.getElementById('bayar-row');
            row.style.display = 'flex';
            row.classList.toggle('qris', m === 'qris');
            document.getElementById('uang-diterima').value = '';
            resetPembayaran();
        }

        function tambahPesanan(id, nama, harga, ikon, gambar) {
            if (pesanan[id]) {
                pesanan[id].qty += 1;
            } else {
                pesanan[id] = { nama, harga, qty: 1, ikon: ikon || 'fork-knife', gambar: gambar || '' };
            }
            renderPesanan();
        }

        function ubahQty(id, delta) {
            if (!pesanan[id]) return;
            pesanan[id].qty += delta;
            if (pesanan[id].qty <= 0) {
                delete pesanan[id];
            }
            renderPesanan();
        }

        function hapusPesanan(id) {
            delete pesanan[id];
            renderPesanan();
        }

        function formatRupiah(angka) {
            return 'Rp' + angka.toLocaleString('id-ID');
        }

        function renderPesanan() {
            const container = document.getElementById('daftar-pesanan');
            const ids = Object.keys(pesanan);

            if (ids.length === 0) {
                container.innerHTML = '<div class="empty-cart" id="empty-cart-msg">Belum ada pesanan</div>';
            } else {
                container.innerHTML = ids.map(id => {
                    const item = pesanan[id];
                    const subtotalItem = item.harga * item.qty;
                    // ID STRING: id dibungkus kutip pada ketiga onclick di bawah
                    return `
                        <div class="item-pesanan">
                            <div class="item-thumb">${item.gambar
                                ? `<img src="${item.gambar}" alt="">`
                                : `<svg class="ic"><use href="#d-${item.ikon}"/></svg>`}</div>
                            <div class="item-tengah">
                                <div class="nama-item">${item.nama}</div>
                                <div class="qty-control">
                                    <button type="button" onclick="ubahQty('${id}', -1)" aria-label="Kurangi"><svg class="ic"><use href="#r-minus"/></svg></button>
                                    <span>${item.qty}</span>
                                    <button type="button" onclick="ubahQty('${id}', 1)" aria-label="Tambah"><svg class="ic"><use href="#r-plus"/></svg></button>
                                </div>
                            </div>
                            <div class="kanan">
                                <button type="button" class="hapus-link" onclick="hapusPesanan('${id}')" aria-label="Hapus"><svg class="ic"><use href="#r-trash"/></svg> Hapus</button>
                                <div class="item-harga">${formatRupiah(subtotalItem)}</div>
                            </div>
                        </div>
                    `;
                }).join('');
            }

            hitungTotal();
        }

        function hitungTotal() {
            const subtotal = Object.values(pesanan).reduce((sum, item) => sum + (item.harga * item.qty), 0);
            document.getElementById('subtotal').textContent = formatRupiah(subtotal);
            document.getElementById('total').textContent = formatRupiah(subtotal);

            // reset kembalian & tombol bayar setiap kali pesanan berubah
            resetPembayaran();
        }

        function getTotal() {
            return Object.values(pesanan).reduce((sum, item) => sum + (item.harga * item.qty), 0);
        }

        function hitungKembalian() {
            const total = getTotal();
            const kembalianEl = document.getElementById('kembalian');
            const btnBayar = document.getElementById('btn-bayar');

            if (!metode) {
                alert('Pilih metode pembayaran.');
                return;
            }

            if (total === 0) {
                alert('Belum ada pesanan.');
                return;
            }

            if (metode === 'qris') {
                kembalianEl.textContent = formatRupiah(0);
                btnBayar.disabled = false;
                return;
            }

            const uangDiterima = parseInt(document.getElementById('uang-diterima').value.replace(/\D/g, '')) || 0;
            const kembalian = uangDiterima - total;

            if (kembalian < 0) {
                kembalianEl.textContent = 'Kurang ' + formatRupiah(Math.abs(kembalian));
                btnBayar.disabled = true;
            } else {
                kembalianEl.textContent = formatRupiah(kembalian);
                btnBayar.disabled = false;
            }
        }

        async function bayarDanCetak() {
            const btnBayar = document.getElementById('btn-bayar');
            const inputUang = document.getElementById('uang-diterima');

            const ids = Object.keys(pesanan);
            const total = getTotal();

            const uangDiterima =
                parseInt(inputUang.value.replace(/\D/g, ''), 10) || 0;

            if (ids.length === 0 || total <= 0) {
                await Swal.fire({
                    icon: 'success',
                    title: 'Transaksi Berhasil!',
                    text: 'Transaksi berhasil disimpan.',
                    confirmButtonText: 'Lihat Struk',
                    confirmButtonColor: '#7a4a35',
                    background: '#fbf8f6',
                    color: '#2a2220',
                    allowOutsideClick: false
                });
                return;
            }

            if (!metode) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Metode pembayaran belum dipilih',
                    text: 'Silakan pilih tunai atau QRIS.',
                    confirmButtonColor: '#7a4a35'
                });
                return;
            }

            if (metode === 'tunai' && uangDiterima < total) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Uang belum mencukupi',
                    text: 'Nominal uang diterima kurang dari total transaksi.',
                    confirmButtonColor: '#7a4a35'
                });
                return;
            }

            if (!navigator.onLine) {
                Swal.fire({
                    icon: 'error',
                    title: 'Tidak ada koneksi internet',
                    text: 'Transaksi tidak dapat diproses saat offline.',
                    confirmButtonColor: '#7a4a35'
                });
                return;
            }

            btnBayar.disabled = true;
            btnBayar.textContent = 'Memproses...';

            try {
                const items = ids.map(id => ({
                    menu_id: id, // ID STRING: tidak lagi Number(id)
                    qty: pesanan[id].qty
                }));

                const response = await fetch(btnBayar.dataset.storeUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content
                    },
                    body: JSON.stringify({
                        items: items,
                        metode_pembayaran: metode,
                        uang_diterima: metode === 'tunai' ? uangDiterima : null
                    })
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(
                        data.message || 'Transaksi gagal disimpan.'
                    );
                }

                if (!data.struk_url) {
                    throw new Error('URL struk tidak ditemukan.');
                }

                // Kosongkan pesanan setelah server mengonfirmasi transaksi.
                pesanan = {};
                renderPesanan();

                inputUang.value = '';
                metode = null;

                document.querySelectorAll('.btn-metode').forEach(button => {
                    button.classList.remove('active');
                });

                document.getElementById('bayar-row').style.display = 'none';

                // Notifikasi berhasil sebelum berpindah ke halaman struk.
                await Swal.fire({
                    icon: 'success',
                    title: 'Transaksi Berhasil!',
                    text: 'Transaksi berhasil disimpan.',
                    confirmButtonText: 'Lihat Struk',
                    confirmButtonColor: '#7a4a35',
                    allowOutsideClick: false
                });

                // Buka struk di tab yang sama.
                window.location.href = data.struk_url;

            } catch (error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Transaksi Gagal',
                    text: error.message || 'Terjadi kesalahan saat menyimpan transaksi.',
                    confirmButtonColor: '#7a4a35'
                });

            } finally {
                btnBayar.disabled = false;
                btnBayar.textContent = 'Bayar & Cetak Struk';
            }
        }
    </script>

    <script>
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
    </script>
    
</body>
</html>
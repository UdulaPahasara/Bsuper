<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'B Super Food City')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700&family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            font-family: 'Montserrat', sans-serif;
            background-color: #FFFFFF;
            color: #222222;
            -webkit-font-smoothing: antialiased;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button, input, select {
            font-family: 'Montserrat', sans-serif;
        }

        /* Shared Reusable Product Card */
        .bsuper-product-card {
            width: 100%;
            max-width: 203px;
            height: 308px;
            margin: 0 auto;
            background-color: #FFFFFF;
            border: 1px solid #E8E8E8;
            border-radius: 6px;
            padding: 12px 8px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            position: relative;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .bsuper-product-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
        }

        .bsuper-badge-top-seller {
            width: 69px;
            height: 45px;
            position: absolute;
            top: 0;
            left: 0;
            background-color: #DC0D15;
            color: #FFFFFF;
            border-radius: 5px 0 6px 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 2px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 8px;
            line-height: 100%;
            text-align: center;
            z-index: 2;
        }

        .bsuper-badge-sale {
            position: absolute;
            top: 0;
            right: 0;
            background-color: #358C19;
            color: #FFFFFF;
            padding: 5px 7px;
            border-radius: 0 5px 0 6px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 9px;
            line-height: 1.15;
            z-index: 2;
        }

        .bsuper-product-img-wrap {
            width: 100%;
            height: 156px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding-top: 8px;
        }

        .bsuper-product-img {
            max-width: 100%;
            max-height: 144px;
            object-fit: contain;
            display: block;
        }

        .bsuper-product-body {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .bsuper-product-title {
            width: 100%;
            max-width: 202px;
            height: 34px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            font-size: 14px;
            line-height: 120%;
            letter-spacing: 0;
            text-align: center;
            color: #222222;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .bsuper-product-price-row {
            display: flex;
            align-items: baseline;
            justify-content: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .bsuper-product-price {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 13px;
            color: #222222;
        }

        .bsuper-product-old-price {
            font-family: 'Montserrat', sans-serif;
            font-weight: 500;
            font-size: 11px;
            color: #DC0D15;
            text-decoration: line-through;
        }

        .bsuper-product-add-btn {
            width: 186px;
            max-width: 100%;
            height: 33px;
            border-radius: 6px;
            border: 1px solid rgba(254, 140, 8, 1);
            background-color: #FFFFFF;
            color: #222222;
            padding: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-family: 'Montserrat', sans-serif;
            font-weight: 600;
            font-size: 12px;
            line-height: 100%;
            cursor: pointer;
            transition: background-color 0.15s ease, color 0.15s ease;
        }

        .bsuper-product-add-btn:hover {
            background-color: rgba(254, 140, 8, 1);
            color: #FFFFFF;
        }
    </style>

    @stack('styles')
</head>
<body>
    @include('navbar')

    <main>
        @yield('content')
    </main>

    @include('footer')

    @stack('scripts')
</body>
</html>


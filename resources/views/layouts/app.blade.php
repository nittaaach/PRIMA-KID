<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PRIMA-KID - Program Riwayat & Intervensi Monitoring Anak Kesehatan Indonesia Digital')
    </title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        teal: {
                            50: '#fff5f9',
                            100: '#ffe6f1',
                            200: '#ffcce3',
                            300: '#ffb0d3',
                            400: '#FFCFDF', // #FFCFDF Pink
                            500: '#ffb3c6',
                            600: '#f587a3',
                            700: '#d95a7a',
                            800: '#b83b5a',
                            900: '#942541',
                        },
                        emerald: {
                            50: '#f7fceb',
                            100: '#f0fad5',
                            200: '#e8f7ba',
                            300: '#E0F9B5', // #E0F9B5 Green
                            400: '#c5e884',
                            500: '#abd45d',
                            600: '#8eb342',
                            700: '#72912f',
                            800: '#587320',
                            900: '#3c5212',
                        },
                        amber: {
                            50: '#fffdf2',
                            100: '#fffbe0',
                            200: '#fff8c7',
                            300: '#FEFCC9', // #FEFCC9 Yellow
                            400: '#f7f3a1',
                            500: '#ebe575',
                            600: '#d4cb4a',
                            700: '#ab9f2b',
                            800: '#877b19',
                            900: '#63590b',
                        },
                        blue: {
                            50: '#f2fbfe',
                            100: '#e0f6fd',
                            200: '#c2ecf7',
                            300: '#A5DEE7', // #A5DEE7 Blue
                            400: '#83ceeb',
                            500: '#5ab5d9',
                            600: '#3e9cbf',
                            700: '#287fa1',
                            800: '#176585',
                            900: '#0d4e69',
                        }
                    }
                }
            }
        }
    </script>
    <script src="https://code.iconify.design/iconify-icon/1.0.7/iconify-icon.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f8fafc;
        }

        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: transparent;
        }

        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>

<body class="text-slate-600 antialiased selection:bg-teal-100 selection:text-teal-700">
    @yield('content')

    <!-- Pushed Scripts from child views -->
    @stack('scripts')
</body>

</html>
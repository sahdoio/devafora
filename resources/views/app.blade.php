<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"  @class(['dark' => ($appearance ?? 'system') == 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        {{-- Inline script to detect system dark mode preference and apply it immediately --}}
        <script>
            (function() {
                const appearance = '{{ $appearance ?? "system" }}';

                if (appearance === 'system') {
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                    if (prefersDark) {
                        document.documentElement.classList.add('dark');
                    }
                }
            })();
        </script>

        {{-- Inline style to set the HTML background color --}}
        <style>
            html {
                background-color: oklch(1 0 0);
            }

            html.dark {
                background-color: oklch(0.145 0 0);
            }
        </style>

        <title inertia>{{ config('app.name', 'DevAfora') }}</title>

        {{-- Lidas por WhatsApp, LinkedIn, X etc. na prévia do link: precisam vir do servidor (crawlers não rodam JS). --}}
        @php
            $shareTitle = 'DevAfora — Lucas Sahdo, Engenheiro de Software';
            $shareDescription = 'Lucas Sahdo, Engenheiro de Software Sênior. Especialista em backend e arquitetura de sistemas.';
        @endphp
        <meta name="description" content="{{ $shareDescription }}">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="DevAfora">
        <meta property="og:locale" content="pt_BR">
        <meta property="og:title" content="{{ $shareTitle }}">
        <meta property="og:description" content="{{ $shareDescription }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta property="og:image" content="{{ asset('images/profile.jpeg') }}">
        <meta property="og:image:alt" content="Lucas Sahdo">
        <meta name="twitter:card" content="summary">
        <meta name="twitter:title" content="{{ $shareTitle }}">
        <meta name="twitter:description" content="{{ $shareDescription }}">
        <meta name="twitter:image" content="{{ asset('images/profile.jpeg') }}">

        <link rel="icon" href="/images/logo_icon.png" type="image/png">
        <link rel="apple-touch-icon" href="/images/logo_icon.png">

        {{-- Self-hosted: fonts.bunny.net intermittently hung and this stylesheet blocks rendering. --}}
        <link rel="preload" href="/fonts/geist-latin-wght-normal.woff2" as="font" type="font/woff2" crossorigin>
        <link rel="preload" href="/fonts/bricolage-grotesque-latin-opsz-normal.woff2" as="font" type="font/woff2" crossorigin>
        <link href="/fonts/fonts.css" rel="stylesheet" />

        @vite(['resources/js/app.ts', "resources/js/pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>

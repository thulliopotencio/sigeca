<!DOCTYPE html>
<html lang="pt-BR">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title') - SIGECA</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        html,
        body {
            min-height: 100%;
            background: linear-gradient(180deg, #f8fafc 0%, #f1f5fb 100%);
            position: relative;
        }

        body> :not(.sigeca-global-waves):not(style):not(script) {
            position: relative;
            z-index: 1;
        }

        .sigeca-global-waves {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            height: 118px;
            pointer-events: none;
            z-index: 0;
        }

        .sigeca-global-waves svg {
            width: 100%;
            height: 100%;
            display: block;
        }

        @media (max-width: 767.98px) {
            .sigeca-global-waves {
                height: 86px;
            }
        }
    </style>

</head>

<body>

    @yield('body')

    <div class="sigeca-global-waves" aria-hidden="true">
        <svg viewBox="0 0 1440 160" preserveAspectRatio="none">
            <path d="M0,74 C320,18 680,128 1040,68 C1230,36 1360,54 1440,70 L1440,160 L0,160 Z"
                fill="rgba(191, 219, 254, 0.45)" />
            <path d="M0,104 C380,148 760,46 1160,96 C1300,114 1390,104 1440,94 L1440,160 L0,160 Z"
                fill="rgba(147, 197, 253, 0.42)" />
            <path d="M0,126 C420,92 880,154 1440,112 L1440,160 L0,160 Z" fill="rgba(219, 234, 254, 0.65)" />
        </svg>
    </div>

</body>

</html>

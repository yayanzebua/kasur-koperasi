<?php if (isset($data['error'])): ?>
    <?php $error = $data['error']; ?>
<?php endif; ?>
<?php if (isset($data['success'])): ?>
    <?php $success = $data['success']; ?>
<?php endif; ?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KASUR - Login Pengurus</title>
    <link rel="icon" type="image/png" href="<?= BASEURL ?>/assets/images/logokasur.png">
    <link rel="stylesheet" href="<?= BASEURL ?>/assets/vendor/@fontsource/outfit/300.css">
    <link rel="stylesheet" href="<?= BASEURL ?>/assets/vendor/@fontsource/outfit/400.css">
    <link rel="stylesheet" href="<?= BASEURL ?>/assets/vendor/@fontsource/outfit/500.css">
    <link rel="stylesheet" href="<?= BASEURL ?>/assets/vendor/@fontsource/outfit/600.css">
    <link rel="stylesheet" href="<?= BASEURL ?>/assets/vendor/@fontsource/outfit/700.css">
    <link rel="stylesheet" href="<?= BASEURL ?>/assets/vendor/@fontsource/outfit/800.css">
    <link href="<?= BASEURL ?>/assets/vendor/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Lottie Player & Offline Preloaded Animation Data -->
    <script src="<?= BASEURL ?>/assets/js/lottie-player.js"></script>
    <script src="<?= BASEURL ?>/assets/js/lottie_auth_data.js"></script>
    <link href='<?= BASEURL ?>/assets/vendor/boxicons/css/boxicons.min.css' rel='stylesheet'>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Outfit', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background: url('<?= BASEURL ?>/assets/images/backroundkasur.png') no-repeat center center fixed;
            background-size: cover;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        /* Overlay tint to enhance glassmorphism */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(46, 125, 50, 0.25);
            z-index: 0;
            transition: background 0.6s ease;
        }

        body.morph-to-member::before {
            background: rgba(0, 121, 107, 0.25);
        }

        .bg-shape {
            position: absolute;
            border-radius: 50%;
            /* filter: blur() dihapus agar animasi tidak berat */
            z-index: 1;
        }

        .shape1 {
            width: 800px;
            height: 800px;
            background: radial-gradient(circle, rgba(178, 223, 219, 0.8) 0%, rgba(178, 223, 219, 0) 60%);
            top: -250px;
            left: -250px;
            /* animation: float 8s disabled */
        }

        .shape2 {
            width: 900px;
            height: 900px;
            background: radial-gradient(circle, rgba(128, 203, 196, 0.8) 0%, rgba(128, 203, 196, 0) 60%);
            bottom: -300px;
            right: -300px;
            /* animation: float 10s disabled */
        }

        @keyframes float {
            0% {
                transform: translate3d(0, 0, 0);
            }

            50% {
                transform: translate3d(0, 50px, 0);
            }

            100% {
                transform: translate3d(0, 0, 0);
            }
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.96);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 900px;
            min-height: 500px;
            overflow: hidden;
            position: relative;
            z-index: 10;
            <?php if (!$isTransition): ?>
                animation: cardEntrance 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
                opacity: 0;
            <?php else: ?>
                opacity: 1;
                transform: translateY(0);
            <?php endif; ?>
        }

        <?php if (!$isTransition): ?>
            @keyframes cardEntrance {
                0% {
                    opacity: 0;
                    transform: translateY(25px);
                    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.02);
                }

                100% {
                    opacity: 1;
                    transform: translateY(0);
                    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
                }
            }

            .card-logo-container img {
                animation: logoEntrance 0.7s cubic-bezier(0.16, 1, 0.3, 1) forwards;
                animation-delay: 0.1s;
                opacity: 0;
            }

            @keyframes logoEntrance {
                0% {
                    opacity: 0;
                    transform: translateY(15px);
                }

                100% {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

            .panel-welcome .card-title,
            .panel-welcome .welcome-text,
            .panel-welcome .btn-ghost,
            .panel-welcome .glass-link,
            .panel-welcome br {
                animation: textItemEntrance 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
                opacity: 0;
                display: inline-block;
                /* Required for transform */
            }

            .panel-welcome .card-title {
                animation-delay: 0.5s;
            }

            .panel-welcome .welcome-text {
                animation-delay: 0.65s;
            }

            .panel-welcome .btn-ghost {
                animation-delay: 0.8s;
            }

            .panel-welcome .glass-link {
                animation-delay: 0.95s;
            }

            @keyframes textItemEntrance {
                0% {
                    opacity: 0;
                    transform: translateY(30px);
                }

                100% {
                    opacity: 1;
                    transform: translateY(0);
                }
            }

        <?php endif; ?>

        /* LEFT SIDE (Dynamic Form Container) */
        .card-form-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 45%;
            height: 100%;
            background: #2e7d32;
            /* Deep Emerald Green */
            z-index: 5;
            padding: 50px 40px;
            box-sizing: border-box;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            view-transition-name: card-form;
            transition: transform 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55), background 0.6s ease;
        }

        /* The Wavy Edge Trick - Initially on Right */
        .card-form-container::before {
            content: '';
            position: absolute;
            top: -5%;
            left: 100%;
            transform: translateX(-50%);
            width: 50%;
            height: 65%;
            background: #2e7d32;
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            z-index: -1;
            transition: left 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55), background 0.6s ease;
        }

        .card-form-container::after {
            content: '';
            position: absolute;
            bottom: -5%;
            left: 100%;
            transform: translateX(-50%);
            width: 45%;
            height: 55%;
            background: #2e7d32;
            border-radius: 60% 40% 30% 70% / 50% 40% 60% 50%;
            z-index: -1;
            transition: left 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55), background 0.6s ease;
        }

        /* Morph Colors when switching to Anggota */
        .glass-card.morph-to-member .card-form-container,
        .glass-card.morph-to-member .card-form-container::before,
        .glass-card.morph-to-member .card-form-container::after {
            background: #00796b !important;
        }

        /* RIGHT SIDE (Static Logo) */
        .card-logo-container {
            position: absolute;
            top: 0;
            right: 0;
            width: 55%;
            height: 100%;
            background: transparent;
            z-index: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            view-transition-name: card-logo;
            transition: transform 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .card-logo-container img {
            width: 300px;
            filter: drop-shadow(0 15px 25px rgba(0, 0, 0, 0.05));
            transition: transform 0.4s ease, margin 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
            margin-left: 80px;
            /* Shift right visually away from wave */
        }

        .card-logo-container img:hover {
            transform: scale(1.03);
        }

        /* NO SWAP ANIMATION for Admin - Keep Left Form and Right Logo */


        /* Typography & Components on Form Side */
        .card-title {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 15px;
            color: #ffffff;
            letter-spacing: 0.5px;
        }

        .welcome-text {
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 40px;
            color: rgba(255, 255, 255, 0.9);
        }

        .btn-ghost {
            background: transparent;
            border: 2px solid #ffffff;
            color: #ffffff;
            font-weight: bold;
            font-size: 1rem;
            border-radius: 50px;
            padding: 12px 35px;
            cursor: pointer;
            transition: background-color 0.3s ease, color 0.3s ease, box-shadow 0.3s ease, border-color 0.3s ease;
            width: fit-content;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
        }

        .btn-ghost:hover {
            background: #ffffff;
            color: #2e7d32;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }

        .glass-link {
            display: inline-block;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: color 0.3s;
        }

        .glass-link:hover {
            color: #ffffff;
        }

        .btn-switch {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            color: #ffffff;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 10px 22px;
            border-radius: 50px;
            text-decoration: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            margin-top: 5px;
        }

        .btn-switch:hover {
            background: #ffffff;
            color: #2e7d32;
            border-color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.15);
        }

        .btn-switch:active {
            transform: translateY(1px);
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            background: rgba(255, 255, 255, 0.9);
        }

        /* Form Elements for Dark Background */
        .form-group {
            text-align: left;
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: rgba(255, 255, 255, 0.95);
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .glass-input {
            background: rgba(255, 255, 255, 0.15);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            padding: 12px 20px;
            width: 100%;
            font-size: 1rem;
            color: #ffffff;
            transition: background-color 0.3s ease, border-color 0.3s ease, box-shadow 0.3s ease;
            box-sizing: border-box;
        }

        .glass-input::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .glass-input:focus {
            outline: none;
            background: rgba(255, 255, 255, 0.25);
            border-color: #ffffff;
            box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.1);
        }

        .btn-solid {
            background: #ffffff;
            color: #2e7d32;
            font-weight: bold;
            font-size: 1.1rem;
            border: none;
            border-radius: 12px;
            padding: 14px;
            width: 100%;
            cursor: pointer;
            transition: transform 0.3s ease, box-shadow 0.3s ease, background-color 0.3s ease;
            margin-top: 10px;
            text-transform: uppercase;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .btn-solid:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .alert-error {
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.5);
            color: #ffffff;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 600;
            margin: 25px 0 0 0;
        }

        .card-copyright {
            position: fixed;
            bottom: 20px;
            right: 20px;
            left: auto;
            width: auto;
            text-align: right;
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.8);
            pointer-events: none;
            letter-spacing: 0.5px;
            z-index: 9999;
        }

        .panel-welcome,
        .panel-form {
            transition: opacity 0.4s ease, transform 0.4s ease;
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: calc(100% - 80px);
        }

        /* If transition from member, animate text fade in */
        <?php if ($isTransition): ?>
            .panel-welcome {
                animation: textFadeIn 0.8s ease 0.2s forwards;
                opacity: 0;
                transform: translateY(-50%) scale(0.95);
            }

            @keyframes textFadeIn {
                to {
                    opacity: 1;
                    transform: translateY(-50%) scale(1);
                }
            }

        <?php endif; ?>

        /* Loading Overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: transparent;
            /* Sepenuhnya transparan sesuai permintaan */
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            visibility: hidden;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .loading-overlay.active {
            visibility: visible;
            opacity: 1;
        }

        .logo-spinner-container {
            position: relative;
            width: 140px;
            height: 140px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .circular-spinner {
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 50%;
            border: 4px solid transparent;
            border-top-color: #2e7d32;
            border-right-color: #f59e0b;
            border-bottom-color: #3b82f6;
            animation: spinRing 1.5s cubic-bezier(0.68, -0.55, 0.265, 1.55) infinite;
        }

        .circular-spinner::before {
            content: '';
            position: absolute;
            top: 6px;
            left: 6px;
            right: 6px;
            bottom: 6px;
            border-radius: 50%;
            border: 3px solid transparent;
            border-left-color: #10b981;
            border-bottom-color: #ef4444;
            animation: spinRing 2s linear infinite reverse;
        }

        .loading-logo {
            width: 80px;
            height: auto;
            z-index: 2;
            animation: pulseLogo 1s ease-in-out infinite alternate;
        }

        @keyframes spinRing {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        @keyframes pulseLogo {
            0% {
                transform: scale(0.9);
                opacity: 0.8;
                filter: drop-shadow(0 4px 6px rgba(46, 125, 50, 0.2));
            }

            100% {
                transform: scale(1.05);
                opacity: 1;
                filter: drop-shadow(0 8px 15px rgba(46, 125, 50, 0.4));
            }
        }

        /* ============================================ */
        /* RESPONSIVE - TABLET (max-width: 768px)      */
        /* ============================================ */
        @media (max-width: 768px) {
            body {
                height: auto;
                min-height: 100vh;
                min-height: 100dvh;
                padding: 20px 16px;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                overflow-y: auto;
                background-position: 80% center;
            }
            .card-copyright {
                position: static !important;
                margin-top: 16px;
                text-align: center !important;
                width: 100%;
            }
            .glass-input {
                font-size: 16px !important;
            }

            .bg-shape {
                display: none;
            }

            .glass-card {
                display: flex;
                flex-direction: column;
                max-width: 420px;
                width: 100%;
                min-height: auto;
                background: rgba(255, 255, 255, 0.9);
                border-radius: 24px;
                box-shadow: 0 20px 40px rgba(0, 0, 0, 0.12);
                animation: none !important;
                opacity: 1 !important;
            }

            /* Logo area - stacks on top */
            .card-logo-container {
                position: relative;
                width: 100%;
                height: auto;
                min-height: 180px;
                padding: 20px 0;
                display: flex;
                justify-content: center;
                align-items: center;
                background: transparent;
                transform: none !important;
                order: 1;
                box-sizing: border-box;
                z-index: 10;
            }

            .card-logo-container img {
                display: block !important;
                position: relative !important;
                width: 180px !important;
                max-width: 90% !important;
                height: auto !important;
                margin: 0 auto !important;
                left: 0 !important;
                right: 0 !important;
                transform: none !important;
                transition: opacity 0.4s ease, transform 0.4s ease;
                object-fit: contain;
                z-index: 10;
            }

            /* Hide main logo when form is shown */
            .glass-card.show-form .card-logo-container img {
                opacity: 0 !important;
                transform: scale(0.8) !important;
                visibility: hidden;
            }

            /* Form area - stacks below */
            .card-form-container {
                position: relative;
                width: 100%;
                height: auto;
                min-height: 320px;
                padding: 32px 28px 50px;
                /* Ditambah ruang bawah untuk hak cipta */
                box-sizing: border-box;
                border-radius: 0 0 24px 24px;
                transform: none !important;
                order: 2;
            }

            /* Hide the wavy blob decorations on mobile */
            .card-form-container::before,
            .card-form-container::after {
                display: none !important;
            }

            /* Panel positioning - use relative flow */
            .panel-welcome,
            .panel-form {
                position: relative;
                top: auto;
                transform: none !important;
                width: 100%;
            }

            .panel-welcome {
                display: flex;
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            /* Override the show-form swap animation */
            .glass-card.show-form .card-form-container,
            .glass-card.show-form .card-logo-container {
                transform: none !important;
            }

            /* Hide main logo when form is shown */
            .glass-card.show-form .card-logo-container img {
                opacity: 0 !important;
                transform: translate(-50%, -50%) scale(0.8) !important;
                visibility: hidden;
            }

            /* Lottie avatar adjustments */
            .interactive-avatar {
                position: absolute;
                width: 250px;
                height: 250px;
                top: 35%;
                /* Posisi vertikal ideal */
                left: 54%;
                /* Selaraskan posisi horizontal final */
                transform: translate(-50%, -50%) scale(0.5) !important;
                opacity: 0;
                pointer-events: none;
                transition: opacity 0.4s ease, transform 0.4s ease;
                margin: 0 !important;
            }

            .glass-card.show-form .interactive-avatar {
                opacity: 1;
                pointer-events: auto;
                left: 54% !important;
                /* Geser sedikit ke kanan untuk mencapai keseimbangan mutlak */
                top: 35% !important;
                /* Posisi vertikal ideal (tengah) */
                transform: translate(-50%, -50%) scale(0.65) !important;
                margin: 0 !important;
            }

            /* No need to override lottie wrapper/player size, we scale the container instead */
            .lottie-spin-wrapper,
            .lottie-spin-wrapper lottie-player {
                /* Inherit original 250px size from desktop */
            }

            /* Hide floating tags on mobile */
            .custom-tags-container {
                display: none !important;
            }

            /* Typography scaling */
            .card-title {
                font-size: 1.6rem;
                margin-bottom: 10px;
            }

            .welcome-text {
                font-size: 0.875rem;
                margin-bottom: 24px;
                line-height: 1.5;
            }

            .btn-ghost {
                padding: 10px 28px;
                font-size: 0.875rem;
                margin-bottom: 14px;
            }

            .glass-link {
                font-size: 0.8rem;
            }

            /* Form inputs */
            .glass-input {
                padding: 11px 16px;
                font-size: 0.9rem;
                border-radius: 10px;
            }

            .form-label {
                font-size: 0.8rem;
                margin-bottom: 6px;
            }

            .form-group {
                margin-bottom: 12px;
            }

            .btn-solid {
                font-size: 0.95rem;
                padding: 12px;
                border-radius: 10px;
            }

            /* Alert messages */
            .alert-error {
                font-size: 0.8rem;
                padding: 10px;
            }

            /* Loading overlay */
            .loading-overlay .logo-spinner-container {
                width: 100px;
                height: 100px;
            }

            .loading-overlay .loading-logo {
                width: 55px;
            }
        }

        /* ============================================ */
        /* RESPONSIVE - SMALL PHONE (max-width: 400px) */
        /* ============================================ */
        @media (max-width: 400px) {
            body {
                padding: 12px;
            }

            .glass-card {
                border-radius: 20px;
                max-width: 100%;
            }

            .card-logo-container {
                padding: 24px 20px 12px;
                box-sizing: border-box;
                width: 100%;
            }

            .card-logo-container img {
                width: 110px;
            }

            .card-form-container {
                padding: 24px 20px 28px;
                min-height: 280px;
                border-radius: 0 0 20px 20px;
            }

            .glass-card.show-form .card-form-container {
                border-radius: 20px;
            }

            .card-title {
                font-size: 1.35rem;
            }

            .welcome-text {
                font-size: 0.8rem;
                margin-bottom: 20px;
            }

            .btn-ghost {
                padding: 9px 24px;
                font-size: 0.8rem;
            }

            .glass-input {
                padding: 10px 14px;
                font-size: 0.85rem;
            }

            .btn-solid {
                font-size: 0.875rem;
                padding: 11px;
            }
        }

        /* Lottie Avatar Container */
        .interactive-avatar {
            position: absolute;
            width: 300px;
            height: 300px;
            top: 50%;
            left: 50%;
            transform: translate(calc(-50% + 20px), -50%) scale(0.95);
            opacity: 0;
            pointer-events: none;
            transition: all 0.5s cubic-bezier(0.16, 1, 0.3, 1);
            z-index: 10;
            display: flex;
            justify-content: center;
            align-items: center;
            perspective: 800px;
        }

        .glass-card.show-form #mainLogoImg {
            opacity: 0 !important;
            transform: scale(0.8) !important;
            visibility: hidden;
        }

        .glass-card.show-form .interactive-avatar {
            opacity: 1;
            transform: translate(calc(-50% + 20px), -50%) scale(1.05);
            pointer-events: all;
        }

        /* Container for Lottie Image */
        .avatar-3d-wrapper {
            position: relative;
            width: 300px;
            height: 300px;
            background: transparent;
            animation: float3D 6s ease-in-out infinite;
        }

        .interactive-avatar:hover .avatar-3d-wrapper {
            transform: scale(1.05);
            transition: transform 0.5s ease;
        }

        @keyframes float3D {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        /* Custom Floating Tags */
        .custom-tags-container {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none;
            z-index: 10;
            transition: opacity 0.5s ease, transform 0.5s ease;
        }

        .interactive-avatar.hide-eyes .custom-tags-container {
            opacity: 0;
            transform: scale(0.8);
        }

        .custom-tag {
            position: absolute;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 700;
            color: #fff;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            animation: floatTag 3s ease-in-out infinite alternate;
            letter-spacing: 0.5px;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .tag-username {
            top: 25%;
            left: 5%;
            background: linear-gradient(135deg, #0f172a, #1e293b);
            animation-delay: 0s;
        }

        .tag-password {
            top: 45%;
            left: -5%;
            background: linear-gradient(135deg, #0f172a, #1e293b);
            animation-delay: -1s;
        }

        .tag-login {
            top: 60%;
            right: 0%;
            background: linear-gradient(135deg, #0284c7, #0369a1);
            animation-delay: -0.5s;
        }

        .tag-logout {
            top: 35%;
            right: 5%;
            background: linear-gradient(135deg, #0284c7, #0369a1);
            animation-delay: -1.5s;
        }

        @keyframes floatTag {
            0% {
                transform: translate3d(0, 0, 0) scale(1);
            }

            100% {
                transform: translate3d(0, -10px, 0) scale(1.05);
            }
        }

        /* Password Toggle Custom */
        .password-input-container {
            position: relative;
            width: 100%;
        }

        .password-input-container input {
            padding-right: 45px !important;
            width: 100%;
            box-sizing: border-box;
        }

        .password-toggle-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.6);
            font-size: 1.3rem;
            cursor: pointer;
            transition: all 0.2s ease;
            z-index: 10;
        }

        .password-toggle-icon:hover {
            color: #ffffff;
        }
    </style>
</head>

<body>

    <div class="bg-shape shape1"></div>
    <div class="bg-shape shape2"></div>

    <div class="glass-card" id="mainCard">

        <!-- LEFT SIDE (Dynamic Panels) -->
        <div class="card-form-container" id="formPanelContainer">

            <!-- WELCOME PANEL -->
            <div class="panel-welcome" id="panelWelcome">
                <div class="card-title">Area Pengurus</div>
                <p class="welcome-text">
                    Sistem Informasi Manajemen<br>Koperasi Aman Simpanan Untuk Rakyat.
                </p>
                <button type="button" class="btn-ghost" id="btnShowForm">Sign In</button>
                <br>
                <a href="<?= BASEURL ?>/auth/index" class="btn-switch switch-page-link"><i
                        class='bx bx-user-circle'></i> Login sebagai
                    Anggota</a>
            </div>

            <!-- FORM PANEL -->
            <div class="panel-form" id="panelForm"
                style="display: none; opacity: 0; transform: translateY(-50%) scale(0.95); pointer-events: none;">
                <div class="card-title" style="font-size: 1.8rem; margin-bottom: 20px;">Otentikasi Admin</div>

                <?php if (isset($error)): ?>
                    <div class="alert-error">
                        <i class='bx bx-error-circle'></i> <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <form method="POST" autocomplete="off">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label class="form-label">Username / NIK Admin</label>
                        <input type="text" name="username" class="glass-input" required autocomplete="username"
                            autocapitalize="off" spellcheck="false"
                            placeholder="Masukkan username admin">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password Keamanan</label>
                        <div class="password-input-container">
                            <input type="password" name="pin" class="glass-input" required autocomplete="current-password"
                                placeholder="Masukkan password">
                            <i class='bx bx-hide password-toggle-icon' title="Tampilkan Password"></i>
                        </div>
                    </div>
                    <button type="submit" class="btn-solid">Akses Dashboard</button>
                </form>

                <a href="#" class="glass-link" id="btnBackWelcome" style="margin-top: 20px;"><i
                        class='bx bx-arrow-back'></i> Batal</a>
            </div>

        </div>

        <!-- RIGHT SIDE (Static Logo & Interactive Avatar) -->
        <div class="card-logo-container" id="logoPanel">
            <img src="<?= BASEURL ?>/assets/images/logokasur.png" alt="Logo KASUR" id="mainLogoImg">

            <div class="interactive-avatar" id="interactiveAvatar">
                <div class="avatar-3d-wrapper" id="lottieSpinWrapper">
                    <lottie-player id="lottiePlayer" src="<?= BASEURL ?>/assets/js/lottie_auth.json"
                        background="transparent" speed="1" style="width: 300px; height: 300px;" loop autoplay>
                    </lottie-player>
                </div>
            </div>
        </div>

    </div>

    <!-- COPYRIGHT FOOTER -->
    <div class="card-copyright">
        &copy; <?= date('Y') ?> Yayan Zebua. All Rights Reserved.
    </div>

    <div class="loading-overlay" id="loadingOverlay">
        <div class="logo-spinner-container">
            <div class="circular-spinner"></div>
            <img src="<?= BASEURL ?>/assets/images/logokasur.png" alt="Loading" class="loading-logo">
        </div>
        <h3
            style="color: #ffffff; font-weight: 800; letter-spacing: 1px; margin-top: 20px; text-shadow: 0 2px 8px rgba(0,0,0,0.3);">
            Loading...</h3>
    </div>

    <script>
        // Transition Logic for Sign In sliding swap
        const btnShow = document.getElementById('btnShowForm');
        const btnBack = document.getElementById('btnBackWelcome');
        const mainCard = document.getElementById('mainCard');
        const pWelcome = document.getElementById('panelWelcome');
        const pForm = document.getElementById('panelForm');

        function isMobile() {
            return window.innerWidth <= 768;
        }

        function getTransformShow() {
            return isMobile() ? 'none' : 'translateY(-50%) scale(1)';
        }

        function getTransformHide() {
            return isMobile() ? 'scale(0.95)' : 'translateY(-50%) scale(0.95)';
        }

        function showForm() {
            // Trigger physical swap animation
            mainCard.classList.add('show-form');

            pWelcome.style.opacity = '0';
            pWelcome.style.pointerEvents = 'none';
            pWelcome.style.transform = getTransformHide();

            setTimeout(() => {
                pWelcome.style.display = 'none';
                pForm.style.display = 'block';
                setTimeout(() => {
                    pForm.style.opacity = '1';
                    pForm.style.pointerEvents = 'auto';
                    pForm.style.transform = getTransformShow();
                }, 50);
            }, isMobile() ? 200 : 400);
        }

        if (btnShow) {
            btnShow.addEventListener('click', showForm);
        }

        if (btnBack) {
            btnBack.addEventListener('click', (e) => {
                e.preventDefault();
                // Reverse physical swap
                mainCard.classList.remove('show-form');

                pForm.style.opacity = '0';
                pForm.style.pointerEvents = 'none';
                pForm.style.transform = getTransformHide();

                setTimeout(() => {
                    pForm.style.display = 'none';
                    pWelcome.style.display = 'block';
                    setTimeout(() => {
                        pWelcome.style.opacity = '1';
                        pWelcome.style.pointerEvents = 'auto';
                        pWelcome.style.transform = getTransformShow();
                    }, 50);
                }, isMobile() ? 200 : 400);
            });
        }

        // If login failed, show form immediately on page load
        <?php if (isset($error)): ?>
            document.addEventListener('DOMContentLoaded', () => {
                // Instantly swap without animation delay by applying classes directly
                mainCard.classList.add('show-form');
                mainCard.style.transition = 'none';
                document.querySelector('.card-form-container').style.transition = 'none';
                document.querySelector('.card-logo-container').style.transition = 'none';

                pWelcome.style.display = 'none';
                pForm.style.display = 'block';
                pForm.style.opacity = '1';
                pForm.style.transform = getTransformShow();
                pForm.style.pointerEvents = 'auto';

                // Restore transitions after initial render
                setTimeout(() => {
                    document.querySelector('.card-form-container').style.transition = '';
                    document.querySelector('.card-logo-container').style.transition = '';
                }, 100);
            });
        <?php endif; ?>

        // Form Submit Loading State
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                document.getElementById('loadingOverlay').classList.add('active');
                setTimeout(() => {
                    this.submit();
                }, 1500);
            });
        });

        // Smooth Page Transition to Member Page
        document.querySelectorAll('.switch-page-link').forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                const baseHref = this.href.split('?')[0];
                const href = baseHref + '?transition=1';

                // Sembunyikan konten teks saat ini
                pWelcome.style.opacity = '0';
                pWelcome.style.transform = getTransformHide();

                // Memicu animasi swap & morph color
                mainCard.classList.add('show-form');
                document.body.classList.add('morph-to-member');
                mainCard.classList.add('morph-to-member');

                // Tunggu animasi swap selesai sepenuhnya (0.8s), lalu langsung redirect
                setTimeout(() => {
                    window.location.href = href;
                }, 750);
            });
        });

        // Hapus parameter ?transition=1 dari URL agar jika di-refresh, animasi entrance tetap jalan
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.pathname);
        }

        // Avatar Interaction Logic
        const usernameInput = document.querySelector('input[name="nik"]') || document.querySelector('input[name="username"]');
        const passwordInput = document.querySelector('input[name="pin"]') || document.querySelector('input[name="password"]');
        const interactiveAvatar = document.getElementById('interactiveAvatar');
        const pupils = document.querySelectorAll('.pupil');
        const avatarHead = document.getElementById('avatarHeadGroup');

        if (usernameInput) {
            usernameInput.addEventListener('focus', () => {
                interactiveAvatar.classList.remove('hide-eyes');
                interactiveAvatar.classList.add('typing');
            });
            usernameInput.addEventListener('blur', () => {
                interactiveAvatar.classList.remove('typing');
                pupils.forEach(p => p.style.transform = `translateX(0px) translateY(0px)`);
                if (avatarHead) avatarHead.style.transform = `rotateY(0deg)`;
            });
            usernameInput.addEventListener('input', (e) => {
                const len = Math.min(e.target.value.length, 15);
                const moveX = (len / 15) * 8 - 4; // -4px to 4px
                pupils.forEach(p => p.style.transform = `translateX(${moveX}px) translateY(1px)`);
                if (avatarHead) avatarHead.style.transform = `rotateY(${moveX}deg)`;
            });
        }

        const lottiePlayer = document.getElementById('lottiePlayer');
        if (lottiePlayer) {
            // Immediate in-memory offline load for zero-signal / offline presentation
            const loadOfflineLottie = () => {
                if (window.LOTTIE_AUTH_DATA && typeof lottiePlayer.load === 'function') {
                    try { lottiePlayer.load(window.LOTTIE_AUTH_DATA); } catch(e) {}
                }
            };
            if (typeof lottiePlayer.load === 'function') {
                loadOfflineLottie();
            } else {
                lottiePlayer.addEventListener('ready', loadOfflineLottie);
            }
        }

        if (passwordInput) {
            passwordInput.addEventListener('focus', () => {
                interactiveAvatar.classList.remove('typing');
                interactiveAvatar.classList.add('hide-eyes');
                if (lottiePlayer && lottiePlayer.pause) lottiePlayer.pause();
            });
            passwordInput.addEventListener('blur', () => {
                interactiveAvatar.classList.remove('hide-eyes');
                if (lottiePlayer && lottiePlayer.play) lottiePlayer.play();
            });
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.password-toggle-icon').forEach(icon => {
                icon.addEventListener('click', function () {
                    const input = this.previousElementSibling;
                    if (input.type === 'password') {
                        input.type = 'text';
                        this.classList.remove('bx-hide');
                        this.classList.add('bx-show');
                        this.style.color = 'var(--primary-color)';
                    } else {
                        input.type = 'password';
                        this.classList.remove('bx-show');
                        this.classList.add('bx-hide');
                        this.style.color = '';
                    }
                });
            });
        });
    </script>
</body>

</html>
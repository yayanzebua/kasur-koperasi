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
    <title>KASUR - Login Anggota</title>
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
            background: rgba(0, 121, 107, 0.25);
            z-index: 0;
            transition: background 0.6s ease;
        }

        body.morph-to-admin::before {
            background: rgba(46, 125, 50, 0.25);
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
            /* Diringankan */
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

        /* LEFT SIDE (Static Logo) - Initial width 55% */
        .card-logo-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 55%;
            height: 100%;
            background: transparent;
            z-index: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            background: transparent;
            transition: transform 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .card-logo-container img {
            width: 300px;
            filter: drop-shadow(0 15px 25px rgba(0, 0, 0, 0.05));
            transition: transform 0.4s ease, margin 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            margin-right: 80px;
            /* Shift left visually away from wave */
        }

        .card-logo-container img:hover {
            transform: scale(1.03);
        }

        @keyframes float3D {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-15px);
                filter: drop-shadow(0 25px 25px rgba(0, 0, 0, 0.15));
            }

            100% {
                transform: translateY(0px);
            }
        }

        .avatar-3d-wrapper {
            animation: float3D 6s ease-in-out infinite;
            filter: drop-shadow(0 15px 15px rgba(0, 0, 0, 0.1));
            will-change: transform;
        }

        /* RIGHT SIDE (Dynamic Form Container) - Initial width 45% */
        .card-form-container {
            position: absolute;
            top: 0;
            right: 0;
            width: 45%;
            height: 100%;
            background: #00796b;
            /* Deep Teal */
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

        /* The Wavy Edge Trick - Initially on Left pointing inwards */
        .card-form-container::before {
            content: '';
            position: absolute;
            top: -5%;
            left: 0%;
            transform: translateX(-50%);
            width: 50%;
            height: 65%;
            background: #00796b;
            border-radius: 40% 60% 70% 30% / 40% 50% 60% 50%;
            z-index: -1;
            transition: left 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55), background 0.6s ease;
        }

        .card-form-container::after {
            content: '';
            position: absolute;
            bottom: -5%;
            left: 0%;
            transform: translateX(-50%);
            width: 45%;
            height: 55%;
            background: #00796b;
            border-radius: 60% 40% 30% 70% / 50% 40% 60% 50%;
            z-index: -1;
            transition: left 0.8s cubic-bezier(0.68, -0.55, 0.265, 1.55), background 0.6s ease;
        }

        /* Morph Colors when switching to Admin */
        .glass-card.morph-to-admin .card-form-container,
        .glass-card.morph-to-admin .card-form-container::before,
        .glass-card.morph-to-admin .card-form-container::after {
            background: #2e7d32 !important;
        }

        /* SWAP ANIMATION (When .show-form is applied) */
        .glass-card.show-form .card-form-container {
            transform: translateX(-122.222%);
            /* Move left (55 / 45) */
        }

        .glass-card.show-form .card-logo-container {
            transform: translateX(81.818%);
            /* Move right (45 / 55) */
        }

        .glass-card.show-form .card-logo-container img {
            margin-right: 0px;
            margin-left: 80px;
            /* Shift right visually away from wave */
        }

        .glass-card.show-form .card-form-container::before,
        .glass-card.show-form .card-form-container::after {
            left: 100%;
            /* Wavy edge flips to the right side */
        }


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
            transition: all 0.3s ease;
            width: fit-content;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 20px;
        }

        .btn-ghost:hover {
            background: #ffffff;
            color: #00796b;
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
            color: #00796b;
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
            margin-bottom: 15px;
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
            transition: all 0.3s ease;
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
            color: #00796b;
            font-weight: bold;
            font-size: 1.1rem;
            border: none;
            border-radius: 12px;
            padding: 14px;
            width: 100%;
            cursor: pointer;
            transition: all 0.3s ease;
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
            margin-bottom: 15px;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .alert-success {
            background: rgba(255, 255, 255, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.7);
            color: #ffffff;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 15px;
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
        .panel-form,
        .panel-register {
            transition: opacity 0.4s ease, transform 0.4s ease;
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: calc(100% - 80px);
        }

        /* If transition from admin, animate text fade in */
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
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.55);
            z-index: 10000;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            visibility: hidden;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .loading-overlay.active {
            visibility: visible;
            opacity: 1;
        }

        /* 6-Digit Gateway Modal */
        .gateway-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.55);
            /* backdrop-filter dihapus agar animasi tidak berat/nge-lag */
            z-index: 10000;
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s ease;
        }

        .gateway-modal.active {
            opacity: 1;
            pointer-events: all;
        }

        .gateway-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 40px;
            width: 90%;
            max-width: 420px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            transform: scale(0.95) translateY(15px);
            transition: transform 0.4s cubic-bezier(0.16, 1, 0.3, 1), background 0.4s ease, box-shadow 0.4s ease;
            position: relative;
        }

        .gateway-modal.active .gateway-card {
            transform: scale(1) translateY(0);
        }

        .gateway-card.success-mode {
            background: #f4fbf4;
            box-shadow: 0 25px 45px rgba(46, 125, 50, 0.15);
            transform: scale(1.02);
        }

        .gateway-close {
            position: absolute;
            top: 15px;
            right: 15px;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #888;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .gateway-close:hover {
            color: #d32f2f;
        }

        .gateway-icon {
            font-size: 3.5rem;
            color: #2e7d32;
            margin-bottom: 15px;
            text-shadow: 0 5px 15px rgba(46, 125, 50, 0.3);
        }

        .gateway-card h3 {
            margin: 0 0 10px 0;
            color: #2c3e50;
            font-size: 1.5rem;
            font-weight: 800;
        }

        .gateway-card p {
            color: #666;
            font-size: 0.95rem;
            margin-bottom: 25px;
            line-height: 1.5;
        }

        .gateway-action-area {
            position: relative;
            height: 65px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 15px;
        }

        .pin-inputs {
            display: flex;
            gap: 10px;
            justify-content: center;
            position: absolute;
            width: 100%;
            transition: opacity 0.3s ease, transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .pin-inputs.hidden {
            opacity: 0;
            transform: scale(0.5);
            pointer-events: none;
        }

        .pin-box {
            width: 45px;
            height: 55px;
            border-radius: 12px;
            border: 2px solid #ddd;
            background: #fff;
            font-size: 1.8rem;
            text-align: center;
            font-weight: 800;
            color: #2e7d32;
            transition: all 0.3s ease;
            box-shadow: inset 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .pin-box:focus {
            border-color: #2e7d32;
            outline: none;
            box-shadow: 0 0 15px rgba(46, 125, 50, 0.25);
            transform: translateY(-3px);
        }

        /* Success Checking Box */
        .success-box-container {
            position: absolute;
            display: flex;
            justify-content: center;
            align-items: center;
            width: 100%;
            pointer-events: none;
        }

        .success-box {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 2rem;
            color: #2e7d32;
            opacity: 0;
            transform: scale(0);
            transition: opacity 0.5s cubic-bezier(0.34, 1.56, 0.64, 1), transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .success-box.active {
            opacity: 1;
            transform: scale(1);
        }

        .success-box.checked {
            background: #2e7d32;
            color: #fff;
            transform: scale(1.2);
            animation: successPulse 1.5s infinite cubic-bezier(0.66, 0, 0, 1);
        }

        @keyframes successPulse {
            0% {
                box-shadow: 0 0 0 0 rgba(46, 125, 50, 0.7);
            }

            70% {
                box-shadow: 0 0 0 25px rgba(46, 125, 50, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(46, 125, 50, 0);
            }
        }

        .success-box.checked i {
            animation: iconPop 0.5s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
        }

        @keyframes iconPop {
            0% {
                transform: scale(0);
                opacity: 0;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .gateway-error {
            color: #d32f2f;
            font-size: 0.9rem;
            font-weight: bold;
            opacity: 0;
            transition: opacity 0.3s ease;
            height: 20px;
            margin-bottom: 10px;
        }

        .gateway-card.shake {
            animation: shakeError 0.4s ease-in-out;
        }

        @keyframes shakeError {

            0%,
            100% {
                transform: translateX(0);
            }

            20% {
                transform: translateX(-12px);
            }

            40% {
                transform: translateX(12px);
            }

            60% {
                transform: translateX(-12px);
            }

            80% {
                transform: translateX(12px);
            }
        }

        .pin-box.error {
            border-color: #d32f2f;
            color: #d32f2f;
            background: #ffebee;
        }

        .spinner {
            width: 60px;
            height: 60px;
            border: 5px solid rgba(0, 121, 107, 0.2);
            border-top: 5px solid #00796b;
            border-radius: 50%;
            animation: spin 1s cubic-bezier(0.55, 0.15, 0.45, 0.85) infinite;
            margin-bottom: 20px;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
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

            /* Panel positioning - use relative flow instead of absolute */
            .panel-welcome,
            .panel-form,
            .panel-register {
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


            /* Override the show-form swap animation - no translateX on mobile */
            .glass-card.show-form .card-form-container {
                transform: none !important;
            }

            .glass-card.show-form .card-logo-container {
                transform: none !important;
            }

            /* Hide main logo when form is shown */
            .glass-card.show-form .card-logo-container img {
                opacity: 0 !important;
                transform: translate(-50%, -50%) scale(0.8) !important;
                visibility: hidden;
            }

            /* Lottie avatar adjustments for mobile */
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

            /* Hide floating tags on mobile - too cluttered */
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

            /* Gateway Modal adjustments */
            .gateway-card {
                padding: 28px 20px;
                width: 92%;
                max-width: 380px;
                border-radius: 16px;
            }

            .gateway-card h3 {
                font-size: 1.25rem;
            }

            .gateway-card p {
                font-size: 0.85rem;
            }

            .gateway-icon {
                font-size: 2.8rem;
                margin-bottom: 10px;
            }

            .pin-box {
                width: 40px;
                height: 48px;
                font-size: 1.5rem;
                border-radius: 10px;
            }

            .pin-inputs {
                gap: 6px;
            }

            /* Alert messages */
            .alert-error,
            .alert-success {
                font-size: 0.8rem;
                padding: 10px;
            }

            /* Loading overlay */
            .loading-overlay .gateway-card {
                width: 85%;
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

            .pin-box {
                width: 36px;
                height: 44px;
                font-size: 1.3rem;
                border-radius: 8px;
            }

            .pin-inputs {
                gap: 4px;
            }

            .gateway-card {
                padding: 24px 16px;
            }

            .gateway-card h3 {
                font-size: 1.1rem;
            }

            .gateway-icon {
                font-size: 2.4rem;
            }
        }

        /* Lottie Avatar Container */
        .interactive-avatar {
            position: absolute;
            width: 300px;
            height: 300px;
            top: 50%;
            left: 50%;
            transform: translate(calc(-50% - 20px), -50%) scale(0.95);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.5s cubic-bezier(0.34, 1.56, 0.64, 1), transform 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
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

        .interactive-avatar.hide-eyes .avatar-3d-wrapper {
            filter: brightness(0.85);
            transform: scale(0.95);
            transition: all 0.4s ease;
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

        /* Hide tags when character spins */
        .interactive-avatar.hide-eyes .custom-tags-container {
            opacity: 0;
            transform: scale(0.8);
        }

        .custom-tag {
            position: absolute;
            padding: 6px 16px;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 700;
            color: #fff;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            animation: floatTag 4s ease-in-out infinite alternate;
            letter-spacing: 0.5px;
            z-index: 20;
            text-transform: uppercase;
        }

        .tag-username {
            top: 15%;
            left: -10%;
            background: rgba(15, 23, 42, 0.6);
            animation-delay: 0s;
        }

        .tag-password {
            top: 75%;
            left: -5%;
            background: rgba(2, 132, 199, 0.6);
            animation-delay: -1.2s;
        }

        .tag-login {
            top: 80%;
            right: -10%;
            background: rgba(15, 23, 42, 0.6);
            animation-delay: -0.6s;
        }

        .tag-logout {
            top: 20%;
            right: -5%;
            background: rgba(2, 132, 199, 0.6);
            animation-delay: -1.8s;
        }

        @keyframes floatTag {
            0% {
                transform: translate3d(0, 0, 20px) scale(1);
            }

            100% {
                transform: translate3d(0, -15px, 30px) scale(1.05);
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

        <!-- LEFT SIDE (Static Logo & Interactive Avatar) -->
        <div class="card-logo-container" id="logoPanel">
            <img src="<?= BASEURL ?>/assets/images/logokasur.png" alt="Logo KASUR" id="mainLogoImg">

            <!-- Interactive Avatar (Illustration) -->
            <div class="interactive-avatar" id="interactiveAvatar">
                <!-- Wrapper for Vector Illustration -->
                <div class="avatar-3d-wrapper" id="lottieSpinWrapper">
                    <lottie-player id="lottiePlayer" src="<?= BASEURL ?>/assets/js/lottie_auth.json"
                        background="transparent" speed="1" style="width: 300px; height: 300px;" loop autoplay>
                    </lottie-player>
                </div>
            </div>
        </div>

        <!-- RIGHT SIDE (Dynamic Panels) -->
        <div class="card-form-container" id="formPanelContainer">

            <!-- WELCOME PANEL -->
            <div class="panel-welcome" id="panelWelcome">
                <div class="card-title">Selamat Datang</div>
                <p class="welcome-text">
                    Sistem Informasi Manajemen<br>Koperasi Aman Simpanan Untuk Rakyat.
                </p>
                <button type="button" class="btn-ghost" id="btnShowForm">Sign In</button>
                <br>
                <?php if ($is_first_user): ?>
                    <a href="#" class="glass-link" id="btnShowRegister" style="margin-bottom: 10px;"><i
                            class='bx bx-user-plus'></i> Registrasi Anggota Pertama</a><br>
                <?php endif; ?>
                <a href="<?= BASEURL ?>/auth/adminLogin" class="btn-switch switch-page-link"><i
                        class='bx bx-shield-quarter'></i> Login
                    sebagai Pengurus</a>
            </div>

            <!-- FORM LOGIN PANEL -->
            <div class="panel-form" id="panelForm"
                style="display: none; opacity: 0; transform: translateY(-50%) scale(0.95); pointer-events: none;">
                <div class="card-title" style="font-size: 1.8rem; margin-bottom: 20px;">Otentikasi Anggota</div>

                <?php if (isset($error)): ?>
                    <div class="alert-error"><i class='bx bx-error-circle'></i> <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
                <?php if (isset($success)): ?>
                    <div class="alert-success"><i class='bx bx-check-circle'></i> <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>

                <form method="POST">
                    <?= csrf_field() ?>
                    <div class="form-group">
                        <label class="form-label">Nomor Anggota / NIK</label>
                        <input type="text" name="no_anggota" class="glass-input" required autocomplete="username"
                            autocapitalize="off" spellcheck="false"
                            placeholder="Contoh: 20261009001 atau 16 digit NIK">
                    </div>
                    <div class="form-group">
                        <label class="form-label">PIN Keamanan</label>
                        <div class="password-input-container">
                            <input type="password" name="pin" class="glass-input" required autocomplete="current-password" placeholder="******">
                            <i class='bx bx-hide password-toggle-icon' title="Tampilkan Password"></i>
                        </div>
                    </div>
                    <button type="submit" class="btn-solid">Akses Dashboard</button>
                </form>

                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 20px;">
                    <a href="#" class="glass-link" id="btnBackWelcome"><i class='bx bx-arrow-back'></i> Batal</a>
                    <a href="#" class="glass-link" id="btnHelpLogin" style="font-size: 0.85rem;"><i class='bx bx-help-circle'></i> Lupa PIN / Bantuan?</a>
                </div>
            </div>

            <!-- FORM REGISTER PANEL -->
            <?php if ($is_first_user): ?>
                <div class="panel-register" id="panelRegister"
                    style="display: none; opacity: 0; transform: translateY(-50%) scale(0.95); pointer-events: none;">
                    <div class="card-title" style="font-size: 1.6rem; margin-bottom: 15px;">Daftar Anggota</div>

                    <form method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="register" value="1">
                        <div class="form-group">
                            <label class="form-label">Nomor Anggota</label>
                            <input type="text" name="no_anggota" class="glass-input" required placeholder="KSR-0001">
                        </div>
                        <div class="form-group">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" class="glass-input" required placeholder="John Doe">
                        </div>
                        <div class="form-group">
                            <label class="form-label">PIN Keamanan</label>
                            <div class="password-input-container">
                                <input type="password" name="pin" class="glass-input" required placeholder="******">
                                <i class='bx bx-hide password-toggle-icon' title="Tampilkan Password"></i>
                            </div>
                        </div>
                        <button type="submit" class="btn-solid">Daftar Sekarang</button>
                    </form>

                    <a href="#" class="glass-link" id="btnBackWelcomeFromReg" style="margin-top: 15px;"><i
                            class='bx bx-arrow-back'></i> Kembali</a>
                </div>
            <?php endif; ?>

        </div>

    </div>

    <!-- COPYRIGHT FOOTER -->
    <div class="card-copyright">
        &copy; <?= date('Y') ?> Yayan Zebua. All Rights Reserved.
    </div>

    <div class="loading-overlay" id="loadingOverlay">
        <div class="gateway-card" style="transform: scale(1) translateY(0); pointer-events: all;">
            <div style="position: relative; margin-bottom: 20px; display: flex; justify-content: center;">
                <div class="success-box active"
                    style="position: relative; transform: scale(1); opacity: 1; display: flex; align-items: center; justify-content: center;">
                    <i class='bx bx-loader-alt bx-spin'></i>
                </div>
            </div>
            <h3 style="color: #2c3e50; font-size: 1.5rem; margin-bottom: 10px;">Otentikasi...</h3>
            <p style="color: #666; font-size: 0.95rem;">Mohon tunggu, sedang memverifikasi data Anda.</p>
        </div>
    </div>

    <!-- Modal Konfirmasi Beralih ke Portal Pengurus -->
    <div class="gateway-modal" id="adminGatewayModal">
        <div class="gateway-card" id="gatewayCard">
            <button type="button" class="gateway-close" id="closeGateway"><i class='bx bx-x'></i></button>
            <i class='bx bx-shield-quarter gateway-icon'></i>
            <h3>Portal Pengurus</h3>
            <p>Anda akan dialihkan ke halaman otentikasi khusus Pengurus / Admin Koperasi KASUR.</p>

            <div class="gateway-action-area" style="height: auto; flex-direction: column; gap: 10px; margin-bottom: 0;">
                <button type="button" id="btnProceedAdmin" class="btn-solid" style="background: #2e7d32; color: #fff; margin-top: 0;">
                    Lanjutkan ke Login Pengurus
                </button>
                <div class="success-box" id="successBox" style="display: none; margin: 10px auto;">
                    <i class='bx bx-loader-alt bx-spin' id="successIcon"></i>
                </div>
            </div>
        </div>
    </div>

    <script src="<?= BASEURL ?>/assets/vendor/sweetalert2/dist/sweetalert2.all.min.js"></script>
    <script>
        // Transition Logic for Sign In sliding swap
        const btnShow = document.getElementById('btnShowForm');
        const btnBack = document.getElementById('btnBackWelcome');
        const btnShowReg = document.getElementById('btnShowRegister');
        const btnBackReg = document.getElementById('btnBackWelcomeFromReg');

        const mainCard = document.getElementById('mainCard');
        const pWelcome = document.getElementById('panelWelcome');
        const pForm = document.getElementById('panelForm');
        const pReg = document.getElementById('panelRegister');

        function isMobile() {
            return window.innerWidth <= 768;
        }

        function getTransformShow() {
            return isMobile() ? 'none' : 'translateY(-50%) scale(1)';
        }

        function getTransformHide() {
            return isMobile() ? 'scale(0.95)' : 'translateY(-50%) scale(0.95)';
        }

        function slideToForm(targetPanel) {
            // Trigger physical swap animation
            mainCard.classList.add('show-form');

            pWelcome.style.opacity = '0';
            pWelcome.style.pointerEvents = 'none';
            pWelcome.style.transform = getTransformHide();

            setTimeout(() => {
                pWelcome.style.display = 'none';
                targetPanel.style.display = 'block';
                setTimeout(() => {
                    targetPanel.style.opacity = '1';
                    targetPanel.style.pointerEvents = 'auto';
                    targetPanel.style.transform = getTransformShow();
                }, 50);
            }, isMobile() ? 200 : 400);
        }

        function slideToWelcome(currentPanel) {
            // Reverse physical swap
            mainCard.classList.remove('show-form');

            currentPanel.style.opacity = '0';
            currentPanel.style.pointerEvents = 'none';
            currentPanel.style.transform = getTransformHide();

            setTimeout(() => {
                currentPanel.style.display = 'none';
                pWelcome.style.display = 'block';
                setTimeout(() => {
                    pWelcome.style.opacity = '1';
                    pWelcome.style.pointerEvents = 'auto';
                    pWelcome.style.transform = getTransformShow();
                }, 50);
            }, isMobile() ? 200 : 400);
        }

        if (btnShow) { btnShow.addEventListener('click', () => slideToForm(pForm)); }
        if (btnBack) { btnBack.addEventListener('click', (e) => { e.preventDefault(); slideToWelcome(pForm); }); }
        const btnHelpLogin = document.getElementById('btnHelpLogin');
        if (btnHelpLogin) {
            btnHelpLogin.addEventListener('click', (e) => {
                e.preventDefault();
                Swal.fire({
                    icon: 'info',
                    title: 'Bantuan Akses Anggota',
                    html: '<div style="text-align:left;font-size:0.9rem;color:#475569;line-height:1.6;">' +
                          '<p style="margin-bottom:8px;"><b>Belum terdaftar?</b> Silakan hubungi Pengurus / Admin Koperasi dengan membawa KTP untuk pendaftaran Nomor Anggota &amp; Simpanan Pokok.</p>' +
                          '<p style="margin-bottom:0;"><b>Lupa PIN?</b> Hubungi Pengurus untuk melakukan reset PIN ke default, lalu segera ganti PIN baru melalui menu <b>Profil Saya</b>.</p>' +
                          '</div>',
                    confirmButtonColor: '#00796b',
                    confirmButtonText: 'Mengerti'
                });
            });
        }

        if (btnShowReg) { btnShowReg.addEventListener('click', (e) => { e.preventDefault(); slideToForm(pReg); }); }
        if (btnBackReg) { btnBackReg.addEventListener('click', (e) => { e.preventDefault(); slideToWelcome(pReg); }); }

        // If login/register failed or succeeded, show form immediately on page load
        <?php if (isset($error) || isset($success)): ?>
            document.addEventListener('DOMContentLoaded', () => {
                // Determine which form to show based on $_POST
                const isRegister = <?php echo isset($_POST['register']) ? 'true' : 'false'; ?>;
                const activePanel = isRegister && pReg ? pReg : pForm;

                // Instantly swap without animation delay by applying classes directly
                mainCard.classList.add('show-form');
                mainCard.style.transition = 'none';
                document.querySelector('.card-form-container').style.transition = 'none';
                document.querySelector('.card-logo-container').style.transition = 'none';

                pWelcome.style.display = 'none';
                activePanel.style.display = 'block';
                activePanel.style.opacity = '1';
                activePanel.style.transform = getTransformShow();
                activePanel.style.pointerEvents = 'auto';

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

        // Portal Pengurus Transition Logic (Otentikasi sebenarnya dilakukan di server pada halaman adminLogin)
        const adminLink = document.querySelector('a.switch-page-link[href="<?= BASEURL ?>/auth/adminLogin"]');
        const gatewayModal = document.getElementById('adminGatewayModal');
        const closeGatewayBtn = document.getElementById('closeGateway');
        const gatewayCard = document.getElementById('gatewayCard');
        const btnProceedAdmin = document.getElementById('btnProceedAdmin');
        const successBox = document.getElementById('successBox');
        const successIcon = document.getElementById('successIcon');
        let targetAdminHref = '';

        if (adminLink) {
            adminLink.addEventListener('click', function (e) {
                e.preventDefault();
                targetAdminHref = this.href.split('?')[0] + '?transition=1';
                gatewayModal.classList.add('active');
            });
        }

        if (closeGatewayBtn) {
            closeGatewayBtn.addEventListener('click', () => {
                gatewayModal.classList.remove('active');
            });
        }

        if (btnProceedAdmin) {
            btnProceedAdmin.addEventListener('click', () => {
                btnProceedAdmin.style.display = 'none';
                successBox.style.display = 'flex';
                successBox.classList.add('active', 'checked');
                successIcon.className = 'bx bx-check';
                gatewayCard.classList.add('success-mode');
                gatewayCard.querySelector('h3').innerText = "Mengalihkan...";
                gatewayCard.querySelector('h3').style.color = "#2e7d32";
                gatewayCard.querySelector('p').innerText = "Membuka portal otentikasi pengurus.";

                setTimeout(() => {
                    gatewayModal.classList.remove('active');
                    pWelcome.style.opacity = '0';
                    pWelcome.style.transform = getTransformHide();
                    mainCard.classList.add('show-form');
                    document.body.classList.add('morph-to-admin');
                    mainCard.classList.add('morph-to-admin');

                    setTimeout(() => {
                        window.location.href = targetAdminHref;
                    }, 600);
                }, 500);
            });
        }

        // Hapus parameter ?transition=1 dari URL agar jika di-refresh, animasi entrance tetap jalan
        if (window.history.replaceState) {
            window.history.replaceState(null, null, window.location.pathname);
        }

        // Avatar Interaction Logic
        const noAnggotaInput = document.querySelector('input[name="no_anggota"]');
        const pinInput = document.querySelector('input[name="pin"]');
        const interactiveAvatar = document.getElementById('interactiveAvatar');
        const pupils = document.querySelectorAll('.pupil');
        const avatarHead = document.getElementById('avatarHeadGroup');

        if (noAnggotaInput) {
            noAnggotaInput.addEventListener('focus', () => {
                interactiveAvatar.classList.remove('hide-eyes');
                interactiveAvatar.classList.add('typing');
            });
            noAnggotaInput.addEventListener('blur', () => {
                interactiveAvatar.classList.remove('typing');
                pupils.forEach(p => p.style.transform = `translateX(0px) translateY(0px)`);
                if (avatarHead) avatarHead.style.transform = `rotateY(0deg)`;
            });
            noAnggotaInput.addEventListener('input', (e) => {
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

        if (pinInput) {
            pinInput.addEventListener('focus', () => {
                interactiveAvatar.classList.remove('typing');
                interactiveAvatar.classList.add('hide-eyes');
                // Pause typing animation
                if (lottiePlayer && lottiePlayer.pause) lottiePlayer.pause();
            });
            pinInput.addEventListener('blur', () => {
                interactiveAvatar.classList.remove('hide-eyes');
                // Resume typing animation
                if (lottiePlayer && lottiePlayer.play) lottiePlayer.play();
            });
        }

    </script>

    <?php if (isset($_GET['logout']) && $_GET['logout'] == 'success'): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    html: `
                <div style="margin-bottom: 20px;">
                    <img src="<?= BASEURL ?>/assets/images/logokasur.png" alt="KASUR" style="height: 60px;">
                </div>
                <h2 style="color: #0f172a; font-weight: 800; font-size: 1.5rem; margin-bottom: 10px;">Logout Berhasil!</h2>
                <p style="color: #64748b; font-size: 0.95rem;">Anda telah keluar dari sistem KASUR dengan aman.</p>
                <div style="margin-top: 20px; display: flex; justify-content: center;">
                    <div style="width: 50px; height: 50px; background: #10b981; border-radius: 50%; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);">
                        <i class='bx bx-check' style="color: white; font-size: 2rem;"></i>
                    </div>
                </div>
            `,
                    showConfirmButton: false,
                    timer: 2500,
                    timerProgressBar: true,
                    background: '#ffffff',
                    backdrop: 'rgba(0,0,0,0.4)',
                    customClass: {
                        popup: 'swal2-border-radius'
                    }
                });
                if (window.history.replaceState) {
                    window.history.replaceState(null, null, window.location.pathname);
                }
            });
        </script>
    <?php endif; ?>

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
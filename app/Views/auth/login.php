<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Login | MIS Absensi MTsN 4 Jombang</title>

    <link rel="shortcut icon" href="<?= base_url('assets/purple/images/FavIconLogoMtsn4.png') ?>" />

    <link rel="stylesheet" href="<?= base_url('assets/purple/vendors/mdi/css/materialdesignicons.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/purple/vendors/css/vendor.bundle.base.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/purple/css/style.css') ?>">

    <style>
        /* RESET & BACKGROUND */
        body {
            font-family: 'Ubuntu', sans-serif !important;
            background: linear-gradient(135deg, #1e5128 0%, #0a0a0a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden;
        }

        /* CARD GLASSMORPHISM */
        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 40px 30px;
            width: 100%;
            max-width: 400px;
            min-height: 550px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            text-align: center;
            color: #fff;
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
        }

        /* LOGO SEKOLAH */
        .logo-login {
            width: 90px;
            height: auto;
            margin: 0 auto 20px auto;
            filter: drop-shadow(0 0 15px rgba(255, 255, 255, 0.3));
            transition: transform 0.3s ease;
        }

        .logo-login:hover {
            transform: scale(1.05);
        }

        /* TEXT STYLING */
        .login-title {
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 5px;
            letter-spacing: 1px;
            color: #ffffff;
            text-transform: uppercase;
        }

        .login-subtitle {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 35px;
            font-weight: 300;
        }

        /* FORM INPUT STYLING */
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper input {
            width: 100%;
            padding: 14px 15px;
            background: rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            color: #fff;
            font-size: 1rem;
            outline: none;
            transition: all 0.3s ease;
        }

        .input-wrapper input:focus {
            border-color: #00f2ff;
            box-shadow: 0 0 15px rgba(0, 242, 255, 0.2);
            background: rgba(0, 0, 0, 0.6);
        }

        /* FLOATING LABEL */
        .input-wrapper label {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.5);
            pointer-events: none;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            background: transparent;
        }

        .input-wrapper input:focus~label,
        .input-wrapper input:not(:placeholder-shown)~label {
            top: -10px;
            left: 10px;
            font-size: 0.75rem;
            color: #00f2ff;
            background: #151515;
            padding: 0 5px;
            border-radius: 4px;
        }

        /* PASSWORD TOGGLE */
        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: rgba(255, 255, 255, 0.5);
            cursor: pointer;
            outline: none;
            z-index: 10;
        }

        .password-toggle:hover {
            color: #fff;
        }

        /* LOGIN BUTTON */
        .login-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(45deg, #1e5128, #4caf50);
            border: none;
            border-radius: 10px;
            color: #fff;
            font-weight: 700;
            font-size: 1rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            margin-top: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .login-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(76, 175, 80, 0.4);
            background: linear-gradient(45deg, #246331, #5cb860);
        }

        /* FOOTER FIX (FINAL) */
        .footer {
            background: transparent !important;
            border: none !important;
            margin-top: auto;
            padding: 20px 0 0 0;
            font-size: 0.75rem;
            color: rgba(255, 255, 255, 0.4) !important;
            border-top: 1px solid rgba(255, 255, 255, 0.1) !important;
            width: 100%;
            text-align: center;
        }

        /* ALERTS */
        .alert {
            font-size: 0.9rem;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 25px;
            text-align: left;
            display: flex;
            align-items: center;
        }

        .alert i {
            font-size: 1.2rem;
            margin-right: 10px;
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.2);
            border: 1px solid #dc3545;
            color: #ff8b94;
        }

        .alert-warning {
            background: rgba(255, 193, 7, 0.2);
            border: 1px solid #ffc107;
            color: #ffe69c;
        }
    </style>
</head>

<body>
    <div class="login-card">
        <div>
            <img src="<?= base_url('assets/purple/images/logo_sekolah.png') ?>" alt="Logo MTsN 4" class="logo-login">

            <div class="login-title">
                <img src="<?= base_url('assets/purple/images/logoMIS.svg') ?>" alt="Logo MIS-MATSAFOUR" style="width: 100%; max-width: 300px; height: auto;">
            </div>
            <div class="login-subtitle" style="margin-top: 5px; font-style: italic; opacity: 0.8; font-size: 0.8rem;">
                Smart Presence & Monitoring
            </div>
        </div>

        <?php if (session()->getFlashdata('error')) : ?>
            <div class="alert alert-danger">
                <i class="mdi mdi-alert-circle"></i>
                <span><?= session()->getFlashdata('error'); ?></span>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-warning">
                <i class="mdi mdi-check-circle"></i>
                <span><?= session()->getFlashdata('success'); ?></span>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('login/auth') ?>" method="post">
            <?= csrf_field(); ?>

            <div class="form-group">
                <div class="input-wrapper">
                    <input type="text" name="username" id="username" placeholder=" " required autofocus autocomplete="off">
                    <label for="username">Username / NIP</label>
                </div>
            </div>

            <div class="form-group">
                <div class="input-wrapper">
                    <input type="password" name="password" id="password" placeholder=" " required>
                    <label for="password">Kata Sandi</label>
                    <button type="button" class="password-toggle" id="passwordToggle">
                        <i class="mdi mdi-eye" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="login-btn">MASUK SEKARANG</button>
        </form>

        <a href="<?= base_url('ews') ?>" class="login-btn" style="background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); text-decoration: none; margin-top: 10px; display: flex; align-items: center; justify-content: center;">
            <i class="mdi mdi-monitor-dashboard me-2"></i> MONITORING EWS
        </a>

        <div class="footer">
            Developed by LemahTeles &copy; 2026 MTsN 4 Jombang
        </div>
    </div>

    <script src="<?= base_url('assets/purple/vendors/js/vendor.bundle.base.js') ?>"></script>

    <script>
        const passwordInput = document.getElementById('password');
        const passwordToggle = document.getElementById('passwordToggle');
        const eyeIcon = document.getElementById('eyeIcon');

        passwordToggle.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);

            if (type === 'password') {
                eyeIcon.classList.remove('mdi-eye-off');
                eyeIcon.classList.add('mdi-eye');
            } else {
                eyeIcon.classList.remove('mdi-eye');
                eyeIcon.classList.add('mdi-eye-off');
            }
        });
    </script>
</body>

</html>
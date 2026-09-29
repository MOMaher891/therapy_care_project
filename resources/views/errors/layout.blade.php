<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'تنبيه - عيادة ثيرابي كير')</title>
    
    <!-- Favicon Starfish Icon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23E07A5F'><path d='M12 2l2.6 6.3 6.8.5-5.2 4.4 1.6 6.7-5.8-3.6-5.8 3.6 1.6-6.7-5.2-4.4 6.8-.5L12 2z'/></svg>">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700;800;900&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Tajawal', system-ui, -apple-system, sans-serif;
            background-color: #0A1114;
            background-image: 
                radial-gradient(at 15% 15%, rgba(46, 107, 101, 0.25) 0px, transparent 55%),
                radial-gradient(at 85% 85%, rgba(224, 122, 95, 0.2) 0px, transparent 55%),
                radial-gradient(at 50% 50%, rgba(18, 31, 35, 0.8) 0px, transparent 100%);
            background-attachment: fixed;
            color: #E2E8F0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            overflow-x: hidden;
            position: relative;
        }

        .error-card {
            background: rgba(18, 31, 35, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(59, 122, 117, 0.3);
            border-radius: 28px;
            padding: 48px 40px;
            max-width: 580px;
            width: 100%;
            text-align: center;
            box-shadow: 0 25px 60px -15px rgba(0, 0, 0, 0.7), 0 0 40px rgba(46, 107, 101, 0.15);
            position: relative;
            z-index: 10;
            animation: fadeInScale 0.6s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeInScale {
            0% {
                opacity: 0;
                transform: scale(0.92) translateY(20px);
            }
            100% {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .error-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 18px;
            border-radius: 9999px;
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 24px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(8px);
        }

        .badge-403 {
            background: rgba(224, 122, 95, 0.2);
            color: #FFAA91;
            border-color: rgba(224, 122, 95, 0.4);
        }

        .badge-404 {
            background: rgba(59, 122, 117, 0.25);
            color: #5EEAD4;
            border-color: rgba(94, 234, 212, 0.4);
        }

        .badge-500 {
            background: rgba(239, 68, 68, 0.2);
            color: #FCA5A5;
            border-color: rgba(239, 68, 68, 0.4);
        }

        .badge-419 {
            background: rgba(245, 158, 11, 0.2);
            color: #FCD34D;
            border-color: rgba(245, 158, 11, 0.4);
        }

        .error-icon-box {
            width: 96px;
            height: 96px;
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            margin: 0 auto 24px auto;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
            position: relative;
        }

        .error-code {
            font-size: 64px;
            font-weight: 900;
            line-height: 1;
            letter-spacing: -0.04em;
            margin-bottom: 12px;
            background: linear-gradient(135deg, #FFFFFF 0%, #A7F3D0 50%, #5EEAD4 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .error-title {
            font-size: 24px;
            font-weight: 900;
            color: #FFFFFF;
            margin-bottom: 14px;
            line-height: 1.3;
        }

        .error-description {
            font-size: 15px;
            color: #94A3B8;
            line-height: 1.7;
            margin-bottom: 32px;
            max-width: 460px;
            margin-left: auto;
            margin-right: auto;
        }

        .error-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .btn-primary {
            background: linear-gradient(135deg, #2E6B65 0%, #3B7A75 100%);
            color: #FFFFFF;
            padding: 12px 26px;
            border-radius: 14px;
            font-weight: 800;
            font-size: 14px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid rgba(94, 234, 212, 0.3);
            box-shadow: 0 6px 20px rgba(46, 107, 101, 0.4);
            transition: all 0.25s ease;
            cursor: pointer;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 28px rgba(94, 234, 212, 0.35);
            border-color: #5EEAD4;
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.08);
            color: #E2E8F0;
            padding: 12px 22px;
            border-radius: 14px;
            font-weight: 700;
            font-size: 14px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(6px);
            transition: all 0.25s ease;
            cursor: pointer;
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.15);
            color: #FFFFFF;
            transform: translateY(-2px);
        }

        .footer-brand {
            margin-top: 36px;
            padding-top: 20px;
            border-top: 1px solid rgba(59, 122, 117, 0.18);
            font-size: 12px;
            color: #64748B;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .footer-brand strong {
            color: #5EEAD4;
        }
    </style>
</head>
<body>

    <!-- Ambient glowing orbs in background -->
    <div style="position: absolute; left: 10%; top: 15%; width: 280px; height: 280px; background: rgba(52, 211, 153, 0.12); border-radius: 9999px; filter: blur(60px); pointer-events: none;"></div>
    <div style="position: absolute; right: 10%; bottom: 15%; width: 280px; height: 280px; background: rgba(224, 122, 95, 0.12); border-radius: 9999px; filter: blur(60px); pointer-events: none;"></div>

    <div class="error-card">
        @yield('content')

        <div class="footer-brand">
            <span>✨ عيادة</span>
            <strong>ثيرابي كير Therapy Care</strong>
            <span>— منظومة الرعاية النفسية الذكية</span>
        </div>
    </div>

</body>
</html>

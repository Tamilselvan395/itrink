<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Health Mix — Launching {{ ($settings->launch_at ?? now())->format('j F Y') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('image/logo.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        [x-cloak] { display: none !important; }

        body {
            font-family: 'Fredoka', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            color: #ffffff;
            background: linear-gradient(135deg, #538311 0%, #543b1d 100%);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            overflow-x: hidden;
            position: relative;
        }

        .launch-main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 36px 16px;
            position: relative;
            z-index: 2;
        }

        .launch-card {
            width: 100%;
            max-width: 780px;
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(22px);
            -webkit-backdrop-filter: blur(22px);
            border: 1px solid rgba(255, 255, 255, 0.18);
            border-radius: 32px;
            padding: 40px 28px;
            text-align: center;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.35);
        }

        @media (min-width: 640px) {
            .launch-card {
                padding: 52px 48px;
            }
        }

        .logo-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, 0.96);
            padding: 10px 24px;
            border-radius: 9999px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.22);
            margin-bottom: 22px;
        }

        .logo-pill img {
            height: 44px;
            width: auto;
            display: block;
        }

        .launch-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 7px 16px;
            border-radius: 9999px;
            background: rgba(163, 230, 53, 0.16);
            border: 1px solid rgba(163, 230, 53, 0.35);
            color: #d9f99d;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 18px;
        }

        .pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 9999px;
            background: #a3e635;
            box-shadow: 0 0 0 4px rgba(163, 230, 53, 0.25);
        }

        .launch-title {
            font-size: clamp(28px, 5vw, 48px);
            font-weight: 700;
            line-height: 1.12;
            letter-spacing: -0.02em;
            color: #ffffff;
            margin-bottom: 14px;
        }

        .launch-subtitle {
            font-size: 15px;
            line-height: 1.65;
            color: rgba(255, 255, 255, 0.84);
            max-width: 560px;
            margin: 0 auto 32px;
        }

        .countdown-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
            max-width: 620px;
            margin: 0 auto 32px;
        }

        @media (min-width: 640px) {
            .countdown-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
                gap: 16px;
            }
        }

        .time-box {
            background: rgba(255, 255, 255, 0.96);
            color: #1f241e;
            border-radius: 22px;
            padding: 20px 10px;
            box-shadow: 0 14px 30px rgba(0, 0, 0, 0.22);
            position: relative;
            overflow: hidden;
        }

        .time-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #538311, #84cc16);
        }

        .time-box.is-seconds::before {
            background: linear-gradient(90deg, #543b1d, #a16207);
        }

        .time-value {
            font-size: clamp(32px, 5vw, 48px);
            font-weight: 700;
            line-height: 1;
            font-variant-numeric: tabular-nums;
            color: #538311;
        }

        .time-box.is-seconds .time-value {
            color: #543b1d;
        }

        .time-label {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: #78716c;
            margin-top: 8px;
        }

        .trust-strip {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .trust-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: 9999px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.18);
            color: rgba(255, 255, 255, 0.94);
            font-size: 13px;
            font-weight: 500;
        }

        .trust-pill i {
            color: #bef264;
        }

        .launch-footer {
            padding: 18px 16px;
            text-align: center;
            font-size: 12px;
            color: rgba(255, 255, 255, 0.72);
            position: relative;
            z-index: 2;
        }

        .launch-footer a {
            color: #d9f99d;
            text-decoration: none;
            font-weight: 600;
        }

        .launch-footer a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    @php
        $targetIso = ($settings->launch_at ?? \Illuminate\Support\Carbon::create(2027, 1, 1, 0, 0, 0))->toIso8601String();
        $launchDateDisplay = ($settings->launch_at ?? \Illuminate\Support\Carbon::create(2027, 1, 1, 0, 0, 0))->format('j F Y \a\t g:i A');
    @endphp

    <main
        class="launch-main"
        x-data="{
            targetMs: new Date(@js($targetIso)).getTime(),
            days: '00',
            hours: '00',
            minutes: '00',
            seconds: '00',
            launched: false,
            timerId: null,
            tick() {
                const diff = this.targetMs - Date.now();
                if (diff <= 0) {
                    this.days = '00';
                    this.hours = '00';
                    this.minutes = '00';
                    this.seconds = '00';
                    if (!this.launched) {
                        this.launched = true;
                        clearInterval(this.timerId);
                        setTimeout(() => window.location.reload(), 800);
                    }
                    return;
                }
                const totalSec = Math.floor(diff / 1000);
                const d = Math.floor(totalSec / 86400);
                const h = Math.floor((totalSec % 86400) / 3600);
                const m = Math.floor((totalSec % 3600) / 60);
                const s = totalSec % 60;
                this.days = String(d).padStart(2, '0');
                this.hours = String(h).padStart(2, '0');
                this.minutes = String(m).padStart(2, '0');
                this.seconds = String(s).padStart(2, '0');
            },
            init() {
                this.tick();
                this.timerId = setInterval(() => this.tick(), 1000);
            }
        }"
    >
        <div class="launch-card">
            <div>
                <div class="logo-pill">
                    <img src="{{ \App\Models\Setting::logoUrl() }}" alt="{{ \App\Models\Setting::get('site_name', 'Health Mix') }}">
                </div>
            </div>

            <div>
                <div class="launch-badge">
                    <span class="pulse-dot"></span>
                    <span>Grand Launch &bull; {{ $launchDateDisplay }}</span>
                </div>
            </div>

            <h1 class="launch-title">
                {{ $settings->launch_title ?: 'Something Wholesome Is Sprouting' }}
            </h1>

            <p class="launch-subtitle">
                {{ $settings->launch_subtitle ?: 'Our traditional 18-grain sprouted Health Mix store officially opens on January 1, 2027 at 12:00 AM.' }}
            </p>

            <div class="countdown-grid">
                <div class="time-box">
                    <div class="time-value" x-text="days">00</div>
                    <div class="time-label">Days</div>
                </div>
                <div class="time-box">
                    <div class="time-value" x-text="hours">00</div>
                    <div class="time-label">Hours</div>
                </div>
                <div class="time-box">
                    <div class="time-value" x-text="minutes">00</div>
                    <div class="time-label">Minutes</div>
                </div>
                <div class="time-box is-seconds">
                    <div class="time-value" x-text="seconds">00</div>
                    <div class="time-label">Seconds</div>
                </div>
            </div>

            <div x-show="launched" x-cloak style="margin-bottom: 20px; font-size: 14px; font-weight: 700; color: #bef264;">
                <i class="fa-solid fa-circle-check"></i>
                <span>We are live! Opening store now...</span>
            </div>

            <div class="trust-strip">
                <div class="trust-pill">
                    <i class="fa-solid fa-wheat-awn"></i>
                    <span>18 Sprouted Grains</span>
                </div>
                <div class="trust-pill">
                    <i class="fa-solid fa-leaf"></i>
                    <span>Zero Added Sugar</span>
                </div>
                <div class="trust-pill">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>FSSAI Certified</span>
                </div>
            </div>
        </div>
    </main>

    <footer class="launch-footer">
        <span>&copy; {{ date('Y') }} {{ \App\Models\Setting::get('site_name', 'Health Mix') }}. All rights reserved.</span>
        <span style="margin: 0 8px;">&bull;</span>
        @php $launchEmail = \App\Models\Setting::get('contact_email', 'care@healthmix.com'); @endphp
        <a href="mailto:{{ $launchEmail }}">{{ $launchEmail }}</a>
    </footer>
</body>
</html>

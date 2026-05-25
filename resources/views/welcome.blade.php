<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Ascend') }}</title>
    <meta name="description" content="Ascend is a straightforward, zero-gimmick training facility built for real work." />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body { margin: 0; font-family: 'DM Sans', sans-serif; color: #111827; background: #f8fafc; }
        a { color: inherit; }
        .page { min-height: 100vh; background: linear-gradient(180deg, #ffffff 0%, #f8fafc 58%, #f3f4f6 100%); }
        .nav { position: sticky; top: 0; z-index: 20; border-bottom: 1px solid #e5e7eb; background: rgba(255,255,255,0.88); backdrop-filter: blur(16px); }
        .nav-inner { max-width: 1120px; height: 68px; margin: 0 auto; padding: 0 24px; display: flex; align-items: center; justify-content: space-between; gap: 20px; }
        .brand-logo { display: inline-flex; align-items: center; gap: 0; text-decoration: none; color: #111827; }
        .brand-logo-mark { color: #D4AF37; font-size: 28px; line-height: 1; }
        .brand-logo-text { font-size: 22px; font-weight: 800; letter-spacing: -0.02em; color: #111827; }
        .nav-actions { display: flex; align-items: center; gap: 10px; }
        .nav-link, .nav-button { min-height: 40px; display: inline-flex; align-items: center; justify-content: center; border-radius: 8px; padding: 0 16px; font-size: 14px; font-weight: 700; text-decoration: none; transition: all 160ms ease; }
        .nav-link { color: #374151; }
        .nav-link:hover { background: #f3f4f6; color: #111827; }
        .nav-button { background: #D4AF37; color: #111827; box-shadow: 0 8px 18px rgba(212, 175, 55, 0.24); }
        .nav-button:hover { background: #B8962E; transform: translateY(-1px); }
        .hero { max-width: 1120px; margin: 0 auto; padding: 84px 24px 72px; display: grid; grid-template-columns: minmax(0, 1.05fr) minmax(320px, 0.95fr); gap: 56px; align-items: center; }
        .eyebrow { display: inline-flex; align-items: center; gap: 8px; width: fit-content; border: 1px solid rgba(212,175,55,0.45); border-radius: 999px; background: #fffbeb; padding: 7px 13px; color: #8a6a12; font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; }
        .eyebrow::before { content: ""; width: 7px; height: 7px; border-radius: 999px; background: #D4AF37; }
        .hero h1 { max-width: 780px; margin: 22px 0 22px; font-family: 'Instrument Serif', Georgia, serif; font-size: clamp(44px, 6vw, 78px); font-weight: 400; line-height: 0.98; letter-spacing: -0.03em; color: #0f172a; }
        .hero p { max-width: 680px; margin: 0; color: #374151; font-size: 17px; line-height: 1.8; }
        .hero-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 34px; }
        .hero-button { min-height: 48px; display: inline-flex; align-items: center; justify-content: center; border-radius: 10px; padding: 0 22px; font-size: 15px; font-weight: 800; text-decoration: none; transition: all 160ms ease; }
        .hero-button.primary { background: #D4AF37; color: #111827; box-shadow: 0 12px 24px rgba(212, 175, 55, 0.28); }
        .hero-button.primary:hover { background: #B8962E; transform: translateY(-1px); }
        .hero-button.secondary { border: 1px solid #d1d5db; background: #ffffff; color: #111827; }
        .hero-button.secondary:hover { border-color: #9ca3af; background: #f9fafb; transform: translateY(-1px); }
        .training-panel { border: 1px solid #e5e7eb; border-radius: 20px; overflow: hidden; background: #111827; color: #f9fafb; box-shadow: 0 24px 54px rgba(17, 24, 39, 0.18); }
        .training-visual { min-height: 360px; display: grid; align-content: end; padding: 28px; background:
            linear-gradient(180deg, rgba(17,24,39,0.15), rgba(17,24,39,0.92)),
            radial-gradient(circle at 18% 22%, rgba(212,175,55,0.34), transparent 28%),
            repeating-linear-gradient(90deg, #1f2937 0 18px, #111827 18px 36px);
        }
        .panel-kicker { color: #D4AF37; font-size: 12px; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase; }
        .panel-title { margin-top: 8px; font-size: 28px; line-height: 1.05; font-weight: 800; letter-spacing: -0.03em; }
        .panel-copy { max-width: 320px; margin-top: 12px; color: #d1d5db; font-size: 14px; line-height: 1.7; }
        .values { max-width: 1120px; margin: 0 auto; padding: 0 24px 84px; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 18px; }
        .value-card { border: 1px solid #e5e7eb; border-radius: 14px; background: #ffffff; padding: 24px; box-shadow: 0 12px 30px rgba(15, 23, 42, 0.05); }
        .value-card h2 { margin: 0 0 8px; font-size: 16px; color: #111827; }
        .value-card p { margin: 0; color: #6b7280; font-size: 14px; line-height: 1.65; }
        .footer { border-top: 1px solid #e5e7eb; background: #ffffff; padding: 24px; }
        .footer-inner { max-width: 1120px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; gap: 16px; color: #6b7280; font-size: 13px; }

        @media (max-width: 900px) {
            .hero { grid-template-columns: 1fr; padding-top: 52px; gap: 34px; }
            .training-visual { min-height: 300px; }
            .values { grid-template-columns: 1fr; padding-bottom: 56px; }
        }

        @media (max-width: 560px) {
            .nav-inner { height: auto; padding: 16px 20px; align-items: flex-start; flex-direction: column; }
            .nav-actions, .nav-link, .nav-button, .hero-button { width: 100%; }
            .nav-actions { display: grid; grid-template-columns: 1fr 1fr; }
            .hero { padding: 42px 20px 52px; }
            .hero h1 { font-size: 43px; }
            .footer-inner { align-items: flex-start; flex-direction: column; }
        }
    </style>
</head>
<body>
    <div class="page">
        <nav class="nav">
            <div class="nav-inner">
                <a href="{{ url('/') }}" class="brand-logo" aria-label="Ascend home">
                    <span class="brand-logo-mark">⚡</span>
                    <span class="brand-logo-text">Ascend</span>
                </a>

                <div class="nav-actions">
                    <a href="{{ route('login') }}" class="nav-link">Log in</a>
                    @if(Route::has('register'))
                        <a href="{{ route('register') }}" class="nav-button">Register</a>
                    @endif
                </div>
            </div>
        </nav>

        <main>
            <section class="hero">
                <div>
                    <div class="eyebrow">Zero-gimmick training</div>
                    <h1>Drop the "I miss her" tag. She replaced you. Prove her wrong.</h1>
                    <p>
                        We are a straightforward, zero-gimmick training facility built for anyone ready to put in real work and move heavy iron. Whether you are training for a sport, hitting a new personal record, or just trying to clear your head after a bad day, we provide the weights and the community to make it happen. No influencers, no soft workouts, and no excuses. Everyone is welcome here, even if you are just using us for the ultimate villain arc.
                    </p>

                    <div class="hero-actions">
                        @if(Route::has('register'))
                            <a href="{{ route('register') }}" class="hero-button primary">Start your villain arc</a>
                        @endif
                        <a href="{{ route('login') }}" class="hero-button secondary">Member login</a>
                    </div>
                </div>

                <div class="training-panel" aria-label="Ascend training atmosphere">
                    <div class="training-visual">
                        <div class="panel-kicker">Heavy iron. Clear rules.</div>
                        <div class="panel-title">Show up, lift hard, leave better.</div>
                        <div class="panel-copy">Built for athletes, beginners, regulars, and anyone who needs the barbell to tell the truth.</div>
                    </div>
                </div>
            </section>

            <section class="values" aria-label="Ascend values">
                <div class="value-card">
                    <h2>Real Work</h2>
                    <p>Everything here points back to effort, consistency, and measurable progress.</p>
                </div>
                <div class="value-card">
                    <h2>Heavy Iron</h2>
                    <p>Train for strength, performance, confidence, or the kind of day only plates can fix.</p>
                </div>
                <div class="value-card">
                    <h2>No Excuses</h2>
                    <p>A clean space, solid equipment, and a community that respects the work.</p>
                </div>
            </section>
        </main>

        <footer class="footer">
            <div class="footer-inner">
                <a href="{{ url('/') }}" class="brand-logo" aria-label="Ascend home">
                    <span class="brand-logo-mark">⚡</span>
                    <span class="brand-logo-text">Ascend</span>
                </a>
                <span>© {{ date('Y') }} Ascend. Built for real work.</span>
            </div>
        </footer>
    </div>
</body>
</html>

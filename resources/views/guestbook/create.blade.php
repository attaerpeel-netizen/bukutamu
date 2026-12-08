<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Formulir pencatatan kunjungan tamu perusahaan. Lengkapi data kunjungan Anda sebelum bertemu dengan tim kami.">
    <title>Buku Tamu Perusahaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --forest: #244b43;
            --forest-light: #315d53;
            --ink: #263832;
            --muted: #718078;
            --paper: #fffefa;
            --sage: #eaf0e8;
            --ochre: #d7ae75;
        }

        body {
            min-height: 100vh;
            background:
                radial-gradient(ellipse at 12% 9%, rgb(220 231 219 / 75%), transparent 34rem),
                #f4f3ed;
            color: var(--ink);
        }

        .guestbook-card {
            display: grid;
            width: min(100%, 1160px);
            grid-template-columns: minmax(0, .88fr) minmax(0, 1.12fr);
            overflow: hidden;
            border: 1px solid rgb(48 76 63 / 11%);
            border-radius: 18px;
            background: var(--paper);
            box-shadow: 0 22px 60px rgb(36 57 47 / 10%);
        }

        .guestbook-heading {
            position: relative;
            overflow: hidden;
            display: flex;
            min-height: 100%;
            flex-direction: column;
            padding: 2.5rem;
            isolation: isolate;
            background: linear-gradient(148deg, #203f39, var(--forest-light));
            color: #fffefa;
        }

        .office-video-wrap {
            position: absolute;
            z-index: -2;
            inset: 0;
            overflow: hidden;
            background: #244b43;
        }

        .office-video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            opacity: .62;
        }

        .guestbook-heading::before {
            position: absolute;
            z-index: -1;
            inset: 0;
            background:
                linear-gradient(180deg, rgb(20 49 43 / 82%) 0%, rgb(32 66 57 / 43%) 43%, rgb(28 57 49 / 65%) 100%),
                linear-gradient(90deg, rgb(24 53 46 / 35%), transparent 90%);
            content: "";
            pointer-events: none;
        }

        .guestbook-heading::after {
            position: absolute;
            z-index: -1;
            top: -106px;
            right: -100px;
            width: 320px;
            height: 320px;
            border: 1px solid rgb(255 255 255 / 12%);
            border-radius: 50%;
            box-shadow: 0 0 0 26px rgb(255 255 255 / 4%), 0 0 0 54px rgb(255 255 255 / 3%);
            content: "";
            pointer-events: none;
        }

        .eyebrow {
            color: #e3c392;
            font-size: .73rem;
            font-weight: 700;
            letter-spacing: .13em;
        }

        .brand-lockup {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: .85rem;
        }

        .brand-mark {
            display: grid;
            width: 48px;
            height: 48px;
            flex: 0 0 48px;
            place-items: center;
            border: 1px solid rgb(255 255 255 / 28%);
            border-radius: 12px;
            background: rgb(255 255 255 / 10%);
            color: #f0d7ae;
        }

        .brand-mark svg {
            width: 29px;
            height: 29px;
        }

        .brand-name {
            color: rgb(255 254 250 / 90%);
            font-size: .9rem;
            font-weight: 600;
            letter-spacing: .015em;
        }

        .guestbook-heading p {
            color: rgb(255 254 250 / 75%) !important;
        }

        .welcome-copy {
            position: relative;
            z-index: 1;
            margin-top: 3.25rem;
            animation: welcome-in .85s cubic-bezier(.2, .7, .25, 1) both;
        }

        @keyframes welcome-in {
            from { opacity: 0; transform: translateY(16px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .feature-rotator {
            display: flex;
            min-height: 34px;
            align-items: center;
            justify-content: space-between;
            gap: .75rem;
            width: fit-content;
            max-width: 100%;
            margin-bottom: 1.15rem;
            padding: .38rem .55rem .38rem .8rem;
            border: 1px solid rgb(255 255 255 / 25%);
            border-radius: 999px;
            background: rgb(255 255 255 / 11%);
            color: #fffefa;
            font-size: .75rem;
            backdrop-filter: blur(8px);
        }

        .feature-message {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            min-width: 0;
            transition: opacity .22s ease, transform .22s ease;
        }

        .feature-message::before {
            width: 7px;
            height: 7px;
            flex: 0 0 7px;
            border-radius: 50%;
            background: #e3c392;
            content: "";
        }

        .feature-message.is-changing {
            opacity: 0;
            transform: translateY(5px);
        }

        .feature-pause {
            display: inline-grid;
            width: 25px;
            height: 25px;
            flex: 0 0 25px;
            place-items: center;
            border: 0;
            border-radius: 50%;
            background: rgb(255 255 255 / 12%);
            color: #fffefa;
            font-size: .7rem;
        }

        .feature-pause:hover,
        .feature-pause:focus-visible {
            background: rgb(255 255 255 / 24%);
            color: #fffefa;
        }

        .welcome-copy .eyebrow {
            margin-bottom: .85rem;
        }

        .welcome-copy h1 {
            max-width: 390px;
            font-size: clamp(2rem, 3.1vw, 2.65rem);
            font-weight: 600;
            letter-spacing: -.035em;
            line-height: 1.16;
        }

        .welcome-copy p {
            max-width: 370px;
            margin-top: 1rem;
            font-size: .98rem;
            line-height: 1.75;
        }

        .welcome-caption {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: .6rem;
            margin-top: auto;
            padding-top: 2rem;
            color: rgb(255 254 250 / 76%);
            font-size: .82rem;
        }

        .welcome-caption span:first-child {
            display: inline-block;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #d7ae75;
        }

        .guestbook-form {
            padding: 2.6rem 2.75rem;
        }

        .form-heading {
            margin-bottom: 1.4rem;
        }

        .form-heading h2 {
            margin-bottom: .4rem;
            color: #293d34;
            font-size: 1.25rem;
            font-weight: 650;
        }

        .form-heading p {
            margin-bottom: 0;
            color: var(--muted);
            font-size: .9rem;
        }

        .form-section-title {
            color: var(--forest);
            font-size: .9rem;
            font-weight: 700;
            letter-spacing: .025em;
        }

        .form-section-rule {
            height: 1px;
            margin: .65rem 0 1.15rem;
            background: #e9eee7;
        }

        .form-label {
            margin-bottom: .45rem;
            color: #35483e;
            font-weight: 600;
        }

        .form-control {
            min-height: 46px;
            border-color: #dce3db;
            border-radius: 8px;
            background-color: #fff;
        }

        textarea.form-control {
            min-height: 112px;
        }

        .form-control:focus {
            border-color: #739182;
            box-shadow: 0 0 0 .2rem rgb(49 93 83 / 13%);
        }

        .visit-time {
            border: 1px solid #dce7dc;
            border-radius: 10px;
            background: #f1f5ef;
        }

        .visit-time .form-control {
            border-color: #dfe8df;
            background-color: #f8faf6;
            color: #56675d;
        }

        .visit-note {
            color: var(--muted);
            font-size: .82rem;
        }

        .btn-submit {
            min-height: 50px;
            border: 0;
            border-radius: 8px;
            background: var(--forest);
            color: #fffefa;
            font-weight: 600;
            letter-spacing: .01em;
            transition: background-color .15s ease;
        }

        .btn-submit:hover,
        .btn-submit:focus-visible {
            background: #193b34;
            color: #fffefa;
        }

        @media (max-width: 991.98px) {
            .guestbook-card {
                width: min(100%, 760px);
                grid-template-columns: 1fr;
            }

            .guestbook-heading {
                min-height: 0;
                padding: 2rem 2.25rem 1.5rem;
            }

            .welcome-copy {
                margin-top: 1.8rem;
            }

            .welcome-copy h1 {
                max-width: 560px;
                font-size: 2rem;
            }

            .welcome-copy p {
                max-width: 560px;
            }

            .welcome-caption {
                margin-top: 1rem;
                padding-top: 0;
            }
        }

        @media (max-width: 575.98px) {
            main.container {
                padding-top: 1.5rem !important;
                padding-bottom: 1.5rem !important;
            }

            .guestbook-heading {
                padding: 1.5rem 1.4rem 1.25rem;
            }

            .welcome-copy {
                margin-top: 1.35rem;
            }

            .welcome-copy h1 {
                font-size: 1.75rem;
            }

            .guestbook-form {
                padding: 1.5rem 1.25rem;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            *,
            *::before,
            *::after {
                animation-duration: .01ms !important;
                animation-iteration-count: 1 !important;
                scroll-behavior: auto !important;
                transition-duration: .01ms !important;
            }
        }
    </style>
</head>
<body>
    <main class="container py-5">
        <section class="guestbook-card mx-auto">
            <aside class="guestbook-heading">
                <div class="office-video-wrap" aria-hidden="true">
                    <video
                        class="office-video"
                        autoplay
                        loop
                        muted
                        playsinline
                        preload="metadata"
                        poster="/videos/office-lobby-poster.jpg"
                        aria-label="Video animasi suasana lobi kantor"
                    >
                        <source src="/videos/office-lobby.mp4" type="video/mp4">
                    </video>
                </div>
                <div class="brand-lockup">
                    <div class="brand-mark" aria-hidden="true">
                        <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M7.5 33V14.5L20 7l12.5 7.5V33H7.5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                            <path d="M15 33V22h10v11M13 16h.01M20 16h.01M27 16h.01" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div class="brand-name">Buku Tamu Perusahaan</div>
                </div>
                <div class="welcome-copy">
                    <div class="feature-rotator" aria-live="polite" aria-atomic="true">
                        <span class="feature-message" id="featureMessage">Pencatatan kunjungan</span>
                        <button class="feature-pause" id="featurePause" type="button" aria-label="Jeda informasi" aria-pressed="false">Ⅱ</button>
                    </div>
                    <div class="eyebrow">SELAMAT DATANG</div>
                    <h1>Senang menyambut kunjungan Anda.</h1>
                    <p>Silakan isi informasi kunjungan agar tim kami dapat menyambut dan mengarahkan Anda dengan baik.</p>
                </div>
                <div class="welcome-caption"><span></span> Kami siap membantu kunjungan Anda.</div>
            </aside>
            <div class="guestbook-form">
                        <div class="form-heading">
                            <h2>Formulir Kunjungan</h2>
                            <p>Lengkapi data berikut untuk mencatat kunjungan Anda.</p>
                        </div>
                        @if (session('success'))
                            <div class="alert alert-success d-flex align-items-center gap-2" role="status">
                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                    <circle cx="10" cy="10" r="8" stroke="currentColor" stroke-width="1.6"/>
                                    <path d="m6.5 10 2.2 2.2 4.8-4.8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <span>{{ session('success') }}</span>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('guestbook.store') }}">
                            @csrf
                            <div class="form-section-title">Informasi Pengunjung</div>
                            <div class="form-section-rule"></div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
                                    <input id="nama_lengkap" name="nama_lengkap" type="text" class="form-control @error('nama_lengkap') is-invalid @enderror" value="{{ old('nama_lengkap') }}" maxlength="150" autocomplete="name" required>
                                    @error('nama_lengkap') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="instansi" class="form-label">Instansi / Perusahaan</label>
                                    <input id="instansi" name="instansi" type="text" class="form-control @error('instansi') is-invalid @enderror" value="{{ old('instansi') }}" maxlength="150" autocomplete="organization" required>
                                    @error('instansi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="form-section-title mt-2">Informasi Kunjungan</div>
                            <div class="form-section-rule"></div>
                            <div class="mb-3">
                                <label for="keperluan" class="form-label">Keperluan / Tujuan Kunjungan</label>
                                <textarea id="keperluan" name="keperluan" rows="3" maxlength="1000" class="form-control @error('keperluan') is-invalid @enderror" required>{{ old('keperluan') }}</textarea>
                                @error('keperluan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="nomor_hp" class="form-label">Nomor HP</label>
                                    <input id="nomor_hp" name="nomor_hp" type="tel" class="form-control @error('nomor_hp') is-invalid @enderror" value="{{ old('nomor_hp') }}" maxlength="30" autocomplete="tel" required>
                                    @error('nomor_hp') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="bertemu_dengan" class="form-label">Orang yang Ingin Ditemui</label>
                                    <input id="bertemu_dengan" name="bertemu_dengan" type="text" class="form-control @error('bertemu_dengan') is-invalid @enderror" value="{{ old('bertemu_dengan') }}" maxlength="150" required>
                                    @error('bertemu_dengan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="visit-time row align-items-end g-3 p-3 mb-4">
                                <div class="col-md-6 mb-3">
                                    <label for="tanggal_kunjungan" class="form-label">Tanggal Kunjungan</label>
                                    <input id="tanggal_kunjungan" type="date" class="form-control" value="{{ $visitTime->format('Y-m-d') }}" readonly aria-readonly="true">
                                </div>
                                <div class="col-md-6 mb-4">
                                    <label for="waktu_kunjungan" class="form-label">Waktu Kunjungan</label>
                                    <input id="waktu_kunjungan" type="time" class="form-control" value="{{ $visitTime->format('H:i') }}" readonly aria-readonly="true">
                                </div>
                                <div class="col-12">
                                    <p class="visit-note mb-0">Tanggal dan waktu tercatat otomatis saat formulir dikirim.</p>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-submit w-100">Kirim Buku Tamu</button>
                        </form>
            </div>
        </section>
    </main>
    <script>
        (() => {
            const message = document.getElementById('featureMessage');
            const pauseButton = document.getElementById('featurePause');
            const video = document.querySelector('.office-video');
            const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
            const features = [
                'Pencatatan kunjungan',
                'Tujuan kunjungan tercatat',
                'Waktu kunjungan otomatis',
                'Data langsung tersimpan',
            ];
            let currentFeature = 0;
            let timer;
            let paused = reducedMotion.matches;
            let userMotionChoice = false;

            const showNextFeature = () => {
                message.classList.add('is-changing');
                window.setTimeout(() => {
                    currentFeature = (currentFeature + 1) % features.length;
                    message.textContent = features[currentFeature];
                    message.classList.remove('is-changing');
                }, 220);
            };

            const startRotation = () => {
                window.clearInterval(timer);
                if (!paused) {
                    timer = window.setInterval(showNextFeature, 5000);
                }
            };

            const updateMotion = () => {
                if (!userMotionChoice) {
                    paused = reducedMotion.matches;
                }

                if (paused) {
                    video.pause();
                } else if (video.paused) {
                    video.play().catch(() => {
                        video.controls = true;
                    });
                }

                startRotation();
                pauseButton.setAttribute('aria-pressed', String(paused));
                pauseButton.setAttribute('aria-label', paused ? 'Lanjutkan animasi' : 'Jeda animasi');
                pauseButton.textContent = paused ? '▶' : 'Ⅱ';
            };

            pauseButton.addEventListener('click', () => {
                userMotionChoice = true;
                paused = !paused;
                updateMotion();
            });

            reducedMotion.addEventListener('change', updateMotion);
            document.addEventListener('visibilitychange', () => {
                if (document.hidden) {
                    window.clearInterval(timer);
                } else {
                    startRotation();
                }
            });

            updateMotion();
        })();
    </script>
</body>
</html>

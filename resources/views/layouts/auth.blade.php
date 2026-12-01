<!DOCTYPE html>
<html lang="es" data-theme="light" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Acceso') · SCCI</title>

    <script>
        (function () {
            try {
                var saved = localStorage.getItem('scci-theme');
                var sysDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                var mode = (saved === 'dark' || saved === 'light') ? saved : (sysDark ? 'dark' : 'light');
                document.documentElement.setAttribute('data-theme', mode);
                document.documentElement.setAttribute('data-bs-theme', mode);
                document.documentElement.classList.toggle('dark', mode === 'dark');
            } catch (e) {}
        })();
    </script>

    <link rel="icon" type="image/png" href="{{ asset('images/icon.png') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('images/logo.ico') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/icon.png') }}">

    <link href="{{ asset('vendor/bootstrap/5.3.3/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/6.5.2/css/all.min.css') }}">
    <link href="{{ asset('css/app.css') }}?v={{ filemtime(public_path('css/app.css')) }}" rel="stylesheet">

    <style>
        :root{
            --scci-navy:#071B2E;
            --scci-blue:#0E7490;
            --scci-cyan:#22D3EE;
            --scci-amber:#F59E0B;
            --scci-red:var(--scci-cyan);
            --bg-page:var(--bg-body);
            --border-subtle:var(--border-color);
            --shadow-lg:var(--shadow-md);
        }
        .auth-wrap{
            min-height:100vh;display:grid;place-items:center;padding:24px;
            background:
                radial-gradient(circle at 10% 10%,rgba(34,211,238,.20),transparent 40%),
                radial-gradient(circle at 90% 90%,rgba(245,158,11,.18),transparent 45%),
                var(--bg-page);
            position:relative;overflow:hidden;
        }
        .auth-wrap::before{
            content:"";position:absolute;inset:0;
            background-image:
                linear-gradient(rgba(7,172,251,.06) 1px,transparent 1px),
                linear-gradient(90deg,rgba(7,172,251,.06) 1px,transparent 1px);
            background-size:36px 36px;pointer-events:none;
            mask-image:radial-gradient(circle at center, #000 40%, transparent 90%);
            -webkit-mask-image:radial-gradient(circle at center, #000 40%, transparent 90%);
        }
        .auth-orb{
            position:absolute;border-radius:50%;filter:blur(60px);pointer-events:none;
        }
        .auth-orb--a{
            top:-80px; left:-80px; width:300px; height:300px;
            background:radial-gradient(circle,rgba(34,211,238,.45),transparent 70%);
            animation:scci-float 14s ease-in-out infinite;
        }
        .auth-orb--b{
            bottom:-100px; right:-100px; width:340px; height:340px;
            background:radial-gradient(circle,rgba(245,158,11,.40),transparent 70%);
            animation:scci-float 18s ease-in-out infinite reverse;
        }

        .auth-card{
            width:100%;max-width:440px;
            background:var(--bg-surface);
            border:1px solid var(--border-subtle);
            border-radius:20px;
            box-shadow:var(--shadow-lg);
            overflow:hidden;
            position:relative;z-index:1;
            animation:scci-fade-in-up .7s cubic-bezier(.16,1,.3,1);
        }
        .auth-card::before{
            content:"";position:absolute;top:0;left:0;right:0;height:3px;
            background:linear-gradient(90deg,var(--scci-cyan),var(--scci-blue),var(--scci-amber));
            background-size:200% 100%;
            animation:scci-gradient-shift 5s ease infinite;
        }
        .auth-head{padding:30px 28px 10px;text-align:center}
        .auth-logo{
            width:90px;height:90px;border-radius:20px;
            background:linear-gradient(135deg,var(--scci-cyan),var(--scci-amber));
            display:inline-grid;place-items:center;
            box-shadow:0 0 45px rgba(7,172,251,.5);
            margin-bottom:16px;overflow:hidden;
            animation:scci-pulse-glow 3s ease-in-out infinite;
        }
        .auth-logo img{max-width:100%;max-height:100%;object-fit:contain;border-radius:16px}
        .auth-title{
            font-size:1.45rem;font-weight:800;margin:0;
            background:linear-gradient(90deg, var(--scci-cyan), var(--scci-amber));
            -webkit-background-clip:text;background-clip:text;
            -webkit-text-fill-color:transparent;
            letter-spacing:.5px;
        }
        .auth-sub{color:var(--text-muted) !important;font-size:.82rem;margin:6px 0 0;line-height:1.4}
        .auth-body{padding:24px 28px 28px}

        .auth-body .form-control{
            transition:border-color .2s, box-shadow .2s, transform .2s;
        }
        .auth-body .form-control:focus{
            transform:translateY(-1px);
        }
        .auth-body .btn-primary{
            padding:11px;
            font-weight:600;
            letter-spacing:.4px;
        }

        .auth-foot{
            text-align:center;padding:16px;font-size:.75rem;color:var(--text-muted);
            border-top:1px solid var(--border-subtle);background:var(--bg-page);
            line-height:1.55;
        }
        .auth-foot strong{color:var(--text-secondary);font-weight:600}
        .auth-theme{
            position:absolute;top:16px;right:16px;width:36px;height:36px;border-radius:50%;
            background:var(--bg-surface);border:1px solid var(--border-subtle);
            display:grid;place-items:center;cursor:pointer;color:var(--text-secondary);
            transition:transform .35s, box-shadow .35s;
        }
        .auth-theme:hover{transform:rotate(180deg);box-shadow:var(--shadow-glow)}
        .auth-theme .icon-moon{display:none}
        :root[data-theme="dark"] .auth-theme .icon-sun{display:none}
        :root[data-theme="dark"] .auth-theme .icon-moon{display:inline-block}
    </style>
</head>
<body>
    <div class="auth-wrap">
        <div class="auth-orb auth-orb--a"></div>
        <div class="auth-orb auth-orb--b"></div>

        <div class="auth-card">
            <button class="auth-theme" type="button" aria-label="Cambiar tema" data-auth-theme>
                <i class="fas fa-sun icon-sun"></i>
                <i class="fas fa-moon icon-moon"></i>
            </button>

            <div class="auth-head">
                <div class="auth-logo">
                    <img src="{{ asset('images/icon.png') }}" alt="SCCI" onerror="this.style.display='none'; this.parentElement.textContent='SC'; this.parentElement.style.fontWeight='800'; this.parentElement.style.fontSize='1.5rem'; this.parentElement.style.color='#fff';">
                </div>
                <h1 class="auth-title">SCCI</h1>
                <p class="auth-sub">Sistema de Control de Contratación e Importaciones</p>
            </div>

            <div class="auth-body">
                @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
                @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif
                
                {{-- Aquí se inyecta el login.blade.php --}}
                @yield('content')
            </div>

            <div class="auth-foot">
                © {{ date('Y') }} SCCI · {{ session('scci_locale') === 'en' ? 'All rights reserved' : 'Todos los derechos reservados' }}<br>
                <strong>{{ session('scci_locale') === 'en' ? 'Created by' : 'Creado por' }}: Yosnan Freyre González</strong>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('[data-auth-theme]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var html = document.documentElement;
                var next = html.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
                localStorage.setItem('scci-theme', next);
                html.setAttribute('data-theme', next);
                html.setAttribute('data-bs-theme', next);
                html.classList.toggle('dark', next === 'dark');
            });
        });
    </script>
</body>
</html>
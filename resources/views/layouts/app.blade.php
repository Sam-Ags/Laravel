<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Rendez-vous')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f6f7fb; color: #222; }
        header { background: #114b8a; color: #fff; padding: 12px 20px; }
        nav a { color: #fff; margin-right: 12px; text-decoration: none; }
        .container { max-width: 1000px; margin: 24px auto; padding: 0 16px; }
        .card { background: #fff; padding: 16px; border-radius: 8px; margin-bottom: 16px; box-shadow: 0 2px 6px rgba(0,0,0,0.06); }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 12px; }
        input, select, textarea { width: 100%; padding: 8px; margin-top: 4px; margin-bottom: 12px; }
        button { background: #114b8a; color: #fff; border: 0; padding: 8px 12px; border-radius: 6px; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 8px; border-bottom: 1px solid #ddd; text-align: left; }
        .status { font-size: 12px; padding: 3px 6px; border-radius: 6px; background: #eee; }
        .flash { background: #e6ffed; border: 1px solid #b8f2c2; padding: 8px 12px; margin-bottom: 12px; }
        .error { color: #b91c1c; font-size: 12px; }
        form.inline { display: inline; }
    </style>
</head>
<body>
    <header>
        <nav>
            <a href="{{ route('home') }}">Accueil</a>
            @auth
                @if(auth()->user()->role === 'patient')
                    <a href="{{ route('patient.dashboard') }}">Patient</a>
                @elseif(auth()->user()->role === 'doctor')
                    <a href="{{ route('doctor.dashboard') }}">Médecin</a>
                @elseif(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}">Admin</a>
                @endif
                <form class="inline" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Déconnexion</button>
                </form>
            @else
                <a href="{{ route('login') }}">Connexion</a>
                <a href="{{ route('register') }}">Inscription</a>
            @endauth
        </nav>
    </header>
    <div class="container">
        @if(session('status'))
            <div class="flash">{{ session('status') }}</div>
        @endif
        @yield('content')
    </div>
</body>
</html>

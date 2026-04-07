<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Gestion utilisateurs' }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        table { border-collapse: collapse; width: 100%; margin-top: 16px; }
        th, td { border: 1px solid #d1d5db; padding: 8px; text-align: left; }
        .actions { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
        .msg { padding: 10px; margin: 12px 0; border-radius: 4px; }
        .ok { background: #ecfdf5; border: 1px solid #10b981; }
        .err { background: #fef2f2; border: 1px solid #ef4444; }
        .topbar { display: flex; justify-content: space-between; align-items: center; gap: 16px; }
        form.inline { display: inline; }
        label { display: block; margin-top: 8px; }
        input, select { padding: 6px; margin-top: 4px; min-width: 280px; }
        button { padding: 6px 10px; cursor: pointer; }
        a { color: #1d4ed8; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="topbar">
        <h1>TP Users</h1>
        @auth
            <div class="actions">
                <span><strong>Session active :</strong> {{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                <form class="inline" method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit">Se deconnecter</button>
                </form>
            </div>
        @else
            <a href="{{ route('login') }}">Se connecter</a>
        @endauth
    </div>

    @if (session('success'))
        <div class="msg ok">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="msg err">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</body>
</html>


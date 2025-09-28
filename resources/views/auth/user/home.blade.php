<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $role === 'admin' ? 'Admin Dashboard' : 'User Dashboard' }}</title>
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
</head>
<body>
    <div class="container">
        <header>
            <h1>
                {{ $role === 'admin' ? '👑 Welcome Admin!' : '🙋 Welcome User!' }}
            </h1>
            <nav>
                <a href="#">Home</a>
                <a href="#">Profile</a>
                <a href="#">Settings</a>
                <a href="{{ route($role.'.logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                   Logout
                </a>
                <form id="logout-form" action="{{ route($role.'.logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </nav>
        </header>

        <main>
            <div class="card highlight">
                <h2>{{ $role === 'admin' ? 'Admin Panel' : 'Your Dashboard' }}</h2>
                <p>
                    {{ $role === 'admin'
                        ? 'Here you can manage users, monitor activities, and control the whole system.'
                        : 'Here you can manage your account, check updates, and explore new features.'
                    }}
                </p>
                <button>{{ $role === 'admin' ? 'Manage Users' : 'Explore Features' }}</button>
            </div>

            <div class="card">
                <h2>📢 Notifications</h2>
                <ul>
                    <li>🎉 Welcome to your dashboard!</li>
                    <li>🔔 Don’t forget to update your profile info.</li>
                    <li>⚡ New features are coming soon!</li>
                </ul>
            </div>
        </main>
    </div>
</body>
</html>

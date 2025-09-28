<!DOCTYPE html>
<html>
<head>
    <title>User Home</title>
</head>
<body>
    <h1>🎉 Welcome, you are logged in!</h1>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Logout</button>
    </form>
</body>
</html>

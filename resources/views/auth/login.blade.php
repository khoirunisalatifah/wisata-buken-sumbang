<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk · Wisata Buken</title>
</head>
<body>
    <h1>Wisata Buken — Masuk</h1>

    @if (session('status'))
        <p><strong>{{ session('status') }}</strong></p>
    @endif

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('login.store') }}" method="POST">
        @csrf

        <p>
            <label for="email">Email</label><br>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </p>

        <p>
            <label for="password">Password</label><br>
            <input id="password" type="password" name="password" required>
        </p>

        <p>
            <label>
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                Ingat saya
            </label>
        </p>

        <button type="submit">MASUK</button>
    </form>

    <hr>
    <h2>Akun demo</h2>
    <ul>
        <li>Admin: admin@buken.test / password</li>
        <li>Pekerja: sari@buken.test / password</li>
        <li>Pekerja: budi@buken.test / password</li>
    </ul>
</body>
</html>

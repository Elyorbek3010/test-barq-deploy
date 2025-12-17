<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
</head>
<body>
    <form method="POST" action="/login">
        @csrf

        <div>
            <input type="email" name="email" placeholder="Email">
        </div>

        <div>
            <input type="password" name="password" placeholder="Parol">
        </div>

        <button type="submit">Kirish</button>

        @error('email')
            <p>{{ $message }}</p>
        @enderror
    </form>
</body>
</html>

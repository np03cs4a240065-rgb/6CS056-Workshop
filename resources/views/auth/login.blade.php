<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

    <h1>User Login</h1>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if($errors->any())
        <div style="color:red">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf

        <p>Email:</p>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <p>Password:</p>
        <input type="password" name="password" required>

        <br><br>
        <button type="submit">Login</button>
    </form>

    <p>Don't have an account?
        <a href="{{ route('register') }}">Register here</a>
    </p>

</body>
</html>

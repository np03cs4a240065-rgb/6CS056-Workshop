<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

    <h1>Create Account</h1>

    @if($errors->any())
        <div style="color:red">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register.submit') }}" method="POST">
        @csrf

        <p>Name:</p>
        <input type="text" name="name" value="{{ old('name') }}" required>

        <p>Email:</p>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <p>Password:</p>
        <input type="password" name="password" required>

        <p>Confirm Password:</p>
        <input type="password" name="password_confirmation" required>

        <br><br>
        <button type="submit">Register</button>
    </form>

    <p>Already have an account?
        <a href="{{ route('login') }}">Login here</a>
    </p>

</body>
</html>

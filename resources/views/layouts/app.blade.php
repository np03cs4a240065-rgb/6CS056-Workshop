
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Training Institute')</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }

        nav {
            background: #222;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }

        .brand {
            color: white;
            font-size: 22px;
            font-weight: bold;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
        }

        nav a:hover {
            color: #00bcd4;
        }

        .welcome {
            color: white;
            margin-left: 20px;
        }

        .logout-button {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 15px;
            margin-left: 15px;
            border-radius: 4px;
            cursor: pointer;
        }

        .logout-button:hover {
            background: #b02a37;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 30px auto;
            background: white;
            padding: 25px;
            border-radius: 8px;
        }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 4px;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            margin-bottom: 15px;
            border-radius: 4px;
        }

        button, input, select, textarea {
            font-family: inherit;
        }
    </style>
</head>

<body>

    <nav>
        <span class="brand">Training Institute</span>

        <div>
            @auth
                <a href="{{ route('courses.index') }}">Courses</a>
                <a href="{{ route('students.index') }}">Students</a>

                <span class="welcome">
                    Welcome, {{ auth()->user()->name }}
                </span>

                <form action="{{ route('logout') }}"
                      method="POST"
                      style="display: inline;">
                    @csrf

                    <button type="submit" class="logout-button">
                        Logout
                    </button>
                </form>
            @else
                <a href="{{ route('register') }}">Register</a>
                <a href="{{ route('login') }}">Login</a>
            @endauth
        </div>
    </nav>

    <div class="container">

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="error">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </div>

</body>
</html>

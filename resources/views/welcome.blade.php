<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MiniRed</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            color: #333;
        }

        header {
            background: #ffffff;
            padding: 18px 40px;
            border-bottom: 1px solid #ddd;
        }

        header h2 {
            margin: 0;
            color: #333;
        }

        main {
            width: 90%;
            max-width: 650px;
            margin: 80px auto;
            padding: 30px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-align: center;
        }

        h1 {
            font-size: 28px;
            font-weight: normal;
        }

        p {
            color: #666;
            line-height: 1.5;
        }

        a, button {
            display: inline-block;
            padding: 10px 18px;
            margin: 10px 5px;
            border: 1px solid #ccc;
            border-radius: 4px;
            background: #f5f5f5;
            color: #333;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
        }

        a:hover, button:hover {
            background: #e8e8e8;
        }

        .principal {
            background: #e8e8e8;
        }
    </style>
</head>
<body>

    <header>
        <h2>MiniRed</h2>
    </header>

    <main>
        <h1>Bienvenido a MiniRed</h1>
        <p>Una red social donde puedes compartir publicaciones, comentar e interactuar con otras personas.</p>

        @guest
            <a href="{{ route('login') }}">Iniciar sesión</a>
            <a href="{{ route('register') }}">Registrarse</a>
        @endguest

        @auth
            <a class="principal" href="/app">Entrar a MiniRed</a>

            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit">Cerrar sesión</button>
            </form>
        @endauth
    </main>

</body>
</html>

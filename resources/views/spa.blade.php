<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MiniRed</title>
    <script>
        window.MiniRed = {
            user: @json($user),
            csrfToken: @json(csrf_token()),
        };
    </script>
    @vite(['resources/css/app.css', 'resources/js/spa/main.js'])
</head>
<body class="bg-gray-100">
    <div id="app"></div>
</body>
</html> 

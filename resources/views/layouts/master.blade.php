<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Súper Blog - @yield('title')</title>
    
    <style>
        body { font-family: sans-serif; display: flex; }
        .sidebar { width: 200px; border-right: 1px solid #ddd; padding: 15px; background: #f9f9f9; height: 100vh; }
        .content { flex: 1; padding: 15px; }
    </style>
</head>
<body>

    <aside class="sidebar">
        <h3>Barra Lateral</h3>
        @yield('sidebar')
    </aside>

    <main class="content">
        @yield('content')
    </main>

</body>
</html>
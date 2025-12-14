<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $article->title }}</title>
    
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
    
</head>
<body>
    <h1>{{ $article->title }}</h1>
    
    <div class="meta">
        Autor ID: {{ $article->user_id }}
    </div>

    <div class="content">
        {{ $article->content }}
    </div>

    <a href="{{ route('articles.index') }}" class="btn-back">← Volver al listado</a>
</body>
</html>
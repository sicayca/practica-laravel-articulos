<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $article->id ? 'Editar Artículo' : 'Crear Nuevo Artículo' }}</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">

</head>
<body>
    <div class="container">
        <h1>{{ $article->id ? 'Editar Artículo' : 'Nuevo Artículo' }}</h1>

        <form action="{{ $article->id ? route('articles.update', $article->id) : route('articles.store') }}" method="POST">
            
            @csrf
            
            @if($article->id)
                @method('PUT')
            @endif

            <label for="title">Título:</label>
            <input type="text" name="title" id="title" 
                   value="{{ old('title', $article->title) }}" required>

            <label for="content">Contenido:</label>
            <textarea name="content" id="content" rows="5" required>{{ old('content', $article->content) }}</textarea>

            <button type="submit">{{ $article->id ? 'Actualizar' : 'Guardar' }}</button>
        </form>

        <a href="{{ route('articles.index') }}" class="back-link">Cancelar y volver</a>
    </div>
</body>
</html>
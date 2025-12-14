<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Artículos</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>
    <div class="container">
        
        <div style="background: #f8f9fa; padding: 15px; text-align: right; margin-bottom: 20px; border-bottom: 1px solid #ddd; border-radius: 8px;">
            @auth
                {{-- Si estás conectado --}}
                <span>Hola, <b>{{ Auth::user()->name }}</b></span> |
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" style="background:none; border:none; color:blue; cursor:pointer; text-decoration:underline;">Cerrar Sesión</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('login') }}" style="margin-right: 10px; font-weight:bold;">Iniciar Sesión</a>
                <a href="{{ route('register') }}" style="font-weight:bold;">Registrarse</a>
            @endguest
        </div>

        @if(session('success'))
            <div style="background: #d1fae5; color: #065f46; padding: 10px; margin-bottom: 20px; border-radius: 4px;">
                {{ session('success') }}
            </div>
        @endif

        <h1>Mis Artículos</h1>

        @auth
            <a href="{{ route('articles.create') }}">
                <button class="btn-primary" style="width: auto; margin-bottom: 20px;">+ Crear Nuevo Artículo</button>
            </a>
        @endauth

        <table>
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Contenido</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($articles as $article)
                <tr>
                    <td>
                        <a href="{{ route('articles.show', $article->id) }}" style="font-weight: bold;">
                            {{ $article->title }}
                        </a>
                    </td>
                    <td>
                        {{ Str::limit($article->content, 50) }}
                    </td>
                    <td>
                        @if(Auth::user() && Auth::id() === $article->user_id)
                            <a href="{{ route('articles.edit', $article->id) }}" style="color: orange; font-weight: bold; margin-right: 10px;">
                                Editar
                            </a>

                            <form action="{{ route('articles.destroy', $article->id) }}" method="POST" style="display:inline;">
                                 @csrf
                                 @method('DELETE')
                                 <button type="submit" class="btn-danger" onclick="return confirm('¿Borrar?')">Eliminar</button>
                            </form>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
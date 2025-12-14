{{-- 1. Le decimos a Blade qué molde usar --}}
@extends('layouts.master')

{{-- 2. Rellenamos el hueco 'title' del molde --}}
@section('title')
    Artículos de {{ $username }}
@endsection

{{-- 3. Rellenamos el hueco 'sidebar' --}}
@section('sidebar')
    <p><strong>Autor:</strong> {{ $username }}</p>
    <p><strong>ID de Autor:</strong> {{ $id }}</p>
    <p>Esto se muestra en la barra lateral.</p>
@endsection

{{-- 4. Rellenamos el hueco 'content' --}}
@section('content')
    <h1>Artículos del autor</h1>

    {{-- 5. El condicional: ¿Tiene datos el array $articles? --}}
    @if ( count($articles) > 0 )
        
        <p>Mostrando {{ count($articles) }} artículos:</p>
        
        {{-- 6. El bucle: Si SÍ hay datos, los recorremos --}}
        <ul>
            @foreach ($articles as $un_articulo)
                <li>{{ $un_articulo }}</li>
            @endforeach
        </ul>

    @else
        {{-- 7. El 'else': Si NO hay datos, mostramos esto --}}
        <p>No existen artículos para este autor.</p>
    @endif

@endsection
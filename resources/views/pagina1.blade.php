@extends('layouts.app')

@section('titolo', 'Pagina 1')

@section('contenuto')
    <h1>Pagina 1</h1>
    <p>Questa è la prima pagina del sito.</p>
    <a class="btn btn-dark" href="{{ route('homepage') }}">Torna alla Homepage</a>
    <a class="btn btn-outline-dark" href="{{ route('pagina2') }}">Vai alla Pagina 2</a>
@endsection
@extends('layouts.app')

@section('titolo', 'Pagina 2')

@section('contenuto')
    <h1>Pagina 2</h1>
    <p>Questa è la seconda pagina del sito.</p>
    <a class="btn btn-dark" href="{{ route('homepage') }}">Torna alla Homepage</a>
    <a class="btn btn-outline-dark" href="{{ route('pagina1') }}">Vai alla Pagina 1</a>
@endsection
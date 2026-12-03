@extends('layouts.app')

@section('titolo', 'Homepage')

@section('contenuto')
    <h1>Homepage</h1>
    <p>Benvenuto nel mio primo sito con Laravel.</p>
    <a class="btn btn-dark" href="{{ route('pagina1') }}">Vai alla Pagina 1</a>
    <a class="btn btn-outline-dark" href="{{ route('pagina2') }}">Vai alla Pagina 2</a>
@endsection
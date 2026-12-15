@extends('layouts.app')

@section('content')
@include('records.index', ['resource' => 'users', 'title' => 'Пользователи'])
@endsection

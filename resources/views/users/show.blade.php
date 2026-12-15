@extends('layouts.app')

@section('content')
@include('records.show', ['resource' => 'users', 'title' => 'Пользователи'])
@endsection

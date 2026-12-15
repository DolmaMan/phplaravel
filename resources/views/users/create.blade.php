@extends('layouts.app')

@section('content')
@include('records.create', ['resource' => 'users', 'title' => 'Пользователи'])
@endsection

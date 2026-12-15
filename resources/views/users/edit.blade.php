@extends('layouts.app')

@section('content')
@include('records.edit', ['resource' => 'users', 'title' => 'Пользователи'])
@endsection

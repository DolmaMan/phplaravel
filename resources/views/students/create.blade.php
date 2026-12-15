@extends('layouts.app')

@section('content')
@include('records.create', ['resource' => 'students', 'title' => 'Студенты'])
@endsection

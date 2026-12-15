@extends('layouts.app')

@section('content')
@include('records.index', ['resource' => 'students', 'title' => 'Студенты'])
@endsection

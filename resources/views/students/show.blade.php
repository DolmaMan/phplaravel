@extends('layouts.app')

@section('content')
@include('records.show', ['resource' => 'students', 'title' => 'Студенты'])
@endsection

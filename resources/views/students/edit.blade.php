@extends('layouts.app')

@section('content')
@include('records.edit', ['resource' => 'students', 'title' => 'Студенты'])
@endsection

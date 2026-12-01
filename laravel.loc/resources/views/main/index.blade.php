@extends('layout.main')

@section('title')
    Home title from view
@endsection

@section('content')
<h1>{{ $title }}</h1>

@foreach($users as $user)
    <span>{{ $user->id }}. {{ $user->name }} - {{ $user->email }}</span><br>
@endforeach

@endsection

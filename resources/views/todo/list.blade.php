@extends('layouts.app')

@section('content')
<a href="{{route('todos.create') }}">Create a todo</a>
<ul>
    @foreach  ($todos as $todo)
        <li>{{ $todo->name }}</li>
    @endforeach
</ul>
@endsection
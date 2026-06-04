@extends('_layouts.app')
@section('title', 'Listado de Roles')
@section('content')
    @forelse ($users as $user)
        <h2>User name:{{ $user->name }}</h2>
        <p> Roles:</p>
        <ul>
            @foreach ($user->roles as $role)
                <li>{{ $role->name }} (Añadido por: {{ $role->pivot->added_by }})</li>
            @endforeach
        </ul>
    @empty
        <p>No hay usuarios</p>
    @endforelse
@endsection

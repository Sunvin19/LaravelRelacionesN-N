@extends('_layouts.app')
@section('title', 'Listado de Roles')
@section('content')
    @forelse ($roles as $role)
        <h2>Role name:{{ $role->name }}</h2>
        <p> Users:</p>
        <ul>
            @foreach ($role->users as $user)
                <li>{{ $user->name }} (Añadido por: {{ $user->pivot->added_by }})</li>
            @endforeach
        </ul>
    @empty
        <p>No hay roles</p>
    @endforelse
@endsection

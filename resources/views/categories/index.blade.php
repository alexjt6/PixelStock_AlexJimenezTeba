@extends('layouts.app')

@section('content')
    <h1 class="h3">Categories</h1>
    <p class="text-muted">{{ $categories->count() }} categories</p>

    <table class="table table-striped bg-white">
        <thead>
        <tr>
            <th>Nom</th>
            <th class="text-end">Productes</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($categories as $categoria)
            <tr>
                <td>
                    <a href="{{ route('productes.categoria', $categoria) }}">
                        {{ $categoria->nom }}
                    </a>
                </td>

                <td class="text-end">{{ $categoria->productes_count }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="2" class="text-muted">No hi ha cap categoria.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection

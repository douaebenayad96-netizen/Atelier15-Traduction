@extends('admin.layout')

@section('content')
<div class="container">
    <br><br>
    <h1>Marques</h1>

    <div class="table-responsive mt-4">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Nom</th>
                    <th>Slug</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($marques as $marque)
                <tr>
                    <td>{{ $marque->nom }}</td>
                    <td>{{ $marque->slug }}</td>
                    <td>
                        <span class="badge bg-success">Active</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">Aucune marque trouvée</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

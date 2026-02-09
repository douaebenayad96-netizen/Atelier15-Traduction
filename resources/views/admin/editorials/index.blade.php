@extends('admin.layout')

@section('content')
<div class="container">
    <br><br>
    <h1>Éditoriaux</h1>

    <div class="table-responsive mt-4">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($editorials as $editorial)
                <tr>
                    <td>{{ $editorial->titre }}</td>
                    <td>{{ $editorial->auteur }}</td>
                    <td>{{ $editorial->date_publication->format('d/m/Y') }}</td>
                    <td>
                        @if($editorial->publie)
                            <span class="badge bg-success">Publié</span>
                        @else
                            <span class="badge bg-warning">Brouillon</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center text-muted">Aucun éditorial trouvé</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

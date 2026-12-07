@extends('layouts.back.app')

@section('title', "Catégorie d'articles")
@section('page-title', "Catégorie d'articles")
@section('page-subtitle', "Gérer vos catégories d'actualités sur le site")

@push('style')
    <style>
        .dropdown-toggle:after {
            border: 0;
            content: "\e92e";
            float: right;
            font-family: Feather !important;
            margin-left: .255em;
            vertical-align: .255em 3.672px;
            display: none;
        }

        .icon-r {
            margin-right: 8px;
        }
    </style>
@endpush

@section('content')
<div class="panel">
    <div class="panel-header">
        <h2>Liste des catégories articles</h2>
        <a href="{{ route('admin.category.create') }}" class="btn btn-accent">
            <i class="bi bi-plus-lg"></i> Ajouter catégorie
        </a>
    </div>
    <div class="panel-body">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        <form method="GET" class="filters-bar">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Rechercher…" style="max-width:420px">
            <button class="btn btn-impaxis" type="submit">Filtrer</button>
        </form>

        <div class="">
            <table class="table table-admin table-responsive">
                <thead>
                    <tr>
                        <th>Titre</th>
                        <th>Description</th>
                        <th>Langue</th>
                        <th>Publié le</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $item)
                    <tr>
                        <td>
                            <strong>{{ $item->title }}</strong>
                        </td>
                        <td>{{ $item->description }}</td>
                        <td><span class="badge badge-lang">{{ $item->lang }}</span></td>
                        <td class="text-muted small">{{ $item->created_at->format('d M Y') }}</td>
                        <td class="text-end text-nowrap">
                            <div class="btn-group">
                                <div class="dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </div>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a href="{{ route('admin.category.edit', ['item_id' => $item->id, 'slug' => $item->slug]) }}" class="dropdown-item text-muted"><i class="bi bi-pen icon-r"></i> Modifier</a>
                                    </li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><form action="{{ route('admin.category.delete') }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cet article ?')">
                                            @csrf
                                            <input type="hidden" name="_method" value="DELETE">
                                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                                            <button class="dropdown-item text-danger" type="submit"><i class="bi bi-trash icon-r"></i> Supprimer</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>


                            {{-- <a href="{{ route('admin.actuality.edit', ['post_id' => $item->id, 'slug' => $item->slug]) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pen"></i></a>
                            <form action="{{ route('admin.actuality.delete') }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cet article ?')">
                                @csrf
                                <input type="hidden" name="_method" value="DELETE">
                                <input type="hidden" name="post_id" value="{{ $item->id }}">
                                <button class="btn btn-sm btn-outline-danger" type="submit"><i class="bi bi-trash"></i></button>
                            </form>
                            <a href="{{ route('admin.actuality.translate', ['post_id' => $item->id, 'slug' => $item->slug]) }}" class="btn btn-sm btn-outline-warning"><i class="bi bi-translate"></i></a> --}}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">Aucun resultat trouvé</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end mt-3">
            {{ $categories->links('pagination::bootstrap-5') }}
        </div>

        <div class="mt-3"></div>
    </div>
</div>
@endsection
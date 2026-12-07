@extends('layouts.back.app')

@section('title', 'Utilisateurs')
@section('page-title', 'Utilisateurs')
@section('page-subtitle', "Gérer tous vos utilsateurs sur le site")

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

        .status {
            font-size: 13px;
            font-weight: 500;
            padding: 5px 10px 5px 10px;
            border-radius: 5px;
        }

        .status-success {
            /* background: rgba(16, 185, 129, .12); */
            color: #047857;
        }

        .status-danger {
            /* background: #e92b2b1f; */
            color: #e92b2b;
        }

        .status i {
            display: inline;
            font-size: 08px;
            align-items: center;
        }
    </style>
@endpush

@section('content')
<div class="panel">
    <div class="panel-header">
        <h2>Liste des comptes utilisateurs</h2>
        <a href="{{ route('admin.users.create') }}" class="btn btn-accent">
            <i class="bi bi-plus-lg"></i> Ajouter un compte
        </a>
    </div>
    <div class="panel-body">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        <form method="GET" class="filters-bar">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Rechercher…" style="max-width:320px">
            <select name="role" class="form-select" style="max-width:180px">
                <option value="">Types le comptes</option>
                <option value="user" @selected(request('role') === 'user')>Utilisateurs</option>
                <option value="admin" @selected(request('role') === 'admin')>Administateurs</option>
            </select>
            <select name="is_blocked" class="form-select" style="max-width:150px">
                <option value="">Tous statuts</option>
                <option value="1" @selected(request('is_blocked') === 1)>Compte actif</option>
                <option value="0" @selected(request('is_blocked') === 0)>Suspendu</option>
            </select>
            <button class="btn btn-impaxis" type="submit">Filtrer</button>
        </form>

        <div class="">
            <table class="table table-admin table-responsive">
                <thead>
                    <tr>
                        <th>Profile</th>
                        <th>Type de compte</th>
                        <th>Statut</th>
                        <th>Publié le</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $item)
                    <tr>
                        <td style="display: flex; align-items: center;">
                            <div>
                                <img src="{{ $item->getAvatartFullUrl() }}" alt="" width="40" height="40" style="object-fit:cover;border-radius:.4rem; border-radius: 50%;">
                            </div>
                            <div class="ms-2">
                                <strong>{{ $item->name }}</strong>
                                <p class="text-muted small mb-0">{{ $item->email }}</p>
                            </div>
                        </td>
                        <td><span class="badge {{ $item->isAdmin() ? 'badge-pub' : 'badge-draft' }}">{{ $item->getRole() }}</span></td>
                        <td><span class="status {{ !$item->isBlocked() ? 'status-success' : 'status-danger' }}"><i class="bi bi-circle-fill"></i> {{ $item->getStatus() }}</span></td>
                        <td class="text-muted small">{{ $item->created_at->format('d M Y') }}</td>
                        <td class="text-end text-nowrap">
                            <div class="btn-group">
                                <div class="dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-three-dots-vertical"></i>
                                </div>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a href="{{ route('admin.users.reset-password', ['item_id' => $item->id]) }}" class="dropdown-item text-muted" onclick="return confirm('Voulez-vous réinitialiser les accèss de cet utilisateur ?')"><i class="bi bi-arrow-clockwise icon-r"></i> Réinitialiser</a>
                                    </li>
                                    @if ($item->isBlocked())
                                        <li>
                                            <a href="{{ route('admin.users.blocked', ['item_id' => $item->id]) }}" class="dropdown-item text-muted texte-success" onclick="return confirm('Voulez-vous bloquer cet utilisateur ?')"><i class="bi bi-unlock icon-r"></i> Débloquer</a>
                                        </li>
                                    @else
                                        <li>
                                            <a href="{{ route('admin.users.blocked', ['item_id' => $item->id]) }}" class="dropdown-item text-muted" onclick="return confirm('Voulez-vous débloquer cet utilisateur ?')"><i class="bi bi-lock icon-r"></i> Bloquer</a>
                                        </li>
                                    @endif
                                    @if ($item->isAdmin())
                                        <li>
                                            <a href="{{ route('admin.users.add-privilege', ['item_id' => $item->id]) }}" class="dropdown-item text-muted texte-success" onclick="return confirm('Voulez-vous rétirer les droits administrateur à cet utilisateur ?')"><i class="bi bi-unlock icon-r"></i> Retirer privilège</a>
                                        </li>
                                    @else
                                        <li>
                                            <a href="{{ route('admin.users.add-privilege', ['item_id' => $item->id]) }}" class="dropdown-item text-muted" onclick="return confirm('Voulez-vous accorder les droits administrateur à cet utilisateur ?')"><i class="bi bi-lock icon-r"></i> Accorder privilège</a>
                                        </li>
                                    @endif
                                    <li><hr class="dropdown-divider"></li>
                                    <li><form action="{{ route('admin.users.delete') }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cet utilisateur ?')">
                                            @csrf
                                            <input type="hidden" name="_method" value="DELETE">
                                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                                            <button class="dropdown-item text-danger" type="submit"><i class="bi bi-trash icon-r"></i> Supprimer</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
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
            {{ $users->links('pagination::bootstrap-5') }}
        </div>

        <div class="mt-3"></div>
    </div>
</div>
@endsection
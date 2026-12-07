@extends('layouts.back.app')

@section('title', 'Utilisateurs')
@section('page-title', 'Utilisateurs')
@section('page-subtitle', "Gérer vos différents utilisateurs sur le site")

@section('content')
<div class="panel" style="max-width:720px">
    <div class="panel-header">
        <h2>Ajouter un utilisateur</h2>
        <a href="{{ route('admin.users.all') }}" class="btn btn-outline-secondary btn-sm">Retour</a>
    </div>
    <div class="panel-body">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label" for="name">Nom</label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="firstname">Prénom</label>
                    <input type="text" name="firstname" id="firstname" class="form-control @error('firstname') is-invalid @enderror" value="{{ old('firstname') }}" required>
                    @error('firstname')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12 mt-3">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12 mt-3"><hr></div>

                <div class="col-md-6 ">
                    <label class="form-label" for="role">Type de compte</label>
                    <select name="role" class="form-select" style="max-width:100%" id="role" required>
                        <option value="">-- Selectionner un type --</option>
                        <option value="user" @selected(request('role') === 'user')>Utilisateur</option>
                        <option value="admin" @selected(request('role') === 'admin')>Administrateur</option>
                    </select>
                </div>

                <div class="col-md-6 mt-3">
                    <div class="mb-0 form-check form-switch" style="margin-top: 25px;">
                        <input type="hidden" name="is_blocked" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_blocked" name="is_blocked" value="1" @checked(old('is_blocked'))>
                        <label class="form-check-label" for="is_blocked">Activer</label>
                    </div>
                </div>

                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-accent">Enregistrer l'utilisateur</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
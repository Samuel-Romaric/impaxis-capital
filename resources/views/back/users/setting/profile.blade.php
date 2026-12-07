@extends('layouts.back.app')

@section('title', 'Mon profile')
@section('page-title', 'Mon profile')
@section('page-subtitle', "Gérer votre profile et vos informations personnelles sur le site")

@push('style')
    <style>
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
        }
    </style>
@endpush

@section('content')
<div class="panel">
    <div class="panel-header">
        <h2>Mon profil</h2>
        <a href="{{ route('admin.users.setting') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-gear"></i> Paramètres</a>
    </div>
    <div class="panel-body">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
            </div>
        @endif
        @php
            $user = auth()->user();
        @endphp

        <div class="d-flex align-items-center gap-4 mb-4">
            <img id="avatarPreview" src="{{ auth()->user()->getAvatartFullUrl() }}" alt="Photo de profil de {{ $user->name }}" class="profile-avatar">
            <div>
                <h3 class="mb-1">{{ $user->name }}</h3>
                <p class="text-muted mb-0">{{ $user->email }}</p>
            </div>
        </div>

        <dl class="row mb-0">
            <dt class="col-sm-3">Prénom</dt>
            <dd class="col-sm-9">{{ $user->firstname }}</dd>

            <dt class="col-sm-3">Nom</dt>
            <dd class="col-sm-9">{{ $user->name }}</dd>

            <dt class="col-sm-3">Adresse e-mail</dt>
            <dd class="col-sm-9">{{ $user->email }}</dd>

            @if (!empty($user->phone))
                <dt class="col-sm-3">Téléphone</dt>
                <dd class="col-sm-9">{{ $user->phone }}</dd>
            @endif

            @if ($user->created_at)
                <dt class="col-sm-3">Membre depuis</dt>
                <dd class="col-sm-9">{{ $user->created_at->format('d M Y') }}</dd>
            @endif

            <dt class="col-sm-3">Rôle / Privilège</dt>
            <dd class="col-sm-9">{{ $user->isAdmin() ? "Administrateur" : "Utilisateur"}}</dd>

        </dl>

    </div>
</div>
@endsection

@push('script')
    <script>
        // Script pour gérer l'aperçu de l'image sélectionnée
        const avatarInput = document.getElementById('avatar');
        const avatarPreview = document.getElementById('avatarPreview');

        if (avatarInput && avatarPreview) avatarInput.addEventListener('change', function() {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    avatarPreview.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
@endpush
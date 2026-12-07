@extends('layouts.back.app')

@section('title', 'Mon compte')
@section('page-title', 'Mon compte')
@section('page-subtitle', "Gérer votre compte et vos informations personnelles sur le site")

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
        <h2>Édition du compte</h2>
        <a href="{{ route('admin.users.profile') }}" class="btn btn-outline-secondary btn-sm">Retour</a>
    </div>

    <div class="panel-body">

        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle me-2"></i>Veuillez corriger les erreurs suivantes :</div>
                <ul class="mb-0 ps-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <ul class="nav nav-tabs" id="accountSettingsTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal-info" type="button" role="tab" aria-controls="personal-info" aria-selected="true">
                    <i class="bi bi-person"></i> Informations personnelles
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button" role="tab" aria-controls="security" aria-selected="false">
                    <i class="bi bi-shield-lock"></i> Sécurité
                </button>
            </li>
        </ul>

        <div class="tab-content border border-top-0 rounded-bottom p-3" id="accountSettingsTabsContent">
            <div class="tab-pane fade show active" id="personal-info" role="tabpanel" aria-labelledby="personal-tab" tabindex="0">
                <!-- Personal information form fields -->
                <form method="POST" action="{{ route('admin.users.profile.update') }}" class="row g-3" style="max-width:640px">
                    @csrf
                    <input type="hidden" name="item_id" value="{{ $item->id }}">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="firstname">Prénom</label>
                            <input type="text" name="firstname" id="firstname" class="form-control @error('firstname') is-invalid @enderror"
                                value="{{ old('firstname', $item->firstname ?? '') }}" required>
                            @error('firstname') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="name">Nom</label>
                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $item->name ?? '') }}" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="email">Email</label>
                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $item->email ?? '') }}" required>
                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        {{-- <div class="col-md-6">
                            <label class="form-label" for="role">Rôle</label>
                            <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
                                <option value="user" @selected(old('role', $item->role ?? 'user') === 'user')>Utilisateur</option>
                                <option value="admin" @selected(old('role', $item->role ?? 'admin') === 'admin')>Administrateur</option>
                            </select>
                            @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div> --}}

                        {{-- <div class="col-md-6 d-flex align-items-end">
                            <div class="form-check form-switch mb-2">
                                <input type="hidden" name="is_active" value="0">
                                <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1"
                                    @checked(old('is_active', $item->is_active ?? true))>
                                <label class="form-check-label" for="is_active">Compte actif</label>
                            </div>
                        </div> --}}

                        <div class="col-12 d-flex gap-2">
                            <button type="submit" class="btn btn-accent">Mettre à jour</button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="tab-pane fade" id="security" role="tabpanel" aria-labelledby="security-tab" tabindex="0">
                <!-- Security form fields -->
                <form method="POST" action="{{ route('admin.users.profile.password.update') }}" class="row g-3" style="max-width:100%">
                    @csrf
                    <input type="hidden" name="item_id" value="{{ $item->id }}">

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label" for="current_password">Ancien mot de passe</label>
                            <input type="current_password" name="current_password" id="current_password" class="form-control @error('current_password') is-invalid @enderror">
                            @error('current_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="password">Nouveau mot de passe</label>
                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label" for="password_confirmation">Confirmer le nouveau mot de passe</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" autocomplete="new-password">
                        </div>

                        <div class="mt-3">
                            <small class="text-muted">Laissez les champs vides si vous ne souhaitez pas modifier votre mot de passe.</small>
                        </div>

                        <div class="col-12 d-flex gap-2">
                            <button type="submit" class="btn btn-accent">Mettre à jour</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>







    {{-- <div class="panel-body">
        <form method="POST" action="" class="row g-3" style="max-width:640px">
            @csrf
            @method('PUT')

            <div class="col-12">
                <ul class="nav nav-tabs" id="accountSettingsTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal-info" type="button" role="tab" aria-controls="personal-info" aria-selected="true">
                            Informations personnelles
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button" role="tab" aria-controls="security" aria-selected="false">
                            Sécurité
                        </button>
                    </li>
                </ul>

                <div class="tab-content border border-top-0 rounded-bottom p-3" id="accountSettingsTabsContent">
                    <div class="tab-pane fade show active" id="personal-info" role="tabpanel" aria-labelledby="personal-tab" tabindex="0">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="firstname">Prénom</label>
                                <input type="text" name="firstname" id="firstname" class="form-control @error('firstname') is-invalid @enderror"
                                    value="{{ old('firstname', $item->firstname ?? '') }}" required>
                                @error('firstname') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="name">Nom</label>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                                    value="{{ old('name', $item->name ?? '') }}" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label" for="email">Email</label>
                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror"
                                    value="{{ old('email', $item->email ?? '') }}" required>
                                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="role">Rôle</label>
                                <select name="role" id="role" class="form-select @error('role') is-invalid @enderror" required>
                                    <option value="user" @selected(old('role', $item->role ?? 'user') === 'user')>Utilisateur</option>
                                    <option value="admin" @selected(old('role', $item->role ?? 'admin') === 'admin')>Administrateur</option>
                                </select>
                                @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6 d-flex align-items-end">
                                <div class="form-check form-switch mb-2">
                                    <input type="hidden" name="is_active" value="0">
                                    <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" value="1"
                                        @checked(old('is_active', $item->is_active ?? true))>
                                    <label class="form-check-label" for="is_active">Compte actif</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="security" role="tabpanel" aria-labelledby="security-tab" tabindex="0">
                        <h5 class="mb-3"><i class="bi bi-shield-lock"></i> Modifier le mot de passe</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="password">Nouveau mot de passe (laisser vide pour conserver)</label>
                                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">
                                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label" for="password_confirmation">Confirmer le nouveau mot de passe</label>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" autocomplete="new-password">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 d-flex gap-2">
                <button type="submit" class="btn btn-accent">Mettre à jour</button>
                <a href="{{ route('admin.users.profile') }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div> --}}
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
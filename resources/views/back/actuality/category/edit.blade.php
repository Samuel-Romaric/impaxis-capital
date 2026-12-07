@extends('layouts.back.app')

@section('title', 'Actualités')
@section('page-title', 'Catégorie')
@section('page-subtitle', "Gérer vos catégories d'artilcle sur le site")

@section('content')
<div class="panel">
    <div class="panel-header">
        <h2>Modifier la catégorie</h2>
        <a href="{{ route('admin.categories.all') }}" class="btn btn-outline-secondary btn-sm">Retour</a>
    </div>
    <div class="panel-body">

        <form method="POST" action="{{ route('admin.category.update') }}" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="item_id" value="{{ $item->id }}">
            <div class="row g-3">
                <div class="col-lg-8">
                    <div class="mb-3">
                        <label class="form-label" for="title">Titre</label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ $item->title }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label" for="description">Contenu</label>
                        <textarea name="description" id="description" rows="9" class="form-control @error('description') is-invalid @enderror" required>{{ $item->description }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-lg-4">
                    
                </div>
            </div>
            <div class="d-flex gap-2 mt-3">
                <button type="submit" class="btn btn-accent">Enregistrer</button>
                <a href="{{ route('admin.categories.all') }}" class="btn btn-outline-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
@endsection



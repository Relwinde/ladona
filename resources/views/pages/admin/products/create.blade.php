@extends('layouts.admin')

@section('meta')
    <title>La Dona - Ajouter un produit</title>
@endsection

@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="h3 my-2">Ajouter un produit</h1>
                <nav class="flex-sm-00-auto ml-sm-3" aria-label="Fil d’Ariane">
                    <ol class="breadcrumb breadcrumb-alt">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="link-fx">Tableau de bord</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="link-fx">Produits</a></li>
                        <li class="breadcrumb-item" aria-current="page">Ajouter</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="content">
        @include('pages.admin.products.form', [
            'action' => route('products.store'),
            'categories' => $categories,
            'product' => null,
            'submitLabel' => 'Ajouter le produit',
        ])
    </div>
@endsection

@extends('layouts.admin')

@section('meta')
    <title>La Dona - Produits</title>
@endsection

@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="h3 my-2">Produits</h1>
                <nav class="flex-sm-00-auto ml-sm-3" aria-label="Fil d’Ariane">
                    <ol class="breadcrumb breadcrumb-alt">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="link-fx">Tableau de bord</a></li>
                        <li class="breadcrumb-item" aria-current="page">Liste des produits</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="content">
        @if (session('success'))
            <div class="my-2 alert alert-success alert-dismissable" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Fermer"><span aria-hidden="true">×</span></button>
                <p class="mb-0">{{ session('success') }}</p>
            </div>
        @endif
        @if (session('error'))
            <div class="my-2 alert alert-danger alert-dismissable" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Fermer"><span aria-hidden="true">×</span></button>
                <p class="mb-0">{{ session('error') }}</p>
            </div>
        @endif

        @livewire('elements.admin.products-table')
    </div>
@endsection

@extends('layouts.admin')

@section('meta')
    <title>La Dona - Paramètres / Annonces promo</title>
@endsection

@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="h3 my-2">Annonces promo</h1>
                <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-alt">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}" class="link-fx">Tableau de bord</a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">Liste des annonces</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="alert alert-info">
            Les annonces actives défilent dans la bande en haut du site, avec les produits en promotion
            (prix promo à renseigner dans la fiche produit).
        </div>

        @if (session('success'))
            <div class="my-2 alert alert-success alert-dismissable" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <p class="mb-0">{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="my-2 alert alert-danger alert-dismissable" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <p class="mb-0">{{ session('error') }}</p>
            </div>
        @endif

        @livewire('elements.admin.announcements-table')

        @can('announcements.create')
            <div class="modal" id="create-form-modal" tabindex="-1" role="dialog" aria-labelledby="create-form-modal"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="form">
                    <div class="modal-content">
                        <div class="block block-rounded block-themed block-transparent mb-0">
                            <div class="block-header bg-primary-dark">
                                <h3 class="block-title">Nouvelle annonce</h3>
                                <div class="block-options">
                                    <button type="button" class="btn-block-option" data-dismiss="modal" aria-label="Close">
                                        <i class="fa fa-fw fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            <form action="{{ route('announcements.store') }}" method="post">
                                @csrf
                                <div class="block-content">
                                    <x-announcements.fields />
                                </div>
                                <div
                                    class="block-content block-content-full d-flex justify-content-between align-items-center border-top">
                                    <button type="button" class="w-full btn btn-alt-primary mr-1"
                                        data-dismiss="modal">Fermer</button>
                                    <button type="submit" class="w-full btn btn-primary">Ajouter</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endcan
    </div>
@endsection

@if ($errors->any())
    @section('scripts')
        <script>
            const target = {{ Js::from(session('target_modal')) }};
            if (target) jQuery(`#${target}`).modal('show');
        </script>
    @endsection
@endif

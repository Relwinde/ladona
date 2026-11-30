@extends('layouts.admin')

@section('meta')
    <title>La Dona - Paramètres / Lieux & Frais de livraison</title>
@endsection

@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="h3 my-2">Lieux & Frais de livraison</h1>
                <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-alt">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}" class="link-fx">Tableau de bord</a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">Liste des lieux de livraison</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="content">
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

        @livewire('elements.admin.delivery-addresses-table')

        @can('delivery_addresses.create')
            <div class="modal" id="create-form-modal" tabindex="-1" role="dialog" aria-labelledby="create-form-modal"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="form">
                    <div class="modal-content">
                        <div class="block block-rounded block-themed block-transparent mb-0">
                            <div class="block-header bg-primary-dark">
                                <h3 class="block-title">Nouveau lieu de livraison</h3>
                                <div class="block-options">
                                    <button type="button" class="btn-block-option" data-dismiss="modal" aria-label="Close">
                                        <i class="fa fa-fw fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            <form action="{{ route('delivery_addresses.store') }}" method="post">
                                @csrf
                                <div class="block-content">
                                    <div class="form-group mb-4">
                                        <label for="name">Nom du lieu <span class="text-danger">*</span></label>
                                        <input type="text" id="name" name="name"
                                            class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}"
                                            maxlength="255" required autofocus>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    <div class="form-group mb-4">
                                        <label for="fee">Frais de livraison (FCFA) <span class="text-danger">*</span></label>
                                        <input type="number" id="fee" name="fee" min="0" step="any"
                                            class="form-control @error('fee') is-invalid @enderror" value="{{ old('fee') }}" required>
                                        @error('fee')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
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

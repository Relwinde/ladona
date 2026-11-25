@extends('layouts.admin')

@section('meta')
    <title>La Dona - Rôles et permissions</title>
@endsection

@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="h3 my-2">Rôles et permissions</h1>
                <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-alt">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}" class="link-fx">Tableau de bord</a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">
                            <a class="link-fx" href="{{ route('roles.index') }}">Liste rôles</a>
                        </li>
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
                <p class="mb-0">{{ session('success') }}!</p>
            </div>
        @endif

        @if (session('error'))
            <div class="my-2 alert alert-danger alert-dismissable" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
                <p class="mb-0">{{ session('error') }}!</p>
            </div>
        @endif

        @livewire('elements.admin.roles-table', compact('permissions'))

        @can('roles.create')
            <div class="modal" id="create-form-modal" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <form action="{{ route('roles.store') }}" method="post">
                            @csrf
                            <div class="block block-rounded block-themed mb-0">
                                <div class="block-header bg-primary-dark">
                                    <h3 class="block-title">Nouveau rôle</h3>
                                    <div class="block-options"><button type="button" class="btn-block-option"
                                            data-dismiss="modal"><i class="fa fa-times"></i></button></div>
                                </div>
                                <div class="block-content">
                                    <div class="form-group"><label for="new-role-name">Nom du rôle</label><input
                                            class="form-control" id="new-role-name" name="name" value="{{ old('name') }}"
                                            required maxlength="255"></div>
                                    <x-permission-field :role="null" :permissions="$permissions" />
                                </div>
                                <div class="block-content block-content-full text-right border-top">
                                    <button type="button" class="btn btn-alt-secondary mr-1" data-dismiss="modal">Annuler</button>
                                    <button class="btn btn-primary">Créer le rôle</button></div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endcan
    @endsection

    @if ($errors->any())
        @section('scripts')
            <script type="text/javascript">
                const target = {{ Js::from(session('target_modal')) }};
                jQuery(`#${target}`).modal('show');
            </script>
        @endsection
    @endif

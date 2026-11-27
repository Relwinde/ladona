@extends('layouts.admin')

@section('meta')
    <title>La Dona - Profil</title>
@endsection

@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="h3 my-2">Utilisateurs</h1>
                <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-alt">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}" class="link-fx">Tableau de bord</a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">
                            <a class="link-fx" href="{{ route('users.index') }}">Liste utilisateurs</a>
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

        @livewire('elements.admin.users-table', compact('roles'))

        @can('users.create')
            <div class="modal" id="create-form-modal" tabindex="-1" role="dialog" aria-labelledby="create-form-modal"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="form">
                    <div class="modal-content">
                        <div class="block block-rounded block-themed block-transparent mb-0">
                            <div class="block-header bg-primary-dark">
                                <h3 class="block-title">Nouvel utilisateur</h3>
                                <div class="block-options">
                                    <button type="button" class="btn-block-option" data-dismiss="modal" aria-label="Close">
                                        <i class="fa fa-fw fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            <form action="{{ route('users.store') }}" method="post">
                                @csrf
                                <div class="block-content">

                                    <div class="form-group">
                                        <label for="role">
                                            <span>Role</span>
                                            <span class="text-danger">*</span>
                                        </label>
                                        <select class="custom-select @error('role') is-invalid @enderror" id="role"
                                            name="role">
                                            @foreach ($roles as $role)
                                                <option value="{{ $role->id }}">{{ $role->name }}</option>
                                            @endforeach
                                        </select>
                                        @error('role')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="firstname">Prénom</label>
                                        <input type="text" id="firstname" name="firstname"
                                            class="form-control @error('firstname') is-invalid @enderror"
                                            value="{{ old('firstname') }}" autocomplete="off" required>
                                        @error('firstname')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="lastname">Nom</label>
                                        <input type="text" id="lastname" name="lastname"
                                            class="form-control @error('lastname') is-invalid @enderror"
                                            value="{{ old('lastname') }}" autocomplete="off" required>
                                        @error('lastname')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="email">Adresse email</label>
                                        <input type="email" id="email" name="email"
                                            class="form-control @error('email') is-invalid @enderror"
                                            value="{{ old('email') }}" autocomplete="off" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="form-group mb-4">
                                        <label for="phone">Numéro de téléphone(WhatsApp)</label>
                                        <input type="tel" id="phone" name="phone"
                                            class="form-control @error('phone') is-invalid @enderror"
                                            value="{{ old('phone') }}" autocomplete="tel">
                                        @error('phone')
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
        <script type="text/javascript">
            const target = {{ Js::from(session('target_modal')) }};
            jQuery(`#${target}`).modal('show');
        </script>
    @endsection
@endif

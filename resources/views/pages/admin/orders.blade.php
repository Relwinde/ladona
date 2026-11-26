@extends('layouts.admin')

@section('meta')
    <title>La Dona - Commandes</title>
@endsection

@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="h3 my-2">Commandes</h1>
                <nav class="flex-sm-00-auto ml-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb breadcrumb-alt">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}" class="link-fx">Tableau de bord</a>
                        </li>
                        <li class="breadcrumb-item" aria-current="page">Liste des commandes</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="content">
        @livewire('elements.admin.orders-table')
    </div>
@endsection

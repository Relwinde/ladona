@extends('layouts.admin')

@section('meta')
    <title>La Dona - Stock : {{ $product->name }}</title>
@endsection

@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <div class="d-flex align-items-center my-2">
                    <img src="{{ asset('assets/img/product/' . $product->img) }}" alt="{{ $product->name }}"
                        class="rounded mr-3" style="width: 48px; height: 48px; object-fit: cover;">
                    <h1 class="h3 mb-0">Stock : {{ $product->name }}</h1>
                </div>
                <nav class="flex-sm-00-auto ml-sm-3" aria-label="Fil d’Ariane">
                    <ol class="breadcrumb breadcrumb-alt">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="link-fx">Tableau de bord</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('products.index') }}" class="link-fx">Produits</a></li>
                        <li class="breadcrumb-item" aria-current="page">Stock</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="content">
        @livewire('elements.admin.stock-movements-table', ['productId' => $product->id])
    </div>
@endsection

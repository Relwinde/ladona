@extends('layouts.main')

@section('meta')
    <title>La Dona | Accueil</title>
@endsection

@section('content')

    @include('partials.home.slider')

    @include('partials.home.about')

    @include('partials.home.services')
        
    @include('partials.home.choose')

    @include('partials.home.appointment')
        
    {{-- @include('partials.home.products') --}}
    
@endsection


    <!--********************************
			Code End  Here 
	******************************** -->

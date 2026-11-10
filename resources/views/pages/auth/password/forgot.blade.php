@extends('layouts.auth')
@section('meta')
    <title>La DONA - Réinitialiser mon mot de passe</title>
    <meta name="description" content="Fournissez votre adresse email pour réinitialiser votre mot de passe" />
@endsection

@section('content')
    <div class="woocommerce-form-login">
        <div>
            <h2 class="h-4">Mot de passe oublié</h2>
            <p>Entrez vos adresse email pour recevoir le lien de réinitialisation.</p>
        </div>

        @if (session('error'))
            <div class="alert alert-danger alert-dismissable" role="alert">
                <p class="mb-0">{{ session('error') }}</p>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">
                        <i class="fa fa-close"></i>
                    </span>
                </button>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissable" role="alert">
                <p class="mb-0">{{ session('success') }}</p>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">
                        <i class="fa fa-close"></i>
                    </span>
                </button>
            </div>
        @endif

        <form action="{{ route('auth.password.send_reset_mail') }}" method="POST">
            @csrf
            <div class="form-group">
                <input type="text" class="form-control @error('email') is-invalid @enderror" id="email"
                    name="email" placeholder="ex: exemple@gmail.com">

            </div>
            <div class="form-group row">
                <div class="col-md-6 col-xl-5">
                    <button type="submit" class="th-btn">
                        <i class="fa fa-fw fa-envelope mr-1"></i> Réinitialiser
                    </button>
                </div>
            </div>
        </form>

        <div class="mt-4 text-black">
            <p>Vous souvenez-vous de votre mot de passe? <a href="{{ route('auth.login.view') }}">Connectez-vous</a></p>
        </div>
    </div>
@endsection

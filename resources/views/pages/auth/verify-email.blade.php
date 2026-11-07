@extends('layouts.auth')

@section('meta')
    <title>La DONA - Vérifiez votre adresse email</title>
    <meta name="description" content="Confirmez votre adresse email pour activer votre compte La DONA." />
@endsection

@section('content')
    <div class="woocommerce-form-login">
        <div>
            <h2 class="h-4">Vérifiez votre adresse email</h2>
            <p>
                Un lien de vérification a été envoyé à
                <strong>{{ auth()->user()->email }}</strong>.
                Ouvrez-le pour confirmer votre adresse et activer votre compte.
            </p>
        </div>

        @if (session('success'))
            <div class="alert alert-success" role="status">
                <p class="mb-0">{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger" role="alert">
                <p class="mb-0">{{ session('error') }}</p>
            </div>
        @endif

        <form action="{{ route('verification.send') }}" method="POST">
            @csrf
            <div class="form-group row">
                <div class="col-md-8 col-xl-7">
                    <button type="submit" class="th-btn">
                        <i class="fa fa-fw fa-envelope mr-1"></i> Renvoyer le lien
                    </button>
                </div>
            </div>
        </form>

        <div class="mt-4 text-black">
            <p>Vous avez déjà vérifié votre adresse ? <a href="{{ route('auth.login.view') }}">Connectez-vous</a></p>
        </div>
    </div>
@endsection

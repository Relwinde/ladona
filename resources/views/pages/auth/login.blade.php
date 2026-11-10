@extends('layouts.auth')
@section('meta')
    <title>La DONA - Portail de connexion</title>
    <meta name="description" content="Fournissez votre adresse email et votre mot de passe pour vous connecter" />
@endsection

@section('content')
    <div class="card p-4 shadow-sm rounded-0">
        <div>
            <h2 class="h-4">Connexion</h2>
            <p>Entrez vos informations pour vous connecter à votre compte</p>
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

        <form action="{{ route('auth.login.attempt') }}" method="POST">
            @csrf
            <div class="py-3">
                <div class="form-group">
                    <label for="email">Adresse email *</label>
                    <input type="text" class="form-control @error('email') is-invalid @enderror" id="email"
                        name="email" placeholder="ex: exemple@gmail.com" required>
                    @error('email')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form-group">
                    <label for="password">Mot de passe *</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                        name="password" placeholder="Entrez votre mot de passe" required>
                    @error('password')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>
                <div class="form-group">
                    <div class="custom-checkbox">
                        <input type="checkbox" id="remember" name="remember">
                        <label for="remember">Se rappeler de moi</label>
                    </div>
                </div>
            </div>
            <div class="form-group row">
                <div class="col-md-6 col-xl-5">
                    <button type="submit" class="th-btn">
                        <i class="fa fa-fw fa-sign-in-alt mr-1"></i> Se connecter
                    </button>
                </div>
            </div>
        </form>

        <div class="mt-4 text-black">
            <p>Mot de passe oublié? <a href="{{ route('auth.password.forgot') }}">Le réinitialiser</a></p>
            <p>Vous n'avez pas encore de compte ? <a href="{{ route('auth.register.view') }}">Inscrivez-vous</a></p>
        </div>
    </div>
@endsection

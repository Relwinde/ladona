@extends('layouts.auth')

@section('meta')
    <title>La DONA - Créer un compte</title>
    <meta name="description" content="Créez votre compte La DONA." />
@endsection

@section('content')
    <div class="woocommerce-form-login">
        <div>
            <h2 class="h-4">Créer un compte</h2>
            <p>Inscrivez-vous pour accéder à votre espace La DONA.</p>
        </div>

        @if (session('error'))
            <div class="alert alert-danger" role="alert">
                <p class="mb-0">{{ session('error') }}</p>
            </div>
        @endif

        <form action="{{ route('auth.register.store') }}" method="POST">
            @csrf
            <div class="py-3">
                <div class="form-group">
                    <label for="firstname">Prénom *</label>
                    <input type="text" class="form-control @error('firstname') is-invalid @enderror" id="firstname"
                        name="firstname" value="{{ old('firstname') }}" autocomplete="given-name" required>
                    @error('firstname')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="lastname">Nom *</label>
                    <input type="text" class="form-control @error('lastname') is-invalid @enderror" id="lastname"
                        name="lastname" value="{{ old('lastname') }}" autocomplete="family-name" required>
                    @error('lastname')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Adresse email *</label>
                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                        name="email" value="{{ old('email') }}" placeholder="exemple@gmail.com"
                        autocomplete="email" required>
                    @error('email')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone">Numéro WhatsApp *</label>
                    <input type="tel" class="form-control @error('phone') is-invalid @enderror" id="phone"
                        name="phone" value="{{ old('phone') }}" placeholder="+22670XXXXXX"
                        autocomplete="phone" required>
                    @error('phone')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">Mot de passe *</label>
                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password"
                        name="password" autocomplete="new-password" required>
                    @error('password')
                        <p class="text-danger">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirmer le mot de passe *</label>
                    <input type="password" class="form-control" id="password_confirmation"
                        name="password_confirmation" autocomplete="new-password" required>
                </div>
            </div>

            <div class="form-group row">
                <div class="col-md-8 col-xl-7">
                    <button type="submit" class="th-btn">
                        <i class="fa fa-fw fa-user-plus mr-1"></i> Créer mon compte
                    </button>
                </div>
            </div>
        </form>

        <div class="mt-4 text-black">
            <p>Vous avez déjà un compte ? <a href="{{ route('auth.login.view') }}">Connectez-vous</a></p>
        </div>
    </div>
@endsection

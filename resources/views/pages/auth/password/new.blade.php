@extends('layouts.auth')
@section('meta')
    <title>La DONA - Nouveau mot de passe</title>
    <meta name="description" content="Entrez puis confirmez votre nouveau mot de passe" />
@endsection

@section('content')
    <div class="block block-rounded block-themed mb-0">
        <div class="block-header bg-primary-dark">
            <h3 class="block-title">Définissez votre nouveau mot de passe</h3>
        </div>
        <div class="block-content">
            <div class="p-sm-3 px-lg-4 py-lg-5">
                <h1 class="h2 mb-1">La DONA - Nouveau mot de passe</h1>
                <p class="text-muted">
                    Veuillez entrer puis confirmer votre nouveau mot de passe.
                </p>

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

                <form action="{{ route('auth.password.new.set') }}" method="POST">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}" autocomplete="off" required>
                    <input type="hidden" name="email" value="{{ old('email', $email) }}" required>
                    @error('email')
                        <p class="text-danger mb-0">{{ $message }}</p>
                    @enderror
                    <div class="py-3">
                        <div class="form-group">
                            <label for="password">Mot de passe</label>
                            <input type="password"
                                class="form-control form-control-alt form-control-lg @error('password') is-invalid @enderror"
                                id="password" name="password" placeholder="Entrez le mot de passe" required>
                            @error('password')
                                <p class="text-danger mb-0">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="password_confirmation">Confirmez le mot de passe</label>
                            <input type="password"
                                class="form-control form-control-alt form-control-lg @error('password') is-invalid @enderror"
                                id="password_confirmation" name="password_confirmation"
                                placeholder="Entrez à nouveau votre mot de passe" required>
                        </div>
                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="remember" name="remember">
                                <label class="custom-control-label font-w400" for="login-remember">Se rappeler de
                                    moi</label>
                            </div>
                        </div>
                    </div>
                    <div class="form-group row">
                        <div class="col-md-6 col-xl-5">
                            <button type="submit" class="btn btn-block btn-alt-primary">
                                Définir le nouveau mot de passe
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

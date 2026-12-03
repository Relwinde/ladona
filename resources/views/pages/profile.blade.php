@extends('layouts.main')

@section('meta')
    <title>La Dona | Profil</title>
@endsection

@section('content')
    <div class="container space-top space-extra-bottom">
        <div class="row justify-content-center">
            <div class="col-12 mb-4">
                <h1 class="h-2 mb-2">Mon profil</h1>
                <p class="mb-0">Gérez vos informations personnelles, votre mot de passe et vos commandes.</p>
            </div>

            @if (session('success'))
                <div class="col-12 mb-4">
                    <div class="alert alert-success mb-0" role="success">{{ session('success') }}</div>
                </div>
            @endif
<div class="col-12">
                <section class="card p-4 shadow-sm">
                    <h2 class="h-4 mb-1">Mes commandes</h2>
                    <p class="mb-4">Retrouvez ici l’historique de vos commandes.</p>

                    <div style="overflow-x: scroll;">
                        <table>
                            <thead>
                                <tr>
                                    <th>Référence</th>
                                    <th>Mode</th>
                                    <th>Statut</th>
                                    <th>Total</th>
                                    <th>Passée le</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($orders as $order)
                                    <tr>
                                        <td class="font-w600"><a href="{{ route('order.track', $order) }}">{{ $order->reference }}</a></td>
                                        <td>{{ $order->fulfillment->render() }}</td>
                                        <td>
                                            <span class="badge bg-{{ $order->status->badge() }}">{{ $order->status->render() }}</span>
                                        </td>
                                        <td class="text-nowrap">{{ number_format($order->total, 0, ',', ' ') }} FCFA</td>
                                        <td class="text-nowrap">{{ $order->created_at->format('d-m-Y à H:i') }}</td>
                                        <td class="text-nowrap">
                                            <a href="{{ route('order.track', $order) }}">{{ $order->isPayable() ? 'Payer' : 'Suivre' }}</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6">
                                            <div class="w-full text-center py-4">
                                                <p class="mb-3">Vous n’avez pas encore de commande enregistrée.</p>
                                                <a href="{{ url('/shop') }}" class="th-btn">Découvrir la boutique</a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
            
            <div class="col-lg-6 mb-4">
                <section class="card h-100 p-4 shadow-sm">
                    <h2 class="h-4 mb-1">Mes informations</h2>
                    <p class="mb-4">Modifiez votre nom, prénom, adresse email et numéro de téléphone.</p>

                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="firstname">Prénom</label>
                            <input type="text" id="firstname" name="firstname"
                                class="form-control @error('firstname') is-invalid @enderror"
                                value="{{ old('firstname', auth()->user()->firstname) }}" autocomplete="given-name"
                                required>
                            @error('firstname')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="lastname">Nom</label>
                            <input type="text" id="lastname" name="lastname"
                                class="form-control @error('lastname') is-invalid @enderror"
                                value="{{ old('lastname', auth()->user()->lastname) }}" autocomplete="family-name" required>
                            @error('lastname')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email">Adresse email</label>
                            <input type="email" id="email" name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', auth()->user()->email) }}" autocomplete="email" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-4">
                            <label for="phone">Numéro de téléphone</label>
                            <input type="tel" id="phone" name="phone"
                                class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone', auth()->user()->phone) }}" autocomplete="tel">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="th-btn">Enregistrer mes informations</button>
                    </form>
                </section>
            </div>

            <div class="col-lg-6 mb-4">
                <section class="card h-100 p-4 shadow-sm">
                    <h2 class="h-4 mb-1">Modifier mon mot de passe</h2>
                    <p class="mb-4">Saisissez votre mot de passe actuel, puis choisissez-en un nouveau.</p>

                    <form action="{{ route('profile.password.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="current_password">Mot de passe actuel</label>
                            <input type="password" id="current_password" name="current_password"
                                class="form-control @error('current_password') is-invalid @enderror"
                                autocomplete="current-password" required>
                            @error('current_password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password">Nouveau mot de passe</label>
                            <input type="password" id="password" name="password"
                                class="form-control @error('password') is-invalid @enderror" autocomplete="new-password"
                                required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-4">
                            <label for="password_confirmation">Confirmer le nouveau mot de passe</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="form-control" autocomplete="new-password" required>
                        </div>

                        <button type="submit" class="th-btn">Modifier mon mot de passe</button>
                    </form>
                </section>
            </div>

            
        </div>
    </div>
@endsection

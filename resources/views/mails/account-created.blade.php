@extends('layouts.mail')
@section('meta')
    <title>Compte créé</title>
@endsection

@section('content')
    <table align="center" width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation">
        <tbody>
            <tr>
                <td>
                    <p style="font-size:30px;line-height:24px;margin:16px 0; font-weight: 700; text-align: center;">
                        {{ __('Votre compte a été créé') }}</p>
                    <p style="margin-top: 2.5rem; font-size:18px;line-height:24px;">
                        {{ __('Bonjour cher utilisateur,') }}</p>
                    <p style="margin-top: 0.75rem; font-size:18px;line-height:24px;">
                        {{ __('Nous souhaitons vous informer que votre compte a été créer avec succès. Ci-dessous se trouve vos informations de connexion:') }}
                    </p>
                </td>
            </tr>
        </tbody>
    </table>
    <table align="center" width="100%" style="margin-top: 1.25rem;" border="0" cellpadding="0" cellspacing="0"
        role="presentation">
        <tbody>
            <tr>
                <td>
                    <div style="font-size:18px;line-height:24px;">
                        <span>{{ __('Adresse email:') }}</span>
                        <span style="text-indent: 10px;">{{ $user->email }}</span>
                    </div>
                    <div style="font-size:18px;line-height:24px;">
                        <span>{{ __('Mot de passe:') }}</span>
                        <span style="text-indent: 10px;">{{ $password }}</span>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
    <table align="center" width="100%" style="margin-top: 1.25rem; width: fit-content;" border="0" cellpadding="0"
        cellspacing="0" role="presentation">
        <tbody>
            <tr>
                <td>
                    <p class="mt-3" style="font-size:16px;line-height:24px;margin:16px 0;color: #636262;">
                        {{ __('Attention! Par mesure de sécurité, veuillez changer de mot de passe après vous êtes connecté.') }}</p>
                </td>
            </tr>
        </tbody>
    </table>
@endsection

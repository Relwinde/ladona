@extends('layouts.mail')
@section('meta')
    <title>Vérification</title>
@endsection

@section('content')
    <table align="center" width="100%" border="0" cellpadding="0" cellspacing="0" role="presentation">
        <tbody>
            <tr>
                <td>
                    <p style="font-size:30px;line-height:24px;margin:16px 0; font-weight: 700; text-align: center;">
                        {{ __('Confirmez votre adresse email') }}</p>
                    <p style="margin-top: 2.5rem; font-size:18px;line-height:24px;">
                        {{ __('Bonjour cher utilisateur,') }}</p>
                    <p style="margin-top: 0.75rem; font-size:18px;line-height:24px;">
                        {{ __('Nous sommes heureux de votre inscription. Pour commencer l\'exploration de l\'application, veuillez confirmer votre adresse e-mail.') }}
                    </p>
                </td>
            </tr>
        </tbody>
    </table>
    <table id="action" align="center" width="100%" border="0" cellpadding="0" cellspacing="0"
        role="presentation" style="margin-top: 32px;">
        <tbody>
            <tr>
                <td><a href="{{ $url }}" id="action-btn">{{ __('Confirmer mon adresse email') }}</a></td>
            </tr>
        </tbody>
    </table>
    <table align="center" width="100%" style="margin-top: 1.25rem; width: fit-content;" border="0" cellpadding="0" cellspacing="0"
        role="presentation">
        <tbody>
            <tr>
                <td>
                    <p class="mt-3" style="font-size:16px;line-height:24px;margin:16px 0;color: #636262;">
                        {{ __('Attention! Si vous n\'êtes pas auteur de cette réquête, veuillez ignorer ce email.') }}</p>
                </td>
            </tr>
        </tbody>
    </table>
@endsection

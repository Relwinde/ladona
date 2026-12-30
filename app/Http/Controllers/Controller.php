<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Throwable;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    /**
     * Logs an email that could not be sent and returns the message to show.
     * Outside production (APP_ENV != production) the real error is appended, to help debugging.
     */
    protected function mailFailure(Throwable $e, string $message): string
    {
        report($e);

        if (app()->isProduction()) {
            return $message;
        }

        return $message.' (Erreur : '.$e->getMessage().')';
    }
}

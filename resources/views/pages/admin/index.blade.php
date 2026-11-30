@extends('layouts.admin')

@section('meta')
    <title>La Dona - Dashboard</title>
@endsection

@section('content')
    <div class="bg-body-light">
        <div class="content content-full">
            <div
                class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center py-2 text-center text-sm-left">
                <div class="flex-sm-fill">
                    <h1 class="h3 font-w700 mb-2">
                        Tableau de bord principal
                    </h1>
                    <h2 class="h6 font-w500 text-muted mb-0">
                        Bienvenue <span class="text-primary font-w600">{{ auth()->user()->fullname }}</span>!
                    </h2>
                </div>
                <div class="mt-3 mt-sm-0 ml-sm-3">
                    <span class="btn btn-sm btn-alt-primary">
                        <i class="fa fa-cog"></i>
                    </span>
                    <div class="dropdown d-inline-block">
                        <button type="button" class="btn btn-sm btn-alt-primary" id="dropdown-analytics-overview"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fa fa-fw fa-calendar-alt"></i>
                            30 derniers jours
                            <i class="fa fa-fw fa-angle-down"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right font-size-sm"
                            aria-labelledby="dropdown-analytics-overview">
                            <a class="dropdown-item font-w500" href="javascript:void(0)">Cette semaine</a>
                            <a class="dropdown-item font-w500" href="javascript:void(0)">Semaine précédente</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item font-w500" href="javascript:void(0)">30 derniers jours</a>
                            <a class="dropdown-item font-w500" href="javascript:void(0)">Ce mois</a>
                            <a class="dropdown-item font-w500" href="javascript:void(0)">Mois précédent</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @livewire('elements.admin.dashboard')
@endsection

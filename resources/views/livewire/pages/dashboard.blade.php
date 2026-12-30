@use('App\Enums\DashboardFilterBy')

<div>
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
                            {{ $this->filter->render() }}
                            <i class="fa fa-fw fa-angle-down"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-right font-size-sm"
                            aria-labelledby="dropdown-analytics-overview">
                            @foreach (DashboardFilterBy::cases() as $case)
                                <button class="dropdown-item font-w500" wire:click="setFilterBy('{{ $case->value }}')">
                                    {{ $case->render() }}
                                </button>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Counts -->
    <div class="content">
        <!-- Overview -->
        <div class="row row-deck">
            <div class="col-sm-6 col-xl-3">
                <div class="block block-rounded d-flex flex-column">
                    <div
                        class="block-content block-content-full flex-grow-1 d-flex justify-content-between align-items-center">
                        <dl class="mb-0">
                            <dt class="font-size-h2 font-w700">{{ $this->counts['ordersCount'] }}</dt>
                            <dd class="text-muted mb-0">Commandes en cours</dd>
                        </dl>
                        <div class="item item-rounded bg-body">
                            <i class="fa fa-shopping-cart font-size-h3 text-primary"></i>
                        </div>
                    </div>

                    @can('orders.view')
                        <div class="block-content block-content-full block-content-sm bg-body-light font-size-sm">
                            <a class="font-w500 d-flex align-items-center" href="{{ route('orders.index') }}">
                                Voir les commandes
                                <i class="fa fa-arrow-alt-circle-right ml-1 opacity-25 font-size-base"></i>
                            </a>
                        </div>
                    @endcan
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="block block-rounded d-flex flex-column">
                    <div
                        class="block-content block-content-full flex-grow-1 d-flex justify-content-between align-items-center">
                        <dl class="mb-0">
                            <dt class="font-size-h2 font-w700">{{ $this->counts['customersCount'] }}</dt>
                            <dd class="text-muted mb-0">Nouveaux clients</dd>
                        </dl>
                        <div class="item item-rounded bg-body">
                            <i class="fa fa-users font-size-h3 text-primary"></i>
                        </div>
                    </div>

                    @can('users.view')
                        <div class="block-content block-content-full block-content-sm bg-body-light font-size-sm">
                            <a class="font-w500 d-flex align-items-center" href="{{ route('users.index') }}">
                                Voir les utilisateurs
                                <i class="fa fa-arrow-alt-circle-right ml-1 opacity-25 font-size-base"></i>
                            </a>
                        </div>
                    @endcan
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="block block-rounded d-flex flex-column">
                    <div
                        class="block-content block-content-full flex-grow-1 d-flex justify-content-between align-items-center">
                        <dl class="mb-0">
                            <dt class="font-size-h2 font-w700">{{ $this->counts['activeCustomersCount'] }}</dt>
                            <dd class="text-muted mb-0">Clients actifs</dd>
                        </dl>
                        <div class="item item-rounded bg-body">
                            <i class="fa fa-users font-size-h3 text-primary"></i>
                        </div>
                    </div>

                    @can('users.view')
                        <div class="block-content block-content-full block-content-sm bg-body-light font-size-sm">
                            <a class="font-w500 d-flex align-items-center" href="{{ route('users.index') }}">
                                Voir les utilisateurs
                                <i class="fa fa-arrow-alt-circle-right ml-1 opacity-25 font-size-base"></i>
                            </a>
                        </div>
                    @endcan
                </div>
            </div>

            <div class="col-sm-6 col-xl-3">
                <div class="block block-rounded d-flex flex-column">
                    <div
                        class="block-content block-content-full flex-grow-1 d-flex justify-content-between align-items-center">
                        <dl class="mb-0">
                            <dt class="font-size-h2 font-w700">{{ $this->counts['completedOrdersCount'] }}</dt>
                            <dd class="text-muted mb-0">Commandes abouties</dd>
                        </dl>
                        <div class="item item-rounded bg-body">
                            <i class="fa fa-check-circle font-size-h3 text-primary"></i>
                        </div>
                    </div>

                    @can('orders.view')
                        <div class="block-content block-content-full block-content-sm bg-body-light font-size-sm">
                            <a class="font-w500 d-flex align-items-center" href="{{ route('orders.index') }}">
                                Voir les commandes
                                <i class="fa fa-arrow-alt-circle-right ml-1 opacity-25 font-size-base"></i>
                            </a>
                        </div>
                    @endcan
                </div>
            </div>
        </div>

        <!-- End Overview -->

        <!-- Statistics -->

        @can('orders.view')
        <div class="row">
            <div class="col-xl-8 d-flex flex-column">
                <!-- Earnings Summary -->
                <div class="block block-rounded flex-grow-1 d-flex flex-column">
                    <div class="block-header block-header-default">
                        <h3 class="block-title">Resumé comparatif des récettes</h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" data-toggle="block-option"
                                data-action="state_toggle" data-action-mode="demo" wire:click.prevent="reloadBaseChart">
                                <i class="si si-refresh"></i>
                            </button>
                        </div>
                    </div>
                    <div class="block-content block-content-full flex-grow-1 d-flex align-items-center">
                        <canvas id="chart" wire:ignore></canvas>
                    </div>
                </div>
                <!-- END Earnings Summary -->
            </div>
            <div class="col-xl-4 d-flex flex-column">
                <!-- Last 2 Weeks -->
                <!-- Sparkline Charts (.js-sparkline class is initialized in Helpers.sparkline() -->
                <!-- For more info and examples you can check out http://omnipotent.net/jquery.sparkline/#s-about -->
                @php($sparklineStats = $this->sparklineStats)
                <div class="row row-deck flex-grow-1">
                    <div class="col-md-6 col-xl-12">
                        <div class="block block-rounded d-flex flex-column">
                            <div class="block-content block-content-full flex-grow-1 d-flex justify-content-between">
                                <dl class="mb-0">
                                    <dt class="font-size-h2 font-w700">{{ number_format($sparklineStats['orders']['total'], 0, ',', ' ') }}</dt>
                                    <dd class="text-muted mb-0">Commandes sur 14 jours</dd>
                                </dl>
                                <div>
                                    <div @class([
                                        'd-inline-block px-2 py-1 rounded-lg font-size-sm font-w600',
                                        'text-success bg-success-light' => $sparklineStats['orders']['trend']['direction'] === 'up',
                                        'text-danger bg-danger-light' => $sparklineStats['orders']['trend']['direction'] === 'down',
                                        'text-muted bg-body-light' => $sparklineStats['orders']['trend']['direction'] === 'flat',
                                    ])>
                                        <i class="fa {{ $sparklineStats['orders']['trend']['direction'] === 'flat' ? 'fa-minus' : 'fa-caret-' . $sparklineStats['orders']['trend']['direction'] }} mr-1"></i>
                                        {{ number_format(abs($sparklineStats['orders']['trend']['change']), 1, ',', ' ') }}%
                                    </div>
                                </div>
                            </div>
                            <div class="block-content p-1 text-center overflow-hidden">
                                <!-- Sparkline Line: Orders -->
                                <span class="js-sparkline" data-type="line"
                                    data-points="@json($sparklineStats['orders']['data'])" data-width="100%"
                                    data-height="70px" data-chart-range-min="0"
                                    data-line-color="{{ $sparklineStats['orders']['trend']['direction'] === 'up' ? 'rgba(70, 195, 123, .4)' : ($sparklineStats['orders']['trend']['direction'] === 'down' ? 'rgba(210, 108, 122, .4)' : 'rgba(108, 117, 125, .4)') }}"
                                    data-fill-color="{{ $sparklineStats['orders']['trend']['direction'] === 'up' ? 'rgba(70, 195, 123, .15)' : ($sparklineStats['orders']['trend']['direction'] === 'down' ? 'rgba(210, 108, 122, .15)' : 'rgba(108, 117, 125, .15)') }}" data-spot-color="transparent"
                                    data-min-spot-color="transparent" data-max-spot-color="transparent"
                                    data-highlight-spot-color="{{ $sparklineStats['orders']['trend']['direction'] === 'up' ? '#46C37B' : ($sparklineStats['orders']['trend']['direction'] === 'down' ? '#D26C7A' : '#6C757D') }}"
                                    data-highlight-line-color="{{ $sparklineStats['orders']['trend']['direction'] === 'up' ? '#46C37B' : ($sparklineStats['orders']['trend']['direction'] === 'down' ? '#D26C7A' : '#6C757D') }}"
                                    data-tooltip-suffix=" commandes" wire:ignore></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-xl-12">
                        <div class="block block-rounded d-flex flex-column">
                            <div class="block-content block-content-full flex-grow-1 d-flex justify-content-between">
                                <dl class="mb-0">
                                    <dt class="font-size-h2 font-w700">{{ number_format($sparklineStats['revenue']['total'], 0, ',', ' ') }} XOF</dt>
                                    <dd class="text-muted mb-0">Recettes sur 14 jours</dd>
                                </dl>
                                <div>
                                    <div @class([
                                        'd-inline-block px-2 py-1 rounded-lg font-size-sm font-w600',
                                        'text-success bg-success-light' => $sparklineStats['revenue']['trend']['direction'] === 'up',
                                        'text-danger bg-danger-light' => $sparklineStats['revenue']['trend']['direction'] === 'down',
                                        'text-muted bg-body-light' => $sparklineStats['revenue']['trend']['direction'] === 'flat',
                                    ])>
                                        <i class="fa {{ $sparklineStats['revenue']['trend']['direction'] === 'flat' ? 'fa-minus' : 'fa-caret-' . $sparklineStats['revenue']['trend']['direction'] }} mr-1"></i>
                                        {{ number_format(abs($sparklineStats['revenue']['trend']['change']), 1, ',', ' ') }}%
                                    </div>
                                </div>
                            </div>
                            <div class="block-content p-1 text-center overflow-hidden">
                                <!-- Sparkline Line: Earnings -->
                                <span class="js-sparkline" data-type="line"
                                    data-points="@json($sparklineStats['revenue']['data'])"
                                    data-width="100%" data-height="70px" data-chart-range-min="0"
                                    data-line-color="{{ $sparklineStats['revenue']['trend']['direction'] === 'up' ? 'rgba(70, 195, 123, .4)' : ($sparklineStats['revenue']['trend']['direction'] === 'down' ? 'rgba(210, 108, 122, .4)' : 'rgba(108, 117, 125, .4)') }}"
                                    data-fill-color="{{ $sparklineStats['revenue']['trend']['direction'] === 'up' ? 'rgba(70, 195, 123, .15)' : ($sparklineStats['revenue']['trend']['direction'] === 'down' ? 'rgba(210, 108, 122, .15)' : 'rgba(108, 117, 125, .15)') }}"
                                    data-spot-color="transparent" data-min-spot-color="transparent"
                                    data-max-spot-color="transparent"
                                    data-highlight-spot-color="{{ $sparklineStats['revenue']['trend']['direction'] === 'up' ? '#46C37B' : ($sparklineStats['revenue']['trend']['direction'] === 'down' ? '#D26C7A' : '#6C757D') }}"
                                    data-highlight-line-color="{{ $sparklineStats['revenue']['trend']['direction'] === 'up' ? '#46C37B' : ($sparklineStats['revenue']['trend']['direction'] === 'down' ? '#D26C7A' : '#6C757D') }}"
                                    data-tooltip-prefix="" data-tooltip-suffix=" XOF" wire:ignore></span>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- END Last 2 Weeks -->
            </div>
        </div>
        @endcan

        <!-- End statistics -->
    </div>
</div>


@once
    @push('scripts')
        <script src="{{ asset('assets/admin/js/plugins/chart.js/Chart.bundle.min.js') }}"></script>
        <script src="{{ asset('assets/admin/js/plugins/jquery-sparkline/jquery.sparkline.min.js') }}"></script>
    @endpush

    @can('orders.view')
    @push('scripts')
        <script>
            class DashboardChart {
                static init(datasets) {
                    Chart.defaults.global.defaultFontColor = '#495057';
                    Chart.defaults.scale.gridLines.color = 'transparent';
                    Chart.defaults.scale.gridLines.zeroLineColor = 'transparent';
                    Chart.defaults.scale.ticks.beginAtZero = true;
                    Chart.defaults.global.elements.line.borderWidth = 0;
                    Chart.defaults.global.elements.point.radius = 0;
                    Chart.defaults.global.elements.point.hoverRadius = 0;
                    Chart.defaults.global.tooltips.cornerRadius = 3;
                    Chart.defaults.global.legend.labels.boxWidth = 12;

                    new Chart(
                        jQuery('#chart'), {
                            type: 'bar',
                            data: {
                                labels: ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche'],
                                datasets: @json($this->baseChartDatasets),
                            },
                            options: {
                                tooltips: {
                                    intersect: false,
                                    callbacks: {
                                        label: function(tooltipItems, data) {
                                            return `${data.datasets[tooltipItems.datasetIndex].label}: ${tooltipItems.yLabel} XOF`;
                                        }
                                    }
                                }
                            }
                        }
                    );
                }
            }

            jQuery(() => {
                const chart = DashboardChart.init();

                One.helpers(['sparkline']);

                Livewire.on('chart-updated', (params) => {
                    const datasets = params[0];

                    if (datasets) {
                        chart.data.datasets = datasets;
                        chart.update();
                    }
                });
            });
        </script>
    @endpush
    @endcan
@endonce

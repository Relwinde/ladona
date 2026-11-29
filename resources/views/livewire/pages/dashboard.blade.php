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
                            <dt class="font-size-h2 font-w700">{{ $this->counts['categoriesCount'] }}</dt>
                            <dd class="text-muted mb-0">Nombre de catégories</dd>
                        </dl>
                        <div class="item item-rounded bg-body">
                            <i class="fa fa-tags font-size-h3 text-primary"></i>
                        </div>
                    </div>

                    @can('categories.view')
                        <div class="block-content block-content-full block-content-sm bg-body-light font-size-sm">
                            <a class="font-w500 d-flex align-items-center" href="{{ route('categories.index') }}">
                                Voir les catégories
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
                            <dt class="font-size-h2 font-w700">{{ $this->counts['productsCount'] }}</dt>
                            <dd class="text-muted mb-0">Nombre de produits</dd>
                        </dl>
                        <div class="item item-rounded bg-body">
                            <i class="fa fa-shopping-bag font-size-h3 text-primary"></i>
                        </div>
                    </div>

                    @can('products.view')
                        <div class="block-content block-content-full block-content-sm bg-body-light font-size-sm">
                            <a class="font-w500 d-flex align-items-center" href="{{ route('products.index') }}">
                                Voir les produits
                                <i class="fa fa-arrow-alt-circle-right ml-1 opacity-25 font-size-base"></i>
                            </a>
                        </div>
                    @endcan
                </div>
            </div>
        </div>
    </div>
</div>

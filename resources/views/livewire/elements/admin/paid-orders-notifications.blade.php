{{-- wire:ignore.self: Bootstrap adds the "show" class to open the menu, the poll must not remove it. --}}
<div class="dropdown d-inline-block ml-2" wire:poll.15s="poll" wire:ignore.self x-data="paidOrdersNotifier"
    x-on:paid-orders-received.window="receive($event.detail.orders)">
    <button type="button" class="btn btn-sm btn-dual" id="page-header-notifications-dropdown" data-toggle="dropdown"
        aria-haspopup="true" aria-expanded="false" aria-label="Notifications des commandes payées" wire:ignore.self>
        <i class="fa fa-fw fa-bell"></i>
        @if ($unreadCount > 0)
            <span class="badge badge-pill badge-danger">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
        @endif
    </button>

    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right p-0 border-0 font-size-sm"
        aria-labelledby="page-header-notifications-dropdown" wire:ignore.self>
        <div class="p-2 bg-primary-dark text-center rounded-top">
            <h5 class="dropdown-header text-uppercase text-white">Commandes payées</h5>
        </div>

        <ul class="nav-items mb-0" style="max-height: 360px; overflow-y: auto;">
            @forelse ($notifications as $notification)
                <li wire:key="notification-{{ $notification->id }}">
                    <a href="{{ $this->orderUrl($notification) }}" wire:click.prevent="open('{{ $notification->id }}')"
                        @class(['text-dark media py-2', 'bg-body-light' => $notification->unread()])>
                        <div class="mr-2 ml-3">
                            <i @class([
                                'fa fa-fw fa-check-circle',
                                'text-success' => $notification->unread(),
                                'text-muted' => $notification->read(),
                            ])></i>
                        </div>
                        <div class="media-body pr-2">
                            <div @class(['font-w600' => $notification->unread()])>
                                {{ $notification->data['reference'] }} · {{ $this->formatTotal($notification) }}
                            </div>
                            <div>{{ $notification->data['customer_name'] }}</div>
                            <small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                        </div>
                    </a>
                </li>
            @empty
                <li class="p-3 text-center text-muted">Aucune commande payée pour le moment.</li>
            @endforelse
        </ul>

        <div class="p-2 border-top">
            <button type="button" class="dropdown-item text-center" style="display: none;"
                x-show="canAskPermission" x-on:click="askPermission()">
                <i class="fa fa-fw fa-desktop mr-1"></i> Activer les notifications du navigateur
            </button>
            @if ($unreadCount > 0)
                <button type="button" class="dropdown-item text-center" wire:click="markAllAsRead">
                    <i class="fa fa-fw fa-check mr-1"></i> Tout marquer comme lu
                </button>
            @endif
            <a class="dropdown-item text-center" href="{{ route('orders.index', ['status' => 'paid']) }}">
                <i class="fa fa-fw fa-list mr-1"></i> Voir les commandes payées
            </a>
        </div>
    </div>

    {{-- Toasts, moved to <body> so they stay above the header and the modals. --}}
    <div wire:ignore>
        <template x-teleport="body">
            <div style="position: fixed; right: 1rem; bottom: 1rem; z-index: 1080; width: 320px; max-width: calc(100vw - 2rem);"
                role="status" aria-live="polite">
                <template x-for="toast in toasts" :key="toast.key">
                    <div class="alert alert-success shadow mb-2" role="alert">
                        <button type="button" class="close" aria-label="Fermer" x-on:click="dismiss(toast.key)">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <p class="mb-1 font-w600"><i class="fa fa-fw fa-bell mr-1"></i> Commande payée</p>
                        <p class="mb-2">
                            <span x-text="toast.reference"></span> · <span x-text="toast.total"></span><br>
                            <span x-text="toast.customer_name"></span>
                        </p>
                        <a class="btn btn-sm btn-success" :href="toast.url">Voir la commande</a>
                    </div>
                </template>
            </div>
        </template>
    </div>
</div>

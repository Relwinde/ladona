@extends('livewire.elements.admin.data-table')

@section('new-entry')
    @can('announcements.create')
        <button type="button" class="btn btn-alt-primary" data-toggle="modal" data-target="#create-form-modal">
            Nouvelle annonce
        </button>
    @endcan
@endsection

@section('tbody-content')
    @forelse ($this->items as $announcement)
        <tr>
            <td>{{ $announcement->message }}</td>
            <td class="text-nowrap">
                @if (! $announcement->starts_at && ! $announcement->ends_at)
                    Permanente
                @else
                    {{ $announcement->starts_at?->format('d-m-Y H:i') ?? '…' }}
                    → {{ $announcement->ends_at?->format('d-m-Y H:i') ?? '…' }}
                @endif
            </td>
            <td>
                @if ($announcement->isVisible())
                    <span class="badge badge-success">En ligne</span>
                @elseif (! $announcement->is_active)
                    <span class="badge badge-secondary">Désactivée</span>
                @else
                    <span class="badge badge-warning">Hors période</span>
                @endif
            </td>
            <td>{{ $announcement->created_at->format('d-m-Y') }}</td>
            <td>
                <div>
                    @can('announcements.update')
                        <x-announcements.edit-modal :announcement="$announcement" />
                    @endcan
                    @can('announcements.delete')
                        <x-announcements.delete-modal :announcement="$announcement" />
                    @endcan
                    @cannot('announcements.update')
                        @cannot('announcements.delete')
                            <span>-</span>
                        @endcannot
                    @endcannot
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="5" class="text-center">Aucune annonce trouvée</td>
        </tr>
    @endforelse
@endsection

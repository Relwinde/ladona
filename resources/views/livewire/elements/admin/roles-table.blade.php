@extends('livewire.elements.admin.data-table')

@section('new-entry')
    @can('roles.create')
        <button type="button" class="btn btn-alt-primary" data-toggle="modal" data-target="#create-form-modal">
            Nouveau rôle
        </button>
    @endcan
@endsection

@section('tbody-content')
    @forelse ($this->items as $role)
        <tr>
            <td>
                <strong>{{ $role->name }}</strong>
                @if ($role->isBuiltIn())
                    <span class="badge badge-secondary ml-1">Protégé</span>
                @endif
            </td>
            <td>{{ $role->permissions_count }}</td>
            <td>{{ $role->created_at->format('d-m-Y') }}</td>
            <td class="d-block">
                @if ($role->isBuiltIn())
                    <div>
                        <i>Aucune action pour ce rôle</i>
                    </div>
                @else
                    <div>
                        @can('roles.update')
                            <x-roles.edit-modal :role="$role" :permissions="$this->permissions" />
                        @else
                            <span> - </span>
                        @endcan
                        
                        @can('roles.delete')
                            <x-roles.delete-modal :role="$role" />
                        @else
                            <span> - </span>
                        @endcan
                    </div>

                @endif
            </td>
        </tr>
    @empty
    @endforelse
@endsection

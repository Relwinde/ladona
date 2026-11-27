@extends('livewire.elements.admin.data-table')

@section('new-entry')
    @can('users.create')
        <button type="button" class="btn btn-alt-primary" data-toggle="modal" data-target="#create-form-modal">
            Nouvel utilisateur
        </button>
    @endcan
@endsection

@section('tbody-content')
    @forelse ($this->items as $user)
        <tr>
            <td>
                <span class="badge badge-info">{{ $user->roles->first()?->name }}</span>
            </td>
            <td>{{ $user->firstname }}</td>
            <td>{{ $user->lastname }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->phone ?? ' - ' }}</td>
            <td>{{ $user->created_at->format('d-m-Y') }}</td>
            <td>{{ $user->updated_at->format('d-m-Y') }}</td>
            <td class="d-block">
                <div>
                    @can('users.update')
                        <x-users.edit-modal :user="$user" :roles="$this->roles" />
                    @else
                        <span> - </span>
                    @endcan
                    
                    @can('users.delete')
                        <x-users.delete-modal :user="$user" />
                    @else
                        <span> - </span>
                    @endcan
                </div>

            </td>
        </tr>
    @empty
        <tr>
            <td colspan="8" class="text-center">Aucun utilisateur trouvé</td>
        </tr>
    @endforelse
@endsection

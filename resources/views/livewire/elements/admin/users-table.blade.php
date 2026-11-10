@use('App\Enums\Role')
@extends('livewire.elements.admin.data-table')

@section('new-entry')
    <button type="button" class="btn btn-alt-primary" data-toggle="modal" data-target="#create-form-modal">
        Nouvel utilisateur
    </button>
@endsection

@section('tbody-content')
    @forelse ($this->items as $user)
        <tr>
            <td>
                <span @class([
                    'badge',
                    'badge-primary' => $user->role === Role::ADMIN,
                    'badge-info' => $user->role === Role::CUSTOMER,
                ])>{{ $user->role->render() }}</span>
            </td>
            <td>{{ $user->firstname }}</td>
            <td>{{ $user->lastname }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->phone ?? ' - ' }}</td>
            <td>{{ $user->created_at->format('d-m-Y') }}</td>
            <td>{{ $user->updated_at->format('d-m-Y') }}</td>
            <td class="d-block">
                <div>
                    <button class="mt-1 btn btn-sm btn-alt-info mr-lg-2" data-toggle="modal" data-target="#update-form-modal-{{ $user->id }}">
                        <i class="fa fa-pen-alt"></i>
                        <span>Modifier</span>
                    </button>
                    <button class="mt-1 btn btn-sm btn-alt-danger" data-toggle="modal" data-target="#delete-form-modal-{{ $user->id }}">
                        <i class="fa fa-trash-alt"></i>
                        <span>Supprimer</span>
                    </button>
                </div>

                <x-users.edit-modal :user="$user" />
                <x-users.delete-modal :user="$user" />
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="8" class="text-center">Aucun utilisateur trouvé</td>
        </tr>
    @endforelse
@endsection

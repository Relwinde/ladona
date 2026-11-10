@extends('livewire.elements.admin.data-table')

@section('new-entry')
    <button type="button" class="btn btn-alt-primary" data-toggle="modal" data-target="#create-form-modal">
        Nouvelle catégorie
    </button>
@endsection

@section('tbody-content')
    @forelse ($this->items as $category)
        <tr>
            <td>{{ $category->name }}</td>
            <td>{{ $category->products_count }}</td>
            <td>{{ $category->created_at->format('d-m-Y') }}</td>
            <td>{{ $category->updated_at->format('d-m-Y') }}</td>
            <td>
                <button class="mt-1 btn btn-sm btn-alt-info mr-2" data-toggle="modal" data-target="#update-form-modal-{{ $category->id }}">
                    <i class="fa fa-pen-alt"></i>
                    <span>Modifier</span>
                </button>
                <button class="mt-1 btn btn-sm btn-alt-danger" data-toggle="modal" data-target="#delete-form-modal-{{ $category->id }}">
                    <i class="fa fa-trash-alt"></i>
                    <span>Supprimer</span>
                </button>

                <x-categories.edit-modal :category="$category" />
                <x-categories.delete-modal :category="$category" />
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="4" class="text-center">Aucune catégorie trouvée</td>
        </tr>
    @endforelse
@endsection

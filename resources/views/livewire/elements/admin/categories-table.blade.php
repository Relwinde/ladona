@extends('livewire.elements.admin.data-table')

@section('new-entry')
    @can('categories.create')
        <button type="button" class="btn btn-alt-primary" data-toggle="modal" data-target="#create-form-modal">
            Nouvelle catégorie
        </button>
    @endcan
@endsection

@section('tbody-content')
    @forelse ($this->items as $category)
        <tr>
            <td>{{ $category->name }}</td>
            <td>{{ $category->products_count }}</td>
            <td>{{ $category->created_at->format('d-m-Y') }}</td>
            <td>{{ $category->updated_at->format('d-m-Y') }}</td>
            <td>
                <div>
                    @can('categories.update')
                        <x-categories.edit-modal :category="$category" />
                    @else
                        <span> - </span>
                    @endcan

                    @can('categories.delete')
                        <x-categories.delete-modal :category="$category" />
                    @else
                        <span> - </span>
                    @endcan
                </div>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="4" class="text-center">Aucune catégorie trouvée</td>
        </tr>
    @endforelse
@endsection

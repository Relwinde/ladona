@props(['role', 'permissions'])

<button class="mt-1 btn btn-sm btn-alt-info mr-lg-2" data-toggle="modal"
    data-target="#update-form-modal-{{ $role->id }}">
    <i class="fa fa-pen-alt"></i>
    <span>Modifier</span>
</button>

<div class="modal" id="update-form-modal-{{ $role->id }}" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <form action="{{ route('roles.update', $role->id) }}" method="post">
                @csrf @method('PUT')
                <div class="block block-rounded block-themed mb-0">
                    <div class="block-header bg-primary-dark">
                        <h3 class="block-title">Modifier le rôle</h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" data-dismiss="modal">
                                <i class="fa fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <div class="block-content">
                        <div class="form-group">
                            <label for="name">Nom du rôle</label>
                            <input class="form-control" id="name" name="name" value="{{ $role->name }}"
                                required />
                        </div>
                        <x-permission-field :role="$role" :permissions="$permissions" />
                    </div>

                    <div class="block-content block-content-full text-right border-top">
                        <button type="button" class="btn btn-alt-secondary" data-dismiss="modal">Annuler</button>
                        <button class="btn btn-primary">Enregistrer</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

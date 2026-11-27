@use('App\Enums\BuiltInRole')
@props(['user', 'roles'])

<button class="mt-1 btn btn-sm btn-alt-info mr-lg-2" data-toggle="modal"
    data-target="#update-form-modal-{{ $user->id }}">
    <i class="fa fa-pen-alt"></i>
    <span>Modifier</span>
</button>

<div class="modal" id="update-form-modal-{{ $user->id }}" tabindex="-1" role="dialog"
    aria-labelledby="update-form-modal-{{ $user->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="form">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Modifier l'utilisateur</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <form action="{{ route('users.update', $user->id) }}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="block-content">

                        <div class="form-group">
                            <label for="role">
                                <span>Role</span>
                                <span class="text-danger">*</span>
                            </label>
                            <select class="custom-select @error('role') is-invalid @enderror" id="role"
                                name="role">
                                @foreach ($roles as $role)
                                    <option value="{{ $role->name }}" @selected($user->roles->contains('id', $role->id))>
                                        {{ $role->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('role')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="firstname">Prénom</label>
                            <input type="text" id="firstname" name="firstname"
                                class="form-control @error('firstname') is-invalid @enderror"
                                value="{{ old('firstname', $user->firstname) }}" autocomplete="off" required>
                            @error('firstname')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="lastname">Nom</label>
                            <input type="text" id="lastname" name="lastname"
                                class="form-control @error('lastname') is-invalid @enderror"
                                value="{{ old('lastname', $user->lastname) }}" autocomplete="off" required>
                            @error('lastname')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email">Adresse email</label>
                            <input type="email" id="email" name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $user->email) }}" autocomplete="off" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-4">
                            <label for="phone">Numéro de téléphone</label>
                            <input type="tel" id="phone" name="phone"
                                class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone', $user->phone) }}" autocomplete="tel">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div
                        class="block-content block-content-full d-flex justify-content-between align-items-center border-top">
                        <button type="button" class="w-full btn btn-alt-primary mr-1"
                            data-dismiss="modal">Fermer</button>
                        <button type="submit" class="w-full btn btn-primary">Appliquer les modifications</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

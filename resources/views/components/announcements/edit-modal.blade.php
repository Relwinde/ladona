@props(['announcement'])

<button type="button" class="mt-1 btn btn-sm btn-alt-info mr-2" data-toggle="modal"
    data-target="#update-form-modal-{{ $announcement->id }}">
    <i class="fa fa-pen-alt"></i>
    <span>Modifier</span>
</button>

<div class="modal" id="update-form-modal-{{ $announcement->id }}" tabindex="-1" role="dialog"
    aria-labelledby="update-form-modal-{{ $announcement->id }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="form">
        <div class="modal-content">
            <div class="block block-rounded block-themed block-transparent mb-0">
                <div class="block-header bg-primary-dark">
                    <h3 class="block-title">Modifier l’annonce</h3>
                    <div class="block-options">
                        <button type="button" class="btn-block-option" data-dismiss="modal" aria-label="Close">
                            <i class="fa fa-fw fa-times"></i>
                        </button>
                    </div>
                </div>
                <form action="{{ route('announcements.update', $announcement->id) }}" method="post">
                    @csrf
                    @method('PUT')
                    <div class="block-content">
                        <x-announcements.fields :announcement="$announcement" />
                    </div>
                    <div class="block-content block-content-full d-flex justify-content-between align-items-center border-top">
                        <button type="button" class="w-full btn btn-alt-primary mr-1" data-dismiss="modal">Fermer</button>
                        <button type="submit" class="w-full btn btn-primary">Appliquer les modifications</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

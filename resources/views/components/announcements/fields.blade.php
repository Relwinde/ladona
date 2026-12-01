@props(['announcement' => null])

@php $suffix = $announcement ? '-' . $announcement->id : ''; @endphp

<div class="form-group mb-4">
    <label for="message{{ $suffix }}">Message <span class="text-danger">*</span></label>
    <input type="text" id="message{{ $suffix }}" name="message"
        class="form-control @error('message') is-invalid @enderror"
        value="{{ old('message', $announcement?->message) }}" maxlength="255" required
        placeholder="Ex. : -20 % sur toute la gamme minceur ce week-end !">
    @error('message')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
<div class="row">
    <div class="col-sm-6 form-group mb-4">
        <label for="starts_at{{ $suffix }}">Début</label>
        <input type="datetime-local" id="starts_at{{ $suffix }}" name="starts_at"
            class="form-control @error('starts_at') is-invalid @enderror"
            value="{{ old('starts_at', $announcement?->starts_at?->format('Y-m-d\TH:i')) }}">
        @error('starts_at')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-sm-6 form-group mb-4">
        <label for="ends_at{{ $suffix }}">Fin</label>
        <input type="datetime-local" id="ends_at{{ $suffix }}" name="ends_at"
            class="form-control @error('ends_at') is-invalid @enderror"
            value="{{ old('ends_at', $announcement?->ends_at?->format('Y-m-d\TH:i')) }}">
        @error('ends_at')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
<small class="form-text text-muted mb-3">Sans dates, l’annonce s’affiche tout de suite et sans fin.</small>
<div class="custom-control custom-checkbox mb-4">
    <input type="checkbox" class="custom-control-input" id="is_active{{ $suffix }}" name="is_active" value="1"
        @checked(old('is_active', $announcement?->is_active ?? true))>
    <label class="custom-control-label" for="is_active{{ $suffix }}">Afficher dans la bande d’annonce</label>
</div>

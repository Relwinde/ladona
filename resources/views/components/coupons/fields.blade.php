@props(['coupon' => null])

@php
    $suffix = $coupon ? '-' . $coupon->id : '';
    $type = old('type', $coupon?->type->value ?? \App\Enums\CouponType::PERCENTAGE->value);
@endphp

<div x-data="{ type: @js($type) }">
    <div class="form-group mb-4">
        <label for="code{{ $suffix }}">Code <span class="text-danger">*</span></label>
        <input type="text" id="code{{ $suffix }}" name="code" maxlength="30" required
            class="form-control text-uppercase @error('code') is-invalid @enderror"
            value="{{ old('code', $coupon?->code) }}" placeholder="Ex. : BIENVENUE10">
        <small class="form-text text-muted">Lettres, chiffres, tirets. Les clients peuvent le saisir en minuscules.</small>
        @error('code')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="row">
        <div class="col-sm-7 form-group mb-4">
            <label for="type{{ $suffix }}">Avantage <span class="text-danger">*</span></label>
            <select id="type{{ $suffix }}" name="type" x-model="type"
                class="custom-select @error('type') is-invalid @enderror">
                @foreach (\App\Enums\CouponType::cases() as $case)
                    <option value="{{ $case->value }}" @selected($type === $case->value)>{{ $case->render() }}</option>
                @endforeach
            </select>
            @error('type')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-sm-5 form-group mb-4" x-show="type === 'percentage'">
            <label for="value{{ $suffix }}">Réduction (%) <span class="text-danger">*</span></label>
            <input type="number" id="value{{ $suffix }}" name="value" min="1" max="100" step="1"
                class="form-control @error('value') is-invalid @enderror"
                value="{{ old('value', $coupon?->value) }}">
            @error('value')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="row">
        <div class="col-sm-6 form-group mb-4">
            <label for="starts_at{{ $suffix }}">Début</label>
            <input type="datetime-local" id="starts_at{{ $suffix }}" name="starts_at"
                class="form-control @error('starts_at') is-invalid @enderror"
                value="{{ old('starts_at', $coupon?->starts_at?->format('Y-m-d\TH:i')) }}">
            @error('starts_at')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="col-sm-6 form-group mb-4">
            <label for="ends_at{{ $suffix }}">Fin</label>
            <input type="datetime-local" id="ends_at{{ $suffix }}" name="ends_at"
                class="form-control @error('ends_at') is-invalid @enderror"
                value="{{ old('ends_at', $coupon?->ends_at?->format('Y-m-d\TH:i')) }}">
            @error('ends_at')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="form-group mb-4">
        <label for="max_uses{{ $suffix }}">Nombre d’utilisations maximum</label>
        <input type="number" id="max_uses{{ $suffix }}" name="max_uses" min="1" step="1"
            class="form-control @error('max_uses') is-invalid @enderror"
            value="{{ old('max_uses', $coupon?->max_uses) }}" placeholder="Illimité">
        <small class="form-text text-muted">Seules les commandes payées comptent.</small>
        @error('max_uses')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="custom-control custom-checkbox mb-2">
        <input type="checkbox" class="custom-control-input" id="once_per_customer{{ $suffix }}" name="once_per_customer" value="1"
            @checked(old('once_per_customer', $coupon?->once_per_customer ?? false))>
        <label class="custom-control-label" for="once_per_customer{{ $suffix }}">Une seule fois par client (même numéro WhatsApp)</label>
    </div>
    <div class="custom-control custom-checkbox mb-4">
        <input type="checkbox" class="custom-control-input" id="is_active{{ $suffix }}" name="is_active" value="1"
            @checked(old('is_active', $coupon?->is_active ?? true))>
        <label class="custom-control-label" for="is_active{{ $suffix }}">Actif</label>
    </div>
</div>

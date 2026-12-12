{{-- Who is buying. Needs $user, who is an empty record for a guest --}}
<fieldset class="mb-4">

    <legend>Your details</legend>

    <div class="mb-3">
        <label for="checkout-name" class="form-label">Name</label>
        <input type="text" id="checkout-name" name="name" value="{{ old('name', $user->name) }}" autocomplete="name" class="form-control @error('name') is-invalid @enderror" required>
        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label for="checkout-email" class="form-label">Email</label>
        <input type="email" id="checkout-email" name="email" value="{{ old('email', $user->email) }}" autocomplete="email" class="form-control @error('email') is-invalid @enderror" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="mb-3">
        <label for="checkout-telephone" class="form-label">Telephone <small class="text-muted">(optional)</small></label>
        <input type="tel" id="checkout-telephone" name="telephone_mobile[billing]" value="{{ old('telephone_mobile.billing', $user->address_billing->telephone_mobile) }}" autocomplete="tel" class="form-control">
    </div>

</fieldset>

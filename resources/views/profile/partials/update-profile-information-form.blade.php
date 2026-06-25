<section>
    <p class="text-muted mb-4">
        {{ __("Update your account's profile information and email address.") }}
    </p>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-4">
        @csrf
        @method('patch')

        <div class="row">
            <div class="mb-3 col-md-6">
                <label for="name" class="form-label">{{ __('Name') }}</label>
                <input class="form-control" type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name" />
                @error('name')
                    <div class="text-danger mt-1"><small>{{ $message }}</small></div>
                @enderror
            </div>

            <div class="mb-3 col-md-6">
                <label for="email" class="form-label">{{ __('Email') }}</label>
                <input class="form-control" type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="username" />
                @error('email')
                    <div class="text-danger mt-1"><small>{{ $message }}</small></div>
                @enderror

                @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                    <div class="mt-2">
                        <p class="text-sm mt-2 text-warning">
                            {{ __('Your email address is unverified.') }}

                            <button form="send-verification" class="btn btn-sm btn-outline-warning ms-2">
                                {{ __('Click here to re-send the verification email.') }}
                            </button>
                        </p>

                        @if (session('status') === 'verification-link-sent')
                            <p class="mt-2 font-medium text-sm text-success">
                                {{ __('A new verification link has been sent to your email address.') }}
                            </p>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-2 d-flex align-items-center gap-3">
            <button type="submit" class="btn btn-primary">{{ __('Save Changes') }}</button>

            @if (session('status') === 'profile-updated')
                <p class="text-success mb-0"
                   x-data="{ show: true }"
                   x-show="show"
                   x-transition
                   x-init="setTimeout(() => show = false, 2000)">
                    {{ __('Saved.') }}
                </p>
            @endif
        </div>
    </form>
</section>

<section>
    <p class="text-muted mb-4">
        {{ __('Ensure your account is using a long, random password to stay secure.') }}
    </p>

    <form method="post" action="{{ route('password.update') }}">
        @csrf
        @method('put')

        <div class="row">
            <div class="mb-3 col-md-6 form-password-toggle">
                <label class="form-label" for="update_password_current_password">{{ __('Current Password') }}</label>
                <div class="input-group input-group-merge">
                    <input class="form-control" type="password" name="current_password" id="update_password_current_password" autocomplete="current-password" />
                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                </div>
                @error('current_password', 'updatePassword')
                    <div class="text-danger mt-1"><small>{{ $message }}</small></div>
                @enderror
            </div>
        </div>

        <div class="row">
            <div class="mb-3 col-md-6 form-password-toggle">
                <label class="form-label" for="update_password_password">{{ __('New Password') }}</label>
                <div class="input-group input-group-merge">
                    <input class="form-control" type="password" name="password" id="update_password_password" autocomplete="new-password" />
                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                </div>
                @error('password', 'updatePassword')
                    <div class="text-danger mt-1"><small>{{ $message }}</small></div>
                @enderror
            </div>

            <div class="mb-3 col-md-6 form-password-toggle">
                <label class="form-label" for="update_password_password_confirmation">{{ __('Confirm Password') }}</label>
                <div class="input-group input-group-merge">
                    <input class="form-control" type="password" name="password_confirmation" id="update_password_password_confirmation" autocomplete="new-password" />
                    <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
                </div>
                @error('password_confirmation', 'updatePassword')
                    <div class="text-danger mt-1"><small>{{ $message }}</small></div>
                @enderror
            </div>
        </div>

        <div class="mt-2 d-flex align-items-center gap-3">
            <button type="submit" class="btn btn-primary">{{ __('Save') }}</button>

            @if (session('status') === 'password-updated')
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

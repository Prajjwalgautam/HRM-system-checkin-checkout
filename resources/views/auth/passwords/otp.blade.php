@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Enter OTP & Set New Password</div>

                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">{{ session('status') }}</div>
                    @endif

                    <form method="POST" action="{{ route('password.otp.verify') }}">
                        @csrf

                        <div class="row mb-3">
                            <label class="col-md-4 col-form-label text-md-end">Email Address</label>
                            <div class="col-md-6">
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                       value="{{ $email ?? old('email') }}" required>
                                @error('email')
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-md-4 col-form-label text-md-end">OTP</label>
                            <div class="col-md-6">
                                <input type="text" name="code" maxlength="6"
                                       class="form-control @error('code') is-invalid @enderror"
                                       placeholder="6-digit code" required>
                                @error('code')
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                                <small class="text-muted">Check your email inbox for the code.</small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-md-4 col-form-label text-md-end">New Password</label>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <input id="otp-password" type="password" name="password"
                                           class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
                                    <button type="button" class="btn btn-outline-secondary" id="toggle-otp-password" tabindex="-1">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                @enderror
                                <small class="text-muted">Minimum 8 characters.</small>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <label class="col-md-4 col-form-label text-md-end">Confirm Password</label>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <input id="otp-password-confirm" type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
                                    <button type="button" class="btn btn-outline-secondary" id="toggle-otp-password-confirm" tabindex="-1">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">Reset Password</button>
                            </div>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
(function() {
    function hook(idInput, idBtn) {
        const input = document.getElementById(idInput);
        const btn = document.getElementById(idBtn);
        if (!input || !btn) return;
        btn.addEventListener('click', function() {
            const isPwd = input.getAttribute('type') === 'password';
            input.setAttribute('type', isPwd ? 'text' : 'password');
            const icon = this.querySelector('i');
            if (icon) icon.className = isPwd ? 'fas fa-eye-slash' : 'fas fa-eye';
        });
    }
    hook('otp-password', 'toggle-otp-password');
    hook('otp-password-confirm', 'toggle-otp-password-confirm');
})();
</script>
@endpush
@endsection

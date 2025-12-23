@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="mb-4 text-center">
            <div class="bt-brand fs-2">Bill Tracker</div>
            <div class="bt-muted">Create account to manage bills & payments</div>
        </div>

        <div class="bt-card p-4">
            <h5 class="mb-3">Create Account</h5>

            <div id="regAlert" class="alert d-none"></div>

            <form id="registerForm">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <input name="name" type="text" class="form-control" placeholder="Your name" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            <option value="customer" selected>Customer</option>
                            <option value="company">Company</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Email</label>
                        <input name="email" type="email" class="form-control" placeholder="name@domain.com" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Password</label>
                        <input name="password" type="password" class="form-control" placeholder="Min 6 characters" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Confirm Password</label>
                        <input name="password_confirmation" type="password" class="form-control" required>
                    </div>
                </div>

                <button class="btn btn-bt w-100 text-white mt-3" type="submit">Create</button>

                <div class="text-center mt-3">
                    <span class="bt-muted">Already have an account?</span>
                    <a class="bt-link" href="{{ route('login.form') }}">Login</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    $(document).on('submit', '#registerForm', function(e) {
        e.preventDefault();

        const $alert = $('#regAlert');
        $alert.addClass('d-none').text('');

        $.ajax({
            url: "{{ route('register.submit') }}",
            type: "POST",
            data: $(this).serialize(),
            success: function(res) {
                showAlert($alert, 'success', res.message || 'Account created');
                setTimeout(() => window.location.href = res.redirect || '/', 700);
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON?.errors || {};
                    const first = Object.values(errors)[0]?.[0] || 'Validation error';
                    showAlert($alert, 'danger', first);
                } else {
                    showAlert($alert, 'danger', 'Server error occurred.');
                }
            }
        });
    });
</script>
@endpush
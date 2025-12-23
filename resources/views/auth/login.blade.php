@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-6 col-lg-5">
    <div class="mb-4 text-center">
      <div class="bt-brand fs-2">Bill Tracker</div>
      <div class="bt-muted">Track payments. Stay organized.</div>
    </div>

    <div class="bt-card p-4">
      <h5 class="mb-3">Login</h5>

      <div id="loginAlert" class="alert d-none"></div>

      <form id="loginForm">
        <div class="mb-3">
          <label class="form-label">Email</label>
          <input name="email" type="email" class="form-control" placeholder="name@company.com" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <input name="password" type="password" class="form-control" placeholder="••••••" required>
        </div>

        <button class="btn btn-bt w-100 text-white" type="submit">Sign in</button>

        <div class="text-center mt-3">
          <span class="bt-muted">No account?</span>
          <a class="bt-link" href="{{ route('register.form') }}">Create one</a>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
  $(document).on('submit', '#loginForm', function(e){
    e.preventDefault();

    const $alert = $('#loginAlert');
    $alert.addClass('d-none').text('');

    $.ajax({
      url: "{{ route('login.submit') }}",
      type: "POST",
      data: $(this).serialize(),
      success: function(res){
        showAlert($alert, 'success', res.message || 'Login ok');
        setTimeout(() => window.location.href = res.redirect || '/', 700);
      },
      error: function(xhr){
        if (xhr.status === 422) {
          const errors = xhr.responseJSON?.errors || {};
          const first = Object.values(errors)[0]?.[0] || 'Validation error';
          showAlert($alert, 'danger', first);
        } else if (xhr.status === 401) {
          showAlert($alert, 'danger', xhr.responseJSON?.message || 'Unauthorized');
        } else {
          showAlert($alert, 'danger', 'Server error occurred.');
        }
      }
    });
  });
</script>
@endpush

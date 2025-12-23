<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>Bill Tracker</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

  <style>
    body { background: #0b1220; color: #e5e7eb; }
    .bt-card { background: #0f1b33; border: 1px solid rgba(255,255,255,.08); border-radius: 16px; }
    .bt-muted { color: rgba(229,231,235,.7); }
    .bt-brand { font-weight: 800; letter-spacing: .5px; }
    .form-control, .form-select {
      background: #0b162c; border: 1px solid rgba(255,255,255,.10); color: #e5e7eb;
    }
    .form-control:focus, .form-select:focus {
      border-color: rgba(99,102,241,.8);
      box-shadow: 0 0 0 .2rem rgba(99,102,241,.15);
    }
    .btn-bt { background: #6366f1; border: none; }
    .btn-bt:hover { opacity: .95; }
    .bt-link { color: #a5b4fc; text-decoration: none; }
    .bt-link:hover { text-decoration: underline; }
  </style>
</head>
<body>
  <div class="container py-5">
    @yield('content')
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    $.ajaxSetup({
      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    function showAlert($box, type, msg) {
      $box.removeClass('d-none alert-success alert-danger alert-warning')
          .addClass('alert-' + type)
          .text(msg);
    }
  </script>

  @stack('scripts')
</body>
</html>

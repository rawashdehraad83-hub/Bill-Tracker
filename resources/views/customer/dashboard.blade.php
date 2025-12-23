@extends('layouts.app')

@section('content')
<div class="container">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <div>
      <h3 class="fw-bold">Customer Dashboard</h3>
      <p class="bt-muted mb-0">Welcome back, {{ auth()->user()->name }}</p>
    </div>

    <form method="POST" action="{{ route('logout') }}">
      @csrf
      <button class="btn btn-outline-light btn-sm">Logout</button>
    </form>
  </div>

  <div class="row g-4 mb-4">

    <div class="col-md-4">
      <div class="bt-card p-3 text-center">
        <h6 class="bt-muted">Total Bills</h6>
        <h2 class="fw-bold">5</h2>
      </div>
    </div>

    <div class="col-md-4">
      <div class="bt-card p-3 text-center">
        <h6 class="bt-muted">Paid Bills</h6>
        <h2 class="fw-bold text-success">3</h2>
      </div>
    </div>

    <div class="col-md-4">
      <div class="bt-card p-3 text-center">
        <h6 class="bt-muted">Pending Bills</h6>
        <h2 class="fw-bold text-warning">2</h2>
      </div>
    </div>

  </div>

  <div class="bt-card p-4">
    <h5 class="mb-3">My Bills</h5>

    <table class="table table-dark table-hover align-middle">
      <thead>
        <tr>
          <th>#</th>
          <th>Bill ID</th>
          <th>Amount</th>
          <th>Due Date</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>1</td>
          <td>BT-1001</td>
          <td>$120</td>
          <td>2025-01-10</td>
          <td><span class="badge bg-success">Paid</span></td>
        </tr>

        <tr>
          <td>2</td>
          <td>BT-1002</td>
          <td>$80</td>
          <td>2025-01-20</td>
          <td><span class="badge bg-warning text-dark">Pending</span></td>
        </tr>

        <tr>
          <td>3</td>
          <td>BT-1003</td>
          <td>$50</td>
          <td>2024-12-28</td>
          <td><span class="badge bg-danger">Overdue</span></td>
        </tr>
      </tbody>
    </table>
  </div>

</div>
@endsection

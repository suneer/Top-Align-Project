@extends('layouts.app')

@section('title','Copy Customers')

@section('content')
  <div class="card card-center">
    <div class="card-body text-center">
      <h3 class="card-title mb-3">Copy Customers to Customer2</h3>

      @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
      @endif

      <p>This will copy all records from <strong>cberp_customers</strong> into <strong>cberp_customers2</strong>.</p>

      <form method="post" action="{{ route('customers.copy.post') }}">
        @csrf
        <button class="btn btn-primary">Copy Data</button>
      </form>
    </div>
  </div>
@endsection

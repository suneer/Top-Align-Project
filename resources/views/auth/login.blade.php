@extends('layouts.app')

@section('title','Login')

@section('content')
<div class="card card-center">
  <div class="card-body">
    <h3 class="card-title mb-3">Sign in</h3>

    @if($errors->any())
      <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="post" action="{{ route('login.post') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required />
        </div>
        <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required />
        </div>

        <div class="d-flex align-items-center justify-content-between">
            <a href="{{ route('password.request') }}">Forgot password?</a>
            <button class="btn btn-primary">Sign in</button>
        </div>
    </form>
  </div>
</div>
@endsection

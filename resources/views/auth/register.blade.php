@extends('layouts.app')

@section('title','Register')

@section('content')
<div class="card card-center">
  <div class="card-body">
    <h3 class="card-title mb-3">Create an account</h3>

    @if($errors->any())
      <div class="alert alert-danger">{{ implode(', ', $errors->all()) }}</div>
    @endif

    <form method="post" action="{{ route('register.post') }}">
      @csrf
      <div class="mb-3">
        <label class="form-label">Name</label>
        <input name="name" class="form-control" value="{{ old('name') }}" required />
      </div>
      <div class="mb-3">
        <label class="form-label">Email</label>
        <input name="email" class="form-control" value="{{ old('email') }}" required />
      </div>
      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required />
      </div>
      <div class="mb-3">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control" required />
      </div>

      <div class="d-flex justify-content-end">
        <a class="btn btn-link me-2" href="{{ route('login') }}">Already have account?</a>
        <button class="btn btn-primary">Register</button>
      </div>
    </form>
  </div>
</div>
@endsection

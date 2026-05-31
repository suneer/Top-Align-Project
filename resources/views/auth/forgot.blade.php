@extends('layouts.app')

@section('title','Forgot Password')

@section('content')
<div class="card card-center">
    <div class="card-body">
        <h3 class="card-title mb-3">Forgot password</h3>

        @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <form method="post" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required />
            </div>
            <div class="d-flex justify-content-between">
                <a href="{{ route('login') }}">Back to login</a>
                <button class="btn btn-primary">Send reset link</button>
            </div>
        </form>
    </div>
</div>
@endsection

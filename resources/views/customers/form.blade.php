@extends('layouts.app')

@section('title', $customer->exists ? 'Edit Customer' : 'Add Customer')

@section('content')
    <div class="card card-center">
        <div class="card-body">
            <h4 class="card-title">{{ $customer->exists ? 'Edit' : 'Create' }} Customer</h4>

            @if($errors->any())
                <div class="alert alert-danger">{{ implode(', ', $errors->all()) }}</div>
            @endif

            <form method="post" action="{{ $customer->exists ? route('customers.update', $customer->customer_id) : route('customers.store') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input name="name" value="{{ old('name', $customer->name) }}" class="form-control" required />
                </div>
                <div class="mb-3">
                    <label class="form-label">Company</label>
                    <input name="company" value="{{ old('company', $customer->company) }}" class="form-control" />
                </div>
                <div class="mb-3">
                    <label class="form-label">Address</label>
                    <textarea name="address" class="form-control">{{ old('address', $customer->address) }}</textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">City</label>
                        <input name="city" value="{{ old('city', $customer->city) }}" class="form-control" />
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Postbox</label>
                        <input name="postbox" value="{{ old('postbox', $customer->postbox) }}" class="form-control" />
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Phone</label>
                        <input name="phone" value="{{ old('phone', $customer->phone) }}" class="form-control" />
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input name="email" value="{{ old('email', $customer->email) }}" class="form-control" />
                </div>

                <div class="d-flex justify-content-end">
                    <a class="btn btn-secondary me-2" href="{{ route('dashboard') }}">Back</a>
                    <button class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
@endsection


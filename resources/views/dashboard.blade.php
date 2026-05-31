@extends('layouts.app')

@section('title','Dashboard')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h3">Customers</h1>
        <div>
            <a class="btn btn-success me-2" href="{{ route('customers.create') }}">Add New</a>
        </div>
    </div>

    @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="table-responsive">
        <table id="customers" class="table table-striped table-bordered" style="width:100%">
            <thead>
                <tr>
                    <th style="width:36px"></th>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Address</th>
                    <th>City</th>
                    <th>Phone</th>
                    <th>Postbox</th>
                    <th>Region</th>
                    <th>Company</th>
                    <th>Contact Email</th>
                </tr>
                <tr id="filters">
                    <th></th>
                    <th></th>
                    <th><input class="form-control form-control-sm" type="text" placeholder="Search Name"></th>
                    <th><input class="form-control form-control-sm" type="text" placeholder="Search Address"></th>
                    <th><input class="form-control form-control-sm" type="text" placeholder="Search City"></th>
                    <th><input class="form-control form-control-sm" type="text" placeholder="Search Phone"></th>
                    <th><input class="form-control form-control-sm" type="text" placeholder="Search ZIP/Postbox"></th>
                    <th><input class="form-control form-control-sm" type="text" placeholder="Search Region"></th>
                    <th><input class="form-control form-control-sm" type="text" placeholder="Search Company"></th>
                    <th><input class="form-control form-control-sm" type="text" placeholder="Search Contact Email"></th>
                </tr>
            </thead>
        </table>
    </div>

    <div class="mt-3">
        <button id="openSelected" class="btn btn-primary">Open Selected</button>
    </div>

@endsection

@push('scripts')
<script>
    $(function(){
        const table = $('#customers').DataTable({
            processing: true,
            serverSide: false,
            ajax: { url: '{{ route('api.customers') }}', dataSrc: 'data' },
            columns: [
                { data: null, render: function(data){ return '<input type="checkbox" class="row-check" value="'+data.customer_id+'">'; }, orderable:false },
                { data: 'customer_id' },
                { data: 'name' },
                { data: 'address' },
                { data: 'city' },
                { data: 'phone' },
                { data: 'postbox' },
                { data: 'region' },
                { data: 'company' },
                { data: 'contact_email1' }
            ],
            pageLength: 10,
            lengthMenu: [10,20,50,100]
        });

        // Per-column search
        $('#customers thead tr#filters input').on('keyup change', function(){
            var idx = $(this).parent().index();
            table.column(idx).search(this.value).draw();
        });

        $('#openSelected').on('click', function(){
            const ids = [];
            $('.row-check:checked').each(function(){ ids.push($(this).val()); });
            if(ids.length===0) { bootbox ? bootbox.alert('No rows selected') : alert('No rows selected'); return; }
            ids.forEach(id => window.open('/customers/'+id+'/edit','_blank'));
        });
    });
</script>
@endpush


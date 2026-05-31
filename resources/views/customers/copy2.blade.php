@extends('layouts.app')

@section('title','Copy to Customers2')

@section('content')
  <div class="card card-center">
    <div class="card-body text-center">
      <h3 class="card-title mb-3">Copy Customers → customers2</h3>

      @if(session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
      @endif

      <p>This will copy all records from <strong>cberp_customers</strong> into <strong>customers2</strong>. This operation will replace existing data in <code>customers2</code>.</p>

      <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmModal">Copy Data</button>

      <!-- Confirmation Modal -->
      <div class="modal fade" id="confirmModal" tabindex="-1" aria-labelledby="confirmModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="confirmModalLabel">Confirm copy</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              Are you sure you want to copy all customers into <strong>customers2</strong>? Existing data in <code>customers2</code> will be replaced.
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
              <form id="autoCopyForm" method="post" action="{{ route('customers.copy2.post') }}">
                @csrf
                <button class="btn btn-danger">Yes, copy</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('scripts')
  <script>
    // Auto-submit the copy form shortly after the page loads so clicking the link
    // will navigate to this page and immediately run the copy action.
    document.addEventListener('DOMContentLoaded', function () {
      // Small delay so the page can render and any flash messages are visible
      setTimeout(function () {
        var f = document.getElementById('autoCopyForm');
        if (f) {
          f.submit();
        }
      }, 700);
    });
  </script>
@endsection

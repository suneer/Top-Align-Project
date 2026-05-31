<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Customer Align</title>
    <style>
      body { font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; margin:0; }
      .top-right { position: fixed; top: 16px; right: 16px; }
      .center { min-height: 100vh; display:flex; align-items:center; justify-content:center; }
      .card { text-align:center; padding:24px; border-radius:8px; box-shadow:0 6px 18px rgba(0,0,0,0.08); }
      a { color:#2563eb; text-decoration:none; font-weight:600; margin-left:12px; }
    </style>
  </head>
  <body>
    @if (Route::has('login'))
      <div class="top-right">
        @auth
          <a href="{{ url('/dashboard') }}">Dashboard</a>
        @else
          <a href="{{ route('login') }}">Log in</a>
          @if (Route::has('register'))
            <a href="{{ route('register') }}">Register</a>
          @endif
        @endauth
      </div>
    @endif

    <div class="center">
      <div class="card">
        <h1 style="margin:0 0 8px 0;">Customer Align</h1>
        <p style="margin:0;color:#6b7280;">Please Log in or Register to continue.</p>
      </div>
    </div>
  </body>
</html>

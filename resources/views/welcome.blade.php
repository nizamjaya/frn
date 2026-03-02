<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover"/>
    <meta http-equiv="X-UA-Compatible" content="ie=edge"/>
    <title>SIBES - Sistem Informasi Besi Tua</title>
    <!-- CSS files -->
    <link href="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/css/tabler.min.css" rel="stylesheet"/>
    <style>
      @import url('https://rsms.me/inter/inter.css');
      :root {
      	--tblr-font-sans-serif: 'Inter Var', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
      }
      body {
      	font-feature-settings: "cv03", "cv04", "cv11";
      }
    </style>
  </head>
  <body class="d-flex flex-column">
    <div class="page page-center">
      <div class="container container-tight py-4">
        <div class="text-center mb-4">
          <h1>SIBES</h1>
          <p class="text-muted">Sistem Informasi Besi Tua</p>
        </div>
        <div class="card card-md">
          <div class="card-body text-center py-4 p-sm-5">
            <h1 class="mt-5">Selamat Datang!</h1>
            <p class="text-muted">Kelola transaksi, stok, dan keuangan usaha besi tua Anda dengan mudah dan efisien.</p>
          </div>
          <div class="hr-text hr-text-center hr-text-spaceless">Mulai Sekarang</div>
          <div class="card-body">
            <div class="row">
              <div class="col">
                <a href="{{ route('login') }}" class="btn btn-primary w-100">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M14 8v-2a2 2 0 0 0 -2 -2h-7a2 2 0 0 0 -2 2v12a2 2 0 0 0 2 2h7a2 2 0 0 0 2 -2v-2" /><path d="M20 12h-13l3 -3m0 6l-3 -3" /></svg>
                  Login
                </a>
              </div>
              @if (Route::has('register'))
              <div class="col">
                <a href="{{ route('register') }}" class="btn btn-light w-100">
                  <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><circle cx="12" cy="7" r="4" /><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2" /></svg>
                  Daftar
                </a>
              </div>
              @endif
            </div>
          </div>
        </div>
        <div class="text-center text-muted mt-3">
            &copy; {{ date('Y') }} SIBES. All rights reserved.
        </div>
      </div>
    </div>
    <!-- Libs JS -->
    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@latest/dist/js/tabler.min.js"></script>
  </body>
</html>

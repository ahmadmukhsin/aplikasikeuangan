<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="Cache-Control" content="no-store" />
  <title>@yield('title', 'dashboardku')</title>

  <link rel="shortcut icon" href="{{ asset('assets/favicon.png') }}" type="image/x-icon">
  <link rel="stylesheet" href="{{ asset('assets/compiled/css/app.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/compiled/css/app-dark.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/compiled/css/iconly.css') }}">

  <link rel="manifest" href="/manifest.json">
  <meta name="theme-color" content="#4CAF50">
</head>

<body>
  <div id="app">
    <main id="main">
      @yield('content')
    </main>
  </div>

  <button id="installBtn" hidden>Install DuitBang</button>

  <script>
    let deferredPrompt;
    const installBtn = document.getElementById('installBtn');

    window.addEventListener('beforeinstallprompt', (e) => {
      e.preventDefault();
      deferredPrompt = e;
      installBtn.hidden = false;

      installBtn.addEventListener('click', () => {
        installBtn.hidden = true;
        deferredPrompt.prompt();
      });
    });
  </script>

  <script src="{{ asset('assets/static/js/initTheme.js') }}"></script>
  <script src="{{ asset('assets/static/js/components/dark.js') }}"></script>
  <script src="{{ asset('assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>
  <script src="{{ asset('assets/compiled/js/app.js') }}"></script>

  <script>
    if ('serviceWorker' in navigator) {
      navigator.serviceWorker.register('/service-worker.js')
        .then(reg => console.log('✅ Service Worker registered', reg))
        .catch(err => console.log('❌ Service Worker failed', err));
    }
  </script>

  {{-- Tempat inject script dari halaman child --}}
  @stack('scripts')
</body>

</html>
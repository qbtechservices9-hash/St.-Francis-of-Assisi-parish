<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'St. Francis Of Assisi - Awoshie Anyaa')</title>
    <link rel="icon" href="{{ $siteLogoUrl ?? asset('images/logo.jpg') }}" type="image/jpeg">
    <link rel="apple-touch-icon" href="{{ $siteLogoUrl ?? asset('images/logo.jpg') }}">
    <script>
      (function() {
        try {
          var savedTheme = localStorage.getItem('theme');
          var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
          if (savedTheme === 'dark' || (!savedTheme && prefersDark)) {
            document.documentElement.classList.add('dark');
          } else {
            document.documentElement.classList.remove('dark');
          }
        } catch (e) {}
      })();
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body class="min-h-screen site-3d flex flex-col bg-white dark:bg-slate-950 text-slate-800 dark:text-slate-100 antialiased transition-colors duration-200" data-animate="@yield('page_animate', 'true')">
    <div class="site-preloader" data-preloader aria-hidden="true">
      <div class="preloader-card">
        <img src="{{ $siteLogoUrl ?? asset('images/logo.jpg') }}" alt="Church logo" class="preloader-logo">
        <div class="preloader-spinner" aria-hidden="true"></div>
        <p class="preloader-text">Preparing a warm welcome...</p>
      </div>
    </div>
    <a href="#main-content" class="skip-link">Skip to main content</a>
    @include('partials.header')

    <main id="main-content" class="flex-1" tabindex="-1">
      @yield('content')
    </main>

    @include('partials.footer')
  </body>
</html>

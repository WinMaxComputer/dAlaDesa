
<!DOCTYPE html>
<html>
<head>
  @include('includes.head')
</head>
<body class="hold-transition fixed skin-blue sidebar-mini sidebar-collapse{{ request()->is('/') ? ' login-route' : '' }}">
<div class="wrapper">
<div class="pwa-notices">
  <div id="pwa-network-status" class="pwa-notice" role="status" aria-live="polite" hidden>
    Perangkat offline. Pesanan, pembayaran, dan transaksi lainnya memerlukan koneksi.
  </div>
  <div id="pwa-install-status" class="pwa-notice" role="status" aria-live="polite" hidden></div>
</div>
  
<header class="main-header">
  @include('includes.headmenu')
</header>
<aside class="main-sidebar">
  @include('includes.sidemenu')
</aside>
<div class="content-wrapper">
  @yield('content')
</div>
<footer class="main-footer">
  @include('includes.footer')
</footer>

<div class="control-sidebar-bg"></div>
</div>
@include('includes.footerjs')
</body>
</html>

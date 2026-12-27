
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>D' Ala Desa - RESTO</title>
  <meta name="theme-color" content="#007f44">
  <meta name="apple-mobile-web-app-capable" content="yes">
  <meta name="apple-mobile-web-app-status-bar-style" content="default">
  <meta name="apple-mobile-web-app-title" content="D' Ala Desa">
  <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
  <link rel="apple-touch-icon" href="{{ asset('icons/apple-touch-icon.png') }}">
  <script src="{{ asset('pwa.js') }}" defer></script>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="{{asset('assets/bower_components/bootstrap/dist/css/bootstrap.css')}}">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{asset('assets/bower_components/font-awesome/css/font-awesome.css')}}">
  <!-- Ionicons -->
  <link rel="stylesheet" href="{{asset('assets/bower_components/Ionicons/css/ionicons.css')}}">
  <!-- Theme style -->
  <link rel="stylesheet" href="{{asset('assets/dist/css/AdminLTE.css')}}">

  <!-- bootstrap datepicker -->
  <!-- AdminLTE Skins. Choose a skin from the css/skins
       folder instead of downloading all of them to reduce the load. -->
  <link rel="stylesheet" href="{{asset('assets/dist/css/skins/_all-skins.min.css')}}">

  <link rel="stylesheet" href="{{asset('assets/bower_components/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css')}}">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="{{asset('assets/bower_components/bootstrap-daterangepicker/daterangepicker.css')}}">
 
 
<!-- jvectormap -->
<link rel="stylesheet" href="{{asset('assets/bower_components/jvectormap/jquery-jvectormap.css')}}">
  <!-- bootstrap wysihtml5 - text editor -->
  <link rel="stylesheet" href="{{asset('assets/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css')}}">

  

  <!-- Google Font -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:400,600,700,300italic,400italic,600italic">

  <style>
    .login-route .main-sidebar,
    .login-route .sidebar-toggle {
      display: none;
    }
    .login-route .content-wrapper,
    .login-route .main-footer {
      margin-left: 0 !important;
      transform: none !important;
    }
    .pwa-notices {
      position: fixed;
      z-index: 9997;
      bottom: 16px;
      left: 50%;
      width: calc(100% - 32px);
      max-width: 600px;
      transform: translateX(-50%);
    }
    .pwa-notice {
      padding: 10px 15px;
      border-radius: 7px;
      background: #8e2a1e;
      color: #fff;
      text-align: center;
      font-weight: 600;
    }
    @media print {
      .pwa-notices { display: none; }
    }
    @media screen {
      .btn {
        border-radius: 7px;
        background-color: #286090;
        border-color: #204d74;
        color: #fff;
        text-decoration: none;
      }
      .btn:hover, .btn:focus, .btn:active {
        background-color: #204d74;
        border-color: #173a59;
        color: #fff;
        text-decoration: none;
      }
      .btn.btn-flat { border-radius: 7px; }
      .btn.btn-success, .btn.btn-outline-success {
        background-color: #007f44;
        border-color: #006c39;
        color: #fff;
      }
      .btn.btn-success:hover, .btn.btn-success:focus, .btn.btn-success:active,
      .btn.btn-outline-success:hover, .btn.btn-outline-success:focus, .btn.btn-outline-success:active {
        background-color: #006c39;
        border-color: #00572e;
        color: #fff;
      }
      .btn.btn-danger {
        background-color: #c13b2a;
        border-color: #a83224;
        color: #fff;
      }
      .btn.btn-danger:hover, .btn.btn-danger:focus, .btn.btn-danger:active {
        background-color: #a83224;
        border-color: #8e2a1e;
        color: #fff;
      }
      .btn.btn-warning {
        background-color: #986000;
        border-color: #804f00;
        color: #fff;
      }
      .btn.btn-warning:hover, .btn.btn-warning:focus, .btn.btn-warning:active {
        background-color: #804f00;
        border-color: #6b4200;
        color: #fff;
      }
      .btn:focus, .modal-header button.close:focus {
        outline: 2px solid #163f78;
        outline-offset: 2px;
      }
      .modal-header button.close {
        padding: 5px 10px;
        border-radius: 7px;
        background-color: #c13b2a;
        color: #fff;
        font-size: 14px;
        line-height: 1.5;
        opacity: 1;
        text-shadow: none;
      }
      .modal-header button.close:hover, .modal-header button.close:focus {
        background-color: #a83224;
        color: #fff;
        opacity: 1;
      }
    }
    .form-control:not(.btn) {
      border-radius: 0px;
      font-size: 2em;
    }
    .modal-mask {
     position: fixed;
     z-index: 9998;
     top: 0;
     left: 0;
     width: 100%;
     height: 100%;
     background-color: rgba(0, 0, 0, .5);
     display: table;
     transition: opacity .3s ease;
     }

     .modal-wrapper {
     display: table-cell;
     vertical-align: middle;
     max-width: 99%;
     }
     .modal-dialog{
    overflow-y: initial !important;
    max-width: 99%;
    height: 100%;
    }
    .modal-body{
        height: 80vh;
        overflow-y: auto;
    }
    @media (min-width: 992px) {
      .modal-dialog {
        max-width: 99%;
        height: 100%;
      }
    }
  </style>

  </head>

  
(function () {
  var networkStatus = document.getElementById('pwa-network-status');
  var installStatus = document.getElementById('pwa-install-status');

  function updateNetworkStatus() {
    networkStatus.hidden = navigator.onLine;
  }

  updateNetworkStatus();
  window.addEventListener('online', updateNetworkStatus);
  window.addEventListener('offline', updateNetworkStatus);

  if (!window.isSecureContext || !('serviceWorker' in navigator)) {
    installStatus.textContent = 'Instalasi aplikasi memerlukan HTTPS dan browser yang mendukung PWA.';
    installStatus.hidden = false;
    return;
  }

  navigator.serviceWorker.register('/service-worker.js').catch(function (error) {
    console.error('Gagal mengaktifkan instalasi aplikasi:', error);
    installStatus.textContent = 'Instalasi aplikasi gagal diaktifkan. Hubungi administrator.';
    installStatus.hidden = false;
  });
}());

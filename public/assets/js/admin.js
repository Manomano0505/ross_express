/* ==================================================
   Ross Tech Admin — JS (Bootstrap 5)
   Allowed: sidebar toggle, modals, simple-table UI
   No backend, no API. UI-only helpers.
   ================================================== */

(function(){
  'use strict';

  // Sidebar (mobile)
  const sidebar = document.querySelector('.rx-sidebar');
  const overlay = document.querySelector('.rx-overlay');
  const btnOpen = document.querySelector('[data-rx-sidebar-open]');
  const btnClose = document.querySelector('[data-rx-sidebar-close]');

  function openSidebar(){
    if(!sidebar || !overlay) return;
    sidebar.classList.add('show');
    overlay.classList.add('show');
  }
  function closeSidebar(){
    if(!sidebar || !overlay) return;
    sidebar.classList.remove('show');
    overlay.classList.remove('show');
  }

  if(btnOpen) btnOpen.addEventListener('click', openSidebar);
  if(btnClose) btnClose.addEventListener('click', closeSidebar);
  if(overlay) overlay.addEventListener('click', closeSidebar);

  // Close sidebar when clicking a link (mobile)
  if(sidebar){
    sidebar.addEventListener('click', (e)=>{
      const a = e.target.closest('a');
      if(!a) return;
      if(window.matchMedia('(max-width: 991.98px)').matches){
        closeSidebar();
      }
    });
  }

  // Simple-table search (UI)
  // Usage: wrap table with [data-simple-table]
  // - input: [data-st-search]
  // - rows: tbody tr
  // This is optional; tables still work without JS.
  document.querySelectorAll('[data-simple-table]').forEach((wrap)=>{
    const input = wrap.querySelector('[data-st-search]');
    const tbody = wrap.querySelector('tbody');
    if(!input || !tbody) return;

    const rows = Array.from(tbody.querySelectorAll('tr'));

    input.addEventListener('input', ()=>{
      const q = input.value.trim().toLowerCase();
      rows.forEach((tr)=>{
        const txt = tr.innerText.toLowerCase();
        tr.style.display = (!q || txt.includes(q)) ? '' : 'none';
      });
    });
  });

  // OTP modal helper: move reference into modal
  // Buttons: data-bs-toggle="modal" data-bs-target="#otpModal" data-delivery-ref="RX-..."
  const otpModalEl = document.getElementById('otpModal');
  if(otpModalEl){
    otpModalEl.addEventListener('show.bs.modal', (event)=>{
      const btn = event.relatedTarget;
      const ref = btn?.getAttribute('data-delivery-ref') || '—';
      const refNode = otpModalEl.querySelector('[data-otp-ref]');
      const input = otpModalEl.querySelector('input[name="otp"]');
      if(refNode) refNode.textContent = ref;
      if(input) input.value = '';
    });
  }

})();

      <!--begin::Footer-->
      <footer class="app-footer no-print">
        <!--begin::To the end-->
        <div class="float-end d-none d-sm-inline">Point of Sale &amp; Inventory System</div>
        <!--end::To the end-->
        <!--begin::Copyright-->
        <strong>
          Copyright &copy; 2014-2026&nbsp;
          <a href="{{ route('dashboard') }}" class="text-decoration-none">ZulMarket</a>.
        </strong>
        All rights reserved.
        <!--end::Copyright-->
      </footer>
      <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->

    <!-- Global Delete Confirmation Modal -->
    <div class="modal fade" id="globalDeleteModal" tabindex="-1" aria-labelledby="globalDeleteModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <div class="modal-header border-0 pb-0">
            <h5 class="modal-title d-flex align-items-center gap-2 text-danger" id="globalDeleteModalLabel">
              <i class="bi bi-exclamation-triangle-fill"></i>
              Konfirmasi Hapus
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <p class="mb-0">Apakah Anda yakin ingin menghapus <strong id="globalDeleteItemName">item ini</strong>? Tindakan ini tidak dapat dibatalkan.</p>
          </div>
          <div class="modal-footer border-0 pt-0">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
            <form id="globalDeleteForm" method="POST" action="">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-danger">
                <i class="bi bi-trash me-1"></i>Ya, Hapus
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)-->
    <!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)-->
    <!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)-->
    <!--begin::Required Plugin(AdminLTE)-->
    <script src="{{ asset('assets/js/adminlte.js') }}"></script>
    <!--end::Required Plugin(AdminLTE)-->
    <!--begin::OverlayScrollbars Configure-->
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);
        const isMobile = window.innerWidth <= 992;

        if (
          sidebarWrapper &&
          globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
          !isMobile
        ) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }

        // Global Delete Modal binding
        const deleteModalEl = document.getElementById('globalDeleteModal');
        if (deleteModalEl) {
          deleteModalEl.addEventListener('show.bs.modal', function (event) {
            const trigger = event.relatedTarget;
            if (!trigger) return;
            const url = trigger.getAttribute('data-delete-url') || '';
            const name = trigger.getAttribute('data-delete-name') || 'item ini';
            const form = document.getElementById('globalDeleteForm');
            const nameEl = document.getElementById('globalDeleteItemName');
            if (form) form.setAttribute('action', url);
            if (nameEl) nameEl.textContent = name;
          });
        }
      });

      window.formatRupiah = function (number) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(Math.round(Number(number) || 0));
      };
    </script>
    <!--end::OverlayScrollbars Configure-->

    @stack('scripts')
    <!--end::Script-->
  </body>
  <!--end::Body-->
</html>

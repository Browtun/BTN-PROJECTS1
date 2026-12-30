<?php
// includes/footer.php
?>
    <!-- Footer -->
    <footer class="footer mt-auto py-3 bg-light border-top">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                    <span class="text-muted">
                        &copy; <?php echo date('Y'); ?> ระบบจัดการขนส่งพัสดุ. All rights reserved.
                    </span>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <a href="#" class="text-muted text-decoration-none me-3">
                        <i class="bi bi-info-circle"></i> เกี่ยวกับเรา
                    </a>
                    <a href="#" class="text-muted text-decoration-none me-3">
                        <i class="bi bi-telephone"></i> ติดต่อเรา
                    </a>
                    <a href="#" class="text-muted text-decoration-none">
                        <i class="bi bi-envelope"></i> ช่วยเหลือ
                    </a>
                </div>
            </div>
        </div>
    </footer>

    <!-- Go to top button -->
    <button id="go-top" class="btn btn-primary rounded-circle">
        <i class="bi bi-arrow-up"></i>
    </button>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    
    <!-- Select2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <!-- Sweetalert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.10.1/dist/sweetalert2.all.min.js"></script>
    
    <!-- Custom JS -->
    <script src="/delivery-system/js/script.js"></script>

    <script>
    $(document).ready(function() {
        // Initialize DataTables
        $('.datatable').DataTable({
            responsive: true,
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.7/i18n/th.json'
            }
        });

        // Initialize Select2
        $('.select2').select2({
            theme: 'bootstrap-5'
        });

        // Preloader
        $(window).on('load', function() {
            $('#preloader').fadeOut();
        });

        // Go to top button
        $(window).scroll(function() {
            if ($(this).scrollTop() > 100) {
                $('#go-top').fadeIn();
            } else {
                $('#go-top').fadeOut();
            }
        });

        $('#go-top').click(function() {
            $('html, body').animate({scrollTop : 0}, 800);
            return false;
        });
    });
    </script>
</body>
</html>
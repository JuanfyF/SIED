    </div>

    <!-- Footer -->
    <footer>
        <svg width="100%" height="30" viewBox="0 0 1200 30" fill="none" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none" style="display: block; margin-bottom: -1px;">
            <path d="M0 30 L100 12 L150 16 L250 5 L350 14 L450 3 L550 12 L650 7 L750 13 L850 4 L950 10 L1050 6 L1150 14 L1200 30 Z" fill="#2D3436"/>
        </svg>
        <div style="padding: 1rem 0;">
            <div style="font-family: var(--font-display); font-weight: 600; margin-bottom: 0.25rem;">SIED — Sistema de Inventario</div>
            <div>GAD Cantonal Guaranda &copy; 2022</div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
    <script>
        // Sidebar Toggle
        document.getElementById('sidebarToggle')?.addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('layoutSidenav_nav').classList.toggle('show');
        });

        // Form Validation
        (function() {
            'use strict'
            var forms = document.querySelectorAll('.needs-validation')
            Array.prototype.slice.call(forms)
                .forEach(function(form) {
                    form.addEventListener('submit', function(event) {
                        if (!form.checkValidity()) {
                            event.preventDefault()
                            event.stopPropagation()
                        }
                        form.classList.add('was-validated')
                    }, false)
                })
        })();
    </script>
</body>

</html>

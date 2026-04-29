    </div> <!-- End container-fluid -->
    </div> <!-- End content -->

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        $(document).ready(function () {
            // Sidebar toggle
            $('#sidebarCollapse').on('click', function () {
                $('#sidebar, #content').toggleClass('active');
            });

            // Dark Mode Toggle
            const toggle = document.getElementById('darkModeToggle');
            const html = document.documentElement;
            
            // Check saved preference
            if (localStorage.getItem('theme') === 'dark') {
                html.setAttribute('data-bs-theme', 'dark');
                if(toggle) toggle.innerHTML = '<i class="bi bi-sun"></i>';
            }

            if(toggle) {
                toggle.addEventListener('click', () => {
                    if (html.getAttribute('data-bs-theme') === 'dark') {
                        html.setAttribute('data-bs-theme', 'light');
                        localStorage.setItem('theme', 'light');
                        toggle.innerHTML = '<i class="bi bi-moon-stars"></i>';
                    } else {
                        html.setAttribute('data-bs-theme', 'dark');
                        localStorage.setItem('theme', 'dark');
                        toggle.innerHTML = '<i class="bi bi-sun"></i>';
                    }
                });
            }
        });

        // Global Delete Confirmation
        function confirmDelete(id) {
            if (confirm('Are you sure you want to delete this record?')) {
                window.location.href = '/student_record_system/students/delete_student.php?id=' + id;
            }
        }
    </script>
</body>
</html>

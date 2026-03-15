        </div> <!-- max-w-7xl -->
        </div> <!-- p-4 md:p-6 -->

        <!-- Footer -->
        <footer class="bg-white border-t border-gray-200 py-6 mt-auto flex-shrink-0">
            <div class="max-w-7xl mx-auto px-4 md:px-6">
                <div class="flex flex-col md:flex-row justify-between items-center space-y-4 md:space-y-0">
                    <div class="text-gray-600 text-sm">
                        &copy; <?= date('Y') ?> <?= APP_NAME ?>. All rights reserved.
                    </div>
                    <div class="flex space-x-6">
                        <a href="#" class="text-gray-500 hover:text-primary-600 transition-colors text-sm">
                            Privacy Policy
                        </a>
                        <a href="#" class="text-gray-500 hover:text-primary-600 transition-colors text-sm">
                            Terms of Service
                        </a>
                        <a href="#" class="text-gray-500 hover:text-primary-600 transition-colors text-sm">
                            Support
                        </a>
                    </div>
                </div>
            </div>
        </footer>
        </div> <!-- main-content-scrollable -->
        </div> <!-- content-wrapper -->
        </div> <!-- main-container -->

        <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
        <script>
            // Mobile menu functionality
            document.addEventListener('DOMContentLoaded', function() {
                const mobileMenuButton = document.getElementById('mobileMenuButton');
                const sidebar = document.getElementById('sidebar');
                const mobileOverlay = document.getElementById('mobileOverlay');

                function toggleMobileMenu() {
                    sidebar.classList.toggle('mobile-menu-open');
                    sidebar.classList.toggle('mobile-menu-closed');
                    mobileOverlay.classList.toggle('hidden');
                    document.body.classList.toggle('overflow-hidden');
                }

                if (mobileMenuButton && sidebar && mobileOverlay) {
                    mobileMenuButton.addEventListener('click', toggleMobileMenu);
                    mobileOverlay.addEventListener('click', toggleMobileMenu);
                }

                // Close mobile menu when clicking on a link
                const navLinks = document.querySelectorAll('aside a');
                navLinks.forEach(link => {
                    link.addEventListener('click', function() {
                        if (window.innerWidth < 768) {
                            toggleMobileMenu();
                        }
                    });
                });

                // Handle window resize
                window.addEventListener('resize', function() {
                    if (window.innerWidth >= 768) {
                        sidebar.classList.remove('mobile-menu-open', 'mobile-menu-closed');
                        if (mobileOverlay) mobileOverlay.classList.add('hidden');
                        document.body.classList.remove('overflow-hidden');
                    } else {
                        sidebar.classList.add('mobile-menu-closed');
                        sidebar.classList.remove('mobile-menu-open');
                    }
                });
            });
        </script>
        </body>

        </html>
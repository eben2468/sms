<?php if(isLoggedIn() && $page !== 'login' && $page !== 'forgot-password'): ?>
            </main>
            <footer class="bg-white p-4 shadow-inner mt-auto">
                <div class="text-center text-sm text-gray-600">
                    &copy; <?php echo date('Y'); ?> <?php echo SITE_NAME; ?> | All Rights Reserved
                </div>
            </footer>
        </div>
    </div>
<?php else: ?>
    </div>
<?php endif; ?>

<!-- Alpine.js -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Custom JS -->
<script src="<?php echo SITE_URL; ?>/assets/js/main.js"></script>

<script>
    // Mobile sidebar toggle
    document.addEventListener('DOMContentLoaded', function() {
        const mobileMenuButton = document.getElementById('mobile-menu-button');
        const closeSidebarButton = document.getElementById('close-sidebar');
        const mobileSidebar = document.getElementById('mobile-sidebar');
        
        if (mobileMenuButton && mobileSidebar) {
            mobileMenuButton.addEventListener('click', function() {
                mobileSidebar.classList.toggle('hidden');
            });
        }
        
        if (closeSidebarButton && mobileSidebar) {
            closeSidebarButton.addEventListener('click', function() {
                mobileSidebar.classList.add('hidden');
            });
        }
    });
</script>
</body>
</html> 
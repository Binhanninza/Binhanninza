            <footer class="content-footer footer bg-footer-theme">
              <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
                <div class="mb-2 mb-md-0">
                  © <script>document.write(new Date().getFullYear());</script>
                  , made with ❤️ by <a href="#" target="_blank" class="footer-link fw-bolder"><?php echo isset($CMS['site_name']) ? $CMS['site_name'] : 'VIETRUST MMO'; ?></a>
                </div>
              </div>
            </footer>
            
            <div class="content-backdrop fade"></div>
          </div> </div> </div> <div class="layout-overlay layout-menu-toggle"></div>
      
    </div> <script src="/assets/vendor/libs/jquery/jquery.js"></script>
    <script src="/assets/vendor/libs/popper/popper.js"></script>
    <script src="/assets/vendor/js/bootstrap.js"></script>
    <script src="/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    
    <script src="/assets/vendor/js/menu.js"></script>
    <script src="/assets/js/main.js"></script>
    
    <script async defer src="https://buttons.github.io/buttons.js"></script>
    
    <script>
    document.addEventListener("DOMContentLoaded", function() {
        const themeBtn = document.getElementById('btn-theme-toggle');
        const themeIcon = document.getElementById('icon-theme');
        const html = document.documentElement;
        function updateIcon(isDark) { if (isDark) { themeIcon.classList.remove('bx-moon'); themeIcon.classList.add('bx-sun'); } else { themeIcon.classList.remove('bx-sun'); themeIcon.classList.add('bx-moon'); } }
        if (localStorage.getItem('theme') === 'dark') { updateIcon(true); }
        if (themeBtn) { themeBtn.addEventListener('click', function(e) { e.preventDefault(); if (html.classList.contains('dark-mode')) { html.classList.remove('dark-mode'); localStorage.setItem('theme', 'light'); updateIcon(false); } else { html.classList.add('dark-mode'); localStorage.setItem('theme', 'dark'); updateIcon(true); } }); }
    });
    </script>
</body>
</html>

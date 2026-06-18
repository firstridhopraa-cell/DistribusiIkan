document.addEventListener('DOMContentLoaded', function() {
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.main-content');
    const overlay = document.getElementById('sidebar-overlay');

    if (sidebarToggle) {
        sidebarToggle.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('open');
                overlay.classList.toggle('active');
            } else {
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('expanded');
            }
        });
    }

    if (overlay) {
        overlay.addEventListener('click', function() {
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
        });
    }

    // Auto highlight active menu
    const currentUrl = window.location.href;
    const menuLinks = document.querySelectorAll('.sidebar-menu li a');
    
    let isMenuFound = false;
    menuLinks.forEach(link => {
        if (currentUrl.includes(link.getAttribute('href'))) {
            // Ignore index.php match if the url actually contains another page
            if (link.getAttribute('href') === 'index.php' && currentUrl.includes('.php') && !currentUrl.includes('index.php')) {
                // skip
            } else {
                link.classList.add('active');
                isMenuFound = true;
            }
        }
        
        // Close sidebar on mobile when a link is clicked
        link.addEventListener('click', function() {
            if (window.innerWidth <= 768) {
                sidebar.classList.remove('open');
                if (overlay) overlay.classList.remove('active');
            }
        });
    });
    
    // Default to Dashboard if nothing matches
    if (!isMenuFound && currentUrl.endsWith('/admin/')) {
        const dashLink = document.querySelector('a[href="index.php"]');
        if(dashLink) dashLink.classList.add('active');
    }

    // Auto fade alerts
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 3000);
    });
});

function confirmDelete(url) {
    if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
        window.location.href = url;
    }
}

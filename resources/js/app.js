// Toggle Mobile Menu
const btnHamburger = document.getElementById('btnHamburger');
const mobileMenu = document.getElementById('mobileMenu');

if (btnHamburger && mobileMenu) {
    btnHamburger.addEventListener('click', function() {
        const isExpanded = this.getAttribute('aria-expanded') === 'true';
        this.setAttribute('aria-expanded', !isExpanded);
        mobileMenu.classList.toggle('hidden');
    });
}

// Close mobile menu when clicking on a link
const mobileLinks = mobileMenu?.querySelectorAll('a');
if (mobileLinks) {
    mobileLinks.forEach(link => {
        link.addEventListener('click', () => {
            btnHamburger.setAttribute('aria-expanded', 'false');
            mobileMenu.classList.add('hidden');
        });
    });
}

// Desktop Dropdown Menus
const btnSivitasMenu = document.getElementById('btnSivitasMenu');
const sivitasMenu = document.getElementById('sivitasMenu');
const btnAdminMenu = document.getElementById('btnAdminMenu');
const adminMenu = document.getElementById('adminMenu');

if (btnSivitasMenu && sivitasMenu) {
    btnSivitasMenu.addEventListener('click', function() {
        sivitasMenu.classList.toggle('hidden');
        // Close admin menu when opening sivitas menu
        if (adminMenu) adminMenu.classList.add('hidden');
    });
}

if (btnAdminMenu && adminMenu) {
    btnAdminMenu.addEventListener('click', function() {
        adminMenu.classList.toggle('hidden');
        // Close sivitas menu when opening admin menu
        if (sivitasMenu) sivitasMenu.classList.add('hidden');
    });
}

// Close dropdowns when clicking outside
document.addEventListener('click', function(event) {
    const isClickInsideSivitas = event.target.closest('#btnSivitasMenu') || event.target.closest('#sivitasMenu');
    const isClickInsideAdmin = event.target.closest('#btnAdminMenu') || event.target.closest('#adminMenu');
    
    if (!isClickInsideSivitas && sivitasMenu) {
        sivitasMenu.classList.add('hidden');
    }
    if (!isClickInsideAdmin && adminMenu) {
        adminMenu.classList.add('hidden');
    }
});

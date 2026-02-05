// --- Mobile Sidebar Logic ---
const sidebar = document.getElementById('sidebar');
const sidebarToggle = document.getElementById('sidebarToggle');
const overlay = document.getElementById('sidebarOverlay');

function toggleSidebar() {
    sidebar.classList.toggle('show');
    overlay.classList.toggle('show');
}

if(sidebarToggle){
    sidebarToggle.addEventListener('click', toggleSidebar);
}

if(overlay){
    overlay.addEventListener('click', toggleSidebar);
}

// --- Logout ---
function logout() {
    if(confirm('Apakah anda yakin ingin keluar?')) {
        // This should be a form submission to a logout route
        // For now, we can simulate it, but it will be handled by Laravel auth
        document.getElementById('logout-form').submit();
    }
}

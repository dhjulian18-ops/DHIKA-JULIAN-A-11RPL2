</div><!-- end main-content -->

<script>
function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    sidebar.classList.toggle('open');
    overlay.classList.toggle('open');
}

function confirmDelete(id) {
    if (confirm('Hapus menu ini? Tindakan tidak dapat dibatalkan.')) {
        window.location.href = 'delete.php?id=' + id;
    }
}
</script>
</body>
</html>

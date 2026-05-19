<footer class="bg-dark text-white text-center py-3 mt-auto">
    <div class="container">
        <small>
            &copy; <?php echo date('Y'); ?> - Panel cliente | Sitio Todo Menos Hambre
        </small>
    </div>
</footer>

<!-- Bootstrap JS (necesario para navbar responsive, modals, etc.) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-favorito').forEach(boton => {
        boton.addEventListener('click', function() {
            const idMenu = this.getAttribute('data-idmenu');
            const idUsuario = this.getAttribute('data-idusuario');
            const icono = this.querySelector('i');

            if (idUsuario == 0) {
                alert("Debes iniciar sesión para agregar a favoritos");
                return;
            }

            // Llamada al servidor
            fetch(`favoritos.php?idMenu=${idMenu}&idUsuario=${idUsuario}`)
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'added') {
                        // Cambiar a corazón lleno
                        icono.classList.replace('bi-heart', 'bi-heart-fill');
                        this.classList.replace('btn-outline-danger', 'btn-danger');
                    } else if (data.status === 'removed') {
                        // Cambiar a corazón vacío
                        icono.classList.replace('bi-heart-fill', 'bi-heart');
                        this.classList.replace('btn-danger', 'btn-outline-danger');
                    }
                })
                .catch(error => console.error('Error:', error));
        });
    });
});
</script>
</body>

</html>
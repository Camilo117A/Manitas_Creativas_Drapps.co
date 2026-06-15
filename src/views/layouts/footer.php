<footer>
    <div class="container">
        <div class="row gy-3 align-items-center">
            <div class="col-md-6">
                <div class="footer-brand">🎨 Manitas <span>Creativas</span></div>
                <p class="mt-2 mb-0" style="font-size:0.88rem;">Espacio de aprendizaje creativo para niños y jóvenes.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <a href="#" class="text-white-50 me-3 text-decoration-none">Inicio</a>
                <a href="#servicios" class="text-white-50 me-3 text-decoration-none">Servicios</a>
                <a href="#noticias" class="text-white-50 me-3 text-decoration-none">Noticias</a>
                <a href="#contacto" class="text-white-50 text-decoration-none">Contacto</a>
            </div>
        </div>
        <div class="footer-bottom">
            🎨 Manitas Creativas &mdash; <?php echo date('Y'); ?> &mdash; Desarrollado con PHP + Docker
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function enviarFormulario() {
    const nombre   = document.getElementById('parent_name').value;
    const telefono = document.getElementById('phone').value;
    const correo   = document.getElementById('email').value;
    const msg      = document.getElementById('form-msg');

    if (!nombre || !telefono || !correo) {
        msg.style.display = 'block';
        msg.innerHTML = '<div class="alert alert-danger">⚠️ Por favor completa los campos obligatorios.</div>';
        return;
    }

    const formData = new FormData();
    formData.append('parent_name',     nombre);
    formData.append('phone',           telefono);
    formData.append('email',           correo);
    formData.append('message',         document.getElementById('message').value);
    formData.append('target_level_id', document.getElementById('target_level_id').value);

    fetch('/forms/index.php', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
        msg.style.display = 'block';
        if (data.success) {
            msg.innerHTML = '<div class="alert alert-success">✅ ' + data.message + '</div>';
            document.getElementById('parent_name').value = '';
            document.getElementById('phone').value = '';
            document.getElementById('email').value = '';
            document.getElementById('message').value = '';
            document.getElementById('target_level_id').value = '';
        } else {
            msg.innerHTML = '<div class="alert alert-danger">⚠️ ' + data.message + '</div>';
        }
    })
    .catch(() => {
        msg.style.display = 'block';
        msg.innerHTML = '<div class="alert alert-danger">⚠️ Error al enviar. Intenta de nuevo.</div>';
    });
}

document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', e => {
        const target = document.querySelector(a.getAttribute('href'));
        if (target) { e.preventDefault(); target.scrollIntoView({ behavior: 'smooth' }); }
    });
});
</script>
</body>
</html>

<footer class="site-footer">
  <div class="container footer-grid">
    <div>
      <h4>iLUXE</h4>
      <p>Tienda online premium especializada en productos Apple originales. Tecnología, calidad y confianza.</p>
      <p class="footer-contact">Bogotá, Colombia<br>WhatsApp: <a href="https://wa.me/573001234567" target="_blank" rel="noopener">+57 300 123 4567</a></p>
    </div>
    <div>
      <h5>Tienda</h5>
      <a href="<?= url('productos.php?categoria=iphone') ?>">iPhone</a>
      <a href="<?= url('productos.php?categoria=mac') ?>">Mac</a>
      <a href="<?= url('productos.php?categoria=ipad') ?>">iPad</a>
      <a href="<?= url('productos.php?categoria=apple-watch') ?>">Apple Watch</a>
      <a href="<?= url('productos.php?categoria=airpods') ?>">AirPods</a>
      <a href="<?= url('productos.php?categoria=accesorios') ?>">Accesorios</a>
    </div>
    <div>
      <h5>Información</h5>
      <a href="<?= url('contacto.php') ?>">Contacto</a>
      <a href="<?= url('politicas.php#privacidad') ?>">Políticas de privacidad</a>
      <a href="<?= url('politicas.php#terminos') ?>">Términos y condiciones</a>
      <a href="<?= url('politicas.php#cambios') ?>">Cambios y devoluciones</a>
    </div>
    <div>
      <h5>Cuenta</h5>
      <a href="<?= url('login.php') ?>">Iniciar sesión</a>
      <a href="<?= url('registro.php') ?>">Crear cuenta</a>
      <a href="<?= url('carrito.php') ?>">Carrito</a>
      <a href="<?= url('admin/index.php') ?>">Administración</a>
    </div>
  </div>
  <div class="footer-bottom container">
    <p>© <?= date('Y') ?> iLUXE. Todos los derechos reservados. Productos Apple son marcas registradas de Apple Inc.</p>
  </div>
</footer>

<a class="whatsapp-float" href="https://wa.me/573001234567?text=Hola,%20quiero%20información%20sobre%20productos%20Apple" target="_blank" rel="noopener" aria-label="WhatsApp">
  <svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor"><path d="M20.5 3.5A11.9 11.9 0 0 0 12 0C5.4 0 0 5.4 0 12c0 2.1.6 4.2 1.6 6L0 24l6.2-1.6c1.7.9 3.7 1.4 5.8 1.4 6.6 0 12-5.4 12-12 0-3.2-1.3-6.2-3.5-8.3zM12 21.5c-1.9 0-3.7-.5-5.2-1.5l-.4-.2-3.7 1 1-3.6-.2-.4A9.5 9.5 0 0 1 2.5 12C2.5 6.8 6.8 2.5 12 2.5S21.5 6.8 21.5 12 17.2 21.5 12 21.5zm5.3-7.1c-.3-.1-1.7-.8-2-1-.3-.1-.5-.1-.7.1-.2.3-.8 1-.9 1.2-.2.2-.3.2-.6.1-.3-.1-1.2-.5-2.3-1.4-.9-.8-1.4-1.7-1.6-2-.2-.3 0-.5.1-.6l.4-.5c.1-.2.2-.3.3-.5.1-.2 0-.4 0-.5-.1-.1-.7-1.6-.9-2.2-.2-.6-.5-.5-.7-.5h-.6c-.2 0-.5.1-.8.4-.3.3-1 1-1 2.4s1.1 2.8 1.2 3c.1.2 2.1 3.2 5.1 4.5.7.3 1.3.5 1.7.6.7.2 1.4.2 1.9.1.6-.1 1.7-.7 2-1.4.2-.7.2-1.2.2-1.4-.1-.1-.3-.2-.6-.3z"/></svg>
</a>

<div id="toast" class="toast"></div>

<script src="<?= url('assets/js/main.js') ?>"></script>
<script src="<?= url('assets/js/carrito.js') ?>"></script>
<script src="<?= url('assets/js/productos.js') ?>"></script>
</body>
</html>
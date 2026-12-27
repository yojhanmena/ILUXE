<?php
require_once __DIR__ . '/includes/funciones.php';
iniciarSesion();
$tituloPagina = 'Políticas';
include __DIR__ . '/includes/header.php';
include __DIR__ . '/includes/navbar.php';
?>
<section class="container page-head"><h1>Políticas</h1></section>
<section class="container politicas">
  <h2 id="privacidad">Política de privacidad</h2>
  <p>En iLUXE respetamos tu privacidad. Los datos que nos proporcionas se utilizan únicamente para procesar tus pedidos, gestionar tu cuenta y enviarte información relacionada con tu compra. No compartimos tu información con terceros sin tu consentimiento.</p>
  <h2 id="terminos">Términos y condiciones</h2>
  <p>Al realizar una compra en iLUXE aceptas que todos los productos son originales Apple y cuentan con garantía según las condiciones de Apple Colombia. Los precios están expresados en pesos colombianos (COP) e incluyen impuestos. El envío es gratuito en compras superiores a $1.500.000 COP.</p>
  <h2 id="cambios">Política de cambios y devoluciones</h2>
  <p>Puedes solicitar el cambio o devolución de tu producto dentro de los 5 días hábiles siguientes a la entrega, siempre que el producto esté en perfecto estado, con su empaque original y accesorios completos. Los productos personalizados o abiertos pueden estar sujetos a condiciones especiales.</p>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
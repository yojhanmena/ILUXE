<?php
// Requiere $prod
$tieneOferta = !empty($prod['precio_anterior']) && (float)$prod['precio_anterior'] > (float)$prod['precio'];
$link = url('producto.php?slug=' . urlencode($prod['slug']));
?>
<article class="product-card reveal">
  <a href="<?= $link ?>" class="product-card-img">
    <?php if ((int)$prod['nuevo'] === 1): ?><span class="badge badge-new">Nuevo</span><?php endif; ?>
    <?php if ($tieneOferta): ?><span class="badge badge-offer">Oferta</span><?php endif; ?>
    <img src="<?= esc($prod['imagen_principal']) ?>" alt="<?= esc($prod['nombre']) ?>" loading="lazy">
  </a>
  <div class="product-card-body">
    <p class="product-category"><?= esc($prod['categoria_nombre'] ?? '') ?></p>
    <h3 class="product-name"><a href="<?= $link ?>"><?= esc($prod['nombre']) ?></a></h3>
    <p class="product-desc"><?= esc($prod['descripcion_corta'] ?? '') ?></p>
    <div class="product-price">
      <?php if ($tieneOferta): ?><span class="price-old"><?= formatear_precio((float)$prod['precio_anterior']) ?></span><?php endif; ?>
      <span class="price-now"><?= formatear_precio((float)$prod['precio']) ?></span>
    </div>
    <div class="product-actions">
      <a href="<?= $link ?>" class="btn btn-outline">Ver producto</a>
      <button class="btn btn-primary btn-add-cart" data-id="<?= (int)$prod['id'] ?>" <?= (int)$prod['stock'] <= 0 ? 'disabled' : '' ?>>
        <?= (int)$prod['stock'] <= 0 ? 'Agotado' : 'Agregar' ?>
      </button>
    </div>
  </div>
</article>
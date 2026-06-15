<?php if (!isset($contacto)) { $contacto = null; } ?>

<section class="card shadow-sm mb-4">
    <div class="card-body">
        <h1 class="h3 mb-3">Contacto</h1>

        <p>
            Este formulario envía los datos al servidor utilizando el método POST. 
            Al enviar el formulario, los datos se procesan en el servidor y se muestran en la misma página.
            
        </p>

        <form method="POST" action="index.php?accion=contacto" class="row g-3">
            <div class="col-md-6">
                <label for="nombre" class="form-label">Nombre</label>
                <input type="text" name="nombre" id="nombre" class="form-control" required>
            </div>

            <div class="col-md-6">
                <label for="correo" class="form-label">Correo electrónico</label>
                <input type="email" name="correo" id="correo" class="form-control" required>
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-dark">Enviar</button>
            </div>
        </form>
    </div>
</section>

<?php if ($contacto instanceof ContactoModelo): ?>
    <section class="card border-success shadow-sm">
        <div class="card-body">
            <h2 class="h4 text-success">Datos enviados por POST</h2>
            <p>Nombre: <strong><?= e($contacto->getNombre()) ?></strong></p>
            <p>Correo electrónico: <strong><?= e($contacto->getCorreo()) ?></strong></p>
        </div>
    </section>
<?php endif; ?>

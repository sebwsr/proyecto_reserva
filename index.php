<?php
require 'validaciones.php';
require 'partials/header.php';
?>

<div class="row-1 py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-4 ">
            
            <h3 class="text-center">Bienvenido a nuestra tienda de productos</h3>
            <div class="card ">
                <img src="static/img/images.png" class="card-img-top img-fluid" alt="telefono">
            </div>
        </div>
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <?php if ($error): ?>
                    <p class="text-danger">
                        <?= $error ?>
                    </p>
                    <?php endif; ?>     
                    <h1 class="card-title mb-4">Reserva de productos</h1>
                    <form method="POST" action="index.php">
                        <div class="m-3 pb-4">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" name="nombre" class="form-control" id="nombre" placeholder="Ingresa tu nombre" value="" autocomplete="nombre" autofocus required>
                        </div>
                        <div class="m-3 pb-4">
                            <label for="apellidos" class="form-label">Apellidos</label>
                            <input type="text" name="apellidos" class="form-control" id="apellidos" placeholder="Ingresa tus apellidos" value="" autocomplete="apellidos" autofocus required>
                        </div>
                        <div class="m-3 pb-3">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <input type="email" name="email" class="form-control" id="email" placeholder="nombre@ejemplo.com" value="" autocomplete="email" autofocus required>
                        </div>
                        <div class="m-3">
                            <label for="productos" class="form-label">Número de productos a reservar</label>
                            <select name="productos" class="form-select" id="productos" required>
                                <option value="1" >1</option>
                                <option value="2" >2</option>
                                <option value="3" >3</option>
                                <option value="4" >4</option>
                                <option value="5" >5</option>
                            </select>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">Enviar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require 'partials/footer.php'; ?>

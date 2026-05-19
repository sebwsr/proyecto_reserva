<?php require 'partials/header.php'; ?>
<body>
    <main class="container-fluid">
        <section class="row justify-content-center mt-5">
            <div class="col-md-8">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <h4 class="alert-heading">¡Reserva Confirmada!</h4>
                    <p>Su reserva ha sido procesada exitosamente.</p>
                    <hr>
                    <p class="mb-0">Le hemos enviado un correo de confirmación con los detalles de su reserva.</p>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                <div class="card mt-4">
                    <div class="card-header bg-success">
                        <h5 class="mb-0">Detalles de la Reserva</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Número de Confirmación:</strong> <span id="confirmNumber">#RES-00001</span></p>
                        <p><strong>Fecha de Reserva:</strong> <span id="reservationDate"></span></p>
                        <p><strong>Estado:</strong> <span class="badge bg-success">Confirmada</span></p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="index.php" class="btn btn-primary">Volver al Inicio</a>
                </div>
            </div>
        </section>   
<?php require 'partials/footer.php'; ?>
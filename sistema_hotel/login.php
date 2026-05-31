<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Login Hotel</title>
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-4">
                
                <?php if (isset($_GET['error'])): ?>
                    <?php if ($_GET['error'] == 'credenciales_incorrectas'): ?>
                        <div class="alert alert-danger text-center">Correo o contraseña incorrectos.</div>
                    <?php elseif ($_GET['error'] == 'acceso_denegado'): ?>
                        <div class="alert alert-warning text-center">Debes iniciar sesión para ver esta página.</div>
                    <?php elseif ($_GET['error'] == 'rol_desconocido'): ?>
                        <div class="alert alert-danger text-center">El rol asignado no es válido.</div>
                    <?php endif; ?>
                <?php endif; ?>

                <div class="card p-4 shadow-sm">
                    <h3 class="text-center mb-4">Iniciar Sesión</h3>
                    
                    <form action="/sistema_hotel/auth.php" method="POST">
                        <div class="mb-3">
                            <label class="form-label">Correo Electrónico</label>
                            <input type="email" name="email" class="form-control" required placeholder="nombre@correo.com">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>
                            <input type="password" name="password" class="form-control" required placeholder="••••••••">
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Entrar</button>
                    </form>

                    <div class="text-center mt-3">
                        <hr>
                        <p class="mb-0 text-muted small">¿No tienes una cuenta con nosotros?</p>
                        <a href="/sistema_hotel/registro.php" class="text-success fw-bold text-decoration-none">Regístrate aquí de forma gratuita</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
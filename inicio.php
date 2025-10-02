<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="shortcut icon" href="img/cetis.ico" type="image/x-icon">
    <title>Document</title>
</head>

<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">

                <div class="card shadow-lg">
                    <div class="card-header bg-primary text-white text-center">
                        <h4>Calcular Área de un Triángulo</h4>
                    </div>
                    <div class="card-body">

                        <!-- Formulario -->
                        <form method="post">
                            <div class="mb-3">
                                <label for="base" class="form-label">Base:</label>
                                <input type="number" class="form-control" id="base" name="base" required step="0.01">
                            </div>

                            <div class="mb-3">
                                <label for="altura" class="form-label">Altura:</label>
                                <input type="number" class="form-control" id="altura" name="altura" required step="0.01">
                            </div>

                            <button type="submit" class="btn btn-success w-100">Calcular</button>
                        </form>

                        <!-- Resultado -->
                        <?php
                        if ($_SERVER["REQUEST_METHOD"] == "POST") {
                            $base = $_POST['base'];
                            $altura = $_POST['altura'];

                            // Fórmula del área
                            $area = ($base * $altura) / 2;

                            echo "<div class='alert alert-info mt-4 text-center'>";
                            echo "La base es: <strong>$base</strong> <br>";
                            echo "La altura es: <strong>$altura</strong> <br>";
                            echo "El área del triángulo es: <strong>$area</strong>";
                            echo "</div>";
                        }
                        ?>

                    </div>
                    <div class="card-footer text-center">
                        <!-- Botón para regresar con ícono -->
                        <a href="index.php" class="btn btn-secondary w-100">
                        <i class="fa-solid fa-house"></i> Regresar a la página principal
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

</body>

</html>
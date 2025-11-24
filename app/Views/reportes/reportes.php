<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- ICONOS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body{
            background: #f5f6fa;
        }
        .card{
            border-radius: 15px;
        }
        .btn-report{
            border-radius: 50px;
        }
    </style>
</head>
<body>

<div class="container py-5">

    <h2 class="text-center mb-4 fw-bold">📊 Reportes del Sistema</h2>

    <div class="row justify-content-center">

        <!-- TOP ACTIVIDADES -->
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <i class="fa-solid fa-ranking-star fa-3x text-primary mb-3"></i>
                    <h5 class="card-title fw-bold">Top 3 Actividades Más Realizadas</h5>
                    <p class="text-muted">Genera un PDF con las actividades que más realizan los alumnos.</p>

                    <a href="index.php?c=report&a=reporte_top_actividades" 
                       class="btn btn-primary btn-report px-4">
                        <i class="fa-solid fa-file-pdf me-2"></i> Descargar PDF
                    </a>
                </div>
            </div>
        </div>

        <!-- GENERO -->
        <div class="col-md-5 mb-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <i class="fa-solid fa-venus-mars fa-3x text-danger mb-3"></i>
                    <h5 class="card-title fw-bold">Participación por Género</h5>
                    <p class="text-muted">Muestra una gráfica del género que más realiza actividades.</p>

                    <a href="index.php?c=report&a=reporte_genero_actividades" 
                       class="btn btn-danger btn-report px-4">
                        <i class="fa-solid fa-chart-column me-2"></i> Descargar PDF
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>

</body>
</html>

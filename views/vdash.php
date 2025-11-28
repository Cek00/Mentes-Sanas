<?php
require_once("controllers/cdash.php");
$cn = new cdashboard();
extract($cn->getData());
tit("Pagina Principal");
?>

<div class="container mt-4">

    <div class="card p-4 mb-4 shadow-sm">
        <h4>Usuarios totales</h4>
        <h1 class="display-4"><?php echo $totalUsuarios; ?></h1>
    </div>

    <div class="row mb-4">

        <div class="col-md-4">
            <div class="card p-3 text-center shadow-sm">
                <h5>Publicaciones</h5>
                <h3><?php echo $totalPublicaciones; ?></h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 text-center shadow-sm">
                <h5>Por foros</h5>
                <h3><?php echo $totalForos; ?></h3>
            </div>
        </div>

    </div>

    <div class="row">

        <div class="col-md-8">
            <div class="card p-3 shadow-sm">
                <h5>Estadísticas de uso</h5>
                <canvas id="graficoUso" style="height: 250px;"></canvas>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card p-3 shadow-sm">
                <h5>Publicaciones recientes</h5>
                <ul>
                    <?php 
                    foreach ($recientes as $fila) {
                        echo "<li>" . $fila['titulo'] . "</li>";
                    }
                    ?>
                </ul>
            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
new Chart(document.getElementById('graficoUso'), {
    type: 'line',
    data: {
        labels: ['Lun','Mar','Mie','Jue','Vie','Sab','Dom'],
        datasets: [{
            label: 'Ingresos al sistema',
            data: [5,9,7,12,15,10,18],
            tension: 0.4
        }]
    }
});
</script>

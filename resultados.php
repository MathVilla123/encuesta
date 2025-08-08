<?php
    // Recibir los datos
    $arte = intval($_POST['arte'] ?? 0);
    $ciencia = intval($_POST['ciencia'] ?? 0);
    $tecno = intval($_POST['tecno'] ?? 0);
    $armada = intval($_POST['armada'] ?? 0);
    $literatura = intval($_POST['literatura'] ?? 0);
    $ingieneria = intval($_POST['ingi'] ?? 0);
    $deporte = intval($_POST['deporte'] ?? 0);
?>


<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Resultados Vocacionales</title>
<!-- JavaScript Gráfico-->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <h2>Resultados de tus intereses vocacionales</h2>

    <table class="table table-striped">
        <tr>
        <td colspan="3">ENCUESTA VOCACIONAL</td>
        </tr>

        <tr>
        <td>INTERES</td>
        <td></td>
        <td>SELECCIÓN</td>
        </tr>

        <tr>
        <td>ARTE</td>
        <td>:</td>
        <td><?php echo $arte; ?></td>
        </tr>

        <tr>
        <td>CIENCIA</td>
        <td>:</td>
        <td><?php echo $ciencia; ?></td>
        </tr>

        <tr>
        <td>TECNOLOGIA</td>
        <td>:</td>
        <td><?php echo $tecno; ?></td>
        </tr>

        <tr>
        <td>ARMADA</td>
        <td>:</td>
        <td><?php echo $armada; ?></td>
        </tr>

        <tr>
        <td>LITERATURA</td>
        <td>:</td>
        <td><?php echo $literatura; ?></td>
        </tr>

        <tr>
        <td>INGIENERIA</td>
        <td>:</td>
        <td><?php echo $ingieneria; ?></td>
        </tr>

        <tr>
        <td>DEPORTE</td>
        <td>:</td>
        <td><?php echo $deporte; ?></td>
        </tr>

    </table>


    <br>
    <a class="btn btn-outline-primary" href="index.html">Volver</a>
    <br><br>

    <h2>Intereses Vocacionales</h2>

    <canvas id="miGrafico"></canvas>

<script>
const ctx = document.getElementById('miGrafico').getContext('2d');
const miGrafico = new Chart(ctx, {
type: 'bar',
data: {
labels: ['Arte', 'Ciencia', 'Tecnología', 'Armada','Literatura', 'Ingienería', 'Deporte'],
datasets: [{
label: 'Nivel de interés',
data: [<?php echo $arte ?>, <?php echo $ciencia ?>, <?php echo $tecno ?>, <?php echo $armada ?>, <?php echo $literatura ?>, <?php echo $ingieneria ?>, <?php echo
$deporte ?>],
backgroundColor: [
'rgba(255, 99, 132, 0.6)',
'rgba(54, 162, 235, 0.6)',
'rgba(255, 206, 86, 0.6)',
'rgba(85, 192, 86, 0.6)',
'rgba(75, 85, 86, 0.6)',
'rgba(75, 50, 55, 0.6)',
'rgba(0, 0, 0, 0.69)'
],
borderColor: [
'rgba(255,99,132,1)',
'rgba(54,162,235,1)',
'rgba(255,206,86,1)',
'rgba(85,192,86,1)',
'rgba(75,85,86,1)',
'rgba(75,50,55,1)',
'rgba(136, 136, 136, 0.9)'
],
borderWidth: 1
}]
},
options: {
animation: {
duration: 1500, // duración en ms
easing: 'easeOutBounce' // tipo de animación
},
scales: {
y: {
beginAtZero: true,
max: 10
}
}
}
});
</script>

</body>
</html>
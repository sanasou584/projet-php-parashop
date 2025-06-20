<?php
require_once '../classe/Commande.php';

$commande = new Commande();
$stats = $commande->getCommandesParMois();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Statistiques des Commandes</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f0f0f0;
        }

        .container {
            max-width: 800px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 0 12px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            color: #00796b;
            margin-bottom: 30px;
        }

        canvas {
            display: block;
            margin: auto;
        }
    </style>
</head>
<body>

<div class="container">
    
    <h2> <img src="./include/public/img/statistiques.png" alt=""> Commandes par mois</h2>
    <canvas id="commandesChart" width="700" height="400"></canvas>
</div>

<script>
    const ctx = document.getElementById('commandesChart').getContext('2d');
    const commandesChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($stats['mois']) ?>,
            datasets: [{
                label: 'Nombre de commandes',
                data: <?= json_encode($stats['nombre']) ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.7)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1,
                borderRadius: 5
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
</script>

</body>
</html>

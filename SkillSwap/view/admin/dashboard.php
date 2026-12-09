<?php
$pageTitle = "Dashboard";
require "view/layout/header.php";
require "view/layout/sidebar.php";

$labels = [];
$values = [];

foreach ($daily as $d) {
    $labels[] = date("D", strtotime($d["jour"]));
    $values[] = $d["total"];
}

$totalRequests = array_sum($values);
?>

<div class="content">

    <?php require "view/layout/flash.php"; ?>

    <div class="page-heading">
        <div>
            <p class="eyebrow">OVERVIEW</p>
            <h1>Dashboard</h1>
            <p class="muted">Summary of SkillSwap activity.</p>
        </div>
    </div>

    <div class="cards-grid">

        <div class="card">
            <div class="card-label">Users</div>
            <div class="card-value"><?php echo $stats["users"]; ?></div>
            <div class="card-sub"><?php echo $stats["blocked"]; ?> blocked</div>
        </div>

        <div class="card">
            <div class="card-label">Skills</div>
            <div class="card-value"><?php echo $stats["skills"]; ?></div>
            <div class="card-sub">Published skills</div>
        </div>

        <div class="card">
            <div class="card-label">Exchange requests</div>
            <div class="card-value"><?php echo $stats["exchanges"]; ?></div>
            <div class="card-sub"><?php echo $stats["pending"]; ?> pending</div>
        </div>

        <div class="card">
            <div class="card-label">Comments</div>
            <div class="card-value"><?php echo $stats["comments"]; ?></div>
            <div class="card-sub">Published reviews</div>
        </div>

    </div>

    <div class="chart-panel">

        <div class="chart-header">
            <h3>Exchange requests - last 7 days</h3>
            <span class="chart-total">Total: <?php echo $totalRequests; ?></span>
        </div>

        <div class="chart-wrap">
            <canvas id="exchangesChart"></canvas>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

<script>
    var labels = <?php echo json_encode($labels); ?>;
    var values = <?php echo json_encode($values); ?>;

    var ctx = document.getElementById("exchangesChart").getContext("2d");

    var gradient = ctx.createLinearGradient(0, 0, 0, 340);
    gradient.addColorStop(0, "rgba(26, 26, 26, 0.25)");
    gradient.addColorStop(1, "rgba(26, 26, 26, 0.02)");

    new Chart(ctx, {
        type: "line",
        data: {
            labels: labels,
            datasets: [{
                label: "Requests",
                data: values,
                borderColor: "#1a1a1a",
                backgroundColor: gradient,
                borderWidth: 3,
                fill: true,
                tension: 0.35,
                pointBackgroundColor: "#1a1a1a",
                pointBorderColor: "#ffffff",
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: "#1a1a1a",
                    titleColor: "#ffffff",
                    bodyColor: "#ffffff",
                    padding: 12,
                    cornerRadius: 6,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return context.parsed.y + " request(s)";
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: "#888888",
                        font: {
                            size: 12
                        }
                    }
                },
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        color: "#888888",
                        font: {
                            size: 12
                        }
                    },
                    grid: {
                        color: "#eeeeee"
                    }
                }
            }
        }
    });
</script>

<?php require "view/layout/footer.php"; ?>
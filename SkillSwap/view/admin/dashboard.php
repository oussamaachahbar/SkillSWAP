<?php
$pageTitle = "Dashboard";
require "views/layout/header.php";
require "views/layout/sidebar.php";

$labels = [];
$values = [];
foreach ($daily as $d) {
    $labels[] = date("d M", strtotime($d["jour"]));
    $values[] = (int)$d["total"];
}
$totalRequests = array_sum($values);
?>
<div class="content">
    <?php require "views/layout/flash.php"; ?>
    <div class="page-heading">

    </div>

    <div class="cards-grid">
        <div class="card">
            <div class="card-label">Users</div>
            <div class="card-value"><?= (int)$stats["users"] ?></div>
            <div class="card-sub"><?= (int)$stats["blocked"] ?> blocked</div>
        </div>
        <div class="card">
            <div class="card-label">Skills</div>
            <div class="card-value"><?= (int)$stats["skills"] ?></div>
            <div class="card-sub">Published skills</div>
        </div>
        <div class="card">
            <div class="card-label">Exchange requests</div>
            <div class="card-value"><?= (int)$stats["exchanges"] ?></div>
            <div class="card-sub"><?= (int)$stats["pending"] ?> pending</div>
        </div>
        <div class="card">
            <div class="card-label">Ratings</div>
            <div class="card-value"><?= (int)$stats["ratings"] ?></div>
            <div class="card-sub">Average: <?= number_format((float)$stats["avg_rating"], 1) ?>/5</div>
        </div>
        <div class="card">
            <div class="card-label">Comments</div>
            <div class="card-value"><?= (int)$stats["comments"] ?></div>
            <div class="card-sub">Reviews with comments</div>
        </div>
    </div>

    <div class="chart-panel">
        <div class="chart-header">
            <div>
                <h3>Exchange requests</h3>

            </div>
            <span class="chart-total">Total: <?= (int)$totalRequests ?></span>
        </div>

        <form method="GET" action="index.php" class="date-form">
            <input type="hidden" name="page" value="dashboard">
            <div>
                <label for="start_date">From</label>
                <input type="date" id="start_date" name="start_date" value="<?= htmlspecialchars($startDate) ?>" required>
            </div>
            <div>
                <label for="end_date">To</label>
                <input type="date" id="end_date" name="end_date" value="<?= htmlspecialchars($endDate) ?>" required>
            </div>
            <button type="submit" class="btn">Apply filter</button>
            <a class="btn" href="index.php?page=dashboard">Last 7 days</a>
        </form>

        <?php if (!empty($dateError)): ?>
            <p class="muted" role="alert"><?= htmlspecialchars($dateError) ?></p>
        <?php endif; ?>

        <div class="chart-wrap"><canvas id="exchangesChart"></canvas></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
    const labels = <?= json_encode($labels, JSON_UNESCAPED_UNICODE) ?>;
    const values = <?= json_encode($values) ?>;
    const canvas = document.getElementById("exchangesChart");
    if (canvas) {
        const ctx = canvas.getContext("2d");
        const gradient = ctx.createLinearGradient(0, 0, 0, 340);
        gradient.addColorStop(0, "rgba(26,26,26,0.25)");
        gradient.addColorStop(1, "rgba(26,26,26,0.02)");
        new Chart(ctx, {
            type: "line",
            data: {
                labels,
                datasets: [{
                    label: "Exchange requests",
                    data: values,
                    borderColor: "#1a1a1a",
                    backgroundColor: gradient,
                    borderWidth: 3,
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: "#1a1a1a",
                    pointBorderColor: "#fff",
                    pointBorderWidth: 2,
                    pointRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: "#888"
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            color: "#888"
                        },
                        grid: {
                            color: "#eee"
                        }
                    }
                }
            }
        });
    }
</script>
<?php require "views/layout/footer.php"; ?>
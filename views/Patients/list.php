<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm rounded-3 px-3 py-2 mb-4">
	<a class="navbar-brand fw-bold text-white" href="/">
		<i class="fa-solid fa-brain me-2"></i>AI Clinic
	</a>
	<div class="collapse navbar-collapse">
		<ul class="navbar-nav ms-auto">
			<li class="nav-item mx-2">
				<a href="/patients/" class="btn btn-light btn-sm fw-semibold">
					<i class="fa-solid fa-user-plus me-1"></i> Новий пацієнт
				</a>
			</li>
		</ul>
	</div>
</nav>
	
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3><i class="fa-solid fa-users me-2"></i>Пацієнти</h3>
    </div>

    <div class="row text-center mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm border-0 bg-warning">
                <div class="card-body">
                    <h6>Всього пацієнтів</h6>
                    <h3 class="fw-bold"><?= count($patients) ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 bg-danger text-white">
                <div class="card-body">
                    <h6>Негативні стани</h6>
                    <h3 class="fw-bold"><?= count($critical) ?></h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 bg-success text-white">
                <div class="card-body">
                    <h6>Активні пацієнти</h6>
                    <h3 class="fw-bold"><?= count($active) ?></h3>
                </div>
            </div>
        </div>
    </div>


    <div class="mb-5">
        <h5 class="text-danger fw-bold"><i class="fa-solid fa-triangle-exclamation me-2"></i>ТОП-10 критичних пацієнтів</h5>
        <div class="row">
            <?php if (!empty($critical)): ?>
                <?php foreach ($critical as $p): ?>
                    <div class="col-md-4 mb-3">
                        <div class="card border-danger shadow-sm h-100">
                            <div class="card-body">
                                <h6 class="fw-bold text-danger"><?= htmlspecialchars($p['full_name']); ?></h6>
                                <p class="small mb-1">
                                    <i class="fa-regular fa-calendar me-1"></i><?= $p['last_date'] ? date('d.m.Y', strtotime($p['last_date'])) : '—' ?>
                                </p>
                                <p class="small mb-2">Емоційний стан: <strong><?= $p['sentiment'] ?? '—' ?></strong></p>
                                <div class="progress mb-3" style="height:8px;">
                                    <div class="progress-bar bg-danger" role="progressbar" style="width: <?= $p['probability'] ?? 0 ?>%"></div>
                                </div>
                                <a href="/main/user?id=<?= $p['id']; ?>" class="btn btn-outline-danger btn-sm w-100">
                                    Переглянути
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted">Немає критичних випадків.</p>
            <?php endif; ?>
        </div>
    </div>


    <div class="mb-5">
        <h5 class="text-success fw-bold"><i class="fa-solid fa-heart-pulse me-2"></i>Активні пацієнти</h5>
        <div class="list-group shadow-sm">
            <?php foreach ($active as $p): ?>
                <a href="/main/user?id=<?= $p['id']; ?>" class="list-group-item list-group-item-action d-flex justify-content-between">
                    <span><i class="fa-regular fa-user me-2"></i><?= htmlspecialchars($p['full_name']); ?></span>
                    <small class="text-muted"><?= date('d.m.Y', strtotime($p['last_date'])); ?></small>
                </a>
            <?php endforeach; ?>
            <?php if (empty($active)): ?>
                <div class="list-group-item text-muted text-center">Немає активних пацієнтів</div>
            <?php endif; ?>
        </div>
    </div>

    <div>
        <h5 class="text-secondary fw-bold"><i class="fa-solid fa-box-archive me-2"></i>Інші пацієнти</h5>
        <div class="row">
            <?php foreach ($inactive as $p): ?>
                <div class="col-md-3 mb-3">
                    <div class="card shadow-sm h-100">
                        <div class="card-body text-center">
                            <i class="fa-regular fa-user fa-2x text-muted mb-2"></i>
                            <h6><?= htmlspecialchars($p['full_name']); ?></h6>
                            <small class="text-muted">
                                <?= $p['last_date'] ? 'Останній прийом: ' . date('d.m.Y', strtotime($p['last_date'])) : 'Без прийомів' ?>
                            </small>
                            <a href="/main/user?id=<?= $p['id']; ?>" class="btn btn-outline-secondary btn-sm mt-2 w-100">
                                Переглянути
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <?php if (empty($inactive)): ?>
                <p class="text-muted">Немає неактивних пацієнтів.</p>
            <?php endif; ?>
        </div>
    </div>
</div>


<div class="container-fluid mt-5">
    <div class="card shadow-lg border-0">
        <div class="card-header text-white d-flex align-items-center" style="background: linear-gradient(135deg,#28a745,#9be15d);">
            <i class="fa-solid fa-chart-pie me-2"></i>
            <h5 class="mb-0">Аналітика емоційних станів пацієнтів</h5>
        </div>
        <div class="card-body">
            <div class="row align-items-center">
                
                <!-- 🟢 Кругова -->
                <div class="col-md-6 border-end">
                    <h6 class="text-center mb-3 text-secondary">Розподіл емоційних станів</h6>
                    <canvas id="sentimentPie" height="250"></canvas>
                    <div class="text-center small mt-3 text-muted">
                        Відображає відсоткове співвідношення емоційних категорій пацієнтів
                    </div>
                </div>

                <!-- 🟣 Віковий розподіл -->
                <div class="col-md-6">
                    <h6 class="text-center mb-3 text-secondary">Розподіл за віком і типом емоцій</h6>
                    <canvas id="emotionAgeChart" height="250"></canvas>
                    <div class="text-center small mt-3 text-muted">
                        Аналіз частоти емоцій за віковими групами
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- ✅ Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Дані з PHP
    const positive = <?= $countPositive ?? 0 ?>;
    const neutral = <?= $countNeutral ?? 0 ?>;
    const negative = <?= $countNegative ?? 0 ?>;

    // 🟢 Кругова діаграма
    const sentimentPie = new Chart(document.getElementById('sentimentPie').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Позитивні', 'Нейтральні', 'Негативні'],
            datasets: [{
                data: [positive, neutral, negative],
                backgroundColor: ['#28a745', '#ffc107', '#dc3545'],
                borderColor: '#fff',
                borderWidth: 2
            }]
        },
        options: {
            plugins: {
                legend: { position: 'bottom' },
                tooltip: {
                    callbacks: {
                        label: ctx => `${ctx.label}: ${ctx.parsed} пацієнтів`
                    }
                }
            }
        }
    });

    // 🟣 Дані для вікових груп
    const ageStats = <?= json_encode($ageStats, JSON_UNESCAPED_UNICODE); ?>;

    const labels = Object.keys(ageStats);
    const positiveData = labels.map(l => ageStats[l]['позитивний']);
    const neutralData  = labels.map(l => ageStats[l]['нейтральний']);
    const negativeData = labels.map(l => ageStats[l]['негативний']);

    const emotionAgeChart = new Chart(document.getElementById('emotionAgeChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels,
            datasets: [
                { label: 'Позитивні', data: positiveData, backgroundColor: '#28a745' },
                { label: 'Нейтральні', data: neutralData, backgroundColor: '#ffc107' },
                { label: 'Негативні', data: negativeData, backgroundColor: '#dc3545' }
            ]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true, title: { display: true, text: 'Кількість пацієнтів' } },
                x: { title: { display: true, text: 'Вікові групи' } }
            },
            plugins: {
                legend: { position: 'bottom' },
                tooltip: { mode: 'index', intersect: false }
            }
        }
    });
});
</script>

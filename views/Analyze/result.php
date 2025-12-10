<div class="container-fluid py-4">

    <div class="row">
        <!-- 🧠 Основна форма -->
        <div class="col-lg-7">
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fa-solid fa-stethoscope me-2"></i>Результат AI-аналізу тексту пацієнта</h4>
                </div>
                <div class="card-body">

                    <form action="/analyze/save" method="post" id="analyzeForm">
                        <input type="hidden" name="patient_id" value="<?= $res['patient_id']; ?>">

                        <!-- 🔹 Текст, який аналізувався -->
                        <div class="mb-4">
                            <label class="form-label fw-bold text-primary">Текст для аналізу</label>
                            <textarea readonly class="form-control bg-light" rows="4"><?= htmlspecialchars($res['text']); ?></textarea>
                            <small class="text-muted">Текст, який пацієнт надав для аналізу (опис дня, нотатки тощо).</small>
                        </div>

                        <!-- 🔹 Емоційні результати -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Визначений емоційний стан</label>
                                <input type="text" class="form-control" name="sentiment" value="<?= $res['sentiment']; ?>" readonly>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Рівень впевненості AI (%)</label>
                                <input type="number" class="form-control" name="probability" value="<?= $res['probability']; ?>" readonly>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Виявлені тригерні слова</label>
                            <input type="text" class="form-control" name="triggers" value="<?= htmlspecialchars($res['triggers']); ?>" readonly>
                        </div>

                        <!-- 🔹 Рекомендації AI -->
                        <div class="mb-3">
                            <label class="form-label fw-bold">Рекомендація AI</label>
                            <?php
                            $recommendation = '';
                            if ($res['sentiment'] === 'негативний') $recommendation = 'Рекомендується психологічна підтримка або консультація спеціаліста.';
                            elseif ($res['sentiment'] === 'позитивний') $recommendation = 'Емоційний стан стабільний, продовжити поточний режим.';
                            else $recommendation = 'Стан нейтральний, рекомендується моніторинг через певний час.';
                            ?>
                            <textarea name="recommendation" class="form-control" rows="3"><?= $recommendation; ?></textarea>
                        </div>

                        <hr class="my-4">

                        <!-- 🔹 Висновок лікаря -->
                        <h5 class="text-success"><i class="fa-solid fa-user-doctor me-2"></i>Діагноз / висновок лікаря</h5>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Скарги пацієнта (зі слів)</label>
                            <textarea name="complaint" class="form-control" rows="3" placeholder="Опишіть скарги пацієнта..."></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Діагноз або клінічний висновок</label>
                            <textarea name="diagnosis" class="form-control" rows="3" placeholder="Додайте висновок на основі аналізу та огляду..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-2">
                            <i class="fa-solid fa-floppy-disk me-2"></i>Зберегти прийом
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- 📈 Графік -->
        <div class="col-lg-5">
            <div class="card shadow-lg border-0 mb-4">
                <div class="card-header bg-info text-white">
                    <h4 class="mb-0"><i class="fa-solid fa-chart-line me-2"></i>Динаміка емоційного стану</h4>
                </div>
                <div class="card-body">
                    <canvas id="emotionChart" height="230"></canvas>
                    <hr>
                    <h6 class="text-muted mb-2"><i class="fa-regular fa-clock me-1"></i>Історія прийомів</h6>
                    <ul class="list-group small">
                        <?php if (!empty($history)): ?>
                            <?php foreach ($history as $h): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <span><?= date('d.m.Y', strtotime($h['date'])); ?></span>
                                    <span class="text-capitalize"><?= $h['sentiment']; ?> (<?= $h['probability']; ?>%)</span>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li class="list-group-item text-muted text-center">Немає попередніх прийомів</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 📊 Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const ctx = document.getElementById('emotionChart').getContext('2d');
    const data = {
        labels: <?= json_encode(array_reverse(array_column($history, 'date'))); ?>,
        datasets: [{
            label: 'Емоційний стан (%)',
            data: <?= json_encode(array_reverse(array_column($history, 'probability'))); ?>,
            borderColor: '#0d6efd',
            backgroundColor: 'rgba(13,110,253,0.2)',
            fill: true,
            tension: 0.4,
            pointRadius: 5,
            pointHoverRadius: 8,
            pointBackgroundColor: '#0d6efd',
            pointBorderWidth: 2
        }]
    };
    new Chart(ctx, { type: 'line', data, options: { scales: { y: { min: 0, max: 100 } }, plugins: { legend: { display: false } } }});
});
</script>

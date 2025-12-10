<div class="analyze-page container-fluid py-4">

  <div class="mb-4">
    <a href="/main/user?id=<?= $patient->id; ?>" class="btn btn-outline-secondary btn-sm">
      <i class="fa-solid fa-arrow-left me-2"></i> Повернутись до пацієнта
    </a>
  </div>

  <div class="text-center mb-5">
    <h2 class="fw-bold text-primary mb-3">
      <i class="fa-solid fa-brain me-2"></i> Аналіз психоемоційного стану
    </h2>
    <p class="text-muted">Виберіть формат аналізу: текстовий, зображення або рукописний документ</p>
  </div>

  <section id="text-analysis" class="mb-5 p-4 bg-white rounded-4 shadow-lg border-start border-5 border-primary position-relative overflow-hidden">
    <div class="section-header mb-3">
      <h4 class="fw-bold text-primary">
        <i class="fa-solid fa-file-lines me-2"></i> Текстовий аналіз
      </h4>
      <p class="text-muted small">Введіть текст наданий паціентом.</p>
    </div>

    <form method="post" action="/analyze/text" class="needs-validation" novalidate>
      <input type="hidden" name="patient_id" value="<?= $patient->id; ?>">
      <div class="mb-3">
        <textarea class="form-control shadow-sm" name="complaint" rows="6" placeholder="Введіть текст скарги..." required></textarea>
      </div>
      <div class="text-end">
        <button type="submit" class="btn btn-primary px-4 shadow-sm btn-glow">
          <i class="fa-solid fa-magnifying-glass-chart me-2"></i> Проаналізувати
        </button>
      </div>
    </form>

    <div class="scan-line"></div>
  </section>

  <section id="image-analysis" class="mb-5 p-4 bg-white rounded-4 shadow-lg border-start border-5 border-success position-relative overflow-hidden">
    <div class="section-header mb-3">
      <h4 class="fw-bold text-success">
        <i class="fa-solid fa-image me-2"></i> Аналіз тексту з зображення
      </h4>
      <p class="text-muted small">Завантажте зображення друкованого документа, система розпізнає та проаналізує текст.</p>
    </div>

    <form method="post" action="/analyze/image" enctype="multipart/form-data" novalidate>
      <input type="hidden" name="patient_id" value="<?= $patient->id; ?>">
      <div class="mb-3">
        <input type="file" name="image" accept="image/*" class="form-control shadow-sm" required>
      </div>
      <div class="text-end">
        <button type="submit" class="btn btn-success px-4 shadow-sm btn-glow">
          <i class="fa-solid fa-wand-magic-sparkles me-2"></i> Сканувати
        </button>
      </div>
    </form>

    <div class="scan-line green"></div>
  </section>

  <section id="handwriting-analysis" class="mb-5 p-4 bg-white rounded-4 shadow-lg border-start border-5 border-warning position-relative overflow-hidden">
    <div class="section-header mb-3">
      <h4 class="fw-bold text-warning">
        <i class="fa-solid fa-pen-fancy me-2"></i> Аналіз рукописного тексту
      </h4>
      <p class="text-muted small">Завантажте фотографію рукописної нотатки — система виконає розпізнавання й оцінку емоційного тону.</p>
    </div>

    <form method="post" action="/analyze/handwriting" enctype="multipart/form-data" novalidate>
      <input type="hidden" name="patient_id" value="<?= $patient->id; ?>">
      <div class="mb-3">
        <input type="file" name="handwritten" accept="image/*" class="form-control shadow-sm" required>
      </div>
      <div class="text-end">
        <button type="submit" class="btn btn-warning text-dark px-4 shadow-sm btn-glow">
          <i class="fa-solid fa-magic me-2"></i> Розпізнати
        </button>
      </div>
    </form>

    <div class="scan-line orange"></div>
  </section>

</div>

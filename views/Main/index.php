<div class="dashboard">
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm rounded-3 px-3 py-2 mb-4">
        <a class="navbar-brand fw-bold text-white" href="#">
            <i class="fa-solid fa-brain me-2"></i>AI Clinic
        </a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item mx-2">
                    <a href="/patients/" class="btn btn-light btn-sm fw-semibold">
                        <i class="fa-solid fa-user-plus me-1"></i> Новий пацієнт
                    </a>
                </li>
                <li class="nav-item mx-2">
                    <a href="/patients/list" class="btn btn-outline-light btn-sm fw-semibold">
                        <i class="fa-solid fa-list me-1"></i> Список пацієнтів
                    </a>
                </li>
                <li class="nav-item mx-2">
                    <a href="/ai" class="btn btn-outline-warning btn-sm fw-semibold">
                        <i class="fa-solid fa-robot me-1"></i> AI Модуль
                    </a>
                </li>
            </ul>
        </div>
    </nav>

    <div class="row g-4">

        <div class="col-lg-6">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header text-white py-3" style="background: linear-gradient(135deg,#007bff,#00b4d8);">
                    <h5 class="mb-0">
                        <i class="fa-solid fa-user-clock me-2"></i> Пацієнти сьогодні
                    </h5>
                </div>
                <div class="card-body bg-light p-4">
                    <?php if (!empty($todayPatients)): ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($todayPatients as $p): ?>
                                <div class="list-group-item bg-white mb-3 rounded-3 shadow-sm border-0 p-3 position-relative hover-glow">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="today">
                                            <h6 class="fw-bold mb-1 text-primary">
                                                <i class="fa-solid fa-user me-2"></i>
													<a href="/main/user?id=<?= htmlspecialchars($p['patient_id']); ?>">
														<?= htmlspecialchars($p['full_name']); ?>
													</a>
                                            </h6>
                                            <p class="mb-1 text-secondary small">
                                                <i class="fa-regular fa-comment-dots me-1"></i><?= htmlspecialchars($p['complaint']); ?>
                                            </p>
                                        </div>
                                        <span class="badge rounded-pill 
                                            <?= ($p['sentiment'] == 'негативний') ? 'bg-danger' : (($p['sentiment'] == 'помірно позитивний') ? 'bg-success' : 'bg-secondary'); ?> px-3 py-2 shadow-sm">
                                            <?= ucfirst($p['sentiment']); ?>
                                        </span>
                                    </div>
									<div class="mt-2 small text-muted">
										<?php if (!$p['is_new'] && isset($p['probability'])): ?>
											<i class="fa-solid fa-heart-pulse me-1"></i>Ймовірність стану: <?= $p['probability']; ?>%
											<div class="status-line mt-2">
												<div class="line-bg">
													<div class="line-fill" style="width: <?= intval($p['probability']); ?>%;"></div>
												</div>
											</div>
										<?php else: ?>
											<span class="text-secondary fst-italic">Новий пацієнт</span>
										<?php endif; ?>
									</div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-center text-muted py-5">
                            <i class="fa-regular fa-face-smile-beam fa-2x mb-2 d-block"></i>
                            Немає пацієнтів на сьогодні 🎉
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

  
        <div class="col-lg-6">
            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="card-header text-white py-3" style="background: linear-gradient(135deg,#28a745,#9be15d);">
                    <h5 class="mb-0">
                        <i class="fa-solid fa-calendar-days me-2"></i> Заплановані прийоми
                    </h5>
                </div>
                <div class="card-body bg-light p-4">
                    <?php if (!empty($scheduled)): ?>
                        <div class="timeline position-relative ps-4">
                            <?php foreach ($scheduled as $s): ?>
                                <div class="timeline-item mb-4 pb-2">
                                    <div class="timeline-dot bg-success"></div>
                                    <div class="timeline-content bg-white rounded-3 shadow-sm p-3">
                                        <h6 class="fw-semibold mb-1">
											<a class="text-success" href="/main/user?id=<?= htmlspecialchars($p['patient_id']); ?>">
												<i class="fa-solid fa-user me-2"></i><?= htmlspecialchars($s['full_name']); ?>
											</a>
                                        </h6>
                                        <p class="mb-2 small text-secondary">
                                            <i class="fa-solid fa-clock me-1"></i>
                                            <?= date('d.m.Y H:i', strtotime($s['date'])); ?>
                                        </p>
                                        <p class="mb-0 text-dark small">
                                            <i class="fa-regular fa-note-sticky me-1"></i>
                                            <?= htmlspecialchars($s['note']); ?>
                                        </p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-center text-muted py-5">
                            <i class="fa-regular fa-calendar-xmark fa-2x mb-2 d-block"></i>
                            Немає запланованих прийомів
                        </p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

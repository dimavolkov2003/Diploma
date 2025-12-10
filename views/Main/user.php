<div class="patient-page container-fluid py-4">

    <!-- 🔙 Навігація назад -->
    <div class="mb-4">
        <a href="/main/index" class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-arrow-left me-2"></i> Повернутись до списку
        </a>
    </div>

    <!-- 🧍‍♂️ Профіль пацієнта -->
    <section id="profile" class="mb-5">
        <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0">
                    <i class="fa-solid fa-user me-2"></i>Профіль пацієнта
                </h5>
            </div>
            <div class="card-body bg-light p-4">
				
				<div class="row align-items-center g-4">
					<!-- 🧍‍♂️ Фото / аватар -->
					<div class="col-md-3 text-center">
						<div class="patient-avatar mx-auto position-relative">
							<img src="/public/img/avatar.png"
								 class="rounded-circle shadow-sm border border-3 border-white"
								 alt="Пацієнт" width="150" height="150">
							<div class="status-indicator bg-success"></div>
						</div>
						<p class="text-muted mt-2 small">Активний пацієнт</p>
					</div>

					<!-- 📋 Основна інформація -->
					<div class="col-md-6">
						<h4 class="fw-bold text-primary mb-2">
							<i class="fa-solid fa-user me-2"></i><?= htmlspecialchars($patient->full_name); ?>
						</h4>
						<ul class="list-unstyled mb-3 text-secondary">
							<li><i class="fa-solid fa-cake-candles me-2 text-info"></i>Дата народження: 
								<?= date('d.m.Y', strtotime($patient->birth_date)); ?>
								(<?= floor((time() - strtotime($patient->birth_date)) / (365*24*60*60)); ?> р.)
							</li>
							<li><i class="fa-solid fa-phone me-2 text-info"></i><?= htmlspecialchars($patient->phone); ?></li>
							<li><i class="fa-solid fa-envelope me-2 text-info"></i><?= htmlspecialchars($patient->email); ?></li>
						</ul>

						<div class="alert alert-info py-2 px-3 small shadow-sm">
							<i class="fa-solid fa-stethoscope me-2"></i>
							<strong>Останній візит:</strong>
							<?php
								if (!empty($appointments)) {
									$last = reset($appointments);
									echo date('d.m.Y H:i', strtotime($last->date)) . ' — ' . htmlspecialchars($last->sentiment);
								} else {
									echo 'ще не було прийомів';
								}
							?>
						</div>
					</div>

					<!-- 🔘 Кнопки дій -->
					<div class="col-md-3 text-center">
						<button class="btn btn-primary w-100 mb-3 shadow-sm" data-bs-toggle="modal">
							<i class="fa-solid fa-file-circle-plus me-2"></i><a class="url-style" href="/analyze/index?id=<?= $patient->id; ?>">Розпочати прийом</a>
						</button>
						<button class="btn btn-success w-100 shadow-sm" data-bs-toggle="modal" data-bs-target="#scheduleModal">
							<i class="fa-solid fa-calendar-plus me-2"></i>Записати на прийом
						</button>
					</div>
				</div>
            </div>
        </div>
    </section>

    <!-- 📋 Історія прийомів -->
    <section id="history" class="mb-5">
        <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
            <div class="card-header text-white py-3" style="background: linear-gradient(135deg, #007bff, #00b4d8);">
                <h5 class="mb-0">
                    <i class="fa-solid fa-file-medical me-2"></i> Історія прийомів
                </h5>
            </div>
            <div class="card-body bg-light p-4">
				<?php if (!empty($appointments)): ?>
					<div class="timeline position-relative ps-4">

						<?php foreach ($appointments as $a): ?>
							<div class="timeline-item mb-4 pb-2">
								<!-- точка на лінії -->
								<div class="timeline-dot
									<?= ($a->sentiment == 'негативний') ? 'bg-danger' :
										(($a->sentiment == 'помірно позитивний') ? 'bg-success' : 'bg-secondary'); ?>">
								</div>

								<!-- картка прийому -->
								<div class="timeline-content bg-white rounded-4 shadow-sm p-3 border-start border-4
									<?= ($a->sentiment == 'негативний') ? 'border-danger' :
										(($a->sentiment == 'помірно позитивний') ? 'border-success' : 'border-secondary'); ?>">
									<div class="d-flex justify-content-between align-items-center mb-2">
										<h6 class="fw-bold text-primary mb-0">
											<i class="fa-solid fa-calendar-day me-2"></i>
											<?= date('d.m.Y H:i', strtotime($a->date)); ?>
										</h6>
										<span class="badge rounded-pill 
											<?= ($a->sentiment == 'негативний') ? 'bg-danger' :
												(($a->sentiment == 'помірно позитивний') ? 'bg-success' : 'bg-secondary'); ?>">
											<?= ucfirst($a->sentiment); ?>
										</span>
									</div>

									<p class="text-dark small mb-2">
										<i class="fa-regular fa-comment-dots me-1 text-muted"></i>
										<?= htmlspecialchars($a->complaint); ?>
									</p>

									<div class="progress" style="height:6px;">
										<div class="progress-bar
											<?= ($a->sentiment == 'негативний') ? 'bg-danger' :
												(($a->sentiment == 'помірно позитивний') ? 'bg-success' : 'bg-info'); ?>"
											role="progressbar"
											style="width: <?= intval($a->probability); ?>%;"
											aria-valuenow="<?= intval($a->probability); ?>" aria-valuemin="0" aria-valuemax="100">
										</div>
									</div>

									<p class="small text-muted mt-2 mb-1">
										<i class="fa-solid fa-heart-pulse me-1 text-danger"></i>
										Ймовірність емоції: <?= $a->probability; ?>%
									</p>

									<?php if (!empty($a->diagnosis)): ?>
										<p class="small text-secondary mb-1">
											<i class="fa-solid fa-user-doctor me-1 text-success"></i>
											<?= htmlspecialchars($a->diagnosis); ?>
										</p>
									<?php endif; ?>

									<?php if (!empty($a->recommendation)): ?>
										<div class="alert alert-light border-start border-3 border-info py-2 mt-2 mb-0 small">
											<i class="fa-solid fa-notes-medical me-1 text-info"></i>
											<?= htmlspecialchars($a->recommendation); ?>
										</div>
									<?php endif; ?>
								</div>
							</div>
						<?php endforeach; ?>

					</div>
				<?php else: ?>
					<div class="text-center text-muted py-5">
						<i class="fa-regular fa-clock fa-3x mb-2 d-block"></i>
						<p>Немає записів про прийоми.</p>
					</div>
				<?php endif; ?>
            </div>
        </div>
    </section>

    <!-- 🗓️ Запис / календар -->
    <section id="schedule" class="mb-5">
        <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
            <div class="card-header text-white py-3" style="background: linear-gradient(135deg,#28a745,#9be15d);">
                <h5 class="mb-0">
                    <i class="fa-solid fa-calendar-days me-2"></i> Запис на прийом
                </h5>
            </div>
            <div class="card-body bg-light p-4">

				<div class="row">
					<!-- 🗓️ Календар -->
					<div class="col-lg-8 mb-4">
						<div class="calendar-wrapper p-4 bg-white shadow-sm rounded-4">
							<div class="d-flex justify-content-between align-items-center mb-3">
								<h6 class="fw-bold text-primary mb-0">
									<i class="fa-solid fa-calendar-days me-2"></i>Заплановані прийоми
								</h6>
								<button class="btn btn-success btn-sm shadow-sm" data-bs-toggle="modal" data-bs-target="#scheduleModal">
									<i class="fa-solid fa-plus me-1"></i> Новий запис
								</button>
							</div>

							<div class="table-responsive">
								<table class="table table-sm align-middle text-center mb-0">
									<thead class="table-light">
										<tr>
											<th>Дата</th>
											<th>Час</th>
											<th>Примітка</th>
										</tr>
									</thead>
									<tbody>
										<?php if (!empty($scheduled)): ?>
											<?php foreach ($scheduled as $s): ?>
												<tr>
													<td class="fw-semibold text-secondary">
														<i class="fa-regular fa-calendar me-1 text-info"></i>
														<?= date('d.m.Y', strtotime($s->date)); ?>
													</td>
													<td>
														<i class="fa-regular fa-clock me-1 text-muted"></i>
														<?= date('H:i', strtotime($s->date)); ?>
													</td>
													<td class="text-start"><?= htmlspecialchars($s->note); ?></td>
												</tr>
											<?php endforeach; ?>
										<?php else: ?>
											<tr>
												<td colspan="3" class="text-muted py-4">
													<i class="fa-regular fa-face-smile-beam fa-2x d-block mb-2"></i>
													Немає запланованих прийомів
												</td>
											</tr>
										<?php endif; ?>
									</tbody>
								</table>
							</div>
						</div>
					</div>

					<!-- 🧭 Інфо-панель -->
					<div class="col-lg-4">
						<div class="card shadow-sm border-0 rounded-4">
							<div class="card-body text-center bg-gradient" style="background: linear-gradient(135deg,#e3fdfd,#f0ffff);">
								<i class="fa-solid fa-calendar-check fa-3x text-success mb-3"></i>
								<h6 class="fw-bold text-secondary">Найближчий прийом:</h6>
								<?php if (!empty($scheduled)): ?>
									<?php $next = reset($scheduled); ?>
									<p class="mb-1 fw-semibold text-primary">
										<?= date('d.m.Y H:i', strtotime($next->date)); ?>
									</p>
									<p class="text-muted small"><?= htmlspecialchars($next->note); ?></p>
								<?php else: ?>
									<p class="text-muted small mb-0">немає запланованих візитів</p>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>

				<!-- 💬 Модальне вікно для додавання прийому -->
				<div class="modal fade" id="scheduleModal" tabindex="-1" aria-labelledby="scheduleModalLabel" aria-hidden="true">
				  <div class="modal-dialog modal-dialog-centered">
					<div class="modal-content shadow-lg rounded-4 border-0">
					  <div class="modal-header bg-success text-white rounded-top-4">
						<h5 class="modal-title" id="scheduleModalLabel">
						  <i class="fa-solid fa-calendar-plus me-2"></i>Записати на прийом
						</h5>
						<button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Закрити"></button>
					  </div>

					  <form method="post" action="/main/addschedule" class="needs-validation" novalidate>
						<div class="modal-body bg-light p-4">
							<input type="hidden" name="patient_id" value="<?= $patient->id; ?>">

							<div class="mb-3">
								<label for="date" class="form-label fw-semibold">Дата прийому</label>
								<input type="date" class="form-control shadow-sm" name="date" required>
							</div>

							<div class="mb-3">
								<label for="time" class="form-label fw-semibold">Час</label>
								<input type="time" class="form-control shadow-sm" name="time" required>
							</div>

							<div class="mb-3">
								<label for="note" class="form-label fw-semibold">Примітка / причина</label>
								<textarea class="form-control shadow-sm" name="note" rows="3" placeholder="Коротко опишіть причину візиту" required></textarea>
							</div>
						</div>

						<div class="modal-footer bg-light border-0">
						  <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Скасувати</button>
						  <button type="submit" class="btn btn-success">
							<i class="fa-solid fa-check me-1"></i> Зберегти запис
						  </button>
						</div>
					  </form>
					</div>
				  </div>
				</div>

            </div>
        </div>
    </section>

</div>

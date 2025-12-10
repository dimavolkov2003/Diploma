<!-- 🔝 Верхня панель -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm rounded-3 px-3 py-2 mb-4">
	<a class="navbar-brand fw-bold text-white" href="/">
		<i class="fa-solid fa-brain me-2"></i>AI Clinic
	</a>
	<div class="collapse navbar-collapse">
		<ul class="navbar-nav ms-auto">
			<li class="nav-item mx-2">
				<a href="/patients/list" class="btn btn-outline-light btn-sm fw-semibold">
					<i class="fa-solid fa-list me-1"></i> Список пацієнтів
				</a>
			</li>
		</ul>
	</div>
</nav>
	
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fa-solid fa-user-plus me-2"></i>Новий пацієнт</h4>
                </div>
                <div class="card-body">
                    <form action="/patients/save" method="post" id="newPatientForm">

                        <div class="mb-3">
                            <label class="form-label fw-bold">ПІБ *</label>
                            <input type="text" name="full_name" class="form-control" placeholder="Введіть повне ім’я" required>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Дата народження</label>
                                <input type="date" name="birthdate" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Стать</label>
                                <select name="gender" class="form-select">
                                    <option value="">— не вказано —</option>
                                    <option value="чоловік">Чоловік</option>
                                    <option value="жінка">Жінка</option>
                                    <option value="інше">Інше</option>
                                </select>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Телефон</label>
                                <input type="tel" name="phone" class="form-control" placeholder="+380 (__) ___-__-__">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-bold">Email</label>
                                <input type="email" name="email" class="form-control" placeholder="example@gmail.com">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Примітки</label>
                            <textarea name="notes" class="form-control" rows="3" placeholder="Додаткові коментарі або інформація"></textarea>
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-2">
                            <i class="fa-solid fa-floppy-disk me-2"></i>Зберегти пацієнта
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

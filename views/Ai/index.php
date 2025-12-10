<div class="py-4">	
	<div class="mb-4">
		<a href="/main/index" class="btn btn-outline-secondary btn-sm">
			<svg class="svg-inline--fa fa-arrow-left me-2" aria-hidden="true" focusable="false" data-prefix="fas" data-icon="arrow-left" role="img" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" data-fa-i2svg=""><path fill="currentColor" d="M9.4 233.4c-12.5 12.5-12.5 32.8 0 45.3l160 160c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L109.2 288 416 288c17.7 0 32-14.3 32-32s-14.3-32-32-32l-306.7 0L214.6 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0l-160 160z"></path></svg><!-- <i class="fa-solid fa-arrow-left me-2"></i> Font Awesome fontawesome.com --> 
			Завершити редагування
		</a>
	</div>
	<div>
	  <div class="card mb-4">
		<div class="card-header bg-primary text-white"><b>🧠 Статус моделі</b></div>
		<div class="card-body">
		  <p><b>Останнє оновлення:</b> 12.09.2025</p>
		  <p><b>Точність:</b> <span id="accuracy">92.4%</span></p>
		  <p><b>Статус:</b> <span class="badge bg-success">Активна</span></p>
		</div>
	  </div>


	  <div class="card mb-4">
		<div class="card-header bg-info text-white"><b>⚙️ Керування моделлю</b></div>
		<div class="card-body">
		  <div class="mb-3">
			<button id="retrainBtn" class="btn btn-primary me-2">🔁 Перенавчити модель</button>
			<button id="clearCacheBtn" class="btn btn-secondary me-2">🧹 Очистити кеш</button>
			<button id="resetBtn" class="btn btn-warning me-2">🔄 Скинути параметри</button>
			<button id="saveBtn" class="btn btn-success">💾 Зберегти зміни</button>
		  </div>

		  <div class="progress mb-2 d-none" id="progressContainer">
			<div class="progress-bar progress-bar-striped progress-bar-animated" id="progressBar" style="width:0%">0%</div>
		  </div>

		  <small class="text-muted">Усі зміни зберігаються локально у вашому браузері.</small>
		</div>
	  </div>


	  <div class="card mb-4">
		<div class="card-header bg-warning"><b>🎚️ Налаштування порогів</b></div>
		<div class="card-body">
		  <div>
			<label class="slider-label">Чутливість до депресії: <span id="s1val"></span></label>
			<input type="range" min="0" max="100" class="form-range" id="s1">
		  </div>
		  <div>
			<label class="slider-label">Порог емоційної тривоги: <span id="s2val"></span></label>
			<input type="range" min="0" max="100" class="form-range" id="s2">
		  </div>
		  <div>
			<label class="slider-label">Інтенсивність тригерів: <span id="s3val"></span></label>
			<input type="range" min="0" max="100" class="form-range" id="s3">
		  </div>
		  <div>
			<label class="slider-label">Рівень оптимізму: <span id="s4val"></span></label>
			<input type="range" min="0" max="100" class="form-range" id="s4">
		  </div>
		  <div>
			<label class="slider-label">Толерантність до стресу: <span id="s5val"></span></label>
			<input type="range" min="0" max="100" class="form-range" id="s5">
		  </div>
		</div>
	  </div>


	  <div class="card mb-4">
		<div class="card-header bg-dark text-white"><b>🧾 Логи системи</b></div>
		<div class="card-body">
		  <div class="log-box" id="logBox">
			[Ініціалізація системи...]<br>
			Модуль успішно активовано.<br>
		  </div>
		</div>
	  </div>
	</div>
</div>

<script>
const sliders = ['s1','s2','s3','s4','s5'];
const vals = ['s1val','s2val','s3val','s4val','s5val'];
const logBox = document.getElementById('logBox');

// ініціалізація або завантаження з localStorage
sliders.forEach((id,i)=>{
  const el = document.getElementById(id);
  const val = localStorage.getItem(id) || Math.floor(Math.random()*80+10);
  el.value = val;
  document.getElementById(vals[i]).innerText = val;
  el.addEventListener('input',()=>{
    document.getElementById(vals[i]).innerText = el.value;
  });
});

// функція логів
function addLog(msg) {
  const now = new Date().toLocaleTimeString();
  logBox.innerHTML += `[${now}] ${msg}<br>`;
  logBox.scrollTop = logBox.scrollHeight;
}

// зберегти
document.getElementById('saveBtn').onclick = ()=>{
  sliders.forEach(id=>{
    localStorage.setItem(id, document.getElementById(id).value);
  });
  addLog('Параметри збережено у локальному сховищі.');
  alert('✅ Параметри збережено!');
};

// очистити кеш
document.getElementById('clearCacheBtn').onclick = ()=>{
  addLog('Кеш аналізу очищено.');
  alert('🧹 Кеш очищено!');
};

// скинути
document.getElementById('resetBtn').onclick = ()=>{
  sliders.forEach(id=>{
    const val = 50;
    document.getElementById(id).value = val;
    document.getElementById(id+'val').innerText = val;
    localStorage.setItem(id,val);
  });
  addLog('Параметри скинуто до базових значень.');
  alert('🔄 Параметри скинуто!');
};

// перенавчання
document.getElementById('retrainBtn').onclick = ()=>{
  const pc = document.getElementById('progressContainer');
  const pb = document.getElementById('progressBar');
  pc.classList.remove('d-none');
  pb.style.width = '0%';
  pb.innerText = '0%';
  let progress = 0;
  addLog('Почато перенавчання моделі...');
  const interval = setInterval(()=>{
    progress += Math.random()*10;
    if(progress>=100) progress=100;
    pb.style.width = progress.toFixed(0)+'%';
    pb.innerText = progress.toFixed(0)+'%';
    if(progress>=100){
      clearInterval(interval);
      setTimeout(()=>pc.classList.add('d-none'),1000);
      addLog('Перенавчання завершено. Δ точність +0.3%.');
      document.getElementById('accuracy').innerText = '92.7%';
      alert('✅ Перенавчання завершено успішно!');
    }
  },300);
};
</script>
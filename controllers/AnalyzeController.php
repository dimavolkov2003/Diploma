<?php

namespace controllers;



class AnalyzeController extends Controller {

    public function indexAction() {
        $id = (int)($_GET['id'] ?? 0);
        $patient = \R::findOne('patients', 'id = ?', [$id]);
        if(!$patient) {
            die('Пацієнта не знайдено.');
        }
        $this->set(compact('patient'));
    }

    public function textAction() {
        $id = (int)($_POST['patient_id'] ?? 0);
        $text = trim($_POST['complaint'] ?? '');

        if(!$id || !$text) {
            die('Неповні дані.');
        }

        $this->performAnalysis($id, $text, 'text');
    }

    public function imageAction() {
        $id = (int)($_POST['patient_id'] ?? 0);

        if(!$id || empty($_FILES['image']['tmp_name'])) {
            die('Файл не завантажено.');
        }

        $text = $this->getTextFromImage($_FILES['image']);
        $this->performAnalysis($id, $text, 'image');
    }

    public function handwritingAction() {
        $id = (int)($_POST['patient_id'] ?? 0);

        if(!$id || empty($_FILES['handwritten']['tmp_name'])) {
            die('Файл не завантажено.');
        }

        $text = $this->getTextFromImage($_FILES['handwritten']);
        $this->performAnalysis($id, $text, 'handwriting');
    }

    protected function performAnalysis($id, $text, $source) {

        $lower = mb_strtolower($text);
        $sentiment = 'нейтральний';
        $probability = rand(45, 60);
        $triggers = [];

		$negative_words = [
			'погано','депрес','тривога','сум','біль','страх','безсилля','плач','сумний','сумно',
			'тяжко','втом','злий','злість','знервован','дратівлив','розчарув','втрата','самотн','порожнеч',
			'хвор','болить','гірко','пригніч','стрес','тривожн','паніка','криза','нестача','проблем',
			'жах','нестерпн','провал','безсоння','невпевненість','апат','ненавист','роздрат','сумнів',
			'нещаст','песимізм','зневір','невдач','холодн','образ','нестерп','відчай','втратив надію'
		];

		$positive_words = [
			'добре','щаслив','задоволен','радість','спокій','енергія',
			'успіх','натхнен','любов','тепло','вдячн','сила','впевнен','спокійний','посмішка','радісний',
			'позитив','захоплен','здоров','цікав','приємн','оптимізм','мотивован','радію','справився','вийшло',
			'гарно','легко','щастя','задоволення','заспокоївся','мир','світло','надія','молодець','підтримка',
			'люблю','доброзичл','спокійно','щир','натхнення','усміхаюся','мотив','допоміг','радісно'
		];

        foreach($negative_words as $w){
            if(mb_strpos($lower,$w)!==false){
                $sentiment = 'негативний';
                $probability = rand(65,90);
                $triggers[] = $w;
            }
        }
        foreach($positive_words as $w){
            if(mb_strpos($lower,$w)!==false && $sentiment!=='негативний'){
                $sentiment = 'позитивний';
                $probability = rand(65,90);
                $triggers[] = $w;
            }
        }

        $_SESSION['analysis_result'] = [
            'patient_id'   => $id,
            'text'         => $text,
            'source'       => $source,
            'sentiment'    => $sentiment,
            'probability'  => $probability,
            'triggers'     => implode(', ', $triggers),
            'created_at'   => date('Y-m-d H:i:s'),
        ];

        header('Location: /analyze/result');
        exit;
    }

	protected function getTextFromImage($file) {
		$api_key = 'helloworld';
		$tmp_path = $file['tmp_name'];


		$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
		if (!$ext) $ext = 'png';

		$fixed_path = sys_get_temp_dir() . '/ocr_upload_' . uniqid() . '.' . $ext;
		copy($tmp_path, $fixed_path);


		$post = [
			'file' => new \CURLFile($fixed_path, $file['type'], basename($fixed_path)),
			'language' => 'eng',
		];

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL, 'https://api.ocr.space/parse/image');
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POST, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
		curl_setopt($ch, CURLOPT_HTTPHEADER, ["apikey: {$api_key}"]);
		curl_setopt($ch, CURLOPT_TIMEOUT, 30);
		$response = curl_exec($ch);

		if ($response === false) {
			$err = curl_error($ch);
		}

		curl_close($ch);
		@unlink($fixed_path); 

		$result = json_decode($response, true);

		if(isset($result['ParsedResults'][0]['ParsedText'])) {
			$text = trim($result['ParsedResults'][0]['ParsedText']);
			return $text;
		}
	}

	
	
	public function resultAction() {
		if(empty($_SESSION['analysis_result'])) {
			die('Результати аналізу відсутні.');
		}

		$res = $_SESSION['analysis_result'];
		$patient = \R::findOne('patients', 'id = ?', [$res['patient_id']]);

		// Історія попередніх прийомів
		$history = \R::getAll("
			SELECT date, sentiment, probability
			FROM appointments
			WHERE patient_id = ?
			ORDER BY date DESC
			LIMIT 10
		", [$res['patient_id']]);

		$this->set(compact('patient', 'res', 'history'));
	}
	
	public function saveAction(){
		$id            = (int)($_POST['patient_id'] ?? 0);
		$complaint     = trim($_POST['complaint'] ?? '');
		$sentiment     = trim($_POST['sentiment'] ?? '');
		$probability   = (float)($_POST['probability'] ?? 0);
		$recommendation = trim($_POST['recommendation'] ?? '');
		$diagnosis     = trim($_POST['diagnosis'] ?? '');
		$triggers      = trim($_POST['triggers'] ?? '');

		echo "<pre>";
		echo "diagnosis = {$diagnosis}\n";
		echo "recommendation = {$recommendation}\n";
		echo "</pre>";

		if (!$id) {
			die('Не вказано ID пацієнта.');
		}

		// 🔹 Перевіряємо, що пацієнт існує
		$patient = \R::findOne('patients', 'id = ?', [$id]);
		if (!$patient) {
			die('Пацієнта не знайдено.');
		}

		// 🔹 Створюємо новий запис прийому
		$appointment = \R::dispense('appointments');
		$appointment->patient_id   = $id;
		$appointment->date         = date('Y-m-d H:i:s');
		$appointment->complaint    = $complaint;
		$appointment->sentiment    = $sentiment;
		$appointment->probability  = $probability;
		$appointment->diagnosis    = $diagnosis;
		$appointment->recommendation = $recommendation;
		$appointment->created_at   = date('Y-m-d H:i:s');

		try {
			if (\R::inspect('appointments')['triggers']) {
				$appointment->triggers = $triggers;
			}
		} catch (\Exception $e) {
			// 
		}

		try {
			$idNew = \R::store($appointment);
			echo "<p> Запис збережено успішно (ID = {$idNew})</p>";
			header('Refresh: 2; URL=/main/user?id=' . $id);
			exit;
		} catch (\Exception $e) {
			echo "<p>Помилка збереження: " . $e->getMessage() . "</p>";
		}
	}


}

<?php

namespace controllers;



class MainController extends Controller {
	
	public function indexAction() {

		$todayPatients = \R::getAll("
			SELECT 
				s.id AS scheduled_id,
				p.id AS patient_id,
				p.full_name,
				s.date,
				s.note,
				a.sentiment,
				a.probability,
				a.complaint
			FROM scheduled s
			JOIN patients p ON p.id = s.patient_id
			LEFT JOIN appointments a ON a.patient_id = p.id
			WHERE DATE(s.date) = CURDATE()
			ORDER BY s.date ASC
		");

		// Маркуємо хто новий, хто ні
		foreach ($todayPatients as &$tp) {
			if (!empty($tp['probability'])) {
				$tp['is_new'] = false;
			} else {
				$tp['is_new'] = true;
			}
		}

		$scheduled = \R::getAll("
			SELECT s.id, p.full_name, s.date, s.note
			FROM scheduled s
			JOIN patients p ON p.id = s.patient_id
			WHERE s.date >= NOW()
			ORDER BY s.date ASC
			LIMIT 5
		");

		$this->set(compact('todayPatients', 'scheduled'));
	}

	public function userAction() {
		$id = (int)$_GET['id'];

		$patient = \R::findOne('patients', 'id = ?', [$id]);

		$appointments = \R::findAll('appointments', 'patient_id = ? ORDER BY date DESC', [$id]);

		$scheduled = \R::findAll('scheduled', 'patient_id = ? ORDER BY date ASC', [$id]);

		$this->set(compact('patient', 'appointments', 'scheduled'));
	}
	
	public function addscheduleAction() {
		$patient_id = (int)$_POST['patient_id'];
		$date = trim($_POST['date']);
		$time = trim($_POST['time']);
		$note = trim($_POST['note']);

		if ($patient_id && $date && $time) {
			$datetime = $date . ' ' . $time . ':00';
			$rec = \R::dispense('scheduled');
			$rec->patient_id = $patient_id;
			$rec->date = $datetime;
			$rec->note = $note;
			$rec->created_at = date('Y-m-d H:i:s');
			\R::store($rec);
		}

		redirect();
	}



	

}


























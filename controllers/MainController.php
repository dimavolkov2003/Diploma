<?php

namespace controllers;

class MainController extends Controller
{
    /**
     * Головна панель системи
     */
    public function indexAction()
    {
        $todayPatients = \R::getAll("
            SELECT 
                s.id            AS scheduled_id,
                p.id            AS patient_id,
                p.full_name,
                s.date,
                s.note,
                a.sentiment,
                a.probability,
                a.complaint
            FROM scheduled s
            JOIN patients p ON p.id = s.patient_id
            LEFT JOIN appointments a 
                ON a.patient_id = p.id 
               AND DATE(a.date) = DATE(s.date)
            WHERE DATE(s.date) = CURDATE()
            ORDER BY s.date ASC
        ");

        foreach ($todayPatients as &$tp) {
            $tp['is_new'] = empty($tp['sentiment']);
            $tp['risk']   = $this->calculateRiskLevel($tp['sentiment'], $tp['probability']);
        }

        $scheduled = \R::getAll("
            SELECT s.id, p.full_name, s.date, s.note
            FROM scheduled s
            JOIN patients p ON p.id = s.patient_id
            WHERE s.date > NOW()
            ORDER BY s.date ASC
            LIMIT 10
        ");

        $stats = \R::getAll("
            SELECT 
                sentiment,
                COUNT(*) AS cnt
            FROM appointments
            GROUP BY sentiment
        ");

        $sentimentStats = [
            'позитивний' => 0,
            'нейтральний'=> 0,
            'негативний' => 0
        ];

        foreach ($stats as $row) {
            $sentimentStats[$row['sentiment']] = (int)$row['cnt'];
        }

        $criticalPatients = \R::getAll("
            SELECT 
                p.id,
                p.full_name,
                a.probability,
                a.date
            FROM appointments a
            JOIN patients p ON p.id = a.patient_id
            WHERE a.sentiment = 'негативний'
              AND a.probability >= 80
            ORDER BY a.probability DESC
            LIMIT 5
        ");

        $trend = \R::getAll("
            SELECT 
                DATE(date) AS d,
                AVG(probability) AS avg_prob
            FROM appointments
            WHERE date >= DATE_SUB(CURDATE(), INTERVAL 14 DAY)
            GROUP BY DATE(date)
            ORDER BY d ASC
        ");

        $this->set(compact(
            'todayPatients',
            'scheduled',
            'sentimentStats',
            'criticalPatients',
            'trend'
        ));
    }

    /**
     * Картка пацієнта
     */
    public function userAction()
    {
        $id = (int)($_GET['id'] ?? 0);
        if (!$id) {
            $this->fail('Не вказано ідентифікатор пацієнта');
        }

        $patient = \R::findOne('patients', 'id = ?', [$id]);
        if (!$patient) {
            $this->fail('Пацієнта не знайдено');
        }

        $appointments = \R::getAll("
            SELECT *
            FROM appointments
            WHERE patient_id = ?
            ORDER BY date DESC
        ", [$id]);

        $scheduled = \R::getAll("
            SELECT *
            FROM scheduled
            WHERE patient_id = ?
            ORDER BY date ASC
        ", [$id]);

        $personalTrend = \R::getAll("
            SELECT 
                DATE(date) AS d,
                probability
            FROM appointments
            WHERE patient_id = ?
            ORDER BY date ASC
        ", [$id]);

        $this->set(compact(
            'patient',
            'appointments',
            'scheduled',
            'personalTrend'
        ));
    }

    /**
     * Додавання запису на прийом
     */
    public function addscheduleAction()
    {
        $patient_id = (int)($_POST['patient_id'] ?? 0);
        $date       = trim($_POST['date'] ?? '');
        $time       = trim($_POST['time'] ?? '');
        $note       = trim($_POST['note'] ?? '');

        if (!$patient_id || !$date || !$time) {
            redirect();
        }

        $rec = \R::dispense('scheduled');
        $rec->patient_id = $patient_id;
        $rec->date       = "{$date} {$time}:00";
        $rec->note       = $note;
        $rec->created_at = date('Y-m-d H:i:s');

        \R::store($rec);
        redirect();
    }

}

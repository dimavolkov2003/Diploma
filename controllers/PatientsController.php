<?php

namespace controllers;

class PatientsController extends Controller
{
    /**
     * Головна сторінка модуля пацієнтів
     * Аналітичний огляд
     */
    public function indexAction()
    {
        $totalPatients = \R::count('patients');
        $totalAppointments = \R::count('appointments');
        $sentimentCounts = \R::getAll("
            SELECT sentiment, COUNT(*) AS cnt
            FROM appointments
            GROUP BY sentiment
        ");

        $sentimentStats = [
            'позитивний' => 0,
            'нейтральний'=> 0,
            'негативний' => 0
        ];

        foreach ($sentimentCounts as $row) {
            $sentimentStats[$row['sentiment']] = (int)$row['cnt'];
        }
 
        $avgProbability = \R::getCell("
            SELECT AVG(probability)
            FROM appointments
            WHERE probability IS NOT NULL
        ");

        $highRiskPatients = \R::getAll("
            SELECT p.id, p.full_name, a.probability
            FROM patients p
            JOIN appointments a ON a.patient_id = p.id
            WHERE a.sentiment = 'негативний'
              AND a.probability >= 80
            ORDER BY a.probability DESC
            LIMIT 10
        ");

        $this->set(compact(
            'totalPatients',
            'totalAppointments',
            'sentimentStats',
            'avgProbability',
            'highRiskPatients'
        ));
    }

    /**
     * Збереження нового пацієнта
     */
    public function saveAction()
    {
        $full_name = trim($_POST['full_name'] ?? '');
        $birthdate = trim($_POST['birthdate'] ?? '');
        $gender    = trim($_POST['gender'] ?? '');
        $phone     = trim($_POST['phone'] ?? '');
        $email     = trim($_POST['email'] ?? '');
        $notes     = trim($_POST['notes'] ?? '');

        if (!$full_name) {
            $this->fail('Ім’я пацієнта обов’язкове');
        }

        $patient = \R::dispense('patients');
        $patient->full_name  = $full_name;
        $patient->birth_date = $birthdate ?: null;
        $patient->gender     = $gender;
        $patient->phone      = $phone;
        $patient->email      = $email;
        $patient->notes      = $notes;
        $patient->created_at = date('Y-m-d H:i:s');

        \R::store($patient);
        redirect('/');
    }

    /**
     * Аналітичний список пацієнтів
     */
    public function listAction()
    {
        $patients = \R::getAll("
            SELECT 
                p.*,
                a.sentiment,
                a.probability,
                a.date AS last_date
            FROM patients p
            LEFT JOIN appointments a ON a.id = (
                SELECT id
                FROM appointments
                WHERE patient_id = p.id
                ORDER BY date DESC
                LIMIT 1
            )
            ORDER BY last_date DESC
        ");

        $countPositive = \R::count('appointments', 'sentiment = ?', ['позитивний']);
        $countNeutral  = \R::count('appointments', 'sentiment = ?', ['нейтральний']);
        $countNegative = \R::count('appointments', 'sentiment = ?', ['негативний']);

        $ageStats = [
            '18-30' => ['позитивний' => 0, 'нейтральний' => 0, 'негативний' => 0],
            '31-45' => ['позитивний' => 0, 'нейтральний' => 0, 'негативний' => 0],
            '46-60' => ['позитивний' => 0, 'нейтральний' => 0, 'негативний' => 0],
            '60+'   => ['позитивний' => 0, 'нейтральний' => 0, 'негативний' => 0],
        ];

        foreach ($patients as $p) {
            if (empty($p['birth_date']) || empty($p['sentiment'])) {
                continue;
            }

            $age = (new \DateTime($p['birth_date']))->diff(new \DateTime())->y;

            if ($age <= 30) $group = '18-30';
            elseif ($age <= 45) $group = '31-45';
            elseif ($age <= 60) $group = '46-60';
            else $group = '60+';

            $ageStats[$group][$p['sentiment']]++;
        }

        $critical = array_filter(
            $patients,
            fn($p) => $p['sentiment'] === 'негативний' && $p['probability'] >= 75
        );

        usort($critical, fn($a, $b) => $b['probability'] <=> $a['probability']);
        $critical = array_slice($critical, 0, 10);

        $active = [];
        $inactive = [];

        foreach ($patients as $p) {
            if (!empty($p['last_date']) && strtotime($p['last_date']) > strtotime('-30 days')) {
                $active[] = $p;
            } else {
                $inactive[] = $p;
            }
        }

        $this->set(compact(
            'patients',
            'critical',
            'active',
            'inactive',
            'countPositive',
            'countNeutral',
            'countNegative',
            'ageStats'
        ));
    }
}

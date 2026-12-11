<?php

namespace Classes;

use PDO;
use Classes\DbConnector;

class Treatment
{
    private $treatmentId;
    private $appointmentId;
    private $patientId;
    private $doctorId;
    private $conditionSummary;
    private $treatmentNotes;

    public function __construct($treatmentId, $appointmentId, $patientId, $doctorId, $conditionSummary, $treatmentNotes)
    {
        $this->treatmentId = $treatmentId;
        $this->appointmentId = $appointmentId;
        $this->patientId = $patientId;
        $this->doctorId = $doctorId;
        $this->conditionSummary = $conditionSummary;
        $this->treatmentNotes = $treatmentNotes;
    }

    public static function addTreatment(PDO $con, $appointmentId, $patientId, $doctorId, $conditionSummary, $treatmentNotes): bool
    {
        $stmt = $con->prepare("
            INSERT INTO treatments (appointment_id, patient_id, doctor_id, condition_summary, treatment_notes) 
            VALUES (:appointment_id, :patient_id, :doctor_id, :condition_summary, :treatment_notes)
        ");
        return $stmt->execute([
            ':appointment_id' => $appointmentId,
            ':patient_id' => $patientId,
            ':doctor_id' => $doctorId,
            ':condition_summary' => $conditionSummary,
            ':treatment_notes' => $treatmentNotes
        ]);
    }

    public static function getByAppointmentId(PDO $con, $appointmentId): ?Treatment
    {
        $stmt = $con->prepare("SELECT * FROM treatments WHERE appointment_id = :appointment_id");
        $stmt->execute([':appointment_id' => $appointmentId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return new Treatment(
                $row['treatment_id'],
                $row['appointment_id'],
                $row['patient_id'],
                $row['doctor_id'],
                $row['condition_summary'],
                $row['treatment_notes']
            );
        }

        return null;
    }
}

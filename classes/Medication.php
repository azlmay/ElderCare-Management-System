<?php

namespace Classes;

use PDO;
use PDOException;

class Medication
{
    private $medicationId;
    private $patientId;
    private $appointmentId;
    private $doctorId;
    private $name;
    private $dosage;
    private $instructions;
    private $startDate;
    private $endDate;

    public function __construct($medicationId, $patientId, $appointmentId, $doctorId, $name, $dosage, $instructions, $startDate, $endDate)
    {
        $this->medicationId = $medicationId;
        $this->patientId = $patientId;
        $this->appointmentId = $appointmentId;
        $this->doctorId = $doctorId;
        $this->name = $name;
        $this->dosage = $dosage;
        $this->instructions = $instructions;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public static function addMedication(PDO $con, $patientId, $appointmentId, $doctorId, $name, $dosage, $instructions, $startDate, $endDate): bool
    {
        try {
            $query = "INSERT INTO medications (patient_id, appointment_id, doctor_id, name, dosage, instructions, start_date, end_date) 
                      VALUES (:patient_id, :appointment_id, :doctor_id, :name, :dosage, :instructions, :start_date, :end_date)";

            $stmt = $con->prepare($query);
            $stmt->bindParam(':patient_id', $patientId, PDO::PARAM_INT);
            $stmt->bindParam(':appointment_id', $appointmentId, PDO::PARAM_INT);
            $stmt->bindParam(':doctor_id', $doctorId, PDO::PARAM_INT);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':dosage', $dosage);
            $stmt->bindParam(':instructions', $instructions);
            $stmt->bindParam(':start_date', $startDate);
            $stmt->bindParam(':end_date', $endDate);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error adding medication: " . $e->getMessage());
            return false;
        }
    }

    public static function getByAppointmentId(PDO $con, $appointmentId): array
    {
        try {
            $stmt = $con->prepare("SELECT * FROM medications WHERE appointment_id = :appointment_id");
            $stmt->bindParam(':appointment_id', $appointmentId, PDO::PARAM_INT);
            $stmt->execute();

            $medications = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $medications[] = new Medication(
                    $row['medication_id'],
                    $row['patient_id'],
                    $row['appointment_id'],
                    $row['doctor_id'],
                    $row['name'],
                    $row['dosage'],
                    $row['instructions'],
                    $row['start_date'],
                    $row['end_date']
                );
            }
            return $medications;
        } catch (PDOException $e) {
            error_log("Error fetching medications by appointment: " . $e->getMessage());
            return [];
        }
    }

    public static function getByPatientId(PDO $con, $patientId): array
    {
        try {
            $stmt = $con->prepare("SELECT * FROM medications WHERE patient_id = :patient_id");
            $stmt->bindParam(':patient_id', $patientId, PDO::PARAM_INT);
            $stmt->execute();

            $medications = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $medications[] = new Medication(
                    $row['medication_id'],
                    $row['patient_id'],
                    $row['appointment_id'],
                    $row['doctor_id'],
                    $row['name'],
                    $row['dosage'],
                    $row['instructions'],
                    $row['start_date'],
                    $row['end_date']
                );
            }
            return $medications;
        } catch (PDOException $e) {
            error_log("Error fetching medications by patient: " . $e->getMessage());
            return [];
        }
    }

    public static function getByDoctorId(PDO $con, $doctorId): array
    {
        try {
            $stmt = $con->prepare("SELECT * FROM medications WHERE doctor_id = :doctor_id");
            $stmt->bindParam(':doctor_id', $doctorId, PDO::PARAM_INT);
            $stmt->execute();

            $medications = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $medications[] = new Medication(
                    $row['medication_id'],
                    $row['patient_id'],
                    $row['appointment_id'],
                    $row['doctor_id'],
                    $row['name'],
                    $row['dosage'],
                    $row['instructions'],
                    $row['start_date'],
                    $row['end_date']
                );
            }
            return $medications;
        } catch (PDOException $e) {
            error_log("Error fetching medications by doctor: " . $e->getMessage());
            return [];
        }
    }

    // Getter methods
    public function getMedicationId()
    {
        return $this->medicationId;
    }

    public function getPatientId()
    {
        return $this->patientId;
    }

    public function getAppointmentId()
    {
        return $this->appointmentId;
    }

    public function getDoctorId()
    {
        return $this->doctorId;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getDosage()
    {
        return $this->dosage;
    }

    public function getInstructions()
    {
        return $this->instructions;
    }

    public function getStartDate()
    {
        return $this->startDate;
    }

    public function getEndDate()
    {
        return $this->endDate;
    }
}

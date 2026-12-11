<?php

namespace Classes;

class Appointment
{
    private $appointmentId;
    private $patientId;
    private $doctorId;
    private $nurseId;
    private $hostId;
    private $appointmentDate;
    private $appointmentTime;
    private $notes;
    private $status;

    public function __construct(
        $appointmentId,
        $patientId,
        $doctorId,
        $nurseId,
        $hostId,
        $appointmentDate,
        $appointmentTime,
        $notes = null,
        $status = 'pending'
    ) {
        $this->appointmentId = $appointmentId;
        $this->patientId = $patientId;
        $this->doctorId = $doctorId;
        $this->nurseId = $nurseId;
        $this->hostId = $hostId;
        $this->appointmentDate = $appointmentDate;
        $this->appointmentTime = $appointmentTime;
        $this->notes = $notes;
        $this->status = $status;
    }

    public static function addAppointment(\PDO $con, Appointment $appointment): bool
    {
        $stmt = $con->prepare("INSERT INTO appointments (patient_id, doctor_id, nurse_id, host_id, appointment_date, appointment_time, notes, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $appointment->getPatientId(),
            $appointment->getDoctorId(),
            $appointment->getNurseId(),
            $appointment->getHostId(),
            $appointment->getAppointmentDate(),
            $appointment->getAppointmentTime(),
            $appointment->getNotes(),
            $appointment->getStatus()
        ]);
    }

    public function updateAppointment(\PDO $con): bool
    {
        $stmt = $con->prepare("UPDATE appointments SET patient_id=?, doctor_id=?, nurse_id=?, host_id=?, appointment_date=?, appointment_time=?, notes=?, status=? WHERE appointment_id=?");
        return $stmt->execute([
            $this->patientId,
            $this->doctorId,
            $this->nurseId,
            $this->hostId,
            $this->appointmentDate,
            $this->appointmentTime,
            $this->notes,
            $this->status,
            $this->appointmentId
        ]);
    }

    public function removeAppointment(\PDO $con): bool
    {
        $stmt = $con->prepare("DELETE FROM appointments WHERE appointment_id = ?");
        return $stmt->execute([$this->appointmentId]);
    }

    public static function getAppointmentById(\PDO $con, $id): ?Appointment
    {
        $stmt = $con->prepare("SELECT * FROM appointments WHERE appointment_id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);
        if ($row) {
            return new Appointment(
                $row['appointment_id'],
                $row['patient_id'],
                $row['doctor_id'],
                $row['nurse_id'],
                $row['host_id'],
                $row['appointment_date'],
                $row['appointment_time'],
                $row['notes'],
                $row['status'],
                $row['created_at'],
                $row['updated_at']
            );
        }
        return null;
    }
    public static function getAppointmentsByHostId(\PDO $con, int $hostId): array
    {
        $stmt = $con->prepare("SELECT * FROM appointments WHERE host_id = ? ORDER BY appointment_date DESC, appointment_time DESC");
        $stmt->execute([$hostId]);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $appointments = [];
        foreach ($rows as $row) {
            $appointments[] = new Appointment(
                $row['appointment_id'],
                $row['patient_id'],
                $row['doctor_id'],
                $row['nurse_id'],
                $row['host_id'],
                $row['appointment_date'],
                $row['appointment_time'],
                $row['notes'],
                $row['status'],
                $row['created_at'],
                $row['updated_at']
            );
        }
        return $appointments;
    }

    public static function getAppointmentsByNurseId(\PDO $con, int $nurseId): array
    {
        $stmt = $con->prepare("SELECT * FROM appointments WHERE nurse_id = ? AND doctor_id IS NULL ORDER BY appointment_date DESC, appointment_time DESC");
        $stmt->execute([$nurseId]);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $appointments = [];
        foreach ($rows as $row) {
            $appointments[] = new Appointment(
                $row['appointment_id'],
                $row['patient_id'],
                $row['doctor_id'],
                $row['nurse_id'],
                $row['host_id'],
                $row['appointment_date'],
                $row['appointment_time'],
                $row['notes'],
                $row['status'],
                $row['created_at'],
                $row['updated_at']
            );
        }
        return $appointments;
    }

    public static function getAppointmentsByDoctorId(\PDO $con, int $doctorId): array
    {
        $stmt = $con->prepare("SELECT * FROM appointments WHERE doctor_id = ? ORDER BY appointment_date DESC, appointment_time DESC");
        $stmt->execute([$doctorId]);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $appointments = [];
        foreach ($rows as $row) {
            $appointments[] = new Appointment(
                $row['appointment_id'],
                $row['patient_id'],
                $row['doctor_id'],
                $row['nurse_id'],
                $row['host_id'],
                $row['appointment_date'],
                $row['appointment_time'],
                $row['notes'],
                $row['status'],
                $row['created_at'],
                $row['updated_at']
            );
        }
        return $appointments;
    }

    public static function getAllAppointments(\PDO $con, $filter = []): array
    {
        $sql = "SELECT * FROM appointments";
        $params = [];
        $where = [];

        if (isset($filter['patient_id'])) {
            $where[] = "patient_id = ?";
            $params[] = $filter['patient_id'];
        }
        if (isset($filter['doctor_id'])) {
            $where[] = "doctor_id = ?";
            $params[] = $filter['doctor_id'];
        }
        if (isset($filter['nurse_id'])) {
            $where[] = "nurse_id = ?";
            $params[] = $filter['nurse_id'];
        }
        if (isset($filter['host_id'])) {
            $where[] = "host_id = ?";
            $params[] = $filter['host_id'];
        }

        if ($where) {
            $sql .= " WHERE " . implode(' AND ', $where);
        }

        $sql .= " ORDER BY appointment_date DESC, appointment_time DESC";
        $stmt = $con->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $appointments = [];
        foreach ($rows as $row) {
            $appointments[] = new Appointment(
                $row['appointment_id'],
                $row['patient_id'],
                $row['doctor_id'],
                $row['nurse_id'],
                $row['host_id'],
                $row['appointment_date'],
                $row['appointment_time'],
                $row['notes'],
                $row['status'],
                $row['created_at'],
                $row['updated_at']
            );
        }
        return $appointments;
    }

    public static function approveAppointment(\PDO $con, int $appointmentId): bool
    {
        $stmt = $con->prepare("UPDATE appointments SET status = 'confirmed' WHERE appointment_id = ?");
        return $stmt->execute([$appointmentId]);
    }

    public static function rejectAppointment(\PDO $con, int $appointmentId): bool
    {
        $stmt = $con->prepare("UPDATE appointments SET status = 'cancelled' WHERE appointment_id = ?");
        return $stmt->execute([$appointmentId]);
    }

    // Getters
    public function getAppointmentId()
    {
        return $this->appointmentId;
    }

    public function getPatientId()
    {
        return $this->patientId;
    }

    public function getDoctorId()
    {
        return $this->doctorId;
    }

    public function getNurseId()
    {
        return $this->nurseId;
    }

    public function getHostId()
    {
        return $this->hostId;
    }

    public function getAppointmentDate()
    {
        return $this->appointmentDate;
    }

    public function getAppointmentTime()
    {
        return $this->appointmentTime;
    }

    public function getNotes()
    {
        return $this->notes;
    }

    public function getStatus()
    {
        return $this->status;
    }

    // Setters
    public function setPatientId($val)
    {
        $this->patientId = $val;
    }

    public function setDoctorId($val)
    {
        $this->doctorId = $val;
    }

    public function setNurseId($val)
    {
        $this->nurseId = $val;
    }

    public function setHostId($val)
    {
        $this->hostId = $val;
    }

    public function setAppointmentDate($val)
    {
        $this->appointmentDate = $val;
    }

    public function setAppointmentTime($val)
    {
        $this->appointmentTime = $val;
    }

    public function setNotes($val)
    {
        $this->notes = $val;
    }

    public function setStatus($val)
    {
        $this->status = $val;
    }
}

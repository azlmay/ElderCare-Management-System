<?php

namespace Classes;

use PDO;
use PDOException;

class EmergencyAlert
{
    private $alertId;
    private $doctorId;   // Nullable
    private $nurseId;    // Nullable
    private $hostId;     // Sender (host)
    private $message;
    private $createdAt;
    private $updatedAt;

    public function __construct(
        $alertId = null,
        $doctorId = null,
        $nurseId = null,
        $hostId,
        $message,
        $createdAt = null,
        $updatedAt = null
    ) {
        $this->alertId = $alertId;
        $this->doctorId = $doctorId;
        $this->nurseId = $nurseId;
        $this->hostId = $hostId;
        $this->message = $message;
        $this->createdAt = $createdAt ?? date('Y-m-d H:i:s');
        $this->updatedAt = $updatedAt;
    }

    // Getters
    public function getAlertId()
    {
        return $this->alertId;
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

    public function getMessage()
    {
        return $this->message;
    }

    public function getCreatedAt()
    {
        return $this->createdAt;
    }

    public function getUpdatedAt()
    {
        return $this->updatedAt;
    }

    // Insert new alert
    public function addAlert(PDO $con): bool
    {
        $sql = "INSERT INTO emergency_alerts (doctor_id, nurse_id, host_id, message, created_at) 
                VALUES (:doctor_id, :nurse_id, :host_id, :message, :created_at)";
        $stmt = $con->prepare($sql);
        return $stmt->execute([
            ':doctor_id' => $this->doctorId,
            ':nurse_id' => $this->nurseId,
            ':host_id' => $this->hostId,
            ':message' => $this->message,
            ':created_at' => $this->createdAt,
        ]);
    }

    // Fetch single alert by its ID
    public static function getAlertById(PDO $con, int $alertId): ?EmergencyAlert
    {
        $stmt = $con->prepare("SELECT * FROM emergency_alerts WHERE alert_id = :alert_id LIMIT 1");
        $stmt->execute([':alert_id' => $alertId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            return self::fromRow($row);
        }
        return null;
    }

    // Get all alerts
    public static function getAllAlerts(PDO $con): array
    {
        $stmt = $con->query("SELECT * FROM emergency_alerts ORDER BY created_at DESC");
        $alerts = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $alerts[] = self::fromRow($row);
        }
        return $alerts;
    }

    // Get alerts by host
    public static function getAlertsByHostId(PDO $con, int $hostId): array
    {
        $stmt = $con->prepare("SELECT * FROM emergency_alerts WHERE host_id = :host_id ORDER BY created_at DESC");
        $stmt->execute([':host_id' => $hostId]);
        $alerts = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $alerts[] = self::fromRow($row);
        }
        return $alerts;
    }

    // Get alerts for a specific doctor
    public static function getAlertsByDoctorId(PDO $con, int $doctorId): array
    {
        $stmt = $con->prepare("SELECT * FROM emergency_alerts WHERE doctor_id = :doctor_id ORDER BY created_at DESC");
        $stmt->execute([':doctor_id' => $doctorId]);
        $alerts = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $alerts[] = self::fromRow($row);
        }
        return $alerts;
    }

    // Get alerts for a specific nurse
    public static function getAlertsByNurseId(PDO $con, int $nurseId): array
    {
        $stmt = $con->prepare("SELECT * FROM emergency_alerts WHERE nurse_id = :nurse_id ORDER BY created_at DESC");
        $stmt->execute([':nurse_id' => $nurseId]);
        $alerts = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $alerts[] = self::fromRow($row);
        }
        return $alerts;
    }

    // Get alerts that target both a given doctor and nurse
    public static function getAlertsByDoctorAndNurse(PDO $con, int $doctorId, int $nurseId): array
    {
        $stmt = $con->prepare("SELECT * FROM emergency_alerts WHERE doctor_id = :doctor_id AND nurse_id = :nurse_id ORDER BY created_at DESC");
        $stmt->execute([
            ':doctor_id' => $doctorId,
            ':nurse_id' => $nurseId
        ]);
        $alerts = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $alerts[] = self::fromRow($row);
        }
        return $alerts;
    }

    // Internal helper to map a row to object
    private static function fromRow(array $row): EmergencyAlert
    {
        return new EmergencyAlert(
            $row['alert_id'],
            $row['doctor_id'] ?? null,
            $row['nurse_id'] ?? null,
            $row['host_id'],
            $row['message'],
            $row['created_at'],
            $row['updated_at'] ?? null
        );
    }
}

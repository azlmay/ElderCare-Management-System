<?php

namespace Classes;

use PDO;
use PDOException;

class Payment
{
    private $paymentId;
    private $appointmentId;
    private $hostId;
    private $doctorId;
    private $nurseId;
    private $amount;
    private $paymentDate;
    private $status;
    private $createdAt;
    private $updatedAt;

    public function __construct(
        $paymentId,
        $appointmentId,
        $hostId,
        $doctorId = null,
        $nurseId = null,
        $amount,
        $paymentDate = null,
        $status = 'pending',
        $createdAt = null,
        $updatedAt = null
    ) {
        $this->paymentId = $paymentId;
        $this->appointmentId = $appointmentId;
        $this->hostId = $hostId;
        $this->doctorId = $doctorId;
        $this->nurseId = $nurseId;
        $this->amount = $amount;
        $this->paymentDate = $paymentDate ?? date('Y-m-d H:i:s');
        $this->status = $status;
        $this->createdAt = $createdAt;
        $this->updatedAt = $updatedAt;
    }

    // Getters
    public function getPaymentId()
    {
        return $this->paymentId;
    }

    public function getAppointmentId()
    {
        return $this->appointmentId;
    }

    public function getHostId()
    {
        return $this->hostId;
    }

    public function getDoctorId()
    {
        return $this->doctorId;
    }

    public function getNurseId()
    {
        return $this->nurseId;
    }

    public function getAmount()
    {
        return $this->amount;
    }

    public function getPaymentDate()
    {
        return $this->paymentDate;
    }

    public function getStatus()
    {
        return $this->status;
    }

    public function getCreatedAt()
    {
        return $this->createdAt;
    }

    public function getUpdatedAt()
    {
        return $this->updatedAt;
    }

    // Setters
    public function setPaymentId($paymentId): void
    {
        $this->paymentId = $paymentId;
    }

    public function setAppointmentId($appointmentId): void
    {
        $this->appointmentId = $appointmentId;
    }

    public function setHostId($hostId): void
    {
        $this->hostId = $hostId;
    }

    public function setDoctorId($doctorId): void
    {
        $this->doctorId = $doctorId;
    }

    public function setNurseId($nurseId): void
    {
        $this->nurseId = $nurseId;
    }

    public function setAmount($amount): void
    {
        $this->amount = $amount;
    }

    public function setPaymentDate($paymentDate): void
    {
        $this->paymentDate = $paymentDate;
    }

    public function setStatus($status): void
    {
        $this->status = $status;
    }

    public function setCreatedAt($createdAt): void
    {
        $this->createdAt = $createdAt;
    }

    public function setUpdatedAt($updatedAt): void
    {
        $this->updatedAt = $updatedAt;
    }

    // Add new payment
    public function addPayment(PDO $con): bool
    {
        $sql = "INSERT INTO payments 
                (appointment_id, host_id, doctor_id, nurse_id, amount, payment_date, status) 
                VALUES 
                (:appointment_id, :host_id, :doctor_id, :nurse_id, :amount, :payment_date, :status)";
        $stmt = $con->prepare($sql);
        return $stmt->execute([
            ':appointment_id' => $this->appointmentId,
            ':host_id' => $this->hostId,
            ':doctor_id' => $this->doctorId,
            ':nurse_id' => $this->nurseId,
            ':amount' => $this->amount,
            ':payment_date' => $this->paymentDate,
            ':status' => $this->status,
        ]);
    }

    // Update payment
    public function updatePayment(PDO $con): bool
    {
        $sql = "UPDATE payments SET 
                    appointment_id = :appointment_id,
                    host_id = :host_id,
                    doctor_id = :doctor_id,
                    nurse_id = :nurse_id,
                    amount = :amount,
                    payment_date = :payment_date,
                    status = :status,
                    updated_at = CURRENT_TIMESTAMP
                WHERE payment_id = :payment_id";
        $stmt = $con->prepare($sql);
        return $stmt->execute([
            ':appointment_id' => $this->appointmentId,
            ':host_id' => $this->hostId,
            ':doctor_id' => $this->doctorId,
            ':nurse_id' => $this->nurseId,
            ':amount' => $this->amount,
            ':payment_date' => $this->paymentDate,
            ':status' => $this->status,
            ':payment_id' => $this->paymentId,
        ]);
    }

    // Mark as completed
    public static function markAsCompleted(PDO $con, int $paymentId): bool
    {
        $sql = "UPDATE payments SET status = 'completed', payment_date = NOW() WHERE payment_id = :payment_id";
        $stmt = $con->prepare($sql);
        $stmt->bindParam(':payment_id', $paymentId, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Delete payment
    public static function deletePayment(PDO $con, int $paymentId, int $hostId): bool
    {
        $stmt = $con->prepare("DELETE FROM payments WHERE payment_id = :payment_id AND host_id = :host_id");
        return $stmt->execute([
            ':payment_id' => $paymentId,
            ':host_id' => $hostId,
        ]);
    }

    // Get payment by hostId and paymentId
    public static function getPaymentById(PDO $con, int $paymentId, int $hostId): ?Payment
    {
        $stmt = $con->prepare("SELECT * FROM payments WHERE payment_id = :payment_id AND host_id = :host_id");
        $stmt->execute([
            ':payment_id' => $paymentId,
            ':host_id' => $hostId,
        ]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return new Payment(
                $row['payment_id'],
                $row['appointment_id'],
                $row['host_id'],
                $row['doctor_id'],
                $row['nurse_id'],
                $row['amount'],
                $row['payment_date'],
                $row['status'],
                $row['created_at'],
                $row['updated_at']
            );
        }
        return null;
    }

    // Get pending payments by host id
    public static function getPendingPaymentByHostId(PDO $con, int $hostId): array
    {
        $stmt = $con->prepare("SELECT * FROM payments WHERE host_id = :host_id AND status = 'pending'");
        $stmt->execute([':host_id' => $hostId]);

        $payments = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $payments[] = new Payment(
                $row['payment_id'],
                $row['appointment_id'],
                $row['host_id'],
                $row['doctor_id'],
                $row['nurse_id'],
                $row['amount'],
                $row['payment_date'],
                $row['status'],
                $row['created_at'],
                $row['updated_at']
            );
        }
        return $payments;
    }
    // Get pending payments by doctor id
    public static function getPaymentsByDoctorId(PDO $con, int $doctorId, string $status = 'pending'): array
    {
        $stmt = $con->prepare("SELECT * FROM payments WHERE doctor_id = :doctor_id AND status = :status ORDER BY payment_date DESC");
        $stmt->execute([
            ':doctor_id' => $doctorId,
            ':status' => $status
        ]);

        $payments = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $payments[] = new Payment(
                $row['payment_id'],
                $row['appointment_id'],
                $row['host_id'],
                $row['doctor_id'],
                $row['nurse_id'],
                $row['amount'],
                $row['payment_date'],
                $row['status'],
                $row['created_at'],
                $row['updated_at']
            );
        }

        return $payments;
    }
    // Get confirmed all payments by nurse id
    public static function getPaymentsByNurseId(PDO $con, int $nurseId, string $status = 'confirmed'): array
    {
        $stmt = $con->prepare("SELECT * FROM payments WHERE nurse_id = :nurse_id AND status = :status ORDER BY payment_date DESC");
        $stmt->execute([
            ':nurse_id' => $nurseId,
            ':status' => $status
        ]);

        $payments = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $payments[] = new Payment(
                $row['payment_id'],
                $row['appointment_id'],
                $row['host_id'],
                $row['doctor_id'],
                $row['nurse_id'],
                $row['amount'],
                $row['payment_date'],
                $row['status'],
                $row['created_at'],
                $row['updated_at']
            );
        }

        return $payments;
    }
    // Get pending all payments by nurse id
    public static function getPendingPaymentsByNurseId(PDO $con, int $nurseId, string $status = 'pending'): array
    {
        $stmt = $con->prepare("SELECT * FROM payments WHERE nurse_id = :nurse_id AND status = :status ORDER BY payment_date DESC");
        $stmt->execute([
            ':nurse_id' => $nurseId,
            ':status' => $status
        ]);

        $payments = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $payments[] = new Payment(
                $row['payment_id'],
                $row['appointment_id'],
                $row['host_id'],
                $row['doctor_id'],
                $row['nurse_id'],
                $row['amount'],
                $row['payment_date'],
                $row['status'],
                $row['created_at'],
                $row['updated_at']
            );
        }

        return $payments;
    }


    // Get all payments by host id
    public static function getAllPaymentsByHostId(PDO $con, int $hostId): array
    {
        $stmt = $con->prepare("SELECT * FROM payments WHERE host_id = :host_id ORDER BY payment_date DESC");
        $stmt->execute([':host_id' => $hostId]);

        $payments = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $payments[] = new Payment(
                $row['payment_id'],
                $row['appointment_id'],
                $row['host_id'],
                $row['doctor_id'],
                $row['nurse_id'],
                $row['amount'],
                $row['payment_date'],
                $row['status'],
                $row['created_at'],
                $row['updated_at']
            );
        }
        return $payments;
    }

    // Get payments by appointment and host id
    public static function getPaymentsByAppointmentId(PDO $con, int $appointmentId, int $hostId): array
    {
        $stmt = $con->prepare("SELECT * FROM payments WHERE appointment_id = :appointment_id AND host_id = :host_id ORDER BY payment_date DESC");
        $stmt->execute([
            ':appointment_id' => $appointmentId,
            ':host_id' => $hostId,
        ]);
        $payments = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $payments[] = new Payment(
                $row['payment_id'],
                $row['appointment_id'],
                $row['host_id'],
                $row['doctor_id'],
                $row['nurse_id'],
                $row['amount'],
                $row['payment_date'],
                $row['status'],
                $row['created_at'],
                $row['updated_at']
            );
        }
        return $payments;
    }
}

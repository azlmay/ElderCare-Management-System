<?php

namespace Classes;

use PDO;

class HealthReport
{
    private $reportId;
    private $patientId;
    private $doctorId;
    private $nurseId;
    private $reportDate;
    private $reportContent;
    private $reportFile;

    public function __construct(
        $reportId,
        $patientId,
        $doctorId,
        $nurseId,
        $reportDate,
        $reportContent,
        $reportFile
    ) {
        $this->reportId = $reportId;
        $this->patientId = $patientId;
        $this->doctorId = $doctorId;
        $this->nurseId = $nurseId;
        $this->reportDate = $reportDate;
        $this->reportContent = $reportContent;
        $this->reportFile = $reportFile;
    }

    // === GETTERS ===
    public function getReportId()
    {
        return $this->reportId;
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
    public function getReportDate()
    {
        return $this->reportDate;
    }
    public function getReportContent()
    {
        return $this->reportContent;
    }
    public function getReportFile()
    {
        return $this->reportFile;
    }

    // === SETTERS ===
    public function setReportId($val)
    {
        $this->reportId = $val;
    }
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
    public function setReportDate($val)
    {
        $this->reportDate = $val;
    }
    public function setReportContent($val)
    {
        $this->reportContent = $val;
    }
    public function setReportFile($val)
    {
        $this->reportFile = $val;
    }

    // === DB ACTIONS ===

    // Add new health report
    public function addReport(PDO $con): bool
    {
        $stmt = $con->prepare("INSERT INTO health_reports 
            (patient_id, doctor_id, nurse_id, report_date, report_content, report_file)
            VALUES (?, ?, ?, ?, ?, ?)");
        return $stmt->execute([
            $this->patientId,
            $this->doctorId,
            $this->nurseId,
            $this->reportDate,
            $this->reportContent,
            $this->reportFile
        ]);
    }


    //add my report
    public static function addMyReport(PDO $con, $patientId, $hostId, $filename): bool
    {
        $sql = "INSERT INTO my_reports (patient_id, host_id, report_file, uploaded_at)
            VALUES (:patient_id, :host_id, :report_file, NOW())";
        $stmt = $con->prepare($sql);
        return $stmt->execute([
            ':patient_id' => $patientId,
            ':host_id' => $hostId,
            ':report_file' => $filename
        ]);
    }

    //delete my report
    public static function deleteMyReport(PDO $con, int $reportId): bool
    {
        // Get filename first to delete the file physically
        $sql = "SELECT report_file FROM my_reports WHERE id = :id";
        $stmt = $con->prepare($sql);
        $stmt->execute([':id' => $reportId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$result) {
            return false;
        }

        $filePath = __DIR__ . '/../uploads/my_reports/' . $result['report_file'];
        if (file_exists($filePath)) {
            unlink($filePath); // Delete file
        }

        // Now delete DB record
        $sql = "DELETE FROM my_reports WHERE id = :id";
        $stmt = $con->prepare($sql);
        return $stmt->execute([':id' => $reportId]);
    }


    // Update health report
    public function editReport(PDO $con): bool
    {
        $stmt = $con->prepare("UPDATE health_reports SET 
            patient_id = ?, doctor_id = ?, nurse_id = ?, 
            report_date = ?, report_content = ?, report_file = ?
            WHERE report_id = ?");
        return $stmt->execute([
            $this->patientId,
            $this->doctorId,
            $this->nurseId,
            $this->reportDate,
            $this->reportContent,
            $this->reportFile,
            $this->reportId
        ]);
    }

    // Delete health report
    public function deleteReport(PDO $con): bool
    {
        $stmt = $con->prepare("DELETE FROM health_reports WHERE report_id = ?");
        return $stmt->execute([$this->reportId]);
    }

    // Get report by ID
    public static function getReportById(PDO $con, int $id): ?HealthReport
    {
        $stmt = $con->prepare("SELECT * FROM health_reports WHERE report_id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return null;

        return new HealthReport(
            $row['report_id'],
            $row['patient_id'],
            $row['doctor_id'],
            $row['nurse_id'],
            $row['report_date'],
            $row['report_content'],
            $row['report_file']
        );
    }

    // Get all reports
    public static function getAllReports(PDO $con): array
    {
        $stmt = $con->query("SELECT * FROM health_reports ORDER BY report_date DESC");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new HealthReport(
            $row['report_id'],
            $row['patient_id'],
            $row['doctor_id'],
            $row['nurse_id'],
            $row['report_date'],
            $row['report_content'],
            $row['report_file']
        ), $rows);
    }

    // Get reports for a host’s patients
    public static function getReportsByHostId(PDO $con, int $hostId): array
    {
        $stmt = $con->prepare("
            SELECT hr.* FROM health_reports hr
            JOIN patients p ON hr.patient_id = p.patient_id
            WHERE p.host_id = ?
            ORDER BY hr.report_date DESC
        ");
        $stmt->execute([$hostId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new HealthReport(
            $row['report_id'],
            $row['patient_id'],
            $row['doctor_id'],
            $row['nurse_id'],
            $row['report_date'],
            $row['report_content'],
            $row['report_file']
        ), $rows);
    }


    public static function getReportsByPatientId(PDO $con, int $patientId): array
    {
        $stmt = $con->prepare("SELECT * FROM health_reports WHERE patient_id = ? ORDER BY report_date DESC");
        $stmt->execute([$patientId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return array_map(fn($row) => new HealthReport(
            $row['report_id'],
            $row['patient_id'],
            $row['doctor_id'],
            $row['nurse_id'],
            $row['report_date'],
            $row['report_content'],
            $row['report_file']
        ), $rows);
    }
}

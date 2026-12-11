<?php

namespace Classes;

use PDO;
use PDOException;

class MyReport
{
    private $reportId;
    private $patientId;
    private $hostId;
    private $reportFile;

    public function __construct($reportId, $patientId, $hostId, $reportFile)
    {
        $this->reportId = $reportId;
        $this->patientId = $patientId;
        $this->hostId = $hostId;
        $this->reportFile = $reportFile;
    }

    public function getReportId()
    {
        return $this->reportId;
    }

    public function getPatientId()
    {
        return $this->patientId;
    }

    public function getHostId()
    {
        return $this->hostId;
    }

    public function getReportFile()
    {
        return $this->reportFile;
    }

    // Add new report
    public function addReport(PDO $con): bool
    {
        $sql = "INSERT INTO my_reports (patient_id, host_id, report_file) VALUES (:patient_id, :host_id, :report_file)";
        $stmt = $con->prepare($sql);
        return $stmt->execute([
            ':patient_id' => $this->patientId,
            ':host_id' => $this->hostId,
            ':report_file' => $this->reportFile
        ]);
    }

    // Delete report
    public static function deleteReport(PDO $con, int $reportId): bool
    {
        // Fetch file name first
        $stmt = $con->prepare("SELECT report_file FROM my_reports WHERE id = :report_id");
        $stmt->execute([':report_id' => $reportId]);
        $file = $stmt->fetchColumn();

        if ($file) {
            $filePath = "../../uploads/my_reports/" . $file;
            if (file_exists($filePath)) {
                unlink($filePath); // Delete file from server
            }
        }

        $stmt = $con->prepare("DELETE FROM my_reports WHERE id = :report_id");
        return $stmt->execute([':report_id' => $reportId]);
    }

    // Get single report
    public static function getReportById(PDO $con, int $reportId): ?MyReport
    {
        $stmt = $con->prepare("SELECT * FROM my_reports WHERE id = :report_id");
        $stmt->execute([':report_id' => $reportId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return new MyReport(
                $row['id'],
                $row['patient_id'],
                $row['host_id'],
                $row['report_file']
            );
        }

        return null;
    }

    // Get all reports for a host
    public static function getAllReportsByHostId(PDO $con, int $hostId): array
    {
        $stmt = $con->prepare("SELECT * FROM my_reports WHERE host_id = :host_id ORDER BY id DESC");
        $stmt->execute([':host_id' => $hostId]);
        $reports = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $reports[] = new MyReport(
                $row['id'],
                $row['patient_id'],
                $row['host_id'],
                $row['report_file']
            );
        }

        return $reports;
    }
}

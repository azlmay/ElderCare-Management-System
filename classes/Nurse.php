<?php

namespace Classes;

use PDO;
use PDOException;

class Nurse extends User
{
    private $licenseNumber;
    private $experienceYears;

    public function __construct(
        $userId,
        $firstName,
        $lastName,
        $email,
        $password,
        $contactNumber,
        $dob,
        $address,
        $userRole,
        $status,
        $registeredDate = null,
        $licenseNumber = null,
        $experienceYears = null
    ) {
        parent::__construct(
            $userId,
            $firstName,
            $lastName,
            $email,
            $password,
            $contactNumber,
            $dob,
            $address,
            $userRole,
            $status,
            $registeredDate
        );

        $this->licenseNumber = $licenseNumber;
        $this->experienceYears = $experienceYears;
    }

    // Getters
    public function getLicenseNumber()
    {
        return $this->licenseNumber;
    }

    public function getExperienceYears()
    {
        return $this->experienceYears;
    }

    // Setters
    public function setLicenseNumber($licenseNumber): void
    {
        $this->licenseNumber = $licenseNumber;
    }

    public function setExperienceYears($experienceYears): void
    {
        $this->experienceYears = $experienceYears;
    }

    // Override register method to insert into nurse_profiles after users table
    public function register(PDO $con): bool
    {
        if (!parent::register($con)) {
            return false;
        }

        try {
            $query = "INSERT INTO nurse_profiles (user_id, license_number, experience_years) VALUES (?, ?, ?)";
            $stmt = $con->prepare($query);
            return $stmt->execute([
                $this->getUserId(),
                $this->licenseNumber ?? '',
                $this->experienceYears ?? 0
            ]);
        } catch (PDOException $e) {
            // Handle error (rollback, logging, etc.)
            return false;
        }
    }


    // Get all nurses
    public static function getAllNurses(PDO $con): array
    {
        $query = "
        SELECT u.*, n.license_number, n.experience_years
        FROM users u
        JOIN nurse_profiles n ON u.user_id = n.user_id
        WHERE u.user_role = 'nurse'
    ";
        $stmt = $con->query($query);

        $nurses = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $nurses[] = new Nurse(
                $row['user_id'],
                $row['first_name'],
                $row['last_name'],
                $row['email'],
                $row['password'],
                $row['contact_number'],
                $row['dob'],
                $row['address'],
                $row['status'],
                $row['user_role'],
                $row['registered_date'],
                $row['license_number'],
                $row['experience_years']
            );
        }
        return $nurses;
    }

    // Get nurse by ID
    public static function getNurseById(PDO $con, int $nurseId): ?Nurse
    {
        $query = "
        SELECT u.*, n.license_number, n.experience_years
        FROM users u
        JOIN nurse_profiles n ON u.user_id = n.user_id
        WHERE u.user_id = ? AND u.user_role = 'nurse'
    ";
        $stmt = $con->prepare($query);
        $stmt->execute([$nurseId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return new Nurse(
                $row['user_id'],
                $row['first_name'],
                $row['last_name'],
                $row['email'],
                $row['password'],
                $row['contact_number'],
                $row['dob'],
                $row['address'],
                $row['status'],
                $row['user_role'],
                $row['registered_date'],
                $row['license_number'],
                $row['experience_years']
            );
        }
        return null;
    }

    // Delete nurse
    public static function deleteNurse(PDO $con, int $nurseId): bool
    {
        try {
            $con->beginTransaction();

            // Delete from nurse_profiles
            $stmt1 = $con->prepare("DELETE FROM nurse_profiles WHERE user_id = ?");
            $stmt1->execute([$nurseId]);

            // Delete from users
            $stmt2 = $con->prepare("DELETE FROM users WHERE user_id = ?");
            $stmt2->execute([$nurseId]);

            $con->commit();
            return true;
        } catch (PDOException $e) {
            $con->rollBack();
            return false;
        }
    }

    // Update nurse
    public static function updateNurse(PDO $con, Nurse $nurse): bool
    {
        try {
            $con->beginTransaction();

            // Update users table
            $stmt1 = $con->prepare("
            UPDATE users 
            SET first_name = ?, last_name = ?, email = ?, contact_number = ?, dob = ?, address = ?, status = ?, user_role = ?
            WHERE user_id = ?
        ");
            $stmt1->execute([
                $nurse->getFirstName(),
                $nurse->getLastName(),
                $nurse->getEmail(),
                $nurse->getContactNumber(),
                $nurse->getDob(),
                $nurse->getAddress(),
                $nurse->getStatus(),
                $nurse->getUserRole(),
                $nurse->getUserId()
            ]);

            // Update nurse_profiles table
            $stmt2 = $con->prepare("
            UPDATE nurse_profiles 
            SET license_number = ?, experience_years = ?
            WHERE user_id = ?
        ");
            $stmt2->execute([
                $nurse->getLicenseNumber(),
                $nurse->getExperienceYears(),
                $nurse->getUserId()
            ]);

            $con->commit();
            return true;
        } catch (PDOException $e) {
            $con->rollBack();
            return false;
        }
    }
}

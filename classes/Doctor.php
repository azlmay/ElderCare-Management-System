<?php

namespace Classes;

use Classes\User;
use PDO;
use PDOException;

class Doctor extends User
{
    private $specialization;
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
        $status,
        $userRole,
        $registeredDate = null,
        $specialization = null,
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
            $status,
            $userRole,
            $registeredDate
        );

        $this->specialization = $specialization;
        $this->licenseNumber = $licenseNumber;
        $this->experienceYears = $experienceYears;
    }

    public function register(PDO $con): bool
    {
        if (!parent::register($con)) {
            return false;
        }

        try {
            $query = "INSERT INTO doctor_profiles (user_id, specialization, license_number, experience_years)
                      VALUES (?, ?, ?, ?)";
            $stmt = $con->prepare($query);
            return $stmt->execute([
                $this->userId,
                $this->specialization ?? '',
                $this->licenseNumber ?? '',
                $this->experienceYears ?? 0
            ]);
        } catch (\PDOException $e) {
            return false;
        }
    }

    public static function getAllDoctors(PDO $con)
    {
        try {
            $query = "
                SELECT *
                FROM users
                INNER JOIN doctor_profiles ON users.user_id = doctor_profiles.user_id
                WHERE users.user_role = 'doctor'
                ORDER BY users.first_name, users.last_name
            ";

            $stmt = $con->prepare($query);
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $doctors = [];
            foreach ($rows as $row) {
                $doctors[] = new Doctor(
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
                    $row['specialization'],
                    $row['license_number'],
                    (int)$row['experience_years']
                );
            }

            return $doctors;
        } catch (\PDOException $e) {
            return [];
        }
    }

    public static function getDoctorById(PDO $con, int $id): ?Doctor
    {
        try {
            $query = "
                SELECT *
                FROM users
                INNER JOIN doctor_profiles ON users.user_id = doctor_profiles.user_id
                WHERE users.user_role = 'doctor' AND users.user_id = :id
            ";

            $stmt = $con->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                return new Doctor(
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
                    $row['specialization'],
                    $row['license_number'],
                    (int)$row['experience_years']
                );
            }

            return null;
        } catch (\PDOException $e) {
            return null;
        }
    }


    // Update doctor info (both users and doctor_profiles tables)
    public function updateDoctor(PDO $con): bool
    {
        try {
            // Begin transaction to keep data consistent
            $con->beginTransaction();

            // Update users table fields
            $queryUser = "UPDATE users SET 
            first_name = ?, 
            last_name = ?, 
            email = ?, 
            password = ?, 
            contact_number = ?, 
            dob = ?, 
            address = ?, 
            status = ?, 
            user_role = ? 
            WHERE user_id = ?";

            $stmtUser = $con->prepare($queryUser);

            // If password changed, hash it, else keep current hash
            $passwordToUpdate = $this->password;
            if (password_get_info($this->password)['algo'] === 0) {
                // Not hashed yet, so hash
                $passwordToUpdate = password_hash($this->password, PASSWORD_DEFAULT);
            }

            $stmtUser->execute([
                $this->firstName,
                $this->lastName,
                $this->email,
                $passwordToUpdate,
                $this->contactNumber,
                $this->dob,
                $this->address,
                $this->status,
                $this->userRole,
                $this->userId
            ]);

            // Update doctor_profiles table fields
            $queryDoctor = "UPDATE doctor_profiles SET 
            specialization = ?, 
            license_number = ?, 
            experience_years = ? 
            WHERE user_id = ?";

            $stmtDoctor = $con->prepare($queryDoctor);
            $stmtDoctor->execute([
                $this->specialization ?? '',
                $this->licenseNumber ?? '',
                $this->experienceYears ?? 0,
                $this->userId
            ]);

            $con->commit();
            return true;
        } catch (\PDOException $e) {
            $con->rollBack();
            return false;
        }
    }

    // Delete doctor (both users and doctor_profiles)
    public static function deleteDoctor(PDO $con, int $userId): bool
    {
        try {
            $con->beginTransaction();

            // Delete from doctor_profiles first due to foreign key constraints
            $queryDoctor = "DELETE FROM doctor_profiles WHERE user_id = ?";
            $stmtDoctor = $con->prepare($queryDoctor);
            $stmtDoctor->execute([$userId]);

            // Delete from users
            $queryUser = "DELETE FROM users WHERE user_id = ?";
            $stmtUser = $con->prepare($queryUser);
            $stmtUser->execute([$userId]);

            $con->commit();
            return true;
        } catch (\PDOException $e) {
            $con->rollBack();
            return false;
        }
    }


    // Getters
    public function getUserId()
    {
        return $this->userId;
    }
    public function getSpecialization()
    {
        return $this->specialization;
    }
    public function getLicenseNumber()
    {
        return $this->licenseNumber;
    }
    public function getExperienceYears()
    {
        return $this->experienceYears;
    }

    // Setters
    public function setSpecialization($specialization): void
    {
        $this->specialization = $specialization;
    }
    public function setLicenseNumber($licenseNumber): void
    {
        $this->licenseNumber = $licenseNumber;
    }
    public function setExperienceYears($experienceYears): void
    {
        $this->experienceYears = $experienceYears;
    }
}

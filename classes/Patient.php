<?php

namespace Classes;

use PDO;

class Patient
{
    private $patientId;
    private $firstName;
    private $lastName;
    private $age;
    private $gender;
    private $contactNumber;
    private $dob;
    private $address;
    private $medicalNotes;
    private $medicalConditions;
    private $allergies;
    private $bloodGroup;
    private $emergencyContactName;
    private $emergencyContactNumber;
    private $insuranceProvider;
    private $insuranceNumber;
    private $nationalId;
    private $photo;
    private $hostId;

    public function __construct(
        $patientId,
        $firstName,
        $lastName,
        $age,
        $gender,
        $contactNumber,
        $dob,
        $address,
        $medicalNotes = null,
        $medicalConditions = null,
        $allergies = null,
        $bloodGroup = null,
        $emergencyContactName = null,
        $emergencyContactNumber = null,
        $insuranceProvider = null,
        $insuranceNumber = null,
        $nationalId = null,
        $photo = null,
        $hostId = null
    ) {
        $this->patientId = $patientId;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->age = $age;
        $this->gender = $gender;
        $this->contactNumber = $contactNumber;
        $this->dob = $dob;
        $this->address = $address;
        $this->medicalNotes = $medicalNotes;
        $this->medicalConditions = $medicalConditions;
        $this->allergies = $allergies;
        $this->bloodGroup = $bloodGroup;
        $this->emergencyContactName = $emergencyContactName;
        $this->emergencyContactNumber = $emergencyContactNumber;
        $this->insuranceProvider = $insuranceProvider;
        $this->insuranceNumber = $insuranceNumber;
        $this->nationalId = $nationalId;
        $this->photo = $photo;
        $this->hostId = $hostId;
    }

    // Getters and setters — omitted here for brevity, already in your code

    public function addPatient(PDO $con): bool
    {
        $stmt = $con->prepare("INSERT INTO patients (
            first_name, last_name, age, gender, contact_number, dob, address,
            medical_notes, medical_conditions, allergies, blood_group,
            emergency_contact_name, emergency_contact_number,
            insurance_provider, insurance_number, national_id, photo, host_id
        ) VALUES (
            :first_name, :last_name, :age, :gender, :contact_number, :dob, :address,
            :medical_notes, :medical_conditions, :allergies, :blood_group,
            :emergency_contact_name, :emergency_contact_number,
            :insurance_provider, :insurance_number, :national_id, :photo, :host_id
        )");

        return $stmt->execute([
            ':first_name' => $this->firstName,
            ':last_name' => $this->lastName,
            ':age' => $this->age,
            ':gender' => $this->gender,
            ':contact_number' => $this->contactNumber,
            ':dob' => $this->dob,
            ':address' => $this->address,
            ':medical_notes' => $this->medicalNotes,
            ':medical_conditions' => $this->medicalConditions,
            ':allergies' => $this->allergies,
            ':blood_group' => $this->bloodGroup,
            ':emergency_contact_name' => $this->emergencyContactName,
            ':emergency_contact_number' => $this->emergencyContactNumber,
            ':insurance_provider' => $this->insuranceProvider,
            ':insurance_number' => $this->insuranceNumber,
            ':national_id' => $this->nationalId,
            ':photo' => $this->photo,
            ':host_id' => $this->hostId
        ]);
    }

    public function updatePatient(PDO $con): bool
    {
        $stmt = $con->prepare("UPDATE patients SET
            first_name = :first_name,
            last_name = :last_name,
            age = :age,
            gender = :gender,
            contact_number = :contact_number,
            dob = :dob,
            address = :address,
            medical_notes = :medical_notes,
            medical_conditions = :medical_conditions,
            allergies = :allergies,
            blood_group = :blood_group,
            emergency_contact_name = :emergency_contact_name,
            emergency_contact_number = :emergency_contact_number,
            insurance_provider = :insurance_provider,
            insurance_number = :insurance_number,
            national_id = :national_id,
            photo = :photo,
            host_id = :host_id
        WHERE patient_id = :id");

        return $stmt->execute([
            ':first_name' => $this->firstName,
            ':last_name' => $this->lastName,
            ':age' => $this->age,
            ':gender' => $this->gender,
            ':contact_number' => $this->contactNumber,
            ':dob' => $this->dob,
            ':address' => $this->address,
            ':medical_notes' => $this->medicalNotes,
            ':medical_conditions' => $this->medicalConditions,
            ':allergies' => $this->allergies,
            ':blood_group' => $this->bloodGroup,
            ':emergency_contact_name' => $this->emergencyContactName,
            ':emergency_contact_number' => $this->emergencyContactNumber,
            ':insurance_provider' => $this->insuranceProvider,
            ':insurance_number' => $this->insuranceNumber,
            ':national_id' => $this->nationalId,
            ':photo' => $this->photo,
            ':host_id' => $this->hostId,
            ':id' => $this->patientId
        ]);
    }

    public static function removePatient(PDO $con, int $patientId): bool
    {
        $stmt = $con->prepare("DELETE FROM patients WHERE patient_id = :id");
        return $stmt->execute([':id' => $patientId]);
    }

    public static function getPatientById(PDO $con, $id): ?Patient
    {
        $stmt = $con->prepare("SELECT * FROM patients WHERE patient_id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return new Patient(
                $row['patient_id'],
                $row['first_name'],
                $row['last_name'],
                $row['age'],
                $row['gender'],
                $row['contact_number'],
                $row['dob'],
                $row['address'],
                $row['medical_notes'],
                $row['medical_conditions'],
                $row['allergies'],
                $row['blood_group'],
                $row['emergency_contact_name'],
                $row['emergency_contact_number'],
                $row['insurance_provider'],
                $row['insurance_number'],
                $row['national_id'],
                $row['photo'],
                $row['host_id']
            );
        }
        return null;
    }
    public static function getPatientByHostId(PDO $con, $hostId): array
    {
        $stmt = $con->prepare("SELECT * FROM patients WHERE host_id = :id");
        $stmt->execute([':id' => $hostId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $patients = [];
        foreach ($rows as $row) {
            $patients[] = new Patient(
                $row['patient_id'],
                $row['first_name'],
                $row['last_name'],
                $row['age'],
                $row['gender'],
                $row['contact_number'],
                $row['dob'],
                $row['address'],
                $row['medical_notes'],
                $row['medical_conditions'],
                $row['allergies'],
                $row['blood_group'],
                $row['emergency_contact_name'],
                $row['emergency_contact_number'],
                $row['insurance_provider'],
                $row['insurance_number'],
                $row['national_id'],
                $row['photo'],
                $row['host_id']
            );
        }

        return $patients; // always return an array
    }



    public static function getAppointedPatientsByDoctorId(PDO $con, int $doctorId): array
    {
        $stmt = $con->prepare("
        SELECT DISTINCT p.* 
        FROM appointments a
        JOIN patients p ON a.patient_id = p.patient_id
        WHERE a.doctor_id = :doctorId
    ");
        $stmt->execute([':doctorId' => $doctorId]);

        $patients = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $patients[] = new Patient(
                $row['patient_id'],
                $row['first_name'],
                $row['last_name'],
                $row['age'],
                $row['gender'],
                $row['contact_number'],
                $row['dob'],
                $row['address'],
                $row['medical_notes'],
                $row['medical_conditions'],
                $row['allergies'],
                $row['blood_group'],
                $row['emergency_contact_name'],
                $row['emergency_contact_number'],
                $row['insurance_provider'],
                $row['insurance_number'],
                $row['national_id'],
                $row['photo'],
                $row['host_id']
            );
        }

        return $patients;
    }
    public static function getAppointedPatientsByNurseId(PDO $con, int $nurseId): array
    {
        $stmt = $con->prepare("
    SELECT DISTINCT p.* 
    FROM appointments a
    JOIN patients p ON a.patient_id = p.patient_id
    WHERE a.nurse_id = :nurseId AND a.doctor_id IS NULL
");

        $stmt->execute([':nurseId' => $nurseId]);


        $patients = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $patients[] = new Patient(
                $row['patient_id'],
                $row['first_name'],
                $row['last_name'],
                $row['age'],
                $row['gender'],
                $row['contact_number'],
                $row['dob'],
                $row['address'],
                $row['medical_notes'],
                $row['medical_conditions'],
                $row['allergies'],
                $row['blood_group'],
                $row['emergency_contact_name'],
                $row['emergency_contact_number'],
                $row['insurance_provider'],
                $row['insurance_number'],
                $row['national_id'],
                $row['photo'],
                $row['host_id']
            );
        }

        return $patients;
    }


    public static function getAllPatients(PDO $con): array
    {
        $stmt = $con->query("SELECT * FROM patients ORDER BY patient_id DESC");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $patients = [];
        foreach ($rows as $row) {
            $patients[] = new Patient(
                $row['patient_id'],
                $row['first_name'],
                $row['last_name'],
                $row['age'],
                $row['gender'],
                $row['contact_number'],
                $row['dob'],
                $row['address'],
                $row['medical_notes'],
                $row['medical_conditions'],
                $row['allergies'],
                $row['blood_group'],
                $row['emergency_contact_name'],
                $row['emergency_contact_number'],
                $row['insurance_provider'],
                $row['insurance_number'],
                $row['national_id'],
                $row['photo'],
                $row['host_id']
            );
        }
        return $patients;
    }

    // Getters
    public function getPatientId()
    {
        return $this->patientId;
    }
    public function getFirstName()
    {
        return $this->firstName;
    }
    public function getLastName()
    {
        return $this->lastName;
    }
    public function getAge()
    {
        return $this->age;
    }
    public function getGender()
    {
        return $this->gender;
    }
    public function getContactNumber()
    {
        return $this->contactNumber;
    }
    public function getDob()
    {
        return $this->dob;
    }
    public function getAddress()
    {
        return $this->address;
    }
    public function getMedicalNotes()
    {
        return $this->medicalNotes;
    }
    public function getMedicalConditions()
    {
        return $this->medicalConditions;
    }
    public function getAllergies()
    {
        return $this->allergies;
    }
    public function getBloodGroup()
    {
        return $this->bloodGroup;
    }
    public function getEmergencyContactName()
    {
        return $this->emergencyContactName;
    }
    public function getEmergencyContactNumber()
    {
        return $this->emergencyContactNumber;
    }
    public function getInsuranceProvider()
    {
        return $this->insuranceProvider;
    }
    public function getInsuranceNumber()
    {
        return $this->insuranceNumber;
    }
    public function getNationalId()
    {
        return $this->nationalId;
    }
    public function getPhoto()
    {
        return $this->photo;
    }
    public function getHostId()
    {
        return $this->hostId;
    }

    // Setters
    public function setFirstName($firstName): void
    {
        $this->firstName = $firstName;
    }
    public function setLastName($lastName): void
    {
        $this->lastName = $lastName;
    }
    public function setAge($age): void
    {
        $this->age = $age;
    }
    public function setGender($gender): void
    {
        $this->gender = $gender;
    }
    public function setContactNumber($contactNumber): void
    {
        $this->contactNumber = $contactNumber;
    }
    public function setDob($dob): void
    {
        $this->dob = $dob;
    }
    public function setAddress($address): void
    {
        $this->address = $address;
    }
    public function setMedicalNotes($medicalNotes): void
    {
        $this->medicalNotes = $medicalNotes;
    }
    public function setMedicalConditions($medicalConditions): void
    {
        $this->medicalConditions = $medicalConditions;
    }
    public function setAllergies($allergies): void
    {
        $this->allergies = $allergies;
    }
    public function setBloodGroup($bloodGroup): void
    {
        $this->bloodGroup = $bloodGroup;
    }
    public function setEmergencyContactName($emergencyContactName): void
    {
        $this->emergencyContactName = $emergencyContactName;
    }
    public function setEmergencyContactNumber($emergencyContactNumber): void
    {
        $this->emergencyContactNumber = $emergencyContactNumber;
    }
    public function setInsuranceProvider($insuranceProvider): void
    {
        $this->insuranceProvider = $insuranceProvider;
    }
    public function setInsuranceNumber($insuranceNumber): void
    {
        $this->insuranceNumber = $insuranceNumber;
    }
    public function setNationalId($nationalId): void
    {
        $this->nationalId = $nationalId;
    }
    public function setPhoto($photo): void
    {
        $this->photo = $photo;
    }
    public function setHostId($hostId): void
    {
        $this->hostId = $hostId;
    }
}

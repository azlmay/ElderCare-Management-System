<?php

namespace Classes;

use PDO;
use PDOException;

class User
{
    protected $userId;
    protected $firstName;
    protected $lastName;
    protected $email;
    protected $password;
    protected $contactNumber;
    protected $dob;
    protected $address;
    protected $status;
    protected $userRole;
    protected $registeredDate;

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
        $registeredDate = null
    ) {
        $this->userId = $userId;
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->email = $email;
        $this->password = $password;
        $this->contactNumber = $contactNumber;
        $this->dob = $dob;
        $this->address = $address;
        $this->status = $status;
        $this->userRole = $userRole;
        $this->registeredDate = $registeredDate ?? date('Y-m-d H:i:s');
    }

    public function register(PDO $con): bool
    {
        try {
            $query = "INSERT INTO users 
                (first_name, last_name, email, password, contact_number, dob, address, status, user_role, registered_date)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

            $stmt = $con->prepare($query);
            $stmt->execute([
                $this->firstName,
                $this->lastName,
                $this->email,
                password_hash($this->password, PASSWORD_DEFAULT),
                $this->contactNumber,
                $this->dob,
                $this->address,
                $this->status,
                $this->userRole,
                $this->registeredDate
            ]);

            $this->userId = $con->lastInsertId();
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    public function authenticate(PDO $con): bool
    {
        try {
            $query = "SELECT * FROM users WHERE email = ?";
            $stmt = $con->prepare($query);
            $stmt->execute([$this->email]);

            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($this->password, $user['password'])) {
                $this->userId = $user['user_id'];
                $this->firstName = $user['first_name'];
                $this->lastName = $user['last_name'];
                $this->contactNumber = $user['contact_number'];
                $this->dob = $user['dob'];
                $this->address = $user['address'];
                $this->status = $user['status'];
                $this->userRole = $user['user_role'];
                $this->registeredDate = $user['registered_date'];

                return true;
            }

            return false;
        } catch (PDOException $e) {
            return false;
        }
    }

    public function updateProfile(PDO $con): bool
    {
        $query = "UPDATE users SET first_name = ?, last_name = ?, contact_number = ?, address = ?, dob = ?, status = ? WHERE user_id = ?";
        $stmt = $con->prepare($query);
        $stmt->execute([
            $this->firstName,
            $this->lastName,
            $this->contactNumber,
            $this->address,
            $this->dob,
            $this->status,
            $this->userId
        ]);

        return $stmt->rowCount() > 0;
    }

    public function changePassword(PDO $con, $newPassword): bool
    {
        $query = "UPDATE users SET password = ? WHERE user_id = ?";
        $stmt = $con->prepare($query);
        $stmt->execute([
            password_hash($newPassword, PASSWORD_DEFAULT),
            $this->userId
        ]);

        return $stmt->rowCount() > 0;
    }

    public static function getUserById(PDO $con, $userId): ?User
    {
        $query = "SELECT * FROM users WHERE user_id = ?";
        $stmt = $con->prepare($query);
        $stmt->execute([$userId]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            return new User(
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
                $row['registered_date']
            );
        }
        return null;
    }

    // Update all user fields including status and role
    public function updateUser(PDO $con): bool
    {
        $query = "UPDATE users SET 
                first_name = ?, 
                last_name = ?, 
                email = ?, 
                contact_number = ?, 
                dob = ?, 
                address = ?, 
                status = ?, 
                user_role = ? 
              WHERE user_id = ?";

        $stmt = $con->prepare($query);
        $stmt->execute([
            $this->firstName,
            $this->lastName,
            $this->email,
            $this->contactNumber,
            $this->dob,
            $this->address,
            $this->status,
            $this->userRole,
            $this->userId
        ]);

        return $stmt->rowCount() > 0;
    }

    // Delete user by ID
    public static function deleteUser(PDO $con, int $userId): bool
    {
        $query = "DELETE FROM users WHERE user_id = ?";
        $stmt = $con->prepare($query);
        $stmt->execute([$userId]);

        return $stmt->rowCount() > 0;
    }


    // Getters
    public function getUserId()
    {
        return $this->userId;
    }
    public function getFirstName()
    {
        return $this->firstName;
    }
    public function getLastName()
    {
        return $this->lastName;
    }
    public function getEmail()
    {
        return $this->email;
    }
    public function getPassword()
    {
        return $this->password;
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
    public function getStatus()
    {
        return $this->status;
    }
    public function getUserRole()
    {
        return $this->userRole;
    }
    public function getRegisteredDate()
    {
        return $this->registeredDate;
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
    public function setEmail($email): void
    {
        $this->email = $email;
    }
    public function setPassword($password): void
    {
        $this->password = $password;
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
    public function setStatus($status): void
    {
        $this->status = $status;
    }
    public function setUserRole($userRole): void
    {
        $this->userRole = $userRole;
    }
    public function setRegisteredDate($registeredDate): void
    {
        $this->registeredDate = $registeredDate;
    }
}

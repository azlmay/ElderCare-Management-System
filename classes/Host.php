<?php

namespace Classes;

use PDO;
use PDOException;

class Host extends User
{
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
        $registeredDate = null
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
    }

    // Register the host: insert into users only
    public function register(PDO $con): bool
    {
        return parent::register($con);
    }

    // Get all hosts
    public static function getAllHosts(PDO $con): array
    {
        $query = "SELECT * FROM users WHERE user_role = 'host'";
        $stmt = $con->query($query);
        $hosts = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $hosts[] = new Host(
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
        return $hosts;
    }

    // Get host by ID
    public static function getHostById(PDO $con, int $hostId): ?Host
    {
        $query = "SELECT * FROM users WHERE user_id = ? AND user_role = 'host'";
        $stmt = $con->prepare($query);
        $stmt->execute([$hostId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            return new Host(
                $row['user_id'],
                $row['first_name'],
                $row['last_name'],
                $row['email'],
                $row['password'],
                $row['contact_number'],
                $row['dob'],
                $row['address'],
                $row['user_role'],
                $row['status'],
                $row['registered_date']
            );
        }
        return null;
    }

    // Update host
    public static function updateHost(PDO $con, Host $host): bool
    {
        try {
            $stmt = $con->prepare("UPDATE users SET first_name = ?, last_name = ?, email = ?, contact_number = ?, dob = ?, address = ?, status = ?, user_role = ? WHERE user_id = ?");
            $stmt->execute([
                $host->getFirstName(),
                $host->getLastName(),
                $host->getEmail(),
                $host->getContactNumber(),
                $host->getDob(),
                $host->getAddress(),
                $host->getStatus(),
                $host->getUserRole(),
                $host->getUserId()
            ]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }

    // Delete host
    public static function deleteHost(PDO $con, int $hostId): bool
    {
        try {
            $stmt = $con->prepare("DELETE FROM users WHERE user_id = ? AND user_role = 'host'");
            $stmt->execute([$hostId]);
            return true;
        } catch (PDOException $e) {
            return false;
        }
    }
}

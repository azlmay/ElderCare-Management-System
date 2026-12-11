<?php

namespace Classes;

class Admin extends User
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
            $registeredDate
        );
    }
}

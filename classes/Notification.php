<?php

namespace Classes;

class Notification
{
    private $notificationId;
    private $senderId;
    private $receiverId;
    private $appointmentId;   // NEW
    private $message;
    private $isRead;
    private $dateSent;
    private $isChecked;
    private $isCheckout;

    public function __construct(
        ?int $notificationId,
        int $senderId,
        int $receiverId,
        ?int $appointmentId,   // NEW
        string $message,
        bool $isRead = false,
        ?string $dateSent = null,
        bool $isChecked = false,
        bool $isCheckout = false
    ) {
        $this->notificationId = $notificationId;
        $this->senderId = $senderId;
        $this->receiverId = $receiverId;
        $this->appointmentId = $appointmentId;    // NEW
        $this->message = $message;
        $this->isRead = $isRead;
        $this->dateSent = $dateSent ?? date('Y-m-d H:i:s');
        $this->isChecked = $isChecked;
        $this->isCheckout = $isCheckout;
    }

    public static function sendNotification(\PDO $con, int $senderId, int $receiverId, ?int $appointmentId, string $message, bool $isChecked = true, bool $isCheckout = false): bool
    {
        $stmt = $con->prepare("
            INSERT INTO notifications (sender_id, receiver_id, appointment_id, message, is_read, date_sent, isChecked, isCheckout)
            VALUES (?, ?, ?, ?, 0, NOW(), ?, ?)
        ");
        return $stmt->execute([
            $senderId,
            $receiverId,
            $appointmentId,
            $message,
            (int)$isChecked,
            (int)$isCheckout
        ]);
    }

    public static function getNotificationById(\PDO $con, int $id): ?Notification
    {
        $stmt = $con->prepare("SELECT * FROM notifications WHERE notification_id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($row) {
            return new Notification(
                (int)$row['notification_id'],
                (int)$row['sender_id'],
                (int)$row['receiver_id'],
                isset($row['appointment_id']) ? (int)$row['appointment_id'] : null,  // NEW
                $row['message'],
                (bool)$row['is_read'],
                $row['date_sent'],
                (bool)$row['isChecked'],
                (bool)$row['isCheckout']
            );
        }
        return null;
    }

    public static function getNotificationsByReceiverId(\PDO $con, int $receiverId): array
    {
        $stmt = $con->prepare("SELECT * FROM notifications WHERE receiver_id = ? ORDER BY date_sent DESC");
        $stmt->execute([$receiverId]);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $notifications = [];
        foreach ($rows as $row) {
            $notifications[] = new Notification(
                (int)$row['notification_id'],
                (int)$row['sender_id'],
                (int)$row['receiver_id'],
                isset($row['appointment_id']) ? (int)$row['appointment_id'] : null,
                $row['message'],
                (bool)$row['is_read'],
                $row['date_sent'],
                (bool)$row['isChecked'],
                (bool)$row['isCheckout']
            );
        }
        return $notifications;
    }

    public static function getNotificationsByAppointmentIds(\PDO $con, array $appointmentIds): array
    {
        if (empty($appointmentIds)) return [];

        $placeholders = implode(',', array_fill(0, count($appointmentIds), '?'));
        $stmt = $con->prepare("SELECT * FROM notifications WHERE appointment_id IN ($placeholders)");
        $stmt->execute($appointmentIds);
        $rows = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $notifications = [];
        foreach ($rows as $row) {
            $notifications[(int)$row['appointment_id']] = new Notification(
                (int)$row['notification_id'],
                (int)$row['sender_id'],
                (int)$row['receiver_id'],
                (int)$row['appointment_id'],
                $row['message'],
                (bool)$row['is_read'],
                $row['date_sent'],
                (bool)$row['isChecked'],
                (bool)$row['isCheckout']
            );
        }
        return $notifications;
    }

    // Update method including appointment_id
    public function updateNotification(\PDO $con): bool
    {
        $stmt = $con->prepare("
            UPDATE notifications 
            SET sender_id = ?, receiver_id = ?, appointment_id = ?, message = ?, is_read = ?, date_sent = ?, isChecked = ?, isCheckout = ?
            WHERE notification_id = ?
        ");
        return $stmt->execute([
            $this->senderId,
            $this->receiverId,
            $this->appointmentId,
            $this->message,
            (int)$this->isRead,
            $this->dateSent,
            (int)$this->isChecked,
            (int)$this->isCheckout,
            $this->notificationId
        ]);
    }


    public static function markAsCheckoutByAppointmentId(\PDO $con, int $appointmentId): bool
    {
        $stmt = $con->prepare("UPDATE notifications SET isCheckout = 1 WHERE appointment_id = ?");
        return $stmt->execute([$appointmentId]);
    }


    //get isRead is ==0 rows
    public static function countUnreadByReceiverId(\PDO $con, int $receiverId): int
    {
        $stmt = $con->prepare("SELECT COUNT(*) FROM notifications WHERE receiver_id = ? AND is_read = 0");
        $stmt->execute([$receiverId]);
        return (int)$stmt->fetchColumn();
    }


    // Getters and setters for appointmentId

    public function getAppointmentId(): ?int
    {
        return $this->appointmentId;
    }

    public function setAppointmentId(?int $val): void
    {
        $this->appointmentId = $val;
    }

    // Getters
    public function getNotificationId(): ?int
    {
        return $this->notificationId;
    }
    public function getSenderId(): int
    {
        return $this->senderId;
    }
    public function getReceiverId(): int
    {
        return $this->receiverId;
    }
    public function getMessage(): string
    {
        return $this->message;
    }
    public function getIsRead(): bool
    {
        return $this->isRead;
    }
    public function getDateSent(): string
    {
        return $this->dateSent;
    }
    public function getIsChecked()
    {
        return $this->isChecked;  // boolean or 0/1
    }

    public function getIsCheckout(): bool
    {
        return $this->isCheckout;
    }

    // Setters
    public function setSenderId(int $val): void
    {
        $this->senderId = $val;
    }
    public function setReceiverId(int $val): void
    {
        $this->receiverId = $val;
    }
    public function setMessage(string $val): void
    {
        $this->message = $val;
    }
    public function setIsRead(bool $val): void
    {
        $this->isRead = $val;
    }
    public function setDateSent(string $val): void
    {
        $this->dateSent = $val;
    }
    public function setIsChecked(bool $val): void
    {
        $this->isChecked = $val;
    }
    public function setIsCheckout(bool $val): void
    {
        $this->isCheckout = $val;
    }
}

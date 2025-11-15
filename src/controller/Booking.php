<?php

namespace controller;

use core\DBHandle;

class Booking extends Helper
{

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }
    public function add(): string
    {
        $user_id = $_SESSION['user']['user_id'];
        $service_id = $this->PostInput('service');
        $message = $this->PostInput('message');

        $result = DBHandle::query("INSERT INTO bookings (user_user_id, services_services_id, client_message) VALUES (:user_id, :service_id, :message)", [
            'user_id' => $user_id,
            'service_id' => $service_id,
            'message' => $message
        ]);

        if (!$result) {
            return $this->jsonResponse("error", "Database error!", 500);
        }

        return $this->jsonResponse("success", "Booking added!");
    }
    public function getAllByUser(): array
    {
        $quarry = '
            SELECT *
            FROM bookings b
                INNER JOIN services s ON b.services_services_id = s.services_id
                INNER JOIN user u ON b.user_user_id = u.user_id
            WHERE user_user_id = :userId;
        ';

        $params = [
            'userId' => $_SESSION['user']['user_id']
        ];

        return DBHandle::query($quarry, $params);
    }
    public function getDetails() : string
    {
        $id = $this->PostInput('id');
        $quarry = 'SELECT *
                FROM bookings b
                    INNER JOIN services s ON b.services_services_id = s.services_id
                    INNER JOIN user u ON b.user_user_id = u.user_id
                WHERE booking_id = :id;';
        $data = DBHandle::query($quarry, ['id' => $id]);

        return $this->jsonResponse("success", "Data Loaded!", 200,$data[0]);
    }
    public function getDetailsAdmin():array
    {
        $id = $this->getInput('id');
        $quarry = 'SELECT *
                FROM bookings b
                    INNER JOIN services s ON b.services_services_id = s.services_id
                    INNER JOIN user u ON b.user_user_id = u.user_id
                WHERE booking_id = :id;';
        $data = DBHandle::query($quarry, ['id' => $id]);

        return $data[0];
    }
    public function getCountTotal(): string
    {
        $data = DBHandle::query('SELECT COUNT(*) as total_bookings FROM bookings');
        return (string) $data[0]['total_bookings'];
    }
    public function getCountPending(): string
    {
        $data = DBHandle::query("SELECT COUNT(*) as total_bookings FROM bookings where status = 'pending'");
        return (string) $data[0]['total_bookings'];
    }
    public function getAll(): string
    {
        $offset = $this->PostInput('offset');
        $limit = $this->PostInput('limit');
        $status = $this->PostInput('status');

        $params = [
            'limit' => (int)$limit,
            'offset' => (int)$offset
        ];

        if ($status === 'all') {
            $query = ' SELECT *
                   FROM bookings
                       INNER JOIN services s ON bookings.services_services_id = s.services_id
                       INNER JOIN user u ON bookings.user_user_id = u.user_id
                   LIMIT :limit OFFSET :offset;';
        } else {
            $query = ' SELECT *
                   FROM bookings
                       INNER JOIN services s ON bookings.services_services_id = s.services_id
                       INNER JOIN user u ON bookings.user_user_id = u.user_id
                   WHERE status = :status
                   LIMIT :limit OFFSET :offset;';
            $params['status'] = $status;
        }

        $data = DBHandle::query(
            $query,
            $params
        );

        return $this->jsonResponse( 'success', 'Data Loaded!', 200, $data);
    }
    public function getAllView(): array
    {
        $query = ' SELECT *
                    FROM bookings
                        INNER JOIN services s ON bookings.services_services_id = s.services_id
                        INNER JOIN user u ON bookings.user_user_id = u.user_id
                    LIMIT :limit OFFSET :offset;';

        $data = DBHandle::query(
            $query,
            [
                'limit' => 10,
                'offset' => 0
            ]
        );

        return $data;
    }
    public function getRecent(): array
    {
        $quarry = '
                    SELECT
                        b.user_user_id,
                        b.services_services_id,
                        b.client_message,
                        b.created_at,
                        b.status,
                        s.title service_title,
                        s.price service_price,
                        u.name user_name,
                        u.email user_email,
                        b.booking_id
                    FROM
                        bookings b
                            INNER JOIN
                        services s ON b.services_services_id = s.services_id
                            INNER JOIN
                        user u ON b.user_user_id = u.user_id
                    ORDER BY
                        b.created_at
                    LIMIT 5;
                  ';

        return DBHandle::query($quarry);
    }

    public function confirm(): string
    {
        $id = $this->PostInput('id');
        DBHandle::query("UPDATE bookings SET status = 'confirmed' WHERE booking_id = :id;", ['id' => $id]);
        return $this->jsonResponse("success", "Confirmed");
    }

    public function cancel(): string
    {
        $id = $this->PostInput('id');
        DBHandle::query("UPDATE bookings SET status = 'cancelled' WHERE booking_id = :id;", ['id' => $id]);
        return $this->jsonResponse("success", "Canceled");
    }

    public function delete(): string
    {
        $id = $this->PostInput('id');
        DBHandle::query("DELETE FROM bookings WHERE booking_id = :id;", ['id' => $id]);
        return $this->jsonResponse("success", "Deleted");
    }

    public function create(): string
    {

        $userId = $_SESSION['user']['user_id'] ?? null;


        $serviceId = $this->PostInput('service_id');
        $message   = $this->PostInput('client_message');

        if (empty($serviceId)) {
            return $this->jsonResponse('error', 'Service ID is missing.', 400);
        }

        try {
            $sql = "INSERT INTO bookings (user_user_id, services_services_id, client_message, status, created_at)
                    VALUES (:user_id, :service_id, :message, 'pending', NOW())";

            DBHandle::query($sql, [
                ':user_id' => $userId,
                ':service_id' => $serviceId,
                ':message' => $message,
            ]);

            return $this->jsonResponse('success', 'Booking created successfully.');
        } catch (\Throwable $th) {
            return $this->jsonResponse('error', 'Failed to create booking: ' . $th->getMessage(), 500);
        }
    }

    public function get(): string
    {
        $id = $this->PostInput('id');
        $data = DBHandle::query('SELECT * FROM services WHERE services_id = :id;', ['id' => $id]);
        return $this->jsonResponse("success", "Created",200 ,$data[0]);
    }

    public function msg(): string
    {
        $id = $this->PostInput('booking_id');
        $msg = $this->PostInput('message');

        DBHandle::query("UPDATE bookings SET admin_msg = :msg WHERE booking_id = :id;", ['id' => $id, 'msg' => $msg]);
        return $this->jsonResponse("success", "Message added!");
    }

}
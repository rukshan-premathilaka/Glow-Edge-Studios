<?php

namespace controller;

use core\DBHandle;

class Service extends Helper
{

    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function add(string $title, float $price, string $description, string $imageName): string
    {
        $q = 'INSERT INTO services(title, description, price, image)
                VALUES (:title, :description, :price, :image);';

        $data = DBHandle::query($q, [
            ':title' => $title,
            ':description' => $description,
            ':price' => $price,
            ':image' => $imageName
        ]);

        if (!$data) {
            return $this->jsonResponse("error", "Service added failed");
        }

        return $this->jsonResponse("success", "Service added!");
    }

    public function update($id, string $title, string $description, $price, string $Image): string
    {

        $id = (int) $id;
        $price = (int) $price;

        if ($id <= 0) {
            return $this->jsonResponse("error", "Invalid service ID!" . $id, 422);
        }

        if ($price < 0) {
            return $this->jsonResponse("error", "Invalid price!" . $price, 422);
        }

        if ($Image === "") {
            $db = DBHandle::query(
                "UPDATE services
             SET title = :title, 
                 description = :description, 
                 price = :price
             WHERE services_id = :id",
                [
                    'id' => $id,
                    'title' => $title,
                    'description' => $description,
                    'price' => $price
                ]
            );
        } else {
            $db = DBHandle::query(
                "UPDATE services
             SET title = :title, 
                 description = :description, 
                 price = :price,
                 image = :image
             WHERE services_id = :id",
                [
                    'id' => $id,
                    'title' => $title,
                    'description' => $description,
                    'price' => $price,
                    'image' => $Image
                ]
            );
        }

        if (!$db) {
            return $this->jsonResponse("error", "Server error!", 500);
        }

        return $this->jsonResponse("success", "Service updated!");
    }


    public function delete(int $id): string
    {
        $q =  DBHandle::query("DELETE FROM services WHERE services.services_id = :id", ['id' => $id]);
        if (!$q) {
            return $this->jsonResponse("error", "Server error!", 500);
        }
        return $this->jsonResponse("success", "Service deleted!");
    }

    public static function count(): string
    {
        $count = DBHandle::query('SELECT COUNT(*) as services_count FROM services');
        return (string) $count[0]['services_count'];
    }

    public function getCount(): string
    {
        $count = DBHandle::query('SELECT COUNT(*) as services_count FROM services');
        return (string) $count[0]['services_count'];
    }

    public function getServices(): array
    {
        return DBHandle::query("SELECT * FROM services LIMIT 6;");
    }

    public function getAll(): array
    {
        return DBHandle::query("SELECT * FROM services;");
    }

    public function getServes(): array
    {
        $id = $this->getInput('id');
        $data = DBHandle::query("SELECT * FROM services WHERE services_id = :id;", ['id' => $id]);
        return $data[0];
    }
}
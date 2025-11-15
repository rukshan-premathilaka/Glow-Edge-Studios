<?php

namespace controller;

use core\DBHandle;

class Portfolio extends Helper
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function add(string $title, string $description, string $image): string
    {
        $result = DBHandle::query("INSERT INTO portfolio (title, description, image) VALUES (:title, :description, :image)", [
            'title' => $title,
            'description' => $description,
            'image' => $image
        ]);

        if (!$result) {
            return $this->jsonResponse("error", "Database error: Portfolio item not added!", 500);
        }

        return $this->jsonResponse("success", "Portfolio item added!");
    }

    public function update(int $id, string $title, string $description, string $image = null): string
    {
        $sql = "UPDATE portfolio 
            SET title = :title, description = :description, image = :image 
            WHERE portfolio_id = :id";

        $params = [
            'id' => $id,
            'title' => $title,
            'description' => $description,
            'image' => $image
        ];

        $result = DBHandle::query($sql, $params);

        if ($result === false) {
            return $this->jsonResponse("error", "Database error: Failed to update portfolio item.", 500);
        }

        return $this->jsonResponse("success", "Portfolio item updated successfully!");
    }


    public function delete(int $id): string
    {
        // Extra safety: ensure record exists before deletion
        $exists = DBHandle::query("SELECT portfolio_id FROM portfolio WHERE portfolio_id = :id", [
            'id' => $id
        ]);

        if (empty($exists)) {
            return $this->jsonResponse("error", "Portfolio item not found!", 404);
        }

        // Perform delete
        $result = DBHandle::query("DELETE FROM portfolio WHERE portfolio_id = :id", [
            'id' => $id
        ]);

        if ($result === false) {
            return $this->jsonResponse("error", "Database error: Portfolio item not deleted!", 500);
        }

        return $this->jsonResponse("success", "Portfolio item deleted successfully!");
    }


    public function getAll(): array
    {
        return DBHandle::query("SELECT * FROM portfolio;");
    }

    public function getAllAsJSON(): string
    {
        return $this->jsonResponse("success", "Portfolio items fetched successfully!",  200,$this->getAll());
    }


    public function getLimit(): array
    {
        return DBHandle::query("SELECT * FROM portfolio LIMIT 9");
    }

    public function getPortfolioItem(): array
    {
        $id = $this->getInput("id");
        $result = DBHandle::query("SELECT * FROM portfolio ");

        return (DBHandle::query("SELECT * FROM portfolio where portfolio_id = :id;", ['id' => $id]))[0];
    }

    public function getCount(): string
    {
        $data = DBHandle::query('SELECT COUNT(*) as portfolio FROM portfolio');
        return (string) $data[0]['portfolio'];
    }
}
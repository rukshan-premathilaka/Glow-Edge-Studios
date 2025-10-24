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

    // Assuming this method is inside the \controller\Portfolio class
// and DBHandle::query() is available.
    public function update(int $id, string $title, string $description, string $image = null): string
    {
        // --- 1. Define Base Query and Parameters ---
        $sql = "UPDATE portfolio SET title = :title, description = :description, image = :img";
        $params = [
            'id' => $id,
            'title' => $title,
            'description' => $description,
            'image' => $image
        ];

        $sql .= " WHERE portfolio_id = :id";

        $result = DBHandle::query($sql, $params);

        if ($result === false) { // Check for explicit failure
            return $this->jsonResponse("error", "Database error: Failed to update portfolio item.", 500);
        }

        return $this->jsonResponse("success", "Portfolio item updated successfully!");
    }

    public function delete(int $id): string
    {
        $result = DBHandle::query("DELETE FROM portfolio WHERE portfolio_id = :id", [
            'id' => $id
        ]);

        if (!$result) {
            return $this->jsonResponse("error", "Database error: Portfolio item not deleted!", 500);
        }

        return $this->jsonResponse("success", "Portfolio item deleted!");
    }

    public function getAll(): array
    {
        return DBHandle::query("SELECT * FROM portfolio");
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
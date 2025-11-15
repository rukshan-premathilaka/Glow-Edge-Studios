<?php

namespace controller;

use core\DBHandle;
use Respect\Validation\Validator as v;

class Admin extends Helper
{
    public function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
             session_start();
        }
    }
    public function addPortfolioItem(): string
    {
        $title = $this->PostInput('title');
        $description = $this->PostInput('description');
        $image = $this->PostInputFile('image');

        // Validate input
        if (!v::stringType()->notEmpty()->validate($title)) {
            return $this->jsonResponse("error", "Title is required!", 422);
        }
        if (!v::stringType()->notEmpty()->validate($description)) {
            return $this->jsonResponse("error", "Description is required!", 422);
        }
        if (empty($image) || $image['error'] !== UPLOAD_ERR_OK) {
            return $this->jsonResponse("error", "A valid image is required!", 422);
        }

        // Upload image
        $ImageName = $this->uploadImage($image);

        if ($ImageName['status'] !== 'success') {
            return $this->jsonResponse('error', 'server error',);
        }

        return (new Portfolio())->add($title, $description, $ImageName['name'], $_SESSION['user']['user_id']);
    }

    public function updatePortfolioItem(): string
    {
        $id = $this->PostInput('portfolio_id');
        $title = $this->PostInput('title');
        $description = $this->PostInput('description');
        $image = $this->PostInputFile('image');

        // Validate input
        if (!v::stringType()->notEmpty()->validate($title)) {
            return $this->jsonResponse("error", "Title is required!", 422);
        }
        if (!v::stringType()->notEmpty()->validate($description)) {
            return $this->jsonResponse("error", "Description is required!", 422);
        }
        if ($id <= 0) {
            return $this->jsonResponse("error", "Portfolio ID is missing or invalid!", 400);
        }


        if (empty($image) || $image['error'] !== UPLOAD_ERR_OK) {
            $data = DBHandle::query("SELECT * FROM portfolio WHERE portfolio_id = :id;",
                [
                    'id' => $id
                ]
            );


            return (new Portfolio())->update($id, $title, $description, $data[0]['image']);
        }

        // Upload image
        $ImageName = $this->uploadImage($image);

        if ($ImageName['status'] !== 'success') {
            return $this->jsonResponse('error', 'server error',);
        }

        return (new Portfolio())->update($id, $title, $description,  $ImageName['name']);

    }

    public function deletePortfolioItem(): string
    {
        $id = (int) $this->PostInput('portfolio_id');

        // Validate ID
        if ($id <= 0) {
            return $this->jsonResponse("error", "Invalid portfolio ID!", 400);
        }

        return (new Portfolio())->delete($id);
    }



    public function addService(): string
    {
        $title = $this->PostInput('title');
        $price = $this->PostInput('price');
        $description = $this->PostInput('description');
        $image = $this->PostInputFile('image');



        // Validate input
        if (!v::stringType()->notEmpty()->validate($title)) {
            return $this->jsonResponse("error", "Title is required!", 422);
        }
        if (!v::stringType()->notEmpty()->validate($description)) {
            return $this->jsonResponse("error", "Description is required!", 422);
        }
        if (!v::stringType()->notEmpty()->validate($price)) {
            return $this->jsonResponse("error", "Price is required!", 422);
        }
        if (empty($image) || $image['error'] !== UPLOAD_ERR_OK) {
            return $this->jsonResponse("error", "A valid image is required!", 422);
        }
        // Upload image
        $ImageName = $this->uploadImage($image);

        if ($ImageName['status'] !== 'success') {
            return $this->jsonResponse('error', 'server error',);
        }

        return (new Service())->add($title, $price, $description, $ImageName['name']);
    }

    public function updateService(): string
    {
        $id = $this->PostInput('service_id');
        $title = $this->PostInput('title');
        $description = $this->PostInput('description');
        $price = $this->PostInput('price');

        $image = "";

        $ImageName = ["name" => ""];

        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $image = $this->PostInputFile('image');

            // Upload image
            $ImageName = $this->uploadImage($image);

            if ($ImageName['status'] !== 'success') {
                return $this->jsonResponse('error', 'server error', 500);
            }
        }


        // Validate input
        if (!v::stringType()->notEmpty()->validate($title)) {
            return $this->jsonResponse("error", "Title is required!", 422);
        }
        if (!v::stringType()->notEmpty()->validate($description)) {
            return $this->jsonResponse("error", "Description is required!", 422);
        }



        return (new Service())->update($id, $title, $description, $price, $ImageName['name']);
    }

    public function deleteService(): string
    {
        $id = $this->PostInput('service_id');
        return (new Service())->delete((int) $id);
    }

}




<?php

require_once __DIR__ . '/../Helpers/auth.php';

class AdministrationController
{
    public function index(): void
    {
        protegerRole('admin');

        require_once __DIR__ . '/../Views/administration/index.php';
    }
}
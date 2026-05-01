<?php

namespace App\Interfaces;

interface MovieRepositoryInterface
{
    public function getAll();

    public function store(array $data);
}
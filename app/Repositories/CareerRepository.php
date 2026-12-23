<?php

namespace App\Repositories;

use App\Models\Career;

class CareerRepository
{
    public function getActive()
    {
        return Career::with('questions')->where('is_active', true)->orderBy('created_at', 'desc')->get();
    }

    public function getAll()
    {
        return Career::orderBy('created_at', 'desc')->get();
    }

    public function create(array $data)
    {
        return Career::create($data);
    }

    public function update(Career $career, array $data)
    {
        return $career->update($data);
    }

    public function delete(Career $career)
    {
        return $career->delete();
    }
}

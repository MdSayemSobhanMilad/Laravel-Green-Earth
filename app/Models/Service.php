<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;

class Service
{
    public static function getAll()
    {
        return DB::select(
            'SELECT * FROM services ORDER BY created_at DESC'
        );
    }

    public static function create($data)
    {
        return DB::insert(
            'INSERT INTO services
            (name, email, phone, dob, gender, address, created_at, updated_at)
            VALUES (?, ?, ?, ?, ?, ?, NOW(), NOW())',
            [
                $data['name'],
                $data['email'],
                $data['phone'],
                $data['dob'],
                $data['gender'],
                $data['address'],
            ]
        );
    }

    public static function find($id)
    {
        $result = DB::select(
            'SELECT * FROM services WHERE id = ?',
            [$id]
        );

        return $result[0] ?? null;
    }

    public static function update($id, $data)
    {
        return DB::update(
            'UPDATE services
             SET name = ?,
                 email = ?,
                 phone = ?,
                 dob = ?,
                 gender = ?,
                 address = ?,
                 updated_at = NOW()
             WHERE id = ?',
            [
                $data['name'],
                $data['email'],
                $data['phone'],
                $data['dob'],
                $data['gender'],
                $data['address'],
                $id,
            ]
        );
    }
    
    public static function delete($id)
    {
        return DB::delete(
            'DELETE FROM services WHERE id = ?',
            [$id]
        );
    }
}

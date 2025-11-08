<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

abstract class BaseRepository
{
    protected $table;

    /**
     * Get all records
     */
    public function all(array $columns = ['*'])
    {
        return DB::table($this->table)->select($columns)->get();
    }

    /**
     * Find record by ID
     */
    public function find(int $id, array $columns = ['*'])
    {
        return DB::table($this->table)
            ->select($columns)
            ->where('id', $id)
            ->first();
    }

    /**
     * Find record by field
     */
    public function findBy(string $field, $value, array $columns = ['*'])
    {
        return DB::table($this->table)
            ->select($columns)
            ->where($field, $value)
            ->first();
    }

    /**
     * Find multiple records by field
     */
    public function findWhere(string $field, $value, array $columns = ['*'])
    {
        return DB::table($this->table)
            ->select($columns)
            ->where($field, $value)
            ->get();
    }

    /**
     * Find multiple records where in
     */
    public function findWhereIn(string $field, array $values, array $columns = ['*'])
    {
        return DB::table($this->table)
            ->select($columns)
            ->whereIn($field, $values)
            ->get();
    }

    /**
     * Create new record
     */
    public function create(array $data): int
    {
        $data['created_at'] = now();
        $data['updated_at'] = now();
        
        return DB::table($this->table)->insertGetId($data);
    }

    /**
     * Update record by ID
     */
    public function update(int $id, array $data): bool
    {
        $data['updated_at'] = now();
        
        return DB::table($this->table)
            ->where('id', $id)
            ->update($data);
    }

    /**
     * Delete record by ID
     */
    public function delete(int $id): bool
    {
        return DB::table($this->table)
            ->where('id', $id)
            ->delete();
    }

    /**
     * Check if record exists
     */
    public function exists(int $id): bool
    {
        return DB::table($this->table)
            ->where('id', $id)
            ->exists();
    }

    /**
     * Count records
     */
    public function count(array $conditions = []): int
    {
        $query = DB::table($this->table);
        
        foreach ($conditions as $field => $value) {
            $query->where($field, $value);
        }
        
        return $query->count();
    }
}


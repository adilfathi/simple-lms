<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;

class MateriRepository extends BaseRepository
{
    protected $table = 'materis';

    /**
     * Get published materis
     */
    public function getPublished(array $columns = ['*'])
    {
        return DB::table($this->table)
            ->select($columns)
            ->where('is_published', true)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    /**
     * Get materi by slug
     */
    public function findBySlug(string $slug, array $columns = ['*'])
    {
        return DB::table($this->table)
            ->select($columns)
            ->where('slug', $slug)
            ->first();
    }

    /**
     * Check if materi belongs to kelas
     */
    public function belongsToKelas(int $materiId, int $kelasId): bool
    {
        return DB::table('kelas_materi')
            ->where('materi_id', $materiId)
            ->where('kelas_id', $kelasId)
            ->exists();
    }

    /**
     * Get materis by kelas
     */
    public function getByKelas(int $kelasId)
    {
        return DB::table('kelas_materi as km')
            ->join('materis as m', 'km.materi_id', '=', 'm.id')
            ->where('km.kelas_id', $kelasId)
            ->select('m.id', 'm.title', 'm.slug', 'm.is_published')
            ->orderBy('km.order')
            ->get();
    }

    /**
     * Count total materis
     */
    public function countTotal(): int
    {
        return DB::table($this->table)->count();
    }

    /**
     * Count published materis
     */
    public function countPublished(): int
    {
        return DB::table($this->table)
            ->where('is_published', true)
            ->count();
    }

    /**
     * Get materis with tags (batch)
     */
    public function getWithTags(array $filters = [])
    {
        $query = DB::table($this->table);
        
        if (isset($filters['is_published'])) {
            $query->where('is_published', $filters['is_published']);
        }
        
        $materis = $query->orderBy('created_at', 'desc')->get();
        
        if ($materis->isEmpty()) {
            return collect([]);
        }
        
        // Batch load tags
        $materiIds = $materis->pluck('id')->toArray();
        $tags = DB::table('materi_tag as mt')
            ->join('tags as t', 'mt.tag_id', '=', 't.id')
            ->whereIn('mt.materi_id', $materiIds)
            ->select('mt.materi_id', 't.id', 't.name', 't.slug')
            ->get()
            ->groupBy('materi_id');
        
        return $materis->map(function ($materi) use ($tags) {
            $materiTags = $tags->get($materi->id, collect())->map(function ($tag) {
                return [
                    'id' => $tag->id,
                    'name' => $tag->name,
                    'slug' => $tag->slug,
                ];
            })->values()->toArray();
            $materi->tags = $materiTags;
            return $materi;
        });
    }

    /**
     * Get materis by kelas with tags (for dashboard)
     */
    public function getByKelasWithTags(int $kelasId, array $excludeMateriIds = [], int $limit = 5)
    {
        $query = DB::table('kelas_materi as km')
            ->join('materis as m', 'km.materi_id', '=', 'm.id')
            ->where('km.kelas_id', $kelasId)
            ->where('m.is_published', true)
            ->select('m.id', 'm.title', 'm.slug', 'm.created_at');
        
        if (!empty($excludeMateriIds)) {
            $query->whereNotIn('m.id', $excludeMateriIds);
        }
        
        $materis = $query->distinct()
            ->orderBy('m.created_at', 'desc')
            ->limit($limit)
            ->get();
        
        if ($materis->isEmpty()) {
            return collect([]);
        }
        
        // Batch load tags
        $materiIds = $materis->pluck('id')->toArray();
        $tags = DB::table('materi_tag as mt')
            ->join('tags as t', 'mt.tag_id', '=', 't.id')
            ->whereIn('mt.materi_id', $materiIds)
            ->select('mt.materi_id', 't.id', 't.name', 't.slug')
            ->get()
            ->groupBy('materi_id');
        
        return $materis->map(function ($materi) use ($tags) {
            $materiTags = $tags->get($materi->id, collect())->map(function ($tag) {
                return [
                    'id' => $tag->id,
                    'name' => $tag->name,
                    'slug' => $tag->slug,
                ];
            })->values()->toArray();
            $materi->tags = $materiTags;
            return $materi;
        });
    }
}


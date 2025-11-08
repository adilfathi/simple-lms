<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TagRepository extends BaseRepository
{
    protected $table = 'tags';

    /**
     * Get all tags ordered by name
     */
    public function getAllOrdered()
    {
        return DB::table($this->table)
            ->orderBy('name')
            ->get();
    }

    /**
     * Get tag by name
     */
    public function findByName(string $name)
    {
        return DB::table($this->table)
            ->where('name', $name)
            ->first();
    }

    /**
     * Create or get tag by name
     */
    public function createOrGet(string $name): int
    {
        $tag = $this->findByName($name);
        
        if ($tag) {
            return $tag->id;
        }
        
        return DB::table($this->table)->insertGetId([
            'name' => trim($name),
            'slug' => Str::slug(trim($name)),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Get tags by materi IDs (batch)
     */
    public function getByMateriIds(array $materiIds)
    {
        if (empty($materiIds)) {
            return collect([]);
        }
        
        return DB::table('materi_tag as mt')
            ->join('tags as t', 'mt.tag_id', '=', 't.id')
            ->whereIn('mt.materi_id', $materiIds)
            ->select('mt.materi_id', 't.id', 't.name', 't.slug')
            ->get()
            ->groupBy('materi_id');
    }

    /**
     * Get tags by materi ID
     */
    public function getByMateriId(int $materiId)
    {
        return DB::table('materi_tag as mt')
            ->join('tags as t', 'mt.tag_id', '=', 't.id')
            ->where('mt.materi_id', $materiId)
            ->select('t.id', 't.name', 't.slug')
            ->get()
            ->map(function ($tag) {
                return [
                    'id' => $tag->id,
                    'name' => $tag->name,
                    'slug' => $tag->slug,
                ];
            })
            ->toArray();
    }

    /**
     * Sync tags for materi
     */
    public function syncMateriTags(int $materiId, array $tagNames): void
    {
        // Delete existing tags
        DB::table('materi_tag')->where('materi_id', $materiId)->delete();
        
        if (empty($tagNames)) {
            return;
        }
        
        // Create or get tags
        $tagIds = [];
        foreach ($tagNames as $tagName) {
            if (!empty(trim($tagName))) {
                $tagIds[] = $this->createOrGet(trim($tagName));
            }
        }
        
        // Attach tags
        if (!empty($tagIds)) {
            $materiTagData = [];
            foreach ($tagIds as $tagId) {
                $materiTagData[] = [
                    'materi_id' => $materiId,
                    'tag_id' => $tagId,
                ];
            }
            DB::table('materi_tag')->insert($materiTagData);
        }
    }
}

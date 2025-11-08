<?php

namespace App\Repositories;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KelasRepository extends BaseRepository
{
    protected $table = 'kelas';

    /**
     * Get all active kelas
     */
    public function getActive(array $columns = ['*'])
    {
        return DB::table($this->table)
            ->select($columns)
            ->where('is_active', true)
            ->orderBy('order')
            ->get();
    }

    /**
     * Get kelas with materis
     */
    public function getWithMateris(int $id)
    {
        $kelas = DB::table($this->table)
            ->where('id', $id)
            ->first();

        if (!$kelas) {
            return null;
        }

        $materis = DB::table('kelas_materi as km')
            ->join('materis as m', 'km.materi_id', '=', 'm.id')
            ->where('km.kelas_id', $id)
            ->select(
                'm.id',
                'm.title',
                'm.slug',
                'm.is_published'
            )
            ->orderBy('km.order')
            ->get()
            ->map(function ($m) {
                return [
                    'id' => $m->id,
                    'title' => $m->title,
                    'slug' => $m->slug,
                    'is_published' => (bool)$m->is_published,
                ];
            })
            ->toArray();

        $kelas->materis = $materis;

        return $kelas;
    }

    /**
     * Get all kelas with materis (batch)
     */
    public function getAllWithMateris(array $filters = [])
    {
        $query = DB::table($this->table);

        if (isset($filters['is_active'])) {
            $query->where('is_active', $filters['is_active']);
        }

        $kelas = $query->orderBy('order')->get();

        if ($kelas->isEmpty()) {
            return collect([]);
        }

        // Batch load materis
        $kelasIds = $kelas->pluck('id')->toArray();
        $kelasMateris = DB::table('kelas_materi as km')
            ->join('materis as m', 'km.materi_id', '=', 'm.id')
            ->whereIn('km.kelas_id', $kelasIds)
            ->select(
                'km.kelas_id',
                'm.id',
                'm.title',
                'm.slug',
                'm.is_published'
            )
            ->orderBy('km.kelas_id')
            ->orderBy('km.order')
            ->get()
            ->groupBy('kelas_id');

        return $kelas->map(function ($k) use ($kelasMateris) {
            $materis = $kelasMateris->get($k->id, collect())->map(function ($m) {
                return [
                    'id' => $m->id,
                    'title' => $m->title,
                    'slug' => $m->slug,
                    'is_published' => (bool)$m->is_published,
                ];
            })->values()->toArray();
            $k->materis = $materis;
            return $k;
        });
    }

    /**
     * Create kelas with materis
     */
    public function createWithMateris(array $kelasData, array $materiIds = []): int
    {
        DB::beginTransaction();
        try {
            // Generate slug if not provided
            if (empty($kelasData['slug']) && !empty($kelasData['name'])) {
                $kelasData['slug'] = Str::slug($kelasData['name']);
            }

            $kelasData['created_at'] = now();
            $kelasData['updated_at'] = now();

            $kelasId = DB::table($this->table)->insertGetId($kelasData);

            // Attach materis
            if (!empty($materiIds)) {
                $materiData = [];
                foreach ($materiIds as $index => $materiId) {
                    $materiData[] = [
                        'kelas_id' => $kelasId,
                        'materi_id' => $materiId,
                        'order' => $index,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
                DB::table('kelas_materi')->insert($materiData);
            }

            DB::commit();
            return $kelasId;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Update kelas with materis
     */
    public function updateWithMateris(int $id, array $kelasData, ?array $materiIds = null): bool
    {
        DB::beginTransaction();
        try {
            // Generate slug if name changed
            if (isset($kelasData['name']) && empty($kelasData['slug'])) {
                $kelasData['slug'] = Str::slug($kelasData['name']);
            }

            $kelasData['updated_at'] = now();

            DB::table($this->table)->where('id', $id)->update($kelasData);

            // Update materis if provided
            if ($materiIds !== null) {
                // Delete existing
                DB::table('kelas_materi')->where('kelas_id', $id)->delete();

                // Insert new
                if (!empty($materiIds)) {
                    $materiData = [];
                    foreach ($materiIds as $index => $materiId) {
                        $materiData[] = [
                            'kelas_id' => $id,
                            'materi_id' => $materiId,
                            'order' => $index,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                    DB::table('kelas_materi')->insert($materiData);
                }
            }

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Get materis count for kelas
     */
    public function getMaterisCount(int $kelasId): int
    {
        return DB::table('kelas_materi')
            ->where('kelas_id', $kelasId)
            ->count();
    }

    /**
     * Get materis count for multiple kelas (batch)
     */
    public function getMaterisCountBatch(array $kelasIds): array
    {
        return DB::table('kelas_materi')
            ->whereIn('kelas_id', $kelasIds)
            ->select('kelas_id', DB::raw('COUNT(*) as total_materi'))
            ->groupBy('kelas_id')
            ->pluck('total_materi', 'kelas_id')
            ->toArray();
    }

    /**
     * Get materis by kelas (simple list for enrollment)
     */
    public function getMaterisByKelas(int $kelasId)
    {
        return DB::table('kelas_materi as km')
            ->join('materis as m', 'km.materi_id', '=', 'm.id')
            ->where('km.kelas_id', $kelasId)
            ->select('m.id', 'm.title', 'm.slug')
            ->orderBy('km.order')
            ->get();
    }
}


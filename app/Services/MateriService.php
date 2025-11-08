<?php

namespace App\Services;

use App\Repositories\MateriRepository;
use App\Repositories\ProgresBelajarRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\DB;

class MateriService
{
    protected $materiRepository;
    protected $progresBelajarRepository;
    protected $userRepository;

    public function __construct(
        MateriRepository $materiRepository,
        ProgresBelajarRepository $progresBelajarRepository,
        UserRepository $userRepository
    ) {
        $this->materiRepository = $materiRepository;
        $this->progresBelajarRepository = $progresBelajarRepository;
        $this->userRepository = $userRepository;
    }

    /**
     * Get all published materis
     */
    public function getPublishedMateris()
    {
        $materis = $this->materiRepository->getPublished();

        // Get tags for all materis (batch)
        $materiIds = $materis->pluck('id')->toArray();
        $tags = DB::table('materi_tag as mt')
            ->join('tags as t', 'mt.tag_id', '=', 't.id')
            ->whereIn('mt.materi_id', $materiIds)
            ->select('mt.materi_id', 't.id as tag_id', 't.name as tag_name', 't.slug as tag_slug')
            ->get()
            ->groupBy('materi_id');

        return $materis->map(function ($materi) use ($tags) {
            $materiTags = $tags->get($materi->id, collect())->map(function ($tag) {
                return [
                    'id' => $tag->tag_id,
                    'name' => $tag->tag_name,
                    'slug' => $tag->tag_slug,
                ];
            })->values()->toArray();
            $materi->tags = $materiTags;
            return $materi;
        });
    }

    /**
     * Get materi by slug
     */
    public function getBySlug(string $slug, ?int $userId = null)
    {
        $materi = $this->materiRepository->findBySlug($slug);

        if (!$materi) {
            return null;
        }

        // Get tags
        $tags = DB::table('materi_tag as mt')
            ->join('tags as t', 'mt.tag_id', '=', 't.id')
            ->where('mt.materi_id', $materi->id)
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

        $materi->tags = $tags;

        // Get progress if user is peserta
        $progres = null;
        if ($userId) {
            $user = $this->userRepository->find($userId);
            if ($user && $user->role === 'peserta') {
                $progres = DB::table('progres_belajars')
                    ->where('user_id', $userId)
                    ->where('materi_id', $materi->id)
                    ->first();
            }
        }

        return [
            'materi' => $materi,
            'progres' => $progres,
        ];
    }
}


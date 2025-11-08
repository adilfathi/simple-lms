<?php

namespace App\Services\Admin;

use App\Repositories\MateriRepository;
use App\Repositories\TagRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MateriService
{
    protected $materiRepository;
    protected $tagRepository;

    public function __construct(
        MateriRepository $materiRepository,
        TagRepository $tagRepository
    ) {
        $this->materiRepository = $materiRepository;
        $this->tagRepository = $tagRepository;
    }

    /**
     * Get all materis
     */
    public function getAll()
    {
        try {
            Log::info('Fetching all materis for admin');
            return $this->materiRepository->getWithTags([]);
        } catch (\Exception $e) {
            Log::error('Failed to fetch all materis', [
                'error' => $e->getMessage(),
            ]);
            return collect([]);
        }
    }

    /**
     * Get materi by ID
     */
    public function getById(int $id)
    {
        try {
            $materi = $this->materiRepository->find($id);

            if (!$materi) {
                return null;
            }

            // Get tags using Repository
            $tags = $this->tagRepository->getByMateriId($id);
            $materi->tags = $tags;

            return $materi;
        } catch (\Exception $e) {
            Log::error('Failed to fetch materi by ID', [
                'materi_id' => $id,
                'error' => $e->getMessage(),
            ]);
            return null;
        }
    }

    /**
     * Create materi
     */
    public function create(array $data): array
    {
        DB::beginTransaction();
        try {
            Log::info('Creating new materi', ['title' => $data['title'] ?? '']);
            
            // Handle image upload
            $imagePath = null;
            if (isset($data['image']) && $data['image']) {
                $imagePath = $data['image']->store('materis', 'public');
            }

            // Create materi using Repository
            $materiData = [
                'title' => $data['title'],
                'slug' => Str::slug($data['title']),
                'content' => $data['content'],
                'image' => $imagePath,
                'is_published' => $data['is_published'] ?? false,
            ];
            
            $materiId = $this->materiRepository->create($materiData);

            // Handle tags using Repository
            if (isset($data['tags']) && is_array($data['tags'])) {
                $this->tagRepository->syncMateriTags($materiId, $data['tags']);
            }

            DB::commit();

            Log::info('Materi created successfully', ['materi_id' => $materiId]);

            return [
                'success' => true,
                'data' => $this->getById($materiId),
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Failed to create materi', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return [
                'success' => false,
                'message' => 'Gagal membuat materi: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Update materi
     */
    public function update(int $id, array $data): array
    {
        $materi = $this->materiRepository->find($id);

        if (!$materi) {
            return [
                'success' => false,
                'message' => 'Materi tidak ditemukan',
            ];
        }

        DB::beginTransaction();
        try {
            Log::info('Updating materi', ['materi_id' => $id]);
            
            $updateData = [];

            if (isset($data['title'])) {
                $updateData['title'] = $data['title'];
                $updateData['slug'] = Str::slug($data['title']);
            }
            if (isset($data['content'])) {
                $updateData['content'] = $data['content'];
            }
            if (isset($data['is_published'])) {
                $updateData['is_published'] = $data['is_published'];
            }

            // Handle image upload
            if (isset($data['image']) && $data['image']) {
                // Delete old image
                if ($materi->image) {
                    Storage::disk('public')->delete($materi->image);
                }
                $updateData['image'] = $data['image']->store('materis', 'public');
            }

            // Update materi using Repository
            $this->materiRepository->update($id, $updateData);

            // Handle tags using Repository
            if (isset($data['tags'])) {
                $this->tagRepository->syncMateriTags($id, $data['tags']);
            }

            DB::commit();

            Log::info('Materi updated successfully', ['materi_id' => $id]);

            return [
                'success' => true,
                'data' => $this->getById($id),
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Failed to update materi', [
                'materi_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return [
                'success' => false,
                'message' => 'Gagal memperbarui materi: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Delete materi
     */
    public function delete(int $id): array
    {
        $materi = $this->materiRepository->find($id);

        if (!$materi) {
            return [
                'success' => false,
                'message' => 'Materi tidak ditemukan',
            ];
        }

        DB::beginTransaction();
        try {
            Log::info('Deleting materi', ['materi_id' => $id]);
            
            // Delete image if exists
            if ($materi->image) {
                Storage::disk('public')->delete($materi->image);
            }

            // Delete tags using Repository
            $this->tagRepository->syncMateriTags($id, []);

            // Delete materi using Repository
            $this->materiRepository->delete($id);

            DB::commit();

            Log::info('Materi deleted successfully', ['materi_id' => $id]);

            return [
                'success' => true,
                'message' => 'Materi berhasil dihapus',
            ];
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Failed to delete materi', [
                'materi_id' => $id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            return [
                'success' => false,
                'message' => 'Gagal menghapus materi: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Upload image
     */
    public function uploadImage($file): array
    {
        try {
            Log::info('Uploading image for materi content');
            $path = $file->store('materis/content', 'public');
            $url = Storage::url($path);

            return [
                'success' => true,
                'url' => $url,
            ];
        } catch (\Exception $e) {
            Log::error('Failed to upload image', [
                'error' => $e->getMessage(),
            ]);
            
            return [
                'success' => false,
                'message' => 'Gagal upload gambar: ' . $e->getMessage(),
            ];
        }
    }
}

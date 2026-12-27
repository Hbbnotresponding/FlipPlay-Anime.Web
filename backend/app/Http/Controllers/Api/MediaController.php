<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $media = Media::query()
            ->when($request->string('search')->trim()->value(), fn ($query, $search) => $query
                ->where('title', 'like', "%{$search}%"))
            ->when($request->string('aura')->trim()->value(), fn ($query, $aura) => $query->where('aura', $aura))
            ->latest()
            ->paginate(min(max($request->integer('per_page', 12), 1), 50));

        return MediaResource::collection($media);
    }

    public function show(Media $media): MediaResource
    {
        return new MediaResource($media);
    }

    public function studio(Request $request): AnonymousResourceCollection
    {
        $media = Media::query()
            ->where('created_by', $request->user()->id)
            ->latest()
            ->paginate(20);

        return MediaResource::collection($media);
    }

    public function store(StoreMediaRequest $request): JsonResponse
    {
        $data = $request->safe()->except('cover');
        if ($request->hasFile('cover')) {
            $data['cover_path'] = $request->file('cover')->store('media', 'public');
            $data['cover_url'] = null;
        }
        $data['created_by'] = $request->user()->id;

        $media = Media::create($data);

        return (new MediaResource($media))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateMediaRequest $request, Media $media): MediaResource|JsonResponse
    {
        if (!$this->canManage($request, $media)) {
            return response()->json(['message' => 'Anda tidak memiliki izin untuk mengubah media ini.'], 403);
        }

        $data = $request->safe()->except('cover');
        $previousCover = $media->cover_path;
        if ($request->hasFile('cover')) {
            $data['cover_path'] = $request->file('cover')->store('media', 'public');
            $data['cover_url'] = null;
        } elseif ($request->exists('cover_url')) {
            $data['cover_path'] = null;
        }

        $media->update($data);

        if ($previousCover !== null && isset($data['cover_path'])) {
            Storage::disk('public')->delete($previousCover);
        }

        return new MediaResource($media->refresh());
    }

    public function destroy(Request $request, Media $media): JsonResponse
    {
        if (!$this->canManage($request, $media)) {
            return response()->json(['message' => 'Anda tidak memiliki izin untuk menghapus media ini.'], 403);
        }

        if ($media->cover_path !== null) {
            Storage::disk('public')->delete($media->cover_path);
        }
        $media->delete();

        return response()->json(['message' => 'Media berhasil dihapus.']);
    }

    private function canManage(Request $request, Media $media): bool
    {
        return $request->user()->role === 'admin'
            || $media->created_by === (int) $request->user()->id;
    }
}

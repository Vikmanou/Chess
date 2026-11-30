<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class JoueurResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'username' => $this->username,
            'elo' => $this->elo,
            'image_url' => $this->image_path
                ? Storage::disk(config('filesystems.uploads'))->url($this->image_path)
                : null,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}

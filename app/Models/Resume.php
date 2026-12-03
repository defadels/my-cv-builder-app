<?php

namespace App\Models;

use Database\Factories\ResumeFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property array<string, mixed> $data
 * @property string|null $photo_path
 */
#[Fillable(['user_id', 'data', 'photo_path'])]
class Resume extends Model
{
    /** @use HasFactory<ResumeFactory> */
    use HasFactory;

    /**
     * Get the empty CV structure shown to a new user.
     *
     * @return array<string, mixed>
     */
    public static function emptyData(): array
    {
        return [
            'profile' => [
                'name' => '',
                'headline' => '',
                'phone' => '',
                'email' => '',
                'linkedin' => '',
                'website' => '',
                'address' => '',
                'summary' => '',
            ],
            'experiences' => [],
            'education' => [],
            'organizations' => [],
            'skills' => [],
            'additional' => [],
        ];
    }

    /**
     * Get the CV owner.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'data' => 'array',
        ];
    }
}

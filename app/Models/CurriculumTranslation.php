<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Une unité du programme traduite dans une langue d'interface (App\Support\Curriculum\UnitTranslations).
 */
#[Fillable(['key', 'content', 'provider'])]
class CurriculumTranslation extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return ['content' => 'array'];
    }
}

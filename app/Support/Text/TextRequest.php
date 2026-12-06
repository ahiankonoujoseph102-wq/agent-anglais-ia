<?php

namespace App\Support\Text;

use App\Support\Languages\LanguagePair;

/**
 * Une demande au modèle texte (rédaction, lecture d'une image ou d'un PDF, réponse JSON imposée), décrite
 * une seule fois pour tous les fournisseurs : chacun la traduit dans son API avec EXACTEMENT les mêmes
 * consignes, les mêmes fichiers et le même format de réponse attendu.
 */
final class TextRequest
{
    /** Usages, avec leur nom pour l'administration. */
    public const KINDS = [
        'proof' => 'Lecture des captures de paiement',
        'course' => 'Lecture des leçons (Mes cours)',
        'estimate' => 'Estimation du niveau sans verdict',
        'program' => 'Présentation du programme',
        'encouragement' => 'Message aux apprenants inactifs',
        'board' => 'Tableaux des séances',
        'review' => 'Documents de révision (Mes cours)',
        'video' => 'Scripts des vidéos de leçon',
        'club' => 'Scripts des vidéos du Club des abonnés',
        'diagnostic' => 'Essai du diagnostic',
        'rehearsal' => 'Banc d\'essai du professeur',
        'clarity' => 'Clarté des voix (Essai des voix)',
        'curriculum' => 'Traduction des unités du programme',
    ];

    /**
     * @param  list<array{type: string, text?: string, data?: string, mime?: string, filename?: string}>  $parts  morceaux d'entrée, dans l'ordre (voir text(), image(), document())
     * @param  array<string, mixed>|null  $schema  schéma JSON de la réponse attendue (null : texte libre)
     * @param  string  $effort  réflexion demandée : « minimal » (rédaction simple) ou « low » (lecture)
     */
    public function __construct(
        public readonly string $kind,
        public readonly string $instructions,
        public readonly array $parts,
        public readonly ?array $schema = null,
        public readonly string $schemaName = 'answer',
        public readonly int $maxTokens = 400,
        public readonly int $timeout = 30,
        public readonly string $effort = 'low',
    ) {}

    /**
     * @return array{type: string, text: string}
     */
    public static function text(string $text): array
    {
        return ['type' => 'text', 'text' => $text];
    }

    /**
     * @return array{type: string, data: string, mime: string}
     */
    /**
     * Un enregistrement (WAV) à écouter : Gemini seulement (clarté des voix, « Essai des voix »).
     *
     * @return array{type: string, data: string, mime: string}
     */
    public static function audio(string $bytes, string $mime = 'audio/wav'): array
    {
        return ['type' => 'audio', 'data' => $bytes, 'mime' => $mime];
    }

    public static function image(string $bytes, string $mime): array
    {
        return ['type' => 'image', 'data' => $bytes, 'mime' => $mime];
    }

    /**
     * @return array{type: string, data: string, mime: string, filename: string}
     */
    public static function document(string $bytes, string $mime = 'application/pdf', string $filename = 'lecon.pdf'): array
    {
        return ['type' => 'document', 'data' => $bytes, 'mime' => $mime, 'filename' => $filename];
    }

    /**
     * La même demande pour une autre paire de langues (consignes et schéma adaptés, rien d'autre).
     */
    public function forPair(LanguagePair $pair): self
    {
        return $pair->isOriginal() ? $this : new self(
            $this->kind,
            $pair->adapt($this->instructions),
            $this->parts,
            $this->schema === null ? null : $pair->adaptAll($this->schema),
            $this->schemaName,
            $this->maxTokens,
            $this->timeout,
            $this->effort,
        );
    }

    public function label(): string
    {
        return self::KINDS[$this->kind] ?? $this->kind;
    }
}

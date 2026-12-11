<?php

declare(strict_types=1);

namespace Fleksja\Services\Declension;

use Fleksja\Contracts\DeclensionTransformer;
use Fleksja\Enums\GrammaticalCase;
use Fleksja\Transformers\Declension\NamesDeclensionTransformer;
use Fleksja\Transformers\Declension\SentenceDeclensionTransformer;
use Fleksja\Transformers\Declension\WordDeclensionTransformer;

class DeclensionService
{
    public function __construct(
        private NamesDeclensionTransformer $names,
        private WordDeclensionTransformer $word,
        private SentenceDeclensionTransformer $sentence,
    ) {}

    public function transformWithType(string $text, string $type): string
    {
        if (!in_array($type, GrammaticalCase::workingValues())) {
            throw new \LogicException("Unexpected declension type: $type");
        }
        return $this->getTransformer($text)->$type($text);
    }

    private function getTransformer(string $text): DeclensionTransformer
    {
        $wordCount = preg_match_all('/[\p{L}]+(?:[-\'’][\p{L}]+)*/u', $text);

        if ($wordCount === false || $wordCount <= 1) {
            return $this->word;
        }

        if ($this->names->supports($text)) {
            return $this->names;
        }

        return $this->sentence;
    }
}

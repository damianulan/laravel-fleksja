<?php

declare(strict_types=1);

namespace Fleksja\Services\Declination;

use Fleksja\Contracts\DeclinationTransformer;
use Fleksja\Enums\GrammaticalCase;
use Fleksja\Transformers\Declination\NamesDeclinationTransformer;
use Fleksja\Transformers\Declination\SentenceDeclinationTransformer;
use Fleksja\Transformers\Declination\WordDeclinationTransformer;

class DeclinationService
{
    public function __construct(
        private NamesDeclinationTransformer $names,
        private WordDeclinationTransformer $word,
        private SentenceDeclinationTransformer $sentence,
    ) {}

    public function transformWithType(string $text, string $type): string
    {
        if (!in_array($type, GrammaticalCase::workingValues())) {
            throw new \LogicException("Unexpected declination type: $type");
        }
        return $this->getTransformer($text)->$type($text);
    }

    private function getTransformer(string $text): DeclinationTransformer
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

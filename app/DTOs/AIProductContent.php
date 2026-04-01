<?php

namespace App\DTOs;

readonly class AIProductContent
{
    /**
     * @param  array<string, string>  $titles  [lang => title]
     * @param  array<string, string>  $descriptions  [lang => description]
     */
    public function __construct(
        public array $titles,
        public array $descriptions,
    ) {}

    /**
     * 從 AI 回傳的原始 Array 建立 DTO
     */
    public static function fromArray(array $data): self
    {
        return new self(
            titles: [
                'zh_TW' => $data['zh_TW']['title'] ?? '',
                'en' => $data['en']['title'] ?? '',
            ],
            descriptions: [
                'zh_TW' => $data['zh_TW']['description'] ?? '',
                'en' => $data['en']['description'] ?? '',
            ]
        );
    }
}

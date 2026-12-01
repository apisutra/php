<?php

declare(strict_types=1);

namespace ApiSutra\Tests\Stubs\Hydration;

use ApiSutra\Attributes\DataTransfer\DefaultValue;
use ApiSutra\Attributes\DataTransfer\EmptyStringAsNull;
use ApiSutra\Attributes\DataTransfer\ForbidExplicitNull;
use ApiSutra\DataTransfer\AbstractDto;
use ApiSutra\Enums\DataTransfer\ValueState;
use ApiSutra\Tests\Stubs\Dto\StatusDefaultProvider;

final readonly class LiteralNullDefaultsDto extends AbstractDto
{
    public function __construct(
        #[DefaultValue(value: null)]
        public ?string $value,
        #[DefaultValue(null, when: [ValueState::Missing, ValueState::Null])]
        #[ForbidExplicitNull]
        public ?string $guarded,
        #[DefaultValue(value: null, provider: StatusDefaultProvider::class)]
        public string $provided,
        #[DefaultValue(null)]
        public ?string $fallback = 'fallback',
        #[DefaultValue(when: [ValueState::Present], value: null)]
        public ?string $replace = 'keep',
        #[DefaultValue(null, when: [ValueState::Null])]
        #[EmptyStringAsNull]
        #[ForbidExplicitNull]
        public ?string $normalized = 'keep',
    ) {
    }
}

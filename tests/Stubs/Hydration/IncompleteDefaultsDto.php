<?php

declare(strict_types=1);

namespace ApiSutra\Tests\Stubs\Hydration;

use ApiSutra\Attributes\DataTransfer\DefaultValue;
use ApiSutra\Enums\DataTransfer\ValueState;

final readonly class IncompleteDefaultsDto
{
    public function __construct(
        #[DefaultValue]
        public ?string $bare,
        #[DefaultValue()]
        public ?string $empty,
        #[DefaultValue(provider: null)]
        public ?string $nullProvider,
        #[DefaultValue(when: [ValueState::Present])]
        public ?string $whenOnly = null,
    ) {
    }
}

<?php

declare(strict_types=1);

namespace ApiSutra\Tests\Stubs\Hydration;

use ApiSutra\Attributes\DataTransfer\DefaultValue;
use ApiSutra\Attributes\DataTransfer\RequiredInput;

final readonly class NullDefaultConstraintsDto
{
    public function __construct(
        #[RequiredInput]
        #[DefaultValue(null)]
        public ?string $required,
        #[DefaultValue(null)]
        public string $text,
    ) {
    }
}

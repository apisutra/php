<?php

declare(strict_types=1);

namespace Example\Records\Demo;

use ApiSutra\Attributes\DataTransfer\DefaultValue;
use ApiSutra\Attributes\DataTransfer\ForbidExplicitNull;
use ApiSutra\DataTransfer\AbstractDto;

final readonly class RecordRevision extends AbstractDto
{
    public function __construct(
        #[DefaultValue(value: null)]
        #[ForbidExplicitNull]
        public ?int $revision,
    ) {
    }
}

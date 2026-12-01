<?php

declare(strict_types=1);

namespace ApiSutra\Attributes\DataTransfer;

use Attribute;
use ApiSutra\Enums\DataTransfer\DefaultValueArgument;
use ApiSutra\Enums\DataTransfer\ValueState;

#[Attribute(Attribute::TARGET_PROPERTY)]
readonly class DefaultValue
{
    public array $when;
    public int|float|string|bool|array|null $value;
    private bool $hasLiteralValue;

    public function __construct(
        int|float|string|bool|array|DefaultValueArgument|null $value = DefaultValueArgument::Omitted,
        public ?string $provider = null,
        array $when = [ValueState::Missing],
    ) {
        $this->hasLiteralValue = $value !== DefaultValueArgument::Omitted;
        $this->value = $value === DefaultValueArgument::Omitted ? null : $value;
        $this->when = $when === [] ? [ValueState::Missing] : $when;
    }

    /** @internal */
    public function hasLiteralValue(): bool
    {
        return $this->hasLiteralValue;
    }
}

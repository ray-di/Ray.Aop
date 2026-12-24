<?php

declare(strict_types=1);

namespace Ray\Aop;

#[FakeNonAttributeTrait]
class FakeTraitNamedAttribute
{
    #[FakeNonAttributeTrait]
    public function annotatedMethod(): void
    {
    }
}

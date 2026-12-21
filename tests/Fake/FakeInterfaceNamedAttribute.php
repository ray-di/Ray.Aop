<?php

declare(strict_types=1);

namespace Ray\Aop;

#[FakeNonAttributeInterface]
class FakeInterfaceNamedAttribute
{
    #[FakeNonAttributeInterface]
    public function annotatedMethod(): void
    {
    }
}

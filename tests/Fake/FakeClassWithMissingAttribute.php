<?php

declare(strict_types=1);

namespace Ray\Aop;

use Ray\Aop\NotInstalled\FakeMissingAttribute;

#[FakeMissingAttribute]
#[FakeChildAttribute]
class FakeClassWithMissingAttribute
{
    #[FakeMissingAttribute]
    #[FakeChildAttribute]
    public function annotatedMethod(): void
    {
    }
}

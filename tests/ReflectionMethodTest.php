<?php

declare(strict_types=1);

namespace Ray\Aop;

use Error;
use PHPUnit\Framework\TestCase;

class ReflectionMethodTest extends TestCase
{
    public function testGetAnnotationMatchesChildClass(): void
    {
        $method = new ReflectionMethod(FakeClassWithChildAttribute::class, 'annotatedMethod');
        $annotation = $method->getAnnotation(FakeParentAttribute::class);
        $this->assertInstanceOf(FakeChildAttribute::class, $annotation);
    }

    public function testGetAnnotationsSkipsAttributeOfMissingClass(): void
    {
        $method = new ReflectionMethod(FakeClassWithMissingAttribute::class, 'annotatedMethod');
        $annotations = $method->getAnnotations();
        $this->assertCount(1, $annotations);
        $this->assertInstanceOf(FakeChildAttribute::class, $annotations[0]);
    }

    public function testGetAnnotationsFailsOnInterfaceNamedAttribute(): void
    {
        $this->expectException(Error::class);
        $this->expectExceptionMessage('non-attribute class');
        (new ReflectionMethod(FakeInterfaceNamedAttribute::class, 'annotatedMethod'))->getAnnotations();
    }

    public function testGetAnnotationsFailsOnTraitNamedAttribute(): void
    {
        $this->expectException(Error::class);
        $this->expectExceptionMessage('non-attribute class');
        (new ReflectionMethod(FakeTraitNamedAttribute::class, 'annotatedMethod'))->getAnnotations();
    }
}

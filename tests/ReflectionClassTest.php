<?php

declare(strict_types=1);

namespace Ray\Aop;

use Error;
use PHPUnit\Framework\TestCase;

use function count;

class ReflectionClassTest extends TestCase
{
    /** @var ReflectionClass<FakeClassTarget> */
    private ReflectionClass $class;

    public function setUp(): void
    {
        $this->class = new ReflectionClass(FakeClassTarget::class);
    }

    public function testGetAnnotations(): void
    {
        $annotations = $this->class->getAnnotations();
        $this->assertSame(2, count($annotations));
    }

    public function testGetAnnotation(): void
    {
        $annotation = $this->class->getAnnotation(FakeResource::class);
        $this->assertInstanceOf(FakeResource::class, $annotation);
    }

    public function testGetMethods(): void
    {
        $methods = $this->class->getMethods();
        $this->assertAllInstanceOfMethod($methods);
    }

    public function testConstructor(): void
    {
        $constructor = $this->class->getConstructor();
        $this->assertInstanceOf(ReflectionMethod::class, $constructor);
    }

    public function testConstructorNull(): void
    {
        $constructor = (new ReflectionClass(FakeAnnotateClass::class))->getConstructor();
        $this->assertNull($constructor);
    }

    /** @param array<ReflectionMethod> $array */
    private function assertAllInstanceOfMethod(array $array): void
    {
        foreach ($array as $item) {
            $this->assertInstanceOf(ReflectionMethod::class, $item);
        }
    }

    public function testGetParentClass(): void
    {
        $this->assertInstanceOf(ReflectionClass::class, (new ReflectionClass(FakeMockChild::class))->getParentClass());
    }

    public function testGetParentClassReturnsFalseWithoutParent(): void
    {
        $this->assertFalse((new ReflectionClass(FakeMock::class))->getParentClass());
    }

    public function testGetAnnotationMatchesChildClass(): void
    {
        $class = new ReflectionClass(FakeClassWithChildAttribute::class);
        $annotation = $class->getAnnotation(FakeParentAttribute::class);
        $this->assertInstanceOf(FakeChildAttribute::class, $annotation);
    }

    public function testGetAnnotationsSkipsAttributeOfMissingClass(): void
    {
        $annotations = (new ReflectionClass(FakeClassWithMissingAttribute::class))->getAnnotations();
        $this->assertCount(1, $annotations);
        $this->assertInstanceOf(FakeChildAttribute::class, $annotations[0]);
    }

    public function testGetAnnotationsFailsOnInterfaceNamedAttribute(): void
    {
        $this->expectException(Error::class);
        $this->expectExceptionMessage('non-attribute class');
        (new ReflectionClass(FakeInterfaceNamedAttribute::class))->getAnnotations();
    }

    public function testGetAnnotationsFailsOnTraitNamedAttribute(): void
    {
        $this->expectException(Error::class);
        $this->expectExceptionMessage('non-attribute class');
        (new ReflectionClass(FakeTraitNamedAttribute::class))->getAnnotations();
    }
}

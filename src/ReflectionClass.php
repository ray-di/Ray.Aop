<?php

declare(strict_types=1);

namespace Ray\Aop;

use Override;
use ReflectionAttribute;
use ReturnTypeWillChange;

use function class_exists;
use function get_class_methods;
use function interface_exists;
use function trait_exists;

/**
 * @template T of object
 * @template-extends \ReflectionClass<T>
 */
final class ReflectionClass extends \ReflectionClass
{
    /**
     * Get all attributes as instantiated objects; an attribute whose class does not exist is skipped
     *
     * @return list<object>
     */
    public function getAnnotations(): array
    {
        $annotations = [];
        foreach ($this->getAttributes() as $attribute) {
            $name = $attribute->getName();
            if (! class_exists($name) && ! interface_exists($name, false) && ! trait_exists($name, false)) {
                continue;
            }

            $annotations[] = $attribute->newInstance();
        }

        return $annotations;
    }

    /**
     * Get a specific attribute by name
     *
     * @param class-string<TAnnotation> $annotationName
     * @param int                       $flags          Optional flags (default: ReflectionAttribute::IS_INSTANCEOF)
     *
     * @return TAnnotation|null
     *
     * @template TAnnotation of object
     */
    public function getAnnotation(string $annotationName, int $flags = ReflectionAttribute::IS_INSTANCEOF): object|null
    {
        $attributes = $this->getAttributes($annotationName, $flags);
        if (isset($attributes[0])) {
            return $attributes[0]->newInstance();
        }

        return null;
    }

    /**
     * @param int|null $filter
     *
     * @return list<ReflectionMethod>
     *
     * @psalm-external-mutation-free
     */
    #[Override]
    public function getMethods($filter = null): array
    {
        unset($filter);
        $methods = [];
        $methodNames = get_class_methods($this->name);
        foreach ($methodNames as $methodName) {
            $methods[] = new ReflectionMethod($this->name, $methodName);
        }

        return $methods;
    }

    /** @psalm-external-mutation-free */
    #[Override]
    public function getConstructor(): \ReflectionMethod|null
    {
        $parent = parent::getConstructor();
        if ($parent === null) {
            return null;
        }

        return new ReflectionMethod($parent->class, $parent->name);
    }

    /**
     * @return ReflectionClass<object>|false
     *
     * @psalm-external-mutation-free
     */
    #[Override]
    #[ReturnTypeWillChange]
    public function getParentClass()
    {
        $parent = \ReflectionClass::getParentClass();

        return $parent instanceof \ReflectionClass ? (new ReflectionClass($parent->getName())) : false;
    }
}

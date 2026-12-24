<?php

declare(strict_types=1);

namespace Ray\Aop;

use Override;
use ReflectionAttribute;

use function class_exists;
use function interface_exists;
use function trait_exists;

final class ReflectionMethod extends \ReflectionMethod
{
    /**
     * @return ReflectionClass<object>
     *
     * @psalm-external-mutation-free
     */
    #[Override]
    public function getDeclaringClass(): ReflectionClass
    {
        $parent = parent::getDeclaringClass();

        return new ReflectionClass($parent->getName());
    }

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
     * @param class-string<T> $annotationName
     * @param int             $flags          Optional flags (e.g., ReflectionAttribute::IS_INSTANCEOF)
     *
     * @return T|null
     *
     * @template T of object
     */
    public function getAnnotation(string $annotationName, int $flags = ReflectionAttribute::IS_INSTANCEOF): object|null
    {
        $attributes = $this->getAttributes($annotationName, $flags);
        if (isset($attributes[0])) {
            return $attributes[0]->newInstance();
        }

        return null;
    }
}

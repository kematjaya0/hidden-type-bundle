<?php

namespace Kematjaya\HiddenTypeBundle\DataTransformer;

use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectRepository;
use Symfony\Component\Form\DataTransformerInterface;
use Symfony\Component\PropertyInfo\Extractor\ReflectionExtractor;
use Symfony\Component\PropertyInfo\PropertyInfoExtractor;

/**
 * @author Nur Hidayatullah <kematjaya0@gmail.com>
 *
 * @implements DataTransformerInterface<mixed, mixed>
 */
abstract class Transformer implements DataTransformerInterface
{
    /**
     * @param class-string $class
     */
    public function __construct(
        protected readonly ManagerRegistry $registry,
        protected readonly string $class,
        protected readonly string $property = 'id',
    ) {
        $this->validate();
    }

    /**
     * @return ObjectRepository<object>
     */
    protected function getRepository(): ObjectRepository
    {
        return $this->registry->getRepository($this->getClass());
    }

    /**
     * @return class-string
     */
    protected function getClass(): string
    {
        return $this->class;
    }

    protected function getProperty(): string
    {
        return $this->property;
    }

    protected function validate(): void
    {
        $propertyInfo = new PropertyInfoExtractor([new ReflectionExtractor()]);
        $properties = $propertyInfo->getProperties($this->class) ?? [];

        if (!\in_array($this->property, $properties, true)) {
            throw new \Exception(sprintf('property %s is missing in class %s', $this->property, $this->class));
        }
    }
}

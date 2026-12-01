<?php

namespace Kematjaya\HiddenTypeBundle\Tests;

use Doctrine\Persistence\ManagerRegistry;
use Kematjaya\HiddenTypeBundle\DependencyInjection\HiddenTypeExtension;
use Kematjaya\HiddenTypeBundle\HiddenTypeBundle;
use Kematjaya\HiddenTypeBundle\Type\HiddenDateTimeType;
use Kematjaya\HiddenTypeBundle\Type\HiddenEntityType;
use PHPUnit\Framework\TestCase;
use Symfony\Component\DependencyInjection\ContainerBuilder;
use Symfony\Component\Form\Exception\TransformationFailedException;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TypeTest extends TestCase
{
    public function testDateTimeTypeTransformsValues(): void
    {
        $type = new HiddenDateTimeType();
        $date = new \DateTimeImmutable('2026-01-02 03:04:05');

        self::assertSame('2026-01-02 03:04:05', $type->transform($date));
        self::assertInstanceOf(\DateTime::class, $type->reverseTransform('2026-01-02 03:04:05'));
        self::assertSame('hidden_datetime', $type->getName());
        $this->expectException(TransformationFailedException::class);
        $type->reverseTransform('not-a-date');
    }

    public function testEntityTypeOptionsAndBundleServices(): void
    {
        $type = new HiddenEntityType($this->createStub(ManagerRegistry::class));
        $resolver = new OptionsResolver();
        $type->configureOptions($resolver);
        $options = $resolver->resolve(['class' => \stdClass::class]);

        self::assertSame('id', $options['property']);
        self::assertSame('hidden_entity', $type->getName());
        self::assertSame(\Symfony\Component\Form\Extension\Core\Type\HiddenType::class, $type->getParent());

        $container = new ContainerBuilder();
        (new HiddenTypeBundle())->build($container);
        (new HiddenTypeExtension())->load([], $container);
        self::assertTrue($container->hasDefinition(HiddenEntityType::class));
    }
}

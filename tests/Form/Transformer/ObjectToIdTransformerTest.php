<?php

namespace Kematjaya\HiddenTypeBundle\Tests\Form\Transformer;

use Doctrine\Persistence\ManagerRegistry;
use Doctrine\Persistence\ObjectRepository;
use Kematjaya\HiddenTypeBundle\DataTransformer\ObjectToIdTransformer;
use Kematjaya\HiddenTypeBundle\Tests\Model\ObjectTest;
use PHPUnit\Framework\TestCase;

class ObjectToIdTransformerTest extends TestCase
{
    private function transformer(?ObjectTest $result = null): ObjectToIdTransformer
    {
        $repository = $this->createStub(ObjectRepository::class);
        $repository->method('findOneBy')->willReturn($result);
        $registry = $this->createStub(ManagerRegistry::class);
        $registry->method('getRepository')->willReturn($repository);

        return new ObjectToIdTransformer($registry, ObjectTest::class, 'name');
    }

    public function testTransformsAndReverseTransforms(): void
    {
        $object = (new ObjectTest())->setName('test');
        $transformer = $this->transformer($object);

        self::assertSame('test', $transformer->transform($object));
        self::assertSame($object, $transformer->reverseTransform('test'));
        self::assertNull($transformer->transform(null));
        self::assertNull($transformer->transform(new \stdClass()));
        self::assertNull($transformer->reverseTransform(null));
    }

    public function testRejectsUnknownEntityAndProperty(): void
    {
        $this->expectException(\Exception::class);
        $this->transformer()->reverseTransform('missing');
    }

    public function testRejectsMissingProperty(): void
    {
        $registry = $this->createStub(ManagerRegistry::class);
        $this->expectException(\Exception::class);
        new ObjectToIdTransformer($registry, ObjectTest::class, 'id');
    }
}

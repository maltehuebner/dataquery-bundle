<?php declare(strict_types=1);

namespace MalteHuebner\DataQueryBundle\Tests\Parameter;

use MalteHuebner\DataQueryBundle\Parameter\AbstractParameter;
use MalteHuebner\DataQueryBundle\Parameter\ParameterInterface;
use MalteHuebner\DataQueryBundle\Parameter\SizeParameter;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Validation;

class SizeParameterTest extends TestCase
{
    public function testImplementsParameterInterface(): void
    {
        $parameter = new SizeParameter();

        $this->assertInstanceOf(ParameterInterface::class, $parameter);
    }

    public function testExtendsAbstractParameter(): void
    {
        $parameter = new SizeParameter();

        $this->assertInstanceOf(AbstractParameter::class, $parameter);
    }

    public function testSetSize(): void
    {
        $parameter = new SizeParameter();
        $result = $parameter->setSize(25);

        $this->assertSame($parameter, $result);
    }

    public function testSetEntityFqcn(): void
    {
        $parameter = new SizeParameter();
        $result = $parameter->setEntityFqcn('App\\Entity\\Ride');

        $this->assertSame('App\\Entity\\Ride', $parameter->getEntityFqcn());
        $this->assertSame($parameter, $result);
    }

    public function testAddToElasticQuery(): void
    {
        $parameter = new SizeParameter();
        $parameter->setSize(50);

        $elasticQuery = new \Elastica\Query();
        $result = $parameter->addToElasticQuery($elasticQuery);

        $this->assertInstanceOf(\Elastica\Query::class, $result);
    }

    #[DataProvider('sizeProvider')]
    public function testSizeIsValidatedAgainstTheMaximum(int $size, ?int $maxSize, bool $valid): void
    {
        $parameter = (new SizeParameter())->setSize($size);

        if (null !== $maxSize) {
            $parameter->setMaxSize($maxSize);
        }

        $violations = Validation::createValidatorBuilder()->enableAttributeMapping()->getValidator()->validate($parameter);

        $this->assertSame($valid, 0 === count($violations));
    }

    /** @return iterable<string, array{int, ?int, bool}> */
    public static function sizeProvider(): iterable
    {
        yield 'default maximum' => [10000, null, true];
        yield 'above the default maximum' => [10001, null, false];
        yield 'configured maximum' => [500, 500, true];
        yield 'above the configured maximum' => [501, 500, false];
        yield 'configured above the default' => [20000, 20000, true];
        yield 'zero' => [0, null, false];
        yield 'negative' => [-1, null, false];
    }
}

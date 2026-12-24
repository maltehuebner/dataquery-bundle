<?php declare(strict_types=1);

namespace MalteHuebner\DataQueryBundle\Tests\Factory\ParameterFactory;

use Doctrine\Persistence\ManagerRegistry;
use MalteHuebner\DataQueryBundle\Factory\ParameterFactory\ParameterFactory;
use MalteHuebner\DataQueryBundle\Factory\ValueAssigner\ValueAssigner;
use MalteHuebner\DataQueryBundle\FieldList\ParameterFieldList\ParameterFieldListFactory;
use MalteHuebner\DataQueryBundle\Manager\ParameterManagerInterface;
use MalteHuebner\DataQueryBundle\Parameter\SizeParameter;
use MalteHuebner\DataQueryBundle\RequestParameterList\RequestParameterList;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Validator\Validation;

class MaxSizeIntegrationTest extends TestCase
{
    public function testTheConfiguredMaximumIsAppliedToTheRequestedSize(): void
    {
        $this->assertCount(1, $this->createParameters('500', 500));
        $this->assertCount(0, $this->createParameters('501', 500));
        $this->assertCount(1, $this->createParameters('10000', SizeParameter::DEFAULT_MAX_SIZE));
    }

    /** @return array<mixed> */
    private function createParameters(string $size, int $maxSize): array
    {
        $parameterManager = $this->createStub(ParameterManagerInterface::class);
        $parameterManager->method('getParameterList')->willReturn([new SizeParameter()]);

        $factory = new ParameterFactory(
            $parameterManager,
            new ValueAssigner($this->createStub(ManagerRegistry::class)),
            Validation::createValidatorBuilder()->enableAttributeMapping()->getValidator(),
            new ParameterFieldListFactory(),
            $maxSize
        );

        return $factory->setEntityFqcn('App\\Entity\\Ride')->createFromList((new RequestParameterList())->add('size', $size));
    }
}

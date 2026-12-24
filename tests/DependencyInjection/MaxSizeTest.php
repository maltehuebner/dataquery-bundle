<?php declare(strict_types=1);

namespace MalteHuebner\DataQueryBundle\Tests\DependencyInjection;

use MalteHuebner\DataQueryBundle\DependencyInjection\MalteHuebnerDataQueryExtension;
use MalteHuebner\DataQueryBundle\Factory\ParameterFactory\ParameterFactory;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Config\Definition\Exception\InvalidConfigurationException;
use Symfony\Component\DependencyInjection\ContainerBuilder;

class MaxSizeTest extends TestCase
{
    /** @param array<array<string, mixed>> $configs */
    #[DataProvider('configProvider')]
    public function testMaxSizeReachesTheParameterFactory(array $configs, int $expected): void
    {
        $container = new ContainerBuilder();
        (new MalteHuebnerDataQueryExtension())->load($configs, $container);

        $argument = $container->getDefinition(ParameterFactory::class)->getArgument('$maxSize');

        $this->assertSame($expected, $container->getParameterBag()->resolveValue($argument));
    }

    /** @return iterable<string, array{array<array<string, mixed>>, int}> */
    public static function configProvider(): iterable
    {
        yield 'without configuration nothing changes' => [[], 10000];
        yield 'configured' => [[['max_size' => 500]], 500];
    }

    public function testRejectsAMaximumBelowOne(): void
    {
        $this->expectException(InvalidConfigurationException::class);

        (new MalteHuebnerDataQueryExtension())->load([['max_size' => 0]], new ContainerBuilder());
    }
}

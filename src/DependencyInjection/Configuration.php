<?php declare(strict_types=1);

namespace MalteHuebner\DataQueryBundle\DependencyInjection;

use MalteHuebner\DataQueryBundle\Parameter\SizeParameter;
use Symfony\Component\Config\Definition\Builder\TreeBuilder;
use Symfony\Component\Config\Definition\ConfigurationInterface;

class Configuration implements ConfigurationInterface
{
    #[\Override]
    public function getConfigTreeBuilder(): TreeBuilder
    {
        // Alias des Bundles (siehe getAlias() in deiner Extension!)
        $treeBuilder = new TreeBuilder('malte_huebner_data_query');

        $rootNode = $treeBuilder->getRootNode();

        $rootNode
            ->children()
                ->integerNode('max_size')
                    ->info('Upper bound of the "size" parameter. Larger values are treated like any other invalid size.')
                    ->min(1)
                    ->defaultValue(SizeParameter::DEFAULT_MAX_SIZE)
                ->end()
            ->end()
        ;

        return $treeBuilder;
    }
}

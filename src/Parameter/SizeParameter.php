<?php declare(strict_types=1);

namespace MalteHuebner\DataQueryBundle\Parameter;

use MalteHuebner\DataQueryBundle\Attribute\ParameterAttribute as DataQuery;
use Doctrine\ORM\AbstractQuery as AbstractOrmQuery;
use Doctrine\ORM\QueryBuilder;
use Elastica\Query;
use Symfony\Component\Validator\Constraints as Constraints;

class SizeParameter extends AbstractParameter
{
    public const int DEFAULT_MAX_SIZE = 10000;

    #[Constraints\NotNull]
    #[Constraints\Type('int')]
    #[Constraints\GreaterThanOrEqual(1)]
    protected int $size;

    private int $maxSize = self::DEFAULT_MAX_SIZE;

    public function setMaxSize(int $maxSize): SizeParameter
    {
        $this->maxSize = $maxSize;

        return $this;
    }

    #[Constraints\IsTrue(message: 'The size exceeds the configured maximum.')]
    public function isWithinMaxSize(): bool
    {
        return !isset($this->size) || $this->size <= $this->maxSize;
    }

    #[DataQuery\RequiredParameter(parameterName: 'size')]
    public function setSize(int $size): SizeParameter
    {
        $this->size = $size;

        return $this;
    }

    public function getSize(): int
    {
        return $this->size;
    }

    #[\Override]
    public function addToElasticQuery(Query $query): Query
    {
        return $query->setSize($this->size);
    }

    #[\Override]
    public function addToOrmQuery(QueryBuilder $queryBuilder): AbstractOrmQuery
    {
        $queryBuilder->setMaxResults($this->size);

        return $queryBuilder->getQuery();
    }
}

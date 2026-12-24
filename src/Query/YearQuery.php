<?php declare(strict_types=1);

namespace MalteHuebner\DataQueryBundle\Query;

use Doctrine\ORM\QueryBuilder;
use MalteHuebner\DataQueryBundle\Attribute\QueryAttribute as DataQuery;
use MalteHuebner\DataQueryBundle\Exception\InvalidParameterValueException;
use App\Criticalmass\Util\DateTimeUtil;
use Symfony\Component\Validator\Constraints as Constraints;

#[DataQuery\RequiredEntityProperty(propertyName: 'dateTime', propertyType: 'DateTime')]
class YearQuery extends AbstractDateTimeQuery implements ElasticQueryInterface, OrmQueryInterface
{
    /** Darüber liest PHP die Jahreszahl als anderes Datum oder gar nicht. */
    public const int MAX_YEAR = 9999;

    #[Constraints\NotNull]
    #[Constraints\Type('int')]
    #[Constraints\GreaterThanOrEqual(1990)]
    protected ?int $year = null;

    #[DataQuery\RequiredQueryParameter(parameterName: 'year')]
    public function setYear(int $year): YearQuery
    {
        InvalidParameterValueException::assertRange('year', $year, self::MAX_YEAR);

        $this->year = $year;

        return $this;
    }

    #[\Override]
    public function createElasticQuery(): \Elastica\Query\AbstractQuery
    {
        $fromDateTime = DateTimeUtil::getYearStartDateTime($this->toDateTime());
        $untilDateTime = DateTimeUtil::getYearEndDateTime($this->toDateTime());

        $dateTimeQuery = new \Elastica\Query\Range($this->propertyName, [
            'gte' => $fromDateTime->format($this->dateTimePattern),
            'lte' => $untilDateTime->format($this->dateTimePattern),
            'format' => $this->dateTimeFormat,
        ]);

        return $dateTimeQuery;
    }

    protected function toDateTime(): \DateTime
    {
        return new \DateTime(sprintf('%d-01-01 00:00:00', $this->year));
    }

    #[\Override]
    public function isOverridenBy(): array
    {
        return [
            MonthQuery::class,
            DateQuery::class,
        ];
    }

    public function createOrmQuery(QueryBuilder $queryBuilder): QueryBuilder
    {
        $alias = $queryBuilder->getRootAliases()[0];
        $expr = $queryBuilder->expr();

        $fromDateTime = DateTimeUtil::getYearStartDateTime($this->toDateTime());
        $untilDateTime = DateTimeUtil::getYearEndDateTime($this->toDateTime());

        $queryBuilder
            ->andWhere($expr->between(
                sprintf('%s.%s', $alias, $this->propertyName),
                ':fromDateTime',
                ':untilDateTime'
            ))
            ->setParameter('fromDateTime', $fromDateTime)
            ->setParameter('untilDateTime', $untilDateTime);

        return $queryBuilder;
    }
}

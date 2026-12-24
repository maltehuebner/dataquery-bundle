<?php declare(strict_types=1);

namespace MalteHuebner\DataQueryBundle\Tests\Query;

use MalteHuebner\DataQueryBundle\Exception\InvalidParameterValueException;
use MalteHuebner\DataQueryBundle\Query\AbstractDateTimeQuery;
use MalteHuebner\DataQueryBundle\Query\DateQuery;
use MalteHuebner\DataQueryBundle\Query\FromDateTimeQuery;
use MalteHuebner\DataQueryBundle\Query\UntilDateTimeQuery;
use MalteHuebner\DataQueryBundle\Query\YearQuery;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class DateTimeRangeTest extends TestCase
{
    /** @return iterable<string, array{callable(): mixed}> */
    public static function outOfRangeProvider(): iterable
    {
        yield 'year' => [fn () => (new YearQuery())->setYear(10000)];
        yield 'year of a date query' => [fn () => (new DateQuery())->setYear(2147483647)];
        yield 'fromDateTime above' => [fn () => (new FromDateTimeQuery())->setFromDateTime(AbstractDateTimeQuery::MAX_TIMESTAMP + 1)];
        yield 'fromDateTime below' => [fn () => (new FromDateTimeQuery())->setFromDateTime(AbstractDateTimeQuery::MIN_TIMESTAMP - 1)];
        yield 'untilDateTime above' => [fn () => (new UntilDateTimeQuery())->setUntilDateTime(AbstractDateTimeQuery::MAX_TIMESTAMP + 1)];
        yield 'untilDateTime below' => [fn () => (new UntilDateTimeQuery())->setUntilDateTime(AbstractDateTimeQuery::MIN_TIMESTAMP - 1)];
    }

    #[DataProvider('outOfRangeProvider')]
    public function testRejectsValuesOutOfRange(callable $assign): void
    {
        $this->expectException(InvalidParameterValueException::class);

        $assign();
    }

    public function testTheLimitsCoverTheYears1To9999(): void
    {
        $this->assertSame('0001-01-01 00:00:00', gmdate('Y-m-d H:i:s', AbstractDateTimeQuery::MIN_TIMESTAMP));
        $this->assertSame('9999-12-31 23:59:59', gmdate('Y-m-d H:i:s', AbstractDateTimeQuery::MAX_TIMESTAMP));
    }
}

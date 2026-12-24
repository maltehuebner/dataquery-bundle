<?php declare(strict_types=1);

namespace MalteHuebner\DataQueryBundle\Query;

use Symfony\Component\Validator\Constraints as Constraints;

abstract class AbstractDateTimeQuery extends AbstractQuery implements DateTimeQueryInterface
{
    /** 0001-01-01 00:00:00 UTC */
    public const int MIN_TIMESTAMP = -62_135_596_800;

    /** 9999-12-31 23:59:59 UTC */
    public const int MAX_TIMESTAMP = 253_402_300_799;

    #[Constraints\NotNull]
    #[Constraints\Type("string")]
    protected string $dateTimePattern;

    #[Constraints\NotNull]
    #[Constraints\Type("string")]
    protected string $dateTimeFormat;

    #[Constraints\NotNull]
    #[Constraints\Type("string")]
    protected string $propertyName;

    #[\Override]
    public function setDateTimePattern(string $dateTimePattern): DateTimeQueryInterface
    {
        $this->dateTimePattern = $dateTimePattern;

        return $this;
    }

    #[\Override]
    public function setDateTimeFormat(string $dateTimeFormat): DateTimeQueryInterface
    {
        $this->dateTimeFormat = $dateTimeFormat;

        return $this;
    }

    #[\Override]
    public function setPropertyName(string $propertyName): DateTimeQueryInterface
    {
        $this->propertyName = $propertyName;

        return $this;
    }
}

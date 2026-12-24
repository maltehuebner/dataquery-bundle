<?php declare(strict_types=1);

namespace MalteHuebner\DataQueryBundle\Tests\Parameter;

use MalteHuebner\DataQueryBundle\Exception\InvalidParameterValueException;
use MalteHuebner\DataQueryBundle\Parameter\FromParameter;
use MalteHuebner\DataQueryBundle\Parameter\PageParameter;
use PHPUnit\Framework\TestCase;

class PageParameterTest extends TestCase
{
    public function testAcceptsPagesUpToTheMaximum(): void
    {
        $parameter = (new PageParameter())->setPage(PageParameter::MAX_PAGE);

        $this->assertSame(PageParameter::MAX_PAGE, $parameter->getPage());
    }

    public function testRejectsPagesBeyondTheMaximumAsBadRequest(): void
    {
        try {
            (new PageParameter())->setPage(PageParameter::MAX_PAGE + 1);
            $this->fail('An exception was expected.');
        } catch (InvalidParameterValueException $exception) {
            $this->assertSame(400, $exception->getStatusCode());
            $this->assertStringContainsString('"page"', $exception->getMessage());
        }
    }

    public function testRejectsOffsetsBeyondTheMaximum(): void
    {
        $this->expectException(InvalidParameterValueException::class);

        (new FromParameter())->setFrom(FromParameter::MAX_FROM + 1);
    }
}

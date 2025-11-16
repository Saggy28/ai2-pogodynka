<?php

namespace App\Tests\Entity;

use App\Entity\Measurement;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class MeasurementTest extends TestCase
{
    #[DataProvider('dataGetFahrenheit')]
    public function testGetFahrenheit(string $celsius, string $expectedFahrenheit): void
    {
        $m = new Measurement();
        $m->setCelsius((float)$celsius);

        $this->assertSame((float)$expectedFahrenheit, $m->getFahrenheit());
    }

    public static function dataGetFahrenheit(): array
    {
        return [
            ['0', '32'],
            ['-100', '-148'],
            ['100', '212'],
            ['1', '33.8'],
            ['2.8', '37.04'],
            ['0.5', '32.9'],
            ['-40', '-40'],
            ['37', '98.6'],
            ['20', '68'],
            ['-10', '14'],
        ];
    }
}

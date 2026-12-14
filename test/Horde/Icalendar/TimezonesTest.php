<?php

namespace Horde\Icalendar\Test\Unnamespaced;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Horde_Icalendar;
use Horde_Date;

#[CoversNothing]
class TimezonesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        date_default_timezone_set('UTC');
    }

    #[DataProvider('timezones')]
    public function testFile($file)
    {
        $result = '';
        $ical = new Horde_Icalendar();
        $ical->parsevCalendar(file_get_contents($file));
        foreach ($ical->getComponents() as $component) {
            if ($component->getType() != 'vEvent') {
                continue;
            }
            $date = $component->getAttribute('DTSTART');
            if (is_array($date)) {
                continue;
            }
            $result .= str_replace("\r", '', $component->getAttribute('SUMMARY')) . "\n";
            $d = new Horde_Date($date);
            $result .= $d->format('H:i') . "\n";
        }
        $this->assertStringEqualsFile(
            __DIR__ . '/fixtures/vTimezone/' . basename($file, 'ics') . 'txt',
            $result,
            'Failed parsing file ' . basename($file)
        );
    }

    public static function timezones(): array
    {
        return array_map(
            function ($a) {
                return [$a];
            },
            glob(__DIR__ . '/fixtures/vTimezone/*.ics')
        );
    }
}

<?php

declare(strict_types=1);

namespace Horde\Icalendar\Test\Unit;

use Horde_Icalendar;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Horde_Icalendar::class)]
class LegacyRecurrenceDateTest extends TestCase
{
    public function testExportParsedRecurrenceDates(): void
    {
        $calendar = new Horde_Icalendar();
        $calendar->parsevCalendar(implode("\r\n", [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'PRODID:-//Test//EN',
            'BEGIN:VTIMEZONE',
            'TZID:Europe/Berlin',
            'BEGIN:STANDARD',
            'TZOFFSETFROM:+005328',
            'TZOFFSETTO:+0100',
            'DTSTART:18930401T000000',
            'RDATE:18930401T000000,19161001T010000',
            'END:STANDARD',
            'END:VTIMEZONE',
            'BEGIN:VEVENT',
            'UID:recurrence-test',
            'DTSTART;VALUE=DATE:20261201',
            'EXDATE;VALUE=DATE:20261208,20261215',
            'RDATE:20261210T135523Z',
            'END:VEVENT',
            'END:VCALENDAR',
            '',
        ]));

        $output = $calendar->exportvCalendar();
        $this->assertStringContainsString('RDATE:18930401T000000,19161001T010000', $output);
        $this->assertStringContainsString('EXDATE;VALUE=DATE:20261208,20261215', $output);
        $this->assertStringContainsString('RDATE:20261210T135523Z', $output);
    }
}

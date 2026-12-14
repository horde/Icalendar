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

    public function testExportManuallySuppliedRecurrenceDateList(): void
    {
        $calendar = new Horde_Icalendar();
        $calendar->parsevCalendar(implode("\r\n", [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'BEGIN:VEVENT',
            'UID:manual-recurrence-test',
            'END:VEVENT',
            'END:VCALENDAR',
            '',
        ]));

        $calendar->getComponent(0)->setAttribute('RDATE', [
            ['year' => 2026, 'month' => 12, 'mday' => 10, 'hour' => 13, 'min' => 55, 'sec' => 23],
            ['year' => 2026, 'month' => 12, 'mday' => 11, 'hour' => 9, 'min' => 30, 'sec' => 0],
        ]);

        $this->assertStringContainsString(
            'RDATE:20261210T135523Z,20261211T093000Z',
            $calendar->exportvCalendar()
        );
    }

    public function testExportTzidRecurrenceDatesAcrossServerTimezoneGap(): void
    {
        $originalTimezone = date_default_timezone_get();
        date_default_timezone_set('America/Denver');

        try {
            $calendar = new Horde_Icalendar();
            $calendar->parsevCalendar(implode("\r\n", [
                'BEGIN:VCALENDAR',
                'VERSION:2.0',
                'BEGIN:VEVENT',
                'UID:tzid-recurrence-test',
                'RDATE;TZID=America/Denver:20260308T023000',
                'EXDATE;TZID=America/Denver:20260308T023000',
                'END:VEVENT',
                'END:VCALENDAR',
                '',
            ]));

            $output = $calendar->exportvCalendar();
            $this->assertStringContainsString(
                'RDATE;TZID=America/Denver:20260308T023000',
                $output
            );
            $this->assertStringContainsString(
                'EXDATE;TZID=America/Denver:20260308T023000',
                $output
            );
        } finally {
            date_default_timezone_set($originalTimezone);
        }
    }

    public function testExportPeriodRecurrenceDates(): void
    {
        $calendar = new Horde_Icalendar();
        $calendar->parsevCalendar(implode("\r\n", [
            'BEGIN:VCALENDAR',
            'VERSION:2.0',
            'BEGIN:VEVENT',
            'UID:period-recurrence-test',
            'RDATE;VALUE=PERIOD:20261210T135523Z/PT1H,20261211T090000Z/20261211T100000Z',
            'END:VEVENT',
            'END:VCALENDAR',
            '',
        ]));

        $this->assertStringContainsString(
            'RDATE;VALUE=PERIOD:20261210T135523Z/PT1H,20261211T090000Z/20261211T100000Z',
            $calendar->exportvCalendar()
        );
    }
}

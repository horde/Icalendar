<?php

namespace Horde\Icalendar\Test\Unnamespaced;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;
use Horde_Icalendar;

#[CoversNothing]
class CharsetTest extends TestCase
{
    public function testFiles()
    {
        $test_files = glob(__DIR__ . '/fixtures/charset*.ics');
        foreach ($test_files as $file) {
            $ical = new Horde_Icalendar();
            $ical->parsevCalendar(file_get_contents($file));
            $this->assertEquals(
                'möchen',
                $ical->getComponent(0)->getAttribute('SUMMARY')
            );
        }
    }
}

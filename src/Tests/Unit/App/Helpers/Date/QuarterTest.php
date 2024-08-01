<?php

namespace MrJohnMain\Nina\Tests\Unit\Helpers\Date;

use Carbon\Carbon;
use MrJohnMain\Nina\Tests\TestCase;
use MrJohnMain\Nina\Helpers\Date;

class QuarterTest extends TestCase
{
    protected $date_1;
    protected $date_2;
    protected $date_3;
    protected $date_4;

    protected function setUp(): void {

        $this->date_1 = Carbon::createFromDate(2019, 2, 15);
        $this->date_2 = Carbon::createFromDate(2019, 4, 15);
        $this->date_3 = Carbon::createFromDate(2019, 7, 15);
        $this->date_4 = Carbon::createFromDate(2019, 11, 15);

        parent::setUp();
    }

    /**
     * Test quarters for year
     *
     * @return void
     */
    public function testQuarterStartForYear()
    {
        $this->assertEquals('2020-01-01', Date::quarterStartForYear(2020, 1)->format('Y-m-d'));
        $this->assertEquals('2020-04-01', Date::quarterStartForYear(2020, 1, 2)->format('Y-m-d'));
        $this->assertEquals('2020-07-01', Date::quarterStartForYear(2020, 1, 3)->format('Y-m-d'));
        $this->assertEquals('2020-10-01', Date::quarterStartForYear(2020, 1, 4)->format('Y-m-d'));

        $this->assertEquals('2020-04-01', Date::quarterStartForYear(2020, 4)->format('Y-m-d'));
        $this->assertEquals('2020-07-01', Date::quarterStartForYear(2020, 4, 2)->format('Y-m-d'));
        $this->assertEquals('2020-10-01', Date::quarterStartForYear(2020, 4, 3)->format('Y-m-d'));
        $this->assertEquals('2021-01-01', Date::quarterStartForYear(2020, 4, 4)->format('Y-m-d'));
    }

    /**
     * Test start of quarter
     *
     * @return void
     */
    public function testStartOfQuarter()
    {
        $this->assertEquals('2019-01-01', Date::startOfQuarter($this->date_1, 1)->format('Y-m-d'));
        $this->assertEquals('2019-04-01', Date::startOfQuarter($this->date_2, 1)->format('Y-m-d'));
        $this->assertEquals('2019-07-01', Date::startOfQuarter($this->date_3, 1)->format('Y-m-d'));
        $this->assertEquals('2019-10-01', Date::startOfQuarter($this->date_4, 1)->format('Y-m-d'));

        $this->assertEquals('2019-02-01', Date::startOfQuarter($this->date_1, 2)->format('Y-m-d'));
        $this->assertEquals('2019-02-01', Date::startOfQuarter($this->date_2, 2)->format('Y-m-d'));
        $this->assertEquals('2019-05-01', Date::startOfQuarter($this->date_3, 2)->format('Y-m-d'));
        $this->assertEquals('2019-11-01', Date::startOfQuarter($this->date_4, 2)->format('Y-m-d'));
    }

    /**
     * Test end of quarter
     *
     * @return void
     */
    public function testEndOfQuarter()
    {
        $this->assertEquals('2019-03-31', Date::endOfQuarter($this->date_1, 1)->format('Y-m-d'));
        $this->assertEquals('2019-06-30', Date::endOfQuarter($this->date_2, 1)->format('Y-m-d'));
        $this->assertEquals('2019-09-30', Date::endOfQuarter($this->date_3, 1)->format('Y-m-d'));
        $this->assertEquals('2019-12-31', Date::endOfQuarter($this->date_4, 1)->format('Y-m-d'));

        $this->assertEquals('2019-04-30', Date::endOfQuarter($this->date_1, 2)->format('Y-m-d'));
        $this->assertEquals('2019-04-30', Date::endOfQuarter($this->date_2, 2)->format('Y-m-d'));
        $this->assertEquals('2019-07-31', Date::endOfQuarter($this->date_3, 2)->format('Y-m-d'));
        $this->assertEquals('2020-01-31', Date::endOfQuarter($this->date_4, 2)->format('Y-m-d'));
    }

    /**
     * Test quarters for dates
     *
     * @return void
     */
    public function testQuarterForDate()
    {
        $this->assertEquals('Q1 2019', Date::quarterForDate($this->date_1, 1));
        $this->assertEquals('Q2 2019', Date::quarterForDate($this->date_2, 1));
        $this->assertEquals('Q3 2019', Date::quarterForDate($this->date_3, 1));
        $this->assertEquals('Q4 2019', Date::quarterForDate($this->date_4, 1));

        $this->assertEquals('Q4 2018', Date::quarterForDate($this->date_1, 4));
        $this->assertEquals('Q1 2019', Date::quarterForDate($this->date_2, 4));
        $this->assertEquals('Q2 2019', Date::quarterForDate($this->date_3, 4));
        $this->assertEquals('Q3 2019', Date::quarterForDate($this->date_4, 4));
    }
}

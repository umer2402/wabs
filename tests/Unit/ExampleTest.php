<?php

namespace Tests\Unit;

use App\Services\PhoneNumberService;
use PHPUnit\Framework\TestCase;

class ExampleTest extends TestCase
{
    public function test_pakistan_numbers_are_normalized_for_whatsapp_links(): void
    {
        $service = new PhoneNumberService();

        $this->assertSame('923001234567', $service->normalize('03001234567'));
        $this->assertSame('923001234567', $service->normalize('923001234567'));
        $this->assertSame('923001234567', $service->normalize('+923001234567'));
        $this->assertStringContainsString('https://wa.me/923001234567', $service->toWaMeLink('03001234567', 'Hello'));
    }
}

<?php

namespace Tests\Unit;

use App\Support\TrustedHostPattern;
use PHPUnit\Framework\TestCase;

class TrustedHostPatternTest extends TestCase
{
    public function test_host_biasa_di_anchor_dan_di_escape(): void
    {
        $this->assertSame(['^lostfound\.example\.ac\.id$'], TrustedHostPattern::fromCommaSeparated('lostfound.example.ac.id'));
        $this->assertSame(['^127\.0\.0\.1$'], TrustedHostPattern::fromCommaSeparated('127.0.0.1'));
    }

    public function test_wildcard_subdomain_didukung(): void
    {
        $this->assertSame(['^(.+\.)?example\.ac\.id$'], TrustedHostPattern::fromCommaSeparated('*.example.ac.id'));
    }

    public function test_spasi_kosong_diabaikan(): void
    {
        $this->assertSame([], TrustedHostPattern::fromCommaSeparated(' , '));
    }
}

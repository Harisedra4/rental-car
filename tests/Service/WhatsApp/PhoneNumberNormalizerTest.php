<?php

namespace App\Tests\Service\WhatsApp;

use App\Service\WhatsApp\PhoneNumberNormalizer;
use PHPUnit\Framework\TestCase;

class PhoneNumberNormalizerTest extends TestCase
{
    public function testNormalizeAddsPlus230WhenMissing(): void
    {
        $normalizer = new PhoneNumberNormalizer();

        $this->assertSame('+230123456', $normalizer->normalize('230123456'));
        $this->assertSame('+230123456', $normalizer->normalize('123456'));
    }

    public function testNormalizeKeepsPlusWhenPresent(): void
    {
        $normalizer = new PhoneNumberNormalizer();

        $this->assertSame('+230123456', $normalizer->normalize('+230 123 456'));
    }

    public function testNormalizeStripsNonDigitsExceptPlus(): void
    {
        $normalizer = new PhoneNumberNormalizer();

        $this->assertSame('+230123456', $normalizer->normalize('--230-123 456abc'));
    }
}


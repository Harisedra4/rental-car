<?php

namespace App\Tests\Service\WhatsApp;

use App\Service\WhatsApp\Exception\InvalidPhoneNumberException;
use App\Service\WhatsApp\Sender\WhatsAppSenderInterface;
use App\Service\WhatsApp\Sender\WhatsAppSenderResolver;
use App\Service\WhatsApp\Sender\WhatsAppTransportException;
use PHPUnit\Framework\TestCase;
use Psr\Log\LoggerInterface;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBag;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;

class WhatsAppSenderResolverTest extends TestCase
{
    private function createParameterBag(array $params): ParameterBagInterface
    {
        return new ParameterBag($params);
    }

    public function testFallbackIsUsedOnTransportFailure(): void
    {
        $logger = $this->createMock(LoggerInterface::class);

        $primary = new class implements WhatsAppSenderInterface {
            public bool $configured = true;
            public int $sendCalls = 0;

            public function getProviderName(): string
            {
                return 'twilio';
            }

            public function isConfigured(): bool
            {
                return $this->configured;
            }

            public function send(string $toPhoneE164, string $message): void
            {
                $this->sendCalls++;
                throw new WhatsAppTransportException('twilio down');
            }
        };

        $fallback = new class implements WhatsAppSenderInterface {
            public bool $configured = true;
            public int $sendCalls = 0;

            public function getProviderName(): string
            {
                return 'wasender';
            }

            public function isConfigured(): bool
            {
                return $this->configured;
            }

            public function send(string $toPhoneE164, string $message): void
            {
                $this->sendCalls++;
            }
        };

        $parameterBag = $this->createParameterBag([
            'whatsapp.provider' => 'twilio',
            'whatsapp.fallback_enabled' => true,
            'whatsapp.fallback_provider' => 'wasender',
        ]);

        $resolver = new WhatsAppSenderResolver([$primary, $fallback], $parameterBag, $logger);
        $resolver->send('+230123456', 'hello');

        $this->assertSame(1, $primary->sendCalls);
        $this->assertSame(1, $fallback->sendCalls);
    }

    public function testInvalidPhoneDoesNotFallback(): void
    {
        $this->expectException(InvalidPhoneNumberException::class);

        $logger = $this->createMock(LoggerInterface::class);

        $primary = new class implements WhatsAppSenderInterface {
            public int $sendCalls = 0;

            public function getProviderName(): string
            {
                return 'twilio';
            }

            public function isConfigured(): bool
            {
                return true;
            }

            public function send(string $toPhoneE164, string $message): void
            {
                $this->sendCalls++;
                throw new InvalidPhoneNumberException('invalid', 0);
            }
        };

        $fallback = new class implements WhatsAppSenderInterface {
            public int $sendCalls = 0;

            public function getProviderName(): string
            {
                return 'wasender';
            }

            public function isConfigured(): bool
            {
                return true;
            }

            public function send(string $toPhoneE164, string $message): void
            {
                $this->sendCalls++;
            }
        };

        $parameterBag = $this->createParameterBag([
            'whatsapp.provider' => 'twilio',
            'whatsapp.fallback_enabled' => true,
            'whatsapp.fallback_provider' => 'wasender',
        ]);

        $resolver = new WhatsAppSenderResolver([$primary, $fallback], $parameterBag, $logger);
        $resolver->send('+230123456', 'hello');

        // Le fallback ne doit pas être appelé: assertion implicite via l'exception.
        $this->assertSame(1, $primary->sendCalls);
        $this->assertSame(0, $fallback->sendCalls);
    }

    public function testIsConfiguredTrueWhenFallbackOnlyConfigured(): void
    {
        $logger = $this->createMock(LoggerInterface::class);

        $primary = new class implements WhatsAppSenderInterface {
            public function getProviderName(): string
            {
                return 'twilio';
            }

            public function isConfigured(): bool
            {
                return false;
            }

            public function send(string $toPhoneE164, string $message): void
            {
                throw new \LogicException('Should not be called');
            }
        };

        $fallback = new class implements WhatsAppSenderInterface {
            public function getProviderName(): string
            {
                return 'wasender';
            }

            public function isConfigured(): bool
            {
                return true;
            }

            public function send(string $toPhoneE164, string $message): void
            {
                // noop
            }
        };

        $parameterBag = $this->createParameterBag([
            'whatsapp.provider' => 'twilio',
            'whatsapp.fallback_enabled' => true,
            'whatsapp.fallback_provider' => 'wasender',
        ]);

        $resolver = new WhatsAppSenderResolver([$primary, $fallback], $parameterBag, $logger);
        $this->assertTrue($resolver->isConfigured());
    }
}


<?php

namespace App\Service\Pdf;

use Symfony\Component\Cache\Adapter\FilesystemAdapter;
use Symfony\Contracts\Cache\ItemInterface;

/**
 * Service to generate and validate temporary tokens for PDF generation
 */
class PdfTokenService
{
    private const TOKEN_LIFETIME = 60; // 60 seconds
    private const TOKEN_PREFIX = 'pdf_token_';

    /**
     * @var FilesystemAdapter
     */
    private $cache;

    public function __construct()
    {
        $this->cache = new FilesystemAdapter('pdf_tokens', self::TOKEN_LIFETIME);
    }

    /**
     * Generate a temporary token for PDF access
     *
     * @param string $bookingRef The booking reference
     * @return string The generated token
     */
    public function generateToken(string $bookingRef): string
    {
        $token = bin2hex(random_bytes(32));

        $this->cache->get(
            self::TOKEN_PREFIX . $token,
            function (ItemInterface $item) use ($bookingRef) {
                $item->expiresAfter(self::TOKEN_LIFETIME);
                return $bookingRef;
            }
        );

        return $token;
    }

    /**
     * Validate a token and return the associated booking reference
     *
     * @param string $token The token to validate
     * @return string|null The booking reference if valid, null otherwise
     */
    public function validateToken(string $token): ?string
    {
        $cacheKey = self::TOKEN_PREFIX . $token;

        if (!$this->cache->hasItem($cacheKey)) {
            return null;
        }

        $item = $this->cache->getItem($cacheKey);

        if (!$item->isHit()) {
            return null;
        }

        $bookingRef = $item->get();

        // Delete token after use (single-use token)
        $this->cache->deleteItem($cacheKey);

        return $bookingRef;
    }

    /**
     * Clean up expired tokens
     */
    public function cleanup(): void
    {
        $this->cache->clear();
    }
}
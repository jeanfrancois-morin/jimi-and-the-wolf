<?php

declare(strict_types=1);

namespace App\Identity\Infrastructure\Security;

use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Symfony\Component\HttpFoundation\RateLimiter\AbstractRequestRateLimiter;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\RateLimiter\LimiterInterface;
use Symfony\Component\RateLimiter\RateLimiterFactoryInterface;
use Symfony\Component\Security\Http\SecurityRequestAttributes;

/**
 * Login throttling of AD-7: one counter per client IP and one per identifier, each blocking on its own.
 *
 * Symfony's default limiter counts per IP+identifier, so an identifier attacked from many
 * IPs would never be blocked. Here, 5 failures on one identifier block it, whatever the IP.
 * The limits (5 attempts per fixed 15 minute window) are set in config/packages/rate_limiter.yaml.
 */
final class LoginRateLimiter extends AbstractRequestRateLimiter
{
    public function __construct(
        #[Autowire(service: 'limiter.login_ip')]
        private readonly RateLimiterFactoryInterface $ipLimiterFactory,
        #[Autowire(service: 'limiter.login_identifier')]
        private readonly RateLimiterFactoryInterface $identifierLimiterFactory,
        #[Autowire('%kernel.secret%')]
        #[\SensitiveParameter]
        private readonly string $secret,
    ) {
    }

    /**
     * A successful login clears the identifier counter and gives back the attempt it took from
     * the IP counter: the IP counter bounds how many identifiers one client may try, so it survives.
     */
    public function reset(Request $request): void
    {
        $this->createIdentifierLimiter($request)->reset();
        $this->createIpLimiter($request)->consume(-1);
    }

    protected function getLimiters(Request $request): array
    {
        return [
            $this->createIpLimiter($request),
            $this->createIdentifierLimiter($request),
        ];
    }

    private function createIpLimiter(Request $request): LimiterInterface
    {
        return $this->ipLimiterFactory->create($this->hash('ip-'.self::clientNetwork($request)));
    }

    private function createIdentifierLimiter(Request $request): LimiterInterface
    {
        $identifier = $request->attributes->get(SecurityRequestAttributes::LAST_USERNAME, '');

        return $this->identifierLimiterFactory->create($this->hash('identifier-'.self::normalize(\is_string($identifier) ? $identifier : '')));
    }

    /**
     * Same folding as the stored identifier (lower case), so that "Jef" and "jef" share a counter.
     */
    private static function normalize(string $identifier): string
    {
        if (1 !== preg_match('//u', $identifier)) {
            return strtolower(trim($identifier));
        }

        return mb_strtolower(trim($identifier), 'UTF-8');
    }

    /**
     * IPv6 clients are counted by their /64 network, as a client commonly gets a whole /64.
     */
    private static function clientNetwork(Request $request): string
    {
        $ip = $request->getClientIp() ?? '';

        if (false === filter_var($ip, \FILTER_VALIDATE_IP, \FILTER_FLAG_IPV6)) {
            return $ip;
        }

        $packedIp = inet_pton($ip);
        if (false === $packedIp || str_starts_with($packedIp, "\0\0\0\0\0\0\0\0\0\0\xFF\xFF")) {
            return $ip;
        }

        return (inet_ntop(substr($packedIp, 0, 8).str_repeat("\0", 8)) ?: $ip).'/64';
    }

    /**
     * The cache keys never hold an IP or an identifier in clear.
     */
    private function hash(string $data): string
    {
        return strtr(substr(base64_encode(hash_hmac('sha256', $data, $this->secret, true)), 0, 16), '/+', '._');
    }
}

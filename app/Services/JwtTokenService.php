<?php

namespace App\Services;

use App\Models\User;
use DateTimeImmutable;
use DateTimeZone;
use Lcobucci\JWT\Configuration;
use Lcobucci\JWT\Signer\Hmac\Sha256;
use Lcobucci\JWT\Signer\Key\InMemory;
use Lcobucci\JWT\Token\RegisteredClaims;
use Lcobucci\JWT\Validation\Constraint\IssuedBy;
use Lcobucci\JWT\Validation\Constraint\PermittedFor;
use Lcobucci\JWT\Validation\Constraint\SignedWith;
use Lcobucci\JWT\Validation\Constraint\StrictValidAt;
use Psr\Clock\ClockInterface;
use Throwable;

class JwtTokenService
{
    public function issue(User $user): string
    {
        $now = new DateTimeImmutable('now', new DateTimeZone('UTC'));
        $configuration = $this->configuration();
        $token = $configuration->builder()
            ->issuedBy((string) config('jwt.issuer'))
            ->permittedFor((string) config('jwt.issuer'))
            ->identifiedBy(bin2hex(random_bytes(16)))
            ->issuedAt($now)
            ->canOnlyBeUsedAfter($now)
            ->expiresAt($now->modify('+'.config('jwt.ttl').' minutes'))
            ->relatedTo((string) $user->getAuthIdentifier())
            ->withClaim('email', $user->email)
            ->getToken($configuration->signer(), $configuration->signingKey());

        return $token->toString();
    }

    public function userFromToken(string $token): ?User
    {
        try {
            $configuration = $this->configuration();
            $parsed = $configuration->parser()->parse($token);
            $configuration->validator()->assert(
                $parsed,
                new SignedWith($configuration->signer(), $configuration->verificationKey()),
                new StrictValidAt($this->clock()),
                new IssuedBy((string) config('jwt.issuer')),
                new PermittedFor((string) config('jwt.issuer')),
            );

            return User::query()->find((int) $parsed->claims()->get(RegisteredClaims::SUBJECT));
        } catch (Throwable) {
            return null;
        }
    }

    private function configuration(): Configuration
    {
        return Configuration::forSymmetricSigner(
            new Sha256,
            InMemory::plainText((string) config('jwt.secret')),
        );
    }

    private function clock(): ClockInterface
    {
        return new class implements ClockInterface
        {
            public function now(): DateTimeImmutable
            {
                return new DateTimeImmutable('now', new DateTimeZone('UTC'));
            }
        };
    }
}

<?php

declare(strict_types=1);

namespace App\Tests\Unit\Identity\Infrastructure\Security;

use App\Identity\Domain\Permission;
use App\Identity\Domain\Role;
use App\Identity\Domain\User;
use App\Identity\Domain\UserId;
use App\Identity\Infrastructure\Security\BackOfficeVoter;
use App\Identity\Infrastructure\Security\SecurityUser;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Security\Core\Authentication\Token\NullToken;
use Symfony\Component\Security\Core\Authentication\Token\UsernamePasswordToken;
use Symfony\Component\Security\Core\Authorization\Voter\VoterInterface;

#[CoversClass(BackOfficeVoter::class)]
#[CoversClass(SecurityUser::class)]
final class BackOfficeVoterTest extends TestCase
{
    public function testGrantsTheBackOfficeToAnAuthor(): void
    {
        $user = SecurityUser::fromUser(User::registerAuthor(UserId::generate(), 'jef', 'hash', new \DateTimeImmutable()));
        $token = new UsernamePasswordToken($user, 'main', [Role::Author->value]);

        self::assertSame(VoterInterface::ACCESS_GRANTED, new BackOfficeVoter()->vote($token, null, [Permission::BACK_OFFICE]));
    }

    public function testDeniesTheBackOfficeToAnAnonymousVisitor(): void
    {
        self::assertSame(VoterInterface::ACCESS_DENIED, new BackOfficeVoter()->vote(new NullToken(), null, [Permission::BACK_OFFICE]));
    }

    public function testDeniesTheBackOfficeToAUserWithoutTheAuthorRole(): void
    {
        $user = SecurityUser::fromUser(User::registerAuthor(UserId::generate(), 'jef', 'hash', new \DateTimeImmutable()));
        $token = new UsernamePasswordToken($user, 'main', []);

        self::assertSame(VoterInterface::ACCESS_DENIED, new BackOfficeVoter()->vote($token, null, [Permission::BACK_OFFICE]));
    }

    public function testAbstainsOnOtherAttributes(): void
    {
        self::assertSame(VoterInterface::ACCESS_ABSTAIN, new BackOfficeVoter()->vote(new NullToken(), null, ['SOMETHING_ELSE']));
    }
}

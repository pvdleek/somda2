<?php
declare(strict_types=1);

namespace App\Tests\Helpers;

use App\Entity\User;
use App\Helpers\UserHelper;
use Doctrine\Persistence\ManagerRegistry;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\SecurityBundle\Security;

class UserHelperTest extends TestCase
{
    public function testResetForgetsTheUserOfThePreviousRequest(): void
    {
        $first_user = new User();
        $second_user = new User();
        $security = $this->createMock(Security::class);
        $security->method('getUser')->willReturnOnConsecutiveCalls($first_user, $second_user, null);
        $user_helper = new UserHelper($this->createMock(ManagerRegistry::class), $security);

        $this->assertSame($first_user, $user_helper->getUser());
        $user_helper->reset();
        $this->assertSame($second_user, $user_helper->getUser());
        $user_helper->reset();
        $this->assertNull($user_helper->getUser());
    }
}

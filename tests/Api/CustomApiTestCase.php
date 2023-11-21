<?php

namespace Thelia\Tests\Api;

use ApiPlatform\Symfony\Bundle\Test\ApiTestCase;
use ApiPlatform\Symfony\Bundle\Test\Client;
use Exception;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;
use PDO;
use Propel\Runtime\Propel;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Thelia\Core\PropelInitService;


class CustomApiTestCase extends ApiTestCase
{
    /**
     * @throws \Exception
     */
    protected static function getJwtManager(): JWTTokenManagerInterface
    {
        return static::getContainer()->get('lexik_jwt_authentication.jwt_manager');
    }

    /**
     * @throws \Exception
     */
    protected static function getPasswordHasher(): UserPasswordHasherInterface
    {
        return static::getContainer()->get(UserPasswordHasherInterface::class);
    }

    /**
     * @throws \Exception
     */
    protected function createAuthenticatedClient(UserInterface $user): Client
    {
        $token = $this->createTokenForUser($user);
        return static::createClient([], ['headers' => ['Authorization' => 'Bearer ' . $token]]);
    }

    /**
     * @throws \Exception
     */
    protected function createTokenForUser(UserInterface $user): string
    {
        return static::getJwtManager()->create($user);
    }

    /**
     * @throws \Exception
     */
    protected function hashPassword(PasswordAuthenticatedUserInterface $user, string $plainPassword): string
    {
        return static::getPasswordHasher()->hashPassword($user, $plainPassword);
    }

    protected static function getAdminUser(): UserInterface
    {
        return FactoryModelTest::createAdmin();
    }

    protected function setUp(): void
    {
        parent::setUp();

        $connection = Propel::getConnection();
        self::$connection = $connection->getWrappedConnection();
        $this->resetDatabase();
    }

    protected function tearDown(): void
    {
        $this->resetDatabase();
        parent::tearDown();
    }

    /**
     * @throws Exception
     */
    protected function resetDatabase(): void
    {

        $con = Propel::getConnection('TheliaMain');
        $con->beginTransaction();

        try {
            $statement = $con->query("SHOW TABLES");
            $tables = $statement->fetchAll(PDO::FETCH_COLUMN);

            $con->exec('SET FOREIGN_KEY_CHECKS = 0');

            foreach ($tables as $table) {
                $con->exec("TRUNCATE TABLE `$table`");
            }
            $con->exec('SET FOREIGN_KEY_CHECKS = 1');

            $con->commit();
        } catch (Exception $e) {
            $con->rollBack();
            throw $e;
        }
    }

    /**
     * @return PropelInitService
     */
    protected function getMockPropelInitService()
    {
        return $this->createMock(PropelInitService::class);
    }
}

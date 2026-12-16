<?php

declare(strict_types=1);

use Hachther\MeSombCodeIgniter\Client;
use MeSomb\Operation\CheckoutOperation;
use MeSomb\Operation\PaymentOperation;
use PHPUnit\Framework\TestCase;

final class MesombApiTest extends TestCase
{
    public function testClientExposesOfficialSdkOperations(): void
    {
        $client = new Client('fixture-application', 'fixture-access', 'fixture-secret');

        self::assertInstanceOf(PaymentOperation::class, $client->payments);
        self::assertInstanceOf(CheckoutOperation::class, $client->checkout);
    }

    public function testMissingCredentialsFailBeforeMakingARequest(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new Client('fixture-application', 'fixture-access', ' ');
    }
}

<?php

declare(strict_types=1);

namespace Hachther\MeSombCodeIgniter;

use InvalidArgumentException;
use MeSomb\Operation\CheckoutOperation;
use MeSomb\Operation\PaymentOperation;

final class Client
{
    public readonly PaymentOperation $payments;
    public readonly CheckoutOperation $checkout;

    public function __construct(string $applicationKey, string $accessKey, string $secretKey, string $language = 'en')
    {
        if (trim($applicationKey) === '' || trim($accessKey) === '' || trim($secretKey) === '') {
            throw new InvalidArgumentException('Configure the MeSomb application, access and secret keys.');
        }

        $this->payments = new PaymentOperation($applicationKey, $accessKey, $secretKey, $language);
        $this->checkout = new CheckoutOperation($applicationKey, $accessKey, $secretKey, $language);
    }
}

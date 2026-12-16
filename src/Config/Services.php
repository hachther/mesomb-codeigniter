<?php

declare(strict_types=1);

namespace Hachther\MeSombCodeIgniter\Config;

use CodeIgniter\Config\BaseService;
use Hachther\MeSombCodeIgniter\Client;

class Services extends BaseService
{
    public static function mesomb(?MeSomb $settings = null, bool $getShared = true): Client
    {
        if ($getShared && $settings === null) {
            return static::getSharedInstance('mesomb', null);
        }

        $settings ??= config(MeSomb::class);

        return new Client($settings->applicationKey, $settings->accessKey, $settings->secretKey, $settings->language);
    }
}

<?php

declare(strict_types=1);

namespace Hachther\MeSombCodeIgniter\Config;

use CodeIgniter\Config\BaseConfig;

class MeSomb extends BaseConfig
{
    public string $applicationKey = '';
    public string $accessKey = '';
    public string $secretKey = '';
    public string $language = 'en';
}

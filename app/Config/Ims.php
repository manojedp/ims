<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Ims extends BaseConfig
{
    public int $maximumFailedLoginAttempts = 5;

    public string $sessionUserKey = 'ims_user';
}

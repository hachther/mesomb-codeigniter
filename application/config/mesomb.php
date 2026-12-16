<?php

defined('BASEPATH') or exit('No direct script access allowed');

$config['application_key'] = getenv('MESOMB_APP_KEY') ?: '';
$config['access_key'] = getenv('MESOMB_ACCESS_KEY') ?: '';
$config['secret_key'] = getenv('MESOMB_SECRET_KEY') ?: '';
$config['language'] = getenv('MESOMB_LANGUAGE') ?: 'en';

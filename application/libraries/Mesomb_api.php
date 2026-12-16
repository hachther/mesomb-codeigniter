<?php

defined('BASEPATH') or exit('No direct script access allowed');

use Hachther\MeSombCodeIgniter\Client;

class Mesomb_api
{
    private Client $client;

    public function __construct()
    {
        $ci = get_instance();
        $ci->load->config('mesomb', true);
        $config = $ci->config->item('mesomb');

        $this->client = new Client(
            $config['application_key'],
            $config['access_key'],
            $config['secret_key'],
            $config['language'],
        );
    }

    public function client(): Client
    {
        return $this->client;
    }
}

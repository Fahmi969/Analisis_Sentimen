<?php

namespace App\Traits;

trait SessionTrait
{
    protected $session;

    protected function initSession()
    {
        $this->session = session();
    }
} 
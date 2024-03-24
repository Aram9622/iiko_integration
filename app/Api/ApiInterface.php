<?php

namespace App\Api;

interface ApiInterface
{
  function request(string $method, string $endpoint, array $options);
}
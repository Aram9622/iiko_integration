<?php

namespace App\Api;

interface ApiInterface
{
  static function request(string $method, string $endpoint, array $options);
}
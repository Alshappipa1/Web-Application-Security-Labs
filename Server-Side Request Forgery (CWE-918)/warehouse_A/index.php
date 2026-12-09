<?php
header("Content-Type: application/json");
echo <<<'JSON'
{
  "warehouse": "A",
  "access": "Public",
  "laptops": 150,
  "monitors": 80,
  "keyboards": 200
}
JSON;



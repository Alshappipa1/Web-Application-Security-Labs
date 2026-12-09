<?php
header("Content-Type: application/json");
echo <<<'JSON'
{
  "warehouse": "C",
  "access": "Restricted",
  "revenue": 250000,
  "profit": 100000
}
JSON;

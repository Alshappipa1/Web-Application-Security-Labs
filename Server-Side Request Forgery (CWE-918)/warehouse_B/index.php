<?php
header("Content-Type: application/json");
echo <<<'JSON'
{
    "warehouse": "B",
    "access": "Restricted",
    "supplier": "Global Electronics",
    "contract": "DEMO-2026",
    "contract_value": 85000
}
JSON;

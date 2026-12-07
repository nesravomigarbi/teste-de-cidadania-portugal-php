<?php
require __DIR__ . '/../src/Dataset.php';
use NesraVomigarbi\TesteDeCidadaniaPortugal\Dataset;
if (Dataset::naturalisations(2025, 'total') !== 25829) exit(1);
if (count(Dataset::naturalisations(null, 'casamento_uniao_facto')) !== 18) exit(1);
foreach (Dataset::TABLES as $t) { if (!Dataset::table($t)) exit(1); }
echo "ok\n";

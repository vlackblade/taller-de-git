<?php
// Autor: Izan Atiénzar Morcillo <atienzarmorcilloi@gmail.com>
// El nombre por defecto es Mundo
$nombre = isset($argv[1]) ? $argv[1] : "Mundo";
@print "Hola, {$nombre}\n";

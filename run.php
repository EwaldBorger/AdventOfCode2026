<?php

declare(strict_types=1);

require_once 'vendor/autoload.php';

$day = $argv[1] ?? null;
$part = $argv[2] ?? null;
if ($day === null || $part === null) {
    exit("need to supply day and part\n");
}

$input = file("inputs/day{$day}.txt");
if ($input === false) {
    exit("can't read input file\n");
}

$class = "\Ewald\AdventOfCode2026\Day{$day}\Day{$day}Part{$part}";
/** @var \Ewald\AdventOfCode2026\DayBase $instance */
// @mago-expect analysis:unknown-class-instantiation
$instance = new $class();

$answer = $instance->solve($input);
//print_r($instance->getLog());

echo "\nAnswer for puzzle Day {$day} Part {$part} is: {$answer}\n";

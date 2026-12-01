<?php

declare(strict_types=1);

namespace Ewald\AdventOfCode2026\Day1;

use Ewald\AdventOfCode2026\DayBase;

class Day1Part1 extends DayBase
{
    #[\Override]
    public function solve(array $input): string
    {
        /** @var array<int, int> $buckets */
        $buckets = [];
        foreach ($input as $line) {
            $line = intval(trim($line));
            if (!array_key_exists($line, $buckets)) {
                $buckets[$line] = 0;
            }
            $buckets[$line]++;
        }
        arsort($buckets);
        $top3 = array_slice(array_keys($buckets), 0, 3);
        return (string) array_product($top3);
    }
}

<?php

declare(strict_types=1);

namespace TBali\Aoc2026;

use TBali\Aoc\SolutionBase;

/**
 * AoC 2026 Day 8: Word Pass.
 *
 * @see https://adventofcode.com/2026/day/8
 */
final class Aoc2026Day08 extends SolutionBase
{
    public const YEAR = 2026;
    public const DAY = 8;
    public const TITLE = 'Word Pass';
    public const SOLUTIONS = ['fhdfgshdrwgshqhd', '0'];
    public const EXAMPLE_SOLUTIONS = [['dceacbed', 'edebcaac']];

    /**
     * Solve both parts of the puzzle for a given input, without IO.
     *
     * @param array<int, string> $input The lines of the input, without LF
     *
     * @return array<int, string> The answers for Part 1 and Part 2 (as strings)
     *
     * @phpstan-return array{string, string}
     */
    public function solve(array $input): array
    {
        // ---------- Parse input
        if (
            count($input) != 3
            || !str_starts_with($input[0], 'Seed: ')
            || !str_starts_with($input[1], 'Password start: ')
            || !str_starts_with($input[2], 'Password length: ')
        ) {
            throw new \Exception('invalid input');
        }
        $seed = substr($input[0], 6);
        $pw_start = intval(substr($input[1], 16));
        $pw_len = intval(substr($input[2], 17));
        // ---------- Part 1
        $n = 1;
        $s = $seed;
        while (strlen($s) < $pw_start + $pw_len) {
            $s .= strrev(substr($s, $n - 1, $n));
            ++$n;
        }
        $ans1 = substr($s, $pw_start - 1, $pw_len);
        // ---------- Part 2
        $ans2 = '0';
        // TODO: solve
        return [$ans1, $ans2];
    }
}

<?php

declare(strict_types=1);

namespace TBali\Aoc2026;

use TBali\Aoc\SolutionBase;

/**
 * AoC 2026 Day 2: Fulminating Farmland.
 *
 * @see https://adventofcode.com/2026/day/2
 */
final class Aoc2026Day02 extends SolutionBase
{
    public const YEAR = 2026;
    public const DAY = 2;
    public const TITLE = 'Fulminating Farmland';
    public const SOLUTIONS = [3963, 6427];
    public const EXAMPLE_SOLUTIONS = [[16, 0], [11, 0], [30, 0], [35, 0], [0, 32], [0, 33], [0, 55], [0, 103]];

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
        if (count($input) != 1) {
            throw new \Exception('invalid input');
        }
        $chars = str_split($input[0]);
        // ---------- Part 1
        $ans1 = $this->simRobot($chars);
        // ---------- Part 2
        $sorted = $chars;
        usort($sorted, static fn ($a, $b) => (strpos('rvbgyo', $a) ?: 0) <=> (strpos('rvbgyo', $b) ?: 0));
        $ans2 = $this->simRobot($sorted);
        return [strval($ans1), strval($ans2)];
    }

    /**
     * @param array<int, string> $chars
     */
    private function simRobot(array $chars): int
    {
        $ans = 0;
        $idx = 0;
        foreach ($chars as $c) {
            $next = strpos('roygbv', $c);
            if ($next === false) {
                throw new \Exception('invalid input');
            }
            $delta = ($next - $idx + 6) % 6;
            if ($delta == 0) {
                $delta = 6;
            }
            $ans += $delta;
            $idx = $next;
        }
        return $ans;
    }
}

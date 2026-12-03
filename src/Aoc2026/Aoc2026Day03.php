<?php

declare(strict_types=1);

namespace TBali\Aoc2026;

use TBali\Aoc\SolutionBase;

/**
 * AoC 2026 Day 3: Foggy Forest.
 *
 * @see https://adventofcode.com/2026/day/3
 */
final class Aoc2026Day03 extends SolutionBase
{
    public const YEAR = 2026;
    public const DAY = 3;
    public const TITLE = 'Foggy Forest';
    public const SOLUTIONS = [413, 2467];
    public const EXAMPLE_SOLUTIONS = [[1, 0], [2, 0], [5, 6], [30, 0], [0, 1], [0, 6], [0, 5], [0, 196]];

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
        $max_y = count($input);
        $max_x = strlen($input[0] ?? '');
        foreach ($input as $line) {
            if (strlen($line) != $max_x) {
                throw new \Exception('invalid input');
            }
        }
        // ---------- Part 1
        $ans1 = 0;
        for ($y = 0; $y < $max_y - 1; ++$y) {
            for ($x = 0; $x < $max_x - 1; ++$x) {
                if ($input[$y][$x] != '#') {
                    continue;
                }
                $max_size = min($max_y - $y - 1, $max_x - $x - 1);
                for ($size = 1; $size <= $max_size; ++$size) {
                    if (
                        $input[$y + $size][$x + $size] == '#'
                        && $input[$y][$x + $size] == '#'
                        && $input[$y + $size][$x] == '#'
                    ) {
                        ++$ans1;
                    }
                }
            }
        }
        // ---------- Part 2
        $ans2 = $ans1;
        for ($y = 0; $y < $max_y - 1; ++$y) {
            for ($x = 0; $x < $max_x - 1; ++$x) {
                if ($input[$y][$x] != '#') {
                    continue;
                }
                for ($size_y = 1; $size_y <= $max_y - $y - 1; ++$size_y) {
                    for ($size_x = 1; $size_x <= $max_x - $x - 1; ++$size_x) {
                        if ($input[$y + $size_y][$x + $size_x] != '#') {
                            continue;
                        }
                        $y1 = $y + $size_y + $size_x;
                        $x1 = $x + $size_x - $size_y;
                        if ($x1 < 0 || $y1 >= $max_y || $input[$y1][$x1] != '#') {
                            continue;
                        }
                        $y2 = $y + $size_x;
                        $x2 = $x - $size_y;
                        if ($x2 < 0 || $y2 >= $max_y || $input[$y2][$x2] != '#') {
                            continue;
                        }
                        ++$ans2;
                    }
                }
            }
        }
        return [strval($ans1), strval($ans2)];
    }
}

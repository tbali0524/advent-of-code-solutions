<?php

declare(strict_types=1);

namespace TBali\Aoc2026;

use TBali\Aoc\SolutionBase;

/**
 * AoC 2026 Day 1: Secret Entrance.
 *
 * @see https://adventofcode.com/2026/day/1
 */
final class Aoc2026Day01 extends SolutionBase
{
    public const YEAR = 2026;
    public const DAY = 1;
    public const TITLE = 'Dusty Shed';
    public const SOLUTIONS = [138371296, 445611491];
    public const EXAMPLE_SOLUTIONS = [[186276, 193050]];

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
        $id_counts = [];
        foreach ($input as $id) {
            $id_counts[$id] = ($id_counts[$id] ?? 0) + 1;
        }
        // ---------- Part 1
        $ans1 = 1;
        arsort($id_counts);
        $i = 0;
        foreach (array_keys($id_counts) as $id) {
            $ans1 *= intval($id);
            ++$i;
            if ($i == 3) {
                break;
            }
        }
        // ---------- Part 2
        $ans2 = 1;
        asort($id_counts);
        $i = 0;
        foreach (array_keys($id_counts) as $id) {
            $ans2 *= intval($id);
            ++$i;
            if ($i == 3) {
                break;
            }
        }
        return [strval($ans1), strval($ans2)];
    }
}

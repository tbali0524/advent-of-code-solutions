<?php

declare(strict_types=1);

namespace TBali\Aoc2026;

use TBali\Aoc\SolutionBase;

/**
 * AoC 2026 Day 6: Obscured Airfield.
 *
 * @see https://adventofcode.com/2026/day/6
 */
final class Aoc2026Day06 extends SolutionBase
{
    public const YEAR = 2026;
    public const DAY = 6;
    public const TITLE = 'Obscured Airfield';
    public const SOLUTIONS = [215, 0];
    public const EXAMPLE_SOLUTIONS = [[6, 0]];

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
        $adj_list = [];
        foreach ($input as $line) {
            $a = explode('-', $line);
            if (count($a) != 2) {
                throw new \Exception('invalid input');
            }
            $from = intval($a[0]);
            $tos = array_map(intval(...), explode(',', $a[1]));
            foreach ($tos as $to) {
                if (!isset($adj_list[$from])) {
                    $adj_list[$from] = [];
                }
                $adj_list[$from][$to] = true;
                if (!isset($adj_list[$to])) {
                    $adj_list[$to] = [];
                }
                $adj_list[$to][$from] = true;
            }
        }
        // ---------- Part 1
        $ans1 = 0;
        $prev_circle = [];
        foreach ($adj_list as $from => $tos) {
            if (count($tos) < 4) {
                $prev_circle[$from] = true;
            }
        }
        $visited = [];
        while (true) {
            foreach (array_keys($prev_circle) as $from) {
                $visited[$from] = true;
            }
            $next_circle = [];
            foreach (array_keys($prev_circle) as $from) {
                foreach (array_keys($adj_list[$from]) as $to) {
                    if (!isset($visited[$to])) {
                        $next_circle[$to] = true;
                    }
                }
            }
            if (count($next_circle) == 1) {
                $ans1 = array_key_first($next_circle);
                break;
            }
            if (count($next_circle) == 0) {
                throw new \Exception('no solution');
            }
            $prev_circle = $next_circle;
        }
        // ---------- Part 2
        $ans2 = 0;
        // TODO: solve
        return [strval($ans1), strval($ans2)];
    }
}

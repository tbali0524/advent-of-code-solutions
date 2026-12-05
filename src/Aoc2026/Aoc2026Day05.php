<?php

declare(strict_types=1);

namespace TBali\Aoc2026;

use TBali\Aoc\SolutionBase;

/**
 * AoC 2026 Day 5: Rhythmic Factory.
 *
 * @see https://adventofcode.com/2026/day/5
 */
final class Aoc2026Day05 extends SolutionBase
{
    public const YEAR = 2026;
    public const DAY = 5;
    public const TITLE = 'Rhythmic Factory';
    public const SOLUTIONS = [17893, 45651060];
    public const EXAMPLE_SOLUTIONS = [[4268, 35332647]];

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
        $buttons = explode(' ', $input[0]);
        if (count($buttons) == 6) {
            $is_example = true;
        } elseif (count($buttons) == 9) {
            $is_example = false;
        } else {
            throw new \Exception('invalid input');
        }
        // ---------- Part 1
        $numbers = [0 => true];
        for ($count_push = 0; $count_push < 3; ++$count_push) {
            foreach (array_keys($numbers) as $n) {
                $n = intval($n);
                $numbers[decoct($n)] = true;
                $numbers[intdiv($n, 10)] = true;
                $numbers[intval(decoct($n))] = true;
                $numbers[intval(str_replace('1', '9', strval($n)))] = true;
                if ($is_example) {
                    $numbers[10 * $n + 9] = true;
                    $numbers[intdiv($n, 2)] = true;
                    $numbers[$n * 9] = true;
                } else {
                    $numbers[10 * $n + 1] = true;
                    $numbers[10 * $n + 7] = true;
                    $numbers[intdiv($n, 3)] = true;
                    $numbers[$n * 5] = true;
                    $numbers[$n * 6] = true;
                    $numbers[intval(str_replace('0', '8', strval($n)))] = true;
                }
            }
        }
        $ans1 = array_sum(array_map(intval(...), array_keys($numbers)));
        // ---------- Part 2
        $ans2 = 0;
        $numbers = [0 => true];
        while (true) {
            $next_numbers = [];
            foreach (array_keys($numbers) as $n) {
                $n = intval($n);
                $next_numbers[decoct($n)] = true;
                $next_numbers[intdiv($n, 10)] = true;
                $next_numbers[intval(decoct($n))] = true;
                $next_numbers[intval(str_replace('1', '9', strval($n)))] = true;
                if ($is_example) {
                    $next_numbers[10 * $n + 9] = true;
                    $next_numbers[intdiv($n, 2)] = true;
                    $next_numbers[$n * 9] = true;
                } else {
                    $next_numbers[10 * $n + 1] = true;
                    $next_numbers[10 * $n + 7] = true;
                    $next_numbers[intdiv($n, 3)] = true;
                    $next_numbers[$n * 5] = true;
                    $next_numbers[$n * 6] = true;
                    $next_numbers[intval(str_replace('0', '8', strval($n)))] = true;
                }
            }
            $changed = false;
            foreach (array_keys($next_numbers) as $n) {
                if ($n < 10000 && !isset($numbers[$n])) {
                    $numbers[$n] = true;
                    $changed = true;
                }
            }
            if (!$changed) {
                break;
            }
        }
        $ans2 = array_sum(array_map(intval(...), array_keys($numbers)));
        return [strval($ans1), strval($ans2)];
    }
}

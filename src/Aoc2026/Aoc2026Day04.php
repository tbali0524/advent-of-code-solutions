<?php

declare(strict_types=1);

namespace TBali\Aoc2026;

use TBali\Aoc\SolutionBase;

/**
 * AoC 2026 Day 4: Perilous Pier.
 *
 * @see https://adventofcode.com/2026/day/4
 */
final class Aoc2026Day04 extends SolutionBase
{
    public const YEAR = 2026;
    public const DAY = 4;
    public const TITLE = 'Perilous Pier';
    public const SOLUTIONS = [8148, 1705];
    public const EXAMPLE_SOLUTIONS = [[16, 0], [0, 16]];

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
        // ---------- Part 1
        $ans1 = 0;
        foreach ($input as $line) {
            $ans1 += $this->solveLine($line);
        }
        // ---------- Part 2
        $big_line = '';
        foreach ($input as $line) {
            $big_line .= $line;
        }
        $ans2 = $this->solveLine($big_line);
        return [strval($ans1), strval($ans2)];
    }

    private function solveLine(string $line): int
    {
        $ans = 0;
        $from = 0;
        while ($from < strlen($line) && $line[$from] == '?') {
            ++$from;
        }
        $to = strlen($line) - 1;
        while ($to >= $from && $line[$from] == '?') {
            --$to;
        }
        if ($from > $to) {
            return 1;
        }
        $chunk = substr($line, $from, $to - $from + 1);
        for ($len = 1; $len <= strlen($chunk); ++$len) {
            $is_ok = true;
            for ($i = 0; $i < $len; ++$i) {
                $bitmap = 0;
                $j = $i;
                while ($j < strlen($chunk)) {
                    if ($chunk[$j] == '?') {
                        $j += $len;
                        continue;
                    }
                    $bit = strpos('roygbv', $chunk[$j]);
                    if ($bit === false) {
                        throw new \Exception('invalid input');
                    }
                    $bitmap |= (1 << $bit);
                    if ($bitmap != (1 << $bit)) {
                        $is_ok = false;
                        break 2;
                    }
                    $j += $len;
                }
            }
            if ($is_ok) {
                $ans += $len;
                break;
            }
        }
        return $ans;
    }
}

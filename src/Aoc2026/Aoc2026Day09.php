<?php

declare(strict_types=1);

namespace TBali\Aoc2026;

use TBali\Aoc\SolutionBase;

/**
 * AoC 2026 Day 9: Peaceful Parlor.
 *
 * @see https://adventofcode.com/2026/day/9
 */
final class Aoc2026Day09 extends SolutionBase
{
    public const YEAR = 2026;
    public const DAY = 9;
    public const TITLE = 'Peaceful Parlor';
    public const SOLUTIONS = [8117765593, 0];
    public const EXAMPLE_SOLUTIONS = [[290521, 662985], [50104, 50104], [1853455, 2663193]];

    /** @var array<int, string> */
    private array $grid = [];
    private int $max_x = 0;
    private int $max_y = 0;
    private int $count_remaining = 0;

    private int $best = 0;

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
        $this->max_y = count($input);
        $this->max_x = strlen($input[0] ?? '');
        $this->count_remaining = 0;
        for ($y = 0; $y < $this->max_y; ++$y) {
            if (strlen($input[$y]) != $this->max_x) {
                throw new \Exception('invalid input');
            }
            for ($x = 0; $x < $this->max_x; ++$x) {
                if (!str_contains('.#|-F7LJ', $input[$y][$x])) {
                    throw new \Exception('invalid input');
                }
                if ($input[$y][$x] == '.') {
                    ++$this->count_remaining;
                }
            }
        }
        $this->grid = $input;
        // ---------- Part 1
        while (true) {
            $changed = false;
            for ($y = 0; $y < $this->max_y; ++$y) {
                for ($x = 0; $x < $this->max_x; ++$x) {
                    if ($this->grid[$y][$x] != '.') {
                        continue;
                    }
                    $cell = $this->deduceCell($x, $y);
                    if (strlen($cell) == 1 && $cell != '.') {
                        // @phpstan-ignore assign.propertyType
                        $this->grid[$y][$x] = $cell[0];
                        --$this->count_remaining;
                        $changed = true;
                    }
                }
            }
            if (!$changed) {
                break;
            }
        }
        $ans1 = $this->getPrintTime();
        // ---------- Part 2
        $this->best = $this->count_remaining;
        $this->backtrack();
        $ans2 = $this->getPrintTime();
        return [strval($ans1), strval($ans2)];
    }

    private function getPrintTime(): int
    {
        $ans = 0;
        for ($y = 0; $y < $this->max_y; ++$y) {
            for ($x = 0; $x < $this->max_x; ++$x) {
                $p = strpos('.#|-F7LJ', $this->grid[$y][$x]);
                if ($p !== false) {
                    $ans += [0, 0, 2, 3, 5, 7, 11, 13][$p] * (1 + $y + 1000 * $x);
                }
            }
        }
        return $ans;
    }

    // For part1: returns only sure deduction, for part2: returns all possible deductions
    private function deduceCell(int $x, int $y, bool $part2 = false): string
    {
        if ($this->grid[$y][$x] != '.') {
            return $this->grid[$y][$x];
        }
        // left, up, right, down
        $yes_link = [0, 0, 0, 0];
        $no_link = [0, 0, 0, 0];
        $maybe_link = [0, 0, 0, 0];
        if ($x == 0 || str_contains('#|7J', $this->grid[$y][$x - 1])) {
            $no_link[0] = 1;
        } elseif ($x > 0 && str_contains('-FL', $this->grid[$y][$x - 1])) {
            $yes_link[0] = 1;
        } else {
            $maybe_link[0] = 1;
        }
        if ($y == 0 || str_contains('#-LJ', $this->grid[$y - 1][$x])) {
            $no_link[1] = 1;
        } elseif ($y > 0 && str_contains('|F7', $this->grid[$y - 1][$x])) {
            $yes_link[1] = 1;
        } else {
            $maybe_link[1] = 1;
        }
        if ($x == $this->max_x - 1 || str_contains('#|FL', $this->grid[$y][$x + 1])) {
            $no_link[2] = 1;
        } elseif ($x < $this->max_x - 1 && str_contains('-7J', $this->grid[$y][$x + 1])) {
            $yes_link[2] = 1;
        } else {
            $maybe_link[2] = 1;
        }
        if ($y == $this->max_y - 1 || str_contains('#-F7', $this->grid[$y + 1][$x])) {
            $no_link[3] = 1;
        } elseif ($y < $this->max_y - 1 && str_contains('|LJ', $this->grid[$y + 1][$x])) {
            $yes_link[3] = 1;
        } else {
            $maybe_link[3] = 1;
        }
        if (array_sum($no_link) == 2) {
            for ($i = 0; $i < 4; ++$i) {
                $yes_link[$i] = 1 - $no_link[$i];
            }
        }
        if (array_sum($yes_link) == 2) {
            // left, up, right, down
            return match ($yes_link) {
                [1, 1, 0, 0] => 'J',
                [1, 0, 1, 0] => '-',
                [1, 0, 0, 1] => '7',
                [0, 1, 1, 0] => 'L',
                [0, 1, 0, 1] => '|',
                [0, 0, 1, 1] => 'F',
                default => throw new \Exception('impossible'),
            };
        }
        if (array_sum($no_link) == 4) {
            return '#';
        }
        if (!$part2) {
            return '.';
        }
        for ($i = 0; $i < 4; ++$i) {
            if ($yes_link[$i]) {
                $maybe_link[$i] = 1;
            }
        }
        $ans = '';
        if ($maybe_link[0] + $maybe_link[1] == 2 && $yes_link[2] + $yes_link[3] == 0) {
            $ans .= 'J';
        }
        if ($maybe_link[0] + $maybe_link[2] == 2 && $yes_link[1] + $yes_link[3] == 0) {
            $ans .= '-';
        }
        if ($maybe_link[0] + $maybe_link[3] == 2 && $yes_link[1] + $yes_link[2] == 0) {
            $ans .= '7';
        }
        if ($maybe_link[1] + $maybe_link[2] == 2 && $yes_link[0] + $yes_link[3] == 0) {
            $ans .= 'L';
        }
        if ($maybe_link[1] + $maybe_link[3] == 2 && $yes_link[0] + $yes_link[2] == 0) {
            $ans .= '|';
        }
        if ($maybe_link[2] + $maybe_link[3] == 2 && $yes_link[0] + $yes_link[1] == 0) {
            $ans .= 'F';
        }
        return $ans;
    }

    // top left corner must be prefilled with 'F', backtracking starts from there (dir = up as it will turn right)
    private function backtrack(int $x = 0, int $y = 0, int $dir = 1): bool
    {
        if ($this->count_remaining < $this->best) {
            $this->best = $this->count_remaining;
            // echo $this->best, PHP_EOL;
        }
        while (true) {
            $dir = $this->getNewDir($x, $y, $dir);
            // left, up, right, down
            $dx = [-1, 0, 1, 0][$dir] ?? 0;
            $dy = [0, -1, 0, 1][$dir] ?? 0;
            $x += $dx;
            $y += $dy;
            if ($x == 0 && $y == 0) {
                return $this->count_remaining == 0;
            }
            if ($x < 0 || $x >= $this->max_x || $y < 0 || $y >= $this->max_y) {
                throw new \Exception('impossible');
            }
            if ($this->grid[$y][$x] == '.') {
                break;
            }
        }
        $cells = $this->deduceCell($x, $y, true);
        for ($i = 0; $i < strlen($cells); ++$i) {
            $this->grid[$y][$x] = $cells[$i];
            --$this->count_remaining;
            $result = $this->backtrack($x, $y, $dir);
            if ($result) {
                return true;
            }
            $this->grid[$y][$x] = '.';
            ++$this->count_remaining;
        }
        return false;
    }

    private function getNewDir(int $x, int $y, int $dir): int
    {
        $cell = $this->grid[$y][$x];
        $p = strpos('|-F7LJ', $cell);
        if ($p === false || $cell == '.' || $cell == '#') {
            throw new \Exception('impossible');
        }
        $new_dir = [
            // left, up, right, down
            //    |  -  F  7  L  J
            0 => [9, 0, 3, 9, 1, 9],
            1 => [1, 9, 2, 0, 9, 9],
            2 => [9, 2, 9, 3, 9, 1],
            3 => [3, 9, 9, 9, 2, 0],
        ][$dir][$p] ?? throw new \Exception('impossible');
        if ($new_dir > 3) {
            throw new \Exception('impossible');
        }
        return $new_dir;
    }
}

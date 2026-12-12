<?php

declare(strict_types=1);

namespace TBali\Aoc2026;

use TBali\Aoc\SolutionBase;

/**
 * AoC 2026 Day 10: Icy Expanse.
 *
 * @see https://adventofcode.com/2026/day/10
 */
final class Aoc2026Day10 extends SolutionBase
{
    public const YEAR = 2026;
    public const DAY = 10;
    public const TITLE = 'Icy Expanse';
    public const SOLUTIONS = [37021630464, 0];
    public const EXAMPLE_SOLUTIONS = [[48384, 21 * 16 * 34]];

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
        $count_regions = 1;
        $starts = [[]];
        $targets = [[]];
        $max_y = count($input);
        for ($y = 0; $y < $max_y; ++$y) {
            if ($input[$y] == '') {
                ++$count_regions;
                $starts[] = [];
                $targets[] = [];
            }
            for ($x = 0; $x < strlen($input[$y]); ++$x) {
                $c = $input[$y][$x];
                if ($c == '@') {
                    $starts[$count_regions - 1][] = [$x, $y];
                } elseif ($c == 'S') {
                    $targets[$count_regions - 1][] = [$x, $y];
                } elseif ($c != '.' && $c != '#') {
                    throw new \Exception('invalid input');
                }
            }
        }
        // ---------- Part 1
        $ans1 = 1;
        for ($idx_region = 0; $idx_region < $count_regions; ++$idx_region) {
            if (count($starts[$idx_region]) != count($targets[$idx_region])) {
                throw new \Exception('invalid input');
            }
            $sum_steps = 0;
            for ($idx_robot = 0; $idx_robot < count($starts[$idx_region]); ++$idx_robot) {
                [$tx, $ty] = $targets[$idx_region][$idx_robot];
                [$x, $y] = $starts[$idx_region][$idx_robot];
                $hash = $x . ' ' . $y;
                $visited = [$hash => true];
                $q = [[$x, $y, 0]];
                $idx_read = 0;
                while ($idx_read < count($q)) {
                    [$x, $y, $steps] = $q[$idx_read];
                    ++$idx_read;
                    if ($x == $tx && $y == $ty) {
                        $sum_steps += $steps;
                        break;
                    }
                    foreach ([[1, 0], [0, 1], [-1, 0], [0, -1]] as [$dx, $dy]) {
                        $x1 = $x + $dx;
                        $y1 = $y + $dy;
                        if ($y1 < 0 || $y1 >= $max_y || $x1 < 0 || $x1 >= strlen($input[$y1])) {
                            continue;
                        }
                        $hash1 = $x1 . ' ' . $y1;
                        if ($input[$y1][$x1] == '#' || isset($visited[$hash1])) {
                            continue;
                        }
                        $visited[$hash1] = true;
                        $q[] = [$x1, $y1, $steps + 1];
                    }
                }
            }
            $ans1 *= $sum_steps;
        }
        // ---------- Part 2
        $ans2 = 1;
        for ($idx_region = 0; $idx_region < $count_regions; ++$idx_region) {
            $xs = [];
            $ys = [];
            $hash = '';
            for ($idx_robot = 0; $idx_robot < count($starts[$idx_region]); ++$idx_robot) {
                [$x, $y] = $starts[$idx_region][$idx_robot];
                $xs[] = $x;
                $ys[] = $y;
                $hash .= $x . ' ' . $y . ',';
            }
            $visited = [$hash => true];
            $q = [[$xs, $ys, 0]];
            $idx_read = 0;
            // echo 'region #' . $idx_region . '; robots: ' . count($starts[$idx_region]), PHP_EOL;
            while ($idx_read < count($q)) {
                [$xs, $ys, $steps] = $q[$idx_read];
                ++$idx_read;
                $is_ok = true;
                for ($idx_robot = 0; $idx_robot < count($starts[$idx_region]); ++$idx_robot) {
                    if (
                        $xs[$idx_robot] != $targets[$idx_region][$idx_robot][0]
                        || $ys[$idx_robot] != $targets[$idx_region][$idx_robot][1]
                    ) {
                        $is_ok = false;
                        break;
                    }
                }
                if ($is_ok) {
                    // echo $steps, PHP_EOL;
                    $ans2 *= $steps;
                    break;
                }
                foreach ([[1, 0], [0, 1], [-1, 0], [0, -1]] as [$dx, $dy]) {
                    $xs1 = $xs;
                    $ys1 = $ys;
                    $hash1 = '';
                    for ($idx_robot = 0; $idx_robot < count($starts[$idx_region]); ++$idx_robot) {
                        $x1 = $xs[$idx_robot] + $dx;
                        $y1 = $ys[$idx_robot] + $dy;
                        if (
                            $y1 < 0 || $y1 >= $max_y || $x1 < 0 || $x1 >= strlen($input[$y1])
                            || $input[$y1][$x1] == '#'
                        ) {
                            $x1 -= $dx;
                            $y1 -= $dy;
                        }
                        $xs1[$idx_robot] = $x1;
                        $ys1[$idx_robot] = $y1;
                        $hash1 .= $x1 . ' ' . $y1 . ',';
                    }
                    if (isset($visited[$hash1])) {
                        continue;
                    }
                    $visited[$hash1] = true;
                    $q[] = [$xs1, $ys1, $steps + 1];
                }
            }
        }
        return [strval($ans1), strval($ans2)];
    }
}

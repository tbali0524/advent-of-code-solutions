<?php

// phpcs:disable PSR1.Classes.ClassDeclaration.MultipleClasses

declare(strict_types=1);

namespace TBali\Aoc2026;

use TBali\Aoc\SolutionBase;

/**
 * AoC 2026 Day 12: Unfathomable Workshop.
 *
 * @see https://adventofcode.com/2026/day/12
 */
final class Aoc2026Day12 extends SolutionBase
{
    public const YEAR = 2026;
    public const DAY = 12;
    public const TITLE = 'Unfathomable Workshop';
    public const SOLUTIONS = [0, 0];
    public const EXAMPLE_SOLUTIONS = [[0, 0]]; // 19472200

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
        $rooms = [];
        $room_size = 0;
        $i = 0;
        while ($i < count($input)) {
            if (
                strlen($input[$i]) != 9
                || !str_starts_with($input[$i], 'Room "')
                || !str_ends_with($input[$i], '":')
            ) {
                throw new \Exception('invalid input');
            }
            $room = new Room();
            $room->letter = $input[$i][6];
            ++$i;
            if ($i >= count($input) || strlen($input[$i]) != 0) {
                throw new \Exception('invalid input');
            }
            ++$i;
            while ($i < count($input) && strlen($input[$i]) != 0) {
                if ($room_size == 0) {
                    $room_size = strlen($input[$i]);
                } elseif (strlen($input[$i]) != $room_size) {
                    throw new \Exception('invalid input');
                }
                $room->rec_grid[] = $input[$i];
                ++$i;
            }
            if (count($room->rec_grid) != $room_size) {
                throw new \Exception('invalid input');
            }
            if ($i >= count($input) || strlen($input[$i]) != 0) {
                throw new \Exception('invalid input');
            }
            ++$i;
            while ($i < count($input) && strlen($input[$i]) != 0) {
                if (strlen($input[$i]) != $room_size) {
                    throw new \Exception('invalid input');
                }
                for ($j = 0; $j < $room_size; ++$j) {
                    if ($input[$i][$j] != '.' && $input[$i][$j] != '#') {
                        throw new \Exception('invalid input');
                    }
                }
                $room->mun_grid[] = $input[$i];
                ++$i;
            }
            $mid = intdiv($room_size, 2);
            if (
                count($room->mun_grid) != $room_size
                || $room->mun_grid[0][$mid] != '.'
                || $room->mun_grid[$mid][0] != '.'
                || $room->mun_grid[$mid][$room_size - 1] != '.'
                || $room->mun_grid[$room_size - 1][$mid] != '.'
            ) {
                throw new \Exception('invalid input');
            }
            $rooms['_' . $room->letter] = $room;
            ++$i;
            if ($i < count($input) && strlen($input[$i]) != 0) {
                throw new \Exception('invalid input');
            }
            ++$i;
        }
        // ---------- Part 1
        $ans1 = 0;
        $mid = intdiv($room_size, 2);
        foreach ($rooms as $room) {
            for ($from = 0; $from < 3; ++$from) {
                for ($to = $from + 1; $to < 4; ++$to) {
                    $start_x = [0, $mid, $room_size - 1, $mid][$from];
                    $start_y = [$mid, 0, $mid, $room_size - 1, $mid][$from];
                    $target_x = [0, $mid, $room_size - 1, $mid][$to];
                    $target_y = [$mid, 0, $mid, $room_size - 1, $mid][$to];
                    $hash = $start_x . ' ' . $start_y;
                    $visited = [$hash => true];
                    $q = [[$start_x, $start_y, 0]];
                    $read_idx = 0;
                    while ($read_idx < count($q)) {
                        [$x, $y, $steps] = $q[$read_idx];
                        ++$read_idx;
                        if ($x == $target_x && $y == $target_y) {
                            $room->mun_distances[$from][$to] = $steps;
                            $room->mun_distances[$to][$from] = $steps;
                            break;
                        }
                        foreach ([[0, -1], [1, 0], [0, 1], [-1, 0]] as [$dx, $dy]) {
                            $x1 = $x + $dx;
                            $y1 = $y + $dy;
                            if ($x1 < 0 || $x1 >= $room_size || $y1 < 0 || $y1 >= $room_size) {
                                continue;
                            }
                            if ($room->mun_grid[$y1][$x1] != '.') {
                                continue;
                            }
                            $hash1 = $x1 . ' ' . $y1;
                            if (isset($visited[$hash1])) {
                                continue;
                            }
                            $visited[$hash1] = true;
                            $q[] = [$x1, $y1, $steps + 1];
                        }
                    }
                }
            }
        }
        // TODO: solve
        $ans2 = 0;
        return [strval($ans1), strval($ans2)];
    }
}

final class Room
{
    public string $letter = '';
    /** @var array<int, string> */
    public array $rec_grid = [];
    /** @var array<int, string> */
    public array $mun_grid = [];
    /** @var array<int, array<int, int>> */
    // left, up, right, down
    public array $mun_distances = [
        [0, PHP_INT_MAX, PHP_INT_MAX, PHP_INT_MAX],
        [PHP_INT_MAX, 0, PHP_INT_MAX, PHP_INT_MAX],
        [PHP_INT_MAX, PHP_INT_MAX, 0, PHP_INT_MAX],
        [PHP_INT_MAX, PHP_INT_MAX, PHP_INT_MAX, 0],
    ];
}

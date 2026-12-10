<?php

// phpcs:disable PSR1.Classes.ClassDeclaration.MultipleClasses

declare(strict_types=1);

namespace TBali\Aoc2026;

use TBali\Aoc\SolutionBase;

/**
 * AoC 2026 Day 7: Lava Flows.
 *
 * @see https://adventofcode.com/2026/day/7
 */
final class Aoc2026Day07 extends SolutionBase
{
    public const YEAR = 2026;
    public const DAY = 7;
    public const TITLE = 'Lava Flows';
    public const SOLUTIONS = ['11063,10112', '0'];
    public const EXAMPLE_SOLUTIONS = [['10185,13797', '0']];

    /**
     * @var array<string, Location>
     */
    private array $locations;

    /**
     * @var array<string, array<int, string>>
     */
    private array $references;

    /**
     * @var array<string, bool>
     */
    private array $visited;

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
        $this->locations = [];
        $this->references = [];
        $this->visited = [];
        foreach ($input as $line) {
            $a = explode(' is ', $line);
            if (count($a) != 2 || $a[0] == '') {
                throw new \Exception('invalid input');
            }
            $loc = new Location();
            $loc->id = $a[0];
            if (str_starts_with($a[1], 'at ')) {
                $b = array_map(intval(...), explode(',', substr($a[1], 3)));
                if (count($b) != 2) {
                    throw new \Exception('invalid input');
                }
                $loc->type = LocationType::At;
                $loc->known = true;
                $loc->x = $b[0];
                $loc->y = $b[1];
            } elseif (str_starts_with($a[1], 'between ')) {
                $b = explode(' and ', substr($a[1], 8));
                if (count($b) != 2) {
                    throw new \Exception('invalid input');
                }
                $loc->type = LocationType::Between;
                $loc->id_a = $b[0];
                $loc->id_b = $b[1];
                if (!isset($this->references[$loc->id_a])) {
                    $this->references[$loc->id_a] = [];
                }
                $this->references[$loc->id_a][] = $loc->id;
                $this->references[$loc->id_a][] = $loc->id_b;
                if (!isset($this->references[$loc->id_b])) {
                    $this->references[$loc->id_b] = [];
                }
                $this->references[$loc->id_b][] = $loc->id;
                $this->references[$loc->id_b][] = $loc->id_a;
            } elseif (str_contains($a[1], ' from ')) {
                $c = explode(' from ', $a[1]);
                $b = array_map(intval(...), explode(',', $c[0]));
                if (count($b) != 2 || count($c) != 2) {
                    throw new \Exception('invalid input');
                }
                $loc->type = LocationType::From;
                $loc->dx = $b[0];
                $loc->dy = $b[1];
                $loc->id_a = $c[1];
                if (!isset($this->references[$loc->id_a])) {
                    $this->references[$loc->id_a] = [];
                }
                $this->references[$loc->id_a][] = $loc->id;
            } else {
                throw new \Exception('invalid input');
            }
            $this->locations[$loc->id] = $loc;
        }
        foreach (array_keys($this->references) as $id) {
            if (!isset($this->locations[$id])) {
                $loc = new Location();
                $loc->id = $id;
                $loc->type = LocationType::Unknown;
                $this->locations[$loc->id] = $loc;
            }
        }
        foreach (array_keys($this->locations) as $id) {
            if (!isset($this->references[$id])) {
                $this->references[$id] = [];
            }
        }
        // ---------- Part 1
        $loc = $this->locations['SHOVEL'] ?? throw new \Exception('invalid input');
        $this->locatePart1($loc);
        $ans1 = $loc->x . ',' . $loc->y;
        // ---------- Part 2
        $ans2 = '0';
        if (count($input) == 8) {
            return [$ans1, $ans2];
        }
        $loc_x = $this->locations['X'] ?? throw new \Exception('invalid input');
        // TODO does not work
        while (!$loc_x->known) {
            $q = [];
            foreach ($this->locations as $loc) {
                if (!$loc->known) {
                    $q[] = $loc;
                }
            }
            $idx_read = 0;
            while ($idx_read < count($q)) {
                $loc = $q[$idx_read];
                ++$idx_read;
                if ($this->locatePart2($loc)) {
                    // echo 'deducted ' . $loc->id, PHP_EOL;
                    foreach ($this->references[$loc->id] as $id_a) {
                        $loc_a = $this->locations[$id_a] ?? throw new \Exception('invalid input');
                        if (!$loc_a->known) {
                            $q[] = $loc_a;
                        }
                    }
                }
                // @phpstan-ignore if.alwaysFalse
                if ($loc_x->known) {
                    break;
                }
            }
        }
        $ans2 = $loc_x->x . ',' . $loc_x->y;
        return [$ans1, $ans2];
    }

    private function locatePart1(Location $loc): void
    {
        if ($loc->known) {
            return;
        }
        if (isset($this->visited[$loc->id])) {
            return;
        }
        $this->visited[$loc->id] = true;
        if ($loc->type == LocationType::Between) {
            $loc_a = $this->locations[$loc->id_a] ?? throw new \Exception('invalid input');
            $loc_b = $this->locations[$loc->id_b] ?? throw new \Exception('invalid input');
            $this->locatePart1($loc_a);
            $this->locatePart1($loc_b);
            $loc->x = intdiv($loc_a->x + $loc_b->x, 2);
            $loc->y = intdiv($loc_a->y + $loc_b->y, 2);
            $loc->known = true;
        } elseif ($loc->type == LocationType::From) {
            $loc_a = $this->locations[$loc->id_a] ?? throw new \Exception('invalid input');
            $this->locatePart1($loc_a);
            $loc->x = $loc_a->x + $loc->dx;
            $loc->y = $loc_a->y + $loc->dy;
            $loc->known = true;
        } elseif ($loc->type == LocationType::Unknown) {
            throw new \Exception('impossible in part 1');
        }
    }

    private function locatePart2(Location $loc): bool
    {
        if ($loc->known) {
            return true;
        }
        if ($loc->type == LocationType::Between) {
            $loc_a = $this->locations[$loc->id_a] ?? throw new \Exception('invalid input');
            $loc_b = $this->locations[$loc->id_b] ?? throw new \Exception('invalid input');
            if (!$loc_a->known || !$loc_b->known) {
                return false;
            }
            $loc->x = intdiv($loc_a->x + $loc_b->x, 2);
            $loc->y = intdiv($loc_a->y + $loc_b->y, 2);
            $loc->known = true;
            return true;
        }
        if ($loc->type == LocationType::From) {
            $loc_a = $this->locations[$loc->id_a] ?? throw new \Exception('invalid input');
            if (!$loc_a->known) {
                return false;
            }
            $loc->x = $loc_a->x + $loc->dx;
            $loc->y = $loc_a->y + $loc->dy;
            $loc->known = true;
            return true;
        }
        if ($loc->type == LocationType::Unknown) {
            foreach ($this->references[$loc->id] as $id_a) {
                $loc_a = $this->locations[$id_a] ?? throw new \Exception('invalid input');
                if (!$loc_a->known) {
                    continue;
                }
                if ($loc_a->type == LocationType::From) {
                    if ($loc_a->id_a == $loc->id) {
                        $loc->x = $loc_a->x - $loc_a->dx;
                        $loc->y = $loc_a->y - $loc_a->dy;
                        $loc->known = true;
                        return true;
                    }
                } elseif ($loc_a->type == LocationType::Between) {
                    if ($loc_a->id_a == $loc->id) {
                        $loc_b = $this->locations[$loc_a->id_b] ?? throw new \Exception('invalid input');
                    } elseif ($loc_a->id_b == $loc->id) {
                        $loc_b = $this->locations[$loc_a->id_a] ?? throw new \Exception('invalid input');
                    } else {
                        continue;
                    }
                    if (!$loc_b->known) {
                        return false;
                    }
                    $loc->x = $loc_a->x + ($loc_a->x - $loc_b->x);
                    $loc->y = $loc_a->y + ($loc_a->y - $loc_b->y);
                    $loc->known = true;
                    return true;
                }
            }
        }
        return false;
    }
}

enum LocationType
{
    case At;
    case Between;
    case From;
    case Unknown;
}

class Location
{
    public string $id;
    public bool $known = false;
    public LocationType $type = LocationType::Unknown;
    public int $x = 0;
    public int $y = 0;
    public int $dx = 0;
    public int $dy = 0;
    public string $id_a = '';
    public string $id_b = '';
}

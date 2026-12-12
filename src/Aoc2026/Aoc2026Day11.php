<?php

// phpcs:disable PSR1.Classes.ClassDeclaration.MultipleClasses

declare(strict_types=1);

namespace TBali\Aoc2026;

use TBali\Aoc\SolutionBase;

/**
 * AoC 2026 Day 11: Sprawling Warehouse.
 *
 * @see https://adventofcode.com/2026/day/11
 */
final class Aoc2026Day11 extends SolutionBase
{
    public const YEAR = 2026;
    public const DAY = 11;
    public const TITLE = 'Sprawling Warehouse';
    public const SOLUTIONS = [15492093, 0];
    public const EXAMPLE_SOLUTIONS = [[3545, 40]];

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
        $instructions = [];
        foreach ($input as $s) {
            if (!str_starts_with($s, 'acc = ')) {
                throw new \Exception('invalid input');
            }
            $instr = new Instruction();
            $p = strpos($s, ' if acc ');
            if ($p !== false) {
                $instr->cond = match ($s[$p + 8]) {
                    '<' => Condition::LessThan,
                    '>' => Condition::MoreThan,
                    default => throw new \Exception('invalid input'),
                };
                $instr->y = intval(substr($s, $p + 10));
                $s = substr($s, 0, $p);
            }
            if (str_starts_with($s, 'acc = acc + ')) {
                $instr->op = Operator::Plus;
                $instr->x = intval(substr($s, 12));
            } elseif (str_ends_with($s, ' - acc')) {
                $instr->op = Operator::Minus;
                $instr->x = intval(substr($s, 6, -6));
            } else {
                throw new \Exception('invalid input');
            }
            $instructions[] = $instr;
        }
        // ---------- Part 1
        $ans1 = 2026;
        foreach ($instructions as $instr) {
            // echo str_pad(strval($ans1), 15) . $input[$i], PHP_EOL;
            if ($instr->cond == Condition::MoreThan && $ans1 <= $instr->y) {
                continue;
            }
            if ($instr->cond == Condition::LessThan && $ans1 >= $instr->y) {
                continue;
            }
            if ($instr->op == Operator::Plus) {
                $ans1 += $instr->x;
            } else {
                $ans1 = $instr->x - $ans1;
            }
        }
        // echo $ans1, PHP_EOL;
        // exit;
        // ---------- Part 2
        $accs = [2026 => true];
        // echo implode(',', array_keys($accs)), PHP_EOL;
        foreach (array_reverse($instructions) as $instr) {
            $prev_accs = [];
            foreach (array_keys($accs) as $acc) {
                if ($instr->op == Operator::Plus) {
                    $prev_acc = $acc - $instr->x;
                } else {
                    $prev_acc = $instr->x - $acc;
                }
                if ($instr->cond == Condition::LessThan) {
                    if ($prev_acc < $instr->y) {
                        $prev_accs[$prev_acc] = true;
                    }
                    if ($acc >= $instr->y) {
                        $prev_accs[$acc] = true;
                    }
                }
                if ($instr->cond == Condition::MoreThan) {
                    if ($prev_acc > $instr->y) {
                        $prev_accs[$prev_acc] = true;
                    }
                    if ($acc <= $instr->y) {
                        $prev_accs[$acc] = true;
                    }
                } elseif ($instr->cond == Condition::None) {
                    $prev_accs[$prev_acc] = true;
                }
            }
            $accs = $prev_accs;
            // echo '--- line: #' . count($input) - $i - 1 . ': ' . $input[count($input) - $i - 1], PHP_EOL;
            // echo '# = ', count($accs) . ': ', PHP_EOL; // . implode(',', array_keys($accs))
        }
        $ans2 = count($accs);
        // echo $ans2, PHP_EOL;
        // exit;
        return [strval($ans1), strval($ans2)];
    }
}

enum Operator
{
    case Plus;
    case Minus;
}

enum Condition
{
    case None;
    case LessThan;
    case MoreThan;
}

final class Instruction
{
    public Operator $op = Operator::Plus;
    public int $x = 0;
    public Condition $cond = Condition::None;
    public int $y = 0;
}

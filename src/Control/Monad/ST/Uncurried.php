<?php
declare(strict_types=1);

namespace Control\Monad\ST\Uncurried;

function mkSTFn1(callable $fn): \Closure
{
    return static fn(mixed $a0): mixed => $fn($a0)();
}

function mkSTFn2(callable $fn): \Closure
{
    return static fn(mixed $a0, mixed $a1): mixed => $fn($a0, $a1)();
}

function mkSTFn3(callable $fn): \Closure
{
    return static fn(mixed $a0, mixed $a1, mixed $a2): mixed => $fn($a0, $a1, $a2)();
}

function mkSTFn4(callable $fn): \Closure
{
    return static fn(mixed $a0, mixed $a1, mixed $a2, mixed $a3): mixed => $fn($a0, $a1, $a2, $a3)();
}

function mkSTFn5(callable $fn): \Closure
{
    return static fn(mixed $a0, mixed $a1, mixed $a2, mixed $a3, mixed $a4): mixed => $fn(
        $a0,
        $a1,
        $a2,
        $a3,
        $a4,
    )();
}

function mkSTFn6(callable $fn): \Closure
{
    return static fn(mixed $a0, mixed $a1, mixed $a2, mixed $a3, mixed $a4, mixed $a5): mixed => $fn(
        $a0,
        $a1,
        $a2,
        $a3,
        $a4,
        $a5,
    )();
}

function mkSTFn7(callable $fn): \Closure
{
    return static fn(
        mixed $a0,
        mixed $a1,
        mixed $a2,
        mixed $a3,
        mixed $a4,
        mixed $a5,
        mixed $a6,
    ): mixed => $fn($a0, $a1, $a2, $a3, $a4, $a5, $a6)();
}

function mkSTFn8(callable $fn): \Closure
{
    return static fn(
        mixed $a0,
        mixed $a1,
        mixed $a2,
        mixed $a3,
        mixed $a4,
        mixed $a5,
        mixed $a6,
        mixed $a7,
    ): mixed => $fn($a0, $a1, $a2, $a3, $a4, $a5, $a6, $a7)();
}

function mkSTFn9(callable $fn): \Closure
{
    return static fn(
        mixed $a0,
        mixed $a1,
        mixed $a2,
        mixed $a3,
        mixed $a4,
        mixed $a5,
        mixed $a6,
        mixed $a7,
        mixed $a8,
    ): mixed => $fn($a0, $a1, $a2, $a3, $a4, $a5, $a6, $a7, $a8)();
}

function mkSTFn10(callable $fn): \Closure
{
    return static fn(
        mixed $a0,
        mixed $a1,
        mixed $a2,
        mixed $a3,
        mixed $a4,
        mixed $a5,
        mixed $a6,
        mixed $a7,
        mixed $a8,
        mixed $a9,
    ): mixed => $fn($a0, $a1, $a2, $a3, $a4, $a5, $a6, $a7, $a8, $a9)();
}

function runSTFn1(callable $fn, mixed $a0): \Closure
{
    return static fn(): mixed => $fn($a0);
}

function runSTFn2(callable $fn, mixed $a0, mixed $a1): \Closure
{
    return static fn(): mixed => $fn($a0, $a1);
}

function runSTFn3(callable $fn, mixed $a0, mixed $a1, mixed $a2): \Closure
{
    return static fn(): mixed => $fn($a0, $a1, $a2);
}

function runSTFn4(callable $fn, mixed $a0, mixed $a1, mixed $a2, mixed $a3): \Closure
{
    return static fn(): mixed => $fn($a0, $a1, $a2, $a3);
}

function runSTFn5(callable $fn, mixed $a0, mixed $a1, mixed $a2, mixed $a3, mixed $a4): \Closure
{
    return static fn(): mixed => $fn($a0, $a1, $a2, $a3, $a4);
}

function runSTFn6(
    callable $fn,
    mixed $a0,
    mixed $a1,
    mixed $a2,
    mixed $a3,
    mixed $a4,
    mixed $a5,
): \Closure {
    return static fn(): mixed => $fn($a0, $a1, $a2, $a3, $a4, $a5);
}

function runSTFn7(
    callable $fn,
    mixed $a0,
    mixed $a1,
    mixed $a2,
    mixed $a3,
    mixed $a4,
    mixed $a5,
    mixed $a6,
): \Closure {
    return static fn(): mixed => $fn($a0, $a1, $a2, $a3, $a4, $a5, $a6);
}

function runSTFn8(
    callable $fn,
    mixed $a0,
    mixed $a1,
    mixed $a2,
    mixed $a3,
    mixed $a4,
    mixed $a5,
    mixed $a6,
    mixed $a7,
): \Closure {
    return static fn(): mixed => $fn($a0, $a1, $a2, $a3, $a4, $a5, $a6, $a7);
}

function runSTFn9(
    callable $fn,
    mixed $a0,
    mixed $a1,
    mixed $a2,
    mixed $a3,
    mixed $a4,
    mixed $a5,
    mixed $a6,
    mixed $a7,
    mixed $a8,
): \Closure {
    return static fn(): mixed => $fn($a0, $a1, $a2, $a3, $a4, $a5, $a6, $a7, $a8);
}

function runSTFn10(
    callable $fn,
    mixed $a0,
    mixed $a1,
    mixed $a2,
    mixed $a3,
    mixed $a4,
    mixed $a5,
    mixed $a6,
    mixed $a7,
    mixed $a8,
    mixed $a9,
): \Closure {
    return static fn(): mixed => $fn($a0, $a1, $a2, $a3, $a4, $a5, $a6, $a7, $a8, $a9);
}

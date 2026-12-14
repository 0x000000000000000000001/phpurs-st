<?php
declare(strict_types=1);

namespace Control\Monad\ST\Internal;

function map_(callable $f, callable $a): \Closure
{
    return static function () use ($f, $a): mixed {
        return $f($a());
    };
}

function bind_(callable $a, callable $f): \Closure
{
    return static function () use ($a, $f): mixed {
        return $f($a())();
    };
}

function pure_(mixed $a): \Closure
{
    return static function () use ($a): mixed {
        return $a;
    };
}

#[\PhpursExport('new')]
function newRef(mixed $val): \Closure
{
    return static function () use ($val): object {
        return (object) ['value' => $val];
    };
}

function read(object $ref): \Closure
{
    return static function () use ($ref): mixed {
        return $ref->value;
    };
}

function modifyImpl(callable $f, object $ref): \Closure
{
    return static function () use ($f, $ref): mixed {
        $t = $f($ref->value);
        $ref->value = $t->state;
        return $t->value;
    };
}

function write(mixed $val, object $ref): \Closure
{
    return static function () use ($val, $ref): mixed {
        $ref->value = $val;
        return $val;
    };
}

function run(callable $f): mixed
{
    return $f();
}

#[\PhpursExport('while')]
function whileLoop(callable $f, callable $a): \Closure
{
    return static function () use ($f, $a): void {
        while ($f()) {
            $a();
        }
    };
}

#[\PhpursExport('for')]
function forLoop(int $lo, int $hi, callable $f): \Closure
{
    return static function () use ($lo, $hi, $f): void {
        for ($i = $lo; $i < $hi; $i++) {
            $f($i)();
        }
    };
}

#[\PhpursExport('foreach')]
function foreachLoop(array $as, callable $f): \Closure
{
    return static function () use ($as, $f): void {
        foreach ($as as $a) {
            $f($a)();
        }
    };
}

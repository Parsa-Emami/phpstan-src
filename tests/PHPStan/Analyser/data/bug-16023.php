<?php

namespace Bug16023;

use function PHPStan\Testing\assertNativeType;
use function PHPStan\Testing\assertType;

function literalMatch(): void
{
	$subject = 123;
	assertType("'a'", match ($subject) {
		123 => 'a',
		default => 'b',
	});
}

/** @param 123|456 $subject */
function reachableDefault(int $subject): void
{
	assertType("'a'|'b'", match ($subject) {
		123 => 'a',
		default => 'b',
	});
}

/** @param 123 $subject */
function nativeDefaultRemainsReachable(int $subject): void
{
	assertNativeType("'a'|'b'", match ($subject) {
		123 => 'a',
		default => 'b',
	});
}

function defaultBeforeMatchingCase(): void
{
	$subject = 123;
	assertType("'a'", match ($subject) {
		default => 'b',
		123 => 'a',
	});
}

function defaultOnly(int $subject): void
{
	assertType("'fallback'", match ($subject) {
		default => 'fallback',
	});
}

function independentLiteralUnions(bool $left, bool $right): void
{
	$subject = $left ? 123 : 456;
	$candidate = $right ? 123 : 456;
	assertType("'a'|'b'", match ($subject) {
		$candidate => 'a',
		default => 'b',
	});
	assertNativeType("'a'|'b'", match ($subject) {
		default => 'b',
		$candidate => 'a',
	});
}

function independentMixedUnions(bool $left, bool $right, string $first, string $second): void
{
	$subject = $left ? 123 : $first;
	$candidate = $right ? 123 : $second;
	assertType("'a'|'b'", match ($subject) {
		$candidate => 'a',
		default => 'b',
	});
}

function distinctScalarKinds(): void
{
	$subject = 123;
	assertType("'b'", match ($subject) {
		'123' => 'a',
		default => 'b',
	});
}

<?php

/*
 * This file is part of Bom.
 *     (c) Fabrice de Stefanis / https://github.com/fab2s/Bom
 * This source file is licensed under the MIT license which you will
 * find in the LICENSE file or at https://opensource.org/licenses/MIT
 */

namespace fab2s\Bom\Tests;

use fab2s\Bom\Bom;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * Class BomTest
 */
#[CoversClass(Bom::class)]
class BomTest extends TestCase
{
    #[DataProvider('extractData')]
    public function test_extract(string $input, ?string $bom, string $encoding)
    {
        $this->assertSame(Bom::extract($input), $bom, $encoding);
    }

    #[DataProvider('dropData')]
    public function test_drop(string $input, ?string $bom, string $encoding)
    {
        $this->assertSame(Bom::drop($input), $bom, $encoding);
    }

    public static function extractData(): array
    {
        $string = "I am an irrelevant string\n which content does not matter";
        $result = [];

        foreach (Bom::getBoms() as $encoding => $bom) {
            // no BOM case
            $result[] = [
                $string,
                null,
                $encoding,
            ];

            $result[] = [
                "$bom$string",
                $bom,
                $encoding,
            ];

            $result[] = [
                "$bom $string",
                $bom,
                $encoding,
            ];

            $result[] = [
                "$bom\n$string",
                $bom,
                $encoding,
            ];

            $result[] = [
                " $bom$string",
                null,
                $encoding,
            ];
        }

        return $result;
    }

    public static function dropData(): array
    {
        $string = "I am yet another irrelevant string\n which content does not matter";
        $result = [];

        foreach (Bom::getBoms() as $encoding => $bom) {
            // no BOM case
            $result[] = [
                $string,
                $string,
                $encoding,
            ];

            $result[] = [
                "$bom$string",
                $string,
                $encoding,
            ];

            $result[] = [
                "$bom $string",
                " $string",
                $encoding,
            ];

            $result[] = [
                "$bom\n$string",
                "\n$string",
                $encoding,
            ];

            $result[] = [
                " $bom$string",
                " $bom$string",
                $encoding,
            ];
        }

        return $result;
    }
}

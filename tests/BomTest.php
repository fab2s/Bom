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

    public function test_get_boms()
    {
        $this->assertSame([
            Bom::ENC_UTF8     => Bom::BOM_UTF8,
            Bom::ENC_UTF16_BE => Bom::BOM_UTF16_BE,
            Bom::ENC_UTF16_LE => Bom::BOM_UTF16_LE,
            Bom::ENC_UTF32_BE => Bom::BOM_UTF32_BE,
            Bom::ENC_UTF32_LE => Bom::BOM_UTF32_LE,
        ], Bom::getBoms());
    }

    public function test_get_bom_encoding()
    {
        foreach (Bom::getBoms() as $encoding => $bom) {
            $this->assertSame($encoding, Bom::getBomEncoding($bom));
        }

        $this->assertNull(Bom::getBomEncoding('not a bom'));
    }

    public function test_get_encoding_bom()
    {
        foreach (Bom::getBoms() as $encoding => $bom) {
            $this->assertSame($bom, Bom::getEncodingBom($encoding));
        }

        $this->assertNull(Bom::getEncodingBom('NOT-AN-ENCODING'));
    }
}

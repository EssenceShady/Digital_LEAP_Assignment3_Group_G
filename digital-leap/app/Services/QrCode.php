<?php
declare(strict_types=1);

namespace Leap\Services;

/**
 * QR encoder for the install guide.
 *
 * Byte mode, error correction level L, versions 1 to 5, returned as SVG. Levels
 * L of versions 1 to 5 are each a single Reed-Solomon block, which keeps the
 * builder small enough to audit. Written in-house on purpose: the exhibition
 * network cannot reach a QR service, and the project ships no front-end
 * libraries.
 */
final class QrCode
{
    /** @var array<int,int> version => modules per side */
    private const SIZE = [1 => 21, 2 => 25, 3 => 29, 4 => 33, 5 => 37];
    /** @var array<int,int> version => data codewords in the single block */
    private const DATA = [1 => 19, 2 => 34, 3 => 55, 4 => 80, 5 => 108];
    /** @var array<int,int> version => error correction codewords */
    private const EC = [1 => 7, 2 => 10, 3 => 15, 4 => 20, 5 => 26];
    /** @var array<int,int> version => alignment pattern centre, 0 for none */
    private const ALIGN = [1 => 0, 2 => 18, 3 => 22, 4 => 26, 5 => 30];

    private const LEVEL_BITS = 0b01;
    private const GENERATOR_POLY = 0b10100110111;
    private const FORMAT_MASK = 0b101010000010010;

    /** @var array<int,int>|null */
    private static ?array $exp = null;
    /** @var array<int,int>|null */
    private static ?array $log = null;

    /** Longest text this builder can encode, in bytes. */
    public static function capacity(): int
    {
        return self::DATA[5] - 2;
    }

    public static function fits(string $text): bool
    {
        return self::versionFor(strlen($text)) > 0;
    }

    /**
     * @return list<list<int>> 0/1 modules, outer margin excluded
     */
    public static function matrix(string $text): array
    {
        $version = self::versionFor(strlen($text));
        if ($version === 0) {
            throw new \InvalidArgumentException('Text is longer than version 5 can hold.');
        }
        $size = self::SIZE[$version];

        $function = array_fill(0, $size, array_fill(0, $size, false));
        $base = array_fill(0, $size, array_fill(0, $size, 0));
        self::drawFunctionPatterns($base, $function, $version, $size);

        $bits = self::stream($text, $version);
        $all = array_merge($bits, self::errorCorrection($bits, self::EC[$version]));
        self::placeData($base, $function, $all, $size);

        $best = null;
        $bestScore = PHP_INT_MAX;
        for ($mask = 0; $mask < 8; $mask++) {
            $candidate = $base;
            for ($row = 0; $row < $size; $row++) {
                for ($col = 0; $col < $size; $col++) {
                    if (!$function[$row][$col] && self::maskHit($mask, $row, $col)) {
                        $candidate[$row][$col] ^= 1;
                    }
                }
            }
            self::drawFormat($candidate, $mask, $size);
            $score = self::penalty($candidate, $size);
            if ($score < $bestScore) {
                $bestScore = $score;
                $best = $candidate;
            }
        }
        /** @var list<list<int>> $best */
        return $best;
    }

    public static function svg(string $text, int $module = 6, int $margin = 4): string
    {
        if (!self::fits($text)) {
            return '';
        }
        $matrix = self::matrix($text);
        $side = count($matrix);

        $path = '';
        foreach ($matrix as $row => $line) {
            $col = 0;
            while ($col < $side) {
                if ($line[$col] === 0) {
                    $col++;
                    continue;
                }
                $start = $col;
                while ($col < $side && $line[$col] === 1) {
                    $col++;
                }
                $run = $col - $start;
                $x = ($margin + $start) * $module;
                $y = ($margin + $row) * $module;
                $path .= 'M' . $x . ' ' . $y . 'h' . ($run * $module)
                    . 'v' . $module . 'h-' . ($run * $module) . 'z';
            }
        }

        $span = ($side + 2 * $margin) * $module;
        return '<svg xmlns="http://www.w3.org/2000/svg" width="' . $span . '" height="' . $span
            . '" viewBox="0 0 ' . $span . ' ' . $span . '" aria-hidden="true" focusable="false">'
            . '<rect width="' . $span . '" height="' . $span . '" fill="#ffffff"/>'
            . '<path fill="#0b0b0b" d="' . $path . '"/></svg>';
    }

    private static function versionFor(int $length): int
    {
        foreach (self::DATA as $version => $codewords) {
            // 4 mode bits + 8 length bits (byte mode, versions 1-9) + the payload.
            if (intdiv(12 + 8 * $length + 7, 8) <= $codewords) {
                return $version;
            }
        }
        return 0;
    }

    /** @return list<int> codewords, 8 bits each */
    private static function stream(string $text, int $version): array
    {
        $bits = self::bits(0b0100, 4) . self::bits(strlen($text), 8);
        for ($i = 0, $len = strlen($text); $i < $len; $i++) {
            $bits .= self::bits(ord($text[$i]), 8);
        }
        $capacity = self::DATA[$version] * 8;
        $bits .= str_repeat('0', min(4, $capacity - strlen($bits)));
        if (strlen($bits) % 8 !== 0) {
            $bits .= str_repeat('0', 8 - strlen($bits) % 8);
        }
        $codewords = [];
        foreach (str_split($bits, 8) as $byte) {
            $codewords[] = (int) bindec($byte);
        }
        $pad = [0xEC, 0x11];
        $next = 0;
        while (count($codewords) < self::DATA[$version]) {
            $codewords[] = $pad[$next++ % 2];
        }
        return $codewords;
    }

    private static function bits(int $value, int $width): string
    {
        return str_pad(decbin($value), $width, '0', STR_PAD_LEFT);
    }

    /** @param array<array<int,bool>> $function */
    private static function drawFunctionPatterns(array &$base, array &$function, int $version, int $size): void
    {
        self::placeFinder($base, $function, 0, 0, $size);
        self::placeFinder($base, $function, 0, $size - 7, $size);
        self::placeFinder($base, $function, $size - 7, 0, $size);

        for ($i = 8; $i < $size - 8; $i++) {
            $dark = $i % 2 === 0 ? 1 : 0;
            $base[6][$i] = $dark;
            $function[6][$i] = true;
            $base[$i][6] = $dark;
            $function[$i][6] = true;
        }

        $centre = self::ALIGN[$version];
        if ($centre > 0) {
            self::placeAlignment($base, $function, $centre, $centre);
        }

        for ($i = 0; $i <= 8; $i++) {
            $function[8][$i] = true;
            $function[$i][8] = true;
        }
        for ($i = 0; $i < 8; $i++) {
            $function[8][$size - 1 - $i] = true;
            $function[$size - 1 - $i][8] = true;
        }
        $base[$size - 8][8] = 1;
        $function[$size - 8][8] = true;
    }

    /** @param array<array<int,bool>> $function */
    private static function placeFinder(array &$base, array &$function, int $row, int $col, int $size): void
    {
        for ($r = -1; $r <= 7; $r++) {
            for ($c = -1; $c <= 7; $c++) {
                $y = $row + $r;
                $x = $col + $c;
                if ($y < 0 || $x < 0 || $y >= $size || $x >= $size) {
                    continue;
                }
                $ring = ($r >= 0 && $r <= 6 && ($c === 0 || $c === 6))
                    || ($c >= 0 && $c <= 6 && ($r === 0 || $r === 6));
                $core = $r >= 2 && $r <= 4 && $c >= 2 && $c <= 4;
                $base[$y][$x] = ($ring || $core) ? 1 : 0;
                $function[$y][$x] = true;
            }
        }
    }

    /** @param array<array<int,bool>> $function */
    private static function placeAlignment(array &$base, array &$function, int $row, int $col): void
    {
        for ($r = -2; $r <= 2; $r++) {
            for ($c = -2; $c <= 2; $c++) {
                $base[$row + $r][$col + $c] = max(abs($r), abs($c)) !== 1 ? 1 : 0;
                $function[$row + $r][$col + $c] = true;
            }
        }
    }

    /** @param array<array<int,bool>> $function @param list<int> $codewords */
    private static function placeData(array &$base, array $function, array $codewords, int $size): void
    {
        $up = true;
        $index = 0;
        for ($col = $size - 1; $col >= 1; $col -= 2) {
            if ($col === 6) {
                $col = 5;
            }
            for ($step = 0; $step < $size; $step++) {
                $row = $up ? $size - 1 - $step : $step;
                for ($offset = 0; $offset < 2; $offset++) {
                    $x = $col - $offset;
                    if ($function[$row][$x]) {
                        continue;
                    }
                    $codeword = $codewords[intdiv($index, 8)] ?? 0;
                    $base[$row][$x] = (int) (($codeword >> (7 - $index % 8)) & 1);
                    $index++;
                }
            }
            $up = !$up;
        }
    }

    /** @param list<int> $codewords @return list<int> */
    private static function errorCorrection(array $codewords, int $count): array
    {
        self::tables();
        $generator = self::rsGenerator($count);
        $remainder = array_fill(0, $count, 0);
        foreach ($codewords as $byte) {
            $factor = $byte ^ $remainder[0];
            array_shift($remainder);
            $remainder[] = 0;
            for ($i = 0; $i < $count; $i++) {
                $remainder[$i] ^= self::multiply($generator[$i + 1], $factor);
            }
        }
        return $remainder;
    }

    /** @return list<int> monic generator, highest degree first */
    private static function rsGenerator(int $count): array
    {
        $poly = [1];
        for ($i = 0; $i < $count; $i++) {
            $next = array_fill(0, count($poly) + 1, 0);
            foreach ($poly as $degree => $coefficient) {
                $next[$degree] ^= $coefficient;
                $next[$degree + 1] ^= self::multiply($coefficient, self::$exp[$i]);
            }
            $poly = $next;
        }
        return $poly;
    }

    private static function tables(): void
    {
        if (self::$exp !== null) {
            return;
        }
        $exp = array_fill(0, 512, 0);
        $log = array_fill(0, 256, 0);
        $value = 1;
        for ($i = 0; $i < 255; $i++) {
            $exp[$i] = $value;
            $log[$value] = $i;
            $value <<= 1;
            if ($value & 0x100) {
                $value ^= 0x11D;
            }
        }
        for ($i = 255; $i < 512; $i++) {
            $exp[$i] = $exp[$i - 255];
        }
        self::$exp = $exp;
        self::$log = $log;
    }

    private static function multiply(int $a, int $b): int
    {
        if ($a === 0 || $b === 0) {
            return 0;
        }
        return self::$exp[self::$log[$a] + self::$log[$b]];
    }

    /** @param array<array<int,int>> $matrix */
    private static function drawFormat(array &$matrix, int $mask, int $size): void
    {
        $data = (self::LEVEL_BITS << 3) | $mask;
        $remainder = $data << 10;
        for ($i = 14; $i >= 10; $i--) {
            if ((($remainder >> $i) & 1) === 1) {
                $remainder ^= self::GENERATOR_POLY << ($i - 10);
            }
        }
        $bits = (($data << 10) | $remainder) ^ self::FORMAT_MASK;

        for ($i = 0; $i <= 5; $i++) {
            $matrix[$i][8] = (int) (($bits >> $i) & 1);
        }
        $matrix[7][8] = (int) (($bits >> 6) & 1);
        $matrix[8][8] = (int) (($bits >> 7) & 1);
        $matrix[8][7] = (int) (($bits >> 8) & 1);
        for ($i = 9; $i < 15; $i++) {
            $matrix[8][14 - $i] = (int) (($bits >> $i) & 1);
        }
        for ($i = 0; $i < 8; $i++) {
            $matrix[8][$size - 1 - $i] = (int) (($bits >> $i) & 1);
        }
        for ($i = 8; $i < 15; $i++) {
            $matrix[$size - 15 + $i][8] = (int) (($bits >> $i) & 1);
        }
    }

    private static function maskHit(int $mask, int $row, int $col): bool
    {
        switch ($mask) {
            case 0:
                return ($row + $col) % 2 === 0;
            case 1:
                return $row % 2 === 0;
            case 2:
                return $col % 3 === 0;
            case 3:
                return ($row + $col) % 3 === 0;
            case 4:
                return (intdiv($row, 2) + intdiv($col, 3)) % 2 === 0;
            case 5:
                return (($row * $col) % 2) + (($row * $col) % 3) === 0;
            case 6:
                return ((($row * $col) % 2) + (($row * $col) % 3)) % 2 === 0;
            default:
                return ((($row + $col) % 2) + (($row * $col) % 3)) % 2 === 0;
        }
    }

    /** @param array<array<int,int>> $matrix */
    private static function penalty(array $matrix, int $size): int
    {
        $score = 0;
        $dark = 0;
        for ($line = 0; $line < $size; $line++) {
            $rowRun = 1;
            $colRun = 1;
            for ($step = 1; $step < $size; $step++) {
                if ($matrix[$line][$step] === $matrix[$line][$step - 1]) {
                    $rowRun++;
                } else {
                    $score += $rowRun >= 5 ? 3 + $rowRun - 5 : 0;
                    $rowRun = 1;
                }
                if ($matrix[$step][$line] === $matrix[$step - 1][$line]) {
                    $colRun++;
                } else {
                    $score += $colRun >= 5 ? 3 + $colRun - 5 : 0;
                    $colRun = 1;
                }
            }
            $score += $rowRun >= 5 ? 3 + $rowRun - 5 : 0;
            $score += $colRun >= 5 ? 3 + $colRun - 5 : 0;
            $dark += array_sum($matrix[$line]);
        }

        for ($row = 0; $row < $size - 1; $row++) {
            for ($col = 0; $col < $size - 1; $col++) {
                $value = $matrix[$row][$col];
                if ($value === $matrix[$row][$col + 1]
                    && $value === $matrix[$row + 1][$col]
                    && $value === $matrix[$row + 1][$col + 1]) {
                    $score += 3;
                }
            }
        }

        $needle = '10111010000';
        $reverse = '00001011101';
        for ($line = 0; $line < $size; $line++) {
            $rowBits = '';
            $colBits = '';
            for ($step = 0; $step < $size; $step++) {
                $rowBits .= (string) $matrix[$line][$step];
                $colBits .= (string) $matrix[$step][$line];
            }
            foreach ([$rowBits, $colBits] as $bits) {
                $score += 40 * (substr_count($bits, $needle) + substr_count($bits, $reverse));
            }
        }

        $total = $size * $size;
        $score += 10 * (int) floor(abs(($dark / $total) * 100 - 50) / 5);
        return $score;
    }
}

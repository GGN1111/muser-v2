<?php

namespace App\Support;

/**
 * A simple drawn cover for music without a picture.
 * The same name always gets the same drawing.
 */
class CoverArt
{
    /** Background, main shape, detail. */
    private const COLORS = [
        ['#3a2140', '#ff7a59', '#f5d08a'], ['#143c44', '#5fd0c5', '#f4e6c1'],
        ['#1f2c52', '#f2a65a', '#e9ecf5'], ['#40281c', '#e8b647', '#f3dcc2'],
        ['#4a1a2a', '#ff5d73', '#ffd3c4'], ['#23402d', '#9ad17b', '#f1efc9'],
        ['#2b2358', '#a08bff', '#f7c8e0'], ['#16324f', '#58a6e8', '#ffe1a8'],
    ];

    /** %1$s, %2$s and %3$s are the three colors. */
    private const SHAPES = [
        '<circle cx="50" cy="62" r="30" fill="%2$s"/><path d="M0 62H100V100H0Z" fill="%1$s"/><path d="M0 70H100M0 80H100M0 90H100" stroke="%3$s" stroke-width="2"/>',
        '<path d="M0 100A50 50 0 0 1 100 100Z" fill="%2$s"/><path d="M20 100A30 30 0 0 1 80 100Z" fill="%3$s"/><circle cx="74" cy="26" r="9" fill="%3$s"/>',
        '<path d="M16 16H46V84H16Z" fill="%2$s"/><path d="M54 38H84V84H54Z" fill="%3$s"/>',
        '<circle cx="38" cy="50" r="26" fill="%2$s"/><circle cx="64" cy="50" r="26" fill="none" stroke="%3$s" stroke-width="5"/>',
        '<path d="M50 14 86 82H14Z" fill="%2$s"/><circle cx="50" cy="60" r="11" fill="%3$s"/>',
        '<path d="M0 60Q25 34 50 60T100 60V100H0Z" fill="%2$s"/><path d="M0 78Q25 56 50 78T100 78V100H0Z" fill="%3$s"/>',
    ];

    public static function url(string $name): string
    {
        $number = crc32($name);
        [$back, $main, $detail] = self::COLORS[$number % count(self::COLORS)];
        $shape = self::SHAPES[intdiv($number, count(self::COLORS)) % count(self::SHAPES)];

        $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100">'
            ."<path d=\"M0 0H100V100H0Z\" fill=\"{$back}\"/>".sprintf($shape, $back, $main, $detail).'</svg>';

        return 'data:image/svg+xml;base64,'.base64_encode($svg);
    }
}

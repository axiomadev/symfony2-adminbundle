<?php

namespace Axioma\AdminBundle\Tests\Utils;

use Axioma\AdminBundle\Utils\StringUtils;

/**
 * Class StringUtilsTest
 */
class StringUtilsTest extends \PHPUnit_Framework_TestCase
{
    /**
     * @dataProvider slugsProvider
     */
    public function testSlugifyDefault($text, $expectedSlug) {
            $slug = StringUtils::slugify($text);
            $this->assertEquals($expectedSlug, $slug);
    }

    public function testSlugifyOptions() {
        $text = ' This is. a Slugify  test!!';

        $slug = StringUtils::slugify($text, '_');
        $this->assertEquals('this_is_a_slugify_test', $slug);

        $slug = StringUtils::slugify($text, '-', false);
        $this->assertEquals('This-is-a-Slugify-test', $slug);

        $text = '  Пшеничная-каша
            со щукой.  ';

        $slug = StringUtils::slugify($text, '-', true, 17);
        $this->assertEquals('pshenichnaya-kash', $slug);

        $slug = StringUtils::slugify($text, '-', true, 18);
        $this->assertEquals('pshenichnaya-kasha', $slug);

        $slug = StringUtils::slugify($text, '-', true, 19);
        $this->assertEquals('pshenichnaya-kasha', $slug);

        $slug = StringUtils::slugify($text, '-', true, 20);
        $this->assertEquals('pshenichnaya-kasha-s', $slug);

        $slug = StringUtils::slugify($text, '-', true, -3);
        $this->assertEquals('pshenichnaya-kasha-so-shuk', $slug);
    }

    public function slugsProvider()
    {
        return [
            [null, null],
            ['', null],
            [' ', null],
            ['  ltrim test', 'ltrim-test'],
            ['rtrim test  ', 'rtrim-test'],
            ['   trim test   ', 'trim-test'],
            ['абвгдеёжзийклмнопрстуфхцчшщъыьэюя', 'abvgdeezhziyklmnoprstufhcchshshyeyuya'],
            ['АБВГДЕЁЖЗИЙКЛМНОПРСТУФХЦЧШЩЪЫЬЭЮЯ', 'abvgdeezhziyklmnoprstufhcchshshyeyuya'],
            ['special characters (#?@$%^&*) are also ASCII', 'special-characters-are-also-ascii'],
            ['I’d never say where I\'ve gone before', 'id-never-say-where-ive-gone-before'],
            ['C\'est la vie.', 'cest-la-vie'],
            ['Àddîñg áçćèńtš tô Éñgłïśh íš śīłłÿ!', 'adding-accents-to-english-is-silly'],
            ['Is ♬ ♫ ♪ ♩ a melody or just noise?', 'is-a-melody-or-just-noise'],
            //['美国', 'Mei-Guo'], Chinese is not supported
        ];
    }
}

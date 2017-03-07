<?php

namespace Axioma\AdminBundle\Utils;

/**
 * Class StringUtils
 */
class StringUtils
{
    /**
     * Slugify string
     *
     * @param string      $text
     * @param string      $delimiter
     * @param boolean     $lowercase
     * @param int|boolean $limit
     *
     * @return string|null
     */
    static public function slugify($text, $delimiter = '-', $lowercase = true, $limit = false)
    {
        $text = mb_convert_encoding((string) $text, 'UTF-8', mb_list_encodings());

        // remove english apostrophe
        $text = preg_replace('~([\\pL])[\'’]([\\pL])~u', '$1$2', $text);

        // replace non letter or digits by $delimiter
        $text = preg_replace('~[^\\pL\d]+~u', $delimiter, $text);

        // remove unwanted double delimiters
        if ($delimiter === '-' || $delimiter === '_') {
            $pcreDelimiter = $delimiter === '-' ? '\\' . $delimiter : $delimiter;
            $text = preg_replace('~' . $pcreDelimiter . $pcreDelimiter . '+~', $delimiter, $text);
        }

        // transliterate
        $text = self::transliterate($text);

        // trim and limit string length if needed
        if (is_int($limit) && $limit !== 0) {
            $text = ltrim($text, $delimiter);
            $text = mb_substr($text, 0, $limit, 'UTF-8');
            $text = rtrim($text, $delimiter);
        } else {
            $text = trim($text, $delimiter);
        }

        // remove unwanted characters
        $text = preg_replace('~[^-\w]+~', '', $text);

        // lowercase
        if ($lowercase) {
            $text = mb_strtolower($text, 'UTF-8');
        }

        if (empty($text)) {
            return null;
        }

        return $text;
    }

    /**
     * Function for underscore string
     *
     * @param $str
     * @return string
     */
    static public function underscoreName($str){
        return $name = strtolower(preg_replace('/([a-z])([A-Z])/', '$1_$2', $str));
    }

    /**
     * Function for camelCase string
     *
     * @param $str
     * @param bool $ucfirst
     * @return mixed|string
     */
    static public function camelcaseName($str, $ucfirst = true){

        $i = array("-","_");
        $str = preg_replace('/([a-z])([A-Z])/', "\\1 \\2", $str);
        $str = preg_replace('@[^a-zA-Z0-9\-_ ]+@', '', $str);
        $str = str_replace($i, ' ', $str);
        $str = str_replace(' ', '', ucwords(strtolower($str)));

        if(!$ucfirst) {
            $str = strtolower(substr($str, 0, 1)) . substr($str, 1);
        }

        return $str;
    }

    /**
     * @param string $string
     *
     * @return string
     */
    static public function transliterate($string)
    {
        $trans = [
            // Russian
            'А' => 'A',
            'Б' => 'B',
            'В' => 'V',
            'Г' => 'G',
            'Д' => 'D',
            'Е' => 'E',
            'Ё' => 'E',
            'Ж' => 'Zh',
            'З' => 'Z',
            'И' => 'I',
            'Й' => 'Y',
            'К' => 'K',
            'Л' => 'L',
            'М' => 'M',
            'Н' => 'N',
            'О' => 'O',
            'П' => 'P',
            'Р' => 'R',
            'С' => 'S',
            'Т' => 'T',
            'У' => 'U',
            'Ф' => 'F',
            'Х' => 'H',
            'Ц' => 'C',
            'Ч' => 'Ch',
            'Ш' => 'Sh',
            'Щ' => 'Sh',
            'Ъ' => '',
            'Ы' => 'Y',
            'Ь' => '',
            'Э' => 'E',
            'Ю' => 'Yu',
            'Я' => 'Ya',
            'а' => 'a',
            'б' => 'b',
            'в' => 'v',
            'г' => 'g',
            'д' => 'd',
            'е' => 'e',
            'ё' => 'e',
            'ж' => 'zh',
            'з' => 'z',
            'и' => 'i',
            'й' => 'y',
            'к' => 'k',
            'л' => 'l',
            'м' => 'm',
            'н' => 'n',
            'о' => 'o',
            'п' => 'p',
            'р' => 'r',
            'с' => 's',
            'т' => 't',
            'у' => 'u',
            'ф' => 'f',
            'х' => 'h',
            'ц' => 'c',
            'ч' => 'ch',
            'ш' => 'sh',
            'щ' => 'sh',
            'ъ' => '',
            'ы' => 'y',
            'ь' => '',
            'э' => 'e',
            'ю' => 'yu',
            'я' => 'ya',
            // East/West European
            'Š' => 'S',
            'š' => 's',
            'Ž' => 'Z',
            'ž' => 'z',
            'Ā' => 'A',
            'À' => 'A',
            'Á' => 'A',
            'Â' => 'A',
            'Ã' => 'A',
            'Ä' => 'Ae',
            'Å' => 'A',
            'Ą' => 'A',
            'Æ' => 'A',
            'Č' => 'C',
            'Ç' => 'C',
            'Ć' => 'c',
            'Ē' => 'E',
            'È' => 'E',
            'É' => 'E',
            'Ê' => 'E',
            'Ë' => 'E',
            'Ę' => 'E',
            'Ģ' => 'g',
            'Ī' => 'I',
            'Ì' => 'I',
            'Í' => 'I',
            'Î' => 'I',
            'Ï' => 'I',
            'Ķ' => 'K',
            'Ļ' => 'L',
            'Ł' => 'L',
            'Ņ' => 'N',
            'Ñ' => 'N',
            'Ń' => 'N',
            'Ò' => 'O',
            'Ó' => 'O',
            'Ô' => 'O',
            'Õ' => 'O',
            'Ő' => 'O',
            'Ö' => 'Oe',
            'Ø' => 'O',
            'Ś' => 'S',
            'Ū' => 'U',
            'Ù' => 'U',
            'Ú' => 'U',
            'Û' => 'U',
            'Ű' => 'U',
            'Ü' => 'Ue',
            'ü' => 'ue',
            'Ý' => 'Y',
            'Ź' => 'Zh',
            'Ż' => 'Zh',
            'Þ' => 'B',
            'ß' => 'ss',
            'ā' => 'a',
            'à' => 'a',
            'á' => 'a',
            'â' => 'a',
            'ã' => 'a',
            'ä' => 'ae',
            'å' => 'a',
            'ą' => 'a',
            'æ' => 'a',
            'č' => 'c',
            'ç' => 'c',
            'ć' => 'c',
            'ē' => 'e',
            'è' => 'e',
            'é' => 'e',
            'ê' => 'e',
            'ë' => 'e',
            'ę' => 'e',
            'ģ' => 'g',
            'ī' => 'i',
            'ì' => 'i',
            'í' => 'i',
            'î' => 'i',
            'ï' => 'i',
            'ð' => 'o',
            'ķ' => 'k',
            'ļ' => 'l',
            'ł' => 'l',
            'ņ' => 'n',
            'ñ' => 'n',
            'ń' => 'n',
            'ò' => 'o',
            'ó' => 'o',
            'ô' => 'o',
            'õ' => 'o',
            'ő' => 'o',
            'ö' => 'oe',
            'ø' => 'o',
            'ś' => 's',
            'ū' => 'u',
            'ù' => 'u',
            'ú' => 'u',
            'û' => 'u',
            'ű' => 'u',
            'ý' => 'y',
            'þ' => 'b',
            'ÿ' => 'y',
            'ź' => 'zh',
            'ż' => 'zh',
        ];

        return strtr($string, $trans);
    }
}

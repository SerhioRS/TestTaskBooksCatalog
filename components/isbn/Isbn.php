<?php
namespace app\components\isbn;

class Isbn {
    public static function generate(string $prefix = '978', string $group = '5'): string {
        $result = $prefix . $group;

        while(strlen($result) < 12) {
            $result .= (string)random_int(0, 9);
        }

        $controlSum = self::calcControlSum((int)$result);

        return $result . $controlSum;
    }

    private static function isEven(int $num): bool {
        return $num % 2 === 0;
    }

    private static function calcControlSum(string $isbn): int {
        $sum = 0;

        for($i = 0; $i < 12; $i++) {
            $currentNum = (int)$isbn[$i];
            $sum += self::isEven($i) ? $currentNum : $currentNum * 3;
        }

        return (10 - ($sum % 10) % 10);
    }
}
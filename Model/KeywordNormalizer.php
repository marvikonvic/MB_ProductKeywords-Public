<?php
declare(strict_types=1);

namespace MB\ProductKeywords\Model;

class KeywordNormalizer
{
    public function fromName(string $name): array
    {
        $name = $this->clean($name);
        if ($name === '') {
            return [];
        }

        $values = [$name];
        $tokens = preg_split('/[\s,;|\/]+/u', $name, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        foreach ($tokens as $token) {
            $token = trim($token, " \t\n\r\0\x0B,;:()[]{}");
            if ($token === '' || $token === '&') {
                continue;
            }
            $values[] = $token;
            if (preg_match('/^(\d+)(Hz|hz|MS|ms|K)$/u', $token, $match) === 1) {
                $values[] = $match[1] . ' ' . $match[2];
            }
            if (preg_match('/^(\d+)["″]$/u', $token, $match) === 1) {
                $values[] = $match[1];
            }
        }

        foreach ($this->modelVariants($name) as $variant) {
            $values[] = $variant;
        }

        return $this->deduplicate($values);
    }

    public function splitCustom(string $value): array
    {
        return $this->deduplicate(preg_split('/[,;\r\n]+/u', $value, -1, PREG_SPLIT_NO_EMPTY) ?: []);
    }

    public function deduplicate(array $values): array
    {
        $result = [];
        $seen = [];
        foreach ($values as $value) {
            foreach (explode(',', $this->clean((string)$value)) as $part) {
                $clean = trim($part);
                if ($clean === '') {
                    continue;
                }
                $key = mb_strtolower($clean, 'UTF-8');
                if (!isset($seen[$key])) {
                    $seen[$key] = true;
                    $result[] = $clean;
                }
            }
        }

        return $result;
    }

    public function join(array $values, int $maxLength): string
    {
        $result = '';
        foreach ($this->deduplicate($values) as $value) {
            $candidate = $result === '' ? $value : $result . ', ' . $value;
            if (mb_strlen($candidate, 'UTF-8') > $maxLength) {
                continue;
            }
            $result = $candidate;
        }

        return $result;
    }

    private function clean(string $value): string
    {
        $value = str_replace('"', ' inča,', $value);
        $value = str_replace(['(', ')', '®', '°', '©', 'º'], ',', $value);
        $value = preg_replace('/\s+/u', ' ', trim($value)) ?? '';
        $value = preg_replace('/(?:\s*,\s*)+/u', ', ', $value) ?? '';
        return trim($value, " \t\n\r\0\x0B,");
    }

    private function modelVariants(string $name): array
    {
        $variants = [];
        preg_match_all('/\b[A-Z]{2,}\s+\d+[A-Z0-9-]*\s+[A-Z]{1,3}\b/u', $name, $matches);
        foreach ($matches[0] ?? [] as $match) {
            $variants[] = preg_replace('/\s+/u', '', $match) ?? $match;
        }

        return $variants;
    }
}

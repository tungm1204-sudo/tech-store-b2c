<?php

namespace App\Services;

/**
 * HTML-safe full-site UI translator for EN locale.
 * Translates visible text nodes and user-facing attributes without touching scripts, styles, or form values.
 */
class UiTranslator
{
    private const TRANSLATABLE_ATTRS = '(?:placeholder|title|aria-label|data-confirm|data-confirm-click|alt)';

    private static ?array $sortedMap = null;

    public function translateHtml(string $html): string
    {
        if ($html === '' || ! preg_match('/[\x{00C0}-\x{1EF9}]/u', $html)) {
            return $html;
        }

        // Tokenize HTML into comments, raw blocks (script/style/textarea), tags, and text nodes.
        $tokens = preg_split(
            '/(<!--.*?-->|<script\b[^>]*>.*?<\/script>|<style\b[^>]*>.*?<\/style>|<textarea\b[^>]*>.*?<\/textarea>|<[^>]+>)/si',
            $html,
            -1,
            PREG_SPLIT_DELIM_CAPTURE
        );

        if ($tokens === false) {
            return $html;
        }

        $result = '';
        foreach ($tokens as $token) {
            if ($token === '') {
                continue;
            }

            if ($token[0] === '<') {
                if (
                    str_starts_with($token, '<!--') ||
                    preg_match('/^<(script|style|textarea)\b/i', $token)
                ) {
                    $result .= $token;
                    continue;
                }

                // Translate only safe display attributes on HTML tags (preserving textarea placeholder too!).
                $result .= $this->translateTagAttributes($token);
            } else {
                $result .= $this->translateTextNode($token);
            }
        }

        return $result;
    }

    public function translateText(string $text): string
    {
        if ($text === '' || ! preg_match('/[\x{00C0}-\x{1EF9}]/u', $text)) {
            return $text;
        }

        // 1. Multi-word templates with numbers/identifiers that would otherwise be broken by short dictionary tokens.
        $translated = $this->applyPreDictRules($text);

        // 2. Longest-first static dictionary replacement.
        if (preg_match('/[\x{00C0}-\x{1EF9}]/u', $translated)) {
            $translated = strtr($translated, self::getDictionary());
        }

        // 3. Remaining dynamic unit/date patterns.
        if (preg_match('/[\x{00C0}-\x{1EF9}]/u', $translated)) {
            $translated = $this->applyPostDictRules($translated);
        }

        return $translated;
    }

    private function translateTagAttributes(string $tag): string
    {
        if (! preg_match('/[\x{00C0}-\x{1EF9}]/u', $tag)) {
            return $tag;
        }

        return preg_replace_callback(
            '/\b(' . self::TRANSLATABLE_ATTRS . ')\s*=\s*(?:"([^"]*)"|\'([^\']*)\')/i',
            function (array $m): string {
                $attr = $m[1];
                $rawVal = $m[2] !== '' || str_contains($m[0], '"') ? ($m[2] ?? '') : ($m[3] ?? '');
                $decoded = html_entity_decode($rawVal, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $translated = $this->translateText($decoded);
                $encoded = htmlspecialchars($translated, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
                return $attr . '="' . $encoded . '"';
            },
            $tag
        ) ?? $tag;
    }

    private function translateTextNode(string $node): string
    {
        if (! preg_match('/[\x{00C0}-\x{1EF9}]/u', $node)) {
            return $node;
        }

        $decoded = html_entity_decode($node, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $translated = $this->translateText($decoded);

        return htmlspecialchars($translated, ENT_NOQUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    private function applyPreDictRules(string $text): string
    {
        $patterns = [
            '/\bLọc đánh giá (\d+)\s*sao\b/u'                 => 'Filter $1-star reviews',
            '/\bĐang giảm giá (\d+)% tại TechStore\b/u'       => 'On sale: $1% off at TechStore',
            '/\bPhiên bản còn (\d+)\s*sản phẩm\b/u'           => 'Variant: $1 in stock',
            '/\bCòn (\d+)\s*sản phẩm\b/u'                     => '$1 products in stock',
            '/\b(\d+)\s*sản phẩm sắp hết hàng\b/u'            => '$1 low-stock products',
            '/\b(\d+)\s*RMA\s*\/\s*(\d+)\s*Nhập\b/u'          => '$1 RMA / $2 Receipts',
            '/\bXóa mã ([A-Z0-9_-]+)\?/u'                     => 'Delete coupon $1?',
            '/\bSửa mã ([A-Z0-9_-]+)/u'                       => 'Edit coupon $1',
            '/\bKhóa tài khoản ([^\?]+)\?/u'                  => 'Lock account $1?',
            '/\bMở khóa tài khoản ([^\?]+)\?/u'               => 'Unlock account $1?',
            '/\b(\d+)\s*dòng hàng, tổng (\d+)\s*sản phẩm\./u' => '$1 line items, total $2 units.',
        ];

        return preg_replace(array_keys($patterns), array_values($patterns), $text) ?? $text;
    }

    private function applyPostDictRules(string $text): string
    {
        $patterns = [
            '/\bTháng\s+(\d{1,2})\/(\d{4})\b/u'              => 'Month $1/$2',
            '/\bNăm\s+(\d{4})\b/u'                           => 'Year $1',
            '/\b(\d+)\s*Sao\b/u'                             => '$1 Stars',
            '/\b(\d+)\s*sao\b/u'                             => '$1 stars',
            '/₫\/tháng\b/u'                                  => '₫/month',
            '/\bcòn (\d+)\s*thiết bị\b/u'                    => '$1 units remaining',
            '/\bCòn (\d+)\s*thiết bị\b/u'                    => '$1 units remaining',
            '/\bcòn (\d+)\b/u'                               => '$1 left',
            '/\bCòn (\d+)\b/u'                               => '$1 in stock',
            '/\b(\d+)\s*sản phẩm phù hợp\b/u'                => '$1 matching products',
            '/\b(\d+)\s*sản phẩm\b/u'                        => '$1 products',
            '/\b(\d+)\s*đánh giá đã mua hàng\b/u'            => '$1 verified reviews',
            '/\b(\d+)\s*đánh giá\b/u'                        => '$1 reviews',
            '/\b(\d+)\s*lượt đánh giá hợp lệ\b/u'            => '$1 valid reviews',
            '/\b(\d+)\s*lượt bình luận\b/u'                  => '$1 reviews',
            '/\b(\d+)\s*địa chỉ\b/u'                         => '$1 addresses',
            '/\b(\d+)\s*đơn\b/u'                             => '$1 orders',
            '/\b(\d+)\s*tháng chính hãng\b/u'                => '$1 months official',
            '/\b(\d+)\s*tháng\b/u'                           => '$1 months',
            '/\b(\d+)\s*ngày\b/u'                            => '$1 days',
            '/\b(\d+)\s*giờ\b/u'                             => '$1 hours',
            '/\b(\d+)\s*giây\b/u'                            => '$1 seconds',
            '/\+(\d+)đ\b/u'                                  => '+$1 pts',
            '/\bTối đa (\d+)\s*MB\./u'                       => 'Maximum $1 MB.',
            '/\bGiảm (\d+)%/u'                               => '$1% Off',
            '/\bKhớp (\d+)%/u'                               => '$1% Match',
            '/\btồn (\d+)\b/u'                               => 'stock: $1',
            '/\bvà (\d+) sản phẩm khác\.\.\./u'              => 'and $1 more products...',
            '/\bTổng (\d+) thương hiệu\b/u'                  => 'Total $1 brands',
            '/\bTổng (\d+) danh mục\b/u'                     => 'Total $1 categories',
            '/\bTổng (\d+) sản phẩm\b/u'                     => 'Total $1 products',
            '/giao ngày (\d{2}\/\d{2}\/\d{4})/u'             => 'delivered on $1',
        ];

        return preg_replace(array_keys($patterns), array_values($patterns), $text) ?? $text;
    }

    private static function getDictionary(): array
    {
        if (self::$sortedMap === null) {
            $path = base_path('lang/en_ui.php');
            $raw = file_exists($path) ? require $path : [];
            uksort($raw, static function (string $a, string $b): int {
                return mb_strlen($b, 'UTF-8') <=> mb_strlen($a, 'UTF-8');
            });
            self::$sortedMap = $raw;
        }

        return self::$sortedMap;
    }
}

<?php
declare(strict_types=1);

final class TourModel {
    private const PRICE = "COALESCE(t.starting_price, (SELECT MIN(dp.price) FROM tour_departures dp WHERE dp.tour_id=t.id AND dp.status='open' AND dp.departure_date>=CURDATE()))";
    private const NEXT_DEP = "(SELECT MIN(dn.departure_date) FROM tour_departures dn WHERE dn.tour_id=t.id AND dn.status IN ('open','full') AND dn.departure_date>=CURDATE())";

    private static function select(): string {
        return "SELECT t.id,t.slug,t.title,t.short_description,t.duration_days,t.duration_nights,t.is_group_tour,t.is_featured,t.cover_image,
            " . self::PRICE . " AS starting_price, " . self::NEXT_DEP . " AS next_departure,
            d.name AS destination, d.slug AS destination_slug, c.name AS category, c.slug AS category_slug
            FROM tours t JOIN destinations d ON d.id=t.destination_id JOIN tour_categories c ON c.id=t.category_id";
    }

    public static function list(array $f, int $page = 1, int $perPage = 9): array {
        $where = ["t.status='published'", 'd.is_published=1']; $p = [];
        if (!empty($f['q'])) { $where[] = '(t.title LIKE ? OR t.short_description LIKE ? OR d.name LIKE ?)'; $like = '%' . $f['q'] . '%'; array_push($p, $like, $like, $like); }
        if (!empty($f['destination'])) { $where[] = 'd.slug=?'; $p[] = $f['destination']; }
        if (!empty($f['category'])) { $where[] = 'c.slug=?'; $p[] = $f['category']; }
        if (isset($f['group']) && $f['group'] !== '') { $where[] = 't.is_group_tour=?'; $p[] = (int) $f['group']; }
        if (!empty($f['featured'])) $where[] = 't.is_featured=1';
        if (is_numeric($f['min_price'] ?? null)) { $where[] = self::PRICE . ' >= ?'; $p[] = $f['min_price']; }
        if (is_numeric($f['max_price'] ?? null)) { $where[] = self::PRICE . ' <= ?'; $p[] = $f['max_price']; }
        $dur = ['1-3' => [1, 3], '4-6' => [4, 6], '7-10' => [7, 10], '11+' => [11, 999]][$f['duration'] ?? ''] ?? null;
        if ($dur) { $where[] = 't.duration_days BETWEEN ? AND ?'; array_push($p, ...$dur); }
        if (!empty($f['date']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $f['date'])) {
            $where[] = "EXISTS (SELECT 1 FROM tour_departures x WHERE x.tour_id=t.id AND x.status='open' AND x.departure_date>=?)"; $p[] = $f['date'];
        }
        $order = match ($f['sort'] ?? 'newest') {
            'price_asc' => '(' . self::PRICE . ' IS NULL), ' . self::PRICE . ' ASC',
            'price_desc' => self::PRICE . ' DESC',
            'duration' => 't.duration_days ASC',
            'departure' => '(' . self::NEXT_DEP . ' IS NULL), ' . self::NEXT_DEP . ' ASC',
            default => 't.created_at DESC, t.id DESC',
        };
        $w = implode(' AND ', $where);
        $total = (int) Db::val("SELECT COUNT(*) FROM tours t JOIN destinations d ON d.id=t.destination_id JOIN tour_categories c ON c.id=t.category_id WHERE $w", $p);
        $off = max(0, ($page - 1) * $perPage);
        $rows = Db::all(self::select() . " WHERE $w ORDER BY $order LIMIT $perPage OFFSET $off", $p);
        return ['items' => $rows, 'total' => $total, 'page' => $page, 'per_page' => $perPage, 'pages' => (int) ceil($total / $perPage)];
    }

    public static function find(string $slug, bool $includeDraft = false): ?array {
        $t = Db::one("SELECT t.*, " . self::PRICE . " AS price_from, d.name AS destination, d.slug AS destination_slug, d.country, c.name AS category, c.slug AS category_slug
            FROM tours t JOIN destinations d ON d.id=t.destination_id JOIN tour_categories c ON c.id=t.category_id
            WHERE t.slug=?" . ($includeDraft ? '' : " AND t.status='published'"), [$slug]);
        if (!$t) return null;
        $t['starting_price'] = $t['price_from']; unset($t['price_from']);
        return self::hydrate($t);
    }

    public static function hydrate(array $t): array {
        $id = (int) $t['id'];
        $t['images'] = Db::all('SELECT image, alt_text FROM tour_images WHERE tour_id=? ORDER BY sort_order,id', [$id]);
        $t['highlights'] = array_column(Db::all('SELECT text FROM tour_highlights WHERE tour_id=? ORDER BY sort_order,id', [$id]), 'text');
        $t['itinerary'] = Db::all('SELECT day_number, title, description FROM tour_itineraries WHERE tour_id=? ORDER BY day_number,id', [$id]);
        $t['inclusions'] = array_column(Db::all('SELECT text FROM tour_inclusions WHERE tour_id=? ORDER BY sort_order,id', [$id]), 'text');
        $t['exclusions'] = array_column(Db::all('SELECT text FROM tour_exclusions WHERE tour_id=? ORDER BY sort_order,id', [$id]), 'text');
        $t['departures'] = Db::all("SELECT id, departure_date, return_date, price, total_seats, available_seats, group_size, status FROM tour_departures
            WHERE tour_id=? AND status IN ('open','full') AND departure_date>=CURDATE() ORDER BY departure_date", [$id]);
        $t['faqs'] = Db::all('SELECT question, answer FROM faqs WHERE tour_id=? AND is_active=1 ORDER BY sort_order,id', [$id]);
        $t['available_seats'] = array_sum(array_map(fn($d) => $d['status'] === 'open' ? (int) $d['available_seats'] : 0, $t['departures']));
        $t['related'] = Db::all(self::select() . " WHERE t.status='published' AND t.id<>? AND (t.destination_id=? OR t.category_id=?) ORDER BY (t.destination_id=?) DESC, t.is_featured DESC LIMIT 3",
            [$id, $t['destination_id'], $t['category_id'], $t['destination_id']]);
        return $t;
    }

    public static function groupDepartures(): array {
        return Db::all("SELECT dp.id AS departure_id, dp.departure_date, dp.return_date, dp.price, dp.total_seats, dp.available_seats, dp.group_size, dp.status,
            t.id AS tour_id, t.slug, t.title, t.short_description, t.duration_days, t.duration_nights, t.cover_image, d.name AS destination, d.slug AS destination_slug
            FROM tour_departures dp JOIN tours t ON t.id=dp.tour_id JOIN destinations d ON d.id=t.destination_id
            WHERE t.status='published' AND d.is_published=1 AND dp.status IN ('open','full') AND dp.departure_date>=CURDATE()
            ORDER BY dp.departure_date ASC LIMIT 100");
    }

    public static function categories(): array {
        return Db::all('SELECT c.id,c.name,c.slug,c.description,(SELECT COUNT(*) FROM tours t WHERE t.category_id=c.id AND t.status=\'published\') AS tour_count FROM tour_categories c ORDER BY c.sort_order,c.id');
    }
}

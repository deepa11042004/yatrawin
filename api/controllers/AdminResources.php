<?php
declare(strict_types=1);

/** Definitions of every admin resource. */
final class AdminResources {
    /** Replace child rows (simple text lists). */
    private static function syncLines(string $table, string $fk, int $id, $lines): void {
        Db::run("DELETE FROM `$table` WHERE `$fk`=?", [$id]);
        if (is_string($lines)) $lines = preg_split('/\r?\n/', $lines);
        $i = 0;
        foreach ((array) $lines as $l) {
            $l = trim(strip_tags((string) $l));
            if ($l !== '') Db::insert($table, [$fk => $id, 'text' => mb_substr($l, 0, 300), 'sort_order' => ++$i]);
        }
    }
    private static function syncImages(string $table, string $fk, int $id, $images): void {
        Db::run("DELETE FROM `$table` WHERE `$fk`=?", [$id]);
        $i = 0;
        foreach ((array) $images as $img) {
            $path = is_array($img) ? ($img['image'] ?? '') : (string) $img;
            $alt = is_array($img) ? ($img['alt_text'] ?? null) : null;
            if ($path !== '' && preg_match('#^(uploads|assets)/[A-Za-z0-9_./-]+$#', $path) && !str_contains($path, '..')) {
                Db::insert($table, [$fk => $id, 'image' => $path, 'alt_text' => $alt ? mb_substr(strip_tags($alt), 0, 255) : null, 'sort_order' => ++$i]);
            }
        }
    }
    private static function syncAttractions(int $id, $body): void {
        Db::run('DELETE FROM destination_attractions WHERE destination_id=?', [$id]);
        foreach (['attraction' => 'attractions', 'activity' => 'things_to_do'] as $type => $key) {
            $lines = $body[$key] ?? [];
            if (is_string($lines)) $lines = preg_split('/\r?\n/', $lines);
            $i = 0;
            foreach ((array) $lines as $l) {
                $l = trim(strip_tags((string) $l)); if ($l === '') continue;
                [$title, $desc] = array_pad(array_map('trim', explode('|', $l, 2)), 2, null);
                Db::insert('destination_attractions', ['destination_id' => $id, 'type' => $type, 'title' => mb_substr($title, 0, 160), 'description' => $desc ? mb_substr($desc, 0, 500) : null, 'sort_order' => ++$i]);
            }
        }
    }
    private static function img(string $path): bool { return $path === '' || (bool) preg_match('#^(uploads|assets)/[A-Za-z0-9_./-]+$#', $path) && !str_contains($path, '..'); }

    public static function get(string $key): ?AdminCrud {
        static $cache = [];
        if (!isset($cache[$key])) { $def = self::def($key); if (!$def) return null; $cache[$key] = new AdminCrud($def); }
        return $cache[$key];
    }

    private static function def(string $key): ?array {
        switch ($key) {
        case 'tours': return [
            'table' => 'tours', 'slug' => 'title',
            'list' => 'SELECT m.id,m.title,m.slug,m.status,m.is_featured,m.is_group_tour,m.duration_days,m.duration_nights,m.starting_price,m.created_at,d.name AS destination,c.name AS category
                      FROM tours m JOIN destinations d ON d.id=m.destination_id JOIN tour_categories c ON c.id=m.category_id',
            'search' => ['m.title', 'd.name'], 'filters' => ['status' => 'm.status', 'destination_id' => 'm.destination_id', 'category_id' => 'm.category_id'],
            'order' => 'm.id DESC',
            'rules' => ['destination_id' => 'required|int', 'category_id' => 'required|int', 'title' => 'required|max:190', 'short_description' => 'required|max:400',
                'overview' => 'max:10000', 'duration_days' => 'required|int|min:1|max:90', 'duration_nights' => 'int|min:0|max:90', 'starting_price' => 'num|min:0',
                'accommodation' => 'max:5000', 'important_info' => 'max:5000', 'cover_image' => 'max:255', 'status' => 'required|in:draft,published',
                'seo_title' => 'max:190', 'meta_description' => 'max:300'],
            'bools' => ['is_group_tour', 'is_featured'], 'defaults' => ['duration_nights' => 0],
            'before' => function ($data) { if (!self::img((string) $data['cover_image'])) Response::error('Invalid cover image path', 422); return $data; },
            'load' => function ($row) {
                $id = (int) $row['id'];
                $row['highlights'] = array_column(Db::all('SELECT text FROM tour_highlights WHERE tour_id=? ORDER BY sort_order,id', [$id]), 'text');
                $row['inclusions'] = array_column(Db::all('SELECT text FROM tour_inclusions WHERE tour_id=? ORDER BY sort_order,id', [$id]), 'text');
                $row['exclusions'] = array_column(Db::all('SELECT text FROM tour_exclusions WHERE tour_id=? ORDER BY sort_order,id', [$id]), 'text');
                $row['itinerary'] = Db::all('SELECT day_number,title,description FROM tour_itineraries WHERE tour_id=? ORDER BY day_number,id', [$id]);
                $row['images'] = Db::all('SELECT image,alt_text FROM tour_images WHERE tour_id=? ORDER BY sort_order,id', [$id]);
                return $row;
            },
            'after' => function ($id, $b) {
                self::syncLines('tour_highlights', 'tour_id', $id, $b['highlights'] ?? []);
                self::syncLines('tour_inclusions', 'tour_id', $id, $b['inclusions'] ?? []);
                self::syncLines('tour_exclusions', 'tour_id', $id, $b['exclusions'] ?? []);
                Db::run('DELETE FROM tour_itineraries WHERE tour_id=?', [$id]); $day = 0;
                foreach ((array) ($b['itinerary'] ?? []) as $it) {
                    $t = trim(strip_tags((string) ($it['title'] ?? ''))); if ($t === '') continue;
                    Db::insert('tour_itineraries', ['tour_id' => $id, 'day_number' => ++$day, 'title' => mb_substr($t, 0, 190), 'description' => strip_tags((string) ($it['description'] ?? ''))]);
                }
                self::syncImages('tour_images', 'tour_id', $id, $b['images'] ?? []);
            },
        ];
        case 'destinations': return [
            'table' => 'destinations', 'slug' => 'name',
            'list' => 'SELECT m.id,m.name,m.slug,m.country,m.state,m.region_type,m.is_featured,m.is_published,m.sort_order,m.created_at,(SELECT COUNT(*) FROM tours t WHERE t.destination_id=m.id) AS tours FROM destinations m',
            'search' => ['m.name', 'm.country'], 'filters' => ['region_type' => 'm.region_type', 'is_published' => 'm.is_published'], 'order' => 'm.sort_order, m.name',
            'rules' => ['name' => 'required|max:120', 'country' => 'required|max:80', 'state' => 'max:80', 'region_type' => 'required|in:india,international',
                'short_description' => 'required|max:300', 'introduction' => 'max:5000', 'about' => 'max:10000', 'best_time_to_visit' => 'max:255', 'travel_information' => 'max:5000',
                'card_image' => 'max:255', 'hero_image' => 'max:255', 'sort_order' => 'int', 'seo_title' => 'max:190', 'meta_description' => 'max:300'],
            'bools' => ['is_featured', 'is_published'], 'defaults' => ['sort_order' => 0],
            'before' => function ($data) { foreach (['card_image', 'hero_image'] as $k) if (!self::img((string) $data[$k])) Response::error("Invalid $k path", 422); return $data; },
            'load' => function ($row) {
                $id = (int) $row['id'];
                $row['images'] = Db::all('SELECT image,alt_text FROM destination_images WHERE destination_id=? ORDER BY sort_order,id', [$id]);
                foreach (['attraction' => 'attractions', 'activity' => 'things_to_do'] as $type => $key) {
                    $row[$key] = array_map(fn($a) => $a['title'] . ($a['description'] ? ' | ' . $a['description'] : ''),
                        Db::all('SELECT title,description FROM destination_attractions WHERE destination_id=? AND type=? ORDER BY sort_order,id', [$id, $type]));
                }
                return $row;
            },
            'after' => function ($id, $b) { self::syncImages('destination_images', 'destination_id', $id, $b['images'] ?? []); self::syncAttractions($id, $b); },
        ];
        case 'departures': return [
            'table' => 'tour_departures',
            'list' => 'SELECT m.id,m.tour_id,m.departure_date,m.return_date,m.price,m.total_seats,m.available_seats,m.group_size,m.status,t.title AS tour FROM tour_departures m JOIN tours t ON t.id=m.tour_id',
            'search' => ['t.title'], 'filters' => ['status' => 'm.status', 'tour_id' => 'm.tour_id'], 'order' => 'm.departure_date DESC',
            'rules' => ['tour_id' => 'required|int', 'departure_date' => 'required|date', 'return_date' => 'required|date', 'price' => 'required|num|min:0',
                'total_seats' => 'required|int|min:0|max:1000', 'available_seats' => 'required|int|min:0|max:1000', 'group_size' => 'max:60', 'status' => 'required|in:open,full,cancelled,completed'],
            'before' => function ($data) {
                if ($data['return_date'] < $data['departure_date']) Response::error('Please correct the highlighted fields.', 422, ['return_date' => 'Return date cannot be before departure.']);
                if ((int) $data['available_seats'] > (int) $data['total_seats']) Response::error('Please correct the highlighted fields.', 422, ['available_seats' => 'Cannot exceed total seats.']);
                return $data;
            },
        ];
        case 'testimonials': return [
            'table' => 'testimonials', 'list' => 'SELECT m.id,m.customer_name,m.rating,m.tour_name,m.is_active,m.created_at FROM testimonials m',
            'search' => ['m.customer_name', 'm.tour_name'], 'filters' => ['is_active' => 'm.is_active'], 'order' => 'm.id DESC',
            'rules' => ['customer_name' => 'required|max:120', 'image' => 'max:255', 'rating' => 'required|int|min:1|max:5', 'review' => 'required|max:2000', 'tour_name' => 'max:190', 'sort_order' => 'int'],
            'bools' => ['is_active'], 'defaults' => ['sort_order' => 0],
            'before' => function ($data) { if (!self::img((string) $data['image'])) Response::error('Invalid image path', 422); return $data; },
        ];
        case 'gallery': return [
            'table' => 'gallery', 'list' => 'SELECT m.id,m.title,m.image,m.category,m.is_active,m.sort_order FROM gallery m',
            'search' => ['m.title', 'm.category'], 'filters' => ['is_active' => 'm.is_active'], 'order' => 'm.sort_order, m.id DESC',
            'rules' => ['title' => 'max:160', 'image' => 'required|max:255', 'alt_text' => 'max:255', 'category' => 'max:80', 'sort_order' => 'int'],
            'bools' => ['is_active'], 'defaults' => ['sort_order' => 0],
            'before' => function ($data) { if (!self::img((string) $data['image'])) Response::error('Invalid image path', 422); return $data; },
        ];
        case 'faqs': return [
            'table' => 'faqs', 'list' => 'SELECT m.id,m.category,m.question,m.is_active,m.sort_order FROM faqs m',
            'search' => ['m.question', 'm.answer'], 'filters' => ['category' => 'm.category', 'is_active' => 'm.is_active'], 'order' => 'm.category, m.sort_order, m.id',
            'rules' => ['category' => 'required|in:general,tour-packages,group-tours,booking,payments,cancellation-refunds,travel-information', 'question' => 'required|max:300',
                'answer' => 'required|max:5000', 'tour_id' => 'int', 'destination_id' => 'int', 'sort_order' => 'int'],
            'bools' => ['is_active'], 'defaults' => ['sort_order' => 0],
        ];
        case 'blog-categories': return [
            'table' => 'blog_categories', 'slug' => 'name', 'list' => 'SELECT m.id,m.name,m.slug FROM blog_categories m', 'search' => ['m.name'], 'order' => 'm.name',
            'rules' => ['name' => 'required|max:100'],
        ];
        case 'blogs': return [
            'table' => 'blogs', 'slug' => 'title',
            'list' => 'SELECT m.id,m.title,m.slug,m.status,m.published_at,c.name AS category FROM blogs m LEFT JOIN blog_categories c ON c.id=m.category_id',
            'search' => ['m.title'], 'filters' => ['status' => 'm.status', 'category_id' => 'm.category_id'], 'order' => 'm.id DESC',
            'rules' => ['category_id' => 'int', 'title' => 'required|max:220', 'excerpt' => 'max:400', 'content' => 'required|max:100000', 'featured_image' => 'max:255',
                'tags' => 'max:255', 'seo_title' => 'max:190', 'meta_description' => 'max:300', 'status' => 'required|in:draft,published', 'published_at' => 'max:25'],
            'before' => function ($data, $body, $isCreate) {
                if (!self::img((string) $data['featured_image'])) Response::error('Invalid image path', 422);
                // content is trusted admin HTML but scripts/handlers are stripped
                $data['content'] = self::cleanHtml((string) ($body['content'] ?? ''));
                $pub = $data['published_at'] ? str_replace('T', ' ', $data['published_at']) : null;
                if ($pub && !strtotime($pub)) Response::error('Invalid publish date', 422);
                $data['published_at'] = $pub ? date('Y-m-d H:i:s', strtotime($pub)) : ($data['status'] === 'published' ? date('Y-m-d H:i:s') : null);
                if ($isCreate && ($u = Auth::user())) $data['author_id'] = $u['id'];
                return $data;
            },
        ];
        }
        return null;
    }

    /** Minimal allow-list HTML sanitiser for blog content. */
    public static function cleanHtml(string $html): string {
        $html = preg_replace('#<(script|style|iframe|object|embed|form)\b[^>]*>.*?</\1>#is', '', $html);
        $html = strip_tags($html, '<p><br><h2><h3><h4><ul><ol><li><strong><b><em><i><a><img><blockquote>');
        $html = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
        $html = preg_replace('/(href|src)\s*=\s*(["\'])\s*(javascript|data):[^"\']*\2/i', '$1=$2#$2', $html);
        return $html;
    }
}

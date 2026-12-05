<?php
declare(strict_types=1);

final class DestinationModel {
    public static function list(array $f = []): array {
        $where = ['d.is_published=1']; $p = [];
        if (!empty($f['region']) && in_array($f['region'], ['india', 'international'], true)) { $where[] = 'd.region_type=?'; $p[] = $f['region']; }
        if (!empty($f['featured'])) $where[] = 'd.is_featured=1';
        if (!empty($f['q'])) { $where[] = '(d.name LIKE ? OR d.country LIKE ? OR d.state LIKE ?)'; $l = '%' . $f['q'] . '%'; array_push($p, $l, $l, $l); }
        $limit = isset($f['limit']) ? max(1, min(50, (int) $f['limit'])) : 100;
        return Db::all("SELECT d.id,d.name,d.slug,d.country,d.state,d.region_type,d.short_description,d.best_time_to_visit,d.card_image,d.is_featured,
            (SELECT COUNT(*) FROM tours t WHERE t.destination_id=d.id AND t.status='published') AS tour_count
            FROM destinations d WHERE " . implode(' AND ', $where) . " ORDER BY d.sort_order, d.name LIMIT $limit", $p);
    }
    public static function find(string $slug, bool $any = false): ?array {
        $d = Db::one('SELECT * FROM destinations WHERE slug=?' . ($any ? '' : ' AND is_published=1'), [$slug]);
        if (!$d) return null;
        $id = (int) $d['id'];
        $d['images'] = Db::all('SELECT image, alt_text FROM destination_images WHERE destination_id=? ORDER BY sort_order,id', [$id]);
        $d['attractions'] = Db::all("SELECT title, description FROM destination_attractions WHERE destination_id=? AND type='attraction' ORDER BY sort_order,id", [$id]);
        $d['things_to_do'] = Db::all("SELECT title, description FROM destination_attractions WHERE destination_id=? AND type='activity' ORDER BY sort_order,id", [$id]);
        $d['faqs'] = Db::all('SELECT question, answer FROM faqs WHERE destination_id=? AND is_active=1 ORDER BY sort_order,id', [$id]);
        $d['tours'] = Db::all("SELECT t.id,t.slug,t.title,t.short_description,t.duration_days,t.duration_nights,t.is_group_tour,t.cover_image,
            COALESCE(t.starting_price,(SELECT MIN(dp.price) FROM tour_departures dp WHERE dp.tour_id=t.id AND dp.status='open' AND dp.departure_date>=CURDATE())) AS starting_price,
            (SELECT MIN(dn.departure_date) FROM tour_departures dn WHERE dn.tour_id=t.id AND dn.status IN ('open','full') AND dn.departure_date>=CURDATE()) AS next_departure,
            ? AS destination, ? AS destination_slug, c.name AS category, c.slug AS category_slug
            FROM tours t JOIN tour_categories c ON c.id=t.category_id WHERE t.destination_id=? AND t.status='published' ORDER BY t.is_featured DESC, t.id", [$d['name'], $d['slug'], $id]);
        return $d;
    }
}

<?php
declare(strict_types=1);

final class PublicController {
    public static function csrf(Request $r): void { Response::success(['token' => Auth::csrfToken()]); }

    public static function settings(Request $r): void { Response::success(SettingsModel::publicOnly()); }

    public static function destinations(Request $r): void {
        Response::success(DestinationModel::list([
            'region' => $r->input('region'), 'featured' => $r->input('featured'), 'q' => $r->input('q'), 'limit' => $r->input('limit'),
        ]));
    }
    public static function destination(Request $r): void {
        $d = DestinationModel::find($r->params['slug']);
        $d ? Response::success($d) : Response::error('Destination not found', 404);
    }
    public static function tours(Request $r): void {
        $cfg = require ROOT_PATH . '/config/app.php';
        $per = max(1, min(24, (int) $r->input('per_page', $cfg['per_page'])));
        $res = TourModel::list($r->query, max(1, (int) $r->input('page', 1)), $per);
        Response::success($res['items'], 'Request completed successfully', 200, [
            'total' => $res['total'], 'page' => $res['page'], 'per_page' => $res['per_page'], 'pages' => $res['pages'],
        ]);
    }
    public static function tour(Request $r): void {
        $t = TourModel::find($r->params['slug']);
        $t ? Response::success($t) : Response::error('Tour not found', 404);
    }
    public static function featuredTours(Request $r): void {
        $res = TourModel::list(['featured' => 1, 'sort' => 'newest'], 1, max(1, min(48, (int) $r->input('limit', 6))));
        Response::success($res['items']);
    }
    public static function groupTours(Request $r): void { Response::success(TourModel::groupDepartures()); }
    public static function categories(Request $r): void { Response::success(TourModel::categories()); }

    public static function testimonials(Request $r): void {
        Response::success(Db::all('SELECT customer_name,image,rating,review,tour_name FROM testimonials WHERE is_active=1 ORDER BY sort_order,id DESC LIMIT 20'));
    }
    public static function faqs(Request $r): void {
        $w = ['is_active=1', 'tour_id IS NULL', 'destination_id IS NULL']; $p = [];
        if ($c = $r->input('category')) { $w[] = 'category=?'; $p[] = $c; }
        Response::success(Db::all('SELECT id,category,question,answer FROM faqs WHERE ' . implode(' AND ', $w) . ' ORDER BY sort_order,id', $p));
    }
    public static function gallery(Request $r): void {
        Response::success(Db::all('SELECT title,image,alt_text,category FROM gallery WHERE is_active=1 ORDER BY sort_order,id DESC LIMIT 30'));
    }
    public static function blogs(Request $r): void {
        $page = max(1, (int) $r->input('page', 1)); $per = 9; $off = ($page - 1) * $per;
        $total = (int) Db::val("SELECT COUNT(*) FROM blogs WHERE status='published' AND published_at<=NOW()");
        $rows = Db::all("SELECT b.slug,b.title,b.excerpt,b.featured_image,b.published_at,b.tags,c.name AS category FROM blogs b LEFT JOIN blog_categories c ON c.id=b.category_id
            WHERE b.status='published' AND b.published_at<=NOW() ORDER BY b.published_at DESC LIMIT $per OFFSET $off");
        Response::success($rows, 'Request completed successfully', 200, ['total' => $total, 'page' => $page, 'pages' => (int) ceil($total / $per)]);
    }
    public static function blog(Request $r): void {
        $b = Db::one("SELECT b.slug,b.title,b.excerpt,b.content,b.featured_image,b.published_at,b.updated_at,b.tags,b.seo_title,b.meta_description,c.name AS category
            FROM blogs b LEFT JOIN blog_categories c ON c.id=b.category_id WHERE b.slug=? AND b.status='published' AND b.published_at<=NOW()", [$r->params['slug']]);
        $b ? Response::success($b) : Response::error('Article not found', 404);
    }
}

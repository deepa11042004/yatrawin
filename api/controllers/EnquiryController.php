<?php
declare(strict_types=1);

final class EnquiryController {
    public static function create(Request $r): void {
        if (!empty($r->body['website'])) Response::success(null, 'Thank you! Your enquiry has been received.', 201); // honeypot
        RateLimit::throttle('enquiry', $r->ip(), 8, 3600);
        $source = in_array($r->body['source'] ?? '', ['contact', 'hero', 'group', 'customized', 'tour'], true) ? $r->body['source'] : 'contact';
        $v = Validator::make($r->body, [
            'name' => 'required|max:120', 'email' => ($source === 'contact' ? 'required|' : '') . 'email|max:190', 'mobile' => 'required|mobile',
            'destination' => 'max:120', 'travel_date' => 'date', 'travellers' => 'int|min:1|max:500', 'tour_type' => 'max:100',
            'budget' => 'max:100', 'message' => 'max:3000', 'tour_id' => 'int',
        ]);
        $v->abort();
        $d = $v->data;
        $tourId = $d['tour_id'] && Db::val('SELECT id FROM tours WHERE id=?', [$d['tour_id']]) ? (int) $d['tour_id'] : null;
        Db::insert('enquiries', [
            'source' => $source, 'tour_id' => $tourId, 'name' => $d['name'], 'email' => $d['email'] ? strtolower($d['email']) : null, 'mobile' => $d['mobile'],
            'destination' => $d['destination'], 'travel_date' => $d['travel_date'], 'travellers' => $d['travellers'], 'tour_type' => $d['tour_type'],
            'budget' => $d['budget'], 'message' => $d['message'], 'ip_address' => $r->ip(),
        ]);
        Response::success(null, 'Thank you! Your enquiry has been received. Our team will get in touch with you.', 201);
    }
}

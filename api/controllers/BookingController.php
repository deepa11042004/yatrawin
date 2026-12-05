<?php
declare(strict_types=1);

final class BookingController {
    public static function create(Request $r): void {
        if (!empty($r->body['website'])) Response::success(['reference' => 'YW-OK'], 'Booking request received', 201); // honeypot: pretend success
        RateLimit::throttle('booking', $r->ip(), 6, 3600);

        $v = Validator::make($r->body, [
            'tour_id' => 'required|int', 'departure_id' => 'int', 'preferred_date' => 'date|future',
            'customer_name' => 'required|max:120', 'email' => 'required|email|max:190', 'mobile' => 'required|mobile',
            'adults' => 'required|int|min:1|max:30', 'children' => 'int|min:0|max:30', 'special_requirements' => 'max:2000',
        ]);
        $v->abort();
        $d = $v->data;
        $adults = (int) $d['adults']; $children = (int) ($d['children'] ?? 0); $seats = $adults + $children;

        $tour = Db::one("SELECT id,title,starting_price FROM tours WHERE id=? AND status='published'", [$d['tour_id']]);
        if (!$tour) Response::error('The selected tour is not available.', 404);

        $travellers = [];
        foreach ((array) ($r->body['travellers'] ?? []) as $t) {
            $name = trim(strip_tags((string) ($t['full_name'] ?? '')));
            if ($name === '') continue;
            $age = isset($t['age']) && is_numeric($t['age']) ? max(0, min(120, (int) $t['age'])) : null;
            $g = in_array($t['gender'] ?? '', ['male', 'female', 'other'], true) ? $t['gender'] : null;
            $travellers[] = ['full_name' => mb_substr($name, 0, 120), 'age' => $age, 'gender' => $g];
            if (count($travellers) >= 40) break;
        }

        $pdo = Db::pdo();
        $pdo->beginTransaction();
        try {
            $price = $tour['starting_price'] !== null ? (float) $tour['starting_price'] : null;
            $held = 0; $depId = null;
            if (!empty($d['departure_id'])) {
                $dep = Db::one('SELECT * FROM tour_departures WHERE id=? AND tour_id=? FOR UPDATE', [$d['departure_id'], $tour['id']]);
                if (!$dep || $dep['status'] !== 'open' || $dep['departure_date'] < date('Y-m-d')) { $pdo->rollBack(); Response::error('The selected departure is no longer available.', 409); }
                if ((int) $dep['available_seats'] < $seats) { $pdo->rollBack(); Response::error('Only ' . (int) $dep['available_seats'] . ' seat(s) are available on this departure.', 409); }
                $left = (int) $dep['available_seats'] - $seats;
                Db::run('UPDATE tour_departures SET available_seats=?, status=? WHERE id=?', [$left, $left === 0 ? 'full' : 'open', $dep['id']]);
                $price = (float) $dep['price']; $held = $seats; $depId = (int) $dep['id'];
            }
            $total = $price !== null ? round($price * $seats, 2) : null;

            $ref = null;
            for ($i = 0; $i < 5; $i++) {
                $try = 'YW' . date('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
                if (!Db::val('SELECT id FROM bookings WHERE reference=?', [$try])) { $ref = $try; break; }
            }
            if (!$ref) throw new RuntimeException('Could not generate booking reference');

            $id = Db::insert('bookings', [
                'reference' => $ref, 'tour_id' => $tour['id'], 'departure_id' => $depId, 'preferred_date' => $d['preferred_date'],
                'customer_name' => $d['customer_name'], 'email' => strtolower($d['email']), 'mobile' => $d['mobile'],
                'adults' => $adults, 'children' => $children, 'special_requirements' => $d['special_requirements'],
                'price_per_person' => $price, 'total_amount' => $total, 'seats_held' => $held, 'ip_address' => $r->ip(),
            ]);
            Db::insert('booking_travellers', ['booking_id' => $id, 'full_name' => $d['customer_name'], 'is_lead' => 1]);
            foreach ($travellers as $t) Db::insert('booking_travellers', ['booking_id' => $id] + $t);
            Db::insert('payments', ['booking_id' => $id, 'gateway' => 'none', 'amount' => $total ?? 0, 'status' => 'pending']);
            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            throw $e;
        }
        Response::success([
            'reference' => $ref, 'tour' => $tour['title'], 'total_amount' => $total, 'booking_status' => 'pending', 'payment_status' => 'pending',
        ], 'Your booking request has been received. Our team will contact you to confirm availability and payment.', 201);
    }

    /** Public status lookup: requires the reference AND the email or mobile used on the booking. */
    public static function show(Request $r): void {
        RateLimit::throttle('booking_lookup', $r->ip(), 20, 3600);
        $b = Db::one('SELECT b.*, t.title AS tour_title, t.slug AS tour_slug, d.name AS destination, dp.departure_date, dp.return_date
            FROM bookings b JOIN tours t ON t.id=b.tour_id JOIN destinations d ON d.id=t.destination_id LEFT JOIN tour_departures dp ON dp.id=b.departure_id
            WHERE b.reference=?', [strtoupper($r->params['reference'])]);
        $email = strtolower(trim((string) $r->input('email', ''))); $mobile = preg_replace('/\D/', '', (string) $r->input('mobile', ''));
        $ok = $b && (($email !== '' && hash_equals($b['email'], $email)) || ($mobile !== '' && hash_equals(preg_replace('/\D/', '', $b['mobile']), $mobile)));
        if (!$ok) Response::error('Booking not found. Check the reference and the email or mobile used for the booking.', 404);
        Response::success([
            'reference' => $b['reference'], 'tour' => $b['tour_title'], 'tour_slug' => $b['tour_slug'], 'destination' => $b['destination'],
            'departure_date' => $b['departure_date'], 'return_date' => $b['return_date'], 'preferred_date' => $b['preferred_date'],
            'adults' => (int) $b['adults'], 'children' => (int) $b['children'], 'total_amount' => $b['total_amount'],
            'booking_status' => $b['booking_status'], 'payment_status' => $b['payment_status'], 'created_at' => $b['created_at'],
        ]);
    }
}

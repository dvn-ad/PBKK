<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Data demo untuk keperluan presentasi/laporan.
 * Seeder ini idempoten: aman dijalankan berulang kali.
 */
class DemoSeeder extends Seeder
{
    public function run()
    {
        $db  = $this->db;
        $now = date('Y-m-d H:i:s');

        // ------------------------------------------------------------------
        // Kategori acara
        // ------------------------------------------------------------------
        $categories = [
            'Seminar'   => 'Seminar, konferensi, dan kegiatan edukasi.',
            'Workshop'  => 'Pelatihan dan workshop praktis.',
            'Konser'    => 'Konser dan pertunjukan musik.',
            'Festival'  => 'Festival, pameran, dan kegiatan komunitas.',
        ];

        $categoryIds = [];
        foreach ($categories as $name => $description) {
            $row = $db->table('event_categories')->where('category_name', $name)->get()->getRowArray();
            if (!$row) {
                $db->table('event_categories')->insert([
                    'category_name' => $name,
                    'description'   => $description,
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
                $id = $db->insertID();
            } else {
                $id = $row['id'];
            }
            $categoryIds[$name] = $id;
        }

        // ------------------------------------------------------------------
        // Pengguna demo
        // ------------------------------------------------------------------
        $organizer = $db->table('users')->where('email', 'organizer@tiketin.local')->get()->getRowArray();
        $customer  = $db->table('users')->where('email', 'customer@tiketin.local')->get()->getRowArray();
        $officer   = $db->table('users')->where('email', 'officer@tiketin.local')->get()->getRowArray();

        if (!$organizer || !$customer || !$officer) {
            return; // jalankan UsersSeeder terlebih dahulu
        }

        // ------------------------------------------------------------------
        // Acara
        // ------------------------------------------------------------------
        $events = [
            [
                'slug'        => 'seminar-teknologi-2026',
                'event_name'  => 'Seminar Teknologi 2026',
                'category'    => 'Seminar',
                'description' => 'Seminar tahunan tentang tren kecerdasan artifisial, cloud computing, dan keamanan siber bersama praktisi industri.',
                'event_date'  => '2027-01-20',
                'start_time'  => '09:00:00',
                'end_time'    => '15:00:00',
                'venue'       => 'Gedung Innovation Center',
                'address'     => 'Jl. Teknologi No. 10, Surabaya',
            ],
            [
                'slug'        => 'workshop-ui-ux-2026',
                'event_name'  => 'Workshop UI/UX Design',
                'category'    => 'Workshop',
                'description' => 'Workshop intensif merancang antarmuka produk digital: riset pengguna, wireframe, prototyping, dan usability testing.',
                'event_date'  => '2027-02-05',
                'start_time'  => '13:00:00',
                'end_time'    => '17:00:00',
                'venue'       => 'Creative Hub Bandung',
                'address'     => 'Jl. Kreatif No. 8, Bandung',
            ],
            [
                'slug'        => 'festival-musik-nusantara-2026',
                'event_name'  => 'Festival Musik Nusantara',
                'category'    => 'Festival',
                'description' => 'Festival musik yang menampilkan musisi lokal dan nasional, pasar kuliner, serta pameran seni komunitas.',
                'event_date'  => '2027-03-10',
                'start_time'  => '16:00:00',
                'end_time'    => '23:00:00',
                'venue'       => 'Lapangan Merdeka',
                'address'     => 'Jl. Merdeka No. 1, Jakarta',
            ],
        ];

        $eventIds = [];
        foreach ($events as $event) {
            $row = $db->table('events')->where('slug', $event['slug'])->get()->getRowArray();
            if (!$row) {
                $posterPath = 'uploads/posters/' . $event['slug'] . '.jpg';
                $poster = is_file(FCPATH . $posterPath) ? $posterPath : null;

                $db->table('events')->insert([
                    'organizer_id' => $organizer['id'],
                    'category_id'  => $categoryIds[$event['category']],
                    'event_name'   => $event['event_name'],
                    'slug'         => $event['slug'],
                    'description'  => $event['description'],
                    'poster'       => $poster,
                    'event_date'   => $event['event_date'],
                    'start_time'   => $event['start_time'],
                    'end_time'     => $event['end_time'],
                    'venue'        => $event['venue'],
                    'address'      => $event['address'],
                    'status'       => 'published',
                    'created_at'   => $now,
                    'updated_at'   => $now,
                ]);
                $id = $db->insertID();
            } else {
                $id = $row['id'];
            }
            $eventIds[$event['slug']] = $id;
        }

        // ------------------------------------------------------------------
        // Kategori tiket
        // ------------------------------------------------------------------
        $tickets = [
            'seminar-teknologi-2026' => [
                ['Early Bird', 75000, 50, 5],
                ['Regular', 150000, 100, 4],
                ['VIP', 300000, 30, 2],
            ],
            'workshop-ui-ux-2026' => [
                ['Regular', 200000, 40, 2],
            ],
            'festival-musik-nusantara-2026' => [
                ['Regular', 175000, 500, 6],
                ['VIP', 450000, 100, 2],
            ],
        ];

        foreach ($tickets as $slug => $items) {
            if (!isset($eventIds[$slug])) {
                continue;
            }

            $count = $db->table('ticket_categories')
                ->where('event_id', $eventIds[$slug])
                ->countAllResults();
            if ($count > 0) {
                continue;
            }

            foreach ($items as [$name, $price, $quota, $maxPerOrder]) {
                $db->table('ticket_categories')->insert([
                    'event_id'      => $eventIds[$slug],
                    'ticket_name'   => $name,
                    'price'         => $price,
                    'quota'         => $quota,
                    'reserved_qty'  => 0,
                    'sold_qty'      => 0,
                    'max_per_order' => $maxPerOrder,
                    'sale_start'    => null,
                    'sale_end'      => null,
                    'status'        => 'active',
                    'created_at'    => $now,
                    'updated_at'    => $now,
                ]);
            }
        }

        // ------------------------------------------------------------------
        // Booking contoh: satu Paid (2 tiket VIP) dan satu Pending
        // ------------------------------------------------------------------
        $this->seedPaidBooking($db, $eventIds['seminar-teknologi-2026'], $customer, $officer, $now);
        $this->seedPendingBooking($db, $eventIds['workshop-ui-ux-2026'], $customer, $now);
    }

    private function seedPaidBooking($db, int $eventId, array $customer, array $officer, string $now): void
    {
        $code = 'TKIN-DEMO-PAID';
        if ($db->table('bookings')->where('booking_code', $code)->countAllResults() > 0) {
            return;
        }

        $vip = $db->table('ticket_categories')
            ->where('event_id', $eventId)
            ->where('ticket_name', 'VIP')
            ->get()->getRowArray();
        if (!$vip) {
            return;
        }

        $quantity = 2;
        $subtotal = (float) $vip['price'] * $quantity;
        $total    = $subtotal + 5000;

        $db->table('bookings')->insert([
            'booking_code' => $code,
            'user_id'      => $customer['id'],
            'event_id'     => $eventId,
            'booking_date' => '2026-11-25 10:00:00',
            'subtotal'     => $subtotal,
            'admin_fee'    => 5000,
            'discount'     => 0,
            'total_amount' => $total,
            'status'       => 'Paid',
            'expired_at'   => '2026-11-25 10:15:00',
            'created_at'   => '2026-11-25 10:00:00',
            'updated_at'   => '2026-11-25 10:05:00',
        ]);
        $bookingId = $db->insertID();

        $db->table('booking_items')->insert([
            'booking_id'         => $bookingId,
            'ticket_category_id' => $vip['id'],
            'quantity'           => $quantity,
            'unit_price'         => $vip['price'],
            'subtotal'           => $subtotal,
            'attendee_name'      => $customer['name'],
            'attendee_email'     => $customer['email'],
            'created_at'         => '2026-11-25 10:00:00',
            'updated_at'         => '2026-11-25 10:00:00',
        ]);
        $itemId = $db->insertID();

        $db->table('payments')->insert([
            'booking_id'        => $bookingId,
            'payment_reference' => 'PAY-DEMO-PAID',
            'payment_method'    => 'va',
            'amount'            => $total,
            'payment_status'    => 'Paid',
            'paid_at'           => '2026-11-25 10:05:00',
            'created_at'        => '2026-11-25 10:00:00',
            'updated_at'        => '2026-11-25 10:05:00',
        ]);

        $tickets = [
            ['TKT-DEMO-SEM-001', 'Valid'],
            ['TKT-DEMO-SEM-002', 'Used'],
        ];

        foreach ($tickets as $index => [$ticketCode, $status]) {
            $db->table('e_tickets')->insert([
                'booking_item_id' => $itemId,
                'ticket_code'     => $ticketCode,
                'attendee_name'   => $customer['name'],
                'attendee_email'  => $customer['email'],
                'qr_token'        => hash('sha256', 'demo-seminar-token-' . ($index + 1)),
                'status'          => $status,
                'issued_at'       => '2026-11-25 10:05:00',
                'created_at'      => '2026-11-25 10:05:00',
                'updated_at'      => '2026-11-25 10:05:00',
            ]);
            $eTicketId = $db->insertID();

            if ($status === 'Used') {
                $db->table('check_ins')->insert([
                    'e_ticket_id' => $eTicketId,
                    'officer_id'  => $officer['id'],
                    'checkin_time'=> '2026-12-02 10:15:00',
                    'status'      => 'checked_in',
                    'created_at'  => '2026-12-02 10:15:00',
                    'updated_at'  => '2026-12-02 10:15:00',
                ]);
            }
        }

        // Stok terjual untuk kategori VIP.
        $db->table('ticket_categories')->where('id', $vip['id'])->update([
            'sold_qty'   => $quantity,
            'updated_at' => $now,
        ]);
    }

    private function seedPendingBooking($db, int $eventId, array $customer, string $now): void
    {
        $code = 'TKIN-DEMO-PENDING';
        if ($db->table('bookings')->where('booking_code', $code)->countAllResults() > 0) {
            return;
        }

        $regular = $db->table('ticket_categories')
            ->where('event_id', $eventId)
            ->where('ticket_name', 'Regular')
            ->get()->getRowArray();
        if (!$regular) {
            return;
        }

        $subtotal = (float) $regular['price'];
        $total    = $subtotal + 5000;
        $expired  = date('Y-m-d H:i:s', strtotime('+1 day'));

        $db->table('bookings')->insert([
            'booking_code' => $code,
            'user_id'      => $customer['id'],
            'event_id'     => $eventId,
            'booking_date' => $now,
            'subtotal'     => $subtotal,
            'admin_fee'    => 5000,
            'discount'     => 0,
            'total_amount' => $total,
            'status'       => 'Pending',
            'expired_at'   => $expired,
            'created_at'   => $now,
            'updated_at'   => $now,
        ]);
        $bookingId = $db->insertID();

        $db->table('booking_items')->insert([
            'booking_id'         => $bookingId,
            'ticket_category_id' => $regular['id'],
            'quantity'           => 1,
            'unit_price'         => $regular['price'],
            'subtotal'           => $subtotal,
            'attendee_name'      => $customer['name'],
            'attendee_email'     => $customer['email'],
            'created_at'         => $now,
            'updated_at'         => $now,
        ]);

        $db->table('payments')->insert([
            'booking_id'        => $bookingId,
            'payment_reference' => 'PAY-DEMO-PENDING',
            'payment_method'    => 'manual',
            'amount'            => $total,
            'payment_status'    => 'Pending',
            'paid_at'           => null,
            'created_at'        => $now,
            'updated_at'        => $now,
        ]);

        $db->table('ticket_categories')->where('id', $regular['id'])->update([
            'reserved_qty' => 1,
            'updated_at'   => $now,
        ]);
    }
}

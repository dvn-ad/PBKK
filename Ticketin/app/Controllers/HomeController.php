<?php

namespace App\Controllers;

use App\Models\EventModel;
use App\Models\TicketCategoryModel;

class HomeController extends BaseController
{
    public function index()
    {
        $eventModel = new EventModel();
        $ticketModel = new TicketCategoryModel();

        $events = $eventModel->getPublished();

        // Attach available ticket categories to each event
        foreach ($events as &$event) {
            $event['ticket_categories'] = $ticketModel->getByEvent($event['id']);
        }

        return view('home/index', [
            'title' => 'Beranda - TIKETIN',
            'events' => $events,
        ]);
    }
}

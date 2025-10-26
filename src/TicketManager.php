<?php

namespace TicketApp;

class TicketManager
{
    private $ticketsFile = __DIR__ . '/../data/tickets.json';

    public function __construct()
    {
        // Ensure data directory exists
        if (!file_exists(dirname($this->ticketsFile))) {
            mkdir(dirname($this->ticketsFile), 0755, true);
        }

        // Initialize tickets file if it doesn't exist
        if (!file_exists($this->ticketsFile)) {
            file_put_contents($this->ticketsFile, json_encode([]));
        }
    }

    public function getAllTickets()
    {
        $tickets = json_decode(file_get_contents($this->ticketsFile), true) ?? [];
        // Sort by creation date, newest first
        usort($tickets, function($a, $b) {
            return strtotime($b['createdAt']) - strtotime($a['createdAt']);
        });
        return $tickets;
    }

    public function getTicket($id)
    {
        $tickets = $this->getAllTickets();
        foreach ($tickets as $ticket) {
            if ($ticket['id'] == $id) {
                return $ticket;
            }
        }
        return null;
    }

    public function createTicket($data)
    {
        $tickets = $this->getAllTickets();

        $newTicket = [
            'id' => uniqid(),
            'title' => trim($data['title']),
            'description' => trim($data['description'] ?? ''),
            'status' => $data['status'],
            'priority' => $data['priority'] ?? 'medium',
            'createdAt' => date('c'),
            'updatedAt' => date('c')
        ];

        $tickets[] = $newTicket;
        $this->saveTickets($tickets);

        return $newTicket;
    }

    public function updateTicket($id, $data)
    {
        $tickets = $this->getAllTickets();
        $updated = false;

        foreach ($tickets as &$ticket) {
            if ($ticket['id'] == $id) {
                $ticket['title'] = trim($data['title']);
                $ticket['description'] = trim($data['description'] ?? '');
                $ticket['status'] = $data['status'];
                $ticket['priority'] = $data['priority'] ?? $ticket['priority'];
                $ticket['updatedAt'] = date('c');
                $updated = true;
                break;
            }
        }

        if ($updated) {
            $this->saveTickets($tickets);
            return true;
        }

        return false;
    }

    public function deleteTicket($id)
    {
        $tickets = $this->getAllTickets();
        $filteredTickets = array_filter($tickets, function($ticket) use ($id) {
            return $ticket['id'] != $id;
        });

        if (count($filteredTickets) !== count($tickets)) {
            $this->saveTickets(array_values($filteredTickets));
            return true;
        }

        return false;
    }

    public function getStats()
    {
        $tickets = $this->getAllTickets();
        
        return [
            'total' => count($tickets),
            'open' => count(array_filter($tickets, function($ticket) {
                return $ticket['status'] === 'open';
            })),
            'in_progress' => count(array_filter($tickets, function($ticket) {
                return $ticket['status'] === 'in_progress';
            })),
            'closed' => count(array_filter($tickets, function($ticket) {
                return $ticket['status'] === 'closed';
            }))
        ];
    }

    private function saveTickets($tickets)
    {
        file_put_contents($this->ticketsFile, json_encode($tickets, JSON_PRETTY_PRINT));
    }
}
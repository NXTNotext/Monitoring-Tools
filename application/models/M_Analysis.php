<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_Analysis extends CI_Model {

    private function get_request_items_qty_column() {
        if (!$this->db->table_exists('request_items')) {
            return null;
        }
        $fields = $this->db->list_fields('request_items');
        foreach (['qty', 'qty_requested', 'quantity', 'jumlah', 'total_qty'] as $col) {
            if (in_array($col, $fields)) {
                return $col;
            }
        }
        return null;
    }

    public function get_kpi_summary($days = 7, $year = null) {
        $year = $year ?: date('Y');
        $date_from = date('Y-m-d H:i:s', strtotime("-{$days} days"));

        // 1. Total Alat (Total unit stok tersedia)
        $total_tools_row = $this->db->select_sum('quantity')->get('tools')->row();
        $total_tools = (int)($total_tools_row->quantity ?? 0);

        // 2. Sedang Dipinjam
        $this->db->where_not_in('status', ['Returned', 'Rejected', 'Completed']);
        $currently_borrowed = $this->db->count_all_results('requests');

        // 3. Terlambat Kembali
        $this->db->where_not_in('status', ['Returned', 'Rejected', 'Completed']);
        $this->db->where('return_date_est <', date('Y-m-d H:i:s'));
        $overdue_count = $this->db->count_all_results('requests');

        // 4. Total Peminjaman dalam periode filter
        $this->db->where('YEAR(borrow_date)', $year);
        if ($days > 0) {
            $this->db->where('borrow_date >=', $date_from);
        }
        $total_borrowings = $this->db->count_all_results('requests');

        return [
            'total_tools'        => $total_tools,
            'currently_borrowed' => $currently_borrowed,
            'overdue_count'      => $overdue_count,
            'total_borrowings'   => $total_borrowings
        ];
    }

    public function get_top_borrowed_tools($days = 7, $limit = 5) {
        $date_from = date('Y-m-d H:i:s', strtotime("-{$days} days"));
        $qty_col = $this->get_request_items_qty_column();

        if ($qty_col !== null) {
            $this->db->select("t.tool_name, COALESCE(SUM(ri.`{$qty_col}`), 0) as total_qty", false);
            $this->db->from('request_items ri');
            $this->db->join('requests r', 'r.id = ri.request_id', 'left');
            $this->db->join('tools t', 't.id = ri.tool_id', 'inner');
            if ($days > 0) {
                $this->db->where("(r.borrow_date >= '{$date_from}' OR r.borrow_date IS NULL)", null, false);
            }
            $this->db->group_by('ri.tool_id');
            $this->db->order_by('total_qty', 'DESC');
            $this->db->limit($limit);
            $rows = $this->db->get()->result_array();
        } else {
            $this->db->select('t.tool_name, COALESCE(SUM(r.qty_requested), 0) as total_qty', false);
            $this->db->from('requests r');
            $this->db->join('tools t', 't.id = r.tool_id', 'inner');
            if ($days > 0) {
                $this->db->where('r.borrow_date >=', $date_from);
            }
            $this->db->group_by('r.tool_id');
            $this->db->order_by('total_qty', 'DESC');
            $this->db->limit($limit);
            $rows = $this->db->get()->result_array();
        }

        $grand_total = array_sum(array_map('intval', array_column($rows, 'total_qty')));
        foreach ($rows as &$row) {
            $row['total_qty']  = (int)$row['total_qty'];
            $row['percentage'] = $grand_total > 0 ? round(($row['total_qty'] / $grand_total) * 100) : 0;
        }
        return $rows;
    }

    public function get_category_breakdown($days = 7) {
        $tools = $this->db->get('tools')->result_array();
        $categories = [
            'Perkakas Tangan'                  => 0,
            'Alat Berat & Lifting'             => 0,
            'Alat Elektrik & Diagnostik'       => 0,
            'Kesehatan & Keselamatan Kerja (K3)' => 0
        ];

        foreach ($tools as $t) {
            $name = strtoupper($t['tool_name'] ?? '');
            $qty  = max(1, (int)($t['quantity'] ?? 1));

            if (preg_match('/(HELM|SAFETY|VEST|GLOVE|K3|APAR|HARNESS|GOGGLE)/', $name)) {
                $categories['Kesehatan & Keselamatan Kerja (K3)'] += $qty;
            } elseif (preg_match('/(DRILL|BOR|GRINDER|GERINDA|LAS|WELD|MULTIMETER|CLAMP|ELECTRIC|SENSOR)/', $name)) {
                $categories['Alat Elektrik & Diagnostik'] += $qty;
            } elseif (preg_match('/(JACK|HOIST|SLING|CRANE|HYDRAULIC|PRESS|PISTON|PULLER)/', $name)) {
                $categories['Alat Berat & Lifting'] += $qty;
            } else {
                $categories['Perkakas Tangan'] += $qty;
            }
        }

        $sum = array_sum($categories);
        $result = [];
        foreach ($categories as $label => $val) {
            $result[] = [
                'label'      => $label,
                'value'      => $val,
                'percentage' => $sum > 0 ? round(($val / $sum) * 100) : 0
            ];
        }
        return $result;
    }

    public function get_procurement_recommendations($limit = 10) {
        $qty_col = $this->get_request_items_qty_column();

        if ($qty_col !== null) {
            $sql = "SELECT t.id, t.tool_name, t.part_number, t.quantity AS current_stock,
                           COALESCE(SUM(ri.`{$qty_col}`), 0) AS borrow_freq
                    FROM tools t
                    LEFT JOIN request_items ri ON ri.tool_id = t.id
                    GROUP BY t.id
                    ORDER BY (COALESCE(SUM(ri.`{$qty_col}`), 0) / (t.quantity + 1)) DESC, borrow_freq DESC
                    LIMIT ?";
        } else {
            $sql = "SELECT t.id, t.tool_name, t.part_number, t.quantity AS current_stock,
                           COALESCE(SUM(r.qty_requested), 0) AS borrow_freq
                    FROM tools t
                    LEFT JOIN requests r ON r.tool_id = t.id
                    GROUP BY t.id
                    ORDER BY (COALESCE(SUM(r.qty_requested), 0) / (t.quantity + 1)) DESC, borrow_freq DESC
                    LIMIT ?";
        }

        $rows = $this->db->query($sql, [$limit])->result_array();
        $freqs = array_map('intval', array_column($rows, 'borrow_freq'));
        $max_freq = max(1, !empty($freqs) ? max($freqs) : 1);

        foreach ($rows as &$row) {
            $stock = (int)$row['current_stock'];
            $freq  = (int)$row['borrow_freq'];
            $ratio = $freq / ($stock + 1);

            $row['demand_percent'] = min(100, round(($freq / $max_freq) * 100));

            $upper = strtoupper($row['tool_name']);
            if (preg_match('/(HELM|SAFETY|VEST|K3|HARNESS)/', $upper)) {
                $row['category'] = 'K3 & Safety';
            } elseif (preg_match('/(DRILL|BOR|GRINDER|LAS|MULTIMETER|ELECTRIC)/', $upper)) {
                $row['category'] = 'Alat Elektrik';
            } elseif (preg_match('/(JACK|HOIST|HYDRAULIC|PISTON|PULLER)/', $upper)) {
                $row['category'] = 'Alat Berat';
            } else {
                $row['category'] = 'Perkakas Tangan';
            }

            if ($stock <= 1 || $ratio >= 2.0) {
                $row['rec_label'] = 'Sangat Dibutuhkan';
                $row['rec_badge'] = 'badge-danger';
            } elseif ($stock <= 3 || $ratio >= 1.0) {
                $row['rec_label'] = '+' . max(3, (int)ceil($freq * 0.25)) . ' Unit';
                $row['rec_badge'] = 'badge-warning text-dark';
            } else {
                $row['rec_label'] = 'Stok Aman';
                $row['rec_badge'] = 'badge-success';
            }
        }

        return $rows;
    }
}
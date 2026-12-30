<?php

namespace App;

class Report
{
    // Berekent de gefactureerde omzet exclusief btw.
    public static function getRevenue(string $from, string $to): float
    {
        $conn = Db::getConnection();

        $sql = "SELECT COALESCE(SUM(il.amount_excl_vat), 0)
                FROM invoice_lines il
                INNER JOIN invoices i ON i.id = il.fk_invoice_id
                WHERE i.invoice_date BETWEEN :date_from AND :date_to";

        $statement = $conn->prepare($sql);
        $statement->execute([
            'date_from' => $from,
            'date_to' => $to
        ]);

        return (float) $statement->fetchColumn();
    }

    // Berekent de bedrijfskosten van voltooide opdrachten.
    public static function getCompanyCosts(string $from, string $to): float
    {
        $conn = Db::getConnection();

        $sql = "SELECT COALESCE(SUM(p.company_cost_per_call), 0)
                FROM call_assignments ca
                INNER JOIN calls c ON c.id = ca.fk_call_id
                INNER JOIN memberships m ON m.id = c.fk_membership_id
                INNER JOIN prices p ON p.id = m.fk_price_id
                WHERE ca.completed_at >= :date_from
                  AND ca.completed_at < DATE_ADD(:date_to, INTERVAL 1 DAY)
                  AND ca.is_no_show = 0";

        $statement = $conn->prepare($sql);
        $statement->execute([
            'date_from' => $from,
            'date_to' => $to
        ]);

        return (float) $statement->fetchColumn();
    }

    // Berekent de winst exclusief btw.
    public static function getProfit(string $from, string $to): float
    {
        return self::getRevenue($from, $to)
            - self::getCompanyCosts($from, $to);
    }

    // Geeft de categorieën terug, gesorteerd op aantal oproepen.
    public static function getTopCategories(string $from, string $to): array
    {
        $conn = Db::getConnection();

        $sql = "SELECT cat.name, COUNT(*) AS total
                FROM calls c
                INNER JOIN categories cat ON cat.id = c.fk_category_id
                WHERE c.created_at >= :date_from
                  AND c.created_at < DATE_ADD(:date_to, INTERVAL 1 DAY)
                GROUP BY cat.id, cat.name
                ORDER BY total DESC, cat.name ASC";

        $statement = $conn->prepare($sql);
        $statement->execute([
            'date_from' => $from,
            'date_to' => $to
        ]);

        return $statement->fetchAll(\PDO::FETCH_ASSOC);
    }
}
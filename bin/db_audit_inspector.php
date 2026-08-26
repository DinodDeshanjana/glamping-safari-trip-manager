<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Config\Config;
use App\Core\Database;

Config::load();
$db = Database::instance();

echo "=== TABLES & ROW COUNTS ===\n";
$tables = $db->fetchAll('SHOW TABLES');
foreach ($tables as $t) {
    $tbl = current($t);
    $cnt = $db->fetch("SELECT COUNT(*) as c FROM `$tbl`")['c'];
    $engine = $db->fetch("SELECT ENGINE, TABLE_COLLATION FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?", [$tbl]);
    $cols = $db->fetchAll("DESCRIBE `$tbl`");
    $pk = [];
    foreach ($cols as $col) {
        if ($col['Key'] === 'PRI') $pk[] = $col['Field'];
    }
    echo sprintf("%-25s | PK: %-15s | Engine: %-6s | Collation: %-25s | Rows: %d\n", $tbl, implode(',', $pk), $engine['ENGINE'] ?? 'InnoDB', $engine['TABLE_COLLATION'] ?? '', $cnt);
}

echo "\n=== FOREIGN KEYS & REFERENTIAL ACTIONS ===\n";
$fks = $db->fetchAll("
    SELECT 
        k.TABLE_NAME, 
        k.COLUMN_NAME, 
        k.CONSTRAINT_NAME, 
        k.REFERENCED_TABLE_NAME, 
        k.REFERENCED_COLUMN_NAME,
        r.UPDATE_RULE,
        r.DELETE_RULE
    FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE k
    JOIN INFORMATION_SCHEMA.REFERENTIAL_CONSTRAINTS r 
      ON k.CONSTRAINT_NAME = r.CONSTRAINT_NAME AND k.TABLE_SCHEMA = r.CONSTRAINT_SCHEMA
    WHERE k.TABLE_SCHEMA = DATABASE() 
      AND k.REFERENCED_TABLE_NAME IS NOT NULL
    ORDER BY k.TABLE_NAME, k.CONSTRAINT_NAME
");
foreach ($fks as $fk) {
    echo sprintf("%-20s.%-20s -> %-18s.%-10s | ON DELETE %-10s | ON UPDATE %-10s | (%s)\n", 
        $fk['TABLE_NAME'], $fk['COLUMN_NAME'], $fk['REFERENCED_TABLE_NAME'], $fk['REFERENCED_COLUMN_NAME'], 
        $fk['DELETE_RULE'], $fk['UPDATE_RULE'], $fk['CONSTRAINT_NAME']
    );
}

echo "\n=== ALL INDEXES ===\n";
$indexes = $db->fetchAll("
    SELECT TABLE_NAME, INDEX_NAME, NON_UNIQUE, GROUP_CONCAT(COLUMN_NAME ORDER BY SEQ_IN_INDEX) AS COLS
    FROM INFORMATION_SCHEMA.STATISTICS
    WHERE TABLE_SCHEMA = DATABASE()
    GROUP BY TABLE_NAME, INDEX_NAME, NON_UNIQUE
    ORDER BY TABLE_NAME, INDEX_NAME
");
foreach ($indexes as $idx) {
    $type = ($idx['INDEX_NAME'] === 'PRIMARY') ? 'PRIMARY KEY' : (($idx['NON_UNIQUE'] == 0) ? 'UNIQUE KEY' : 'INDEX');
    echo sprintf("%-25s | %-12s | %-30s | (%s)\n", $idx['TABLE_NAME'], $type, $idx['INDEX_NAME'], $idx['COLS']);
}

echo "\n=== ORPHAN RECORD INTEGRITY CHECK ===\n";
$checks = [
    ['payments', 'booking_id', 'bookings', 'id'],
    ['invoices', 'booking_id', 'bookings', 'id'],
    ['safaris', 'booking_id', 'bookings', 'id'],
    ['safari_assignments', 'safari_id', 'safaris', 'id'],
    ['safari_assignments', 'vehicle_id', 'vehicles', 'id'],
    ['booking_meals', 'booking_id', 'bookings', 'id'],
    ['booking_meals', 'meal_plan_id', 'meal_plans', 'id'],
    ['booking_guests', 'booking_id', 'bookings', 'id'],
    ['payment_evidence', 'payment_id', 'payments', 'id'],
    ['notifications', 'user_id', 'users', 'id'],
    ['notifications', 'booking_id', 'bookings', 'id'],
    ['tents', 'tent_type_id', 'tent_types', 'id'],
    ['bookings', 'tent_id', 'tents', 'id'],
    ['bookings', 'user_id', 'users', 'id'],
    ['customers', 'user_id', 'users', 'id'],
];

foreach ($checks as $c) {
    [$childTable, $childCol, $parentTable, $parentCol] = $c;
    $sql = "SELECT c.`$childCol` FROM `$childTable` c LEFT JOIN `$parentTable` p ON p.`$parentCol` = c.`$childCol` WHERE c.`$childCol` IS NOT NULL AND p.`$parentCol` IS NULL LIMIT 5";
    try {
        $orphans = $db->fetchAll($sql);
        $count = count($orphans);
        if ($count > 0) {
            echo sprintf("[ORPHAN FOUND] %s.%s has %d dangling references to missing %s.%s\n", $childTable, $childCol, $count, $parentTable, $parentCol);
        } else {
            echo sprintf("[CLEAN] %s.%s -> %s.%s (0 orphans)\n", $childTable, $childCol, $parentTable, $parentCol);
        }
    } catch (\Throwable $e) {
        echo sprintf("[ERROR] %s.%s check failed: %s\n", $childTable, $childCol, $e->getMessage());
    }
}

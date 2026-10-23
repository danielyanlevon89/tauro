
<?php
/**
 * Temporary WordPress URL migration script.
 * Delete this file immediately after use.
 */

define('WP_USE_THEMES', false);
require_once __DIR__ . '/wp-load.php';

// Add a secret token before running this script.
$secret = 'REPLACE_WITH_A_LONG_RANDOM_SECRET';
if (
    !isset($_GET['token']) ||
    !hash_equals($secret, (string) $_GET['token'])
) {
    http_response_code(403);
    exit('Forbidden');
}

global $wpdb;

$old_url = 'http://localhost';
$new_url = 'https://dev.petals.am';

// Update the WordPress URL options.
update_option('home', $new_url);
update_option('siteurl', $new_url);

$tables = $wpdb->get_col('SHOW TABLES');
$updated = 0;

foreach ($tables as $table) {
    // Only process tables using the WordPress table prefix.
    if (strpos($table, $wpdb->prefix) !== 0) {
        continue;
    }

    $columns = $wpdb->get_results(
        "SHOW COLUMNS FROM `$table`",
        ARRAY_A
    );

    foreach ($columns as $column) {
        $type = strtolower($column['Type']);

        // Only process text-like columns.
        if (
            strpos($type, 'char') === false &&
            strpos($type, 'text') === false &&
            strpos($type, 'json') === false
        ) {
            continue;
        }

        $column_name = $column['Field'];

        // Escape identifiers and values.
        $table_sql = '`' . str_replace('`', '``', $table) . '`';
        $column_sql = '`' . str_replace('`', '``', $column_name) . '`';

        // Preserve GUIDs, matching WP-CLI's --skip-columns=guid.
        if (
            $table === $wpdb->posts &&
            $column_name === 'guid'
        ) {
            continue;
        }

        // Fetch matching rows and replace safely, including serialized data.
        $primary_keys = $wpdb->get_results(
            "SHOW KEYS FROM $table_sql WHERE Key_name = 'PRIMARY'",
            ARRAY_A
        );

        if (empty($primary_keys)) {
            continue;
        }

        $pk = $primary_keys[0]['Column_name'];
        $pk_sql = '`' . str_replace('`', '``', $pk) . '`';

        $rows = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT $pk_sql, $column_sql
                 FROM $table_sql
                 WHERE $column_sql LIKE %s",
                '%' . $wpdb->esc_like($old_url) . '%'
            ),
            ARRAY_A
        );

        foreach ($rows as $row) {
            $value = $row[$column_name];

            // Use a recursive replacement that respects serialized values.
            $replace = function ($value) use (&$replace, $old_url, $new_url) {
                if (is_string($value)) {
                    return str_replace($old_url, $new_url, $value);
                }

                if (is_array($value)) {
                    foreach ($value as $key => $item) {
                        $value[$key] = $replace($item);
                    }
                }

                if (is_object($value)) {
                    foreach ($value as $key => $item) {
                        $value->$key = $replace($item);
                    }
                }

                return $value;
            };

            $unserialized = maybe_unserialize($value);

            if (is_string($unserialized)) {
                $new_value = str_replace(
                    $old_url,
                    $new_url,
                    $unserialized
                );
            } elseif (is_array($unserialized) || is_object($unserialized)) {
                $new_value = serialize($replace($unserialized));
            } else {
                continue;
            }

            if ($new_value !== $value) {
                $wpdb->update(
                    $table,
                    [$column_name => $new_value],
                    [$pk => $row[$pk]],
                    ['%s'],
                    ['%s']
                );

                $updated++;
            }
        }
    }
}

wp_cache_flush();

echo 'Migration finished. Updated fields: ' . intval($updated);

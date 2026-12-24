<?php
define('IN_MYBB', 1);
error_reporting(E_ALL);

function check_result($ok, $message)
{
    if (!$ok) {
        throw new RuntimeException($message);
    }
}

$plugins = new class {
    public $hooks = array();
    function add_hook($name, $callback, $priority) { $this->hooks[$name] = $callback; }
};
$db = new class {
    public $rows = array('settinggroups' => array(), 'settings' => array());
    function escape_string($value) { return addslashes($value); }
    function simple_select($table, $field, $where) {
        foreach ($this->rows[$table] as $row) {
            if ($where === "name='{$row['name']}'") {
                return $row;
            }
        }
        return array();
    }
    function fetch_field($row, $field) { return $row[$field] ?? false; }
    function insert_query($table, $row) {
        $id = count($this->rows[$table]) + 1;
        $row[$table === 'settings' ? 'sid' : 'gid'] = $id;
        $this->rows[$table][$id] = $row;
        return $id;
    }
    function update_query($table, $row, $where) {
        foreach ($this->rows[$table] as $id => $old) {
            if ($where === "sid='{$id}'") {
                $this->rows[$table][$id] = $row + $old;
            }
        }
    }
    function delete_query($table, $where) {
        foreach ($this->rows[$table] as $id => $row) {
            if ($where === "gid='{$row['gid']}'") {
                unset($this->rows[$table][$id]);
            }
        }
    }
};
$mybb = new stdClass();
function rebuild_settings()
{
    global $mybb, $db;
    $mybb->settings = array_column($db->rows['settings'], 'value', 'name');
}

require __DIR__ . '/../Upload/inc/plugins/header_injector.php';
header_injector_install();
$matomo = '<script>var _paq = window._paq || [];</script>';
$html = '<meta name="example" content="{$literal}">';
foreach ($db->rows['settings'] as $id => $row) {
    if ($row['name'] === 'header_injector_matomo') {
        $analyticsId = $id;
        $db->rows['settings'][$id]['title'] = 'Matomo tracking code';
        $db->rows['settings'][$id]['value'] = $matomo;
    }
}
header_injector_deactivate();
header_injector_activate();
check_result($db->rows['settings'][$analyticsId]['title'] === 'Analytics and tracking code', 'existing label not updated');
check_result(header_injector_is_installed() && count($db->rows['settings']) === 2, 'settings duplicated');
$mybb->settings['header_injector_html'] = $html;
$head = $plugins->hooks['global_end'];
check_result(array_keys($plugins->hooks) === array('global_end'), 'unexpected page hook');
$headerinclude = 'original';
$head();
check_result(trim($headerinclude) === "original\n$matomo\n\n$html", 'snippet order or retention');

foreach (array('new theme', 'old theme' . $matomo) as $theme) {
    $headerinclude = $theme;
    $head();
    $head();
    foreach (array($matomo, $html) as $snippet) {
        check_result(substr_count($headerinclude, $snippet) === 1, 'missing or duplicate head content');
    }
}
$mybb->settings['header_injector_matomo'] = '';
$mybb->settings['header_injector_html'] = '<script src="/jscripts/custom.js" defer></script>';
$headerinclude = 'theme';
$head();
check_result(trim($headerinclude) === "theme\n" . $mybb->settings['header_injector_html'], 'updated script');
$mybb->settings['header_injector_html'] = '';
$headerinclude = 'unchanged';
$head();
check_result($headerinclude === 'unchanged', 'blank settings');
header_injector_uninstall();
check_result(!header_injector_is_installed() && !$mybb->settings, 'uninstall');
echo "Header Injector tests passed.\n";

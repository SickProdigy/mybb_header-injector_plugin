<?php
/**
 * Header Injector
 *
 * Copyright (C) 2026 SickProdigy
 * SPDX-License-Identifier: GPL-3.0-only
 */

if (!defined('IN_MYBB')) {
    die('Direct initialization of this file is not allowed.');
}

function header_injector_info()
{
    return array(
        'name' => 'Header Injector',
        'description' => 'Adds trusted head snippets across forum themes.',
        'website' => 'https://sickgaming.net/',
        'author' => 'SickProdigy',
        'authorsite' => 'https://sickgaming.net/',
        'version' => '1.0.0',
        'compatibility' => '18*',
        'license' => 'GPL-3.0-only'
    );
}

function header_injector_gid()
{
    global $db;

    $query = $db->simple_select('settinggroups', 'gid', "name='header_injector'");
    return (int)$db->fetch_field($query, 'gid');
}

function header_injector_is_installed()
{
    return header_injector_gid() > 0;
}

function header_injector_install()
{
    header_injector_ensure_settings();
}

function header_injector_activate()
{
    header_injector_ensure_settings();
}

function header_injector_deactivate()
{
    // All output is hook-based. Keep saved snippets until uninstall.
}

function header_injector_uninstall()
{
    global $db;

    $gid = header_injector_gid();
    if ($gid) {
        $db->delete_query('settings', "gid='{$gid}'");
        $db->delete_query('settinggroups', "gid='{$gid}'");
        rebuild_settings();
    }
}

function header_injector_ensure_settings()
{
    global $db;

    $gid = header_injector_gid();
    if (!$gid) {
        $gid = (int)$db->insert_query('settinggroups', array(
            'name' => 'header_injector',
            'title' => 'Header Injector',
            'description' => 'Site-wide head snippets for all forum themes.',
            'disporder' => 1,
            'isdefault' => 0
        ));
    }

    $fields = array(
        // Retain the original key so existing installations keep their saved code.
        'matomo' => array('Analytics and tracking code', 'Paste the complete snippet from your analytics provider, including script tags. Leave blank to disable. Remove any old theme copy first.', 'textarea', ''),
        'html' => array('Additional head HTML', 'Trusted HTML only. Scripts run for every visitor. Add advertising scripts, meta or link tags in display order. MyBB template expressions are not evaluated.', 'textarea', '')
    );

    $order = 0;
    foreach ($fields as $key => $field) {
        $name = 'header_injector_' . $key;
        $query = $db->simple_select('settings', 'sid', "name='{$name}'");
        $sid = (int)$db->fetch_field($query, 'sid');
        $row = array(
            'gid' => $gid,
            'name' => $name,
            'title' => $db->escape_string($field[0]),
            'description' => $db->escape_string($field[1]),
            'optionscode' => $field[2],
            'disporder' => ++$order,
            'isdefault' => 0
        );
        if ($sid) {
            $db->update_query('settings', $row, "sid='{$sid}'");
        } else {
            $row['value'] = $field[3];
            $db->insert_query('settings', $row);
        }
    }
    rebuild_settings();
}

if (!defined('IN_ADMINCP')) {
    $plugins->add_hook('global_end', 'header_injector_head', 100);
}

function header_injector_head()
{
    global $mybb, $headerinclude;

    if (!isset($headerinclude)) {
        return;
    }

    $settings = $mybb->settings;
    foreach (array('header_injector_matomo', 'header_injector_html') as $name) {
        $snippet = isset($settings[$name]) ? trim($settings[$name]) : '';
        if ($snippet !== '' && strpos($headerinclude, $snippet) === false) {
            $headerinclude .= "\n" . $snippet . "\n";
        }
    }
}

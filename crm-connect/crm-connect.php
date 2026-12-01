<?php
/**
 * CRM Connect — sends website form leads to the Staffshaw CRM.
 * Drop-in for every brand site. No dependencies (PHP 7.2+, cURL).
 *
 * Install (see README.md):
 *   1. Copy this crm-connect/ folder into the site root.
 *   2. In .env:   CRM_LEAD_URL=https://crm.staffshaw.com/api/v1/intake/lead
 *                 CRM_LEAD_KEY=blk_...        (php artisan brand:lead-key <brand id>, on the CRM)
 *   3. At the top of the file that handles form POSTs (e.g. inc/form.php), after the session starts:
 *          require_once __DIR__ . '/../crm-connect/crm-connect.php';
 *          crm_connect_boot();
 *
 * What it does:
 *   - On every page view: remembers where the visitor first came from (ad click ids, UTM,
 *     referrer, landing page) for the session.
 *   - On a POST of a lead form (CRM_LEAD_FORMS, by default cta1..cta5 and contact): after the
 *     site has handled the form and redirected to the thank-you page, sends the lead to the CRM.
 *     Failed validations (no redirect) are not sent.
 *   - Never breaks the site: if the CRM is down, the lead is queued in crm-connect/storage and
 *     sent with the next successful submission. The site's own email keeps working as before.
 *
 * For a custom handler that doesn't redirect, call crm_connect_send_lead('form-name', $_POST) yourself.
 */

if (!function_exists('crm_connect_boot')) {

    function crm_connect_env($key, $default = '')
    {
        static $file = null;
        $v = getenv($key);
        if ($v !== false && $v !== '') {
            return $v;
        }
        if ($file === null) {
            $file = array();
            $path = dirname(__DIR__) . '/.env';
            if (is_readable($path)) {
                foreach (file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                    if (strpos(ltrim($line), '#') === 0 || strpos($line, '=') === false) {
                        continue;
                    }
                    list($k, $val) = array_map('trim', explode('=', $line, 2));
                    $file[$k] = trim($val, "\"'");
                }
            }
        }

        return isset($file[$key]) && $file[$key] !== '' ? $file[$key] : $default;
    }

    function crm_connect_enabled()
    {
        return strtolower(crm_connect_env('CRM_LEAD_ENABLED', 'true')) !== 'false'
            && crm_connect_env('CRM_LEAD_URL') !== ''
            && crm_connect_env('CRM_LEAD_KEY') !== '';
    }

    /** Call once per request, early, after session_start(). */
    function crm_connect_boot()
    {
        if (session_status() !== PHP_SESSION_ACTIVE && !headers_sent()) {
            @session_start();
        }
        crm_connect_remember_visit();

        if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST' || !crm_connect_enabled()) {
            return;
        }
        $form = crm_connect_detect_form($_POST);
        if ($form === null) {
            return;
        }
        $post = $_POST;
        register_shutdown_function(function () use ($form, $post) {
            if (!crm_connect_redirected_to_success()) {
                return; // the site rejected the form (validation error) — nothing to send
            }
            if (function_exists('fastcgi_finish_request')) {
                @fastcgi_finish_request(); // let the visitor go; send in the background
            }
            crm_connect_send_lead($form, $post);
        });
    }

    /** First-touch details the site doesn't keep itself: click ids, landing page, outside referrer. */
    function crm_connect_remember_visit()
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            return;
        }
        $keys = array('gclid', 'fbclid', 'msclkid', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content');
        $seen = isset($_SESSION['crm_connect']) && is_array($_SESSION['crm_connect']) ? $_SESSION['crm_connect'] : array();

        if (empty($seen['landing_page'])) {
            $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
            $seen['landing_page'] = substr(($https ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? ''), 0, 500);
            $ref = $_SERVER['HTTP_REFERER'] ?? '';
            $host = $_SERVER['HTTP_HOST'] ?? '';
            if ($ref !== '' && ($host === '' || stripos($ref, $host) === false)) {
                $seen['referrer'] = substr($ref, 0, 500);
            }
        }
        foreach ($keys as $k) {
            if (empty($seen[$k]) && !empty($_GET[$k]) && is_string($_GET[$k])) {
                $seen[$k] = substr($_GET[$k], 0, 255);
            }
        }
        $_SESSION['crm_connect'] = $seen;
    }

    function crm_connect_detect_form(array $post)
    {
        $forms = array_filter(array_map('trim', explode(',', crm_connect_env('CRM_LEAD_FORMS', 'cta1,cta2,cta3,cta4,cta5,contact'))));
        foreach ($forms as $f) {
            if (!empty($post[$f])) {
                return $f;
            }
        }

        return null;
    }

    function crm_connect_redirected_to_success()
    {
        $match = crm_connect_env('CRM_LEAD_SUCCESS', 'thankyou');
        foreach (headers_list() as $h) {
            if (stripos($h, 'Location:') === 0 && stripos($h, $match) !== false) {
                return true;
            }
        }

        return false;
    }

    /** Maps the site's field names to the CRM's. Everything else is kept as "fields". */
    function crm_connect_build_payload($form, array $post)
    {
        $pick = function (array $names) use ($post) {
            foreach ($names as $n) {
                if (isset($post[$n]) && is_string($post[$n]) && trim($post[$n]) !== '') {
                    return trim($post[$n]);
                }
            }

            return null;
        };

        $name = $pick(array('name', 'full_name', 'fullname', 'contact_pname', 'person_name', 'your_name'));
        if ($name === null && ($pick(array('first_name')) || $pick(array('last_name')))) {
            $name = trim($pick(array('first_name')) . ' ' . $pick(array('last_name')));
        }

        $mapped = array('name', 'full_name', 'fullname', 'contact_pname', 'person_name', 'your_name', 'first_name', 'last_name',
            'email', 'person_email', 'clients_email', 'your_email', 'phone', 'person_phone', 'number', 'tel', 'phone_number',
            'company', 'company_name', 'business_name', 'service', 'services', 'budget', 'message', 'comments', 'msg', 'description');
        $trackingKeys = array('first_source', 'first_medium', 'first_campaign', 'last_source', 'last_medium', 'last_campaign',
            'url', 'domain', 'subject', 'ip', 'city', 'region', 'country', 'source');
        $skip = array_merge($mapped, $trackingKeys, crm_connect_hidden_skip_keys(), array($form));

        $fields = array();
        foreach ($post as $k => $v) {
            if (in_array($k, $skip, true) || strpos((string) $k, 'g-recaptcha') === 0) {
                continue;
            }
            if (is_array($v)) {
                $v = implode(', ', array_map('strval', $v));
            }
            $v = trim((string) $v);
            if ($v !== '' && count($fields) < 50) {
                $fields[(string) $k] = substr($v, 0, 1000);
            }
        }

        $tracking = array();
        foreach ($trackingKeys as $k) {
            if (!empty($post[$k]) && is_string($post[$k])) {
                $tracking[$k] = substr(trim($post[$k]), 0, 500);
            }
        }
        // The site's own first/last touch (session) fills gaps in the posted hidden fields.
        foreach (array('first' => 'first_touch', 'last' => 'last_touch') as $p => $sk) {
            if (!empty($_SESSION[$sk]) && is_array($_SESSION[$sk])) {
                foreach (array('source', 'medium', 'campaign') as $f) {
                    if (empty($tracking["{$p}_{$f}"]) && !empty($_SESSION[$sk][$f])) {
                        $tracking["{$p}_{$f}"] = substr((string) $_SESSION[$sk][$f], 0, 255);
                    }
                }
            }
        }
        if (!empty($_SESSION['crm_connect']) && is_array($_SESSION['crm_connect'])) {
            foreach ($_SESSION['crm_connect'] as $k => $v) {
                if (is_string($v) && $v !== '') {
                    $tracking[$k] = $v;
                }
            }
        }
        if (empty($tracking['page_url'])) {
            $tracking['page_url'] = $tracking['url'] ?? ($_SERVER['HTTP_REFERER'] ?? '');
        }
        if (empty($tracking['ip']) || !filter_var($tracking['ip'], FILTER_VALIDATE_IP)) {
            $tracking['ip'] = $_SERVER['REMOTE_ADDR'] ?? '';
        }
        $tracking['user_agent'] = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 300);
        unset($tracking['url']);

        $honeypotField = crm_connect_env('CRM_LEAD_HONEYPOT', 'website_url');

        return array(
            'form' => $form,
            'name' => $name,
            'email' => $pick(array('email', 'person_email', 'clients_email', 'your_email')),
            'phone' => $pick(array('phone', 'person_phone', 'number', 'tel', 'phone_number')),
            'company' => $pick(array('company', 'company_name', 'business_name')),
            'service' => $pick(array('service', 'services')),
            'budget' => $pick(array('budget')),
            'message' => $pick(array('message', 'comments', 'msg', 'description')),
            'fields' => (object) $fields,
            'tracking' => (object) array_filter($tracking, function ($v) {
                return $v !== null && $v !== '';
            }),
            'honeypot' => isset($post[$honeypotField]) ? (string) $post[$honeypotField] : null,
        );
    }

    function crm_connect_hidden_skip_keys()
    {
        $extra = crm_connect_env('CRM_LEAD_SKIP_FIELDS', '');

        return array_merge(array(crm_connect_env('CRM_LEAD_HONEYPOT', 'website_url')), array_filter(array_map('trim', explode(',', $extra))));
    }

    /**
     * Sends one lead. Returns true when it's finished with: accepted by the CRM (also a duplicate
     * or honeypot), or rejected for good (bad key / invalid data — logged, not retried).
     * Returns false when it was queued to try again later.
     */
    function crm_connect_send_lead($form, array $post)
    {
        if (!crm_connect_enabled()) {
            return false;
        }
        $payload = crm_connect_build_payload($form, $post);
        if (empty($payload['email'])) {
            return false; // the CRM needs an email address
        }
        $ok = crm_connect_post($payload);
        if ($ok) {
            crm_connect_flush_queue(5);
        } else {
            crm_connect_queue($payload);
        }

        return $ok;
    }

    function crm_connect_post(array $payload)
    {
        if (!function_exists('curl_init')) {
            return false;
        }
        $ch = curl_init(crm_connect_env('CRM_LEAD_URL'));
        curl_setopt_array($ch, array(
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Accept: application/json',
                'X-Brand-Key: ' . crm_connect_env('CRM_LEAD_KEY'),
            ),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_TIMEOUT => 8,
        ));
        $body = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $err = curl_error($ch);
        curl_close($ch);

        if ($status >= 200 && $status < 300) {
            return true;
        }
        crm_connect_log("CRM rejected lead ({$status}): " . ($err ?: substr((string) $body, 0, 300)));
        // 4xx (bad key, invalid data) will not succeed on retry, so don't queue those forever.
        return $status >= 400 && $status < 500 && $status !== 429 && $status !== 408;
    }

    function crm_connect_storage()
    {
        $dir = __DIR__ . '/storage';
        if (!is_dir($dir)) {
            @mkdir($dir, 0750, true);
        }

        return $dir;
    }

    function crm_connect_queue(array $payload)
    {
        @file_put_contents(crm_connect_storage() . '/queue.jsonl', json_encode($payload) . "\n", FILE_APPEND | LOCK_EX);
    }

    function crm_connect_flush_queue($max)
    {
        $file = crm_connect_storage() . '/queue.jsonl';
        if (!is_file($file) || filesize($file) === 0) {
            return;
        }
        $fh = @fopen($file, 'c+');
        if (!$fh || !flock($fh, LOCK_EX | LOCK_NB)) {
            return; // another request is flushing
        }
        $lines = array_values(array_filter(explode("\n", stream_get_contents($fh))));
        $left = array();
        foreach ($lines as $i => $line) {
            $p = json_decode($line, true);
            if (!is_array($p)) {
                continue;
            }
            if ($i >= $max || !crm_connect_post($p)) {
                $left[] = $line;
            }
        }
        ftruncate($fh, 0);
        rewind($fh);
        fwrite($fh, $left ? implode("\n", $left) . "\n" : '');
        flock($fh, LOCK_UN);
        fclose($fh);
    }

    function crm_connect_log($message)
    {
        @file_put_contents(crm_connect_storage() . '/crm-connect.log', date('c') . ' ' . $message . "\n", FILE_APPEND | LOCK_EX);
    }
}

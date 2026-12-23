<?php
namespace Fluent;

// Run with php -d disable_functions=curl_exec src/tests/Endpoint.php.
if (function_exists('curl_exec')) {
    throw new \RuntimeException('Disable native curl_exec before running this test.');
}

spl_autoload_register(function ($class) {
    if ($class === 'Fluent' || strpos($class, 'Fluent\\') === 0) {
        require __DIR__ . '/../library/' . str_replace('\\', '/', $class) . '.php';
    }
});

function curl_exec($handle)
{
    global $urls;
    $urls[] = curl_getinfo($handle, CURLINFO_EFFECTIVE_URL);
    return '{"_id":"fixture"}';
}

foreach (array('https://mail.example.test/custom/v3/', null) as $endpoint) {
    $urls = array();
    $settings = array('key' => 'fixture', 'secret' => 'fixture');
    if ($endpoint !== null) {
        $settings['endpoint'] = $endpoint;
    }
    $messages = \Fluent::message($settings);
    $events = \Fluent::event($settings);
    $messages->create('Hello')->from('a@example.test')->to('b@example.test')->subject('Test')->send();
    $messages->find()->request('fixture')->fetch();
    $messages->get('fixture')->fetch();
    $events->find()->fetch();
    $events->get(42)->fetch();

    $base = $endpoint === null ? 'https://fluent.5sq.io/service/v3' : 'https://mail.example.test/custom/v3';
    if (count($urls) !== 5 || $urls[0] !== $base . '/message' || $urls[1] !== $base . '/message?request=fixture'
        || strpos($urls[2], $base . '/message/') !== 0 || $urls[3] !== $base . '/event' || strpos($urls[4], $base . '/event/') !== 0) {
        throw new \RuntimeException('Unexpected request URLs: ' . json_encode($urls));
    }
}

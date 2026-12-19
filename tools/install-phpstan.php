<?php

declare(strict_types=1);

/*
 * Fetches PHPStan into `tmp/` and checks it against a checksum, so a local run and the
 * one in continuous integration are the same analyser.
 *
 * The version and the hash live here and nowhere else. A range and a plain download
 * would be a different analyser next month, and a green run would then mean nothing.
 *
 * Usage: php tools/install-phpstan.php
 */

$version = '2.4.0';
$sha256 = '1c11abdb3f030d51decea6c533be6d1f7145c672a06bb1213e466857c2a57b76';
$target = dirname(__DIR__) . '/tmp/phpstan.phar';

if (is_file($target) && hash_file('sha256', $target) === $sha256) {
    printf("PHPStan %s is already in place.\n", $version);

    exit(0);
}

$url = sprintf('https://github.com/phpstan/phpstan/releases/download/%s/phpstan.phar', $version);
$phar = @file_get_contents($url);

if ($phar === false || hash('sha256', $phar) !== $sha256) {
    fwrite(STDERR, sprintf("%s did not download to the bytes it claims to be.\n", $url));

    exit(1);
}

if (!is_dir(dirname($target))) {
    mkdir(dirname($target), 0o777, true);
}

if (file_put_contents($target, $phar) !== strlen($phar)) {
    fwrite(STDERR, sprintf("Could not write PHPStan to %s.\n", $target));

    exit(1);
}

chmod($target, 0o755);

printf("PHPStan %s written to %s.\n", $version, $target);

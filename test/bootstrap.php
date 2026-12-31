<?php declare(strict_types=1);

/***********************************************************************
 * This file is part of CommunicationFoundation for BASE3 Framework.
 *
 * CommunicationFoundation extends the BASE3 framework with a shared API
 * foundation for platform-neutral publishing, outbound communication,
 * and reusable content delivery contracts across providers.
 *
 * Developed by Daniel Dahme
 * Licensed under GPL-3.0
 * https://www.gnu.org/licenses/gpl-3.0.en.html
 *
 * https://base3.de/v/communicationfoundation
 * https://github.com/ddbase3/CommunicationFoundation
 **********************************************************************/

$core = getenv('BASE3_TEST_COREFOUNDATION');
if ($core === false || !is_dir($core . '/src')) {
	throw new RuntimeException('BASE3_TEST_COREFOUNDATION must name the CoreFoundation module directory.');
}
$prefixes = [
	'Base3\\CoreFoundation\\' => $core . '/src/',
	'Base3\\CommunicationFoundation\\' => dirname(__DIR__) . '/src/',
];
spl_autoload_register(static function (string $class) use ($prefixes): void {
	foreach ($prefixes as $prefix => $root) {
		if (str_starts_with($class, $prefix)) {
			$file = $root . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
			if (is_file($file)) {
				require $file;
			}
			return;
		}
	}
}, true, true);

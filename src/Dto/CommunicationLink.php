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

namespace Base3\CommunicationFoundation\Dto;

use Base3\CommunicationFoundation\Exception\CommunicationValidationException;

/** Labelled HTTP(S) destination; it is rendered, never fetched by the runtime. */
final class CommunicationLink {
	public function __construct(public readonly string $url, public readonly string $label) {
		if (!filter_var($url, FILTER_VALIDATE_URL) || !in_array(parse_url($url, PHP_URL_SCHEME), ['http', 'https'], true)
			|| parse_url($url, PHP_URL_USER) !== null || trim($label) === '') {
			throw new CommunicationValidationException('Invalid external link.');
		}
	}
}

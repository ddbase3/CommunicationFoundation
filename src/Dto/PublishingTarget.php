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

/** Resolved non-secret target identity. The external ID is stable across handle changes. */
final class PublishingTarget {
	public function __construct(
		public readonly string $platform,
		public readonly string $externalId,
		public readonly string $handle
	) {
		if (trim($platform) === '' || trim($externalId) === '' || trim($handle) === '') {
			throw new CommunicationValidationException('Incomplete publication target.');
		}
	}
}

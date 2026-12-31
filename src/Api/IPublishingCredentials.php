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

namespace Base3\CommunicationFoundation\Api;

/**
 * Ephemeral provider-specific credential object. Created server-side by the
 * account credential extractor and passed only to the matching publisher.
 * Implementations must not expose secrets through serialization or debugging.
 */
interface IPublishingCredentials {
	/** @return string Stable platform identifier corresponding to the publisher. */
	public function getPlatform(): string;
}

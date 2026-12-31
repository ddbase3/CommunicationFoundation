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

use Base3\CommunicationFoundation\Dto\PublishingEntry;
use Base3\CoreFoundation\Api\IBase;

/** Discoverable project adapter interpreting provider-specific account fields. */
interface IPublishingCredentialExtractor extends IBase {
	/** @return string Exact platform identifier of the corresponding publisher. */
	public function getPlatform(): string;

	/**
	 * Read current authorized account credentials from their owning storage.
	 * @param PublishingEntry $account Previously authorized identity; verify again at extraction.
	 * @param string $operation Current server-selected publishing operation.
	 * @return IPublishingCredentials Ephemeral, typed provider credentials.
	 * @throws \RuntimeException Missing/wrong account type, denied access or unavailable credentials.
	 * Never return raw fields, store credentials in content or expose them to the client.
	 */
	public function extract(PublishingEntry $account, string $operation): IPublishingCredentials;
}

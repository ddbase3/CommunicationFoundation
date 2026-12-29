<?php declare(strict_types=1);

/***********************************************************************
 * This file is part of CommunicationFoundation for BASE3 Framework.
 *
 * Developed by Daniel Dahme
 * Licensed under GPL-3.0-or-later
 * https://base3.de
 * https://github.com/ddbase3/CommunicationFoundation
 **********************************************************************/

namespace Base3\CommunicationFoundation\Api;

use Base3\CoreFoundation\Api\IBase;

/** Discoverable source of public account identities. Providers do not own federation or login. */
interface ICommunicationAccountProvider extends IBase {

	/**
	 * Returns a complete, authoritative enumeration of currently public accounts.
	 * IDs must be unique across all providers. Empty means an authoritative empty snapshot.
	 * Implementations must not emit partial results as successful snapshots.
	 * @return iterable<ICommunicationAccount>
	 * @throws \RuntimeException When the source cannot be read completely.
	 */
	public function getAccounts(): iterable;
}

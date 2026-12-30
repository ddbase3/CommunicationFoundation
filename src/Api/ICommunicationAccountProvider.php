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
use Base3\CommunicationFoundation\Dto\CommunicationAccountMetadata;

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

	/**
	 * Looks up a currently public account without requiring callers to enumerate
	 * unrelated accounts. The result must agree with the authoritative enumeration.
	 * @param string $id Exact stable source account ID.
	 * @return ?ICommunicationAccount Null only if the account is not publicly eligible.
	 * @throws \RuntimeException On incomplete or unavailable source data.
	 * Read-only; no account or credential is created.
	 */
	public function getAccount(string $id): ?ICommunicationAccount;
	/**
	 * Read optional public metadata for an owned, currently public account.
	 * @param string $id Exact stable source account ID.
	 * @return ?CommunicationAccountMetadata Null for an unknown/ineligible account or an account without metadata.
	 * Only actual, independently released relations are returned. This read must not create
	 * accounts, persist state or disclose internal tags. Callers must still enforce target eligibility.
	 * @throws \RuntimeException On incomplete or unavailable source data.
	 */
	public function getAccountMetadata(string $id): ?CommunicationAccountMetadata;
}

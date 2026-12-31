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

/** Project-owned source/account selection and authorization boundary. */
interface IPublishingEntryProvider {
	/**
	 * Require a verified actor and operation authorization.
	 * @param string $operation Public publishing service method name, selected by server code.
	 * @return array{kind:string,id:string} Verified actor identity for the audit log, not a credential.
	 * @throws \RuntimeException If authentication or authorization fails.
	 */
	public function authorizeOperation(string $operation): array;

	/**
	 * @param int $id Source native entry ID.
	 * @param string $operation Current server-selected operation.
	 * @return PublishingEntry Actor-authorized source, irrespective of active/archive state.
	 * @throws \RuntimeException Missing, inaccessible or unverified entry.
	 */
	public function getSource(int $id, string $operation): PublishingEntry;

	/**
	 * @param int $id Account native entry ID.
	 * @param string $operation Current server-selected operation.
	 * @return PublishingEntry Account descriptor with authority to use its credentials; no credential payload.
	 * @throws \RuntimeException Missing, inaccessible or unverified account.
	 */
	public function getAccount(int $id, string $operation): PublishingEntry;

	/**
	 * @param string $operation Current server-selected operation.
	 * @return list<PublishingEntry> Only accounts the actor can use; no credential values. Includes archived accounts for history.
	 * @throws \RuntimeException Failed/incomplete authorized selection.
	 */
	public function getAccounts(string $operation): array;
}

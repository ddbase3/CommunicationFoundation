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

/** Internal persistence contract for the single publishing ledger; never expose as a microservice. */
interface IPublishingPostRepository {
	/** @return array|null Raw internal record including request hash, or null if absent. */
	public function get(string $id): ?array;
	/** @return array|null Record for the unique client request ID. */
	public function getByRequestId(string $requestId): ?array;
	/**
	 * Atomically insert a fully validated publishing record before any remote mutation.
	 * @param array $record Internal record with unique server ID, request ID, identities, target and audit snapshot.
	 * @return array Stored record, possibly the existing winner of a concurrent request ID claim.
	 * @throws \RuntimeException Persistence failure; caller must not send a remote mutation.
	 */
	public function claim(array $record): array;
	/**
	 * Atomic compare-and-set with version, status and append-only logical audit event.
	 * @param array $record Previously read internal row.
	 * @param string $status New lifecycle status.
	 * @param array $event Sanitized audit event with operation, actor and diagnostic outcome.
	 * @param array $changes Allowlisted external ID/URL changes.
	 * @return array|null Updated record or null on competing modification.
	 */
	public function transition(array $record, string $status, array $event, array $changes = []): ?array;
	/**
	 * @param PublishingEntry $source Current source identity.
	 * @param list<PublishingEntry> $accounts Currently authorized account identities.
	 * @return list<array> At most limit rows, descending creation order; filter both native IDs and UUIDs before pagination.
	 */
	public function listForSource(PublishingEntry $source, array $accounts, int $offset, int $limit): array;
}

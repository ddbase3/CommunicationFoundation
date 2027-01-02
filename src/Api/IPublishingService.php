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
 * Single authorized publishing application service, usable in-process or via
 * the existing Microservice transport. Returns non-secret JSON-compatible
 * projections only. All calls authorize independently; no implicit publish.
 */
interface IPublishingService {
	/** @return list<array> Available account descriptors and matching platform, scoped to the source. */
	public function listAccounts(int $sourceId): array;

	/** @return array Read-only content proposal, source-provided metadata choices, capability definitions and expected source/account/target identity. Choices are for the editor only; submit selected content, not the choices. */
	public function prepare(int $sourceId, int $accountId): array;

	/**
	 * @param int $sourceId Authorized native source entry.
	 * @param int $accountId Authorized native account entry.
	 * @param string $requestId Client-created unique 32 lowercase hexadecimal characters; reuse for uncertain transport responses.
	 * @param array $expected Exact identity/revision projection returned by prepare().
	 * @param array $content Explicitly confirmed PublishingDraft projection.
	 * @return array Persisted publication record; existing same request returns prior record without remote mutation.
	 * @throws \RuntimeException Invalid/denied/stale input or conflicting request ID. The code publishing_validation_rejected (optionally with a safe detail suffix) specifically identifies content validation failure before a ledger claim or remote mutation by this call.
	 */
	public function publish(int $sourceId, int $accountId, string $requestId, array $expected, array $content): array;

	/**
	 * @param int $sourceId Authorized source entry.
	 * @param int $offset Zero-based authorized history offset.
	 * @param int $limit 1..100 rows.
	 * @return array{items:list<array>,has_more:bool} Only authorized rows, each with a boolean delete_supported derived from the current provider capability.
	 */
	public function getPosts(int $sourceId, int $offset, int $limit): array;

	/** @return array Current record after one read-only remote lookup using the recorded stable ID; no creation or deletion. */
	public function refresh(string $postId): array;

	/** @return array Persisted outcome of deletion; never re-dispatch an uncertain or already completed delete.
	 * @throws \RuntimeException If the provider does not support deletion (before mutation). */
	public function delete(string $postId): array;
}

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

/** Discoverable source of public posts. A provider may contribute to accounts owned by other providers. */
interface ICommunicationPostProvider extends IBase {

	/**
	 * Enumerates all currently publishable posts of the given account (including planned posts).
	 * The enumeration must represent a complete snapshot; failures must throw, not look like deletion.
	 * Stable IDs may occur only once per account across providers. Consumers may page the iterable.
	 * @param string $accountId Stable public account identifier.
	 * @return iterable<ICommunicationPublishedPost> Empty only for an authoritative empty result.
	 * @throws \RuntimeException When a complete result cannot be obtained.
	 */
	public function getPosts(string $accountId): iterable;

	/**
	 * Looks up one source publication of the specified account. Must enforce the
	 * same current publication eligibility and identity as getPosts().
	 * @param string $accountId Stable source account ID.
	 * @param string $id Stable source publication ID.
	 * @return ?ICommunicationPublishedPost Null only for an absent/ineligible item.
	 * @throws \RuntimeException On incomplete or unavailable source data.
	 * Read-only; never creates or reactivates a publication.
	 */
	public function getPost(string $accountId, string $id): ?ICommunicationPublishedPost;
}

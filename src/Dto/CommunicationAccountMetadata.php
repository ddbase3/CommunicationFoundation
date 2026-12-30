<?php declare(strict_types=1);

namespace Base3\CommunicationFoundation\Dto;

/** Optional public account metadata, independent of any federation protocol. */
final class CommunicationAccountMetadata {

	/**
	 * @param string[] $hashtags Public profile hashtags, in display order.
	 * @param string[] $relatedAccountIds Stable IDs of independently released related accounts.
	 * IDs must not include the account itself or private/unreleased relations.
	 * The metadata is read-only and does not grant publication or access rights.
	 */
	public function __construct(
		public readonly array $hashtags = [],
		public readonly array $relatedAccountIds = []
	) {}
}

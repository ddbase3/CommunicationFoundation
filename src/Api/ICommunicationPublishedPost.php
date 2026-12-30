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

use DateTimeImmutable;

/** Stable publication envelope for the existing platform-neutral post content. */
interface ICommunicationPublishedPost {

	/** Stable source publication identifier within the account (lower-case ASCII letters, digits, underscores; 1..64 chars). Never assign this key to unrelated content. A consumer owns the distinct exposed protocol object identity for each publication occurrence. @return string */
	public function getId(): string;

	/**
	 * Optional shared source content identity. The same value identifies the same
	 * underlying content even when published by several accounts. Null means no
	 * cross-account aggregation. Values are namespaced, immutable, ASCII, max 191 bytes.
	 * @return ?string Only a content reference, never a federation object ID.
	 */
	public function getContentId(): ?string;

	/**
	 * Canonical human-readable URL for this published item, absolute HTTPS or
	 * site-root-relative. Unlike the post's associated link, this is its own page.
	 * @return ?string Null if no separate page exists.
	 */
	public function getPublicUrl(): ?string;

	/**
	 * Ordered, distinct provider-neutral IDs of explicitly released related
	 * public accounts. The author is excluded. No arbitrary external actor
	 * URLs or private identities are accepted. Consumers must resolve these
	 * against their own published identity registry before exposing mentions.
	 * @return string[] Stable source account IDs, not usernames or protocol URLs.
	 */
	public function getRelatedAccountIds(): array;

	/** Stable ID of the public author account. @return string */
	public function getAccountId(): string;

	/** The existing content model; no delivery or authentication fields. @return ICommunicationPost */
	public function getPost(): ICommunicationPost;

	/** Immutable source publication instant (historical imports may use their documented original creation instant); future instances must not yet be exposed. @return DateTimeImmutable */
	public function getPublishedAt(): DateTimeImmutable;

	/** Last content revision instant, or null if unchanged. @return ?DateTimeImmutable */
	public function getUpdatedAt(): ?DateTimeImmutable;

	/** Whether the author explicitly features this public post. @return bool */
	public function isFeatured(): bool;
}

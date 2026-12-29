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

	/** Stable identifier within the account (lower-case ASCII letters, digits, underscores; 1..64 chars). Never reuse a withdrawn publication ID. @return string */
	public function getId(): string;

	/** Stable ID of the public author account. @return string */
	public function getAccountId(): string;

	/** The existing content model; no delivery or authentication fields. @return ICommunicationPost */
	public function getPost(): ICommunicationPost;

	/** Immutable first publication instant; future instances must not yet be exposed. @return DateTimeImmutable */
	public function getPublishedAt(): DateTimeImmutable;

	/** Last content revision instant, or null if unchanged. @return ?DateTimeImmutable */
	public function getUpdatedAt(): ?DateTimeImmutable;

	/** Whether the author explicitly features this public post. @return bool */
	public function isFeatured(): bool;
}

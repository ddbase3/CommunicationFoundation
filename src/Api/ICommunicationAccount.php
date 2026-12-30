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

/** Public identity supplied by a communication provider, not a login or permission grant. */
interface ICommunicationAccount {

	/** Stable globally unique source account identifier (lower-case ASCII letters, digits, underscores; 1..64 chars, not digits only). Distinct from the preferred handle. Never assign an exposed identity to a different source account. @return string */
	public function getId(): string;

	/**
	 * Preferred human-readable local account handle. An exposing server may reserve
	 * the first accepted handle permanently, independently of the source ID.
	 * @return string Lowercase ASCII letters, digits and underscores, 1..64, not digits only.
	 */
	public function getPreferredUsername(): string;

	/**
	 * Canonical public profile URL, absolute HTTPS or site-root-relative.
	 * Null means no separate human-readable profile exists.
	 * @return ?string Read-only URL, never a login or permission grant.
	 */
	public function getProfileUrl(): ?string;

	/** Public display name. @return string */
	public function getName(): string;

	/** Public plain-text biography. @return string */
	public function getSummary(): string;

	/** Public profile media, or null when absent. @return ?ICommunicationPostMedia */
	public function getAvatar(): ?ICommunicationPostMedia;

	/** Public header media, or null when absent. @return ?ICommunicationPostMedia */
	public function getHeader(): ?ICommunicationPostMedia;

	/** Immutable account creation instant. @return DateTimeImmutable */
	public function getPublishedAt(): DateTimeImmutable;
}

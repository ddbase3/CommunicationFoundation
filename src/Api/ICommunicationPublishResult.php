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

/** Sanitized outcome of a remote operation. No raw provider responses or secrets. */
interface ICommunicationPublishResult {
	public const SUCCEEDED = 'succeeded';
	public const REJECTED = 'rejected';
	public const UNKNOWN = 'unknown';

	/** @return string SUCCEEDED, REJECTED (definitive), or UNKNOWN (must not auto-retry a mutation). */
	public function getStatus(): string;
	/** @return string|null Stable remote post ID; never converted to an integer. */
	public function getExternalId(): ?string;
	/** @return string|null Provider post URL, if returned or derived from the verified target and confirmed post ID. */
	public function getExternalUrl(): ?string;
	/** @return string|null Stable diagnostic code safe to persist and translate. */
	public function getDiagnosticCode(): ?string;
	/** @return int|null HTTP status, if available. */
	public function getHttpStatus(): ?int;
}

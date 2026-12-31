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

namespace Base3\CommunicationFoundation\Model;

use Base3\CommunicationFoundation\Api\ICommunicationPublishResult;
use Base3\CommunicationFoundation\Exception\CommunicationValidationException;

final class CommunicationPublishResult implements ICommunicationPublishResult {
	public function __construct(
		private readonly string $status,
		private readonly ?string $externalId = null,
		private readonly ?string $externalUrl = null,
		private readonly ?string $diagnosticCode = null,
		private readonly ?int $httpStatus = null
	) {
		if (!in_array($status, [self::SUCCEEDED, self::REJECTED, self::UNKNOWN], true)
			|| ($status === self::SUCCEEDED && ($externalId === null || $externalId === ''))
			|| ($status !== self::SUCCEEDED && $diagnosticCode === null)
			|| ($diagnosticCode !== null && !preg_match('/^[a-z][a-z0-9_]{0,127}$/D', $diagnosticCode))
			|| ($httpStatus !== null && ($httpStatus < 100 || $httpStatus > 599))) {
			throw new CommunicationValidationException('Invalid publication result.');
		}
	}
	/** {@inheritdoc} */
	public function getStatus(): string { return $this->status; }
	/** {@inheritdoc} */
	public function getExternalId(): ?string { return $this->externalId; }
	/** {@inheritdoc} */
	public function getExternalUrl(): ?string { return $this->externalUrl; }
	/** {@inheritdoc} */
	public function getDiagnosticCode(): ?string { return $this->diagnosticCode; }
	/** {@inheritdoc} */
	public function getHttpStatus(): ?int { return $this->httpStatus; }
}

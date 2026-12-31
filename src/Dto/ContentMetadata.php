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

namespace Base3\CommunicationFoundation\Dto;

use Base3\CommunicationFoundation\Exception\CommunicationValidationException;

/** Structural validation shared by post and per-media metadata. */
final class ContentMetadata {
	/**
	 * @param array<string, mixed> $values Content fields, never delivery parameters.
	 * @throws CommunicationValidationException On unsupported key/value or invalid UTF-8/JSON.
	 */
	public static function validate(array $values): void {
		foreach ($values as $key => $value) {
			if (!is_string($key) || !preg_match('/^[a-z][a-z0-9_]{0,63}$/D', $key)) {
				throw new CommunicationValidationException('Invalid metadata key.');
			}
			if (is_array($value)) {
				if (!array_is_list($value) || count($value) > 100) {
					throw new CommunicationValidationException('Invalid metadata list.');
				}
				foreach ($value as $item) {
					if (!is_string($item)) {
						throw new CommunicationValidationException('Invalid metadata list item.');
					}
				}
			} elseif (!is_scalar($value)) {
				throw new CommunicationValidationException('Invalid metadata value.');
			}
		}
		if (count($values) > 100 || false === ($json = json_encode($values)) || strlen($json) > 65536) {
			throw new CommunicationValidationException('Invalid metadata size or encoding.');
		}
	}
}

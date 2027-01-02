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

/** Publisher-owned, UI-neutral content-field definition. Labels are translation keys resolved by the consuming editor; its UI catalog owns the localized strings. */
final class MetadataFieldDefinition {
	/**
	 * @param string $key Content metadata key.
	 * @param string $scope "post" or "media".
	 * @param string $type "string", "integer", "number", "boolean", "select", "multiselect", "account_tags" (positioned username objects), "account_list" (username strings).
	 * @param string $label Translation key.
	 * @param array<string, string> $options Value => translation key, for select types.
	 * @param bool $required Whether an explicit value is required.
	 * @param mixed $defaultValue Optional typed initial value for an editable proposal; null means none.
	 * @param int|null $maxItems Maximum selected account list items; null means the structural limit.
	 * @param string|null $help Optional consuming-editor translation key for field guidance.
	 */
	public function __construct(
		public readonly string $key,
		public readonly string $scope,
		public readonly string $type,
		public readonly string $label,
		public readonly array $options = [],
		public readonly bool $required = false,
		public readonly mixed $defaultValue = null,
		public readonly ?int $maxItems = null,
		public readonly ?string $help = null
	) {
		ContentMetadata::validate([$key => '']);
		if (!in_array($scope, ['post', 'media'], true) || !in_array($type, ['string', 'integer', 'number', 'boolean', 'select', 'multiselect', 'account_tags', 'account_list'], true)
			|| $label === '' || (in_array($type, ['select', 'multiselect'], true) !== ($options !== []))
			|| ($maxItems !== null && ($maxItems < 1 || $maxItems > 100 || !in_array($type, ['account_tags','account_list'], true)))
			|| $help === '') {
			throw new CommunicationValidationException('Invalid metadata field definition.');
		}
		foreach ($options as $value => $translationKey) {
			if (!is_string($value) || !is_string($translationKey) || $value === '' || $translationKey === '') {
				throw new CommunicationValidationException('Invalid metadata field option.');
			}
		}
		if ($defaultValue !== null) {
			ContentMetadata::validate([$key => $defaultValue]);
			$this->validate([$key => $defaultValue]);
		}
	}

	/** @throws CommunicationValidationException If a required value is missing or its type/options are invalid. */
	public function validate(array $values): void {
		if (!array_key_exists($this->key, $values)) {
			if ($this->required) {
				throw new CommunicationValidationException('Required metadata missing: ' . $this->key);
			}
			return;
		}
		$v = $values[$this->key];
		$valid = match ($this->type) {
			'string' => is_string($v) && (!$this->required || trim($v) !== ''),
			'integer' => is_int($v),
			'number' => is_int($v) || is_float($v),
			'boolean' => is_bool($v),
			'select' => is_string($v) && array_key_exists($v, $this->options),
			'multiselect' => is_array($v) && array_is_list($v) && (!$this->required || $v !== [])
				&& array_reduce($v, fn(bool $valid, mixed $item): bool => $valid && is_string($item) && array_key_exists($item, $this->options), true),
			'account_tags' => is_array($v) && array_is_list($v) && (!$this->required || $v !== [])
				&& array_reduce($v, static fn(bool $valid, mixed $item): bool => $valid && ContentMetadata::isAccountTag($item), true),
			'account_list' => is_array($v) && array_is_list($v) && (!$this->required || $v !== [])
				&& array_reduce($v, static fn(bool $valid, mixed $item): bool => $valid && is_string($item) && $item !== '' && strlen($item) <= 255, true),
		};
		if (!$valid || ($this->maxItems !== null && count($v) > $this->maxItems)) {
			throw new CommunicationValidationException('Invalid metadata: ' . $this->key);
		}
	}
}

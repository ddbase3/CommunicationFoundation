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

use Base3\CommunicationFoundation\Api\ICommunicationPost;
use Base3\CommunicationFoundation\Exception\CommunicationValidationException;

/** Capabilities are declared once by each publisher and consumed by the service and UI. */
final class PublishingCapabilities {
	/**
	 * @param list<string> $mediaTypes Supported logical media types.
	 * @param list<MetadataFieldDefinition> $metadataFields Supported field definitions.
	 */
	public function __construct(
		public readonly array $mediaTypes,
		public readonly int $minMedia,
		public readonly int $maxMedia,
		public readonly bool $links,
		public readonly bool $mentions,
		public readonly bool $altText,
		public readonly array $metadataFields = []
	) {
		if ($minMedia < 0 || $maxMedia < $minMedia) {
			throw new CommunicationValidationException('Invalid media capabilities.');
		}
		$seen = [];
		foreach ($metadataFields as $field) {
			if (!$field instanceof MetadataFieldDefinition || isset($seen[$field->scope][$field->key])) {
				throw new CommunicationValidationException('Invalid or duplicate metadata field.');
			}
			$seen[$field->scope][$field->key] = true;
		}
	}

	/** Validates generic constraints and rejects unsupported metadata, rather than silently dropping it. */
	public function validate(ICommunicationPost $post): void {
		$media = $post->getMedia();
		if (count($media) < $this->minMedia || count($media) > $this->maxMedia
			|| (!$this->links && ($post->getLink() !== null || $post->getLinks() !== []))
			|| (!$this->mentions && $post->getMentions() !== [])) {
			throw new CommunicationValidationException('Unsupported post content.');
		}
		$this->validateFields('post', $post->getMetadata());
		foreach ($media as $item) {
			if (!in_array($item->getType(), $this->mediaTypes, true) || (!$this->altText && $item->getAltText() !== null)) {
				throw new CommunicationValidationException('Unsupported media content.');
			}
			$this->validateFields('media', $item->getMetadata());
		}
	}

	private function validateFields(string $scope, array $values): void {
		ContentMetadata::validate($values);
		$allowed = [];
		foreach ($this->metadataFields as $field) {
			if ($field->scope === $scope) {
				$allowed[$field->key] = true;
				$field->validate($values);
			}
		}
		if (array_diff_key($values, $allowed) !== []) {
			throw new CommunicationValidationException('Unsupported content metadata.');
		}
	}
}

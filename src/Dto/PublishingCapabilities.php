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
	 * @param array<string,int> $textLimits Positive Unicode code-point limits for individual fields (title, caption, media_title, alt_text, link_label, mention_label); absent means no declared individual limit.
	 * @param int|null $combinedWeightedTextLimit Informational combined provider text budget; the publisher validates its own assembled/weighted text.
	 * @param bool $mediaTitle Supports per-media titles.
	 * @param bool $language Supports an explicit post language.
	 * @param bool $titleRequired Requires a non-blank post title.
	 * @param bool $supportsDeletion Supports removal of a published remote post.
	 */
	public function __construct(
		public readonly array $mediaTypes,
		public readonly int $minMedia,
		public readonly int $maxMedia,
		public readonly bool $links,
		public readonly bool $mentions,
		public readonly bool $altText,
		public readonly array $metadataFields = [],
		public readonly array $textLimits = [],
		public readonly ?int $combinedWeightedTextLimit = null,
		public readonly bool $mediaTitle = true,
		public readonly bool $language = true,
		public readonly bool $titleRequired = false,
		public readonly bool $supportsDeletion = true
	) {
		if ($minMedia < 0 || $maxMedia < $minMedia) {
			throw new CommunicationValidationException('Invalid media capabilities.');
		}
		if ($combinedWeightedTextLimit !== null && $combinedWeightedTextLimit < 1) {
			throw new CommunicationValidationException('Invalid combined text limit.');
		}
		foreach ($textLimits as $field => $limit) {
			if (!in_array($field, ['title','caption','media_title','alt_text','link_label','mention_label'], true) || !is_int($limit) || $limit < 1) {
				throw new CommunicationValidationException('Invalid text field limit.');
			}
		}
		$seen = [];
		foreach ($metadataFields as $field) {
			if (!$field instanceof MetadataFieldDefinition || isset($seen[$field->scope][$field->key])) {
				throw new CommunicationValidationException('Invalid or duplicate metadata field.');
			}
			$seen[$field->scope][$field->key] = true;
		}
	}

	/**
	 * Apply declared initial metadata values to an editable proposal only.
	 * @param PublishingDraft $draft Source-builder proposal.
	 * @return PublishingDraft Canonical proposal; existing values are never overwritten.
	 * @throws CommunicationValidationException Invalid resulting draft.
	 */
	public function withDefaults(PublishingDraft $draft): PublishingDraft {
		$data = $draft->toArray();
		foreach ($this->metadataFields as $field) {
			if ($field->defaultValue === null) continue;
			if ($field->scope === 'post') {
				$data['metadata'] += [$field->key => $field->defaultValue];
			} else {
				foreach ($data['media'] as &$item) $item['metadata'] += [$field->key => $field->defaultValue];
				unset($item);
			}
		}
		return new PublishingDraft($data);
	}

	/** Validates generic constraints and rejects unsupported metadata, rather than silently dropping it. */
	public function validate(ICommunicationPost $post): void {
		$media = $post->getMedia();
		if (count($media) < $this->minMedia || count($media) > $this->maxMedia
			|| (!$this->links && ($post->getLink() !== null || $post->getLinks() !== []))
			|| (!$this->mentions && $post->getMentions() !== [])) {
			throw new CommunicationValidationException('Unsupported post content.');
		}
		if (!$this->language && $post->getLanguage() !== null) {
			throw new CommunicationValidationException('publishing_language_unsupported');
		}
		if ($this->titleRequired && trim($post->getTitle() ?? '') === '') {
			throw new CommunicationValidationException('publishing_title_required');
		}
		$this->validateText('title', $post->getTitle());
		$this->validateText('caption', $post->getCaption());
		$this->validateText('link_label', $post->getLink());
		foreach ($post->getLinks() as $link) $this->validateText('link_label', $link->label);
		foreach ($post->getMentions() as $mention) $this->validateText('mention_label', $mention->label);
		$this->validateFields('post', $post->getMetadata());
		foreach ($media as $item) {
			if (!in_array($item->getType(), $this->mediaTypes, true) || (!$this->altText && $item->getAltText() !== null)) {
				throw new CommunicationValidationException('Unsupported media content.');
			}
			if (!$this->mediaTitle && $item->getTitle() !== null) {
				throw new CommunicationValidationException('publishing_media_title_unsupported');
			}
			$this->validateText('media_title', $item->getTitle());
			$this->validateText('alt_text', $item->getAltText());
			$this->validateFields('media', $item->getMetadata());
		}
	}

	private function validateText(string $field, ?string $value): void {
		if ($value === null || !isset($this->textLimits[$field])) return;
		// PCRE counts Unicode code points, including line breaks and supplementary characters.
		$count = preg_match_all('/./us', $value);
		if ($count === false || $count > $this->textLimits[$field]) {
			throw new CommunicationValidationException('publishing_' . $field . '_invalid');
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

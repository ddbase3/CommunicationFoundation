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
use Base3\CommunicationFoundation\Api\ICommunicationPostMedia;
use Base3\CommunicationFoundation\Exception\CommunicationValidationException;
use Base3\CommunicationFoundation\Model\CommunicationPost;

/**
 * Canonical JSON projection of CommunicationPost for editors and audit storage.
 * Media references are native entry IDs, never paths, URLs or binary data.
 * Mapping to the existing content model requires server-prepared media.
 */
final class PublishingDraft {
	private readonly array $data;

	/**
	 * @param array $data Editable JSON projection.
	 * @param array $metadataChoices Optional server-only editor choices, keyed by post field or media index and field.
	 * Each choice contains a typed value and optional group translation key. Choices are not confirmed content,
	 * are never included in toArray(), and must not be accepted from a publication request.
	 * @throws CommunicationValidationException Invalid shape or unsupported fields.
	 */
	public function __construct(array $data, public readonly array $metadataChoices = []) {
		self::fields($data, ['title', 'caption', 'link', 'language', 'tags', 'metadata', 'mentions', 'links', 'media']);
		$tags = self::items($data['tags'] ?? []);
		foreach ($tags as $tag) self::text($tag, false);
		$metadata = self::metadata($data['metadata'] ?? []);
		$mentions = [];
		foreach (self::items($data['mentions'] ?? []) as $item) {
			self::fields($item, ['account_identifier', 'label']);
			$m = new CommunicationMention(self::text($item['account_identifier'] ?? null, false), self::text($item['label'] ?? null, false));
			$mentions[] = ['account_identifier' => $m->accountIdentifier, 'label' => $m->label];
		}
		$links = [];
		foreach (self::items($data['links'] ?? []) as $item) {
			self::fields($item, ['url', 'label']);
			$l = new CommunicationLink(self::text($item['url'] ?? null, false), self::text($item['label'] ?? null, false));
			$links[] = ['url' => $l->url, 'label' => $l->label];
		}
		$media = [];
		foreach (self::items($data['media'] ?? []) as $item) {
			self::fields($item, ['entry_id', 'title', 'alt_text', 'metadata']);
			$id = $item['entry_id'] ?? null;
			if (!is_int($id) || $id <= 0) self::invalid();
			$media[] = ['entry_id' => $id, 'title' => self::text($item['title'] ?? null), 'alt_text' => self::text($item['alt_text'] ?? null),
				'metadata' => self::metadata($item['metadata'] ?? [])];
		}
		$link = self::text($data['link'] ?? null);
		if ($link !== null) new CommunicationLink($link, $link);
		$this->data = [
			'title' => self::text($data['title'] ?? null), 'caption' => self::text($data['caption'] ?? null),
			'link' => $link, 'language' => self::text($data['language'] ?? null),
			'tags' => $tags, 'metadata' => $metadata, 'mentions' => $mentions, 'links' => $links, 'media' => $media
		];
		if (strlen(json_encode($this->data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE)) > 262144) self::invalid();
	}

	/** @return array Canonical non-secret transport projection. */
	public function toArray(): array { return $this->data; }

	/**
	 * @param list<ICommunicationPostMedia> $media Authorized, prepared media in the declared order.
	 * @return ICommunicationPost Existing platform-neutral content model.
	 */
	public function toPost(array $media): ICommunicationPost {
		if (count($media) !== count($this->data['media'])) self::invalid();
		return new CommunicationPost($this->data['title'], $this->data['caption'], $this->data['link'], $this->data['tags'], $media,
			$this->data['language'], $this->data['metadata'],
			array_map(static fn(array $m) => new CommunicationMention($m['account_identifier'], $m['label']), $this->data['mentions']),
			array_map(static fn(array $l) => new CommunicationLink($l['url'], $l['label']), $this->data['links']));
	}

	private static function fields(mixed $value, array $keys): void {
		if (!is_array($value) || array_diff(array_keys($value), $keys) !== []) self::invalid();
	}

	private static function items(mixed $value): array {
		if (!is_array($value) || !array_is_list($value) || count($value) > 100) self::invalid();
		return $value;
	}

	private static function metadata(mixed $value): array {
		if (!is_array($value)) self::invalid();
		ContentMetadata::validate($value);
		ksort($value, SORT_STRING);
		return $value;
	}

	private static function text(mixed $value, bool $nullable = true): ?string {
		if ($value === null && $nullable) return null;
		if (!is_string($value) || strlen($value) > 65536 || !preg_match('//u', $value)) self::invalid();
		return $value;
	}

	private static function invalid(): never { throw new CommunicationValidationException('publishing_invalid_content'); }
}

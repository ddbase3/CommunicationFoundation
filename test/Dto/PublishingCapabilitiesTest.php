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

namespace Base3\CommunicationFoundation\Test\Dto;

use Base3\CommunicationFoundation\Dto\CommunicationLink;
use Base3\CommunicationFoundation\Dto\CommunicationMention;
use Base3\CommunicationFoundation\Dto\MetadataFieldDefinition;
use Base3\CommunicationFoundation\Dto\PublishingCapabilities;
use Base3\CommunicationFoundation\Exception\CommunicationValidationException;
use Base3\CommunicationFoundation\Model\CommunicationPost;
use Base3\CommunicationFoundation\Model\CommunicationPostMedia;
use Base3\CommunicationFoundation\Model\CommunicationPublishResult;
use PHPUnit\Framework\TestCase;

final class PublishingCapabilitiesTest extends TestCase {
	private function photoCapabilities(): PublishingCapabilities {
		return new PublishingCapabilities(['image'], 1, 1, true, true, true, [
			new MetadataFieldDefinition('location', 'media', 'select', 'location_label', ['studio' => 'studio_label', 'outdoor' => 'outdoor_label'], true),
			new MetadataFieldDefinition('lighting', 'post', 'multiselect', 'lighting_label', ['natural' => 'natural_label', 'flash' => 'flash_label']),
		]);
	}

	public function testProviderDefinedMetadataIsPreserved(): void {
		$media = new CommunicationPostMedia('trusted-file', 'image', null, null, null, 0, null, ['location' => 'studio']);
		$link = new CommunicationLink('https://example.org', 'Gallery');
		$mention = new CommunicationMention('photo-account', '@photo-account');
		$post = new CommunicationPost('Photo', null, null, [], [$media], null, ['lighting' => ['natural']], [$mention], [$link]);
		$this->photoCapabilities()->validate($post);
		self::assertSame(['lighting' => ['natural']], $post->getMetadata());
		self::assertSame(['location' => 'studio'], $media->getMetadata());
		self::assertSame([$mention], $post->getMentions());
		self::assertSame([$link], $post->getLinks());
	}

	public function testInvalidSelectOptionIsRejected(): void {
		$this->expectException(CommunicationValidationException::class);
		$this->photoCapabilities()->validate(new CommunicationPost(null, null, null, [], [
			new CommunicationPostMedia('trusted-file', 'image', null, null, null, 0, null, ['location' => 'unknown']),
		]));
	}

	public function testMissingRequiredFieldIsRejected(): void {
		$this->expectException(CommunicationValidationException::class);
		$this->photoCapabilities()->validate(new CommunicationPost(null, null, null, [], [new CommunicationPostMedia('trusted-file', 'image')]));
	}

	public function testUnknownContentMetadataIsRejected(): void {
		$this->expectException(CommunicationValidationException::class);
		(new PublishingCapabilities(['image'], 0, 1, false, false, false))->validate(new CommunicationPost(null, 'Photo', null, [], [], null, ['extra' => true]));
	}

	public function testMetadataObjectsCannotBeSerializedAsContent(): void {
		$this->expectException(CommunicationValidationException::class);
		new CommunicationPost(null, 'Photo', null, [], [], null, ['extra' => new \stdClass()]);
	}

	public function testExistingContentModelDefaultsRemainValid(): void {
		$post = new CommunicationPost(null, 'Photo', null, [], [new CommunicationPostMedia('source', 'image')]);
		self::assertSame('Photo', $post->getCaption());
		self::assertSame([], $post->getMetadata());
		self::assertSame([], $post->getLinks());
		self::assertSame([], $post->getMentions());
		self::assertSame([], $post->getMedia()[0]->getMetadata());
	}

	public function testConfirmedResultRequiresExternalId(): void {
		$this->expectException(CommunicationValidationException::class);
		new CommunicationPublishResult(CommunicationPublishResult::SUCCEEDED);
	}

	public function testUnknownResultRequiresSafeDiagnosticCode(): void {
		$this->expectException(CommunicationValidationException::class);
		new CommunicationPublishResult(CommunicationPublishResult::UNKNOWN);
	}
}

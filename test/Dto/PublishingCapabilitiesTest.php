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

	public function testUnicodeFieldLimitsAndUnsupportedFields(): void {
		$cap = new PublishingCapabilities(['image'], 1, 1, true, true, true,
			textLimits: ['alt_text' => 3, 'caption' => 4], combinedWeightedTextLimit: 4, mediaTitle: false, language: false);
		$valid = new CommunicationPost(null, "🩰a\nb", null, [], [new CommunicationPostMedia('file', 'image', null, null, "🩰é\n")]);
		$cap->validate($valid);
		self::assertSame(3, $cap->textLimits['alt_text']);
		foreach ([
			[new CommunicationPost(null, 'Photo', null, [], [new CommunicationPostMedia('file', 'image', null, null, '🩰é12')]), 'publishing_caption_invalid'],
			[new CommunicationPost(null, 'OK', null, [], [new CommunicationPostMedia('file', 'image', null, null, '🩰é12')]), 'publishing_alt_text_invalid'],
			[new CommunicationPost(null, 'OK', null, [], [new CommunicationPostMedia('file', 'image', null, 'Title')]), 'publishing_media_title_unsupported'],
			[new CommunicationPost(null, 'OK', null, [], [new CommunicationPostMedia('file', 'image')], 'en'), 'publishing_language_unsupported']
		] as [$post, $code]) {
			try { $cap->validate($post); self::fail('Invalid content accepted.'); }
			catch (CommunicationValidationException $e) { self::assertSame($code, $e->getMessage()); }
		}
	}

	public function testDefaultsApplyOnlyToProposalAndPreserveExplicitFalse(): void {
		$cap = new PublishingCapabilities(['image'], 1, 1, true, false, false, [
			new MetadataFieldDefinition('comments', 'post', 'boolean', 'comments', required: true, defaultValue: true),
			new MetadataFieldDefinition('featured', 'media', 'boolean', 'featured', required: true, defaultValue: false)
		], titleRequired: true, supportsDeletion: false);
		$draft = new \Base3\CommunicationFoundation\Dto\PublishingDraft(['title'=>'Photo',
			'metadata'=>['comments'=>false],'media'=>[['entry_id'=>1]]]);
		$proposal = $cap->withDefaults($draft)->toArray();
		self::assertSame(['comments'=>false], $proposal['metadata']);
		self::assertSame(['featured'=>false], $proposal['media'][0]['metadata']);
		self::assertSame([], $draft->toArray()['media'][0]['metadata']);
		self::assertTrue($cap->titleRequired);
		self::assertFalse($cap->supportsDeletion);
		self::assertTrue((new PublishingCapabilities(['image'], 1, 1, true, true, true))->supportsDeletion);
	}

	public function testInvalidMetadataDefaultIsRejected(): void {
		$this->expectException(CommunicationValidationException::class);
		new MetadataFieldDefinition('comments','post','boolean','comments', defaultValue: 'true');
	}

	public function testInvalidFieldLimitsRejected(): void {
		$this->expectException(CommunicationValidationException::class);
		new PublishingCapabilities(['image'], 1, 1, true, true, true, textLimits: ['alt_text' => 0]);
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
	public function testPositionedAccountsAndChoiceProjection(): void {
		$tag = ['username'=>'example.dancer','x'=>0.5,'y'=>0.5];
		$choices = ['post'=>['collaborators'=>[['value'=>'example.dancer','group'=>'metadata_dancer_accounts']]],
			'media'=>[['user_tags'=>[['value'=>$tag,'group'=>'metadata_dancer_accounts']]]]];
		$cap = new PublishingCapabilities(['image'], 1, 1, false, false, true, [
			new MetadataFieldDefinition('user_tags','media','account_tags','metadata_image_tags', maxItems:20),
			new MetadataFieldDefinition('collaborators','post','account_list','metadata_collaborators', maxItems:3)
		]);
		$draft = new \Base3\CommunicationFoundation\Dto\PublishingDraft([
			'media'=>[['entry_id'=>42,'metadata'=>['user_tags'=>[$tag]]]],
			'metadata'=>['collaborators'=>['example.dancer']]
		], $choices);
		$proposal = $cap->withDefaults($draft);
		self::assertSame($choices, $proposal->metadataChoices);
		self::assertArrayNotHasKey('metadata_choices', $proposal->toArray());
		self::assertSame($draft->toArray(), $proposal->toArray());
		$post = $draft->toPost([new CommunicationPostMedia('file','image',null,null,null,0,null,['user_tags'=>[$tag]])]);
		$cap->validate($post);
		self::assertSame([$tag], $post->getMedia()[0]->getMetadata()['user_tags']);
		self::assertSame(['example.dancer'], $post->getMetadata()['collaborators']);
	}

	public function testInvalidPositionAndAccountCountAreRejected(): void {
		$cap = new PublishingCapabilities(['image'], 1, 1, false, false, true, [
			new MetadataFieldDefinition('user_tags','media','account_tags','metadata_image_tags', maxItems:20),
			new MetadataFieldDefinition('collaborators','post','account_list','metadata_collaborators', maxItems:3)
		]);
		foreach ([
			[['username'=>'one','x'=>1.01,'y'=>0.5], []],
			[['username'=>'one','x'=>'0.5','y'=>0.5], []],
			[['username'=>'one','x'=>0.5,'y'=>0.5,'private'=>'data'], []],
			[['username'=>'one','x'=>0.5,'y'=>0.5], ['a','b','c','d']]
		] as [$tag, $collaborators]) {
			try {
				$cap->validate(new CommunicationPost(null,null,null,[],[
					new CommunicationPostMedia('file','image',null,null,null,0,null,['user_tags'=>[$tag]])
				],null,['collaborators'=>$collaborators]));
				self::fail('Invalid account metadata accepted.');
			} catch (CommunicationValidationException $e) {
				self::assertNotSame('', $e->getMessage());
			}
		}
	}

}

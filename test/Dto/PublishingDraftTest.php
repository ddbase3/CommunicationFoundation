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

namespace Base3\CommunicationFoundation\Test;

use Base3\CommunicationFoundation\Dto\PublishingDraft;
use Base3\CommunicationFoundation\Model\CommunicationPostMedia;
use Base3\CommunicationFoundation\Exception\CommunicationValidationException;
use PHPUnit\Framework\TestCase;

final class PublishingDraftTest extends TestCase {
	public function testCanonicalProjectionRetainsProviderSpecificPostAndMediaMetadata(): void {
		$draft = new PublishingDraft(['caption'=>'Portrait','metadata'=>['scene'=>'studio'],
			'mentions'=>[['account_identifier'=>'example','label'=>'Example']],
			'links'=>[['url'=>'https://example.com','label'=>'Website']],
			'media'=>[['entry_id'=>42,'alt_text'=>'Dancer','metadata'=>['lighting'=>'flash']]]]);
		$item = $draft->toArray()['media'][0];
		$post = $draft->toPost([new CommunicationPostMedia('/trusted/local/path','image',null,null,$item['alt_text'],0,null,$item['metadata'])]);
		self::assertSame(['scene'=>'studio'],$post->getMetadata());
		self::assertSame(['lighting'=>'flash'],$post->getMedia()[0]->getMetadata());
		self::assertSame(42,$item['entry_id']);
		self::assertSame($draft->toArray(),(new PublishingDraft($draft->toArray()))->toArray());
	}

	public function testCallerCannotProvideServerMediaPath(): void {
		$this->expectException(CommunicationValidationException::class);
		new PublishingDraft(['media'=>[['entry_id'=>42,'source'=>'/etc/passwd']]]);
	}
}

<?php

declare(strict_types=1);

namespace Tests\Integration\Comment;

use App\Comment\CommentConfig;
use App\Comment\CommentFactory;
use App\Comment\Domain\SpamChecker;
use Gacela\Framework\Bootstrap\GacelaConfig;
use Gacela\Framework\Gacela;
use PHPUnit\Framework\TestCase;

final class CommentModuleTest extends TestCase
{
    protected function setUp(): void
    {
        Gacela::bootstrap(\dirname(__DIR__, 3), GacelaConfig::defaultPhpConfig());
    }

    public function test_the_key_in_config_local_wins_over_the_default(): void
    {
        /** @var array{AKISMET_KEY: string} $local */
        $local = require \dirname(__DIR__, 3) . '/config/local.php';

        self::assertSame(
            sprintf('https://%s.rest.akismet.com/1.1/comment-check', $local[CommentConfig::AKISMET_KEY]),
            (new CommentConfig())->getSpamCheckerEndpoint(),
        );
    }

    public function test_the_factory_builds_the_service_from_the_config(): void
    {
        self::assertInstanceOf(SpamChecker::class, (new CommentFactory())->createSpamChecker());
    }
}

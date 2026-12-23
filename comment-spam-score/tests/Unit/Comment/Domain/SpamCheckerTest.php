<?php

declare(strict_types=1);

namespace Tests\Unit\Comment\Domain;

use App\Comment\Domain\SpamChecker;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

final class SpamCheckerTest extends TestCase
{
    /**
     * @return iterable<string, array{string, int}>
     */
    public static function provideAnswers(): iterable
    {
        yield 'spam' => ['true', 1];

        yield 'not spam' => ['false', 0];

        yield 'wrong key' => ['invalid', 0];
    }

    #[DataProvider('provideAnswers')]
    public function test_the_answer_of_the_service_decides_the_score(string $answer, int $score): void
    {
        $checker = new SpamChecker(new MockHttpClient(new MockResponse($answer)), 'https://akismet.test');

        self::assertSame($score, $checker->getSpamScore('Lorem ipsum!'));
    }
}

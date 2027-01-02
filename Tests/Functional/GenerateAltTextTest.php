<?php

declare(strict_types=1);

namespace Mabolek\AltText\Tests\Functional;

use GuzzleHttp\Psr7\Response;
use Mabolek\Highlevel\Integration\Button\ButtonRegistry;
use Mabolek\Highlevel\Integration\Field\FieldController;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Core\SystemEnvironmentBuilder;
use TYPO3\CMS\Core\Http\NormalizedParams;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\Localization\LanguageServiceFactory;
use TYPO3\TestingFramework\Core\Functional\FunctionalTestCase;

final class GenerateAltTextTest extends FunctionalTestCase
{
    /** A PNG image with 1 x 1 pixels */
    private const IMAGE = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5E'
        . 'rkJggg==';

    protected array $coreExtensionsToLoad = ['typo3/cms-filelist'];

    protected array $testExtensionsToLoad = ['mabolek/highlevel', 'mabolek/alttext'];

    protected array $configurationToUseInTestInstance = [
        'EXTENSIONS' => ['alttext' => ['apiKey' => 'secret-key', 'keepExistingText' => '0']],
        'HTTP' => ['handler' => ['service' => Service::class . '::middleware']],
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $this->importCSVDataSet(__DIR__ . '/Fixtures/Files.csv');
        file_put_contents($this->instancePath . '/fileadmin/image.png', base64_decode(self::IMAGE, true));
        $GLOBALS['LANG'] = $this->get(LanguageServiceFactory::class)->createFromUserPreferences(
            $this->setUpBackendUser(1)
        );

        Service::$request = null;
        Service::$response = new Response(200, [], '{"alt_text": "A small dot"}');
    }

    #[Test]
    public function serviceDescribesImage(): void
    {
        self::assertSame(['value' => 'A small dot'], $this->click('Old text'));

        $request = Service::$request;
        self::assertNotNull($request);
        self::assertSame('POST https://alttext.ai/api/v1/images', $request->getMethod() . ' ' . $request->getUri());
        self::assertSame('secret-key', $request->getHeaderLine('X-API-Key'));
        self::assertSame(
            ['image' => ['raw' => self::IMAGE], 'overwrite' => true],
            json_decode((string)$request->getBody(), true)
        );
    }

    #[Test]
    public function messageOfServiceIsShown(): void
    {
        Service::$response = new Response(422, [], '{"error": "No credits left"}');

        self::assertSame(
            ['message' => 'The service answered with status 422: No credits left'],
            $this->click('')
        );
    }

    #[Test]
    public function existingTextCanBeKept(): void
    {
        $GLOBALS['TYPO3_CONF_VARS']['EXTENSIONS']['alttext']['keepExistingText'] = '1';

        self::assertTrue($this->click('Old text')['isStopped']);
        self::assertNull(Service::$request);
        self::assertSame(['value' => 'A small dot'], $this->click(''));
    }

    #[Test]
    public function buttonIsAlsoInMediaModule(): void
    {
        $button = $this->get(ButtonRegistry::class)->get('highlevel-alttext-generatealttextinmedia');

        self::assertSame('alternative', $button['field'] ?? null);
    }

    /**
     * @return array<string, mixed>
     */
    private function click(string $currentText): array
    {
        $request = (new ServerRequest('https://example.com/typo3/ajax/highlevel/field-button', 'POST'))
            ->withAttribute('applicationType', SystemEnvironmentBuilder::REQUESTTYPE_BE)
            ->withAttribute('normalizedParams', NormalizedParams::createFromServerParams([]))
            ->withAttribute('backend.user', $GLOBALS['BE_USER'])
            ->withParsedBody([
                'identifier' => 'highlevel-alttext-generatealttext',
                'table' => 'sys_file_metadata',
                'field' => 'alternative',
                'uid' => '1',
                'value' => $currentText,
            ]);
        $GLOBALS['TYPO3_REQUEST'] = $request;

        return json_decode((string)$this->get(FieldController::class)->useButton($request)->getBody(), true);
    }
}

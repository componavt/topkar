<?php

namespace Tests\Unit;

use Tests\TestCase;

class TextUrlsTest extends TestCase
{
    private function obj()
    {
        return new class {
            use \App\Traits\Relations\BelongsToMany\Texts;
            public $texts;
        };
    }

    public function testUrlUsesConfigAndLocale()
    {
        config(['services.vepkar.url' => 'https://dictorpus.krc.karelia.ru/']);
        app()->setLocale('ru');
        $o = $this->obj();
        $o->texts = collect([(object)['id' => 3823, 'title' => 'T']]);
        $this->assertStringContainsString(
            'href="https://dictorpus.krc.karelia.ru/ru/corpus/text/3823"',
            $o->textUrls()
        );
    }

    public function testUrlWithoutTrailingSlash()
    {
        config(['services.vepkar.url' => 'https://dictorpus.krc.karelia.ru']);
        app()->setLocale('ru');
        $o = $this->obj();
        $o->texts = collect([(object)['id' => 1, 'title' => 'T']]);
        $this->assertStringContainsString(
            'href="https://dictorpus.krc.karelia.ru/ru/corpus/text/1"',
            $o->textUrls()
        );
    }
}

<?php

declare(strict_types=1);

namespace App\Policies;

use Spatie\Csp\Directive;
use Spatie\Csp\Keyword;
use Spatie\Csp\Policies\Policy;

class Basic extends Policy
{
    public function configure(): void
    {
        $this
            ->addDirective(Directive::BASE, Keyword::SELF)
            ->addDirective(Directive::CONNECT, Keyword::SELF)
            ->addDirective(Directive::DEFAULT, Keyword::SELF)
            ->addDirective(Directive::FORM_ACTION, Keyword::SELF)
            ->addDirective(Directive::IMG, [ Keyword::SELF, 'data:' ])
            ->addDirective(Directive::MEDIA, Keyword::SELF)
            ->addDirective(Directive::OBJECT, Keyword::NONE)
            ->addDirective(Directive::SCRIPT, Keyword::SELF)
            ->addDirective(Directive::STYLE, Keyword::SELF)
            ->addDirective(Directive::FRAME_ANCESTORS, Keyword::NONE)
            ->addDirective(Directive::FONT, Keyword::SELF)
        ;

        if (config('app.debug')) {
            $this->addDirective(Directive::FONT, 'data:')
                ->addDirective(Directive::SCRIPT, Keyword::UNSAFE_INLINE)
                ->addDirective(Directive::STYLE, Keyword::UNSAFE_INLINE)
            ;
        } else {
            $this->addNonceForDirective(Directive::SCRIPT)
                ->addNonceForDirective(Directive::STYLE);
        }
    }
}

<?php
namespace Grav\Plugin;

use Grav\Common\Plugin;
use RocketTheme\Toolbox\Event\Event;
use Twig\TwigFunction;

class SaascityBadgePlugin extends Plugin
{
    public static function getSubscribedEvents(): array
    {
        return [
            'onPluginsInitialized' => ['onPluginsInitialized', 0],
        ];
    }

    public function onPluginsInitialized(): void
    {
        if ($this->isAdmin()) {
            return;
        }

        $this->enable([
            'onTwigTemplatePaths' => ['onTwigTemplatePaths', 0],
            'onTwigExtensions'    => ['onTwigExtensions', 0],
            'onPageContentRaw'    => ['onPageContentRaw', 0],
        ]);
    }

    public function onTwigTemplatePaths(): void
    {
        $this->grav['twig']->twig_paths[] = __DIR__ . '/templates';
    }

    public function onTwigExtensions(): void
    {
        $twig = $this->grav['twig']->twig();
        $twig->addFunction(new TwigFunction('saascity_badge', [$this, 'renderBadge'], ['is_safe' => ['html']]));
    }

    public function onPageContentRaw(Event $event): void
    {
        $page = $event['page'];
        $raw = $page->getRawContent();
        if (strpos($raw, '[saascity-badge') === false) {
            return;
        }

        $replaced = preg_replace_callback(
            '/\[saascity-badge([^\]]*)\]/',
            function (array $matches): string {
                $attrs = $matches[1] ?? '';
                $slug = null;
                $theme = null;
                $variant = null;

                if (preg_match('/slug="([a-zA-Z0-9_-]+)"/', $attrs, $m)) {
                    $slug = $m[1];
                }
                if (preg_match('/theme="(dark|light)"/', $attrs, $m)) {
                    $theme = $m[1];
                }
                if (preg_match('/variant="(featured|launched)"/', $attrs, $m)) {
                    $variant = $m[1];
                }

                return $this->renderBadge($slug, $theme, $variant);
            },
            $raw
        );

        if (is_string($replaced)) {
            $page->setRawContent($replaced);
        }
    }

    public function renderBadge(?string $slug = null, ?string $theme = null, ?string $variant = null): string
    {
        $cfgSlug = trim((string) ($slug ?? $this->config->get('plugins.saascity-badge.slug', '')));
        $cfgTheme = trim((string) ($theme ?? $this->config->get('plugins.saascity-badge.theme', 'dark')));
        $cfgVariant = trim((string) ($variant ?? $this->config->get('plugins.saascity-badge.variant', 'featured')));

        if (!in_array($cfgTheme, ['dark', 'light'], true)) {
            $cfgTheme = 'dark';
        }
        if (!in_array($cfgVariant, ['featured', 'launched'], true)) {
            $cfgVariant = 'featured';
        }

        $safeSlug = preg_replace('/[^a-zA-Z0-9_-]/', '', $cfgSlug) ?? '';
        $href = $safeSlug !== ''
            ? 'https://saascity.io/live/' . rawurlencode($safeSlug)
            : 'https://saascity.io';

        $file = $cfgVariant === 'launched'
            ? 'sc-launched-' . $cfgTheme . '.svg'
            : 'featured-' . $cfgTheme . '.svg';
        $imgSrc = 'https://saascity.io/badges/' . $file;
        $alt = $cfgVariant === 'launched' ? 'Launched on SaaSCity' : 'Featured on SaaSCity';

        return sprintf(
            '<a href="%s" target="_blank" rel="noopener" style="display:inline-block;line-height:0"><img src="%s" alt="%s" width="150" height="54" loading="lazy" decoding="async" /></a>',
            htmlspecialchars($href, ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($imgSrc, ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($alt, ENT_QUOTES, 'UTF-8')
        );
    }
}

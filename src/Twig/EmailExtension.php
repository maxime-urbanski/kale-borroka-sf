<?php

declare(strict_types=1);

namespace App\Twig;

use App\Service\ShopSettingsProviderInterface;
use Symfony\Component\DependencyInjection\Attribute\Autowire;
use Twig\Extension\AbstractExtension;
use Twig\TwigFilter;
use Twig\TwigFunction;

/**
 * Helpers of the e-mail templates (templates/emails): `address|mask_email` for an address that
 * goes to someone who may not own it, `contact_url()` for the label's inbox.
 */
class EmailExtension extends AbstractExtension
{
    public function __construct(
        private readonly ShopSettingsProviderInterface $shopSettings,
        #[Autowire(env: 'MAILER_DEFAULT_SENDER')]
        private readonly string $defaultSender,
    ) {
    }

    public function getFilters(): array
    {
        return [new TwigFilter('mask_email', self::mask(...))];
    }

    public function getFunctions(): array
    {
        return [new TwigFunction('contact_url', $this->contactUrl(...))];
    }

    /**
     * `ainhoa@example.org` → `ai•••@example.org`.
     */
    public static function mask(string $address): string
    {
        $at = mb_strrpos($address, '@');

        if (false === $at) {
            return '•••';
        }

        $local = mb_substr($address, 0, $at);
        // At most half of the local part, so a short address is not given away.
        $visible = min(2, intdiv(mb_strlen($local), 2));

        return mb_substr($local, 0, $visible).'•••'.mb_substr($address, $at);
    }

    /**
     * A mailto: link to the label's contact address, or to the sender of the mails when none is set.
     */
    public function contactUrl(): string
    {
        return 'mailto:'.($this->shopSettings->get()->getContactEmail() ?: $this->defaultSender);
    }
}

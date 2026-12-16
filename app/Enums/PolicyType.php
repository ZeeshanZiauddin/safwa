<?php

namespace App\Enums;

enum PolicyType: string
{
    case TermsAndConditions = 'terms_and_conditions';
    case RefundPolicy = 'refund_policy';
    case PrivacyPolicy = 'privacy_policy';
    case CookiePolicy = 'cookie_policy';

    public function slug(): string
    {
        return match ($this) {
            self::TermsAndConditions => 'terms-and-conditions',
            self::RefundPolicy => 'refund-policy',
            self::PrivacyPolicy => 'privacy-policy',
            self::CookiePolicy => 'cookie-policy',
        };
    }

    public function title(): string
    {
        return match ($this) {
            self::TermsAndConditions => 'Terms & Conditions',
            self::RefundPolicy => 'Refund Policy',
            self::PrivacyPolicy => 'Privacy Policy',
            self::CookiePolicy => 'Cookie Policy',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::TermsAndConditions => 'Read the terms governing your use of our website and travel services.',

            self::RefundPolicy => 'Understand our refund, cancellation, and booking policies.',

            self::PrivacyPolicy => 'Learn how we collect, use, and protect your personal information.',

            self::CookiePolicy => 'Learn how cookies and similar technologies are used on our website.',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::TermsAndConditions => 'heroicon-o-document-text',
            self::RefundPolicy => 'heroicon-o-banknotes',
            self::PrivacyPolicy => 'heroicon-o-shield-check',
            self::CookiePolicy => 'heroicon-o-adjustments-horizontal',
        };
    }

    /**
     * Key stored inside the general settings configuration.
     */
    public function configKey(): string
    {
        return 'policies.'.$this->value;
    }

    public static function fromSlug(string $slug): ?self
    {
        foreach (self::cases() as $policy) {
            if ($policy->slug() === $slug) {
                return $policy;
            }
        }

        return null;
    }
}

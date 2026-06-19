<?php

namespace App\Constants;

class SiteSectionConst{
    const BANNER_SECTION       = "Banner Section";
    const SOLUTIONS_SECTION    = "Solutions Section";
    const MONITORING_SECTION   = "Monitoring Section";
    const BEST_ITEM_SECTION    = "Best Item Section";
    const LATEST_ITEM_SECTION  = "Latest Item Section";
    const FAQ_SECTION          = "Faq Section";
    const ABOUT_SECTION        = "About Section";
    const CONTACT_SECTION      = "Contact Section";
    const TESTIMONIALS_SECTION = "testimonials Section";
    const TEAM_SECTION         = "team Section";
    const BLOG_SECTION         = "blog Section";
    const FOOTER_SECTION       = "Footer Section";
    const LOGIN_SECTION        = "Login Section";
    const REGISTER_SECTION     = "Register Section";
    const HOW_TO_WORK_SECTION  = "How To Work Section";
    const GLANCE_SECTION       = "Glance Section";
    const INTRO_SECTION        = "Intro Section";
    const AUTH_SECTION         = "auth Section";
    const VENDOR_SECTION       = "vendor Section";
    const VENDOR_APP_SECTION   = "vendor app Section";


    const NOT_DISPLAY_COOKIE_SECTION     = "site_cookie";
    const NOT_DISPLAY_LOGIN_SECTION      = "login-section";
    const NOT_DISPLAY_REGISTER_SECTION   = "register-section";
    const NOT_DISPLAY_FOOTER_SECTION     = "footer-section";
    const NOT_DISPLAY_VENDOR_SECTION     = "vendor-section";
    const NOT_DISPLAY_VENDOR_APP_SECTION = "vendor-app-section";
    const NOT_DISPLAY_GLANCE_SECTION     = "glance-section";
    const NOT_DISPLAY_BANNER_SECTION     = "banner-section";
    const NOT_DISPLAY_SOLUTION_SECTION   = "solutions-section";
    const NOT_DISPLAY_CONTACT_SECTION    = "contact-section";

    public static function notDisplaySections(): array{
        return [
            self::NOT_DISPLAY_COOKIE_SECTION,
            self::NOT_DISPLAY_LOGIN_SECTION,
            self::NOT_DISPLAY_REGISTER_SECTION,
            self::NOT_DISPLAY_FOOTER_SECTION,
            self::NOT_DISPLAY_VENDOR_SECTION,
            self::NOT_DISPLAY_VENDOR_APP_SECTION,
            self::NOT_DISPLAY_GLANCE_SECTION,
            self::NOT_DISPLAY_BANNER_SECTION,
            self::NOT_DISPLAY_SOLUTION_SECTION,
            self::NOT_DISPLAY_CONTACT_SECTION,
        ];
    }

}

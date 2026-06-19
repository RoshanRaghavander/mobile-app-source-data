<?php

namespace Database\Seeders;

use App\Enums\Status;
use App\Models\Page;
use Dipokhalder\EnvEditor\EnvEditor;
use Illuminate\Database\Seeder;

class PageTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $envService = new EnvEditor();
        Page::insert([
            [
                'title'           => 'About Us',
                'slug'            => 'about-us',
                'description'     => $envService->getValue('DEMO') ? "Who We Are iNiLabs is the maker of GoSchool Education ERP, iTest Online Exam, FoodExpress Multi Vendor eCommerce, QuickPass Visitor Management and many other exclusive Web and Mobile Applications. Our existence depends on making ERPs and SaaS products that help to scale your business.Our Goal We create Innovative Tools to Empower Small Businesses Around the World Our main focus is to deliver high quality and scalable custom PHP applications using Latest Web and Mobile Technologies. We mostly focus our psychic coding abilities, latest development trends and best practices.Origin Story iNiLabs initially began its journey back in 2014. After gathering enough experience, we launched our company in August 2016 as a small web development startup with a renewed confidence and larger vision. We worked our way through many challenges and established ourselves as a Software Development company. iNiLabs now has many amazing products including GoSchool Education ERP, iTest Online Exam, FoodExpress Multi Vendor eCommerce, QuickPass Visitor Management and many other exclusive Web and Mobile Applications ERP and many more. We have 100, 000+ users and businesses using our solutions." : "",
                'menu_section_id' => 2,
                'template_id'     => 0,
                'status'          => Status::ACTIVE,
                'created_at'      => now(),
                'updated_at'      => now()
            ],
            [
                'title'           => 'Contact Us',
                'slug'            => 'contact-us',
                'description'     => $envService->getValue('DEMO') ? "Every day, more than 1000 guests visit Tiffinking restaurants around the city. And they do so because our restaurants are known for serving high-quality, great-tasting, and affordable food. Our commitment to premium ingredients, signature recipes, and friendly dining experiences is what has defined our brand for more than 5 successful years." : "",
                'menu_section_id' => 2,
                'template_id'     => 1,
                'status'          => Status::ACTIVE,
                'created_at'      => now(),
                'updated_at'      => now()
            ],
        ]);
        if ($envService->getValue('DEMO')) {
            Page::insert([
                [
                    'title'           => 'Cookies Policy',
                    'slug'            => 'cookies-policy',
                    'description'     => "This Cookies Policy explains how Tiffinking (“us”, “we” or “our”) collects, uses, stores, shares and uses cookies on its website. We provide information on how cookies and similar technologies work, their purpose, use, and duration, how We process and store them, and how you can control them. You can also find all the necessary information regarding your rights on the use of Cookies on this website and how you can exercise them.
    
    COOKIES AND SIMILAR TECHNOLOGIES
    
    Cookies are small files of data that are stored on a user’s device by the browser when visiting a website or application. Cookies are used for various reasons and can be very useful in many cases. They can be necessary for the proper functionality of the website and efficient page navigation, or they can be used to customize and enhance the user’s experience by remembering language preferences, login credentials, and many more. They can also be used to provide anonymous statistical data about the usage of the website or targeted advertisements to the visitor.
    
    Some sites might also use other similar technologies like web beacons, clear GIFs, page tags, and web bugs to understand how people are using them and to target advertising to them. They usually take the form of a small, transparent image that is embedded in a web page or email. They work with cookies and capture data like your IP address, when you viewed the page or email, what device you were using and where you were.
    
    TYPES OF COOKIES
    
    Cookies can be classified as First-party Cookies and Third-Party cookies.
    
    First-party Cookies refer to cookies that are set by a data controller (or any of its processors) operating the website visited by the user, as defined by the URL that is usually displayed in the browser address bar.
    
    Third-party Cookies are set by data controllers that do not operate the website currently visited by the user. For example, if a user visits a website and another entity sets a cookie on the user’s device, through that website, this would be a third-party cookie. For these types of cookies, we have no control over them.
    
    
    COOKIES CATEGORIES
    
    Cookies are usually categorized into one of the following categories, depending on their purpose:
    
    Necessary cookies help make a website usable by enabling basic functions like page navigation and access to secure areas of the website. The website cannot function properly without these cookies and for these cookies, consent is not required.
    
    Preference or Functionality cookies enable a website to remember information about the user’s choice in the past that changes the way the website behaves or looks, like the preferred language or the region.
    
    Statistics or Performance cookies help website owners to understand how visitors use and interact with their website by collecting and reporting information anonymously, such as which pages are visited most frequently, or which links are clicked on.
    
    Marketing cookies, also known as Advertising or Targeting cookies, are used to track visitors' online activity across websites. The intention is to display ads that are relevant and engaging for the individual user or limit the times an ad is displayed and thereby are more valuable for publishers and third-party advertisers.
    
    
    
    HOW LONG DO COOKIES LAST?
    
    Depending on the duration that a cookie is stored on the user’s device, cookies can be classified as Session or Persistent.
    Session cookies are temporary cookies and are automatically deleted when the user closes his browser, while Persistent cookies are cookies that remain for a specific amount of time (their expiration date can vary from minutes to days or even years).
    
    
    HOW TO CONTROL COOKIES ON THIS WEBSITE
    
    Tiffinking will only set cookies after you have provided your consent to the use of cookies through the cookies banner upon your visit to our website. For Necessary cookies, we do not need your consent.
    
    You have the right to withdraw your consent or change your preferences regarding the use of cookies at any time. You can do this by accessing our Cookies banner through the “Cookie Settings” button.
    
    
    
    YOUR RIGHTS
    
    If you have a concern about the way we are collecting or using cookies, you should raise your concern with us in the first instance or directly to the office of the Commissioner for the Protection of Private Data. ",
                    'menu_section_id' => 2,
                    'template_id'     => 0,
                    'status'          => Status::ACTIVE,
                    'created_at'      => now(),
                    'updated_at'      => now()
                ],
                [
                    'title'           => 'Privacy Policy',
                    'slug'            => 'privacy-policy',
                    'description'     => $envService->getValue('DEMO') ? "
Privacy Policy
 Last updated: May 27, 2025
Tiffinking (“the Company”, “We”, “Us”, or “Our”) is committed to protecting Your privacy. This Privacy Policy explains how We collect, use, disclose, and safeguard Your information when You use Our Service. By using the Service, You agree to the practices described in this Policy.
1. Definitions
Account: A unique account created for You to access Our Service.


Affiliate: Any entity under common control with Us.


Cookies: Small data files stored on Your Device that track activity.


Country: Refers to Bangladesh.


Device: Any internet-connected tool like a computer or phone.


Personal Data: Information that identifies an individual.


Service: Refers to the Website provided by Tiffinking.


Service Provider: Third parties processing data on Our behalf.


Usage Data: Information automatically collected when You use the Service.


You: The user or legal entity using the Service.


2. Data We Collect
Personal Data
We may ask You to provide personally identifiable information including but not limited to:
Name


Email address


Phone number


Address (City, State, ZIP/Postal Code)


Usage Data
Automatically collected data includes:
IP address, browser type/version


Pages visited, time and date, time spent


Mobile data (device type, OS, browser, etc.)


3. Tracking Technologies
We use Cookies, web beacons, tags, and scripts to track activity and improve Our Service.
Types of Cookies:
Session Cookies: Temporary; essential for Service use


Persistent Cookies: Remain after browser is closed


Functional Cookies: Store preferences (e.g., language, login)


Notice Cookies: Record cookie consent


For full details, please refer to Our Cookies Policy.
4. Use of Your Personal Data
We use Your information to:
Provide and maintain the Service


Manage Your Account and registration


Fulfill contracts and transactions


Contact You regarding updates and offers


Manage and respond to Your requests


Evaluate business changes (e.g., mergers or sales)


Analyze usage and improve Our services


5. Sharing Your Personal Data
We may share Your information:
With Service Providers for analytics or communications


During business transfers (mergers, acquisitions)


With Affiliates under this same Privacy Policy


With business partners offering related services


With other users in public areas of the Service


With Your consent, for any other purpose


6. Retention of Data
We retain Personal Data as long as necessary to fulfill the purposes outlined, including:
Legal compliance


Dispute resolution


Security and functionality improvements


Usage Data is retained for a shorter duration unless legally required otherwise.
7. Data Transfers
Your data may be processed outside Your jurisdiction. By using Our Service, You agree to such transfers, with safeguards in place to protect Your information.
8. Your Rights to Delete Data
You may:
Access, update, or delete data via Account settings


Contact Us to request data deletion


Note: Some data may be retained for legal reasons


9. Disclosure of Data
Business Transactions
If involved in a sale or acquisition, We may transfer Your Personal Data with appropriate notice.
Legal Requirements
We may disclose data to:
Comply with legal obligations


Protect rights, property, or safety


Prevent fraud or misuse


10. Security of Your Data
We use industry-standard measures to secure data, but no method is 100% secure. We cannot guarantee absolute security.
11. Children’s Privacy
We do not knowingly collect data from children under 13. If You become aware that Your child has provided data, contact Us for removal.
12. Links to Other Sites
We may link to third-party websites. We are not responsible for their content or privacy practices. Please review their privacy policies.
13. Changes to This Privacy Policy
We may update this Policy and will notify You via:
Email or


A notice on Our Website


Review this page periodically for updates.
14. Contact Us
If You have questions about this Policy, contact us:
By email


Through our Website


By phone or mail


Let me know if you’d like this formatted as a downloadable file or adapted to your app, site, or platform format.

." : "",
                    'menu_section_id' => 2,
                    'template_id'     => 0,
                    'status'          => Status::ACTIVE,
                    'created_at'      => now(),
                    'updated_at'      => now()
                ],
            ]);
        }
    }
}
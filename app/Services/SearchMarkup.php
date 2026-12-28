<?php

namespace App\Services;

use Illuminate\Support\HtmlString;

/**
 * Details about the campus that search engines read from the page source (schema.org).
 */
class SearchMarkup
{
    /** The name shown above the site's results in Google. */
    public const string SITE_NAME = 'CCI Virtual University Sialkot';

    private const array OTHER_NAMES = ['CCI', 'CCI Sialkot', 'VU Sialkot', 'Virtual University Sialkot', 'Virtual University Sialkot Campus', 'PSKT01'];

    public function __construct(private PortalLayout $layout) {}

    /**
     * Who runs the site, its two campuses, and the university it belongs to.
     */
    public function organization(): HtmlString
    {
        $contact = $this->layout->contact();
        $home = $this->layout->publicUrl('/');

        return $this->script([
            '@type' => 'CollegeOrUniversity',
            '@id' => $home.'#organization',
            'name' => 'Computer Connection Institute',
            'alternateName' => self::OTHER_NAMES,
            'description' => $this->layout->settings()->text('footer_name').' is the Sialkot campus of Virtual University of Pakistan.',
            'url' => $home,
            'logo' => asset($this->layout->settings()->text('logo')),
            'email' => $contact['email'],
            'telephone' => PhoneNumbers::international($contact['campuses'][0]['phones'][0]['tel']),
            'address' => $this->address($contact['campuses'][0]['address']),
            'parentOrganization' => ['@type' => 'CollegeOrUniversity', 'name' => 'Virtual University of Pakistan', 'url' => 'https://www.vu.edu.pk'],
            'department' => array_map(fn (array $campus): array => [
                '@type' => 'EducationalOrganization',
                'name' => "Virtual University Sialkot, {$campus['name']}",
                'identifier' => $campus['code'],
                'url' => $this->layout->publicUrl(route('campus.tour', $campus['slug'], false)),
                'telephone' => array_map(PhoneNumbers::international(...), array_column($campus['phones'], 'tel')),
                'address' => $this->address($campus['address']),
            ], $contact['campuses']),
            'contactPoint' => array_map(
                fn (string $phone): array => ['@type' => 'ContactPoint', 'telephone' => PhoneNumbers::international($phone), 'contactType' => 'customer service', 'areaServed' => 'PK', 'availableLanguage' => ['en', 'Urdu']],
                [...array_column(array_merge(...array_column($contact['campuses'], 'phones')), 'tel'), $contact['campuses'][0]['whatsapp']],
            ),
            'sameAs' => array_column($this->layout->social(), 'url'),
        ]);
    }

    /**
     * The site's name, which Google only reads from the homepage.
     */
    public function website(): HtmlString
    {
        $home = $this->layout->publicUrl('/');

        return $this->script([
            '@type' => 'WebSite',
            'name' => self::SITE_NAME,
            'alternateName' => ['Computer Connection Institute', ...self::OTHER_NAMES],
            'url' => $home,
            'publisher' => ['@id' => $home.'#organization'],
        ]);
    }

    /**
     * The path to a page below the homepage, shown by Google in place of its address.
     *
     * @param  array<string, string>  $trail  Addresses by page name, ending with the page itself
     */
    public function breadcrumbs(array $trail): HtmlString
    {
        $trail = ['Home' => '/', ...$trail];

        return $this->script([
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_map(fn (int $position, string $name, string $path): array => [
                '@type' => 'ListItem',
                'position' => $position,
                'name' => $name,
                'item' => $this->layout->publicUrl($path),
            ], range(1, count($trail)), array_keys($trail), $trail),
        ]);
    }

    /**
     * @return array<string, string>
     */
    private function address(string $street): array
    {
        return ['@type' => 'PostalAddress', 'streetAddress' => $street, 'addressLocality' => 'Sialkot', 'addressRegion' => 'Punjab', 'addressCountry' => 'PK'];
    }

    /**
     * @param  array<string, mixed>  $details
     */
    private function script(array $details): HtmlString
    {
        $json = json_encode(['@context' => 'https://schema.org', ...$details], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_THROW_ON_ERROR);

        return new HtmlString('<script type="application/ld+json">'.$json.'</script>');
    }
}

<?php

namespace App\Library;

use App\models\website\ShippingContinent;
use App\models\website\ShippingCountry;
use App\models\website\ShippingRate;

class ShippingQuote
{
    public static function catalog(): array
    {
        return self::countryRows();
    }

    public static function zones(): array
    {
        return [
            'vn' => 'Việt Nam',
            'asia' => 'Châu Á',
            'europe' => 'Châu Âu',
            'africa' => 'Châu Phi',
            'north_america' => 'Bắc Mỹ',
            'south_america' => 'Nam Mỹ',
            'oceania' => 'Châu Đại Dương',
            'unknown' => 'Chưa xác định',
        ];
    }

    public static function countries(): array
    {
        if (!self::usesDatabase()) {
            return self::legacyCountries();
        }

        $rows = [];
        $countries = ShippingCountry::with('continent')->orderBy('name')->get();
        foreach ($countries as $country) {
            $rows[] = [
                'code' => $country->code,
                'name' => $country->name,
                'zone' => (string) $country->continent_id,
                'zone_label' => optional($country->continent)->name ?: '',
            ];
        }
        return self::sortCountries($rows);
    }

    public static function rates(): array
    {
        if (!self::usesDatabase()) {
            return self::legacyRates();
        }

        $rates = [];
        foreach (ShippingContinent::all() as $row) {
            $rates[(string) $row->id] = max(0, (int) $row->fee);
        }
        return $rates;
    }

    public static function forCountry(?string $code): array
    {
        $code = strtoupper(trim((string) $code));
        if (!self::usesDatabase()) {
            return self::legacyForCountry($code);
        }

        $country = $code !== ''
            ? ShippingCountry::with('continent')->where('code', $code)->first()
            : null;
        $continent = $country ? $country->continent : self::fallbackContinent();
        if (!$country) {
            $code = '';
        }

        return [
            'code' => $code,
            'country' => $country ? $country->name : '',
            'zone' => $continent ? (string) $continent->id : '',
            'zone_label' => $continent ? $continent->name : '',
            'fee' => $continent ? max(0, (int) $continent->fee) : 0,
        ];
    }

    public static function saveRates(array $fees): array
    {
        foreach (self::zones() as $zone => $label) {
            $fee = max(0, (int) ($fees[$zone] ?? 0));
            $row = ShippingRate::firstOrNew(['zone' => $zone]);
            $row->label = $label;
            $row->fee = $fee;
            $row->save();
        }
        return self::adminRows();
    }

    public static function adminRows(): array
    {
        $rates = self::rates();
        $rows = [];
        foreach (self::zones() as $zone => $label) {
            $rows[] = [
                'zone' => $zone,
                'label' => $label,
                'fee' => (int) ($rates[$zone] ?? 0),
            ];
        }
        return $rows;
    }

    private static function usesDatabase(): bool
    {
        return \Schema::hasTable('shipping_countries') && ShippingCountry::query()->exists();
    }

    private static function fallbackContinent(): ?ShippingContinent
    {
        return ShippingContinent::where('is_fallback', 1)->orderBy('sort')->first()
            ?: ShippingContinent::orderBy('sort')->first();
    }

    private static function sortCountries(array $rows): array
    {
        usort($rows, function ($a, $b) {
            if ($a['code'] === 'VN') {
                return -1;
            }
            if ($b['code'] === 'VN') {
                return 1;
            }
            return strcasecmp($a['name'], $b['name']);
        });
        return $rows;
    }

    private static function legacyCountries(): array
    {
        $zones = self::zones();
        $rows = [];
        foreach (self::countryMap() as $code => $row) {
            $rows[] = [
                'code' => $code,
                'name' => $row['name'],
                'zone' => $row['zone'],
                'zone_label' => $zones[$row['zone']] ?? '',
            ];
        }
        return self::sortCountries($rows);
    }

    private static function legacyRates(): array
    {
        $rates = [];
        foreach (array_keys(self::zones()) as $zone) {
            $rates[$zone] = 0;
        }
        $rates['vn'] = 30000;
        $rates['unknown'] = 30000;
        if (\Schema::hasTable('shipping_rates')) {
            foreach (ShippingRate::all() as $row) {
                if (array_key_exists($row->zone, $rates)) {
                    $rates[$row->zone] = max(0, (int) $row->fee);
                }
            }
        }
        return $rates;
    }

    private static function legacyForCountry(string $code): array
    {
        $map = self::countryMap();
        $zone = 'unknown';
        $country = '';
        if ($code !== '' && isset($map[$code])) {
            $zone = $map[$code]['zone'];
            $country = $map[$code]['name'];
        } else {
            $code = '';
        }
        $rates = self::legacyRates();
        $zones = self::zones();

        return [
            'code' => $code,
            'country' => $country,
            'zone' => $zone,
            'zone_label' => $zones[$zone] ?? $zones['unknown'],
            'fee' => (int) ($rates[$zone] ?? 0),
        ];
    }

    private static function countryMap(): array
    {
        $map = [];
        foreach (self::countryRows() as $row) {
            $map[$row[0]] = ['name' => $row[1], 'zone' => $row[2]];
        }
        return $map;
    }

    private static function countryRows(): array
    {
        return [
            ['VN', 'Việt Nam', 'vn'],
            ['AF', 'Afghanistan', 'asia'],
            ['AL', 'Albania', 'europe'],
            ['DZ', 'Algeria', 'africa'],
            ['AD', 'Andorra', 'europe'],
            ['AO', 'Angola', 'africa'],
            ['AG', 'Antigua và Barbuda', 'north_america'],
            ['AR', 'Argentina', 'south_america'],
            ['AM', 'Armenia', 'asia'],
            ['AU', 'Úc', 'oceania'],
            ['AT', 'Áo', 'europe'],
            ['AZ', 'Azerbaijan', 'asia'],
            ['BS', 'Bahamas', 'north_america'],
            ['BH', 'Bahrain', 'asia'],
            ['BD', 'Bangladesh', 'asia'],
            ['BB', 'Barbados', 'north_america'],
            ['BY', 'Belarus', 'europe'],
            ['BE', 'Bỉ', 'europe'],
            ['BZ', 'Belize', 'north_america'],
            ['BJ', 'Benin', 'africa'],
            ['BT', 'Bhutan', 'asia'],
            ['BO', 'Bolivia', 'south_america'],
            ['BA', 'Bosnia và Herzegovina', 'europe'],
            ['BW', 'Botswana', 'africa'],
            ['BR', 'Brazil', 'south_america'],
            ['BN', 'Brunei', 'asia'],
            ['BG', 'Bulgaria', 'europe'],
            ['BF', 'Burkina Faso', 'africa'],
            ['BI', 'Burundi', 'africa'],
            ['KH', 'Campuchia', 'asia'],
            ['CM', 'Cameroon', 'africa'],
            ['CA', 'Canada', 'north_america'],
            ['CV', 'Cabo Verde', 'africa'],
            ['CF', 'Cộng hòa Trung Phi', 'africa'],
            ['TD', 'Chad', 'africa'],
            ['CL', 'Chile', 'south_america'],
            ['CN', 'Trung Quốc', 'asia'],
            ['CO', 'Colombia', 'south_america'],
            ['KM', 'Comoros', 'africa'],
            ['CG', 'Congo', 'africa'],
            ['CR', 'Costa Rica', 'north_america'],
            ['CI', 'Bờ Biển Ngà', 'africa'],
            ['HR', 'Croatia', 'europe'],
            ['CU', 'Cuba', 'north_america'],
            ['CY', 'Síp', 'europe'],
            ['CZ', 'Séc', 'europe'],
            ['DK', 'Đan Mạch', 'europe'],
            ['DJ', 'Djibouti', 'africa'],
            ['DM', 'Dominica', 'north_america'],
            ['DO', 'Cộng hòa Dominica', 'north_america'],
            ['EC', 'Ecuador', 'south_america'],
            ['EG', 'Ai Cập', 'africa'],
            ['SV', 'El Salvador', 'north_america'],
            ['GQ', 'Guinea Xích Đạo', 'africa'],
            ['ER', 'Eritrea', 'africa'],
            ['EE', 'Estonia', 'europe'],
            ['SZ', 'Eswatini', 'africa'],
            ['ET', 'Ethiopia', 'africa'],
            ['FJ', 'Fiji', 'oceania'],
            ['FI', 'Phần Lan', 'europe'],
            ['FR', 'Pháp', 'europe'],
            ['GA', 'Gabon', 'africa'],
            ['GM', 'Gambia', 'africa'],
            ['GE', 'Georgia', 'asia'],
            ['DE', 'Đức', 'europe'],
            ['GH', 'Ghana', 'africa'],
            ['GR', 'Hy Lạp', 'europe'],
            ['GD', 'Grenada', 'north_america'],
            ['GT', 'Guatemala', 'north_america'],
            ['GN', 'Guinea', 'africa'],
            ['GW', 'Guinea-Bissau', 'africa'],
            ['GY', 'Guyana', 'south_america'],
            ['HT', 'Haiti', 'north_america'],
            ['HN', 'Honduras', 'north_america'],
            ['HK', 'Hồng Kông', 'asia'],
            ['HU', 'Hungary', 'europe'],
            ['IS', 'Iceland', 'europe'],
            ['IN', 'Ấn Độ', 'asia'],
            ['ID', 'Indonesia', 'asia'],
            ['IR', 'Iran', 'asia'],
            ['IQ', 'Iraq', 'asia'],
            ['IE', 'Ireland', 'europe'],
            ['IL', 'Israel', 'asia'],
            ['IT', 'Ý', 'europe'],
            ['JM', 'Jamaica', 'north_america'],
            ['JP', 'Nhật Bản', 'asia'],
            ['JO', 'Jordan', 'asia'],
            ['KZ', 'Kazakhstan', 'asia'],
            ['KE', 'Kenya', 'africa'],
            ['KI', 'Kiribati', 'oceania'],
            ['KW', 'Kuwait', 'asia'],
            ['KG', 'Kyrgyzstan', 'asia'],
            ['LA', 'Lào', 'asia'],
            ['LV', 'Latvia', 'europe'],
            ['LB', 'Lebanon', 'asia'],
            ['LS', 'Lesotho', 'africa'],
            ['LR', 'Liberia', 'africa'],
            ['LY', 'Libya', 'africa'],
            ['LI', 'Liechtenstein', 'europe'],
            ['LT', 'Lithuania', 'europe'],
            ['LU', 'Luxembourg', 'europe'],
            ['MO', 'Ma Cao', 'asia'],
            ['MG', 'Madagascar', 'africa'],
            ['MW', 'Malawi', 'africa'],
            ['MY', 'Malaysia', 'asia'],
            ['MV', 'Maldives', 'asia'],
            ['ML', 'Mali', 'africa'],
            ['MT', 'Malta', 'europe'],
            ['MH', 'Quần đảo Marshall', 'oceania'],
            ['MR', 'Mauritania', 'africa'],
            ['MU', 'Mauritius', 'africa'],
            ['MX', 'Mexico', 'north_america'],
            ['FM', 'Micronesia', 'oceania'],
            ['MD', 'Moldova', 'europe'],
            ['MC', 'Monaco', 'europe'],
            ['MN', 'Mông Cổ', 'asia'],
            ['ME', 'Montenegro', 'europe'],
            ['MA', 'Ma Rốc', 'africa'],
            ['MZ', 'Mozambique', 'africa'],
            ['MM', 'Myanmar', 'asia'],
            ['NA', 'Namibia', 'africa'],
            ['NR', 'Nauru', 'oceania'],
            ['NP', 'Nepal', 'asia'],
            ['NL', 'Hà Lan', 'europe'],
            ['NZ', 'New Zealand', 'oceania'],
            ['NI', 'Nicaragua', 'north_america'],
            ['NE', 'Niger', 'africa'],
            ['NG', 'Nigeria', 'africa'],
            ['KP', 'Triều Tiên', 'asia'],
            ['MK', 'Bắc Macedonia', 'europe'],
            ['NO', 'Na Uy', 'europe'],
            ['OM', 'Oman', 'asia'],
            ['PK', 'Pakistan', 'asia'],
            ['PW', 'Palau', 'oceania'],
            ['PA', 'Panama', 'north_america'],
            ['PG', 'Papua New Guinea', 'oceania'],
            ['PY', 'Paraguay', 'south_america'],
            ['PE', 'Peru', 'south_america'],
            ['PH', 'Philippines', 'asia'],
            ['PL', 'Ba Lan', 'europe'],
            ['PT', 'Bồ Đào Nha', 'europe'],
            ['QA', 'Qatar', 'asia'],
            ['RO', 'Romania', 'europe'],
            ['RU', 'Nga', 'europe'],
            ['RW', 'Rwanda', 'africa'],
            ['KN', 'Saint Kitts và Nevis', 'north_america'],
            ['LC', 'Saint Lucia', 'north_america'],
            ['VC', 'Saint Vincent và Grenadines', 'north_america'],
            ['WS', 'Samoa', 'oceania'],
            ['SM', 'San Marino', 'europe'],
            ['ST', 'São Tomé và Príncipe', 'africa'],
            ['SA', 'Ả Rập Xê Út', 'asia'],
            ['SN', 'Senegal', 'africa'],
            ['RS', 'Serbia', 'europe'],
            ['SC', 'Seychelles', 'africa'],
            ['SL', 'Sierra Leone', 'africa'],
            ['SG', 'Singapore', 'asia'],
            ['SK', 'Slovakia', 'europe'],
            ['SI', 'Slovenia', 'europe'],
            ['SB', 'Quần đảo Solomon', 'oceania'],
            ['SO', 'Somalia', 'africa'],
            ['ZA', 'Nam Phi', 'africa'],
            ['KR', 'Hàn Quốc', 'asia'],
            ['SS', 'Nam Sudan', 'africa'],
            ['ES', 'Tây Ban Nha', 'europe'],
            ['LK', 'Sri Lanka', 'asia'],
            ['SD', 'Sudan', 'africa'],
            ['SR', 'Suriname', 'south_america'],
            ['SE', 'Thụy Điển', 'europe'],
            ['CH', 'Thụy Sĩ', 'europe'],
            ['SY', 'Syria', 'asia'],
            ['TW', 'Đài Loan', 'asia'],
            ['TJ', 'Tajikistan', 'asia'],
            ['TZ', 'Tanzania', 'africa'],
            ['TH', 'Thái Lan', 'asia'],
            ['TL', 'Timor-Leste', 'asia'],
            ['TG', 'Togo', 'africa'],
            ['TO', 'Tonga', 'oceania'],
            ['TT', 'Trinidad và Tobago', 'north_america'],
            ['TN', 'Tunisia', 'africa'],
            ['TR', 'Thổ Nhĩ Kỳ', 'europe'],
            ['TM', 'Turkmenistan', 'asia'],
            ['TV', 'Tuvalu', 'oceania'],
            ['UG', 'Uganda', 'africa'],
            ['UA', 'Ukraina', 'europe'],
            ['AE', 'Các Tiểu vương quốc Ả Rập Thống nhất', 'asia'],
            ['GB', 'Vương quốc Anh', 'europe'],
            ['US', 'Hoa Kỳ', 'north_america'],
            ['UY', 'Uruguay', 'south_america'],
            ['UZ', 'Uzbekistan', 'asia'],
            ['VU', 'Vanuatu', 'oceania'],
            ['VA', 'Vatican', 'europe'],
            ['VE', 'Venezuela', 'south_america'],
            ['YE', 'Yemen', 'asia'],
            ['ZM', 'Zambia', 'africa'],
            ['ZW', 'Zimbabwe', 'africa'],
        ];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class KeralaArea extends Model
{
    protected $fillable = [
        'district',
        'name',
        'slug',
        'latitude',
        'longitude',
        'default_radius_km',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'default_radius_km' => 'float',
        ];
    }

    public function collaborator(): HasOne
    {
        return $this->hasOne(Collaborator::class, 'area_id');
    }

    /**
     * Calculate great-circle distance in kilometres using Haversine formula.
     */
    public static function haversineDistanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadiusKm = 6371.0;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) * sin($dLat / 2)
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) * sin($dLng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return round($earthRadiusKm * $c, 2);
    }

    /**
     * Return active collaborators sorted by nearest distance to the given coordinates.
     *
     * @return Collection<int, Collaborator>
     */
    public static function findNearestCollaborators(float $lat, float $lng, ?int $limit = null): Collection
    {
        $collaborators = Collaborator::with(['area', 'user'])
            ->where('is_active', true)
            ->get()
            ->map(function (Collaborator $collab) use ($lat, $lng): Collaborator {
                $distance = self::haversineDistanceKm($lat, $lng, (float) $collab->latitude, (float) $collab->longitude);
                $collab->distance_km = $distance;
                $collab->within_radius = $distance <= (float) $collab->service_radius_km;
                return $collab;
            })
            ->sortBy('distance_km')
            ->values();

        return $limit !== null ? $collaborators->take($limit)->values() : $collaborators;
    }

    /**
     * Sync the 140 Kerala places across 14 districts and remove any old unused places.
     */
    public static function ensureSeeded(): void
    {
        $data = self::defaultAreasData();
        $validSlugs = [];

        foreach ($data as $row) {
            $slug = Str::slug($row['district'] . '-' . $row['name']);
            $validSlugs[] = $slug;

            self::updateOrCreate(
                ['slug' => $slug],
                [
                    'district' => $row['district'],
                    'name' => $row['name'],
                    'latitude' => $row['lat'],
                    'longitude' => $row['lng'],
                    'default_radius_km' => 15.00,
                ]
            );
        }

        // Remove old places not in the 140-place list (provided no collaborator/commission references them)
        self::whereNotIn('slug', $validSlugs)
            ->whereDoesntHave('collaborator')
            ->delete();
    }

    /**
     * 140 Kerala constituencies/places across all 14 districts with coordinates.
     *
     * @return array<int, array{district: string, name: string, lat: float, lng: float}>
     */
    public static function defaultAreasData(): array
    {
        return [
            // 1. Kasaragod (5)
            ['district' => 'Kasaragod', 'name' => 'Manjeshwar', 'lat' => 12.7128, 'lng' => 74.8886],
            ['district' => 'Kasaragod', 'name' => 'Kasaragod', 'lat' => 12.4996, 'lng' => 74.9869],
            ['district' => 'Kasaragod', 'name' => 'Udma', 'lat' => 12.4357, 'lng' => 75.0258],
            ['district' => 'Kasaragod', 'name' => 'Kanhangad', 'lat' => 12.3133, 'lng' => 75.0910],
            ['district' => 'Kasaragod', 'name' => 'Trikaripur', 'lat' => 12.1422, 'lng' => 75.1636],

            // 2. Kannur (11)
            ['district' => 'Kannur', 'name' => 'Payyannur', 'lat' => 12.1041, 'lng' => 75.2071],
            ['district' => 'Kannur', 'name' => 'Kalliasseri', 'lat' => 11.9647, 'lng' => 75.3422],
            ['district' => 'Kannur', 'name' => 'Taliparamba', 'lat' => 12.0405, 'lng' => 75.3612],
            ['district' => 'Kannur', 'name' => 'Irikkur', 'lat' => 11.9956, 'lng' => 75.5539],
            ['district' => 'Kannur', 'name' => 'Azhikode', 'lat' => 11.9125, 'lng' => 75.3442],
            ['district' => 'Kannur', 'name' => 'Kannur', 'lat' => 11.8745, 'lng' => 75.3704],
            ['district' => 'Kannur', 'name' => 'Dharmadam', 'lat' => 11.7785, 'lng' => 75.4628],
            ['district' => 'Kannur', 'name' => 'Thalassery', 'lat' => 11.7491, 'lng' => 75.4890],
            ['district' => 'Kannur', 'name' => 'Kuthuparamba', 'lat' => 11.8315, 'lng' => 75.5653],
            ['district' => 'Kannur', 'name' => 'Mattanur', 'lat' => 11.9301, 'lng' => 75.5681],
            ['district' => 'Kannur', 'name' => 'Peravoor', 'lat' => 11.8942, 'lng' => 75.7361],

            // 3. Wayanad (3)
            ['district' => 'Wayanad', 'name' => 'Mananthavady', 'lat' => 11.8014, 'lng' => 76.0044],
            ['district' => 'Wayanad', 'name' => 'Sulthanbathery', 'lat' => 11.6629, 'lng' => 76.2571],
            ['district' => 'Wayanad', 'name' => 'Kalpetta', 'lat' => 11.6103, 'lng' => 76.0828],

            // 4. Kozhikode (13)
            ['district' => 'Kozhikode', 'name' => 'Vadakara', 'lat' => 11.6085, 'lng' => 75.5917],
            ['district' => 'Kozhikode', 'name' => 'Kuttiadi', 'lat' => 11.6531, 'lng' => 75.7544],
            ['district' => 'Kozhikode', 'name' => 'Nadapuram', 'lat' => 11.6852, 'lng' => 75.6612],
            ['district' => 'Kozhikode', 'name' => 'Quilandy', 'lat' => 11.4426, 'lng' => 75.6976],
            ['district' => 'Kozhikode', 'name' => 'Perambra', 'lat' => 11.5597, 'lng' => 75.7592],
            ['district' => 'Kozhikode', 'name' => 'Balusseri', 'lat' => 11.4480, 'lng' => 75.8256],
            ['district' => 'Kozhikode', 'name' => 'Elathur', 'lat' => 11.3358, 'lng' => 75.7410],
            ['district' => 'Kozhikode', 'name' => 'Kozhikode North', 'lat' => 11.2740, 'lng' => 75.7804],
            ['district' => 'Kozhikode', 'name' => 'Kozhikode South', 'lat' => 11.2420, 'lng' => 75.7804],
            ['district' => 'Kozhikode', 'name' => 'Beypore', 'lat' => 11.1725, 'lng' => 75.8058],
            ['district' => 'Kozhikode', 'name' => 'Kunnamangalam', 'lat' => 11.3050, 'lng' => 75.8767],
            ['district' => 'Kozhikode', 'name' => 'Koduvally', 'lat' => 11.3569, 'lng' => 75.9125],
            ['district' => 'Kozhikode', 'name' => 'Thiruvambadi', 'lat' => 11.3742, 'lng' => 75.9942],

            // 5. Malappuram (16)
            ['district' => 'Malappuram', 'name' => 'Kondotty', 'lat' => 11.1457, 'lng' => 75.9647],
            ['district' => 'Malappuram', 'name' => 'Ernad', 'lat' => 11.1750, 'lng' => 76.0850],
            ['district' => 'Malappuram', 'name' => 'Nilambur', 'lat' => 11.2793, 'lng' => 76.2249],
            ['district' => 'Malappuram', 'name' => 'Wandoor', 'lat' => 11.1950, 'lng' => 76.2367],
            ['district' => 'Malappuram', 'name' => 'Manjeri', 'lat' => 11.1202, 'lng' => 76.1197],
            ['district' => 'Malappuram', 'name' => 'Perinthalmanna', 'lat' => 10.9760, 'lng' => 76.2275],
            ['district' => 'Malappuram', 'name' => 'Mankada', 'lat' => 11.0186, 'lng' => 76.1617],
            ['district' => 'Malappuram', 'name' => 'Malappuram', 'lat' => 11.0510, 'lng' => 76.0711],
            ['district' => 'Malappuram', 'name' => 'Vengara', 'lat' => 11.0514, 'lng' => 75.9781],
            ['district' => 'Malappuram', 'name' => 'Vallikunnu', 'lat' => 11.1230, 'lng' => 75.8450],
            ['district' => 'Malappuram', 'name' => 'Tirurangadi', 'lat' => 11.0398, 'lng' => 75.9325],
            ['district' => 'Malappuram', 'name' => 'Tanur', 'lat' => 10.9746, 'lng' => 75.8758],
            ['district' => 'Malappuram', 'name' => 'Tirur', 'lat' => 10.9167, 'lng' => 75.9245],
            ['district' => 'Malappuram', 'name' => 'Kottakkal', 'lat' => 11.0009, 'lng' => 76.0046],
            ['district' => 'Malappuram', 'name' => 'Thavanur', 'lat' => 10.8550, 'lng' => 75.9833],
            ['district' => 'Malappuram', 'name' => 'Ponnani', 'lat' => 10.7677, 'lng' => 75.9252],

            // 6. Palakkad (12)
            ['district' => 'Palakkad', 'name' => 'Thrithala', 'lat' => 10.8070, 'lng' => 76.1210],
            ['district' => 'Palakkad', 'name' => 'Pattambi', 'lat' => 10.8065, 'lng' => 76.1904],
            ['district' => 'Palakkad', 'name' => 'Shornur', 'lat' => 10.7615, 'lng' => 76.2712],
            ['district' => 'Palakkad', 'name' => 'Ottappalam', 'lat' => 10.7717, 'lng' => 76.3770],
            ['district' => 'Palakkad', 'name' => 'Kongad', 'lat' => 10.8658, 'lng' => 76.5081],
            ['district' => 'Palakkad', 'name' => 'Mannarkkad', 'lat' => 10.9927, 'lng' => 76.4631],
            ['district' => 'Palakkad', 'name' => 'Malampuzha', 'lat' => 10.8306, 'lng' => 76.6836],
            ['district' => 'Palakkad', 'name' => 'Palakkad', 'lat' => 10.7867, 'lng' => 76.6548],
            ['district' => 'Palakkad', 'name' => 'Tarur', 'lat' => 10.6950, 'lng' => 76.4730],
            ['district' => 'Palakkad', 'name' => 'Chittur', 'lat' => 10.6996, 'lng' => 76.7438],
            ['district' => 'Palakkad', 'name' => 'Nemmara', 'lat' => 10.5917, 'lng' => 76.5917],
            ['district' => 'Palakkad', 'name' => 'Alathur', 'lat' => 10.6422, 'lng' => 76.5444],

            // 7. Thrissur (13)
            ['district' => 'Thrissur', 'name' => 'Chelakkara', 'lat' => 10.6958, 'lng' => 76.3422],
            ['district' => 'Thrissur', 'name' => 'Kunnamkulam', 'lat' => 10.6484, 'lng' => 76.0715],
            ['district' => 'Thrissur', 'name' => 'Guruvayoor', 'lat' => 10.5940, 'lng' => 76.0369],
            ['district' => 'Thrissur', 'name' => 'Manalur', 'lat' => 10.5142, 'lng' => 76.1156],
            ['district' => 'Thrissur', 'name' => 'Wadakkanchery', 'lat' => 10.6634, 'lng' => 76.2450],
            ['district' => 'Thrissur', 'name' => 'Ollur', 'lat' => 10.4783, 'lng' => 76.2414],
            ['district' => 'Thrissur', 'name' => 'Thrissur', 'lat' => 10.5276, 'lng' => 76.2144],
            ['district' => 'Thrissur', 'name' => 'Nattika', 'lat' => 10.4200, 'lng' => 76.1050],
            ['district' => 'Thrissur', 'name' => 'Kaipamangalam', 'lat' => 10.3350, 'lng' => 76.1350],
            ['district' => 'Thrissur', 'name' => 'Irinjalakuda', 'lat' => 10.3456, 'lng' => 76.2143],
            ['district' => 'Thrissur', 'name' => 'Pudukkad', 'lat' => 10.4214, 'lng' => 76.2767],
            ['district' => 'Thrissur', 'name' => 'Chalakudy', 'lat' => 10.3071, 'lng' => 76.3340],
            ['district' => 'Thrissur', 'name' => 'Kodungallur', 'lat' => 10.2273, 'lng' => 76.1972],

            // 8. Ernakulam (14)
            ['district' => 'Ernakulam', 'name' => 'Perumbavoor', 'lat' => 10.1151, 'lng' => 76.4770],
            ['district' => 'Ernakulam', 'name' => 'Angamaly', 'lat' => 10.1960, 'lng' => 76.3860],
            ['district' => 'Ernakulam', 'name' => 'Aluva', 'lat' => 10.1004, 'lng' => 76.3570],
            ['district' => 'Ernakulam', 'name' => 'Kalamassery', 'lat' => 10.0531, 'lng' => 76.3220],
            ['district' => 'Ernakulam', 'name' => 'Paravur', 'lat' => 10.1446, 'lng' => 76.2273],
            ['district' => 'Ernakulam', 'name' => 'Vypeen', 'lat' => 10.0410, 'lng' => 76.2180],
            ['district' => 'Ernakulam', 'name' => 'Kochi', 'lat' => 9.9312, 'lng' => 76.2673],
            ['district' => 'Ernakulam', 'name' => 'Thripunithura', 'lat' => 9.9486, 'lng' => 76.3468],
            ['district' => 'Ernakulam', 'name' => 'Ernakulam', 'lat' => 9.9816, 'lng' => 76.2999],
            ['district' => 'Ernakulam', 'name' => 'Thrikkakara', 'lat' => 10.0258, 'lng' => 76.3422],
            ['district' => 'Ernakulam', 'name' => 'Kunnathunad', 'lat' => 10.0147, 'lng' => 76.4306],
            ['district' => 'Ernakulam', 'name' => 'Piravom', 'lat' => 9.8732, 'lng' => 76.4912],
            ['district' => 'Ernakulam', 'name' => 'Muvattupuzha', 'lat' => 9.9894, 'lng' => 76.5790],
            ['district' => 'Ernakulam', 'name' => 'Kothamangalam', 'lat' => 10.0604, 'lng' => 76.6288],

            // 9. Idukki (5)
            ['district' => 'Idukki', 'name' => 'Devikulam', 'lat' => 10.0630, 'lng' => 77.1040],
            ['district' => 'Idukki', 'name' => 'Udumbanchola', 'lat' => 9.8980, 'lng' => 77.1620],
            ['district' => 'Idukki', 'name' => 'Thodupuzha', 'lat' => 9.8959, 'lng' => 76.7184],
            ['district' => 'Idukki', 'name' => 'Idukki', 'lat' => 9.8498, 'lng' => 76.9682],
            ['district' => 'Idukki', 'name' => 'Peerumade', 'lat' => 9.5744, 'lng' => 76.9936],

            // 10. Kottayam (9)
            ['district' => 'Kottayam', 'name' => 'Pala', 'lat' => 9.7137, 'lng' => 76.6820],
            ['district' => 'Kottayam', 'name' => 'Kaduthuruthy', 'lat' => 9.7667, 'lng' => 76.4900],
            ['district' => 'Kottayam', 'name' => 'Vaikom', 'lat' => 9.7495, 'lng' => 76.3958],
            ['district' => 'Kottayam', 'name' => 'Ettumanoor', 'lat' => 9.6708, 'lng' => 76.5612],
            ['district' => 'Kottayam', 'name' => 'Kottayam', 'lat' => 9.5916, 'lng' => 76.5222],
            ['district' => 'Kottayam', 'name' => 'Puthuppally', 'lat' => 9.5639, 'lng' => 76.5736],
            ['district' => 'Kottayam', 'name' => 'Changanassery', 'lat' => 9.4426, 'lng' => 76.5364],
            ['district' => 'Kottayam', 'name' => 'Kanjirappally', 'lat' => 9.5572, 'lng' => 76.7894],
            ['district' => 'Kottayam', 'name' => 'Poonjar', 'lat' => 9.6725, 'lng' => 76.8256],

            // 11. Alappuzha (9)
            ['district' => 'Alappuzha', 'name' => 'Aroor', 'lat' => 9.8742, 'lng' => 76.3056],
            ['district' => 'Alappuzha', 'name' => 'Cherthala', 'lat' => 9.6838, 'lng' => 76.3360],
            ['district' => 'Alappuzha', 'name' => 'Alappuzha', 'lat' => 9.4981, 'lng' => 76.3388],
            ['district' => 'Alappuzha', 'name' => 'Ambalappuzha', 'lat' => 9.3833, 'lng' => 76.3667],
            ['district' => 'Alappuzha', 'name' => 'Kuttanad', 'lat' => 9.4420, 'lng' => 76.4320],
            ['district' => 'Alappuzha', 'name' => 'Haripad', 'lat' => 9.2804, 'lng' => 76.4557],
            ['district' => 'Alappuzha', 'name' => 'Kayamkulam', 'lat' => 9.1758, 'lng' => 76.5008],
            ['district' => 'Alappuzha', 'name' => 'Mavelikkara', 'lat' => 9.2471, 'lng' => 76.5553],
            ['district' => 'Alappuzha', 'name' => 'Chengannur', 'lat' => 9.3183, 'lng' => 76.6126],

            // 12. Pathanamthitta (5)
            ['district' => 'Pathanamthitta', 'name' => 'Thiruvalla', 'lat' => 9.3834, 'lng' => 76.5740],
            ['district' => 'Pathanamthitta', 'name' => 'Ranni', 'lat' => 9.3850, 'lng' => 76.7867],
            ['district' => 'Pathanamthitta', 'name' => 'Aranmula', 'lat' => 9.3278, 'lng' => 76.6872],
            ['district' => 'Pathanamthitta', 'name' => 'Konni', 'lat' => 9.2300, 'lng' => 76.8478],
            ['district' => 'Pathanamthitta', 'name' => 'Adoor', 'lat' => 9.1528, 'lng' => 76.7356],

            // 13. Kollam (11)
            ['district' => 'Kollam', 'name' => 'Karunagappally', 'lat' => 9.0558, 'lng' => 76.5357],
            ['district' => 'Kollam', 'name' => 'Chavara', 'lat' => 8.9906, 'lng' => 76.5394],
            ['district' => 'Kollam', 'name' => 'Kunnathur', 'lat' => 9.0642, 'lng' => 76.6472],
            ['district' => 'Kollam', 'name' => 'Kottarakkara', 'lat' => 9.0005, 'lng' => 76.7747],
            ['district' => 'Kollam', 'name' => 'Pathanapuram', 'lat' => 9.0931, 'lng' => 76.8578],
            ['district' => 'Kollam', 'name' => 'Punalur', 'lat' => 9.0167, 'lng' => 76.9333],
            ['district' => 'Kollam', 'name' => 'Chadayamangalam', 'lat' => 8.8761, 'lng' => 76.8669],
            ['district' => 'Kollam', 'name' => 'Kundara', 'lat' => 8.9589, 'lng' => 76.6786],
            ['district' => 'Kollam', 'name' => 'Kollam', 'lat' => 8.8932, 'lng' => 76.6141],
            ['district' => 'Kollam', 'name' => 'Eravipuram', 'lat' => 8.8569, 'lng' => 76.6258],
            ['district' => 'Kollam', 'name' => 'Chathannoor', 'lat' => 8.8617, 'lng' => 76.7236],

            // 14. Thiruvananthapuram (14)
            ['district' => 'Thiruvananthapuram', 'name' => 'Varkala', 'lat' => 8.7379, 'lng' => 76.7163],
            ['district' => 'Thiruvananthapuram', 'name' => 'Attingal', 'lat' => 8.6956, 'lng' => 76.8152],
            ['district' => 'Thiruvananthapuram', 'name' => 'Chirayinkeezhu', 'lat' => 8.6656, 'lng' => 76.7917],
            ['district' => 'Thiruvananthapuram', 'name' => 'Nedumangad', 'lat' => 8.6028, 'lng' => 77.0017],
            ['district' => 'Thiruvananthapuram', 'name' => 'Vamanapuram', 'lat' => 8.7167, 'lng' => 76.9000],
            ['district' => 'Thiruvananthapuram', 'name' => 'Kazhakoottam', 'lat' => 8.5678, 'lng' => 76.8731],
            ['district' => 'Thiruvananthapuram', 'name' => 'Vattiyoorkavu', 'lat' => 8.5322, 'lng' => 76.9933],
            ['district' => 'Thiruvananthapuram', 'name' => 'Thiruvananthapuram', 'lat' => 8.5241, 'lng' => 76.9366],
            ['district' => 'Thiruvananthapuram', 'name' => 'Nemom', 'lat' => 8.4586, 'lng' => 76.9897],
            ['district' => 'Thiruvananthapuram', 'name' => 'Aruvikkara', 'lat' => 8.5672, 'lng' => 77.0378],
            ['district' => 'Thiruvananthapuram', 'name' => 'Parassala', 'lat' => 8.3347, 'lng' => 77.1517],
            ['district' => 'Thiruvananthapuram', 'name' => 'Kattakkada', 'lat' => 8.5028, 'lng' => 77.0811],
            ['district' => 'Thiruvananthapuram', 'name' => 'Kovalam', 'lat' => 8.4004, 'lng' => 76.9787],
            ['district' => 'Thiruvananthapuram', 'name' => 'Neyyattinkara', 'lat' => 8.4000, 'lng' => 77.0833],
        ];
    }
}

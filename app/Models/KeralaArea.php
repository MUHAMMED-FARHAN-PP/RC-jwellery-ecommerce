<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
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
     * @return \Illuminate\Support\Collection<int, Collaborator>
     */
    public static function findNearestCollaborators(float $lat, float $lng, ?int $limit = null): \Illuminate\Support\Collection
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
     * Ensure all 87 Kerala areas across 14 districts are seeded.
     */
    public static function ensureSeeded(): void
    {
        if (self::count() >= 87) {
            return;
        }

        foreach (self::defaultAreasData() as $row) {
            $slug = Str::slug($row['district'] . '-' . $row['name']);
            self::firstOrCreate(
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
    }

    /**
     * 87 Kerala municipalities across all 14 districts with coordinates.
     *
     * @return array<int, array{district: string, name: string, lat: float, lng: float}>
     */
    public static function defaultAreasData(): array
    {
        return [
            // 1. Thiruvananthapuram (4)
            ['district' => 'Thiruvananthapuram', 'name' => 'Attingal', 'lat' => 8.6956, 'lng' => 76.8152],
            ['district' => 'Thiruvananthapuram', 'name' => 'Nedumangad', 'lat' => 8.6028, 'lng' => 77.0017],
            ['district' => 'Thiruvananthapuram', 'name' => 'Neyyattinkara', 'lat' => 8.4000, 'lng' => 77.0833],
            ['district' => 'Thiruvananthapuram', 'name' => 'Varkala', 'lat' => 8.7379, 'lng' => 76.7163],
            // 2. Kollam (4)
            ['district' => 'Kollam', 'name' => 'Karunagappally', 'lat' => 9.0558, 'lng' => 76.5357],
            ['district' => 'Kollam', 'name' => 'Kottarakara', 'lat' => 9.0005, 'lng' => 76.7747],
            ['district' => 'Kollam', 'name' => 'Paravur', 'lat' => 8.8126, 'lng' => 76.6634],
            ['district' => 'Kollam', 'name' => 'Punalur', 'lat' => 9.0167, 'lng' => 76.9333],
            // 3. Pathanamthitta (4)
            ['district' => 'Pathanamthitta', 'name' => 'Adoor', 'lat' => 9.1528, 'lng' => 76.7356],
            ['district' => 'Pathanamthitta', 'name' => 'Pandalam', 'lat' => 9.2250, 'lng' => 76.6780],
            ['district' => 'Pathanamthitta', 'name' => 'Pathanamthitta', 'lat' => 9.2648, 'lng' => 76.7870],
            ['district' => 'Pathanamthitta', 'name' => 'Thiruvalla', 'lat' => 9.3834, 'lng' => 76.5740],
            // 4. Alappuzha (6)
            ['district' => 'Alappuzha', 'name' => 'Alappuzha', 'lat' => 9.4981, 'lng' => 76.3388],
            ['district' => 'Alappuzha', 'name' => 'Chengannur', 'lat' => 9.3183, 'lng' => 76.6126],
            ['district' => 'Alappuzha', 'name' => 'Cherthala', 'lat' => 9.6838, 'lng' => 76.3360],
            ['district' => 'Alappuzha', 'name' => 'Haripad', 'lat' => 9.2804, 'lng' => 76.4557],
            ['district' => 'Alappuzha', 'name' => 'Kayamkulam', 'lat' => 9.1758, 'lng' => 76.5008],
            ['district' => 'Alappuzha', 'name' => 'Mavelikkara', 'lat' => 9.2471, 'lng' => 76.5553],
            // 5. Kottayam (6)
            ['district' => 'Kottayam', 'name' => 'Changanassery', 'lat' => 9.4426, 'lng' => 76.5364],
            ['district' => 'Kottayam', 'name' => 'Erattupetta', 'lat' => 9.6865, 'lng' => 76.7745],
            ['district' => 'Kottayam', 'name' => 'Ettumanoor', 'lat' => 9.6708, 'lng' => 76.5612],
            ['district' => 'Kottayam', 'name' => 'Kottayam', 'lat' => 9.5916, 'lng' => 76.5222],
            ['district' => 'Kottayam', 'name' => 'Palai', 'lat' => 9.7137, 'lng' => 76.6820],
            ['district' => 'Kottayam', 'name' => 'Vaikom', 'lat' => 9.7495, 'lng' => 76.3958],
            // 6. Idukki (2)
            ['district' => 'Idukki', 'name' => 'Thodupuzha', 'lat' => 9.8959, 'lng' => 76.7184],
            ['district' => 'Idukki', 'name' => 'Kattappana', 'lat' => 9.7568, 'lng' => 77.1168],
            // 7. Ernakulam (13)
            ['district' => 'Ernakulam', 'name' => 'Aluva', 'lat' => 10.1004, 'lng' => 76.3570],
            ['district' => 'Ernakulam', 'name' => 'Angamaly', 'lat' => 10.1960, 'lng' => 76.3860],
            ['district' => 'Ernakulam', 'name' => 'Eloor', 'lat' => 10.0725, 'lng' => 76.3001],
            ['district' => 'Ernakulam', 'name' => 'Kalamassery', 'lat' => 10.0531, 'lng' => 76.3220],
            ['district' => 'Ernakulam', 'name' => 'Koothattukulam', 'lat' => 9.8632, 'lng' => 76.5973],
            ['district' => 'Ernakulam', 'name' => 'Kothamangalam', 'lat' => 10.0604, 'lng' => 76.6288],
            ['district' => 'Ernakulam', 'name' => 'Maradu', 'lat' => 9.9403, 'lng' => 76.3210],
            ['district' => 'Ernakulam', 'name' => 'Muvattupuzha', 'lat' => 9.9894, 'lng' => 76.5790],
            ['district' => 'Ernakulam', 'name' => 'North Paravur', 'lat' => 10.1446, 'lng' => 76.2273],
            ['district' => 'Ernakulam', 'name' => 'Perumbavoor', 'lat' => 10.1151, 'lng' => 76.4770],
            ['district' => 'Ernakulam', 'name' => 'Piravom', 'lat' => 9.8732, 'lng' => 76.4912],
            ['district' => 'Ernakulam', 'name' => 'Thrikkakara', 'lat' => 10.0258, 'lng' => 76.3422],
            ['district' => 'Ernakulam', 'name' => 'Thrippunithura', 'lat' => 9.9486, 'lng' => 76.3468],
            // 8. Thrissur (7)
            ['district' => 'Thrissur', 'name' => 'Chalakudy', 'lat' => 10.3071, 'lng' => 76.3340],
            ['district' => 'Thrissur', 'name' => 'Chavakkad', 'lat' => 10.5784, 'lng' => 76.0209],
            ['district' => 'Thrissur', 'name' => 'Guruvayoor', 'lat' => 10.5940, 'lng' => 76.0369],
            ['district' => 'Thrissur', 'name' => 'Irinjalakuda', 'lat' => 10.3456, 'lng' => 76.2143],
            ['district' => 'Thrissur', 'name' => 'Kodungallur', 'lat' => 10.2273, 'lng' => 76.1972],
            ['district' => 'Thrissur', 'name' => 'Kunnamkulam', 'lat' => 10.6484, 'lng' => 76.0715],
            ['district' => 'Thrissur', 'name' => 'Wadakanchery', 'lat' => 10.6634, 'lng' => 76.2450],
            // 9. Palakkad (7)
            ['district' => 'Palakkad', 'name' => 'Cherpulassery', 'lat' => 10.8780, 'lng' => 76.3100],
            ['district' => 'Palakkad', 'name' => 'Chittur-Thathamangalam', 'lat' => 10.6996, 'lng' => 76.7438],
            ['district' => 'Palakkad', 'name' => 'Mannarkkad', 'lat' => 10.9927, 'lng' => 76.4631],
            ['district' => 'Palakkad', 'name' => 'Ottappalam', 'lat' => 10.7717, 'lng' => 76.3770],
            ['district' => 'Palakkad', 'name' => 'Palakkad', 'lat' => 10.7867, 'lng' => 76.6548],
            ['district' => 'Palakkad', 'name' => 'Pattambi', 'lat' => 10.8065, 'lng' => 76.1904],
            ['district' => 'Palakkad', 'name' => 'Shoranur', 'lat' => 10.7615, 'lng' => 76.2712],
            // 10. Malappuram (12)
            ['district' => 'Malappuram', 'name' => 'Kondotty', 'lat' => 11.1457, 'lng' => 75.9647],
            ['district' => 'Malappuram', 'name' => 'Kottakkal', 'lat' => 11.0009, 'lng' => 76.0046],
            ['district' => 'Malappuram', 'name' => 'Malappuram', 'lat' => 11.0510, 'lng' => 76.0711],
            ['district' => 'Malappuram', 'name' => 'Manjeri', 'lat' => 11.1202, 'lng' => 76.1197],
            ['district' => 'Malappuram', 'name' => 'Nilambur', 'lat' => 11.2793, 'lng' => 76.2249],
            ['district' => 'Malappuram', 'name' => 'Parappanangadi', 'lat' => 11.0537, 'lng' => 75.8562],
            ['district' => 'Malappuram', 'name' => 'Perinthalmanna', 'lat' => 10.9760, 'lng' => 76.2275],
            ['district' => 'Malappuram', 'name' => 'Ponnani', 'lat' => 10.7677, 'lng' => 75.9252],
            ['district' => 'Malappuram', 'name' => 'Tanur', 'lat' => 10.9746, 'lng' => 75.8758],
            ['district' => 'Malappuram', 'name' => 'Tirur', 'lat' => 10.9167, 'lng' => 75.9245],
            ['district' => 'Malappuram', 'name' => 'Tirurangadi', 'lat' => 11.0398, 'lng' => 75.9325],
            ['district' => 'Malappuram', 'name' => 'Valanchery', 'lat' => 10.8886, 'lng' => 76.0725],
            // 11. Kozhikode (7)
            ['district' => 'Kozhikode', 'name' => 'Feroke', 'lat' => 11.1743, 'lng' => 75.8390],
            ['district' => 'Kozhikode', 'name' => 'Koduvally', 'lat' => 11.3569, 'lng' => 75.9125],
            ['district' => 'Kozhikode', 'name' => 'Koyilandy', 'lat' => 11.4426, 'lng' => 75.6976],
            ['district' => 'Kozhikode', 'name' => 'Mukkam', 'lat' => 11.3210, 'lng' => 75.9958],
            ['district' => 'Kozhikode', 'name' => 'Payyoli', 'lat' => 11.5193, 'lng' => 75.6226],
            ['district' => 'Kozhikode', 'name' => 'Ramanattukara', 'lat' => 11.1829, 'lng' => 75.8691],
            ['district' => 'Kozhikode', 'name' => 'Vadakara (Vatakara)', 'lat' => 11.6085, 'lng' => 75.5917],
            // 12. Wayanad (3)
            ['district' => 'Wayanad', 'name' => 'Kalpetta', 'lat' => 11.6103, 'lng' => 76.0828],
            ['district' => 'Wayanad', 'name' => 'Mananthavady', 'lat' => 11.8014, 'lng' => 76.0044],
            ['district' => 'Wayanad', 'name' => 'Sulthan Bathery', 'lat' => 11.6629, 'lng' => 76.2571],
            // 13. Kannur (9)
            ['district' => 'Kannur', 'name' => 'Anthoor', 'lat' => 11.9825, 'lng' => 75.3742],
            ['district' => 'Kannur', 'name' => 'Iritty', 'lat' => 11.9810, 'lng' => 75.6761],
            ['district' => 'Kannur', 'name' => 'Koothuparamba', 'lat' => 11.8315, 'lng' => 75.5653],
            ['district' => 'Kannur', 'name' => 'Mattannur', 'lat' => 11.9301, 'lng' => 75.5681],
            ['district' => 'Kannur', 'name' => 'Panoor', 'lat' => 11.7580, 'lng' => 75.5736],
            ['district' => 'Kannur', 'name' => 'Payyannur', 'lat' => 12.1041, 'lng' => 75.2071],
            ['district' => 'Kannur', 'name' => 'Sreekandapuram', 'lat' => 12.0434, 'lng' => 75.5150],
            ['district' => 'Kannur', 'name' => 'Taliparamba', 'lat' => 12.0405, 'lng' => 75.3612],
            ['district' => 'Kannur', 'name' => 'Thalassery', 'lat' => 11.7491, 'lng' => 75.4890],
            // 14. Kasaragod (3)
            ['district' => 'Kasaragod', 'name' => 'Kanhangad', 'lat' => 12.3133, 'lng' => 75.0910],
            ['district' => 'Kasaragod', 'name' => 'Kasaragod', 'lat' => 12.4996, 'lng' => 74.9869],
            ['district' => 'Kasaragod', 'name' => 'Nileshwar', 'lat' => 12.2572, 'lng' => 75.1341],
        ];
    }
}

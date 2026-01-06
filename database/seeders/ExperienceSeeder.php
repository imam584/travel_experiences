<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Experience;

class ExperienceSeeder extends Seeder
{
    public function run(): void
    {
        $experiences = [
            // 1-10
            [
                'title' => 'Wisata Bandung',
                'location' => 'Bandung, Jawa Barat',
                'description' => 'Menikmati keindahan kota Bandung dengan udara sejuk dan pemandangan gunung yang indah. Kota kembang ini menawarkan berbagai destinasi menarik mulai dari wisata alam, kuliner, hingga belanja. Jangan lewatkan kawah putih, tangkuban perahu, dan factory outlet yang terkenal.',
                'image' => 'bandung.jpg'
            ],
            [
                'title' => 'Gunung Bromo',
                'location' => 'Probolinggo, Jawa Timur',
                'description' => 'Sunrise terbaik di Indonesia dengan pemandangan kaldera yang menakjubkan. Pengalaman melihat matahari terbit dari puncak Bromo adalah momen yang tak terlupakan. Lautan pasir dan savana yang eksotis menambah keindahan destinasi ini.',
                'image' => 'bromo.jpg'
            ],
            [
                'title' => 'Candi Borobudur',
                'location' => 'Magelang, Jawa Tengah',
                'description' => 'Candi Buddha terbesar di dunia yang megah dan penuh sejarah. Sunrise di Borobudur memberikan pengalaman spiritual yang mendalam. Relief-relief di dinding candi menceritakan kisah perjalanan Buddha yang menarik untuk dipelajari.',
                'image' => 'jogja.jpg'
            ],
            [
                'title' => 'Raja Ampat',
                'location' => 'Papua Barat',
                'description' => 'Surga bawah laut dengan keanekaragaman hayati terbaik di dunia. Destinasi impian para penyelam dengan pemandangan yang spektakuler. Terumbu karang yang masih perawan dan ribuan spesies ikan membuat diving di sini tak terlupakan.',
                'image' => 'rajaampat.jpg'
            ],
            [
                'title' => 'Pantai Kuta Bali',
                'location' => 'Badung, Bali',
                'description' => 'Pantai ikonik di Bali dengan sunset yang menawan dan ombak yang cocok untuk surfing. Tempat favorit wisatawan lokal maupun mancanegara. Suasana pantai yang ramai dengan berbagai aktivitas menarik membuat Kuta tidak pernah sepi pengunjung.',
                'image' => 'sunset.jpg'
            ],
            [
                'title' => 'Danau Toba',
                'location' => 'Sumatera Utara',
                'description' => 'Danau vulkanik terbesar di Indonesia dengan Pulau Samosir di tengahnya. Pemandangan alam yang memukau dengan budaya Batak yang kental. Menikmati ikan mas bakar sambil melihat hamparan danau adalah pengalaman yang sempurna.',
                'image' => 'tambora.jpg'
            ],
            [
                'title' => 'Gili Trawangan',
                'location' => 'Lombok, NTB',
                'description' => 'Pulau kecil dengan pantai berpasir putih dan air laut yang jernih. Sempurna untuk snorkeling, diving, dan menikmati sunset yang romantis. Tidak ada kendaraan bermotor di pulau ini, hanya cidomo dan sepeda yang ramah lingkungan.',
                'image' => 'lomboksembalun.jpg'
            ],
            [
                'title' => 'Kawah Ijen',
                'location' => 'Banyuwangi, Jawa Timur',
                'description' => 'Blue fire yang menakjubkan dan danau kawah berwarna turquoise. Pendakian malam yang menantang dengan pemandangan luar biasa. Fenomena api biru yang hanya ada di dua tempat di dunia membuat Ijen sangat istimewa.',
                'image' => 'bromo.jpg'
            ],
            [
                'title' => 'Labuan Bajo',
                'location' => 'Manggarai Barat, NTT',
                'description' => 'Gerbang menuju Pulau Komodo dengan pemandangan laut yang spektakuler. Destinasi diving dan snorkeling kelas dunia. Island hopping ke pulau-pulau eksotis dan bertemu komodo di habitat aslinya adalah pengalaman yang luar biasa.',
                'image' => 'rajaampat.jpg'
            ],
            [
                'title' => 'Nusa Penida',
                'location' => 'Klungkung, Bali',
                'description' => 'Pulau dengan tebing-tebing dramatis dan pantai tersembunyi yang indah. Kelingking Beach dengan formasi tebing berbentuk T-Rex adalah spot foto favorit. Crystal Bay menawarkan diving dengan manta ray yang menakjubkan.',
                'image' => 'sunset.jpg'
            ],

            // 11-20
            [
                'title' => 'Gunung Rinjani',
                'location' => 'Lombok, NTB',
                'description' => 'Gunung tertinggi kedua di Indonesia dengan danau Segara Anak di kawahnya. Pendakian yang menantang dengan pemandangan yang sangat memuaskan. Sunrise dari puncak Rinjani adalah salah satu yang terbaik di Indonesia.',
                'image' => 'lomboksembalun.jpg'
            ],
            [
                'title' => 'Taman Nasional Komodo',
                'location' => 'Nusa Tenggara Timur',
                'description' => 'Habitat asli komodo, kadal terbesar di dunia. Trekking melihat komodo di alam liar adalah pengalaman yang mendebarkan. Pantai pink dan underwater yang indah menjadi bonus dari kunjungan ke taman nasional ini.',
                'image' => 'rajaampat.jpg'
            ],
            [
                'title' => 'Tanah Lot',
                'location' => 'Tabanan, Bali',
                'description' => 'Pura di atas batu karang dengan sunset yang memukau. Salah satu ikon wisata Bali yang wajib dikunjungi. Legenda ular laut yang menjaga pura menambah misteri tempat ini.',
                'image' => 'sunset.jpg'
            ],
            [
                'title' => 'Ubud Bali',
                'location' => 'Gianyar, Bali',
                'description' => 'Pusat seni dan budaya Bali dengan sawah terasering yang hijau. Monkey Forest, pasar seni, dan berbagai galeri membuat Ubud sangat menarik. Suasana yang tenang cocok untuk yoga dan meditasi.',
                'image' => 'sunset.jpg'
            ],
            [
                'title' => 'Bunaken',
                'location' => 'Manado, Sulawesi Utara',
                'description' => 'Surga diving dengan dinding karang vertikal yang menakjubkan. Visibility yang sangat baik dan keanekaragaman biota laut yang luar biasa. Bertemu penyu dan berbagai jenis ikan karang adalah hal biasa di sini.',
                'image' => 'rajaampat.jpg'
            ],
            [
                'title' => 'Danau Kelimutu',
                'location' => 'Ende, NTT',
                'description' => 'Tiga danau kawah dengan warna berbeda yang unik dan misterius. Warna danau bisa berubah-ubah tergantung aktivitas vulkanik. Sunrise di Kelimutu memberikan pengalaman yang sangat berkesan.',
                'image' => 'jogja.jpg'
            ],
            [
                'title' => 'Dieng Plateau',
                'location' => 'Wonosobo, Jawa Tengah',
                'description' => 'Dataran tinggi dengan candi-candi kuno dan kawah-kawah vulkanik. Telaga Warna yang berubah warna dan golden sunrise adalah daya tarik utama. Udara yang sangat dingin membuat Dieng istimewa.',
                'image' => 'bromo.jpg'
            ],
            [
                'title' => 'Wakatobi',
                'location' => 'Sulawesi Tenggara',
                'description' => 'Kepulauan dengan terumbu karang terbaik di dunia. Destinasi diving premium dengan visibility hingga 40 meter. Keanekaragaman hayati laut yang luar biasa membuat Wakatobi surganya penyelam.',
                'image' => 'rajaampat.jpg'
            ],
            [
                'title' => 'Candi Prambanan',
                'location' => 'Sleman, Yogyakarta',
                'description' => 'Kompleks candi Hindu terbesar di Indonesia yang megah. Relief Ramayana yang indah menghiasi dinding candi. Pertunjukan Ramayana Ballet dengan latar candi menambah pengalaman budaya yang tak terlupakan.',
                'image' => 'jogja.jpg'
            ],
            [
                'title' => 'Malioboro',
                'location' => 'Yogyakarta',
                'description' => 'Jantung kota Yogyakarta dengan pusat perbelanjaan dan kuliner. Berjalan kaki menyusuri Malioboro sambil mencicipi gudeg dan bakpia adalah pengalaman khas Jogja. Suasana malam dengan lesehan dan musik jalanan sangat menarik.',
                'image' => 'jogja.jpg'
            ],

            // 21-30
            [
                'title' => 'Pantai Parangtritis',
                'location' => 'Bantul, Yogyakarta',
                'description' => 'Pantai dengan legenda Nyi Roro Kidul dan sunset yang dramatis. Ombak yang besar cocok untuk paralayang. Suasana mistis dan keindahan alam membuat Parangtritis selalu ramai dikunjungi.',
                'image' => 'sunset.jpg'
            ],
            [
                'title' => 'Pulau Derawan',
                'location' => 'Berau, Kalimantan Timur',
                'description' => 'Pulau dengan penyu hijau yang berkeliaran di sekitar pantai. Danau Kakaban dengan ubur-ubur tanpa sengat adalah daya tarik unik. Diving di Sangalaki memberikan pengalaman bertemu manta ray yang ramah.',
                'image' => 'rajaampat.jpg'
            ],
            [
                'title' => 'Tanjung Puting',
                'location' => 'Kalimantan Tengah',
                'description' => 'Taman nasional dengan orangutan liar di habitat aslinya. Naik klotok menyusuri sungai sambil melihat satwa liar adalah pengalaman yang unik. Camp Leakey menawarkan kesempatan melihat orangutan dari dekat.',
                'image' => 'lomboksembalun.jpg'
            ],
            [
                'title' => 'Pulau Weh',
                'location' => 'Sabang, Aceh',
                'description' => 'Ujung barat Indonesia dengan pantai yang eksotis. Diving di Gapang atau Iboih memberikan pengalaman bawah laut yang luar biasa. Tugu Kilometer Nol Indonesia adalah spot foto wajib.',
                'image' => 'rajaampat.jpg'
            ],
            [
                'title' => 'Bukit Lawang',
                'location' => 'Langkat, Sumatera Utara',
                'description' => 'Gerbang menuju habitat orangutan Sumatera. Jungle trekking dengan pemandu lokal memberikan pengalaman bertemu orangutan di alam liar. River tubing di Sungai Bohorok adalah aktivitas yang menyenangkan.',
                'image' => 'lomboksembalun.jpg'
            ],
            [
                'title' => 'Belitung',
                'location' => 'Kepulauan Bangka Belitung',
                'description' => 'Pulau dengan pantai berpasir putih dan batu granit raksasa. Snorkeling di Pulau Lengkuas dengan mercusuar tua sangat menarik. Hopping island ke berbagai pulau kecil memberikan pengalaman yang tak terlupakan.',
                'image' => 'sunset.jpg'
            ],
            [
                'title' => 'Karimunjawa',
                'location' => 'Jepara, Jawa Tengah',
                'description' => 'Kepulauan tropis dengan laut yang jernih dan terumbu karang yang indah. Snorkeling dan diving melihat berbagai jenis ikan dan karang. Suasana pulau yang tenang cocok untuk melepas penat.',
                'image' => 'rajaampat.jpg'
            ],
            [
                'title' => 'Pulau Padar',
                'location' => 'Manggarai Barat, NTT',
                'description' => 'Pulau dengan view dari puncak bukit yang ikonik. Tiga teluk dengan warna air yang berbeda terlihat dari atas. Pendakian singkat tapi menantang dengan pemandangan yang sangat memuaskan.',
                'image' => 'rajaampat.jpg'
            ],
            [
                'title' => 'Tana Toraja',
                'location' => 'Sulawesi Selatan',
                'description' => 'Daerah dengan budaya pemakaman yang unik dan rumah adat Tongkonan. Upacara Rambu Solo adalah ritual pemakaman yang sangat menarik. Pemandangan sawah bertingkat dan pegunungan menambah keindahan Toraja.',
                'image' => 'lomboksembalun.jpg'
            ],
            [
                'title' => 'Banda Neira',
                'location' => 'Maluku Tengah',
                'description' => 'Pulau bersejarah dengan benteng-benteng peninggalan kolonial. Diving di Banda menawarkan dinding karang yang spektakuler. Lava flow dan perkebunan pala menambah daya tarik pulau ini.',
                'image' => 'rajaampat.jpg'
            ],

            // 31-40
            [
                'title' => 'Gunung Semeru',
                'location' => 'Lumajang, Jawa Timur',
                'description' => 'Gunung tertinggi di Pulau Jawa dengan puncak Mahameru yang megah. Pendakian menantang melalui Ranu Kumbolo yang indah. Melihat asap kawah dari Mahameru adalah pengalaman yang luar biasa.',
                'image' => 'bromo.jpg'
            ],
            [
                'title' => 'Pink Beach Komodo',
                'location' => 'Manggarai Barat, NTT',
                'description' => 'Salah satu dari tujuh pantai berpasir pink di dunia. Warna pink berasal dari serpihan karang merah yang tercampur pasir putih. Snorkeling di sini memberikan pengalaman melihat terumbu karang yang indah.',
                'image' => 'rajaampat.jpg'
            ],
            [
                'title' => 'Kepulauan Seribu',
                'location' => 'DKI Jakarta',
                'description' => 'Gugusan pulau-pulau tropis dekat Jakarta yang mudah diakses. Pulau Pramuka dan Pulau Tidung adalah yang paling populer. Jembatan Cinta di Tidung adalah spot foto favorit wisatawan.',
                'image' => 'sunset.jpg'
            ],
            [
                'title' => 'Gunung Merapi',
                'location' => 'Sleman, Yogyakarta',
                'description' => 'Gunung api paling aktif di Indonesia dengan Museum Sisa Hartaku yang menyentuh. Lava tour dengan jeep mengelilingi bekas erupsi 2010 memberikan pengalaman yang berkesan. Sunrise dari Puncak Gardu Pandang sangat indah.',
                'image' => 'bromo.jpg'
            ],
            [
                'title' => 'Pantai Sawarna',
                'location' => 'Lebak, Banten',
                'description' => 'Pantai tersembunyi dengan ombak yang cocok untuk surfing. Goa Lalay dan sunset di Tanjung Layar adalah daya tarik utama. Suasana yang masih sepi membuat Sawarna cocok untuk yang mencari ketenangan.',
                'image' => 'sunset.jpg'
            ],
            [
                'title' => 'Pulau Morotai',
                'location' => 'Maluku Utara',
                'description' => 'Pulau dengan sejarah Perang Dunia II dan pantai yang eksotis. Wreck diving melihat bangkai pesawat dan kapal perang sangat menarik. Dodola Island dengan pasir putih adalah surga tropis yang masih perawan.',
                'image' => 'rajaampat.jpg'
            ],
            [
                'title' => 'Danau Maninjau',
                'location' => 'Agam, Sumatera Barat',
                'description' => 'Danau vulkanik dengan jalan berkelok 44 yang terkenal. Pemandangan danau dari Puncak Lawang sangat indah. Suasana sejuk dan kuliner Minang yang lezat membuat Maninjau sempurna untuk liburan.',
                'image' => 'tambora.jpg'
            ],
            [
                'title' => 'Pantai Nihiwatu',
                'location' => 'Sumba, NTT',
                'description' => 'Pantai dengan ombak kelas dunia untuk surfing profesional. Pemandangan sunset yang dramatis dan pantai yang panjang sangat indah. Resort mewah di sini menawarkan pengalaman liburan yang eksklusif.',
                'image' => 'sunset.jpg'
            ],
            [
                'title' => 'Gunung Papandayan',
                'location' => 'Garut, Jawa Barat',
                'description' => 'Gunung dengan kawah aktif yang mudah diakses. Bunga edelweiss yang bermekaran dan hutan mati yang unik adalah daya tarik utama. Camping di Pondok Saladah memberikan pengalaman yang berkesan.',
                'image' => 'bandung.jpg'
            ],
            [
                'title' => 'Pulau Pahawang',
                'location' => 'Pesawaran, Lampung',
                'description' => 'Pulau kecil dengan snorkeling dan diving yang menakjubkan. Air laut yang jernih dan terumbu karang yang masih bagus. Island hopping ke pulau-pulau sekitar sangat menyenangkan.',
                'image' => 'rajaampat.jpg'
            ],

            // 41-50
            [
                'title' => 'Pantai Ora',
                'location' => 'Maluku Tengah',
                'description' => 'Pantai dengan gradasi warna air laut yang memukau. Resort di atas air memberikan pengalaman menginap yang unik. Snorkeling melihat berbagai jenis ikan dan karang sangat mudah dari cottage.',
                'image' => 'rajaampat.jpg'
            ],
            [
                'title' => 'Gunung Kerinci',
                'location' => 'Jambi, Sumatera',
                'description' => 'Gunung tertinggi di Sumatera dengan ekosistem yang beragam. Pendakian yang menantang dengan pemandangan yang sangat indah. Danau Gunung Tujuh di sekitar Kerinci adalah bonus yang menarik.',
                'image' => 'bromo.jpg'
            ],
            [
                'title' => 'Kawah Putih',
                'location' => 'Bandung, Jawa Barat',
                'description' => 'Danau kawah dengan air berwarna putih kehijauan yang unik. Suasana berkabut menambah kesan mistis tempat ini. Suhu udara yang dingin membuat pengalaman semakin berkesan.',
                'image' => 'bandung.jpg'
            ],
            [
                'title' => 'Pulau Menjangan',
                'location' => 'Buleleng, Bali',
                'description' => 'Pulau tak berpenghuni dengan diving dan snorkeling terbaik di Bali. Dinding karang vertikal dengan visibility yang sangat baik. Bertemu dengan rusa liar yang berenang di pantai adalah pengalaman unik.',
                'image' => 'sunset.jpg'
            ],
            [
                'title' => 'Air Terjun Madakaripura',
                'location' => 'Probolinggo, Jawa Timur',
                'description' => 'Air terjun tertinggi di Jawa dengan suasana yang mistis. Dikelilingi tebing tinggi dengan air yang mengalir dari berbagai sisi. Legenda Patih Gajah Mada menambah nilai sejarah tempat ini.',
                'image' => 'bromo.jpg'
            ],
            [
                'title' => 'Pantai Tanjung Bira',
                'location' => 'Bulukumba, Sulawesi Selatan',
                'description' => 'Pantai dengan pasir putih yang halus seperti tepung. Air laut yang jernih cocok untuk snorkeling. Sunset yang indah dan suasana yang tenang membuat Bira sempurna untuk relaksasi.',
                'image' => 'sunset.jpg'
            ],
            [
                'title' => 'Hutan Mangrove Tarakan',
                'location' => 'Tarakan, Kalimantan Utara',
                'description' => 'Hutan mangrove dengan jembatan kayu yang panjang untuk tracking. Ekosistem mangrove yang terjaga dengan baik dan berbagai jenis burung. Sunset dari jembatan mangrove sangat indah.',
                'image' => 'lomboksembalun.jpg'
            ],
            [
                'title' => 'Bukit Tinggi',
                'location' => 'Sumatera Barat',
                'description' => 'Kota dengan arsitektur kolonial Belanda dan udara sejuk. Jam Gadang adalah landmark yang ikonik. Ngarai Sianok dengan jurang yang dalam memberikan pemandangan yang dramatis.',
                'image' => 'bandung.jpg'
            ],
            [
                'title' => 'Pulau Natuna',
                'location' => 'Kepulauan Riau',
                'description' => 'Pulau terluar Indonesia dengan pantai yang masih perawan. Diving di perairan Natuna menawarkan kejernihan air yang luar biasa. Budaya lokal yang unik menambah pengalaman wisata.',
                'image' => 'rajaampat.jpg'
            ],
            [
                'title' => 'Taman Safari Prigen',
                'location' => 'Pasuruan, Jawa Timur',
                'description' => 'Taman safari dengan berbagai koleksi satwa dari seluruh dunia. Pengalaman drive through melihat satwa berkeliaran bebas sangat menarik. Pertunjukan satwa dan baby zoo menambah keseruan kunjungan.',
                'image' => 'bromo.jpg'
            ],
        ];

        foreach ($experiences as $exp) {
            Experience::create($exp);
        }
    }
}
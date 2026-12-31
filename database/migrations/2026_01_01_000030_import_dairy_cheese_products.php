<?php

use App\Models\Category;
use App\Models\CurrencyRate;
use App\Models\Governorate;
use App\Models\Item;
use App\Models\ItemGovernorateStock;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('categories') || !Schema::hasTable('items')) {
            return;
        }

        $ilsRate = (float) (CurrencyRate::query()->where('code', 'ILS')->value('rate_from_usd') ?: 3.70);
        if ($ilsRate <= 0.01) {
            $ilsRate = 3.70;
        }

        $hasScope = Schema::hasColumn('categories', 'scope');
        $catPayload = [
            'name_ar' => 'الأجبان والألبان والبيض',
            'name_en' => 'Dairy, Cheese & Eggs',
            'description_ar' => 'الأجبان البيضاء والمثلثات والرايب والحليب والبيض الطازج.',
            'description_en' => 'Feta & triangle cheeses, yogurt drinks, milk, and fresh eggs.',
            'icon' => '🧀',
            'sort_order' => 15,
            'is_active' => true,
        ];
        if ($hasScope) {
            $catPayload['scope'] = Category::SCOPE_SINGLE_ITEM;
        }

        $dairyCat = Category::query()->updateOrCreate(['slug' => 'gaza-dairy-eggs'], $catPayload);

        $productsDir = public_path('uploads/products');
        File::ensureDirectoryExists($productsDir);

        $products = [
            [
                'slug' => 'rhodes-feta-cheese-250g',
                'name_ar' => 'جبنة فيتا رودس 250 جرام',
                'name_en' => 'Rhodes Feta Cheese 250g',
                'unit_ar' => 'علبة — 250 جم',
                'unit_en' => 'Pack — 250 g',
                'price_nis' => 3.00,
                'sort' => 101,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2F5d06b80d-fabc-47c3-a420-d6f7eb2230aa%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T134502Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3Dc3696781c7a33fb32363bb0831ce307fa5d0f9e80c9182623f2a882dbe985731b8ad2a06a005f416ed93eac67aaf97d93a6e9de91dd27c17835fb2e0f1d4ccf1f243b88cafeac6f48db847f2216c71ec9dc0f9b118819cd2b66c043b08797322639f592780169475060fc56f0f80a01e6a435f641d9f183080d4ca94379042c84aaf5138c28ca1a287b59686f6104f446cbdd1138eb1b7a28284b73a47b0cb63743b546b9cb87e959821966fef6984709948e2aff9466b25545819b26c790010f46dd25354d65c004d07cd047d2c62d11159afcfe52a7804f7af2d609710d12426ac21f670683674c95ef699431ac97ab2afa8a37a99225f93424bc5230af4c1%26X-Goog-SignedHeaders%3Dhost&w=768',
            ],
            [
                'slug' => 'prego-feta-cheese-250ml',
                'name_ar' => 'جبنة فيتا بريجو 250 مل',
                'name_en' => 'Prego Feta Cheese 250ml',
                'unit_ar' => 'قطعة — 250 مل',
                'unit_en' => 'Piece — 250 ml',
                'price_nis' => 2.50,
                'sort' => 102,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2Fd3224dca-1e94-436c-bf10-f8f03be821e3%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T134502Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3D3f7ba21004fcbb829ebcbe6a0be2a1104c6e70252f684efcb0d1430d833b60a63d98b78831cfd6a3e44747e1f3a494f09fff09c3c40f67669fb0a9b5da48f58fa1ce67d009ae61e00859dc40d2791559b4894f8b64bb1c63518fb9c6f3c24117c083ef8aab3dec45d5450a587cd586ca268b10d82da6ca4c3d2f16ff1a5d9c5e03778bd881b5f494cbabe60dd4689812b53a432869a702497a0f5d341c18ad735f0facfbee62018a82f913aac46b05920b4dd4b092d6c4f1dba4abb237d8e1bb4087b8284c0f956e2489b68a7a52ca62c3d6c1f962461523f387490de28fe4bd679bed18d8c5eb1554dd0ffec75938dd385d957303c4f140347c35005c535c45%26X-Goog-SignedHeaders%3Dhost&w=768',
            ],
            [
                'slug' => 'almarai-feta-cheese-250g',
                'name_ar' => 'جبنة فيتا المراعي 250 جم',
                'name_en' => 'Almarai Feta Cheese 250g',
                'unit_ar' => 'علبة — 250 جم',
                'unit_en' => 'Pack — 250 g',
                'price_nis' => 2.50,
                'sort' => 103,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2Fc3279540-a2fd-41ea-b171-5aed8f9d2360%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T134502Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3Dacda2fbe9981e24e6d359eb1f75ef4048b7aeb6e185a6df91eb6d7203420a3459ed55049dde7112d2a03ee0ee1bc125a6bc3940c1ca1b4a45000256b722e1a54319757133a065c11112970798dfe2d4277e55408080508d80a17d5ffeb03f8e66c9d6f160fadcfa0aa43916ce908ca7485520f0c996a34ed8ed98e0af6243805f2e4f815611ca431ffb0b9986c174e27e4e6f287992dcdb6bff0b24bf9c7cd90385463ea52dc6d84649bc0944c7ababcf581e627ca03e07fa20ede7bf5437240e15cfc0141bd7903714af49174130606c6dfebe94e0219cc3bebedc99344fdd50bfe3378942e7c242600aee49e90d3de071996d915dbc6547b4f5b5bb1f65ea5%26X-Goog-SignedHeaders%3Dhost&w=768',
            ],
            [
                'slug' => 'greenland-feta-cheese-250g',
                'name_ar' => 'جبنة فيتا جرين لاند 250 جرام',
                'name_en' => 'Greenland Feta Cheese 250g',
                'unit_ar' => 'علبة — 250 جم',
                'unit_en' => 'Pack — 250 g',
                'price_nis' => 2.50,
                'sort' => 104,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2Fa7a109ac-cbd2-4e26-824f-18a874110b24%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T134502Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3D670c571952f6f000758065d4297deddf7fe771d75aafcec72bea6dc17965218be6ac6ea6c09eff3cd55ab8f2917223a8f549d6da808f1bc04fb8693611cbd597956f2fbb40701cdf5b12b5e4fc73341881e5fa589774020ca202e91dd55895d49e6594c1829a23818f694659e9988a4c68596bf4e71e0d21ce78d65e8d25b30a463815a996dc301ea01cd9f8d4084d16de3b05c261d35f170a1be0441af782a65812d60c58bf108cbcd67c3e427a568eeae0b3778c8ad0560d6d8213e0cc46e7be982c1c5810db18a4462a12e6d8c20213cdc59b6ba166a4157d2c9871d2e6d5f8bc25596fc9743a8e4c2e6afd8f59367c0007d6b021b630b60e7078712d53b4%26X-Goog-SignedHeaders%3Dhost&w=768',
            ],
            [
                'slug' => 'greatest-cheese-500g',
                'name_ar' => 'جبنة جريتست 500 جم',
                'name_en' => 'Greatest Cheese 500g',
                'unit_ar' => 'حبة — 500 جم',
                'unit_en' => 'Pack — 500 g',
                'price_nis' => 15.00,
                'sort' => 105,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2Fcc8889c9-6291-4b12-a968-86a6b35b0f8d%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T134502Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3Dca123165b910389698674b8ac98a973aaf175272aee363ee07bb50a035f6e4d618bd20ff4fb1c136bad0528893b4a064343ddcf4d586563ba113c72eb9e4d466b4443b99191e27fd51ecd475795b3784a5b0f70c3983f5fb18dbb2132ae362d22c30987d082e3a151f61225aa0f264f8ceac9cfc64939ad4aaa2a8f8d6be627228a3cd1588c5098e63085e6a349c24be1025cd5cf26aaf876a0f458490dd82e69f95e56329c650e1be803528b338f9c27b956d39e4d3f4df0feac6a062756f13654078076a4f281252573774556fa724f897042fd9620023371c539d17c254b58a93e3feed97eabc0b843b4bc5ad4e4ba8879ca7fecd3edb1f9782f01e45c59d%26X-Goog-SignedHeaders%3Dhost&w=768',
            ],
            [
                'slug' => 'kuheil-rayeb-700g',
                'name_ar' => 'رايب كحيل 700 جم',
                'name_en' => 'Kuheil Rayeb Yogurt 700g',
                'unit_ar' => 'علبة — 700 جم',
                'unit_en' => 'Bottle — 700 g',
                'price_nis' => 12.00,
                'sort' => 106,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2F9598865b-c5c0-4e58-b04f-18fff46f8adc%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T134502Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3Dbb231ab59b4243a32da6d9956768773e93009bc160f22c99852f0d78094586566690229ca76e93e69701fa03675593f14aa8b0220ec0666e5aef50b760bf6892bb73b839a5a61a99fe1301fd1fe20d133f4484540c3db29f3902d8631590087a61fc4c9517f434260cbeae350c4af6b89ce9080d23f855d6477caf5b8d15b34c049834138c2c11c0471d4ab706e588ed23b34a6cdc73c97fd11f94ceed96869e899eba7110618375a8f19038e05e342ed914b2a43aec512e8db6b6018ee44523471bafa1a1c868b16db867008a4df976a99b4952bbc75cd22ab79235241dde9080b443cf322f5e2dd4b7dc4aa197a0e09b17a70b186ae4380dd199a5aeb40918%26X-Goog-SignedHeaders%3Dhost&w=768',
            ],
            [
                'slug' => 'halibna-milk-350g',
                'name_ar' => 'حليب حليبنا 350 جم',
                'name_en' => 'Halibna Milk Powder 350g',
                'unit_ar' => 'عبوة — 350 جم',
                'unit_en' => 'Pack — 350 g',
                'price_nis' => 15.00,
                'sort' => 107,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2F01ab6829-c712-4ffb-b718-4cc362ae08bd%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T134502Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3D706f940c1c2f57c64387ca67e46bdf71e6e41c1b71a5bc2e793c05c716120593d57b9f88d3ee07d1bc7d2a81955712148681b3e7c4209ac867b11cbad0e65d2a8c40187753cc2586fead9e4859856ea023d05fa4381090d427c22de60c01f422d75a514883d9f62931777965f5a58d734bf6912066ff0a910bb5316e2fae1b0ef6548283601998209ea1d4f138e7796119fe0694f3daddd7db9579c9ee28120166ae575e407486d02f5a6c037f0efcdede6c27689cde2bd8f97ec73e74e5fe6568573d7668c6c6ffde395dd00047e412533d7ff329987348139e140f860c5927ba3ff2b6e636f7063dcabd71b0553dfd312e0a92705766307e0bc23f08ca802c%26X-Goog-SignedHeaders%3Dhost&w=768',
            ],
            [
                'slug' => 'abu-alwalad-cheese-20g',
                'name_ar' => 'جبن أبو الولد 20 جم',
                'name_en' => 'Abu Al-Walad Cheese Stick 20g',
                'unit_ar' => 'أصبع — 20 جم',
                'unit_en' => 'Stick — 20 g',
                'price_nis' => 1.00,
                'sort' => 108,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2F88f14c4c-4ead-420e-be86-8b01943f323e%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T134502Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3Da088e7e11a286c20b10d7f015b72f811df71cd3b4a155a0e35152f950b8d0b22e7a50084cb53e0348c6c11b0d1eb60a133f66b63f506fce67c31e733353a198b4d13da7f88adbe48dec7b5604e58d24d07fd83f14bb277cc830e7cb87bc04518f057d36a48035fdd6a284000730a5553a875a143774221d1af1d3a25d9a2f9303debb59e0b6a8dfca6415387329c99aaaa5f2565f201a4fcfe90f5c99af14ff2a5815a509a1e3b857906c1b26648b8cec2768d10835a41831b3d2efbb001b53473e5702342e4b4d2c1a48730e297f0adbc4ae15d8f350c974b12f69b52f1b0be529a205ba60cfe52bfe2cb1be72eb63e57ad947d880fba57e323c6fb503cdece%26X-Goog-SignedHeaders%3Dhost&w=768',
            ],
            [
                'slug' => 'solo-italiano-triangles-8pcs',
                'name_ar' => 'جبنة مثلثات سولو إيطاليانو 8 قطع',
                'name_en' => 'Solo Italiano Cheese Triangles 8 pcs',
                'unit_ar' => 'علبة — 8 قطع',
                'unit_en' => 'Box — 8 pcs',
                'price_nis' => 3.00,
                'sort' => 109,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2Fa51614c7-2f17-4856-9b2a-ebe598b3cf36%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T134525Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3D5a52fbe216e17c16583d2fca2bb31b8987efa4dba1bb182887cdefb8547a6a1a67e443f911c6478f0e3afe1defcee4ea7e0eb154ae6078c916aef1d3f9e2a941e783a7e93623ecf2973cbecde32383a7ba296dc5b74019acc097d9b19285499844831be2252edd0582931e170f2a17f80c600f32c6a093f5c528b5aded40d6a446a724c097ebee38c508b8a107136cd4fdf36b0bfe54efe9c104a0fd5374d4016d46fa903c38f452e3de032f25b7359348416f3fa64f7e6c2fe05a3dc1b50908aeff6a35910e8d95a4e6834dde9826889ad44834a2dc15c714a1626be6509f44a7d9281139029f55c3256ef64b4c5773373634e40818b680e93141a70fbe0c12%26X-Goog-SignedHeaders%3Dhost&w=768',
            ],
            [
                'slug' => 'dairy-triangles-8pcs',
                'name_ar' => 'جبنة مثلثات ديري 8 مثلثات',
                'name_en' => 'Dairy Cheese Triangles 8 pcs',
                'unit_ar' => 'علبة — 8 مثلثات',
                'unit_en' => 'Box — 8 pcs',
                'price_nis' => 3.00,
                'sort' => 110,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2Fa4794624-1ad2-491a-b5f5-189bd2fe94ce%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T134525Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3Da76977b39c636df8d89c00544255fa3bfbe6d1ccf78c30282eb6a11d7b11c3d2eee6074b9ebfe2044d958a1254660f1429c135cf4f6f70ee32a585323b170833c2ef8541cecd56c10d90b032540e6ed63d83d7749fa3d222f7e157605b037d8623d80368020c7ab0779923759a40c2bf8b47452940489eaefc8980d1aef0c3c3e5c40d01e4148a5a1f65f182dd3fa2cb245b21252065ecab5cd97570367d5474b5f6ab5a022c6f0c03156f744c0ed7d716a2dfd6bedd258cc67c83d84d9dcd0c2e7545f0400184d32a0f8552cbe34a14e0cbe94c269b0a7a1b7c9c06933d493b3178025a60ad29b645a18a8c0be7578f11c34c05b57e7820955695c7d7322502%26X-Goog-SignedHeaders%3Dhost&w=768',
            ],
            [
                'slug' => 'prego-triangles-8pcs',
                'name_ar' => 'جبنة بريجو مثلثات 8 قطع',
                'name_en' => 'Prego Cheese Triangles 8 pcs',
                'unit_ar' => 'علبة — 8 قطع',
                'unit_en' => 'Box — 8 pcs',
                'price_nis' => 3.00,
                'sort' => 111,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2F659b794d-c74f-4224-81e7-dbaa59070848%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T134525Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3D54b143b450f440ff438ef00edeb463a2c0069c8c10dcac5428251fb0201886f2e181c9b7b520367f879d837715043b879a325a0c6bae07a679f3afbd21f605204d225088d8c3430091f8db11ccecc2e283f4840768a2c98935ce47d8291e5afa5704b78233d2c4020ddb8a45bd6c6c4199c161ed3b34f4eee00c7b5e00098b7904a097b66e95306d1012c8ad240283981b973b7bc4277de5cd23d14d93a92bc5715cc179a0cd8d08d87ef2ac787835b0f8e6a30816e53b26af14f3f17297cab6d931d279607e5a951789030e4829a95a5f370be55be172acf0d5a99a96e6f0e3cb0ac8a21410727f37e5433760045dafc01cafd83b4d75e059fc2a7e9401daab%26X-Goog-SignedHeaders%3Dhost&w=768',
            ],
            [
                'slug' => 'top-value-triangles-8pcs',
                'name_ar' => 'جبنة مثلثات توب فاليو 8 قطع',
                'name_en' => 'Top Value Cheese Triangles 8 pcs',
                'unit_ar' => 'علبة — 8 قطع',
                'unit_en' => 'Box — 8 pcs',
                'price_nis' => 3.00,
                'sort' => 112,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2F39ca96d7-6476-420c-879e-fd9ac79ca1f6%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T134525Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3D31202364293777dfb937d27404f92f2dfbb6eec96c3c508540ea46600a87c0ec4e52fb20cbc850f6f9d0088fe0318abb4b63a096239905fbcd083a81cb041583417a305a3095424f998c7cb4f1fc41f579a2c2044641ced8bd20df163ac11166a52adf04a93c80959c98cfc091be6f04de486a0be2f48f9ab7fc62a631179f09a7ccd8e2e85d5807568ea0b45a2090124d4cc01f9d1868a6375f14f1fdc9de91a2fd886a5ec0a308653d60ea9ae315385a108ba737cdb81008e4653d9d8b42d4cfab7e4c3e32edf8d10d78d9a87e9358e953464479124d6044021e29ab86bdc661ad1eefb4a28143fc05e0db1b7383df575e08dafe8957674e09934b7dcf9a63%26X-Goog-SignedHeaders%3Dhost&w=768',
            ],
            [
                'slug' => 'cheddaro-cheese-130g',
                'name_ar' => 'جبنة شيدارو 130 جم',
                'name_en' => 'Cheddaro Cheese 130g',
                'unit_ar' => 'قطعة — 130 جم',
                'unit_en' => 'Piece — 130 g',
                'price_nis' => 5.00,
                'sort' => 113,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2Fd63f0194-e48f-4c09-90c1-3d727b919a26%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T134525Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3Dd5c39b1cf7bab96feb883d250f6975717916fe1a9fb7b4dd54e6da5ba76ffc593509e5ecd9c00df588097ac81a6c5b5f26a089468a0f7fdb86e5d997171db08919a3b4f1a6200fbbd24acbf2daa9f0e41479ea207cc8d9ac95447227533864929bde2958f74d84983316025d067a1d09b51f75a6038c7ab4d94d0d89eae3c4724fc373db87c528b52e054a72fc88892ff3b401aeafa63bd4e52fa9474fcc9910d70726f1840eb7a07866e977895610e4e1eaf443ef14c970bafdcf28f0afaaea502a18406a309caf4a7bbc7eeb04ef9ace454deaedbb8ec259439ac836ff52f8c8c44220a72390da368d8393d9a815cd2833b98099e262bf33db44de04414f13%26X-Goog-SignedHeaders%3Dhost&w=768',
            ],
            [
                'slug' => 'lavachequirit-triangles-8pcs',
                'name_ar' => 'جبنة مثلثات لافاش كيري 8 قطع',
                'name_en' => 'La Vache Qui Rit Triangles 8 pcs',
                'unit_ar' => 'علبة — 8 قطع',
                'unit_en' => 'Box — 8 pcs',
                'price_nis' => 5.50,
                'sort' => 114,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2F62943d0d-010c-4d29-adf5-60024f0260d9%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T134525Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3D9b6e8f0b43b33967e971fc34b742b0dd89c934b1f2dd79f7faa2c75348b63b5edb67d862ca15f8b9b77192935bc03aeb7640533e86ea67a50b4485e58cccee5bd488400843d4536f0301e5df6e1465cdb0b9158c52d7034ac89b2bb59ffa604b2b7ccb23da6e061984778e03b8e3882ce181a97c0e6c3b8a278af029749ef84431e74ff7d96c55f59efaed86625e0612e41fdc94a2d263595853f2ff2e9b67fcbd72885660c6214ae5598e15a4ad6aa08bd0073bedfa5e8b0018347a6ce28a602d9d790dca1f78aa64902f3163bf14edc508c6c748308556a7a533e7cb1211dc25bdc0800cc525355a54e4b17b0b61e6297c68f294203d047b471e4b0029cdc6%26X-Goog-SignedHeaders%3Dhost&w=768',
            ],
            [
                'slug' => 'cheesa-cheddar-400g',
                'name_ar' => 'جبنة شيدر تشيزا 400 جرام',
                'name_en' => 'Cheesa Cheddar Cheese 400g',
                'unit_ar' => 'عبوة — 400 جم',
                'unit_en' => 'Pack — 400 g',
                'price_nis' => 6.00,
                'sort' => 115,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2F6c4df0fa-7236-4d32-8674-e22ad8663217%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T134525Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3D00af0687ccbcd62915b7d3c5ce895134ab097beed819a177e0a69fa1eff4dbf9af962f577e3fe32c717111da35879495ab42386f68cf321309af1a6f7075c6a20eadb69186f624ec9ebb4e288a6b4354c0c1fb2db9771355ded182835c46255ef65b34144d2151ae5c8f760d96e71acf507c58212e23426022d2490fc9a67fc986ff684e7550f491cbae55e4f8cf63a4c0e80954accddfb0f781a1f4cfd7aaf84da1c3ea2525d5cf1fa10a269b6fa8c1ff85cc8eaa77a6b38f09303f2d5adaff67403137329d4df50195c9d43e19e4fa0940b3c6412019f04f7f269700d13c75258c8545a31131389d1823c0473ac14c4d592d9511492fdf6031b38d69cf829b%26X-Goog-SignedHeaders%3Dhost&w=768',
            ],
            [
                'slug' => 'sheikh-qasem-coconut-milk-400ml',
                'name_ar' => 'حليب جوز الهند الشيخ قاسم 400 مل',
                'name_en' => 'Sheikh Qasem Coconut Milk 400ml',
                'unit_ar' => 'علبة — 400 مل',
                'unit_en' => 'Can — 400 ml',
                'price_nis' => 14.00,
                'sort' => 116,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2Ff9a750a5-74ee-41f5-b818-35ee313ed679%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T134525Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3D5f979e65cf117bf728b1c043b747085bf24823f0b60262a5813fa1fa7fe3ee5a15fd82deb77a6663d54f391a2f98d33a3530b1f201df9637fe515be36b789dbfda9812035e7613e4839981bb0907b189873cd0c81a7ee4856c2ab4eaf3b52e915b12c013cf598c1e239a20cbd34385dc1e1025fc8db419ce4f52068f6e497f3a04190b318beb61ffee0dede1c996827a4a0cbf8b8a46735d5ee7ee26b328cafc8791e37444d3798f0ac2cda6a7e2edabbfba9b4b5073a529ea9f73b5144bbfbba76daf45010bb819720a063b257bccb2ac04101b084297750b655fca90ff1517084ea0c48799a47d39955974955e9e83c89ea08e2c0efef871bc5b419e6ccee3%26X-Goog-SignedHeaders%3Dhost&w=768',
            ],
        ];

        $govs = Governorate::query()->where('is_active', true)->get();

        foreach ($products as $p) {
            $imagePath = 'images/basket-baraka.jpg';

            try {
                $response = Http::withoutVerifying()->timeout(20)->get($p['url']);
                if ($response->successful() && strlen($response->body()) > 500) {
                    $ct = strtolower((string) $response->header('Content-Type'));
                    $ext = str_contains($ct, 'webp') ? 'webp' : (str_contains($ct, 'png') ? 'png' : 'jpg');
                    $filename = $p['slug'] . '.' . $ext;
                    File::put($productsDir . DIRECTORY_SEPARATOR . $filename, $response->body());
                    $imagePath = 'uploads/products/' . $filename;
                }
            } catch (\Throwable) {
                // Keep fallback image if remote URL expired or unreachable
            }

            $priceUsd = round($p['price_nis'] / $ilsRate, 2);

            $item = Item::query()->updateOrCreate(
                ['slug' => $p['slug']],
                [
                    'category_id' => $dairyCat->id,
                    'type' => 'single_item',
                    'name_ar' => $p['name_ar'],
                    'name_en' => $p['name_en'],
                    'unit_size_ar' => $p['unit_ar'],
                    'unit_size_en' => $p['unit_en'],
                    'short_desc_ar' => "{$p['name_ar']} ({$p['unit_ar']})",
                    'short_desc_en' => "{$p['name_en']} ({$p['unit_en']})",
                    'description_ar' => "{$p['name_ar']} متوفر للإهداء الفردي أو ضمن حملات المؤسسات في جميع محافظات قطاع غزة.",
                    'description_en' => "{$p['name_en']} available for individual gifting or institutional campaigns across Gaza.",
                    'price_usd' => $priceUsd,
                    'image_path' => $imagePath,
                    'image_alt_ar' => "{$p['name_ar']} — منصة هديتي",
                    'image_alt_en' => "{$p['name_en']} — Hadeyati Platform",
                    'show_orders_count' => true,
                    'is_featured' => false,
                    'is_active' => true,
                    'sort_order' => $p['sort'],
                ]
            );

            foreach ($govs as $gov) {
                ItemGovernorateStock::query()->updateOrCreate(
                    ['item_id' => $item->id, 'governorate_id' => $gov->id],
                    [
                        'stock_quantity' => 100,
                        'low_stock_threshold' => 10,
                        'availability_status' => 'available',
                    ]
                );
            }
        }
    }

    public function down(): void
    {
        // Non-destructive rollback
    }
};

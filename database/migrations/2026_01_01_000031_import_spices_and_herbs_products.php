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
            'name_ar' => 'البهارات والتوابل',
            'name_en' => 'Spices, Herbs & Seasonings',
            'description_ar' => 'البهارات والتوابل الغزاوية، الزعتر البلدي، الدقة الغزاوية، الميرمية، المرق، والبن.',
            'description_en' => 'Gaza spices, zaatar, duqqa, mountain sage, stock cubes, and seasonings.',
            'icon' => '🌶️',
            'sort_order' => 18,
            'is_active' => true,
        ];
        if ($hasScope) {
            $catPayload['scope'] = Category::SCOPE_SINGLE_ITEM;
        }

        $spicesCat = Category::query()->updateOrCreate(['slug' => 'gaza-spices-herbs'], $catPayload);

        $productsDir = public_path('uploads/products');
        File::ensureDirectoryExists($productsDir);

        $products = [
            [
                'slug' => 'knorr-chicken-stock-9g',
                'name_ar' => 'مرق دجاج كنور فاين فود 9 جم',
                'name_en' => 'Knorr Fine Foods Chicken Stock 9g',
                'unit_ar' => 'مكعب — 9 جم',
                'unit_en' => 'Cube — 9 g',
                'price_nis' => 1.00,
                'sort' => 201,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2Fa94c8ab8-6785-4b69-9cdf-febda14c5d0c%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T135848Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3D28124b69533cc75e514fbb30b67675d07962583a662c33c52d86bbe131baf585d9208d5705314cded14cae9f4bf96b433ec5d79ea43aa6e81af04ba3b27fd1819de8aa243d649a1ce7ce325977c34201db3b996331e70ddeff499a8ec851ddc7075f7465fccfcd13be34ef90722eaa8c3b6d37fbfbacd322da40c4396bd65196431c2b7ae3c06191d500d6bc85ab49396557043a95e498b1d639cfdd05476e86aa04fb281759720f3c362ca20691064e19b453764c66ff9ffd84b9063aaced6539e0c95dcee38cd1e719914dcc3f24cc6647b46e0f77d3058a73ac58529a6e7cd8cc6b72126e6271ab012b57ada14a7916bbf5ec4c14afbbca0c938188fadd86%26X-Goog-SignedHeaders%3Dhost&w=768',
            ],
            [
                'slug' => 'abu-humaid-coffee-small',
                'name_ar' => 'قهوة أبو حميد صغير',
                'name_en' => 'Abu Humaid Coffee Small',
                'unit_ar' => 'باكو',
                'unit_en' => 'Pack',
                'price_nis' => 2.00,
                'sort' => 202,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2F4506caf4-37d6-4e05-949e-c8287849a7c3%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T133821Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3D38ffde078ababeb7922f14bd977c2088123a71c2d67d07c7a9f824bd29514518d89560286b738fb521eaf05526ac064ce4c2145f38b3a4f8a93301902d36cfbabba7ac88258c1e5f9c5b84341d888b50fe67c17170b165fd8664e44e2ea7fe998231d719da78d34545a30627a8a94302bba91b2ac008177289d576fa47b03f7adbaf621e1ff703c5f48676ba99d65bcbde5426653329fa5f86340bc4a24604ae7f2c8ce82171d2d459d81d04b6b4cd3b7f2581a9dd3acac026a80bc5962d3ed57b23567bf1fc11a6d5c5a4ff73782ff8855ebc88d58657ffb02400f296d39a9a0cc4caceb23d8596776ee50a5eca246e1bbba9fef0e1f3f0fdacdfd3268bc1b9%26X-Goog-SignedHeaders%3Dhost&w=320',
            ],
            [
                'slug' => 'abu-iskandar-spices',
                'name_ar' => 'بهارات أبو إسكندر',
                'name_en' => 'Abu Iskandar Mixed Spices',
                'unit_ar' => 'بكيت',
                'unit_en' => 'Packet',
                'price_nis' => 5.00,
                'sort' => 203,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2F6e317505-39de-4da8-9876-8d851e5ddd49%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T135848Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3Dcce7a7aadd839472100075333bfa486680150c01b849bfe6322ee147080358bcad8b87dfedbff4ac228beb65bb1528530d39bcd89d3473875a164f4a9a4f275a7fe8b43d1a83493e7d9e684bbc15e0bdfcdc717bd49287ec98db1b478dd80d5d3137b3dc0f30e3be071bc7c0dea5af1e75ae82670c47a699f4b6939890c01322714b5bca97031b828ef15fd09c362a4ac5de84f0150d59b813e4f49ca047e3eae6ff971257afac56c61ed257ca8bab0eb59720942fffcf44cf9e9ba107b90d1817003f3d9b84a89642565442094cd4548442b3e763858813f5318b61adfcd99c51831b37d01bed46a46c9213683962a706444a6c42a569779d5160ce96ecaf9c%26X-Goog-SignedHeaders%3Dhost&w=768',
            ],
            [
                'slug' => 'abu-humaid-mountain-sage-100g',
                'name_ar' => 'ميرمية الجبل أبو حميد 100 جم',
                'name_en' => 'Abu Humaid Mountain Sage 100g',
                'unit_ar' => 'عبوة — 100 جم',
                'unit_en' => 'Pack — 100 g',
                'price_nis' => 12.00,
                'sort' => 204,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2F4672f211-8115-4108-8905-c1717b13a862%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T135848Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3D836314281a25b0f90193c56a977dec206750d78b9763dcb53858a8be9e3b2b4f2971cedc729cf4acd9a63386426624b2440ac25f3a44452ca92b56ba37c9d5432fc324cda601396795949ca73ed13125730cd21ce19b31c339f1e3c9faffe7abe05e9876de671904d1a91aaf30407b7386b23f654bd9e8a534f59529f24636c39f9f913e35a458f40a6e3bd40a660d73a03470882e6ceb374ba6e0415e21d7d8f2b5f02daaebfa18c7a46ae52442611234dcac1a65843d6937d4699d4dc8323449d550a9cd2fbf437ec5e8b7a9b5a0e19f64587fd67e71a5fd55a4435ba1c5c6ed02bb9c9b38b2c70e89278862a6a35979865c5f6be81a23544f90438d907b65%26X-Goog-SignedHeaders%3Dhost&w=768',
            ],
            [
                'slug' => 'sheikh-qasem-ginger-20',
                'name_ar' => 'زنجبيل الشيخ قاسم (20 كيس)',
                'name_en' => 'Sheikh Qasem Ginger (20 Bags)',
                'unit_ar' => 'باكو — 20 كيس',
                'unit_en' => 'Box — 20 Bags',
                'price_nis' => 12.00,
                'sort' => 205,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2F54275458-6fc2-467d-8c95-a4c42ee25ccf%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T135848Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3D669b8c4d98280381cd0065d06ad5b707715e342408371ba7ef6da02f97108a3c5ad84a459fa50b14bcf205582f24ef32fbda8b9de709c54d25613870b133c84ea14e52c3de371d2785bebd755bf4970cc89a3427fef71017afda6d0b739e8d7033cd66cd74a03ec3b7e1d93b4ded4ab661ff4b36538831673ec27768117dc029f62ee3e25e6f1a86fae93d1f03bd67799405fc0cbce3e2b454f4c1067b0496ba252e9c87576b44995ffbe90e9e9ada6223b379e5c0ae16015281423dd080a9e7d28a2b6285b232880201d2c2e073c6d2f990762b2af24a4693045266ced4c933c87b25543326e95765a5c64bbcc05ab039f93c2593a8d8f4698ba3d797d55a4c%26X-Goog-SignedHeaders%3Dhost&w=768',
            ],
            [
                'slug' => 'abu-humaid-zaatar-olive-oil-250g',
                'name_ar' => 'زعتر بزيت الزيتون بلدي أبو حميد 250 جم',
                'name_en' => 'Abu Humaid Local Zaatar with Olive Oil 250g',
                'unit_ar' => 'قطعة — 250 جم',
                'unit_en' => 'Pack — 250 g',
                'price_nis' => 12.00,
                'sort' => 206,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2Feb45fbed-0901-496c-b3ce-169ee45bee0d%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T135848Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3D66699a33955506b2a75ee0bef84b6da40157f756cf2a0d9c1ff74029fd39c4f472c4cf59b0ac251bfdb64503c29ba1ffe88ce8d429a55447d1f0138743d9282cb392dc514aea43f74e3b2fae4587005528d597083844d404e88dc0292b2c87bb5a2f6dbb0ef710e525ec27100846d0f4b33be31d92239ff82db42014b23c4a063e2e92f01c892f6706cadda0433a221bf6dfbd75c9c3004eec96eebcfce03b53d0f46e3976c2a909cfa3f7c2b30bb31e5c1b7f096c3f1d5c222a54829534588e571ff60f5b325ba909a550b3ba8932c62f43378fd70653f830a000c22a715c82aa2bfb807461c89a37563362f830d8b02074c608aad5d1a3c6fde051b2d069c9%26X-Goog-SignedHeaders%3Dhost&w=768',
            ],
            [
                'slug' => 'abu-humaid-zaatar-mukallaf-250g',
                'name_ar' => 'زعتر مكلف أبو حميد 250 جم',
                'name_en' => 'Abu Humaid Premium Zaatar 250g',
                'unit_ar' => 'قطعة — 250 جم',
                'unit_en' => 'Pack — 250 g',
                'price_nis' => 12.00,
                'sort' => 207,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2Fb4aba228-29a4-416a-b492-af9e84378999%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T135848Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3D2283375bf3136bdfcf69e8e3d8f91208cc3b91f07dc5f688424e89f094f55b7186016003b351a66725bd196f13dab4379aef352a27a50654fee15e7755448b1be611e2dfca3e798e3b30a916092efbeea3200285130d05e0cdb3f26ff20a344d41a2483ddedee446c74c36ca85e275f5adf51af906048ec81c17f71cd7d7c2b2463da9bb9043cdeffc37422a6d0837e87894e4fa1f2f316d28e775c0ba8b02fa9e65c81f2196fcc02db419df558d643bcb9c7dc009076810d1feaea7fa6f0e8bba32fd0f68a2d12af5c7d5109a7b9771e73186396a74916832dfd4ba301eb4afa36242aca9aab71f127123b328afd9db9927f62a85ef7aa0be824226f4364930%26X-Goog-SignedHeaders%3Dhost&w=768',
            ],
            [
                'slug' => 'abu-humaid-gaza-duqqa-250g',
                'name_ar' => 'دقة غزاوية أبو حميد 250 جم',
                'name_en' => 'Abu Humaid Gaza Duqqa 250g',
                'unit_ar' => 'بكيت — 250 جم',
                'unit_en' => 'Pack — 250 g',
                'price_nis' => 12.00,
                'sort' => 208,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2Fa5bb3f39-a8b3-4054-8777-42446d38cda0%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T135848Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3D533c861c2727d4bc782528ba14406eb1ca123b87b1e8b6392e0f51c8f1aa2adb5ebd2c5fa3bf25db64786f563828e70f3f63ace91ce1c9119b9370b075f06098e34bf978611bea184de42d1dd4dbe3956c4c842f2590f186a2b59291135a4e0bd8d7c604bac4e0c9e2373a4703fb7539c808f537c3a8407ac79fc3a15f078654b73260c4f223ff348186be0407ea795a9ce3ea03ea3ffc94531eb00da183113f33ba9e588500339bfed175016f7926e3d7426e65b86b6a5de7364ceaa84e9adcf27287b123918db2a1c6c2ef71866d133113d89a4bf4f5cfd4e853dc3ce90baa2fcea9137b873668a7ced424b3043b5a7fa1465e8e591c7902830c556bbc43fb%26X-Goog-SignedHeaders%3Dhost&w=768',
            ],
            [
                'slug' => 'alhamwi-coffee-medium-180g',
                'name_ar' => 'بن الحموي 180 جم — وسط',
                'name_en' => 'Al-Hamwi Medium Coffee 180g',
                'unit_ar' => 'عبوة — 180 جم',
                'unit_en' => 'Pack — 180 g',
                'price_nis' => 17.00,
                'sort' => 209,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2Fbcd30f3f-7ef6-40ab-8752-6336db7bcb45%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T135848Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3D70be4658e6d1fde0e5dac5aa9ff4fda19567e3e4043fd09cc11a009bb53cbe0ec9de818ddc7600a1badeeecc71be97736cef79d07b2684529424db19ead9db9d9cb23d05ed21c31340056e13ca997b7e3b384a97c1cba09660aac12f346b8a44ec476f7bcb0bd3cc03ab72e9fd1f5b9e1783ffdf42a7c112ffef7bb91c11ea8c285d4ea8b1a57fdf05b11ad39107b06e0dd72cbee7bc3eaa92431dcd39cb21d8a9616b8e220d0feed59839530ac232ec02247c585b75e6f0aa986574d507aee5ac198901bc2d94f1d6afd2d2006d2e3cb60515b0def43a50a7310e2a5c47f1dd31ee61a2b5a24db48930283f4e30839e8bd2390f728450b1a0d9ab91b7b34a54%26X-Goog-SignedHeaders%3Dhost&w=768',
            ],
            [
                'slug' => 'mazaj-coffee-250g',
                'name_ar' => 'قهوة مزاج 250 جم',
                'name_en' => 'Mazaj Coffee 250g',
                'unit_ar' => 'باكو — 250 جم',
                'unit_en' => 'Pack — 250 g',
                'price_nis' => 20.00,
                'sort' => 210,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2F32cd8d7f-5fef-45af-aa0e-314b40952c77%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T135848Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3D54a7f2a334c2f45cf9b96fbea57419aa0269a0dc41e245cfb0492c9b167c2bbae7d606039cecba2a4e783fcd85f9c92202ad2ffa172015f7a25d45bfbdf822a05f08b01ef2455ce95518c43d53ef6fefd8d637208d72240a69bbe192704f4f9909f90881276b0a30a6d6fa056ebd6d35629f066eef85d0ed966a4dedaf440fe94be53cb3670c2eb2c125f50ba90e3b0f852e5040356ae8c9bd3c375d742f89441bdb643755fbcc8745fc3db2e2d52dcd818905d5b0ae85d13f0c907cc9f3474881f7e4a4fba6a1449e417bf5a4fe47f04c04f7cd5369b0c709b23a3b1645937216f79c242d82a82bcb8582ce76877e749b7bba96ca00f7e2b89ccc8af2e56042%26X-Goog-SignedHeaders%3Dhost&w=768',
            ],
            [
                'slug' => 'abu-humaid-mountain-sage-200g',
                'name_ar' => 'ميرمية الجبل أبو حميد 200 جم',
                'name_en' => 'Abu Humaid Mountain Sage 200g',
                'unit_ar' => 'بكيت — 200 جم',
                'unit_en' => 'Pack — 200 g',
                'price_nis' => 24.00,
                'sort' => 211,
                'url' => 'https://utlob.co/media/image-preview?src=https%3A%2F%2Fstorage.googleapis.com%2Freplit-objstore-1d34dbf3-0122-4bf9-97c6-06a571c3c45c%2F.private%2Fuploads%2F8ae495d0-d39b-496f-b6dd-8b48b16c00aa%3FX-Goog-Algorithm%3DGOOG4-RSA-SHA256%26X-Goog-Credential%3Dheimdall-production%2540replit-user-deployments.iam.gserviceaccount.com%252F20261231%252Fauto%252Fstorage%252Fgoog4_request%26X-Goog-Date%3D20261231T135848Z%26X-Goog-Expires%3D3599%26X-Goog-Signature%3D77e97fc60594e571a2c4e1c70ce988eebe996c5e62756debd6214d9d753c4d49e219839f6eb1949e5e013e0daecc19b45db21471c5231caafe350e8721edf874de143377a5ac3b0a90fdde62786da3b6470a5cdf8ea43b73a5e732314657719079543788360a54069a0a023796cf7c559f4bd3bbfa0bfd7c9b07a62a80a5d51dfaa3b8e71c04abbada6aa702833debd2704bd367370588c6268f37f793c6ff506f4dc4b96689028c4ca99363623c0b011c79ba15c2fce65b1f8b4ae34bd2cf8e08c20d702d0361d1803f966cb752ce6e83fb33a2d2fcc1645761718dddaab4fe8ca4abcc2b1a3b6332ef0e977c76b672d61985b162a919496cd5d59664301101%26X-Goog-SignedHeaders%3Dhost&w=768',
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
                    'category_id' => $spicesCat->id,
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
